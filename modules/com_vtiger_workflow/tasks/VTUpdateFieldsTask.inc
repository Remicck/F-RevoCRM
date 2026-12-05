<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
require_once('modules/com_vtiger_workflow/VTEntityCache.inc');
require_once('modules/com_vtiger_workflow/VTWorkflowUtils.php');
require_once('modules/ModTracker/ModTrackerHandler.php');

class VTUpdateFieldsTask extends VTTask {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var int|string */
	public $id;
	/** @var int|string|null */
	public $workflowId;

	/** @var bool */
	public $executeImmediately = true;
	//array which contains the focus instances of reference fields 
	/** @var array<string, array<int|string, CRMEntity>> 関連項目名 => レコード ID => インスタンス */
	private $referenceFieldFocusList = array();

	/** @var list<string> */
	public static $executedTasks = array();

	/**
	 * @return list<string>
	 */
	public function getFieldNames() {
		return array('field_value_mapping');
	}

	/**
	 * @param VTWorkflowEntity $entity
	 * @param bool $allowDeleted
	 * @param array<int|string, array<int|string, array<string, list<string>>>>|false $aggregateArray 実行済みの集計関数（タスク ID => 項目の位置 => 式 => 関連レコード ID の配列）
	 * @return void
	 */
	public function doTask($entity, $allowDeleted = false, &$aggregateArray = false) {
		$tmpFiles = $_FILES;
		unset($_FILES);
		global $adb, $current_user, $default_charset,$default_timezone;
		$referenceModuleUpdated = array();
		$util = new VTWorkflowUtils();
		$util->adminUser();

		$moduleName = $entity->getModuleName();
		$entityId = $entity->getId();
		$recordId = vtws_getIdComponents($entityId);
		$recordId = $recordId[1];

		$workflowId = $this->workflowId;
		$taskId = $this->id;
		$taskKey = $workflowId."_".$taskId."_".$recordId;

		// if(in_array($taskKey, self::$executedTasks)) {
		// 	return ;
		// }
		// self::$executedTasks[] = $taskKey;

		$moduleHandler = vtws_getModuleHandlerFromName($moduleName, $current_user);
		$handlerMeta = $moduleHandler->getMeta();
		$moduleFields = $handlerMeta->getModuleFields();

		$fieldValueMapping = array();
		if (!empty($this->field_value_mapping)) {
			/** @var array<int, array{fieldname: string, value: string, valuetype: string}> $fieldValueMapping */
			$fieldValueMapping = Zend_Json::decode($this->field_value_mapping);
		}

		$referenceFieldFocus = array();
		if (!empty($fieldValueMapping) && php7_count($fieldValueMapping) > 0) {
			require_once('data/CRMEntity.php');
			$focus = CRMEntity::getInstance($moduleName);
			$focus->id = $recordId;
			$focus->mode = 'edit';
			$focus->retrieve_entity_info($recordId, $moduleName, $allowDeleted);
			$focus->clearSingletonSaveFields();

			//$util->loggedInUser();

			// The data is transformed from db format to user format, there is a chance that date and currency fields might get tracked for changes which should be avoided
			self::trackableColumnFields($focus)->pauseTracking();
			$focus->column_fields = DataTransform::sanitizeDateFieldsForInsert($focus->column_fields,$handlerMeta);
			$focus->column_fields = DataTransform::sanitizeCurrencyFieldsForInsert($focus->column_fields,$handlerMeta);
			$entityFields = $referenceEntityFields = false;
			self::trackableColumnFields($focus)->resumeTracking();

			//ここまでの内容を保存する
			$handler = new ModTrackerHandler();
			$entityData = VTEntityData::fromCRMEntity($focus);
			$entityData->isNew = $entity->isNew();

			if(!$entity->isNew()){
				// 編集の場合、且つoldEntityがない場合、oldEntityを設定する。
				$vtEntityDelta = new VTEntityDelta();
				$oldEntity = $vtEntityDelta->getOldEntity($moduleName, $entityData->getId());
				if(!$oldEntity){
					$vtEntityDelta->handleEvent("vtiger.entity.beforesave", $entityData);
				}
			}

			$handler->handleEvent("vtiger.entity.aftersave.final", $entityData);
			
			$workflow_skip_field_array = array();
			// 以下は項目の種類によっては代入されず、前の項目の値（最初の項目では未定義＝ null）のまま使っていた
			$fieldInstance = null;
			$referenceField = null;
			$referencedModule = null;
			$referencedFieldName = null;
			$referenceRecordId = null;
			$rightOperandFieldType = null;
			$fieldValueRaw = null;
			$sourceModuleName = null;
			$sourceFieldName = null;
			$referenceList = null;
			$moduleFieldInstance = null;
			$fieldValueDataType = null;
			foreach ($fieldValueMapping as $fieldInfoKey => $fieldInfo) {
				$fieldName = $fieldInfo['fieldname'];

				// ワークフローで更新する項目名を取得しておく。
				$workflow_skip_field_array[] = $fieldName;

				$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
				if ($moduleModel && in_array($fieldName, $moduleModel->getNameFields())) {
					$entityFields = true;
				}
				$fieldValueType = $fieldInfo['valuetype'];
				$fieldValue = trim($fieldInfo['value']);
				preg_match('/\((\w+) : \((\w+)\) (\w+) (\w+)\)/',$fieldName,$matches);
				if (count($matches) == 0) {
					preg_match('/\((\w+) : \((\w+)\) (\w+)/',$fieldName,$matches);
				}
				if(count($matches) > 0){
					//reference field update
					$referenceField = $matches[1];
					$referencedModule = $matches[2];
					$referencedFieldName = $matches[3];
					$isChildModule = empty($matches[4]) ? false: true; // 子モジュールかどうか
					if($isChildModule){
						//子モジュールのIDを取得する
						// $referenceField: 子モジュールの親モジュールに対する関連項目
						// $referencedModule: 子モジュールの英語名
						// $recordId: 親モジュールのID
						$referenceRecordIds = $this->getChildReferenceRecordId($moduleName, $referenceField, $referencedModule, $recordId);
					}else{
						/** @var string|null $referenceFieldValue 参照項目の値（レコード ID） */
						$referenceFieldValue = $focus->column_fields[$referenceField];
						$referenceRecordIds = array($referenceFieldValue);
					}
					$refModuleModel = Vtiger_Module_Model::getInstance($referencedModule);
					if ($refModuleModel && in_array($referencedFieldName,$refModuleModel->getNameFields())) {
						$referenceEntityFields = true;
					}
					$moduleFocus = array();
					foreach ($referenceRecordIds as $key => $referenceRecordId) {
					if(empty($referenceRecordId) || isRecordExists($referenceRecordId) === false || 
							getSalesEntityType($referenceRecordId) !== $referencedModule){ // if the record belongs to other module, for ex in events we have related to field
						//if no value exists for the reference field then we dont have to update
						//if reference record is deleted then we dont have to update
						continue;
					}
					$referenceRecordFocus = $this->getReferenceFieldFocus($referencedModule, $referenceField, $referenceRecordId);

						$moduleFocus[] = $referenceRecordFocus;

					$referenceModuleHandler = vtws_getModuleHandlerFromName($referencedModule, $current_user);
					$referenceHandlerMeta = $referenceModuleHandler->getMeta();
					$referenceModuleFields = $referenceHandlerMeta->getModuleFields();
					$fieldInstance = $referenceModuleFields[$referencedFieldName] ?? null;
					$referenceModuleUpdated[$referencedModule][][$referenceField] = $referenceRecordId;
					$fieldName = $referencedFieldName;
					}
				}else{
					$moduleFocus[] = $focus;
					$fieldInstance = $moduleFields[$fieldName] ?? null;
				}

				if ($fieldValueType == 'fieldname') {
					//$fieldInstanceが空の場合は処理を行わない。
					if(!$fieldInstance) continue;

					$fieldDataType = $fieldInstance->getFieldDataType();

					preg_match('/\((\w+) : \((\w+)\) (\w+) (\w+)\)/',$fieldValue,$matches1);
                    if (count($matches1) == 0) {
                        preg_match('/\((\w+) : \((\w+)\) (\w+)/', $fieldValue, $matches1);
                    }
					if(count($matches1) > 0){
						$referenceField = $matches1[1];
						$referencedModule = $matches1[2];
						$referencedFieldName = $matches1[3];
						$isChildModule = empty($matches1[4]) ? false: true; // 子モジュールかどうか
						if($isChildModule){
							//子モジュールのIDを取得する
							// $referenceField: 子モジュールの親モジュールに対する関連項目
							// $referencedModule: 子モジュールの英語名
							// $recordId: 親モジュールのID
							$referenceRecordIds = $this->getChildReferenceRecordId($moduleName, $referenceField, $referencedModule, $recordId);
						}else{
							/** @var string|null $referenceFieldValue 参照項目の値（レコード ID） */
							$referenceFieldValue = $focus->column_fields[$referenceField];
							$referenceRecordIds = array($referenceFieldValue);
						}
						if(empty($referenceRecordIds)){
							//if no value exists for the reference field then we dont have to update
							continue;
						}else{
							foreach ($referenceRecordIds as $key => $referenceRecordId) {
								$referenceFocus = $this->getReferenceFieldFocus($referencedModule, $referenceField, $referenceRecordId);
								/** @var string|null $fieldValue 参照先のレコードの項目の値 */
								$fieldValue= $referenceFocus->column_fields[$referencedFieldName];
								if($fieldValue == null && trim($fieldInfo['value']) == $referenceFocus->table_index){
									$fieldValue = $referenceFocus->id;
									$rightOperandFieldType = 'selfRecordId';
								}
	
								// while getting the focus currency fields are converted to user format
								/** @var string|null $currencyfieldValueInDB 通貨項目の値 */
								$currencyfieldValueInDB = $referenceFocus->column_fields[$referencedFieldName . "_raw"];
								/** @var string|null $currencyfieldConvertedValue 通貨項目の値 */
								$currencyfieldConvertedValue = $referenceFocus->column_fields[$referencedFieldName . "_raw_converted"];
	
								$rightOperandReferenceModuleHandler = vtws_getModuleHandlerFromName($referencedModule, $current_user);
								$rightOperandReferenceHandlerMeta = $rightOperandReferenceModuleHandler->getMeta();
								$rightOperandReferenceModuleFields = $rightOperandReferenceHandlerMeta->getModuleFields();
								$rightOperandFieldInstance = $rightOperandReferenceModuleFields[$referencedFieldName] ?? null;
								if($rightOperandFieldInstance){
									$rightOperandFieldType = $rightOperandFieldInstance->getFieldDataType();
								}
							}
						}
					}else{
						$rightOperandFieldInstance = $moduleFields[$fieldValue] ?? null;
						if($rightOperandFieldInstance) {
							$rightOperandFieldType = $rightOperandFieldInstance->getFieldDataType();
						}

						// while getting the focus currency fields are converted to user format
						/** @var string|null $currencyfieldValueInDB 通貨項目の値 */
						$currencyfieldValueInDB = $focus->column_fields[$fieldValue . "_raw"];
						/** @var string|null $currencyfieldConvertedValue 通貨項目の値 */
						$currencyfieldConvertedValue = $focus->column_fields[$fieldValue . "_raw_converted"];

						/** @var string|null $fieldValue 項目の値 */
						$fieldValue = $focus->column_fields[$fieldValue];
						if($fieldValue == null && trim($fieldInfo['value']) == $focus->table_index){
							$fieldValue = $focus->id;
							$rightOperandFieldType = 'selfRecordId';
						}
					}
					$fieldValueInDB = $fieldValue;

					// for currency field value should be in database format
					if (!empty($currencyfieldValueInDB) && $fieldDataType == "currency" && $fieldInstance->getUIType() != 72) {
						$fieldValueInDB = $currencyfieldValueInDB;
						if (!empty($currencyfieldConvertedValue)) {
							$fieldValue = $currencyfieldConvertedValue;
						}
					}

					if($fieldDataType == 'date' && !empty($fieldValue)) {
						$dbDateValue = getValidDBInsertDateTimeValue((string) $fieldValue);
						//Convert the DB Date Time Format to User Date Time Format
						$dateTime = new DateTimeField($dbDateValue);
						$fieldValue = $dateTime->getDisplayDateTimeValue();

						$date = explode(' ', $fieldValue);
						$fieldValue = $date[0];
					}
					//for Product Unit Price value converted with based product currency
					if($fieldDataType == 'currency' && $fieldName == 'unit_price') {
						$fieldValue = $this->calculateProductUnitPrice($fieldValue);
					}
					// for calendar time_start field db value will be in UTC format, we should convert to user format
					if(trim($fieldInfo['value']) == 'time_start' && $moduleName == 'Calendar' && $fieldDataType == 'time' && !empty($fieldValue)){
						$date = new DateTime();
						$dateTime = new DateTimeField($date->format('Y-m-d').' '. $fieldValue);
						$fieldValue = $dateTime->getDisplayTime();
					} else if ($fieldDataType == 'time' && !empty($fieldValue)) {
						$fieldValueInstance = $moduleFields[trim($fieldInfo['value'])] ?? null;
						if ($fieldValueInstance) {
							$fieldValueDataType = $fieldValueInstance->getFieldDataType();
						}
						//If time field is updating by datetime field then we have to convert to user format
						if ($fieldValueDataType == 'datetime') {
							$date = new DateTime();
							$dateTime = new DateTimeField($fieldValue);
							$fieldValue = $dateTime->getDisplayTime();
						}
					}

					if($rightOperandFieldType == "reference" || $rightOperandFieldType == "owner") {
						if(!empty($fieldValue)) {
							if(!empty($rightOperandFieldInstance)){
								$referenceList = $rightOperandFieldInstance->getReferenceList();
								if(((php7_count($referenceList) == 1) && $referenceList[0] == "Users") || $rightOperandFieldType == "owner") {
									$userRecordLabels = Vtiger_Functions::getOwnerRecordLabels($fieldValue);
									$fieldValueRaw = $fieldValue;
									$fieldValue = $userRecordLabels[$fieldValue];
								}elseif((php7_count($referenceList) == 1) && $referenceList[0] == "Currency"){
									$fieldValue = getCurrencyName($fieldValue);
								}elseif($rightOperandFieldInstance->getFieldName()=="roleid"){
									$fieldValueRaw = $fieldValue;
									$fieldValue = getRoleName((string) $fieldValue);
								}else{
									$fieldValueRaw = $fieldValue;
									$fieldValue = Vtiger_Util_Helper::getRecordName($fieldValue);
								}
							}else{
								$fieldValueRaw = $fieldValue;
								$fieldValue = Vtiger_Util_Helper::getRecordName($fieldValue);
							}
						}else{
							//Not value is there for reference fields . So skip this field mapping
							continue;
						}
					}
					// End
				} elseif ($fieldValueType == 'expression') {
					//関連項目に値が入っていない場合は処理しない。
					// 参照項目が無いときは項目名を空として読む（キーの null は '' と同じ）
					if(strpos($fieldInfo['value'], 'aggregate') !== false && !$entity->get((string) $referenceField)) return;

					//既に実行済の場合は処理は行わない。
					/** @var string|null $referenceFieldWsId 参照項目の値（Webservice ID） */
					$referenceFieldWsId = $entity->get((string) $referenceField);
					$referenceFieldId = explode("x", (string) $referenceFieldWsId)[1];
					// 実行済みの記録が無いとき（false・無いキー）は、以前も is_array() が false になっていた
					if(strpos($fieldInfo['value'], 'aggregate') !== false && $aggregateArray !== false && isset($aggregateArray[$this->id][$fieldInfoKey][$fieldInfo['value']]) && in_array($referenceFieldId,$aggregateArray[$this->id][$fieldInfoKey][$fieldInfo['value']])) return;

					require_once 'modules/com_vtiger_workflow/expression_engine/include.inc';
					//Added to generate date value in user timezone.
					date_default_timezone_set($current_user->time_zone);
					$parser = new VTExpressionParser(new VTExpressionSpaceFilter(new VTExpressionTokenizer($fieldValue)));
					$expression = $parser->expression();
					$exprEvaluater = new VTFieldExpressionEvaluater($expression);
					$exprEvaluater->fieldInstance = $fieldInstance;
					/** @var string|int|float|bool|null|array{string|int|float|bool|null, string|int|null, string, string} $fieldValue 式の結果（配列のときは [値, 元の値, 元の項目名, 元のモジュール名]） */
					$fieldValue = $exprEvaluater->evaluate($entity);
					if (is_array($fieldValue)) {
						list($fieldValue, $fieldValueRaw, $sourceFieldName, $sourceModuleName) = $fieldValue;
					}
					$fieldValueInDB = $fieldValue;

					date_default_timezone_set($default_timezone);
					//for Product Unit Price value converted with based product currency
					if($fieldInstance && $fieldInstance->getFieldDataType() == 'currency' && $fieldName == 'unit_price') {
						$fieldValue = $this->calculateProductUnitPrice($fieldValue);
					}else{
						$fieldValue = $this->convertValueToUserFormat($fieldInstance, $fieldValue);
					}

					//実行した集計関数を保存する。
					if(strpos($fieldInfo['value'], 'aggregate') !== false){
						/** @var string|null $referenceFieldWsId 参照項目の値（Webservice ID） */
						$referenceFieldWsId = $entity->get((string) $referenceField);
						$referenceFieldId = explode("x", (string) $referenceFieldWsId)[1];
						// 記録が無いとき（false）は配列にする（以前も false への書き込みで配列になっていた）
						if ($aggregateArray === false) {
							$aggregateArray = array();
						}
						$aggregateArray[$this->id][$fieldInfoKey][$fieldInfo['value']][] = $referenceFieldId;
					}
				} else {
					if(trim($fieldInfo['value']) == $focus->table_index){
						$fieldValue = $focus->id;
						$rightOperandFieldType = 'selfRecordId';
					}
					if (preg_match('/([^:]+):boolean$/', (string) $fieldValue, $match)) {
						$fieldValue = $match[1];
						if ($fieldValue == 'true') {
							$fieldValue = '1';
						} else {
							$fieldValue = '0';
						}
					}
					//for Product Unit Price value converted with based product currency
					if($fieldInstance && $fieldInstance->getFieldDataType() == 'currency' && $fieldName == 'unit_price') {
						$fieldValue = $this->calculateProductUnitPrice($fieldValue);
					}
					$fieldValueInDB = $fieldValue;
				}

				if ($fieldInstance && $fieldInstance->getFieldDataType() === 'owner') {
					if(!is_numeric($fieldValue)){
						//If name is given
						$userId = empty($fieldValueRaw) ? $fieldValueRaw : getUserId_Ol($fieldValue);
						$groupId = getGrpId($fieldValue);

						if ($userId == 0 && $groupId == 0) {
							$fieldValue = $moduleFocus[0]->column_fields[$fieldName];
						} else {
							$fieldValue = ($userId == 0) ? $groupId : $userId;
						}

						if($userId == 0) {
							$webserviceObject = VtigerWebserviceObject::fromName($adb,'Groups');
							$fieldValueInDB = vtws_getId($webserviceObject->getEntityId(),$fieldValue);
						} else {
							$webserviceObject = VtigerWebserviceObject::fromName($adb,'Users');
							$fieldValueInDB = vtws_getId($webserviceObject->getEntityId(),$fieldValue);
						}
					} else {
						$ownerType = vtws_getOwnerType($fieldValue);
						$webserviceObject = VtigerWebserviceObject::fromName($adb,$ownerType);
						$fieldValueInDB = vtws_getId($webserviceObject->getEntityId(),$fieldValue);
					}
				}

				if ($fieldInstance && $fieldInstance->getFieldDataType() === 'multipicklist') {
					$valueArray = explode(',', $fieldValue);
					$fieldValue = implode(' |##| ', $valueArray);
					$fieldValueInDB = $fieldValue;
				}

				if($fieldInstance && $fieldInstance->getFieldDataType() == 'reference') {
						$referenceModuleList = $fieldInstance->getReferenceList();
						$fieldReferenceModule = $referenceModuleList[0];
						$recordId = Vtiger_Util_Helper::getRecordId($fieldValue, $fieldReferenceModule,true);
						if(!empty($recordId)) {
							$fieldValue = $recordId;
						} elseif($rightOperandFieldType == 'selfRecordId' || $fieldReferenceModule == 'Users'){
							if(!empty($fieldValueRaw)){
								$webserviceObject = VtigerWebserviceObject::fromName($adb, 'Users');
								$fieldValueInDB = vtws_getId($webserviceObject->getEntityId(), $fieldValueRaw);
								$fieldValueInDBArray = vtws_getIdComponents($fieldValueInDB);
								$fieldValueInDB = $fieldValueInDBArray[php7_count($fieldValueInDBArray) - 1];
							}
						}else {
							$fieldValue = '';
						}
					}
				foreach ($moduleFocus as $key => $_moduleFocus) {
					$tmpEntity = VTEntityData::fromCRMEntity($_moduleFocus);
					$vtEntityDelta = new VTEntityDelta();
					$vtEntityDelta->handleEvent("vtiger.entity.beforesave", $tmpEntity);
					if($fieldValueType == 'expression' && isset($fieldValueRaw)){
						$sourceModuleHandler = vtws_getModuleHandlerFromName($sourceModuleName, $current_user);
						$sourceHandlerMeta = $sourceModuleHandler->getMeta();
						$sourceModuleFields = $sourceHandlerMeta->getModuleFields();

						$moduleFieldInstance = $sourceModuleFields[$sourceFieldName] ?? null;
						$referenceList = self::fieldOrError($moduleFieldInstance, 'getReferenceList')->getReferenceList();
					}

					if (
						$fieldValueType == 'fieldname'
						&& (php7_count($referenceList) > 0 || $rightOperandFieldType == "owner")
						&& self::fieldOrError($fieldInstance, 'getFieldDataType')->getFieldDataType() == 'reference'
					) {
						$_moduleFocus->column_fields[$fieldName] = $fieldValueRaw;
					} else if (
						$fieldValueType == 'expression'
						&& (php7_count($referenceList) > 0 || ($moduleFieldInstance && $moduleFieldInstance->getFieldDataType() == 'owner'))
						&& self::fieldOrError($fieldInstance, 'getFieldDataType')->getFieldDataType() == 'reference'
					) {
						$_moduleFocus->column_fields[$fieldName] = $fieldValueRaw;
					} else {
						$_moduleFocus->column_fields[$fieldName] = $fieldValue;
					}
				}
				if (php7_count($matches) > 0) {
					$wsReferenceRecordId = vtws_getWebserviceEntityId($referencedModule, $referenceRecordId);
					$referenceRecordEntity = VTEntityCache::getCachedEntity($wsReferenceRecordId);
					if (empty($referenceRecordEntity)) {
						$referenceEntity = new VTEntityCache($current_user);
						$referenceRecordEntity = $referenceEntity->forId($wsReferenceRecordId);
						VTEntityCache::setCachedEntity($wsReferenceRecordId, $referenceRecordEntity);
					}
					// 参照項目の更新（$matches がある）ときは、参照先の項目名は必ず文字列
					$referenceRecordEntity->set((string) $referencedFieldName, $fieldValueInDB);
					// to set the current reference record id. so that if there any field which will use current field name will get updated value
					// (account_id : (Accounts) phone) = '5433'  updating accounts phone to 5433
					// phone = (account_id : (Accounts) phone)  contacts phone = accounts phone . Here accounts phone need to have the updated value
					VTEntityCache::setCachedEntity($wsReferenceRecordId, $referenceRecordEntity);
				} else {
					$entity->data[$fieldName] = $fieldValueInDB;
				}
			}
			foreach ($focus->column_fields as $fieldName => $fieldValue) {
				/** @var string|null $fieldValue 項目の値（null は以前も html_entity_decode() が '' にしていた） */
				$focus->column_fields[$fieldName] = html_entity_decode((string) $fieldValue, ENT_QUOTES, $default_charset);
			}
			$_REQUEST['file'] = '';
			$_REQUEST['ajxaction'] = '';

			// Added as Mass Edit triggers workflow and date and currency fields are set to user format
			// When saving the information in database saveentity API should convert to database format
			// and save it. But it converts in database format only if that date & currency fields are
			// changed(massedit) other wise they wont be converted thereby changing the values in user
			// format, CRMEntity.php line 474 has the login to check wheather to convert to database format
			$actionName = $_REQUEST['action'];
			$_REQUEST['action'] = '';

			// For workflows update field tasks is deleted all the lineitems.
			$focus->isLineItemUpdate = false;

			//For workflows we need to update all the fields irrespective if the logged in user has the
			//permission or not.
			$focus->isWorkFlowFieldUpdate = true;
			$changedFields = self::trackableColumnFields($focus)->getChanged();
			if(php7_count($changedFields) > 0){
				// save only if any field is changed
				if (strpos($fieldInfo['value'], 'aggregate') !== false) {
					global $VTIGER_BULK_SAVE_MODE;
					$VTIGER_BULK_SAVE_MODE = true;
					global $log;$log->debug("[".__FUNCTION__."]line:".__LINE__.":workflow_taskid:".$this->id);
					$focus->workflow_task_id = $this->id;
					$focus->workflow_skip_field_array = $workflow_skip_field_array;
					$focus->saveentity($moduleName);
					$VTIGER_BULK_SAVE_MODE = false;
				}else{
					global $log;$log->debug("[".__FUNCTION__."]line:".__LINE__.":workflow_taskid:".$this->id);
					$focus->workflow_task_id = $this->id;
					$focus->workflow_skip_field_array = $workflow_skip_field_array;
					$focus->saveentity($moduleName);
				}

				$tmpEntity = VTEntityData::fromCRMEntity($focus);
				$vtEntityDelta->setNewEntity($moduleName, $tmpEntity->getId(), $tmpEntity);

				// 更新履歴保存の為、ModTrackerHandlerを呼び出す。
				if (in_array($moduleName, array("Calendar", "Events", "Activity"))) {
					// カレンダーの場合
					if (!$tmpEntity->get("is_not_invitees_update")) {
						$handler = new ModTrackerHandler();
						$handler->handleEvent("vtiger.entity.aftersave.final", $tmpEntity);
					}
				} else {
					// カレンダー以外の場合
					$handler = new ModTrackerHandler();
					$handler->handleEvent("vtiger.entity.aftersave.final", $tmpEntity);
				}

				// ワークフローで更新された項目を参照している項目に反映させる
				$tmpEntity = VTEntityData::fromCRMEntity($focus);
			}
			if ($entityFields == true) {
				Vtiger_Functions::updateCRMRecordLabel($moduleName, $focus->id);
			}
				$referenceIds = array();
			foreach($referenceModuleUpdated as $module => $key){
				foreach ($key as $info) {
					foreach($info as $refFieldName => $referenceRecordId){
						$referenceFocus = $this->referenceFieldFocusList[$refFieldName][$referenceRecordId];
						$vtEntityDelta = new VTEntityDelta();
						$delta = $vtEntityDelta->getEntityDelta($moduleName, $entity->getId(), false);
						foreach ($referenceFocus->column_fields as $fieldName => $fieldValue) {
							/** @var string|null $fieldValue 項目の値（null は以前も html_entity_decode() が '' にしていた） */
							$referenceFocus->column_fields[$fieldName] = html_entity_decode((string) $fieldValue, ENT_QUOTES, $default_charset);
							$delta[$fieldName]['currentValue'] = html_entity_decode((string) $fieldValue, ENT_QUOTES, $default_charset);
						}
						$referenceFocus->isLineItemUpdate = false;
						$referenceFocus->isWorkFlowFieldUpdate = true;
						$referenceFocus->workflow_task_id = $this->id;
						$referenceFocus->workflow_skip_field_array = $workflow_skip_field_array;

						// ワークフローで更新された項目を参照している項目に反映させる
						$tmpEntity = VTEntityData::fromCRMEntity($referenceFocus);
						$vtEntityDelta = new VTEntityDelta();
						$vtEntityDelta->handleEvent("vtiger.entity.beforesave", $tmpEntity);
						
						if (strpos($fieldInfo['value'], 'aggregate') !== false) {
							global $VTIGER_BULK_SAVE_MODE;
							$VTIGER_BULK_SAVE_MODE = true;
							$referenceFocus->saveentity($referenceFocus->moduleName);
							$VTIGER_BULK_SAVE_MODE = false;
						}else{
							$referenceFocus->saveentity($referenceFocus->moduleName);
						}
						// ワークフローで更新された項目を参照している項目に反映させる
						$tmpEntity = VTEntityData::fromCRMEntity($referenceFocus);
						$vtEntityDelta->setEntityDelta($moduleName, $tmpEntity->getId(), $delta);
						$vtEntityDelta->setNewEntity($moduleName, $tmpEntity->getId(), $tmpEntity);

						if ($referenceEntityFields == true) {
							Vtiger_Functions::updateCRMRecordLabel($referenceFocus->moduleName, $referenceFocus->id);
						}
						$referenceIds[] = $referenceFocus->id;
					}
				}
			}

			// Reverting back the action name as there can be some dependencies on this.
			$_REQUEST['action'] = $actionName;
		}
		$util->revertUser();
		$_FILES = $tmpFiles;
	}

