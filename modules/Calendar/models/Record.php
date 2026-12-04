<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/
vimport('~~include/utils/RecurringType.php');

class Calendar_Record_Model extends Vtiger_Record_Model {

/**
	 * Function returns the Entity Name of Record Model
	 * @return string
	 */
	function getName() {
		$name = $this->get('subject');
		if(empty($name)) {
			$name = parent::getName();
		}
		return $name;
	}

	/**
	 * Function to insert details about reminder in to Database
	 * @param int|string $reminderSent 0 または 1
	 * @param int|string $recurId
	 * @param string $reminderMode like edit/delete
	 * @return void
	 */
	public function setActivityReminder($reminderSent = 0, $recurId = '', $reminderMode = '') {
		/** @var Activity $moduleInstance */
		$moduleInstance = CRMEntity::getInstance($this->getModuleName());
		/** @var int|string $reminderTime リマインダーの分数 */
		$reminderTime = $this->get('reminder_time');
		$moduleInstance->activity_reminder($this->getId(), $reminderTime, $reminderSent, $recurId, $reminderMode);
	}

	/**
	 * Function returns the Module Name based on the activity type
	 * @return string
	 */
	function getType() {
		$activityType = $this->get('activitytype');
		if($activityType == 'Task') {
			return 'Calendar';
		}
		return 'Events';
	}

	/**
	 * Function to get the Detail View url for the record
	 * @return string - Record Detail View Url
	 */
	public function getDetailViewUrl() {
		$module = $this->getModule();
		return 'index.php?module=Calendar&view='.$module->getDetailViewName().'&record='.$this->getId();
	}

	/**
	 * Function returns recurring information for EditView
	 * @param Vtiger_Request|bool $request
	 * @return array<string, mixed> - which contains recurring Information
	 */
	public function getRecurrenceInformation($request = false) {
		$recurringObject = $this->getRecurringObject();

		// true を渡すと元も get() の呼び出しで Error になっていた
		if ($request instanceof Vtiger_Request && !$request->get('id') && $request->get('repeat_frequency')) {
			$recurringObject = getrecurringObjValue();
		}

		$recurringData = array();
		if ($recurringObject) {
			$recurringData['recurringcheck'] = 'Yes';
			$recurringData['repeat_frequency'] = $recurringObject->getRecurringFrequency();
			$recurringData['eventrecurringtype'] = $recurringObject->getRecurringType();
			// 繰り返しの終了日は RecurringType のコンストラクタで常に作られる
			$recurringEndDate = $recurringObject->getRecurringEndDate(); 
			$recurringData['recurringenddate'] = $recurringEndDate->get_formatted_date(); 
			$recurringInfo = $recurringObject->getUserRecurringInfo();

			// getUserRecurringInfo() が設定しないキーは、元も未定義の要素として null を読んでいた
			if ($recurringObject->getRecurringType() == 'Weekly') {
				$daysOfWeekToRepeat = $recurringInfo['dayofweek_to_repeat'] ?? array();
				$noOfDays = php7_count($daysOfWeekToRepeat);
				for ($i = 0; $i < $noOfDays; ++$i) {
					$recurringData['week'.$daysOfWeekToRepeat[$i]] = 'checked';
				}
			} elseif ($recurringObject->getRecurringType() == 'Monthly') {
				$recurringData['repeatMonth'] = $recurringInfo['repeatmonth_type'] ?? null;
				if (($recurringInfo['repeatmonth_type'] ?? null) == 'date') {
					$recurringData['repeatMonth_date'] = $recurringInfo['repeatmonth_date'] ?? null;
				} else {
					$recurringData['repeatMonth_daytype'] = $recurringInfo['repeatmonth_daytype'] ?? null;
					$recurringData['repeatMonth_day'] = $recurringInfo['dayofweek_to_repeat'][0] ?? null;
				}
			}
		} else {
			$recurringData['recurringcheck'] = 'No';
		}
		return $recurringData;
	}

