<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

vimport ('~~/include/Webservices/Query.php');

class Calendar_Feed_Action extends Vtiger_BasicAjax_Action {
	/** @var array<int|string, string> ユーザー ID => 表示名 */
	private $cacheUser = array();
	/** @var array<int|string, string> レコード ID => ラベル */
	private $cacheParent = array();
	/** @var array<int|string, string> */
	private $cacheModule = array();

	/**
	 * @return void
	 */
	public function process(Vtiger_Request $request) {
		if($request->get('mode') === 'batch') {
			$feedsRequest = $request->get('feedsRequest',array());
			$result = array();
			if(php7_count($feedsRequest)) {
				foreach($feedsRequest as $key=>$value) {
					$requestParams = array();
					$requestParams['start'] = $value['start'];
					$requestParams['end'] = $value['end'];
					$requestParams['type'] = $value['type'];
					$requestParams['userid'] = $value['userid'];
					$requestParams['color'] = $value['color'];
					$requestParams['textColor'] = $value['textColor'];
					$requestParams['targetModule'] = $value['targetModule'];
					$requestParams['fieldname'] = $value['fieldname'];
					$requestParams['group'] = $value['group'];
					$requestParams['mapping'] = $value['mapping'];
					$requestParams['conditions'] = $value['conditions'];
					$requestParams['is_own'] = $value['is_own'];
					$result[$key] = $this->_process($requestParams);
				}
			}
			echo json_encode($result);
		} else {
			$requestParams = array();
			$requestParams['start'] = $request->get('start');
			$requestParams['end'] = $request->get('end');
			$requestParams['type'] = $request->get('type');
			$requestParams['userid'] = $request->get('userid');
			$requestParams['color'] = $request->get('color');
			$requestParams['textColor'] = $request->get('textColor');
			$requestParams['targetModule'] = $request->get('targetModule');
			$requestParams['fieldname'] = $request->get('fieldname');
			$requestParams['group'] = $request->get('group');
			$requestParams['mapping'] = $request->get('mapping');
			$requestParams['conditions'] = $request->get('conditions','');
			$requestParams['is_own'] = $request->get('is_own','1');
			echo $this->_process($requestParams);
		}
	}

	/**
	 * @param array<string, mixed> $request リクエストの値（mapping 以外は文字列）
	 * @return bool|string
	 */
	public function _process($request) {
		try {
			/** @var string $start */
			$start = $request['start'];
			/** @var string $end */
			$end = $request['end'];
			/** @var string $type */
			$type = $request['type'];
			/** @var string $userid */
			$userid = $request['userid'];
			/** @var string|null $color */
			$color = $request['color'];
			/** @var string $textColor */
			$textColor = $request['textColor'];
			$targetModule = $request['targetModule'];
			/** @var string $fieldName */
			$fieldName = $request['fieldname'];
			/** @var string|bool $isGroupId */
			$isGroupId = $request['group'];
			/** @var array<int|string, string> $mapping ユーザー ID => 背景色,文字色,グループかどうか */
			$mapping = $request['mapping'];
			/** @var string $conditions */
			$conditions = $request['conditions'];
			/** @var string $isOwn */
			$isOwn = $request['is_own'];
			$result = array();
			switch ($type) {
				case 'Events'			:	if($fieldName == 'date_start,due_date' || $userid) {
												$this->pullEvents($start, $end, $result,$userid,$color,$textColor,$isGroupId,$conditions);
											} else {
												$this->pullDetails($start, $end, $result, $type, $fieldName, $color, $textColor, $conditions);
											}
											break;
				case 'Calendar'			:	if($fieldName == 'date_start,due_date') {
												$this->pullTasks($start, $end, $result,$color,$textColor,$userid);
											} else {
												$this->pullDetails($start, $end, $result, $type, $fieldName, $color, $textColor);
											}
											break;
				case 'MultipleEvents'	:	$this->pullMultipleEvents($start,$end, $result,$mapping);break;
				case $type				:	$this->pullDetails($start, $end, $result, $type, $fieldName, $color, $textColor, $conditions ,$isOwn);break;
			}
			return json_encode($result);
		} catch (Exception $ex) {
			return $ex->getMessage();
		}
	}

