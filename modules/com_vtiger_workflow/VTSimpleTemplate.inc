<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
class VTSimpleTemplate{

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var VTEntityCache */
	public $cache;
	/** @var VTWorkflowEntity 差し込み元のレコード */
	public $parent;
	/** @var string|null 差し込みタグ（$項目名 など）を含むテンプレート */
	public $template;

	/**
	 * @param string|null $templateString
	 */
	function __construct($templateString){
		$this->template = $templateString;
	}

	/**
	 * @param VTEntityCache $entityCache
	 * @param string $entityId Webservice ID
	 * @return string|null テンプレートが null のときは null
	 */
	function render($entityCache, $entityId){
		$this->cache = $entityCache;
		$this->parent = $this->cache->forId($entityId);
		return $this->parseTemplate();
	}

	/**
	 * @param array<int, string> $match
	 * @return mixed 差し込む値
	 */
	private function matchHandler($match){
		preg_match('/\((\w+) : \(([_\w]+)\) (\w+)\)/', $match[1], $matches);
		if ($match[1] == 'logo') {
			return $this->getMetaValue($match[1]);
		}
		// render() で必ず parent を設定してから呼ぶ（VTEntityCache::forId() は常にオブジェクトを返す）
		if(count($matches)==0){
			$fieldname = $match[1];

			//To handle comments for this module
			if (in_array($fieldname, array('lastComment', 'last5Comments', 'allComments'))) {
				return $this->getComments($this->parent->getModuleName(), $fieldname, $this->parent->getId());
			}

			// レコードを取得できなかったときは null。値を読むだけなので空の配列と同じに扱う
			$data = $this->parent->getData() ?? array();

			if(isset($data[$fieldname]) || $fieldname === '_DATE_FORMAT_') {
				if($this->useValue($data, $fieldname)){
					/** @var string|int|float|null $fieldValue 項目の値（vtws_retrieve() の値は DB の文字列。ワークフローの項目更新で数値が入ることもある） */
					$fieldValue = $data[$fieldname];
					$result = $this->transformToUserFormat($this->parent->getModuleName(), $fieldname, $fieldValue);
				} else {
					$result ='';
				}
			} else {
				$result ='$'.$fieldname;
			}
		}else{
			list($full, $referenceField, $referenceModule, $fieldname) = $matches;
			if($referenceModule === '__VtigerMeta__' || $fieldname === 'dbLabel') {
				$result = $this->getMetaValue($fieldname);
			} else if ('__VtigerCompany__' == $referenceModule) { 
				$result = $this->getCompanySetting($fieldname); 
			}else{
				/** @var string|null $referenceId 参照項目の値（Webservice ID。contact_id はカンマ区切りの複数） */
				$referenceId = $this->parent->get($referenceField);
				if($referenceId==null){
					$result="";
				}else{
					//To handle comments for this reference module
					if (in_array($fieldname, array('lastComment', 'last5Comments', 'allComments'))) {
						return $this->getComments($referenceModule, $fieldname, $referenceId);
					}

					if ($referenceField === 'contact_id') {
						$referenceIdsList = explode(',', $referenceId);
						$parts = array();
						foreach ($referenceIdsList as $referenceId) {
							$entity = $this->cache->forId($referenceId);
							$data = $entity->getData() ?? array();
							if($this->useValue($data, $fieldname)) {
								/** @var string|int|float|null $fieldValue */
								$fieldValue = $data[$fieldname];
								$parts[] = $this->transformToUserFormat($referenceModule, $fieldname, $fieldValue);
							}
						}
						return implode(',', $parts);
					}
					$entity = $this->cache->forId($referenceId);
					if($referenceModule==="Users" && $entity->getModuleName()=="Groups"){
						list($groupEntityId, $groupId) = vtws_getIdComponents($referenceId);

						require_once('include/utils/GetGroupUsers.php');
						$ggu = new GetGroupUsers();
						$ggu->getAllUsersInGroup($groupId);

						//Clearing static cache for sub groups
						GetGroupUsers::$groupIdsList = array();

						$users = $ggu->group_users;
						$parts = Array();
						foreach($users as $userId){
							$refId = vtws_getWebserviceEntityId("Users", $userId);
							$entity = $this->cache->forId($refId);
							$data = $entity->getData() ?? array();
							if($this->useValue($data, $fieldname)){
								/** @var string|int|float|null $fieldValue */
								$fieldValue = $data[$fieldname];
								$parts[] = $this->transformToUserFormat($referenceModule, $fieldname, $fieldValue);
							}
						}
						$result = implode(",", $parts);

					} elseif($entity->getModuleName()===$referenceModule){
						$data = $entity->getData() ?? array();
						if($this->useValue($data, $fieldname)){
							$handler = vtws_getModuleHandlerFromName($referenceModule, $this->cache->user);
							$meta = $handler->getMeta();
							$referenceFieldList = $meta->getReferenceFieldDetails();
							if(array_key_exists($fieldname,$referenceFieldList)) {
								/** @var string $webserviceId 参照項目の値（Webservice ID） */
								$webserviceId = $data[$fieldname];
								$idComponents = vtws_getIdComponents($webserviceId);
								if($fieldname == 'currency_id' && $referenceModule == 'Users') {
									$result = decode_html(getCurrencyName($idComponents[1]));
								} else {
									$result = decode_html(Vtiger_Util_Helper::getRecordName($idComponents[1]));
								}
							}else{
								/** @var string|int|float|null $fieldValue */
								$fieldValue = $data[$fieldname];
								$result = $this->transformToUserFormat($referenceModule, $fieldname, $fieldValue);
							}
						}else{
							$result = '';
						}
					}else{
						$result = '';
					}
				}
			}
		}
		return $result;

	}