	/**
	 * @return void
	 */
	function save() {
		//Time should changed to 24hrs format
		$_REQUEST['time_start'] = Vtiger_Time_UIType::getTimeValueWithSeconds($_REQUEST['time_start']);
		$_REQUEST['time_end'] = Vtiger_Time_UIType::getTimeValueWithSeconds($_REQUEST['time_end']);
		parent::save();
	}
	
	/**
	 * Function to delete the current Record Model
	 * @return list<int|string|null> 削除したレコードの ID（getId() の値を含む）
	 */
	public function delete() {
		$adb = PearDatabase::getInstance();
		$recurringEditMode = $this->get('recurringEditMode');
		$deletedRecords = array();
		if(!empty($recurringEditMode) && $recurringEditMode != 'current') {
			$recurringRecordsList = $this->getRecurringRecordsList();
			// getRecurringRecordsList() は必ず 1 件の要素を返す
			$parentRecurringId = null;
			$childRecords = array();
			foreach($recurringRecordsList as $parent=>$childs) {
				$parentRecurringId = $parent;
				$childRecords = $childs;
			}
			if($recurringEditMode == 'future') {
				$parentKey = array_keys($childRecords, $this->getId());
				$childRecords = array_slice($childRecords, $parentKey[0]);
			}
			foreach($childRecords as $record) {
				/** @var Calendar_Record_Model $recordModel */
				$recordModel = $this->getInstanceById($record, $this->getModuleName());
				$adb->pquery("DELETE FROM vtiger_activity_recurring_info WHERE activityid=? AND recurrenceid=?", array($parentRecurringId, $record));
				$inviteeDeletedRecords = $recordModel->deleteInviteeRecord();
				$deletedRecords = array_merge($deletedRecords, $inviteeDeletedRecords);
				$recordModel->getModule()->deleteRecord($recordModel);
				$deletedRecords[] = $record;
			}
		} else {
			// 確認ダイアログを経由しない削除（一括削除・関連リストからの削除など）でも、
			// 削除した回を系列に残さない。残すと以降の更新で回と活動の対応がずれる
			vimport('~~/modules/Calendar/RepeatEvents.php');
			Calendar_RepeatEvents::removeFromSeries($this->getId());
			$inviteeDeletedRecords = $this->deleteInviteeRecord();
			$deletedRecords = array_merge($deletedRecords, $inviteeDeletedRecords);
			$this->getModule()->deleteRecord($this);
			$deletedRecords[] = $this->getId();
		}
		return $deletedRecords;
	}

	/**
	 * Function to get recurring information for the current record in detail view
	 * @return array<string, mixed> - which contains Recurring Information
	 */
	public function getRecurringDetails() {
		$recurringObject = $this->getRecurringObject();
		$recurringEndDate = null;
		if ($recurringObject) {
			$recurringInfoDisplayData = $recurringObject->getDisplayRecurringInfo();
			$recurringInfoDisplayData['recurringcheck_raw'] = 'Yes';
			$recurringEndDate = $recurringObject->getRecurringEndDate();
		} else {
			// 未定義のまま参照して null になっていたため、同じ値で初期化しておく
			$currentModule = null;
			$recurringInfoDisplayData['recurringcheck'] = vtranslate('LBL_NO', $currentModule);
			$recurringInfoDisplayData['recurringcheck_raw'] = 'No';
			$recurringInfoDisplayData['repeat_str'] = '';
		}
		if(!empty($recurringEndDate)){
			$recurringInfoDisplayData['recurringenddate'] = $recurringEndDate->get_formatted_date();
		}

		return $recurringInfoDisplayData;
	}

	/**
	 * Function to get the recurring object
	 * @return RecurringType|false - recurring object
	 */
	public function getRecurringObject() {
		$db = PearDatabase::getInstance();
		$query = 'SELECT vtiger_recurringevents.*, vtiger_activity.date_start, vtiger_activity.time_start, vtiger_activity.due_date, vtiger_activity.time_end FROM vtiger_recurringevents
					INNER JOIN vtiger_activity ON vtiger_activity.activityid = vtiger_recurringevents.activityid
					WHERE vtiger_recurringevents.activityid = ?';
		$result = $db->pquery($query, array($this->getId()));
		if ($db->num_rows($result)) {
			return RecurringType::fromDBRequest($db->query_result_rowdata($result, 0));
		}
		return false;
	}