	/**
	 * @param string $start
	 * @param string $end
	 * @param list<array<string, mixed>> $result
	 * @param string $type
	 * @param string $fieldName
	 * @param string|null $color
	 * @param string $textColor
	 * @param string $conditions
	 * @param string $isOwn
	 * @return void
	 */
	protected function pullDetails($start, $end, &$result, $type, $fieldName, $color = null, $textColor = 'white', $conditions = '', $isOwn = '1') {
		// 誕生日（birthday）のときだけ下で値が入る
		$year = $endDateYear = null;
		$startDateComponents = array();
		$moduleModel = Vtiger_Module_Model::getInstance($type);
		$nameFields = $moduleModel->getNameFields();
		foreach($nameFields as $i => $nameField) {
			$fieldInstance = $moduleModel->getField($nameField);
			if(!$fieldInstance->isViewable()) {
				unset($nameFields[$i]);
			}
		}
		$nameFields = array_values($nameFields);
		$selectFields = implode(',', $nameFields);		
		$fieldsList = explode(',', $fieldName);
		if(php7_count($fieldsList) == 2) {
			$db = PearDatabase::getInstance();
			$user = Users_Record_Model::getCurrentUserModel();
			$userAndGroupIds = array_merge(array($user->getId()),$this->getGroupsIdsForUsers($user->getId()));
			$queryGenerator = new QueryGenerator($moduleModel->get('name'), $user);
			$meta = $queryGenerator->getMeta($moduleModel->get('name'));

			$queryGenerator->setFields(array_merge(array_merge($nameFields, array('id')), $fieldsList));
			//カレンダー種別でタスク-開始日,終了日を選択している時の処理
			if($type == 'ProjectTask'){
				$queryGenerator->setFields(array_merge(array_merge($nameFields, array('id','projecttaskstatus')), $fieldsList));
			}
			$query = $queryGenerator->getQuery();
			$startDateColumn = Vtiger_Util_Helper::validateStringForSql($fieldsList[0]);
			$endDateColumn = Vtiger_Util_Helper::validateStringForSql($fieldsList[1]);
			$query.= " AND (($startDateColumn >= ? AND $endDateColumn < ?) OR ($endDateColumn >= ?)) ";
			$params = array($start,$end,$start);
			if(!empty($isOwn)) {
				$query.= " AND vtiger_crmentity.smownerid IN (".generateQuestionMarks($userAndGroupIds).")";
				$params = array_merge($params, $userAndGroupIds);
			}
			$queryResult = $db->pquery($query, $params);

			$records = array();
			while($rowData = $db->fetch_array($queryResult)) {
				$records[] = DataTransform::sanitizeDataWithColumn($rowData, $meta);
			}
		} else {
			if($fieldName == 'birthday') {
				/** @var list<string> $startDateComponents Y-m-d を分けたもの */
				$startDateComponents = split('-', $start);
				/** @var list<string> $endDateComponents */
				$endDateComponents = split('-', $end);

				$year = $startDateComponents[0];
				$db = PearDatabase::getInstance();
				$user = Users_Record_Model::getCurrentUserModel();
				$userAndGroupIds = array_merge(array($user->getId()),$this->getGroupsIdsForUsers($user->getId()));
				$queryGenerator = new QueryGenerator($moduleModel->get('name'), $user);
				$meta = $queryGenerator->getMeta($moduleModel->get('name'));

				$queryGenerator->setFields(array_merge(array_merge($nameFields, array('id')), $fieldsList));
				$query = $queryGenerator->getQuery();
				$query.= " AND ((CONCAT(?, date_format(birthday,'%m-%d')) >= ? AND CONCAT(?, date_format(birthday,'%m-%d')) <= ? )";
				$params = array("$year-",$start,"$year-",$end);
				$endDateYear = $endDateComponents[0]; 
				if ($year !== $endDateYear) {
					$query .= " OR (CONCAT(?, date_format(birthday,'%m-%d')) >= ?  AND CONCAT(?, date_format(birthday,'%m-%d')) <= ? )"; 
					$params = array_merge($params,array("$endDateYear-",$start,"$endDateYear-",$end));
				} 
				$query .= ")";
				if(!empty($isOwn)) {
					$query.= " AND vtiger_crmentity.smownerid IN (".  generateQuestionMarks($userAndGroupIds).")";
					$params = array_merge($params,$userAndGroupIds);
				}
				$queryResult = $db->pquery($query, $params);
				$records = array();
				while($rowData = $db->fetch_array($queryResult)) {
					$records[] = DataTransform::sanitizeDataWithColumn($rowData, $meta);
				}
			} else {
				$query = "SELECT $selectFields, $fieldsList[0] FROM $type";
				$query.= " WHERE $fieldsList[0] >= '$start' AND $fieldsList[0] <= '$end' ";


				if(!empty($conditions)) {
					/** @var string $decodedConditions conditions は「JSON 文字列」をさらに JSON にしたもの */
					$decodedConditions = Zend_Json::decode($conditions);
					/** @var array<string, string> $conditions */
					$conditions = Zend_Json::decode($decodedConditions);
					$query .=  'AND '.$this->generateCalendarViewConditionQuery($conditions);
				}

				if($type == 'PriceBooks') {
					$records = $this->queryForRecords($query, false);
				//カレンダー種別でタスク-開始日またはタスク-終了日を選択している時の処理
				}else if($type == 'ProjectTask'){
					$query = "SELECT $selectFields, $fieldsList[0],projecttaskstatus FROM $type";
					$query.= " WHERE $fieldsList[0] >= '$start' AND $fieldsList[0] <= '$end' ";
					$records = $this->queryForRecords($query, !empty($isOwn));
				} else {
					$records = $this->queryForRecords($query, !empty($isOwn));
				}
			}
		}
		/** @var array<string, string> $record */
		foreach ($records as $record) {
			$item = array();
			list ($modid, $crmid) = vtws_getIdComponents($record['id']);
			$item['id'] = $crmid;
			$item['title'] = decode_html($record[$nameFields[0]]);
			if(php7_count($nameFields) > 1) {
				$item['title'] = decode_html(trim($record[$nameFields[0]].' '.$record[$nameFields[1]]));
			}
			if(!empty($record[$fieldsList[0]])) {
				$item['start'] = $record[$fieldsList[0]];
			} else {
				$item['start'] = $record[$fieldsList[1]];
			}
			if(php7_count($fieldsList) == 2) {
				$item['end'] = $record[$fieldsList[1]];
			}
			if($fieldName == 'birthday') {
				$recordDateTime = new DateTime($record[$fieldName]); 

				$calendarYear = $year; 
				if($recordDateTime->format('m') < $startDateComponents[1]) { 
						$calendarYear = $endDateYear; 
				} 
				$recordDateTime->setDate((int) $calendarYear, (int) $recordDateTime->format('m'), (int) $recordDateTime->format('d'));
				$item['start'] = $recordDateTime->format('Y-m-d');
			}
			if($type == 'ProjectTask'&& $record['projecttaskstatus']!=null){
				$item['title'] = $item['title'].' - ('.decode_html(vtranslate($record['projecttaskstatus'],'ProjectTask')).')';
			}

			$urlModule = $type;
			if ($urlModule === 'Events') {
				$urlModule = 'Calendar';
			}
			$item['status'] = $record['projecttaskstatus'];
			$item['url']   = sprintf('index.php?module='.$urlModule.'&view=Detail&record=%s', $crmid);
			$item['color'] = $color;
			$item['textColor'] = $textColor;
			$item['module'] = $moduleModel->getName();
			$item['sourceModule'] = $moduleModel->getName();
			$item['fieldName'] = $fieldName;
			$item['conditions'] = '';
			$item['end'] = date('Y-m-d', (int) strtotime((($item['end'] ?? null) ?: $item['start']).' +1day'));
                        if(!empty($conditions)) {
                            $item['conditions'] = Zend_Json::encode(Zend_Json::encode($conditions));
                        }
                        $result[] = $item;
		}
	}