	//Function use to convert the field value in to current user format
	/**
	 * @param WebserviceField|null $fieldObj
	 * @param string|int|float|bool|null $fieldValue 式の結果
	 * @return string|int|float|bool|null
	 */
	public function convertValueToUserFormat($fieldObj, $fieldValue) {
		global $current_user;
		if(!empty ($fieldObj)) {
			// handle the case for Date field
			if($fieldObj->getFieldDataType()=="date") {
				if(!empty($fieldValue)) {
					$dateFieldObj = new DateTimeField($fieldValue);
					$fieldValue = $dateFieldObj->getDisplayDate($current_user);
				}
			}

			// handle the case for currency field
			if($fieldObj->getFieldDataType()=="currency" && !empty($fieldValue)) {
				if($fieldObj->getUIType() == '71') {
					$fieldValue = CurrencyField::convertToUserFormat($fieldValue,$current_user,false);
				} else if($fieldObj->getUIType() == '72') {
					$fieldValue = CurrencyField::convertToUserFormat($fieldValue,$current_user,true);
				}
			}
		}
		return $fieldValue;
	}

	/**
	 * Function to calculate Product Unit Price.
	 * Product Unit Price value converted with based product currency
	 * @param string|int|float|bool|null $fieldValue 項目の値・式の結果
	 * @return string|int|float|bool|null
	 */
	public function calculateProductUnitPrice($fieldValue) {
		$currency_details = getAllCurrencies('all');
		for($i=0;$i<php7_count($currency_details);$i++)  {
			$curid = $currency_details[$i]['curid'];
			$cur_checkname = 'cur_' . $curid . '_check';
			$cur_valuename = 'curname' . $curid;
			if($cur_valuename == $_REQUEST['base_currency'] && ($_REQUEST[$cur_checkname] == 'on' || $_REQUEST[$cur_checkname] == 1)) {
				$fieldValue = $fieldValue * $currency_details[$i]['conversionrate'];
				$_REQUEST[$cur_valuename] = $fieldValue;
			}
		}
		return $fieldValue;
	}