	/**
	 * @param array<string, mixed> $data
	 * @param string $fieldname
	 * @return bool
	 */
	protected function useValue($data, $fieldname) {
		return true;
	}

	/**
	 * @return string|null
	 */
	function parseTemplate(){
		// テンプレートが null のときは '' として置き換える（以前も null は '' として扱われていた）
		return preg_replace_callback('/\\$(\w+|\((\w+) : \(([_\w]+)\) (\w+)\))/', array($this,"matchHandler"), (string) $this->template);
	}

	/**
	 * @param string $fieldname
	 * @return mixed
	 */
	function getCompanySetting($fieldname) {
		// 会社の情報（vtiger_organizationdetails）の列の値。無い列は null
		return Settings_Vtiger_CompanyDetails_Model::getInstance()->get($fieldname);
	}

	/**
	 * @param string $fieldname
	 * @return mixed
	 */
	function getMetaValue($fieldname){
		require_once 'config.inc.php';
		global $site_URL, $PORTAL_URL, $current_user, $HELPDESK_SUPPORT_NAME, $HELPDESK_SUPPORT_EMAIL_ID;
		switch($fieldname){
			case 'date'					:   $ownerId = $this->getOwnerId();
											$ownerObject = new Users();
											$ownerObject->retrieveCurrentUserInfoFromFile($ownerId);

											$date = new DateTimeField(null);
											return $date->getDisplayDate($ownerObject);
			case 'time'					:	$ownerId = $this->getOwnerId();
											$ownerObject = new Users();
											$ownerObject->retrieveCurrentUserInfoFromFile($ownerId);

											$date = new DateTimeField(null);
											$time = $date->getDisplayTime($ownerObject);
											return Vtiger_Util_Helper::convertTimeIntoUsersDisplayFormat($time);
			case 'dbtimezone'			:	return DateTimeField::getDBTimeZone();
			case 'usertimezone'			:	$ownerId = $this->getOwnerId();

											if (!$ownerId && ($this->parent->moduleName == "PriceBooks" || $this->parent->moduleName == "Faq")) {
												/** @var string|null $modifiedbyWsId 更新者の Webservice ID */
												$modifiedbyWsId = $this->parent->get('modifiedby');
												$modifiedby = explode( "x" , (string) $modifiedbyWsId );
												$ownerId = $modifiedby[1];
											}
											if ($ownerId) {
												$ownerFocus = CRMEntity::getInstance('Users');
												$ownerFocus->retrieve_entity_info($ownerId, 'Users');
												/** @var string|null $ownerTimeZone 利用者のタイムゾーン（vtiger_users.time_zone） */
												$ownerTimeZone = $ownerFocus->column_fields['time_zone'];
												return getTranslatedString($ownerTimeZone, 'Users');
											}
											return '';
			case 'crmdetailviewurl'		:	$wsId = $this->parent->getId();
											$parts = explode('x', $wsId);
											$recordId = $parts[1];
											$moduleName = $this->parent->getModuleName();
											return "$site_URL/index.php?module=$moduleName&view=Detail&record=$recordId";
			case 'portaldetailviewurl'	: 	$wsId = $this->parent->getId();
											$parts = explode('x', $wsId);
											$recordId = $parts[1];
											$moduleName = $this->parent->getModuleName();
											$recorIdName='id';
											if($moduleName == 'HelpDesk') $recorIdName = 'ticketid';
											if($moduleName == 'Faq') $recorIdName = 'faqid';
											if($moduleName == 'Products') $recorIdName = 'productid';
											return $PORTAL_URL.'/index.php?module='.$moduleName.'&action=index&'.$recorIdName.'='.$recordId.'&status=true';
			case 'portalpdfurl'			:   $wsId = $this->parent->getId();
											$parts = explode('x', $wsId);
											$recordId = $parts[1];
											$moduleName = $this->parent->getModuleName();
											$recorIdName='id';
											return $PORTAL_URL.'/index.php?module='.$moduleName.'&action=index&'.$recorIdName.'='.$recordId.'&downloadfile=true';
			case 'siteurl'				:	return $site_URL;
			case 'portalurl'			:	return $PORTAL_URL;
			case 'logo'					:	return '<img src="cid:logo" />';

			case 'recordId'				: list($moduleId, $recordId) = vtws_getIdComponents($this->parent->getId());
										  return $recordId;

			case 'supportName'			: return $HELPDESK_SUPPORT_NAME;
			case 'supportEmailId'		: return $HELPDESK_SUPPORT_EMAIL_ID;
			case 'reports_to_id'		:   $ownerId = $this->getOwnerId();
											$ownerObject = new Users();
											$ownerObject->retrieveCurrentUserInfoFromFile($ownerId);

											/** @var string|null $reportsToId 上司の利用者 ID（vtiger_users.reports_to_id） */
											$reportsToId = $ownerObject->column_fields['reports_to_id'];
											if(empty($reportsToId)) return '';
											$reportsToOwnerObject = new Users();
											$reportsToOwnerObject->retrieveCurrentUserInfoFromFile($reportsToId);
											return $reportsToOwnerObject->column_fields['email1'];

			default: break;
		}
	}