	/**
	 * @param array<string, string> $conditions
	 * @return string
	 */
	protected function generateCalendarViewConditionQuery($conditions) {
		$conditionQuery = $operator = '';
		switch ($conditions['operator']) {
			case 'e' : $operator = '=';
		}

		if(!empty($operator) && !empty($conditions['fieldname']) && !empty($conditions['value'])) {
			$fieldname = vtlib_purifyForSql($conditions['fieldname']);
			if (empty($fieldname)) throw new Exception('Invalid fieldname.');
			$conditionQuery = ' '.$fieldname.$operator.'\'' .Vtiger_Functions::realEscapeString($conditions['value']).'\' ';
		}
		return $conditionQuery;
	}

	/**
	 * @param int|string|null $userId ユーザー ID（null ならどのグループにも属さないとして空になる）
	 * @return list<string|null>
	 */
	protected function getGroupsIdsForUsers($userId) {
		vimport('~~/include/utils/GetUserGroups.php');

		$userGroupInstance = new GetUserGroups();
		$userGroupInstance->getAllUserGroups($userId);
		return $userGroupInstance->user_groups;
	}

	/**
	 * @param string $query
	 * @param bool $onlymine
	 * @return list<array<string, mixed>>
	 */
	protected function queryForRecords($query, $onlymine=true) {
		$user = Users_Record_Model::getCurrentUserModel();
		if ($onlymine) {
			$groupIds = $this->getGroupsIdsForUsers($user->getId());
			$groupWsIds = array();
			foreach($groupIds as $groupId) {
				$groupWsIds[] = vtws_getWebserviceEntityId('Groups', $groupId);
			}
			$userwsid = vtws_getWebserviceEntityId('Users', $user->getId());
			$userAndGroupIds = array_merge(array($userwsid),$groupWsIds);
			$query .= " AND assigned_user_id IN ('".implode("','",$userAndGroupIds)."')";
		}
		// TODO take care of pulling 100+ records
		$records = vtws_query($query.';', $user);
		// 件数（count(*)）の問い合わせではないので、文字列は返らない
		return is_array($records) ? $records : array();
	}