	/**
	 * Function updates the Calendar Reminder popup's status
	 * @param int $status
	 * @return void
	 */
	public function updateReminderStatus($status=1) {
		$db = PearDatabase::getInstance();
		$db->pquery("UPDATE vtiger_activity_reminder_popup set status = ? where recordid = ?", array($status, $this->getId()));

	}
	/**
	 * Function to get parent recurring event Id
	 * @return string|null
	 */
	public function getParentRecurringRecord() {
		$adb = PearDatabase::getInstance();
		$recordId = $this->getId();
		$result = $adb->pquery("SELECT * FROM vtiger_activity_recurring_info WHERE activityid=? OR activityid = (SELECT activityid FROM vtiger_activity_recurring_info WHERE recurrenceid=?) LIMIT 1", array($recordId, $recordId));
		$parentRecurringId = $adb->query_result($result, 0,"activityid");
		return $parentRecurringId;
	}
	
	/**
	 * Function to get recurring records list
	 * @return array<int|string, list<string|null>> 系列の親 ID => 系列の回の ID（系列が無いと親 ID は空文字になる）
	 */
	public function getRecurringRecordsList() {
		$adb = PearDatabase::getInstance();
		$recurringRecordsList = array();
		$recordId = $this->getId();
		$result = $adb->pquery("SELECT * FROM vtiger_activity_recurring_info WHERE activityid=? OR activityid = (SELECT activityid FROM vtiger_activity_recurring_info WHERE recurrenceid=?)", array($recordId, $recordId));
		$noofrows = $adb->num_rows($result);
		/** @var string|null $parentRecurringId */
		$parentRecurringId = $adb->query_result($result, 0,"activityid");
		$childRecords = array();
		for($i=0; $i<$noofrows; $i++) {
			/** @var string|null $childRecord */
			$childRecord = $adb->query_result($result, $i,"recurrenceid");
			$childRecords[] = $childRecord;
		}
		$recurringRecordsList[$parentRecurringId] = $childRecords;
		return $recurringRecordsList;
	}
	/**
	 * 繰り返し予定の send_mail を系列全体に同期する
	 * @param int|string $sendMailValue 0 または 1
	 * @return void
	 */
	public function syncRecurringSendMail($sendMailValue) {
		global $adb;
		$recordId = $this->getId();
		if (empty($recordId)) {
			return;
		}
		// 現在レコードを、その日の親予定IDに正規化する
		$currentResult = $adb->pquery("SELECT activityid, invitee_parentid FROM vtiger_activity WHERE activityid = ?", array($recordId));
		if ($adb->num_rows($currentResult) <= 0) {
			return;
		}
		$currentActivityId = $adb->query_result($currentResult, 0, 'activityid');
		$currentInviteeParentId = $adb->query_result($currentResult, 0, 'invitee_parentid');
		$currentParentId = !empty($currentInviteeParentId) ? $currentInviteeParentId : $currentActivityId;
		// 繰り返し系列の全レコードIDを取得
		$recurringRecordsList = $this->getRecurringRecordsList();
		$seriesRecordIds = array();
		if (!empty($recurringRecordsList)) {
			foreach ($recurringRecordsList as $parent => $childs) {
				$seriesRecordIds[] = $parent;
				if (!empty($childs)) {
					foreach ($childs as $childId) {
						$seriesRecordIds[] = $childId;
					}
				}
			}
		}
		if (empty($seriesRecordIds)) {
			$seriesRecordIds[] = $currentParentId;
		}
		$seriesRecordIds = array_values(array_unique(array_filter($seriesRecordIds)));
		// 各レコードIDを、その日の親予定IDに正規化する
		$parentIds = array();
		if (!empty($seriesRecordIds)) {
			$result = $adb->pquery("SELECT activityid, invitee_parentid FROM vtiger_activity WHERE activityid IN (".generateQuestionMarks($seriesRecordIds).")", $seriesRecordIds);
			$numRows = $adb->num_rows($result);
			for ($i = 0; $i < $numRows; $i++) {
				$activityId = $adb->query_result($result, $i, 'activityid');
				$inviteeParentId = $adb->query_result($result, $i, 'invitee_parentid');
				$parentIds[] = !empty($inviteeParentId) ? $inviteeParentId : $activityId;
			}
		}
		$parentIds[] = $currentParentId;
		$parentIds = array_values(array_unique(array_filter($parentIds)));
		// 各日の親予定と、その親に紐づく現存子予定をまとめて更新する
		foreach ($parentIds as $parentId) {
			$adb->pquery("UPDATE vtiger_activity SET send_mail = ? WHERE deleted = 0 AND (activityid = ? OR invitee_parentid = ?)", array($sendMailValue, $parentId, $parentId));
		}
	}
	/**
	 * Function to get recurring enabled for record
	 * @return bool
	 */
	public function isRecurringEnabled() {
		$recurringInfo = $this->getRecurringDetails();
		if($recurringInfo['recurringcheck'] == 'Yes') {
			return true;
		}
		return false;
	}
	