	/**
	 * Function to transform the field values into user format
	 * @param string $moduleName
	 * @param string $fieldName
	 * @param string|int|float|null $fieldValue
	 * @return string|null 項目の値を利用者の形式にした文字列。項目が無いときは null、_DATE_FORMAT_ のときは利用者の日付形式
	 */
	public function transformToUserFormat($moduleName, $fieldName, $fieldValue) {
		global $adb, $log, $current_user;

		//getting owner info
		/** @var string|null $referenceId 担当の Webservice ID */
		$referenceId = $this->parent->get('assigned_user_id');
		if ($referenceId) {
			$entity = $this->cache->forId($referenceId);
			list($entityId, $ownerId) = vtws_getIdComponents($referenceId);

			if($entity->getModuleName() === 'Groups') {
				list($moduleId, $recordId) = vtws_getIdComponents($this->parent->getId());
				$ownerId = Vtiger_Util_Helper::getCreator($recordId);
			}
		}
		if(empty($ownerId)) {
			list($moduleId, $recordId) = vtws_getIdComponents($this->parent->getId());
			$ownerArr = getRecordOwnerId($recordId);
			if (empty($ownerArr)) {
				$ownerArr['Users'] = Vtiger_Util_Helper::getCreator($recordId);
			}
			$ownerId = $ownerArr['Users'];
		}
		$ownerObject = new Users();
		$ownerObject->retrieveCurrentUserInfoFromFile($ownerId);

		if ($fieldName === '_DATE_FORMAT_') {
			/** @var string $dateFormat 利用者の日付形式（vtiger_users.date_format） */
			$dateFormat = $ownerObject->column_fields['date_format'];
			return $dateFormat;
		}

		//getting field instance info
		$entityObject = VtigerWebserviceObject::fromName($adb, $moduleName);
		$handlerPath = $entityObject->getHandlerPath();
		$handlerClass = $entityObject->getHandlerClass();

		require_once $handlerPath;

		/** @var WebserviceEntityOperation $entityHandler */
		$entityHandler = new $handlerClass($entityObject, $current_user, $adb, $log);
		$entityMeta = $entityHandler->getMeta();
		$entityFields = $entityMeta->getModuleFields();
		$fieldInstance = $entityFields[$fieldName] ?? null;
		if(!$fieldInstance){
			return null;
		}
		switch($fieldInstance->getFieldDataType()) {

			case 'date'			:	if (($moduleName === 'Events' && in_array($fieldName, array('date_start', 'due_date'))) ||
										($moduleName === 'Calendar' && $fieldName === 'date_start')) {
										if ($fieldName === 'date_start') {
											/** @var string|null $datePart */
											$datePart = $this->parent->get('date_start');
											/** @var string|null $timePart */
											$timePart = $this->parent->get('time_start');
											$dateTime = $datePart .' '. $timePart;
										} else {
											/** @var string|null $datePart */
											$datePart = $this->parent->get('due_date');
											/** @var string|null $timePart */
											$timePart = $this->parent->get('time_end');
											$dateTime = $datePart .' '. $timePart;
										}

										$fieldValue = Vtiger_Util_Helper::convertDateTimeIntoUsersDisplayFormat($dateTime, $ownerObject);

									} else {
										if(!empty($fieldValue)) {
											$dateFieldObj = new DateTimeField($fieldValue);
											$fieldValue = $dateFieldObj->getDisplayDate($ownerObject);
										}
									}
									break;

			case 'datetime'		:	$fieldValue = Vtiger_Util_Helper::convertDateTimeIntoUsersDisplayFormat($fieldValue, $ownerObject);
									break;

			case 'currency'		:	$currencyId = null; // UI タイプが 71・72 以外のときは未定義（null）のままだった
									if ($fieldInstance->getUIType() === '72') {
										/** @var string $currencyWsId 通貨の Webservice ID */
										$currencyWsId = $this->parent->get('currency_id');
										$currencyId = vtws_getIdComponents($currencyWsId);
										$currencyId = $currencyId[1];
										$fieldValue = CurrencyField::convertToUserFormat($fieldValue, $ownerObject, true);
									} else if($fieldInstance->getUIType() == '71') {
										$currencyId = $current_user->currency_id;
										$fieldValue = CurrencyField::convertToUserFormat($fieldValue, $ownerObject);
									}
									$currencyInfo = getCurrencySymbolandCRate($currencyId);
									$currencySymbol = $currencyInfo['symbol'];

									$fieldValue = CurrencyField::appendCurrencySymbol($fieldValue, $currencySymbol);
									break;

			case 'time'			:	$fieldValue = Vtiger_Util_Helper::convertTimeIntoUsersDisplayFormat($fieldValue, $ownerObject);
									break;

			case 'picklist'		:   require_once 'includes/runtime/LanguageHandler.php';
									require_once 'includes/runtime/Globals.php';
									$fieldValue = vtranslate($fieldValue,$moduleName,$ownerObject->column_fields['language']);
									break;

			case 'multipicklist' :  require_once 'includes/runtime/LanguageHandler.php';
									require_once 'includes/runtime/Globals.php';
									$fieldValueParts = explode(' |##| ',(string) $fieldValue);
									foreach($fieldValueParts as $index=>$fieldValue) {
										$fieldValueParts[$index] = vtranslate($fieldValue,$moduleName,$ownerObject->column_fields['language']);
									}
									$fieldValue = implode(',', $fieldValueParts);
									break;
									
			case 'boolean'		:  require_once 'includes/runtime/LanguageHandler.php';
									require_once 'includes/runtime/Globals.php';
									if($fieldValue == 1){
										$fieldValue = vtranslate('LBL_YES',$moduleName);
									}else {
										$fieldValue = vtranslate('LBL_NO',$moduleName);
									}
									break;
			case 'owner' :
			case 'reference'	:  if($fieldName == 'currency_id') {
										$currencyId = explode('x', (string) $fieldValue);
										$currencyId = $currencyId[1];
										$fieldValue = decode_html(getCurrencyName($currencyId));
									}else{
										if($fieldValue != 0 && $fieldValue != null){
											$id = explode('x', (string) $fieldValue);
											$webServiceObject = VtigerWebserviceObject::fromId($adb,$id[0]);
											// fromId() は見つからないときは例外を投げ、必ずオブジェクトを返す
											$Value = getEntityName($webServiceObject->getEntityName(), $id);
											$fieldValue = $Value[$id[1]];
										}
									}
									break;
			case 'double'		:   if ($moduleName === 'HelpDesk' && in_array($fieldName, array('days', 'hours'))) {
										$fieldValue = decimalFormat((string) $fieldValue);
									}
									break;
			default				:	break;

		}
		return nl2br($fieldValue);
	}