	/**
	 * @param string $start
	 * @param string $end
	 * @param list<array<string, mixed>> $result
	 * @param int|string|false $userid false なら現在のユーザー
	 * @param string|null $color
	 * @param string $textColor
	 * @param string|bool $isGroupId
	 * @param string $conditions
	 * @return void
	 */
	protected function pullEvents($start, $end, &$result, $userid = false, $color = null, $textColor = 'white', $isGroupId = false, $conditions = '') {
		$dbStartDateOject = DateTimeField::convertToDBTimeZone($start);
		$dbStartDate = $dbStartDateOject->format('Y-m-d');

		$dbEndDateObject = DateTimeField::convertToDBTimeZone($end);
		$dbEndDate = $dbEndDateObject->format('Y-m-d');

		$currentUser = Users_Record_Model::getCurrentUserModel();
		$db = PearDatabase::getInstance();
		$groupsIds = Vtiger_Util_Helper::getGroupsIdsForUsers($currentUser->getId());
		require('user_privileges/user_privileges_'.$currentUser->id.'.php');
		require('user_privileges/sharing_privileges_'.$currentUser->id.'.php');
		/** @var array<int, int> $profileGlobalPermission */

		// 他人の非公開の予定を「Busy」と表示するときのユーザー名。取得処理がコメントアウトされていて、元から未定義（null）だった
		$userName = '';
		// 元から未定義（null）のまま className に入れていた
		$cssClass = null;

		$moduleModel = Vtiger_Module_Model::getInstance('Events');
		// if($userid && !$isGroupId){
		// 	$focus = new Users();
		// 	$focus->id = $userid;
		// 	$focus->retrieve_entity_info($userid, 'Users');
		// 	$user = Users_Record_Model::getInstanceFromUserObject($focus);
		// 	$userName = $user->getName();
		// 	$queryGenerator = new QueryGenerator($moduleModel->get('name'), $user);
		// }else{
			$queryGenerator = new QueryGenerator($moduleModel->get('name'), $currentUser);
		// }

		$queryGenerator->setFields(array('subject', 'eventstatus', 'visibility','date_start','time_start','due_date','time_end','assigned_user_id','id','activitytype','recurringtype','parent_id','description', 'location', 'creator', 'modifiedby', 'common_memo'));
		$query = $queryGenerator->getQuery();

		$query.= " AND vtiger_activity.activitytype NOT IN ('Emails','Task') AND ";
		$hideCompleted = $currentUser->get('hidecompletedevents');
		if($hideCompleted)
			$query.= "vtiger_activity.eventstatus != 'HELD' AND ";

		if(!empty($conditions)) {
			/** @var string $decodedConditions conditions は「JSON 文字列」をさらに JSON にしたもの */
			$decodedConditions = Zend_Json::decode($conditions);
			/** @var array<string, string> $conditions */
			$conditions = Zend_Json::decode($decodedConditions);
			$query .=  $this->generateCalendarViewConditionQuery($conditions).'AND ';
		}
		
		$query.= " date_start <= ? AND due_date >= ?";
		
		if(empty($userid)){
			$eventUserId  = $currentUser->getId();
		}else{
			$eventUserId = $userid;
		}
		$userIds = array_merge(array($eventUserId), $this->getGroupsIdsForUsers($eventUserId));
		
		$query.= " AND vtiger_crmentity.smownerid IN (".  generateQuestionMarks($userIds).")";
		
		$params = array($dbEndDate, $dbStartDate, $userIds);
		$queryResult = $db->pquery($query, $params);

		$creatorfield = Vtiger_Field_Model::getInstance('creator', $moduleModel);

		while($record = $db->fetchByAssoc($queryResult)){
			if(!array_key_exists((string) $record['smownerid'], $this->cacheUser)) {
				$this->cacheUser[$record['smownerid']] = Vtiger_Functions::getUserRecordLabel($record['smownerid']);
			}
			if(!array_key_exists((string) $record['smcreatorid'], $this->cacheUser)) {
				$this->cacheUser[$record['smcreatorid']] = Vtiger_Functions::getUserRecordLabel($record['smcreatorid']);
			}
			if(!array_key_exists((string) $record['modifiedby'], $this->cacheUser)) {
				$this->cacheUser[$record['modifiedby']] = Vtiger_Functions::getUserRecordLabel($record['modifiedby']);
			}
			$item = array();
			$crmid = $record['activityid'];
			$visibility = $record['visibility'];
			$activitytype = $record['activitytype'];
			$status = $record['eventstatus'];
			$ownerId = $record['smownerid'];
			$item['id'] = $crmid;
			$item['visibility'] = $visibility;
			$item['activitytype'] = vtranslate($activitytype, 'Events');
			$item['status'] = $status;
			$recordBusy = true;
			if(in_array($ownerId, $groupsIds)) {
				$recordBusy = false;
			} else if($ownerId == $currentUser->getId()){
				$recordBusy = false;
			}
			// if the user is having view all permission then it should show the record
			// as we are showing in detail view
			if($profileGlobalPermission[1] ==0 || $profileGlobalPermission[2] ==0) {
				$recordBusy = false;
			}

			$recurringCheck = false;
			if($record['recurringtype'] != '' && $record['recurringtype'] != '--None--') {
				$recurringCheck = true;
			}
			$item['recurringcheck'] = $recurringCheck;

			if(!$currentUser->isAdminUser() && $visibility == 'Private' && $userid && $userid != $currentUser->getId() && $recordBusy) {
				$item['title'] = decode_html($userName).' - '.decode_html(vtranslate('Busy','Events')).'*';
				$item['url']   = '';
			} else {
				$item['title'] = decode_html($record['subject']).' - ('.decode_html(vtranslate($record['eventstatus'],'Calendar')).')';
				//編集画面へ遷移するJavascriptを設定
				$item['url']   = sprintf('javascript:Calendar_Calendar_Js.editCalendarEventFromContent(%s,%s)', $crmid, $recurringCheck);
				$item['description'] = $record['description'];
				$item['common_memo'] = $record['common_memo'];
			}

			$dateTimeFieldInstance = new DateTimeField($record['date_start'].' '.$record['time_start']);
			$userDateTimeString = $dateTimeFieldInstance->getDisplayDateTimeValue($currentUser);
			$dateTimeComponents = explode(' ',$userDateTimeString);
			$dateComponent = $dateTimeComponents[0];
			//Conveting the date format in to Y-m-d.since full calendar expects in the same format
			/** @var string $userDateFormat */
			$userDateFormat = $currentUser->get('date_format');
			$dataBaseDateFormatedString = DateTimeField::__convertToDBFormat($dateComponent, $userDateFormat);
			$item['start'] = $dataBaseDateFormatedString.' '. $dateTimeComponents[1];

			$dateTimeFieldInstance = new DateTimeField($record['due_date'].' '.$record['time_end']);
			$userDateTimeString = $dateTimeFieldInstance->getDisplayDateTimeValue($currentUser);
			$dateTimeComponents = explode(' ',$userDateTimeString);
			$dateComponent = $dateTimeComponents[0];
			//Conveting the date format in to Y-m-d.since full calendar expects in the same format
			/** @var string $userDateFormat */
			$userDateFormat = $currentUser->get('date_format');
			$dataBaseDateFormatedString = DateTimeField::__convertToDBFormat($dateComponent, $userDateFormat);
			$item['end']   =  $dataBaseDateFormatedString.' '. $dateTimeComponents[1];

			$item['className'] = $cssClass;
			if(preg_match('/ 00:00/', $item['start']) && preg_match('/ 00:00/', $item['end'])) {
				$item['allDay'] = true;	
				if($item['start'] != $item['end']) {
					$end = new DateTime($item['end']);
					$end->modify('+1 days');
					$item['end'] = $end->format('Y-m-d').' 00:00:00';
				}
			} else {
				$item['allDay'] = false;
			}
			$item['color'] = $color;
			$item['textColor'] = $textColor;
			$item['module'] = $moduleModel->getName();
			$item['userid'] = $eventUserId;
			$item['fieldName'] = 'date_start,due_date';
			$item['conditions'] = '';
			if(!empty($conditions)) {
				$item['conditions'] = Zend_Json::encode(Zend_Json::encode($conditions));
			}

			$item['assigned_user_id'] = $this->cacheUser[$record['smownerid']];
			$item['creator'] = $this->cacheUser[$record['smcreatorid']];
			$item['creator_field_label'] = vtranslate($creatorfield->get('label'));
			$item['modifiedby'] = $this->cacheUser[$record['modifiedby']];
			$item['modifiedby_field_label'] = vtranslate('Last Modified By', 'Events');
			if(!empty($record['crmid'])) {
				if(!array_key_exists($record['crmid'], $this->cacheParent)) {
					$this->cacheParent[$record['crmid']] = Vtiger_Functions::getCRMRecordLabel($record['crmid']);
					$this->cacheModule[$record['related_module']] = Vtiger_Functions::getCRMRecordType($record['crmid']);
				}
				$item['parent_id'] = $this->cacheParent[$record['crmid']];
				$item['related_id'] = $record['crmid'];
				$item['related_module'] = $this->cacheModule[$record['related_module']];
			} else {
				$item['parent_id'] = '';
				$item['related_id'] = '';
				$item['related_module'] = '';
			}
			$item['location'] = $record['location'];

			$inviteeDetails = $this->getInviteeNames($record['activityid']);
			$group = Settings_Groups_Record_Model::getInstance($ownerId);
			if(!empty($group)) {
				$inviteeDetails[$ownerId] = $group->getName();
			}
			if(php7_count($inviteeDetails) > 0) {
				$inviteeMessage = '';
				// ID が null のときは、array_key_exists() と同じく '' のキーとして調べる
				if(count($inviteeDetails) == 1 && array_key_exists($currentUser->getId() ?? '', $inviteeDetails)) {
					$inviteeMessage = '';
				} else {
					$inviteeMessage = implode(', ', $inviteeDetails);
				}
				$item['invitees_field_label'] = vtranslate('LBL_INVITE_USERS', 'Events');
				$item['invitees'] = $inviteeMessage;
			}

			$result[] = $item;
		}
	}

