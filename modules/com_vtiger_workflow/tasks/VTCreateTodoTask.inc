<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
require_once('include/Webservices/Utils.php');
require_once("include/Webservices/VtigerCRMObject.php");
require_once("include/Webservices/VtigerCRMObjectMeta.php");
require_once("include/Webservices/DataTransform.php");
require_once("include/Webservices/WebServiceError.php");
require_once 'include/Webservices/ModuleTypes.php';
require_once('include/Webservices/Create.php');
require_once 'include/Webservices/DescribeObject.php';
require_once 'include/Webservices/WebserviceField.php';
require_once 'include/Webservices/EntityMeta.php';
require_once 'include/Webservices/VtigerWebserviceObject.php';

require_once("modules/Users/Users.php");

class VTCreateTodoTask extends VTTask{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var string|null */
	public $assigned_user_id;
	/** @var string|null */
	public $datefield;
	/** @var string|null */
	public $days;
	/** @var string|null */
	public $description;
	/** @var string|null */
	public $direction;
	/** @var Users|null 実行中に一時的に退避する $current_user */
	public $originalUser;
	/** @var string|null */
	public $priority;
	/** @var string|null */
	public $sendNotification;
	/** @var string|null */
	public $status;
	/** @var string|null */
	public $time;
	/** @var string|null */
	public $todo;
	public $workflowId;

	/** @var bool */
	public $executeImmediately = true;

	/**
	 * @return list<string>
	 */
	public function getFieldNames(){return array('todo', 'description', 'sendNotification', 'time', 'date', 'status', 'priority', 'days', 'direction', 'datefield', 'sendNotification', 'assigned_user_id');}

	/**
	 * @return Users
	 */
	function getAdmin(){
		$user = Users::getActiveAdminUser();
		global $current_user;
		$this->originalUser = $current_user;
		$current_user = $user;
		return $user;
	}