	/**
	 * Function to fieldvalues of Comments
	 * @param string $moduleName
	 * @param string $fieldName
	 * @param string $fieldValue
	 * @return string $comments
	 */
	public function getComments($moduleName, $fieldName, $fieldValue) {
		global $adb, $log, $current_user;

		$sql = 'SELECT vtiger_modcomments.commentcontent,vtiger_modcomments.userid, vtiger_crmentity.createdtime FROM vtiger_modcomments
				INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_modcomments.modcommentsid
				WHERE vtiger_modcomments.related_to = ? AND vtiger_modcomments.is_private <> ? 
				ORDER BY vtiger_modcomments.modcommentsid DESC';

		switch ($fieldName) {
			case 'lastComment'		: $sql .= ' LIMIT 1';	break;
			case 'last5Comments'	: $sql .= ' LIMIT 5';	break;
			default					: break;
		}
		list($entityId, $recordId) = vtws_getIdComponents($fieldValue);

		$result = $adb->pquery($sql, array($recordId, 1));
		$numOfRows = $adb->num_rows($result);

		$commentsList = '';
		for ($i=0; $i<$numOfRows; $i++) {
			$comment = $adb->query_result($result, $i, 'commentcontent');
			if ($comment != '') {
				$dateTime = new DateTimeField($adb->query_result($result, $i, 'createdtime'));
				$dateTimeValue = $dateTime->getDisplayDateTimeValue();
				$dateTimeParts = explode(' ', $dateTimeValue);
				$createdTime = $dateTimeParts[0].' '.Vtiger_Time_UIType::getDisplayValueUserFormat($dateTimeParts[1]);
				$timeZone = vtranslate($current_user->time_zone, 'Users');
				$userId = $adb->query_result($result, $i, 'userid');
				$commenter = getOwnerName($userId);
				$commentsList .= nl2br($comment);
				$commentsList .= '<br>'.$commenter.' '.vtranslate('LBL_COMMENTED_AT','ModComments').':<small>'.$createdTime.' ('.$timeZone.')</small><br><br>';
			}
		}

		return $commentsList;
	}

	/**
	 * Function to get the record owner id of the current record
	 * @return int|string|null $ownerId 担当が無いときは null
	 */
	function getOwnerId() {
		$ownerId = null; // 担当が無いときは未定義（null）のまま返していた
		/** @var string|null $referenceId 担当の Webservice ID */
		$referenceId = $this->parent->get('assigned_user_id');
		if ($referenceId) {
			$entity = $this->cache->forId($referenceId);
			list($entityId, $ownerId) = vtws_getIdComponents($referenceId);
			if($entity->getModuleName() === 'Groups') {
				list($moduleId, $recordId) = vtws_getIdComponents($this->parent->getId());
				$ownerId = Vtiger_Util_Helper::getCreator($recordId);
			}
		}

		return $ownerId;
	}
}
?>