	/**
	 * 項目が無い（null の）ときは、以前もメソッドの呼び出しで Error になっていたので、同じ種類の Error で止める
	 * @param WebserviceField|null $field
	 * @param string $methodName 呼び出そうとしていたメソッド名（Error のメッセージ用）
	 * @return WebserviceField
	 */
	private static function fieldOrError($field, $methodName) {
		if ($field === null) {
			throw new Error('Call to a member function ' . $methodName . '() on null');
		}
		return $field;
	}

	/**
	 * 項目の値（column_fields）を TrackableObject として返す。CRMEntity::getInstance() は getColumnFields() の
	 * TrackableObject を入れる（モジュールが見つからないときだけ配列）。配列のときは、以前もメソッドの呼び出しで
	 * Error になっていたので、同じく Error で止める
	 * @param CRMEntity $focus
	 * @return TrackableObject
	 */
	private static function trackableColumnFields($focus) {
		$columnFields = $focus->column_fields;
		if (!($columnFields instanceof TrackableObject)) {
			throw new Error('Call to a member function on array: column_fields is not a TrackableObject');
		}
		return $columnFields;
	}

	/**
	 * @param string $referencedModule
	 * @param string $referenceField
	 * @param int|string $referenceRecordId
	 * @return CRMEntity
	 */
	public function getReferenceFieldFocus($referencedModule,$referenceField,$referenceRecordId){
		global $current_user;
		$referenceRecordFocus = $this->referenceFieldFocusList[$referenceField][$referenceRecordId] ?? null;
        if (empty($referenceRecordFocus)) {
		$referenceRecordFocus = CRMEntity::getInstance($referencedModule);
		$referenceRecordFocus->id = $referenceRecordId;
		$referenceRecordFocus->mode = 'edit';
		if (isRecordExists($referenceRecordId) || $referencedModule=="Users") {
			$referenceRecordFocus->retrieve_entity_info($referenceRecordId, $referencedModule);
		}
		$referenceRecordFocus->clearSingletonSaveFields();

		$referenceModuleHandler = vtws_getModuleHandlerFromName($referencedModule, $current_user);
		$referenceHandlerMeta = $referenceModuleHandler->getMeta();
		self::trackableColumnFields($referenceRecordFocus)->pauseTracking();
		$referenceRecordFocus->column_fields = DataTransform::sanitizeDateFieldsForInsert($referenceRecordFocus->column_fields, $referenceHandlerMeta);
		$referenceRecordFocus->column_fields = DataTransform::sanitizeCurrencyFieldsForInsert($referenceRecordFocus->column_fields, $referenceHandlerMeta);
		self::trackableColumnFields($referenceRecordFocus)->resumeTracking();
			$this->referenceFieldFocusList[$referenceField][$referenceRecordId] = $referenceRecordFocus;
		}

		return $referenceRecordFocus;
	}