	/**
	 * @param string $start
	 * @param string $end
	 * @param array<int|string, list<array<string, mixed>>> $result
	 * @param array<int|string, string> $data ユーザー ID => 背景色,文字色,グループかどうか
	 * @return void
	 */
	protected function pullMultipleEvents($start, $end, &$result, $data) {

		foreach ($data as $id=>$backgroundColorAndTextColor) {
			$userEvents = array();
			$colorComponents = explode(',',$backgroundColorAndTextColor);
			$this->pullEvents($start, $end, $userEvents ,$id, $colorComponents[0], $colorComponents[1], $colorComponents[2]);
			$result[$id] = $userEvents;
		}
	}

	/**
	 * @param string $start
	 * @param string $end
	 * @param list<array<string, mixed>> $result
	 * @param string|null $color
	 * @param string $textColor
	 * @param int|string|null $userid
	 * @return void
	 */
	protected function pullTasks($start, $end, &$result, $color = null,$textColor = 'white',$userid = null) {
		$user = Users_Record_Model::getCurrentUserModel();
		$db = PearDatabase::getInstance();
		if (empty($userid)) {
			$userid = $user->getId();
		}

		$moduleModel = Vtiger_Module_Model::getInstance('Calendar');
		$userAndGroupIds = array_merge(array($userid),$this->getGroupsIdsForUsers($userid));
		$queryGenerator = new QueryGenerator($moduleModel->get('name'), $user);

		$queryGenerator->setFields(array('activityid','subject', 'taskstatus','activitytype', 'date_start','time_start','due_date','time_end','id', 'assigned_user_id','parent_id','description','visibility','taskpriority'));
		$query = $queryGenerator->getQuery();

		$currentUser = Users_Record_Model::getCurrentUserModel();
		$groupsIds = Vtiger_Util_Helper::getGroupsIdsForUsers($currentUser->getId());
		require('user_privileges/user_privileges_'.$currentUser->id.'.php');
		require('user_privileges/sharing_privileges_'.$currentUser->id.'.php');
		/** @var array<int, int> $profileGlobalPermission */

		$query.= " AND vtiger_activity.activitytype = 'Task' AND ";
		$hideCompleted = $currentUser->get('hidecompletedevents');
		if($hideCompleted)
			$query.= "vtiger_activity.status != 'Completed' AND ";
		$query.= " ((date_start >= ? AND due_date < ? ) OR ( due_date >= ? ))";
		$params=array($start,$end,$start);
		$userIds = $userAndGroupIds;
		$query.= " AND vtiger_activity.smownerid IN (".generateQuestionMarks($userIds).")";
		$params=array_merge($params,$userIds);
		$queryResult = $db->pquery($query,$params);

		while($record = $db->fetchByAssoc($queryResult)){
			if(!array_key_exists((string) $record['smownerid'], $this->cacheUser)) {
				$this->cacheUser[$record['smownerid']] = Vtiger_Functions::getUserRecordLabel($record['smownerid']);
			}

			$item = array();
			$visibility = $record['visibility'];
			$item['visibility'] = $visibility;
			$ownerId = $record['smownerid'];
			$recordHidden = true;
			if(in_array($ownerId, $groupsIds)) {
				$recordHidden = false;
			} else if($ownerId == $currentUser->getId()){
				$recordHidden = false;
			}
			// if the user is having view all permission then it should show the record
			// as we are showing in detail view
			if($profileGlobalPermission[1] ==0 || $profileGlobalPermission[2] ==0) {
				$recordHidden = false;
			}

			/** @var string $taskpriority */
			$taskpriority = $record['priority'];
			if (!empty($taskpriority)) {
				$taskpriority = '('.decode_html(vtranslate($taskpriority, 'Calendar')).') ';
			}

			$crmid = $record['activityid'];
			if(!$currentUser->isAdminUser() && $visibility == 'Private' && $userid && $userid != $currentUser->getId() && $recordHidden) {
				continue;
			} else if ($userid && $userid != $currentUser->getId()) {
				$item['title'] = $taskpriority.decode_html($record['subject']).' - ('.decode_html(vtranslate($record['status'],'Calendar')).')';
				$item['url']   = '';
			} else {
				$item['title'] = $taskpriority.decode_html($record['subject']).' - ('.decode_html(vtranslate($record['status'],'Calendar')).')';
				$item['url']   = sprintf('index.php?module=Calendar&view=Detail&record=%s', $crmid);
			}

			$item['status'] = $record['status'];
			$item['activitytype'] = vtranslate($record['activitytype'], 'Calendar');
			$item['id'] = $crmid;
			$dateTimeFieldInstance = new DateTimeField($record['date_start'].' '.$record['time_start']);
			$userDateTimeString = $dateTimeFieldInstance->getDisplayDateTimeValue();
			$dateTimeComponents = explode(' ',$userDateTimeString);
			$dateComponent = $dateTimeComponents[0];
			//Conveting the date format in to Y-m-d.since full calendar expects in the same format
			/** @var string $userDateFormat */
			$userDateFormat = $user->get('date_format');
			$dataBaseDateFormatedString = DateTimeField::__convertToDBFormat($dateComponent, $userDateFormat);
			$item['start'] = $dataBaseDateFormatedString.' '. $dateTimeComponents[1];

			$dueDate = new DateTime($record['due_date'].' '.$record['time_end']);
			$dueDate = $dueDate->modify('+1 day')->format('Y-m-d');
			$dateTimeFieldInstance = new DateTimeField($dueDate.' '.$record['time_start']);
			$userDateTimeString = $dateTimeFieldInstance->getDisplayDateTimeValue();
			$dateTimeComponents = explode(' ',$userDateTimeString);
			$dateComponent = $dateTimeComponents[0];
			//Conveting the date format in to Y-m-d.since full calendar expects in the same format
			/** @var string $userDateFormat */
			$userDateFormat = $user->get('date_format');
			$dataBaseDateFormatedString = DateTimeField::__convertToDBFormat($dateComponent, $userDateFormat);
			$item['end']   = $dataBaseDateFormatedString.' '. $dateTimeComponents[1];

			$item['color'] = $color;
			$item['textColor'] = $textColor;
			$item['module'] = $moduleModel->getName();
			$item['allDay'] = true;
			$item['fieldName'] = 'date_start,due_date';
			$item['conditions'] = '';

			if ($userid) {
				$item['userid'] = $userid;
			}

			if(!empty($record['parent_id'])) {
				$item['parent_id'] = Vtiger_Functions::getCRMRecordLabel($record['parent_id']);
			} else {
				$item['parent_id'] = '';
			}

			$ownerId = $record['smownerid'];
			$item['assigned_user_id'] = $this->cacheUser[$record['smownerid']];
			$item['description'] = $record['description'];

			$inviteeDetails = $this->getInviteeNames($record['activityid']);
			$group = Settings_Groups_Record_Model::getInstance($ownerId);
			if(!empty($group)) {
				$inviteeDetails[$ownerId] = $group->getName();
			}
			if(php7_count($inviteeDetails) > 0) {
				$inviteeMessage = '';
				// ID が null のときは、array_key_exists() と同じく '' のキーとして調べる
				if(count($inviteeDetails) == 1 && array_key_exists($currentUser->getId() ?? '', $inviteeDetails)) {
					$inviteeMessage = '';
				} else {
					$inviteeMessage = implode(', ', $inviteeDetails);
				}
				$item['invitees_field_label'] = vtranslate('LBL_INVITE_USERS', 'Events');
				$item['invitees'] = $inviteeMessage;
			}

			$result[] = $item;
		}
	}

	/**
	 * @param int|string|null $activityid
	 * @return array<int|string, string|null> ユーザー ID => 名前（グループ名は null のことがある）
	 */
	private function getInviteeNames($activityid) {
		global $adb;

		$inviteeDetails = array();

		$sql = "SELECT
					i.*,
					u.first_name,
					u.last_name
				FROM
					vtiger_invitees i
					INNER JOIN vtiger_users u ON u.id = i.inviteeid
				WHERE
					i.activityid=(SELECT invitee_parentid FROM vtiger_activity WHERE activityid = ?)";

		$result = $adb->pquery($sql, array($activityid));
		$num_rows = $adb->num_rows($result);

		for($i=0; $i<$num_rows; $i++) {
			/** @var string $userid inviteeid 列は NOT NULL */
			$userid = $adb->query_result($result, $i, 'inviteeid');
			$name = $adb->query_result($result, $i, 'last_name').''.$adb->query_result($result, $i, 'first_name');
			if(empty($name)) {
				$group = Settings_Groups_Record_Model::getInstance($userid);
				// グループも見つからないときは空の名前のままにする
				if ($group) {
					$name = $group->getName();
				}
			}
			$inviteeDetails[$userid] = $name;
		}

		return $inviteeDetails;
	}
}