	/**
	 * @return list<string|null> 削除した招待コピーの活動 ID（query_result() の値）
	 */
	public function deleteInviteeRecord() {
		global $adb;
		$deletedRecords = array();

		$result = $adb->pquery("SELECT
									a.activityid
								FROM
									vtiger_activity a
									INNER JOIN vtiger_crmentity c ON c.crmid = a.activityid
								WHERE
									c.deleted = 0
									AND a.invitee_parentid = (SELECT a2.invitee_parentid FROM vtiger_activity a2 WHERE a2.activityid = ?)
		", array($this->getId()));

		for($i=0; $i<$adb->num_rows($result); $i++) {
			$activityid = $adb->query_result($result, $i, "activityid");

			if($activityid == $this->getId()) {
				continue;
			}

			$recordModel = Vtiger_Record_Model::getInstanceById($activityid);

			$adb->pquery("DELETE FROM vtiger_activity_recurring_info WHERE recurrenceid=?", array($recordModel->getId()));
			$recordModel->getModule()->deleteRecord($recordModel);
			$deletedRecords[] = $activityid;
		}
		return $deletedRecords;
	}

	// 共同参加者のカレンダーidを取得する関数
	// deleteInviteeRecord()にて削除するカレンダーが対象
	/**
	 * @param int|string $id
	 * @return list<mixed>
	 */
	public function getInviteeRecordById($id) {
		global $adb;
		
		$result = $adb->pquery("SELECT
									a.activityid
								FROM
									vtiger_activity a
									INNER JOIN vtiger_crmentity c ON c.crmid = a.activityid
								WHERE
									c.deleted = 0
									AND a.invitee_parentid = (SELECT a2.invitee_parentid FROM vtiger_activity a2 WHERE a2.activityid = ?)
		", array($id));

		$recordids = array();
		for($i=0; $i<$adb->num_rows($result); $i++) {
			$recordids[] = $adb->query_result($result, $i, 'activityid');
		}

		return $recordids;
	}

	/**
	 * @return mixed false か、vtiger_activity.allday の値
	 */
	public function isAllDay() {
		global $adb;
		$isAllDay = false;

		$result = $adb->pquery("SELECT allday FROM vtiger_activity WHERE activityid = ?", array($this->getId()));
		if($adb->num_rows($result) > 0) {
			$isAllDay = $adb->query_result($result, 0, "allday");
		}

		return $isAllDay;
	}

	// HTMLタグを除外してDescriptionのデータを取得する
	/**
	 * @return string
	 */
	public function getPlainTextDescription(){
		/** @var string|null $description 説明（未入力なら null） */
		$description = $this->get('description');
		$html = html_entity_decode((string) $description, ENT_QUOTES, 'UTF-8');
		// 置き換えに失敗した（null）ときは、strip_tags() と同じく空として扱う
		$plainText = trim(strip_tags((string) preg_replace('/<(head|title|style|script)[^>]*>.*?<\/\\1>/si', '', $html)));
		return nl2br($plainText);
	}
}