	/**
	 * @param VTWorkflowEntity $entityData
	 * @return void
	 */
	public function doTask($entityData){
		$moduleName = 'Calendar';
		if(!vtlib_isModuleActive($moduleName)) {
			return;
		}
		global $adb, $current_user;
		/** @var string|null $userId 担当の Webservice ID */
		$userId = $entityData->get('assigned_user_id');
		if($userId===null){
			$userId = vtws_getWebserviceEntityId('Users', 1);
		}

		/** @var string|null $baseDate 基準にする日時の項目の値 */
		// 項目名が無いときは '' として読む（キーの null は '' と同じ）
		$baseDate = $entityData->get((string) $this->datefield);
		$baseTime = null; // 基準の項目が日付だけのときは未定義（null）のまま使っていた
		$dateTime = explode(' ', (string) $baseDate);
		if($dateTime[1]){
			$userFormatDate = DateTimeField::convertToUserTimeZone($baseDate);
			$baseDate = $userFormatDate->format('Y-m-d H:i:s');
			$baseTime = $userFormatDate->format('H:i:s');
		}
		if($baseDate == '') {
			$baseDate = date('Y-m-d H:i:s');
			$userFormatDate = DateTimeField::convertToUserTimeZone($baseDate);
			$baseDate = $userFormatDate->format('Y-m-d H:i:s');
		}
		$days = $this->days;
		if($days == '') {
			$days = '0';
		}
		// 日数は数値（数値でない文字列は、以前も下の計算が TypeError で止まっていた）
		if (!is_numeric($days)) {
			throw new TypeError('Unsupported operand types: string * int');
		}
		preg_match('/\d\d\d\d-\d\d-\d\d/', $baseDate, $match);
		// 日付が無いときは以前も null（無いキー）を渡して false になっていた
		$baseDate = strtotime($match[0] ?? '');
//		$date = strftime('%Y-%m-%d', $baseDate+$days*24*60*60*(strtolower($this->direction)=='before'?-1:1));
		// 小数の日数は、以前も date() が整数に切り捨てていた
		$date = date('Y-m-d', (int) ($baseDate+$days*24*60*60*(strtolower((string) $this->direction)=='before'?-1:1)));
		// Added to check if the user/group is active
		if(!empty($this->assigned_user_id)) {
			$userExists = $adb->pquery('SELECT 1 FROM vtiger_users WHERE id = ? AND status = ?', array($this->assigned_user_id, 'Active'));
			if($adb->num_rows($userExists)) {
				$assignedUserId = vtws_getWebserviceEntityId('Users', $this->assigned_user_id);
				$userId = $assignedUserId;
			} else {
				$groupExist = $adb->pquery('SELECT 1 FROM vtiger_groups WHERE groupid = ?', array($this->assigned_user_id));
				if($adb->num_rows($groupExist)) {
					$assignedGroupId = vtws_getWebserviceEntityId('Groups', $this->assigned_user_id);
					$userId = $assignedGroupId;
				}
				else{
					if($this->assigned_user_id == 'copyParentOwner'){
						/** @var string|null $userId */
						$userId = $entityData->get('assigned_user_id');
					}
					if($this->assigned_user_id == 'loginUser' && isset($_SESSION['authenticated_user_id']) && $_SESSION['authenticated_user_id'] > 0){ 
						/** @var int|string $authenticatedUserId ログイン中の利用者 ID */
						$authenticatedUserId = $_SESSION['authenticated_user_id'];
						$userId = '19x'.$authenticatedUserId; 
					}
				}
			}
		}
		
		if($this->time) {
			$timeWithSec = Vtiger_Time_UIType::getTimeValueWithSeconds($this->time);
			$dbInsertDateTime = DateTimeField::convertToDBTimeZone($date.' '.$timeWithSec);
			$startDate = $dbInsertDateTime->format('Y-m-d');
			$time = $dbInsertDateTime->format('H:i:s');
		} else {
			if($baseTime) {
				$userTimeValue = $baseTime;
			} else {
				$time = date('H:i:s');
				$userTime = DateTimeField::convertToUserTimeZone($time);
				$userTimeValue = $userTime->format('H:i:s');
			}
			$dbInsertDateTime = DateTimeField::convertToDBTimeZone($date.' '.$userTimeValue);
			$startDate = $dbInsertDateTime->format('Y-m-d');
			$time = $dbInsertDateTime->format('H:i:s');
		}

		$fields = array(
			'activitytype'=>'Task',
			'description'=> decode_html($this->description),
			'subject'=> decode_html($this->todo),
			'taskpriority'=>$this->priority,
			'taskstatus'=>$this->status,
			'assigned_user_id'=>$userId,
			'time_start'=> $time,
			'sendnotification'=>($this->sendNotification!='' && $this->sendNotification!='N') ? true: false,
			'date_start'=>$startDate, 
			'due_date'=>$date,
			'visibility'=>'Private',
			'eventstatus'=>''
		);
		$parentModuleName = $entityData->getModuleName();
		$adminUser = $this->getAdmin();
		if($this->assigned_user_id == 'loginUser' && isset($_SESSION['authenticated_user_id']) && $_SESSION['authenticated_user_id'] > 0){ 
			$u = new Users();
			/** @var int|string $authenticatedUserId ログイン中の利用者 ID */
			$authenticatedUserId = $_SESSION['authenticated_user_id'];
			$u->retrieveCurrentUserInfoFromFile($authenticatedUserId);
			$adminUser = $u;
		}
		$id = $entityData->getId();
		if($parentModuleName=='Contacts'){
			$fields['contact_id'] = $id;
		}else{
			/** @var array{fields: list<array{name: string, type: array{name: string, refersTo?: list<string>}}>} $data vtws_describe() の結果（必要な部分だけ） */
			$data = vtws_describe($moduleName, $adminUser);
			$fieldInfo = $data['fields'];
			// 項目が無いときは未定義（null）のまま読んでいた
			$parentIdField = null;
			foreach($fieldInfo as $field){
				if($field['name']=='parent_id'){
					$parentIdField = $field;
				}
			}
			$refersTo = $parentIdField['type']['refersTo'] ?? null;
			// 関連先の一覧が無いときは、以前も in_array() が TypeError で止まっていた
			if ($refersTo === null) {
				throw new TypeError('in_array(): Argument #2 ($haystack) must be of type array, null given');
			}

			if(in_array($parentModuleName, $refersTo)){
				$fields['parent_id'] = $id;
			}
		}
		
		$entityModuleHandler = vtws_getModuleHandlerFromName($moduleName, $current_user);
		$handlerMeta = $entityModuleHandler->getMeta();
		$mandatoryFields = $handlerMeta->getMandatoryFields();
		$moduleFields = $handlerMeta->getModuleFields();
		foreach ($moduleFields as $name => $fieldModel) {
			if(!empty($fields[$name])) {
				continue;
			} else if(!empty($this->$name)) {
				$fields[$name] = $this->$name;
			}
		}
		
		foreach ($mandatoryFields as $fieldName) {
			$fieldInstance = $moduleFields[$fieldName];
			$fieldDataType = $fieldInstance->getFieldDataType();
			if(!empty($fields[$fieldName])) {
				continue;
			} else {
				$fieldValue = $this->$fieldName;
				if(empty($fieldValue)) {
					$defaultValue = $fieldInstance->getDefault();
					$fieldValue = $defaultValue;
				}
				if(empty($fieldValue)) {
					$fieldValue = Vtiger_Util_Helper::getDefaultMandatoryValue($fieldDataType);
					if($fieldDataType == 'picklist' || $fieldDataType == 'multipicklist') {
						$picklistValues = $fieldInstance->getPickListOptions();
						$fieldValue = $picklistValues[0]['label'];
					}
				}
				$fields[$fieldName] = $fieldValue;
			}
		}

		try {
			$fields['source'] = 'WORKFLOW';
			$todo = vtws_create($moduleName, $fields, $adminUser);
			/** @var string $createdWsId 作成したレコードの Webservice ID */
			$createdWsId = $todo['id'];
			$todoIdDetails = vtws_getIdComponents($createdWsId);
			$entityIdDetails = vtws_getIdComponents($id);

			relateEntities(CRMEntity::getInstance($parentModuleName), $parentModuleName, $entityIdDetails[1], $moduleName, $todoIdDetails[1]);
		} catch (DuplicateException $e) {
			$workFlowManager = new VTWorkflowManager($adb);
			$workFlow = $workFlowManager->retrieve($this->workflowId);

			$mailBody = vtranslate('LBL_DUPLICATION_FAILURE_FROM_WORKFLOWS', $moduleName, vtranslate('SINGLE_'.$moduleName, $moduleName),
													decode_html($workFlow?->workflowname), vtranslate('SINGLE_'.$moduleName, $moduleName));
			sendMailToUserOnDuplicationPrevention($moduleName, $fields, $mailBody);
		} catch (Exception $e) {
		}

		global $current_user;
		$current_user = $this->originalUser;
	}

	/**
	 * @param string $timeStr 12 時間制の時刻（例: 9:30am）
	 * @return string
	 */
	static function conv12to24hour($timeStr){
		$arr = array();
		preg_match('/(\d{1,2}):(\d{1,2})(am|pm)/', $timeStr, $arr);
		// 一致しないときは各部分を null として扱う（以前も未定義のキーとして null を読んでいた）
		if(($arr[3] ?? null)=='am'){
			$hours = ((int)($arr[1] ?? null)) % 12;
		}else{
			$hours = ((int)($arr[1] ?? null)) % 12 + 12;
		}
		return str_pad((string) $hours, 2, '0', STR_PAD_LEFT).':'.str_pad($arr[2] ?? '', 2, '0', STR_PAD_LEFT);
	}

	/**
	 * @return list<string>
	 */
	public function getTimeFieldList() {
		return array('time');
	}

}
?>