	//子モジュールのIDを取得する
	/**
	 * @param string $referenceField
	 * @param string $related_module
	 * @param string $moduleName
	 * @param int|string $parentRecordId
	 * @return list<string>
	 */
	public function getChildReferenceRecordId($moduleName, $referenceField, $related_module, $parentRecordId){
		global $currentModule, $adb;

		$currentModule = CRMEntity::getInstance($moduleName);
        $other = CRMEntity::getInstance($related_module);

        $query = "SELECT vtiger_crmentity.*, $other->table_name.*";

        $more_relation = '';
        if (!empty($other->tab_name_index)) {
            foreach ($other->tab_name_index as $tname => $tindex) {
				if($tname == 'vtiger_crmentity' || $tname == $other->table_name) continue;
                $query .= ", $tname.*";

                $more_relation .= " LEFT JOIN $tname ON $tname.$tindex = $other->table_name.$other->table_index";
            }
        }

        $query .= " FROM $other->table_name";
        $query .= " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = $other->table_name.$other->table_index";
        $query .= $more_relation;
        $query .= " LEFT JOIN vtiger_users ON vtiger_users.id = vtiger_crmentity.smownerid";
        $query .= " LEFT JOIN vtiger_groups ON vtiger_groups.groupid = vtiger_crmentity.smownerid";
        $query .= " WHERE vtiger_crmentity.deleted = 0 AND $other->table_name.$referenceField = $parentRecordId";

		$result = $adb->query($query);
		$rows = $adb->num_rows($result);
		$returnids = array();
		if($rows > 0){
			for ($i=0; $i < $rows; $i++) { 
				$crmid = $adb->query_result($result, $i, 'crmid');
				$returnids[] = $crmid;
			}
		}

		return $returnids;
	}
}

?>
