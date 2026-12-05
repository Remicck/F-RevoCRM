<?php
/* ***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

require_once 'include/Webservices/Create.php';
require_once 'include/Webservices/Update.php';
require_once 'include/Webservices/Delete.php';
require_once 'include/Webservices/Revise.php';
require_once 'include/Webservices/Retrieve.php';
require_once 'include/Webservices/DataTransform.php';
require_once 'vtlib/Vtiger/Utils.php';
require_once 'modules/Vtiger/CRMEntity.php';
require_once 'include/QueryGenerator/QueryGenerator.php';
require_once 'vtlib/Vtiger/Mailer.php';
require_once 'include/events/include.inc';
vimport('includes.runtime.EntryPoint');

/**
 * @phpstan-import-type ImportInfo from Import_Queue_Action
 * @phpstan-import-type ReferenceCache from Import_Reference_Model
 */
class Import_Data_Action extends Vtiger_Action_Controller {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var list<VTEntityData>|null */
	public $entityData;

	/** @var string vtiger_import_queue.importid */
	var $id;
	/** @var Users|Users_Record_Model */
	var $user;
	/** @var string|null */
	var $module;
	/** @var array<string, int>|null field_mapping（項目名 => 列番号） */
	var $fieldMapping;
	/** @var string|null */
	var $mergeType;
	/** @var array<string, string>|string merge_fields（項目名 => 表示名。空なら array()） */
	var $mergeFields;
	/** @var array<string, mixed>|string|null default_values（項目名 => 既定値。JSON 文字列のままのときもある） */
	var $defaultValues;
	/** @var string|null */
	var $lineitem_currency_id;
	/** @var string|null */
	var $paging;
	/** @var array<mixed> */
	var $importedRecordInfo = array();
	/** @var array<string, array<mixed>> */
	protected $allPicklistValues = array();
	/** @var bool */
	var $batchImport = true;
	/** @var list<VTEntityData>|null */
	public $entitydata = array();
	/** @var string */
	var $recordSource = 'IMPORT';

	/** @var int */
	static $IMPORT_RECORD_NONE = 0;
	/** @var int */
	static $IMPORT_RECORD_CREATED = 1;
	/** @var int */
	static $IMPORT_RECORD_SKIPPED = 2;
	/** @var int */
	static $IMPORT_RECORD_UPDATED = 3;
	/** @var int */
	static $IMPORT_RECORD_MERGED = 4;
	/** @var int */
	static $IMPORT_RECORD_FAILED = 5;

	/**
	 * @param ImportInfo $importInfo
	 * @param Users|Users_Record_Model $user
	 */
	public function __construct($importInfo, $user) {
		$this->id = $importInfo['id'];
		$this->module = $importInfo['module'];
		$this->fieldMapping = $importInfo['field_mapping'];
		$this->mergeType = $importInfo['merge_type'];
		if (!$importInfo['merge_fields']) {
			$this->mergeFields = array();
		} else {
			$this->mergeFields = $importInfo['merge_fields'];
		}
		$this->defaultValues = $importInfo['default_values'];
		$this->lineitem_currency_id = $importInfo['lineitem_currency_id'];
		$this->user = $user;
		$this->paging = $importInfo['paging'];
	}

	/**
	 * @return void
	 */
	public function process(Vtiger_Request $request) {
		return;
	}

	/**
	 * 値を、文字列を受け取る組み込み関数に渡したときと同じ変換で文字列にする（null は空文字）。
	 * 文字列にできない値（配列など）は、組み込み関数に渡したときと同じく TypeError で止める
	 * @param mixed $value
	 * @return string
	 */
	private static function toStringValue($value) {
		if (is_string($value)) {
			return $value;
		}
		if (is_scalar($value) || $value === null) {
			return (string) $value;
		}
		throw new TypeError('The value must be of type string, '.gettype($value).' given');
	}

	/**
	 * キューの tabid に当たるモジュール名。モジュールが見つからない（null）ときは空文字を返す。
	 * CRMEntity::getInstance() などは null と空文字を同じに扱う（どちらもモジュールのファイルが見つからず、その場で止まる）
	 * @return string
	 */
	private function getModuleNameString() {
		return (string) $this->module;
	}

	/**
	 * @param EntityMeta $moduleMeta
	 * @return array<mixed>
	 */
	public function getDefaultFieldValues($moduleMeta) {
		/** @var array<string, array<mixed>> $cachedDefaultValues */
		static $cachedDefaultValues = array();

		if (isset($cachedDefaultValues[$this->module])) {
			return $cachedDefaultValues[$this->module];
		}

		$defaultValues = array();
		if (!empty($this->defaultValues)) {
			if (!is_array($this->defaultValues)) {
				/** @var array<string, mixed>|null $decodedDefaultValues 「項目名 => 既定値」の JSON */
				$decodedDefaultValues = Zend_Json::decode($this->defaultValues);
				$this->defaultValues = $decodedDefaultValues;
			}
			if ($this->defaultValues != null) {
				$defaultValues = $this->defaultValues;
			}
		}
		$moduleFields = $moduleMeta->getModuleFields();
		$moduleMandatoryFields = $moduleMeta->getMandatoryFields();
		foreach ($moduleMandatoryFields as $mandatoryFieldName) {
			if (empty($defaultValues[$mandatoryFieldName])) {
				$fieldInstance = $moduleFields[$mandatoryFieldName];
				if ($fieldInstance->getFieldDataType() == 'owner') {
					$defaultValues[$mandatoryFieldName] = $this->user->id;
				} elseif ($fieldInstance->getFieldDataType() != 'datetime' && $fieldInstance->getFieldDataType() != 'date' && $fieldInstance->getFieldDataType() != 'time' && $fieldInstance->getFieldDataType() != 'reference') {
					$defaultValues[$mandatoryFieldName] = '????';
				}
			}
		}
		foreach ($moduleFields as $fieldName => $fieldInstance) {
			$fieldDefaultValue = $fieldInstance->getDefault();
			if (empty($defaultValues[$fieldName])) {
				if ($fieldInstance->getUIType() == '52') {
					$defaultValues[$fieldName] = $this->user->id;
				} elseif (($fieldInstance->getFieldDataType() == 'picklist') && !empty($fieldDefaultValue)) {
					$defaultValues[$fieldName] = trim($fieldDefaultValue);
				} elseif (!empty($fieldDefaultValue)) {
					$defaultValues[$fieldName] = $fieldDefaultValue;
				}
			}
		}
		$className = get_class($moduleMeta);
		if ($className != 'VtigerLineItemMeta') {
			$cachedDefaultValues[$this->module] = $defaultValues;
		}
		return $defaultValues;
	}

	/**
	 * @return bool|null
	 */
	public function import() {
		if(!$this->initializeImport()) return false;
		$this->importData();
		$this->finishImport();
		return null;
	}

	/**
	 * @return void
	 */
	public function importData() {
		$focus = CRMEntity::getInstance($this->getModuleNameString());
		$moduleModel = Vtiger_Module_Model::getInstance($this->module);
		// pre fetch the fields and premmisions of module
		Vtiger_Field_Model::getAllForModule($moduleModel);
		if ($this->user->is_admin == 'off') {
			Vtiger_Field_Model::preFetchModuleFieldPermission($moduleModel->getId());
		}
		if (method_exists($focus, 'createRecords')) {
			$focus->createRecords($this);
		} else {
			$this->createRecords();
		}
	}

	/**
	 * @return bool
	 */
	public function initializeImport() {
		global $adb;
		$lockInfo = Import_Lock_Action::isLockedForModule($this->module);
		$importUserId = $this->user->id;
		if (isset($lockInfo)) {
			// 他ユーザーがインポート対象のモジュールに対してインポートしている場合はインポートしない
			if ($lockInfo['userid'] != $importUserId) {
				Import_Utils_Helper::showImportLockedError($lockInfo);
				return false;
			}

			// スケジュールインポートにより、同一ユーザーでも前回のインポートが完了していない場合もインポートしない
			// ※処理済みのレコードが$pagingLimitの倍数でない場合を前回のインポートが完了していないとみなす
			$configReader = new Import_Config_Model();
			/** @var string $importPagingLimit Import_Config_Model で定義した値 */
			$importPagingLimit = $configReader->get('importPagingLimit');
			$pagingLimit = intval($importPagingLimit);
			$importTable = Import_Utils_Helper::getDbTableName($this->user, $this->id);
			$finishedImportQuery = 'SELECT count(*) AS imported FROM '.$importTable.' WHERE `status` != ?';
			$finishedImportResult = $adb->pquery($finishedImportQuery, array(Import_Data_Action::$IMPORT_RECORD_NONE));
			$finishedImportCount = $adb->query_result($finishedImportResult, 0, 'imported');
			if($lockInfo['importid'] == $this->id && $finishedImportCount % $pagingLimit != 0 ) {
				return false;
			}
		} else {
			Import_Lock_Action::lock($this->id, $this->module, $this->user);
		}
		return true;
	}

	/**
	 * @return void
	 */
	public function finishImport() {
		Import_Lock_Action::unLock($this->user, $this->module);
		Import_Queue_Action::finish($this->user, $this->id);
	}

	/**
	 * @return void
	 */
	public function updateModuleSequenceNumber() {
		$moduleName = $this->getModuleNameString();
		$focus = CRMEntity::getInstance($moduleName);
		$focus->updateMissingSeqNumber($moduleName);
	}

	/**
	 * @param int|string|null $entryId
	 * @param array<string, mixed> $entityInfo
	 * @return void
	 */
	public function updateImportStatus($entryId, $entityInfo) {
		$adb = PearDatabase::getInstance();
		$recordId = null;
		if (!empty($entityInfo['id'])) {
			$entityIdComponents = vtws_getIdComponents(self::toStringValue($entityInfo['id']));
			$recordId = $entityIdComponents[1];
		}
		$adb->pquery('UPDATE '.Import_Utils_Helper::getDbTableName($this->user, $this->id).' SET status=?, recordid=? WHERE id=?', array($entityInfo['status'], $recordId, $entryId));
	}

	/**
	 * @return bool|null
	 */
	public function createRecords() {
		$adb = PearDatabase::getInstance();
		$moduleName = $this->getModuleNameString();
		$tabId = getTabid($moduleName);

		$focus = CRMEntity::getInstance($moduleName);
		$moduleHandler = vtws_getModuleHandlerFromName($moduleName, $this->user);
		$moduleMeta = $moduleHandler->getMeta();
		$moduleObjectId = $moduleMeta->getEntityId();

		$moduleFields = $moduleMeta->getModuleFields();
		if ($moduleName === 'Calendar') {
			$eventModuleHandler = vtws_getModuleHandlerFromName('Events', $this->user);
			$eventModuleFields = $eventModuleHandler->getMeta()->getModuleFields();
			foreach ($eventModuleFields as $fieldName => $fieldModel) {
				if (stripos($fieldName, 'cf_') !== false) {
					$moduleFields[$fieldName] = $fieldModel;
				}
			}
		}

		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
		$moduleImportableFields = $moduleModel->getAdditionalImportFields();
		$moduleFields = array_merge($moduleFields, $moduleImportableFields);

		$createdRecords = array();
		$entityData = array();
		$tableName = Import_Utils_Helper::getDbTableName($this->user, $this->id);
        $params = array();
		$sql = 'SELECT * FROM '.$tableName.' WHERE status = ?';
        array_push($params, Import_Data_Action::$IMPORT_RECORD_NONE);

		$configReader = new Import_Config_Model();
		if ($this->batchImport) {
			/** @var string $importBatchLimit Import_Config_Model で定義した値 */
			$importBatchLimit = $configReader->get('importBatchLimit');
			$sql .= ' LIMIT '.$importBatchLimit;
		} else if ($this->paging) {
			/** @var string $pagingLimit Import_Config_Model で定義した値 */
			$pagingLimit = $configReader->get('importPagingLimit');
			$sql .= ' LIMIT '. $pagingLimit;
		}

		$result = $adb->pquery($sql, $params);
		$numberOfRecords = $adb->num_rows($result);

		if ($numberOfRecords <= 0) {
			return null;
		}
		
		// 関連項目のキャッシュを作成
		$cache = $this->createCacheForReference($moduleFields);

		$fieldMapping = $this->fieldMapping;
		$fieldColumnMapping = $moduleMeta->getFieldColumnMapping();

		$createRecordExists = method_exists($focus, 'importRecord');
		// importRecord() が無いモジュールでだけ使う（下の else 側）。ここで作られる
		$queryGenerator = null;
		$mergeFields = array();
		if (!$createRecordExists) {
			$queryGenerator = new QueryGenerator($moduleName, $this->user);
			$customView = new CustomView($moduleName);
			$viewId = $customView->getViewIdByName('All', $moduleName);
			if (!empty($viewId)) {
				$queryGenerator->initForCustomViewById($viewId);
			} else {
				$queryGenerator->initForDefaultCustomView();
			}

			$fieldsList = array('id');
			$queryGenerator->setFields($fieldsList);

			$mergeFields = $this->mergeFields;
			if ($queryGenerator->getWhereFields() && $mergeFields) {
				$queryGenerator->addConditionGlue(QueryGenerator::$AND);
			}
		}

		$mergedRecords = array();
		for ($i = 0; $i < $numberOfRecords; ++$i) {
			$row = $adb->raw_query_result_rowdata($result, $i);
			// 行を取得できなかったときは処理しない
			if ($row === false) {
				continue;
			}
			$rowId = $row['id'];
			$entityInfo = null;
			$fieldData = array();
			// 項目の対応が無いときは、値を取り出さない
			foreach ($fieldMapping ?? array() as $fieldName => $index) {
				$fieldData[$fieldName] = trim((string)$row[$fieldName]);
				if($fieldData[$fieldName]==''){
					$ColumnNamekey = $fieldColumnMapping[$fieldName];
					if(!empty(trim((string)$row[$ColumnNamekey]))){
						$fieldData[$fieldName] = trim((string)$row[$ColumnNamekey]);
					}
				}
			}

			$mergeType = $this->mergeType;
			$createRecord = false;

			if ($createRecordExists && method_exists($focus, 'importRecord')) {
				$entityInfo = $focus->importRecord($this, $fieldData);
				if ($entityInfo) {
					$entityIdComponents = vtws_getIdComponents(self::toStringValue($entityInfo['id']));
					$createdRecords[] = $entityIdComponents[1];
				}
			} else {
				if (!empty($mergeType) && $mergeType != Import_Utils_Helper::$AUTO_MERGE_NONE) {
					// importRecord() が無いときは上で作っているので null にはならない。null なら呼び出しと同じ Error にする
					if ($queryGenerator === null) {
						throw new Error('Call to a member function addConditionGlue() on null');
					}
					if (php7_count($this->mergeFields) == 0) {
						$mergeType = Import_Utils_Helper::$AUTO_MERGE_IGNORE;
					}
					$index = 0;
					foreach ($mergeFields as $mergeFieldName => $mergeFieldLabel) {
						if ($index != 0) {
							$queryGenerator->addConditionGlue(QueryGenerator::$AND);
						}
						$comparisonValue = $fieldData[$mergeFieldName];
						$fieldInstance = $moduleFields[$mergeFieldName];
						$fieldDataType = $fieldInstance->getFieldDataType();
						switch ($fieldDataType) {
							case 'owner'	:	$userId = getUserId_Ol($comparisonValue);
												$comparisonValue = getUserFullName($userId);
												break;
							case 'reference':	$parsedMergeValue = Import_Reference_Model::parse($comparisonValue);
												if ($parsedMergeValue['label'] !== null) {
													$comparisonValue = $parsedMergeValue['label'];
												}
												// Module::::field====value 形式は値にラベルを含まないため、比較値を
												// 作れずこの形式では重複が検出されない。従来からの挙動であり、
												// 重複マージは既存レコードを上書き・マージする処理のため、
												// 挙動を変える場合は影響の確認を分けて行う。
												break;
							case 'currency'	:	if (!empty($comparisonValue)) {
													$comparisonValue = CurrencyField::convertToUserFormat($comparisonValue, $this->user, TRUE, FALSE);
												}
												break;
						}
						$queryGenerator->addCondition($mergeFieldName, $comparisonValue, 'e', '', '', '', true);
						$index++;
					}
					$query = $queryGenerator->getQuery();
					// to eliminate clash of next record values
					$queryGenerator->clearConditionals();
					$duplicatesResult = $adb->pquery($query, array());
					$noOfDuplicates = $adb->num_rows($duplicatesResult);

					if ($noOfDuplicates > 0) {
						if ($mergeType == Import_Utils_Helper::$AUTO_MERGE_IGNORE) {
							$entityInfo['status'] = self::$IMPORT_RECORD_SKIPPED;
						} elseif ($mergeType == Import_Utils_Helper::$AUTO_MERGE_OVERWRITE || $mergeType == Import_Utils_Helper::$AUTO_MERGE_MERGEFIELDS) {
							$userPriviligesModel = Users_Privileges_Model::getInstanceById($this->user->id);
							$baseRecordId = $adb->query_result($duplicatesResult, $noOfDuplicates - 1, $fieldColumnMapping['id']);
							$baseEntityId = vtws_getId($moduleObjectId, $baseRecordId);
							$baseRecordModel = Vtiger_Record_Model::getInstanceById($baseRecordId);


							if ($mergeType == Import_Utils_Helper::$AUTO_MERGE_OVERWRITE) {
								try {
									$fieldData = $this->transformForImport($fieldData, $moduleMeta, $cache);
									$fieldData['id'] = $baseEntityId;
									$entityInfo = $this->importRecord($fieldData, 'update');
									if ($entityInfo) {
										$entityIdComponents = vtws_getIdComponents(self::toStringValue($entityInfo['id']));
										$createdRecords[] = $entityIdComponents[1];
										$mergedRecords[] = $entityIdComponents[1];
									}
								} catch (ImportException $e) {
									$entityInfo['status'] = self::$IMPORT_RECORD_SKIPPED;
								}
							}

							if ($mergeType == Import_Utils_Helper::$AUTO_MERGE_MERGEFIELDS) {
								$filteredFieldData = array();
								foreach ($fieldData as $fieldName => $fieldValue) {
									// empty will give false for value = 0
									if (!empty($fieldValue) || $fieldValue != "") {
										$filteredFieldData[$fieldName] = $fieldValue;
									}
								}

								// Custom handling for default values & mandatory fields
								// need to be taken care than normal import as we merge
								// existing record values with newer values.
								$fillDefault = false;
								$mandatoryValueChecks = false;
								if ($userPriviligesModel->hasModuleActionPermission($tabId, 'DetailView')) {
									$existingFieldValues = $baseRecordModel->getData();
									if ($moduleName != 'Calendar') {
										$existingFieldValues = vtws_retrieve($baseEntityId, $this->user);
									}
									$defaultFieldValues = $this->getDefaultFieldValues($moduleMeta);

									foreach ($existingFieldValues as $fieldName => $fieldValue) {
										if (empty($fieldValue) && empty($filteredFieldData[$fieldName]) && !empty($defaultFieldValues[$fieldName])) {
											$filteredFieldData[$fieldName] = $defaultFieldValues[$fieldName];
										}
									}
								}

								try {
									$filteredFieldData = $this->transformForImport($filteredFieldData, $moduleMeta, $cache, $fillDefault, $mandatoryValueChecks);
									$filteredFieldData['id'] = $baseEntityId;
									if ($userPriviligesModel->hasModuleActionPermission($tabId, 'EditView')) {
										$entityInfo = $this->importRecord($filteredFieldData, 'revise');
										if ($entityInfo) {
											$entityIdComponents = vtws_getIdComponents(self::toStringValue($entityInfo['id']));
											$createdRecords[] = $entityIdComponents[1];
											$mergedRecords[] = $entityIdComponents[1];
										}
									} else {
										$entityInfo['status'] = self::$IMPORT_RECORD_SKIPPED;
									}
									$fieldData = $filteredFieldData;
								} catch (ImportException $e) {
									$entityInfo['status'] = self::$IMPORT_RECORD_SKIPPED;
								}
							}
						} else {
							$createRecord = true;
						}
					} else {
						$createRecord = true;
					}
				} else {
					$createRecord = true;
				}
				if ($createRecord) {
					try {
						$fieldData = $this->transformForImport($fieldData, $moduleMeta, $cache);
						if ($fieldData == null) {
							$entityInfo = null;
						} else {
							try {
								// to save Source of Record while Creating
								$fieldData['source'] = $this->recordSource;
								$entityInfo = $this->importRecord($fieldData, 'create');
								if ($entityInfo) {
									$entityIdComponents = vtws_getIdComponents(self::toStringValue($entityInfo['id']));
									$createdRecords[] = $entityIdComponents[1];
								}
							} catch (Exception $e) {
								global $log;
								if ($log) {
									$log->error('[Import create] failed: '.$e->getMessage()."\n".$e->getTraceAsString());
								}
							}
						}
					} catch (ImportException $e) {
						$entityInfo['status'] = self::$IMPORT_RECORD_SKIPPED;
					}
				}
			}
			if ($entityInfo == null) {
				$entityInfo = array('id' => null, 'status' => self::$IMPORT_RECORD_FAILED);
			} else if ($createRecord && $entityInfo['status'] != self::$IMPORT_RECORD_SKIPPED) {
				$entityInfo['status'] = self::$IMPORT_RECORD_CREATED;
			}
			if ($createRecord || $mergeType == Import_Utils_Helper::$AUTO_MERGE_MERGEFIELDS || $mergeType == Import_Utils_Helper::$AUTO_MERGE_OVERWRITE) {
				$entityIdComponents = vtws_getIdComponents(self::toStringValue($entityInfo['id']));
				$recordId = $entityIdComponents[1];
				$label = '';
				if (!empty($recordId)) {
					// レコードを作成・更新できたとき（$recordId がある）は、$fieldData は配列になっている
					/** @var array<string, mixed> $fieldData */
					$entityfields = getEntityFieldNames($this->module);
					/** @var list<string>|string|null $entityFieldName vtiger_entityname.fieldname（複数のときはカンマで分けた配列） */
					$entityFieldName = $entityfields['fieldname'];
					if (is_array($entityFieldName)) {
						foreach ($entityFieldName as $field) {
							$label .= self::toStringValue($fieldData[$field] ?? null)." ";
						}
					} else {
						$label = self::toStringValue($fieldData[(string) $entityFieldName] ?? null);
					}

					$adb->pquery('UPDATE vtiger_crmentity SET label=? WHERE crmid=?', array(trim($label), $recordId));
					CRMEntity::updateBasicInformation($this->module, $recordId);

					//updating solr while import records
					$recordModel = Vtiger_Record_Model::getCleanInstance($this->module);
					$focus = $recordModel->getEntity();
					$focus->id = $recordId;
					$focus->column_fields = $fieldData;
					$this->entityData[] = VTEntityData::fromCRMEntity($focus);
				}

				$label = trim($label);
				$adb->pquery('UPDATE vtiger_crmentity SET label=? WHERE crmid=?', array($label, $recordId));
				CRMEntity::updateBasicInformation($this->module, $recordId);

				//Creating entity data of updated records for post save events
				if (in_array($entityInfo['status'], array(self::$IMPORT_RECORD_MERGED, self::$IMPORT_RECORD_UPDATED))) {
					$recordModel = Vtiger_Record_Model::getCleanInstance($this->module);
					$focus = $recordModel->getEntity();
					$focus->id = $recordId;
					$focus->column_fields = $entityInfo;
					$this->entitydata[] = VTEntityData::fromCRMEntity($focus);
				}
			}

			$this->updateImportStatus($rowId, $entityInfo);
		}

		//Update missing seq numbers
		$focus = CRMEntity::getInstance($moduleName);
		$focus->updateMissingSeqNumber($moduleName);
		if($moduleName == "Calendar"){
			$focus->updateMissingSeqNumber("Events");
		}

		//Creating entity data of created records for post save events 
		if (!empty($createdRecords)) {
			$recordModels = Vtiger_Record_Model::getInstancesFromIds($createdRecords, $this->module);
			$entityInfos = array();
			foreach ($recordModels as $recordModel) {
				$focus = $recordModel->getEntity();
				$entityInfos[] = VTEntityData::fromCRMEntity($focus);
			}
			$entitydata = $this->entitydata;
			// createRecords() の最後で null にするため、同じインスタンスで 2 回呼ぶと null になる（array_merge() と同じく止める）
			if ($entitydata === null) {
				throw new TypeError('array_merge(): Argument #1 must be of type array, null given');
			}
			$this->entitydata = array_merge($entitydata, $entityInfos);
		}

		//Triggering post save events
		if ($this->entitydata) {
			$entity = new VTEventsManager($adb);
			$entity->triggerEvent('vtiger.batchevent.save', $this->entitydata);
		}
		$this->entitydata = null;
		$result = null;
		return true;
	}

	/**
	 * @param array<string, mixed> $fieldData
	 * @param EntityMeta $moduleMeta
	 * @param ReferenceCache|null $cache
	 * @param bool $fillDefault
	 * @param bool $checkMandatoryFieldValues
	 * @return array<string, mixed>|null
	 */
	public function transformForImport($fieldData, $moduleMeta, $cache, $fillDefault = true, $checkMandatoryFieldValues = true) {
		global $current_user;
		$adb = PearDatabase::getInstance();
		$moduleImportableFields = array();
		$moduleFields = $moduleMeta->getModuleFields();
		$moduleName = $moduleMeta->getEntityName();

		if ($moduleName === 'Calendar') {
			$eventModuleHandler = vtws_getModuleHandlerFromName('Events', $this->user);
			$eventModuleFields = $eventModuleHandler->getMeta()->getModuleFields();
			if(!array_key_exists('visibility', $fieldData)){
				$fieldData['visibility'] = $current_user->calendarsharedtype;
			}
			foreach ($eventModuleFields as $fieldName => $fieldModel) {
				if (empty($moduleFields[$fieldName])) {
					$moduleFields[$fieldName] = $fieldModel;
				}
			}
		}

		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
		// for Inventory Module Import, LineItem will come as a module
		if ($moduleModel) {
			$moduleImportableFields = $moduleModel->getAdditionalImportFields();
		}
		$moduleFields = array_merge($moduleFields, $moduleImportableFields);

		$defaultFieldValues = $this->getDefaultFieldValues($moduleMeta);
		foreach ($defaultFieldValues as $defaultFieldName => $defaultFieldValue) {
			$fieldInstance = $moduleFields[$defaultFieldName];
			if ($fieldInstance) {
				$fieldDataType = $fieldInstance->getFieldDataType();
				if ($fieldDataType == 'datetime' && !empty($defaultFieldValues[$defaultFieldName])) {
					$defaultFieldValues[$defaultFieldName] = getValidDBInsertDateTimeValue(self::toStringValue($defaultFieldValues[$defaultFieldName]));
				}
			}
		}
		foreach ($fieldData as $fieldName => $fieldValue) {
			$fieldInstance = $moduleFields[$fieldName];
			$fieldDataType = $fieldInstance->getFieldDataType();
			if ($fieldDataType == 'owner') {
				$ownerId = getUserId_Ol(trim($fieldValue));
				if (empty($ownerId)) {
					$ownerId = getGrpId($fieldValue);
				}
				if (empty($ownerId) && isset($defaultFieldValues[$fieldName])) {
					$ownerId = $defaultFieldValues[$fieldName];
				}
				// 担当の確認は ID を配列のキーとして探すので、キーにするときと同じ変換をする（既定値は JSON の値なので真偽値・数値もありうる）
				// 空のときは下で確認を呼ばない
				$assignToId = empty($ownerId) ? '' : $ownerId;
				if (is_bool($assignToId) || is_float($assignToId)) {
					$assignToId = (int) $assignToId;
				} elseif (!is_int($assignToId) && !is_string($assignToId)) {
					throw new TypeError('Cannot access offset of type ' . get_debug_type($assignToId) . ' on array');
				}
				if (empty($ownerId) ||
						!Import_Utils_Helper::hasAssignPrivilege($moduleName, $assignToId)) {
					$ownerId = $this->user->id;
				}
				$fieldData[$fieldName] = $ownerId;
			} elseif ($fieldDataType == 'multipicklist' || $fieldName == 'tags') {
				$trimmedValue = trim($fieldValue);

				if (!$trimmedValue && isset($defaultFieldValues[$fieldName])) {
					$explodedValue = explode(',', self::toStringValue($defaultFieldValues[$fieldName]));
				} else {
					$explodedValue = explode(' |##| ', $trimmedValue);
				}
				if($trimmedValue && strpos($trimmedValue, ' |##| ') === false) {
					$explodedValue = explode(',', $trimmedValue);
				}

				foreach ($explodedValue as $key => $value) {
					$explodedValue[$key] = trim($value);
				}

				$implodeValue = implode(' |##| ', $explodedValue);
				$fieldData[$fieldName] = $implodeValue;
			} elseif ($fieldDataType == 'reference') {
				if (!empty($fieldValue)) {
					$parsed = Import_Reference_Model::parse($fieldValue);
					$fieldData[$fieldName] = Import_Reference_Model::resolve(
							$parsed, $fieldInstance, $cache, $this->user, $moduleName);
				} else {
					$referencedModules = $fieldInstance->getReferenceList();
					if ($referencedModules[0] == 'Users') {
						if (isset($defaultFieldValues[$fieldName])) {
							$fieldData[$fieldName] = $defaultFieldValues[$fieldName];
						}
						if ($fieldInstance->isMandatory() && (empty($fieldData[$fieldName]) || !Import_Utils_Helper::hasAssignPrivilege($moduleName, $fieldData[$fieldName]))) {
							$fieldData[$fieldName] = $this->user->id;
						}
					} else {
						$fieldData[$fieldName] = '';
					}
				}
			} elseif ($fieldDataType == 'picklist' || $fieldName == 'salutationtype') {
				$fieldValue = trim(strip_tags(decode_html($fieldValue)));
				global $default_charset;

				// Importで指定されたデフォルト値のみを取得（項目定義のデフォルト値は使用しない）
				$importDefaultValues = array();
				if (!empty($this->defaultValues)) {
					/** @var array<string, mixed>|null $importDefaultValues 「項目名 => 既定値」 */
					$importDefaultValues = is_array($this->defaultValues) ? $this->defaultValues : Zend_Json::decode($this->defaultValues);
				}

				// 空の値の場合の処理
				if (empty($fieldValue)) {
					// Importで指定されたデフォルト値がある場合はそれを使用
					if (isset($importDefaultValues[$fieldName]) && !empty($importDefaultValues[$fieldName])) {
						$fieldValue = $importDefaultValues[$fieldName];
					} else {
						$skippedInventoryFields = array(
							'SalesOrder' => array('invoicestatus')
						);
						// 必須項目で空の場合はエラー
						if ($fieldInstance->isMandatory()) {
							if (!(isset($skippedInventoryFields[$moduleName]) && in_array($fieldName, $skippedInventoryFields[$moduleName]))) {
								return null;
							}
						}
						// 必須でなければ空のまま
						$fieldData[$fieldName] = '';
						continue;
					}
				}

				if (!isset($this->allPicklistValues[$fieldName])) {
					$this->allPicklistValues[$fieldName] = $fieldInstance->getPicklistDetails();
				}
				$allPicklistDetails = $this->allPicklistValues[$fieldName];

				$allPicklistValues = array();
				foreach ($allPicklistDetails as $picklistDetails) {
					$allPicklistValues[] = $picklistDetails['value'];
				}

				//$fieldValueが日本語の場合に翻訳可能か調べる。
				foreach($allPicklistDetails as $picklistDetails){
					if($fieldValue == $picklistDetails['label']){
						$fieldValue = $picklistDetails['value'];
						break;
					}
					// 翻訳後の値とも比較する（hdnTaxTypeなど の特殊なフィールド用）
					$translatedValue = vtranslate($picklistDetails['value'], $moduleName);
					if (trim(self::toStringValue($fieldValue)) === trim($translatedValue)) {
						$fieldValue = $picklistDetails['value'];
						break;
					}
				}

				$picklistValueInLowerCase = strtolower($fieldValue);
				$allPicklistValuesInLowerCase = array_map('strtolower', $allPicklistValues);
				// 選択肢が無いときは下の in_array() が false になり、使われない
				$picklistDetails = array();
				if (sizeof($allPicklistValuesInLowerCase) > 0 && sizeof($allPicklistValues) > 0) {
					$picklistDetails = array_combine($allPicklistValuesInLowerCase, $allPicklistValues);
				}

				if (!in_array($picklistValueInLowerCase, $allPicklistValuesInLowerCase)) {
					// 存在しないPicklist値の場合はエラーとしてインポート失敗にする
					return null;
				} else {
					$fieldData[$fieldName] = $picklistDetails[$picklistValueInLowerCase];
				}
			} else if ($fieldDataType == 'currency') {
				// While exporting we are exporting as user format, we should import as db format while importing
				if ($fieldInstance->getUIType() == 72 || $fieldName == 'listprice') {
					// if It is line item field we should not convert the value just map that as selected currency
					$fieldData[$fieldName] = $fieldValue;
				} else {
					if (!empty($fieldValue)) {
						$fieldValue = CurrencyField::convertToUserFormat($fieldValue, $current_user, true);
						$fieldData[$fieldName] = CurrencyField::convertToDBFormat($fieldValue, $current_user, false);
					}
				}
			} else if($fieldDataType == 'boolean') {
				$fieldValue = strtolower($fieldValue);
				if($fieldValue == 'yes' || $fieldValue == 1) {
					$fieldData[$fieldName] = 1;
				} else {
					$fieldData[$fieldName] = 0;
				}
			} else if($fieldDataType == 'ownergroup') {
				$groupId = getGrpId(trim($fieldValue));
				if (empty($groupId) && isset($defaultFieldValues[$fieldName])) {
					$groupId = $defaultFieldValues[$fieldName];
				}
				$fieldData[$fieldName] = $groupId;
			} else {
				if ($fieldDataType == 'datetime' && !empty($fieldValue)) {
					if ($fieldValue == null || $fieldValue == '0000-00-00 00:00:00') {
						$fieldValue = '';
					} 
					$valuesList = explode(' ', $fieldValue);
					if(php7_count($valuesList) == 1) $fieldValue = '';
					$fieldValue = getValidDBInsertDateTimeValue($fieldValue);
					if (preg_match("/^[0-9]{2,4}[-][0-1]{1,2}?[0-9]{1,2}[-][0-3]{1,2}?[0-9]{1,2} ([0-1][0-9]|[2][0-3])([:][0-5][0-9]){1,2}$/",
							(string) $fieldValue) == 0) {
						$fieldValue = '';
					}
					$fieldData[$fieldName] = $fieldValue;
				}
				if ($fieldDataType == 'time' && !empty($fieldValue)) {
					if($fieldValue == null) {
						$fieldValue = '';
						$fieldData[$fieldName] = $fieldValue;
					}
				}
				if ($fieldDataType == 'date' && !empty($fieldValue)) {
					if ($fieldValue == null || $fieldValue == '0000-00-00') {
						$fieldValue = '';
					}

					$valuesList = explode(' ', $fieldValue);
					if (php7_count($valuesList) > 1) {
						$fieldValue = $valuesList[0];
					}

					$userDateFormat = $current_user->column_fields['date_format'];
					if ('dd.mm.yyyy' === $userDateFormat) {
						$dateFormat = 'd.m.Y';
					} else if ('mm.dd.yyyy' === $userDateFormat) {
						$dateFormat = 'm.d.Y';
					} else if ('yyyy.mm.dd' === $userDateFormat) {
						$dateFormat = 'Y.m.d';
					} else if ('dd/mm/yyyy' === $userDateFormat) {
						$dateFormat = 'd/m/Y';
					} else if ('mm/dd/yyyy' === $userDateFormat) {
						$dateFormat = 'm/d/Y';
					} else if ('yyyy/mm/dd' === $userDateFormat) {
						$dateFormat = 'Y/m/d';
					} else if ('dd-mm-yyyy' === $userDateFormat) {
						$dateFormat = 'd-m-Y';
					} else if ('mm-dd-yyyy' === $userDateFormat) {
						$dateFormat = 'm-d-Y';
					} else {
						$dateFormat = 'Y-m-d';
					}

					if (preg_match('/\d{4}-\d{2}-\d{2}/', $fieldValue)) {
						$fieldValue = date($dateFormat, (int) strtotime($fieldValue));
					}
					$fieldValue = getValidDBInsertDateValue($fieldValue);
					if (preg_match("/^[0-9]{2,4}[-][0-1]{1,2}?[0-9]{1,2}[-][0-3]{1,2}?[0-9]{1,2}$/", $fieldValue) == 0) {
						$fieldValue = '';
					}
					$fieldData[$fieldName] = $fieldValue;
				}

				if (($fieldValue == NULL || $fieldValue == "") && isset($defaultFieldValues[$fieldName])) {
					$fieldData[$fieldName] = $fieldValue = $defaultFieldValues[$fieldName];
				}
			}
		}
		if ($fillDefault) {
			foreach ($defaultFieldValues as $fieldName => $fieldValue) {
				if (!isset($fieldData[$fieldName])) {
					$fieldData[$fieldName] = $defaultFieldValues[$fieldName];
				}
			}
		}

		// We should sanitizeData before doing final mandatory check below.
		$fieldData = DataTransform::sanitizeData($fieldData, $moduleMeta);
		if (($this->lineitem_currency_id)) {
			/**
			 * for unit_price field we are getting values from $_REQUEST params in
			 * insertPriceInformation() of Products/Services
			 */
			if ($fieldData['unit_price']) {
				$_REQUEST['unit_price'] = $fieldData['unit_price'];
				$_REQUEST['curname'.$this->lineitem_currency_id] = $fieldData['unit_price'];
				$_REQUEST['base_currency'] = 'curname'.$this->lineitem_currency_id;
				$_REQUEST['cur_'.$this->lineitem_currency_id.'_check'] = 1;
			}
			$fieldData['currency_id'] = $this->lineitem_currency_id;
		}

		$skippedCalendarFields = array('contact_id', 'duration_hours', 'duration_minutes', 'recurringtype', 'reminder_time', 'smcreatorid');
		$skippedInventoryFields = array(
			'SalesOrder' => array('invoicestatus')
		);

		if ($fieldData != null && $checkMandatoryFieldValues) {
			foreach ($moduleFields as $fieldName => $fieldInstance) {
				if($moduleName == "Calendar" && in_array($fieldName, $skippedCalendarFields)) continue;
				if(isset($skippedInventoryFields[$moduleName]) && in_array($fieldName, $skippedInventoryFields[$moduleName])) continue;
				if ((($fieldData[$fieldName] == '') || ($fieldData[$fieldName] == null))
        			&& $fieldInstance->isMandatory() && $fieldInstance->getPresence() != 1) {
					if($moduleName == "Calendar" && $fieldData["activitytype"] != "Task" && $fieldName == "eventstatus" && !empty($fieldData["taskstatus"])){
						$fieldData["eventstatus"] == $fieldData["taskstatus"];
					}else if($moduleName == "Calendar" && $fieldData["activitytype"] == "Task" && $fieldName == "taskstatus" && !empty($fieldData["eventstatus"])){
						$fieldData["taskstatus"] == $fieldData["eventstatus"];
					}else{
					return null;
					}
				}
			}
		}

		return $fieldData;
	}

	/**
	 * @return array{TOTAL: int|null, IMPORTED: int, FAILED: int, PENDING: int, CREATED: int, SKIPPED: int, UPDATED: int, MERGED: int}
	 */
	public function getImportStatusCount() {
		$adb = PearDatabase::getInstance();
		$tableName = Import_Utils_Helper::getDbTableName($this->user, $this->id);

		$focus = CRMEntity::getInstance($this->getModuleNameString());
		if (method_exists($focus, 'getGroupQuery')) {
			$query = $focus->getGroupQuery($tableName);
		} else {
			$query = 'SELECT status FROM '.$tableName;
		}
		$result = $adb->pquery($query, array());

		$statusCount = array('TOTAL' => 0, 'IMPORTED' => 0, 'FAILED' => 0, 'PENDING' => 0, 'CREATED' => 0, 'SKIPPED' => 0, 'UPDATED' => 0, 'MERGED' => 0);

		if ($result) {
			$noOfRows = $adb->num_rows($result);
			$statusCount['TOTAL'] = $noOfRows;
			for ($i = 0; $i < $noOfRows; ++$i) {
				$status = $adb->query_result($result, $i, 'status');
				if (self::$IMPORT_RECORD_NONE == $status) {
					$statusCount['PENDING'] ++;
				} elseif (self::$IMPORT_RECORD_FAILED == $status) {
					$statusCount['FAILED'] ++;
				} else {
					$statusCount['IMPORTED'] ++;
					switch ($status) {
						case self::$IMPORT_RECORD_CREATED	: $statusCount['CREATED']++;	break;
						case self::$IMPORT_RECORD_SKIPPED	: $statusCount['SKIPPED']++;	break;
						case self::$IMPORT_RECORD_UPDATED	: $statusCount['UPDATED']++;	break;
						case self::$IMPORT_RECORD_MERGED	: $statusCount['MERGED']++;		break;
					}
				}
			}
		}
		return $statusCount;
	}

	/**
	 * @return void
	 */
	public static function runScheduledImport() {
		global $current_user, $adb;
		$scheduledImports = self::getScheduledImport();
		$vtigerMailer = new Vtiger_Mailer();
		$vtigerMailer->IsHTML(true);
		foreach ($scheduledImports as $scheduledId => $importDataController) {
			$current_user = $importDataController->user;
			$importDataController->batchImport = false;

			if(!$importDataController->initializeImport()) { continue; }
			$importDataController->importData();
			$importStatusCount = $importDataController->getImportStatusCount();
			$recordsToImport = $importDataController->getNumberOfRecordsToImport($importDataController->user);
			$emailSubject = getTranslatedString('LBL_SCHEDULE_IMPORT_SUBJECT', 'Import').' '.$importDataController->module;
			$viewer = new Vtiger_Viewer();
			$viewer->assign('FOR_MODULE', $importDataController->module);
			$viewer->assign('INVENTORY_MODULES', getInventoryModules());
			$viewer->assign('IMPORT_RESULT', $importStatusCount);
			$viewer->assign('MODULE', 'Import');
			$importResult = $viewer->view('Import_Result_Details.tpl','Import',true);
			// 描画に失敗したとき（false）は、以前も str_replace() が '' として扱っていた
			$importResult = str_replace('align="center"', '', (string) $importResult);

                        $emailData = getTranslatedString('LBL_IMPORT_COMPLETED', 'Import').' '.$importResult.getTranslatedString('LBL_CHECK_IMPORT_STATUS', 'Import');

			$userName = getFullNameFromArray('Users', $importDataController->user->column_fields);
			$userEmail = $importDataController->user->email1;
			$vtigerMailer->AddAddress($userEmail, $userName);
			$vtigerMailer->Subject = $emailSubject;
			$vtigerMailer->Body    = $emailData;
			$vtigerMailer->Send(true);

			//未完了のインポートがない場合のみ終了する
			$importTable = Import_Utils_Helper::getDbTableName($importDataController->user, $importDataController->id);
			$unfinishedImportQuery = 'SELECT count(status) FROM ' . $importTable . ' WHERE status = 0 GROUP BY status';
			$unfinishedImportResult = $adb->pquery($unfinishedImportQuery, array());
			$unfinishedImportCount = $adb->query_result($unfinishedImportResult, 0, 'count(status)');
			if(!$unfinishedImportCount){
				$importDataController->finishImport();
			}
		}
	}

	/**
	 * @param Users|Users_Record_Model $user
	 * @return int|string|null
	 */
	public function getNumberOfRecordsToImport($user){
		$db = PearDatabase::getInstance();
		$table = Import_Utils_Helper::getDbTableName($user, $this->id);
		$query = "SELECT count(*) AS count FROM $table WHERE status = ?";
		$result = $db->pquery($query,array(Import_Data_Action::$IMPORT_RECORD_NONE));
		$rows = $db->num_rows($result);
		$count = 0;
		if($rows) {
			$count = $db->query_result($result,0,'count');
		}
		return $count;
	}

	/**
	 * @return array<int|string, Import_Data_Action>
	 */
	public static function getScheduledImport() {
		$scheduledImports = array();
		$importQueue = Import_Queue_Action::getAll(Import_Queue_Action::$IMPORT_STATUS_SCHEDULED);
		foreach ($importQueue as $importId => $importInfo) {
			$userId = $importInfo['user_id'];
			$user = new Users();
			$user->id = $userId;
			$user->retrieve_entity_info($userId, 'Users');

			$scheduledImports[$importId] = new Import_Data_Action($importInfo, $user);
		}
		return $scheduledImports;
	}

	/**
	 * @return string|null
	 */
	public static function getScheduledImportCount() {
		$adb = PearDatabase::getInstance();
		$result = $adb->pquery("SELECT count(*) AS count FROM vtiger_import_queue WHERE status = ?", array(Import_Queue_Action::$IMPORT_STATUS_SCHEDULED));
		$count = $adb->query_result($result, 0, 'count');
		return $count;
	}

	/*
	 * Function to get Record details of import
	 * @parms $user <User Record Model> Current Users
	 * @returns <Array> Import Records with the list of skipped records and failed records
	 */
	/**
	 * @param Users|Users_Record_Model $user
	 * @param string $moduleName
	 * @param int|string $importid
	 * @return array<string, list<mixed>>|null
	 */
	public static function getImportDetails($user, $moduleName, $importid) {
		$adb = PearDatabase::getInstance();
		$tableName = Import_Utils_Helper::getDbTableName($user, $importid);
		$groupBy = in_array($moduleName, getInventoryModules()) ? ' GROUP BY subject' : '';
		$result = $adb->pquery("SELECT * FROM $tableName where status IN (?,?)" . $groupBy, array(self::$IMPORT_RECORD_SKIPPED, self::$IMPORT_RECORD_FAILED));
		$importRecords = array();
		if ($result) {
			$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
			// 列名を取得できなかったときは見出しなしとして扱う
			$headers = array_slice($adb->getColumnNames($tableName) ?? array(), 3);
			foreach($headers as $fieldName) {
				$fieldModel = $moduleModel->getField($fieldName);
				if($fieldModel) {
					$importRecords['headers'][] = $fieldModel;
				}
			}
			$noOfRows = $adb->num_rows($result);
			for ($i = 0; $i < $noOfRows; ++$i) {
				$row = $adb->fetchByAssoc($result, $i);
				// 行を取得できなかったときは処理しない
				if (!is_array($row)) {
					continue;
				}
				$record = new Vtiger_Base_Model();
				// 見出しが無いときは何もしない（以前も未定義のキーの foreach は何もしなかった）
				foreach ($importRecords['headers'] ?? array() as $header) {
					$record->set($header->getName(), $row[$header->getName()]);
				}
				if ($row['status'] == self::$IMPORT_RECORD_SKIPPED) {
					$importRecords['skipped'][] = $record;
				} else {
					$importRecords['failed'][] = $record;
				}
			}
			return $importRecords;
		}
		return null;
	}

	/**
	 * @param string $value
	 * @return int|string
	 */
	public function getImportRecordStatus($value) {
		$status = '';
		switch ($value) {
			case 'created'	: $status = self::$IMPORT_RECORD_CREATED;	break;
			case 'skipped'	: $status = self::$IMPORT_RECORD_SKIPPED;	break;
			case 'updated'	: $status = self::$IMPORT_RECORD_UPDATED;	break;
			case 'merged'	: $status = self::$IMPORT_RECORD_MERGED;	break;
			case 'failed'	: $status = self::$IMPORT_RECORD_FAILED;	break;
			case 'none'		: $status = self::$IMPORT_RECORD_NONE;		break;
		}
		return $status;
	}

	/**
	 * @param array<string, mixed> $recordData
	 * @param string $operation
	 * @return array<string, mixed>|null
	 */
	public function importRecord($recordData, $operation) {
		$db = PearDatabase::getInstance();
		$entityInfo = null;
		$user = $this->user;
		$moduleName = $this->getModuleNameString();

		if ($moduleName === 'Calendar') {
			if ($recordData['activitytype']) {
				$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
				$moduleFields = $moduleModel->getFields();

				foreach ($recordData as $fieldName => $fieldValue) {
					if ($fieldValue) {
						$fieldModel = $moduleFields[$fieldName];
						$fieldDataType = ($fieldModel) ? $fieldModel->getFieldDataType() : '';
						if (in_array($fieldDataType, array('reference', 'owner'))) {
							$valueComponents = vtws_getIdComponents(self::toStringValue($fieldValue));
							$recordData[$fieldName] = $valueComponents[1];
						} else if($fieldDataType == 'time') {
							$recordData[$fieldName] = Vtiger_Time_UIType::getTimeValueWithSeconds($fieldValue);
						} else if($fieldDataType == 'boolean') {
							if($fieldValue == 1 || strtolower(self::toStringValue($fieldValue)) == 'on' || strtolower(self::toStringValue($fieldValue)) == 'yes') {
								$recordData[$fieldName] = true;
							} else {
								$recordData[$fieldName] = false;
							}
						} else if (!in_array($fieldName, array('date_start', 'due_date'))) {
							if ($fieldModel) {
								if (!in_array($fieldDataType, array('picklist', 'string', 'text'))){
									$recordData[$fieldName] = $fieldModel->getDisplayValue($fieldValue);
								}
							}
						}
					}
				}

				foreach ($recordData as $fieldName => $fieldValue) {
					if (in_array($fieldName, array('date_start', 'due_date'))) {
						$timeField = 'time_start';
						if ($fieldName === 'due_date') {
							$timeField = 'time_end';
						}

						$dateParts = explode(' ', $fieldValue);
						$dateValue = $dateParts[0];
						if ($dateValue == null || $dateValue == '0000-00-00') {
							return $entityInfo;
						}
						$dateTime = Vtiger_Datetime_UIType::getDBDateTimeValue($dateParts[0].' '.$recordData[$timeField]);

						list($fieldValue, $timeValue) = explode(' ', $dateTime);
						$recordData[$fieldName] = $fieldValue;
						if ($recordData[$timeField]) {
							$recordData[$timeField] = $timeValue;
						}
					}
				}

				unset($_REQUEST['contactidlist']);
				if ($recordData['contact_id']) {
					$contactIdsList = explode(', ', $recordData['contact_id']);
					if (php7_count($contactIdsList) > 1) {
						$_REQUEST['contactidlist'] = implode(';', $contactIdsList);
					}
				}

				if ($recordData['time_end']) {
					$moduleName = 'Events';
					$recordData['eventstatus'] = $recordData['taskstatus'];
					unset($recordData['taskstatus']);
				} else {
					$recordData['activitytype'] = 'Task';
				}

				$eventModuleModel = Vtiger_Module_Model::getInstance('Events');
				$eventFields = $eventModuleModel->getFields();

				foreach ($recordData as $fieldName => $fieldValue) {
					$fieldModel = $moduleFields[$fieldName];
					if ($recordData['activitytype'] != 'Task') {
						$fieldModel = $eventFields[$fieldName];
					}

					$fieldDataType = ($fieldModel) ? $fieldModel->getFieldDataType() : '';
					if ($fieldDataType == 'picklist') {
						$fieldValue = trim($recordData[$fieldName]);
						$picklistValues = $fieldModel->getPicklistValues();
						// getPicklistValues() は [key(DB値) => label(翻訳)] を返す。
						// この段階の $fieldValue は transformForImport で既に DB キーへ変換済みのため、
						// キーとラベル両方を許容してチェックする。
						$picklistCandidates = array_merge(array_keys($picklistValues), array_values($picklistValues));

						$fieldValueInLowerCase = strtolower($fieldValue);
						$picklistValuesInLowerCase = array_map('strtolower', $picklistCandidates);

						if (!in_array($fieldValueInLowerCase, $picklistValuesInLowerCase)
								&& $fieldName !== 'visibility'
								&& !($fieldName == 'activitytype' && $fieldValue == 'Task')
								&& !empty($fieldValue)) {
							// 存在しないPicklist値の場合はエラーとしてインポート失敗にする
							return null;
						}
					}
				}

				if(!empty($recordData['createdtime'])) {
					$recordData['createdtime'] = Vtiger_Datetime_UIType::getDBDateTimeValue($recordData['createdtime']);
				}
				if ($operation != 'create') {
					$valueComponents = vtws_getIdComponents($recordData['id']);
					$recordData['id'] = $valueComponents[1];
					$recordData['mode'] = 'edit';
				}

				//選択肢項目の翻訳前の値を取得
				foreach ($recordData as $fieldName => $fieldValue) {
					$fieldModel = $moduleFields[$fieldName];
					$fieldDataType = ($fieldModel) ? $fieldModel->getFieldDataType() : '';
					if ($fieldDataType == 'picklist') {
						$picklistValues = $fieldModel->getPicklistValues();
						foreach($picklistValues as $key => $value){
							if($value == $fieldValue){
								$recordData[$fieldName] = $key;
							}
						}
					}
				}

				try {
					if ($recordData['id']) {
						$recordModel = Vtiger_Record_Model::getInstanceById($recordData['id'], $moduleName);
					} else {
						$recordModel = Vtiger_Record_Model::getCleanInstance($moduleName);
					}
					$recordModel->setData($recordData);
					$recordModel->save();

					$webServiceObj = VtigerWebserviceObject::fromName($db, $moduleName);
					$entityInfo['id'] = vtws_getId($webServiceObj->getEntityId(), $recordModel->getId());
					if ($entityInfo['id']) {
						switch($operation) {
							case 'create' : $entityInfo['status'] = self::$IMPORT_RECORD_CREATED;	break;
							case 'update' : $entityInfo['status'] = self::$IMPORT_RECORD_UPDATED;	break;
							case 'revise' : $entityInfo['status'] = self::$IMPORT_RECORD_MERGED;	break;
						}
					}
				} catch (Exception $e) {
					global $log;
					if ($log) {
						$log->error('[Import Calendar] '.$operation.' failed: '.$e->getMessage()."\n".$e->getTraceAsString());
					}
					if ($operation != 'create') {
						$entityInfo['status'] = self::$IMPORT_RECORD_SKIPPED;
					}
				}
				unset($_REQUEST['contactidlist']);
			}
			return $entityInfo;
		}

		try {
			if ($recordData) {

				//選択肢項目の翻訳前の値を取得
				$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
				$moduleFields = $moduleModel->getFields();
				foreach ($recordData as $fieldName => $fieldValue) {
					$fieldModel = $moduleFields[$fieldName];
					$fieldDataType = ($fieldModel) ? $fieldModel->getFieldDataType() : '';
					if ($fieldDataType == 'picklist') {
						$picklistValues = $fieldModel->getPicklistValues();
						foreach($picklistValues as $key => $value){
							if($value == $fieldValue){
								$recordData[$fieldName] = $key;
							}
						}
					}
				}
				
				switch($operation) {
					case 'create' : $entityInfo = vtws_create($moduleName, $recordData, $user);
									$entityInfo['status'] = self::$IMPORT_RECORD_CREATED;
									break;

					case 'update' : $entityInfo = vtws_update(self::requireWebserviceId($recordData), $user);
									$entityInfo['status'] = self::$IMPORT_RECORD_UPDATED;
									break;

					case 'revise' : $entityInfo = vtws_revise(self::requireWebserviceId($recordData), $user);
									$entityInfo['status'] = self::$IMPORT_RECORD_MERGED;
									break;
				}
			}
		} catch (Exception $e) {
			global $log;
			if ($log) {
				$log->error('[Import '.$this->module.'] '.$operation.' failed: '.$e->getMessage()."\n".$e->getTraceAsString());
			}
			if ($operation != 'create') {
				$entityInfo['status'] = self::$IMPORT_RECORD_SKIPPED;
			}
		}

		return $entityInfo;
	}

	/**
	 * 更新・マージする値に、対象のレコードの id（vtws_getId() で作ったウェブサービス形式の文字列）があるか確かめる。
	 * 無いときは、vtws_update() / vtws_revise() が id を確かめるときと同じ例外にする
	 * @param array<string, mixed> $recordData
	 * @return array{id: string, ...<string, mixed>}
	 */
	private static function requireWebserviceId($recordData) {
		if (!isset($recordData['id']) || !is_string($recordData['id'])) {
			throw new WebServiceException(WebServiceErrorCode::$INVALIDID, 'Id specified is incorrect');
		}
		return $recordData;
	}

	/**
	 * @param array<string, WebserviceField|Vtiger_Field_Model> $moduleFields
	 * @return ReferenceCache|null
	 */
	public function createCacheForReference($moduleFields) {
		$adb = PearDatabase::getInstance();

		$params = array();
		$tableName = Import_Utils_Helper::getDbTableName($this->user, $this->id);
		$sql = 'SELECT * FROM ' . $tableName . ' WHERE status = ?';
		array_push($params, Import_Data_Action::$IMPORT_RECORD_NONE);
		$result = $adb->pquery($sql, $params);
		$numberOfRecords = $adb->num_rows($result);
		if ($numberOfRecords <= 0) {
			return null;
		}

		//関連項目が入っている項目を取得
		$referenceColumns = array();
		$allModuleFields = array($moduleFields);
		$inventoryModules = array('Quotes', 'SalesOrder', 'PurchaseOrder', 'Invoice');
		if (in_array($this->module, $inventoryModules)) {
			$lineItemHandler = vtws_getModuleHandlerFromName('LineItem', $this->user);
			$lineItemMeta = $lineItemHandler->getMeta();
			$allModuleFields[] = $lineItemMeta->getModuleFields();
		}

		foreach ($allModuleFields as $mFields) {
			foreach($mFields as $fieldname => $moduleField){
				if($moduleField != null){
					$fieldDataType = $moduleField->getFieldDataType();
					if ($fieldDataType == 'reference'){
						if (!in_array($fieldname, $referenceColumns)) {
							array_push($referenceColumns, $fieldname);
						}
					}
				}			
			}
		}

		// 価格表の時はrelatedtoを追加
		$moduleName = $this->module;
		if ($moduleName === 'PriceBooks') {
			array_push($referenceColumns, 'relatedto');
		}

		if (empty($referenceColumns)){
			return null;
		}

		//すべての行をチェックし出現した関連項目のカラム名をモジュールごとに取得
		$columnsForCache = array();
		for ($i = 0; $i < $numberOfRecords; ++$i) {
			$row = $adb->raw_query_result_rowdata($result, $i);
			// 行を取得できなかったときは処理しない
			if ($row === false) {
				continue;
			}
			foreach($referenceColumns as $referenceColumn) {
				$referencevalue = $row[$referenceColumn];
				if (!empty($referencevalue)){
					$fieldInstance = null;
					foreach ($allModuleFields as $mFields) {
						if (isset($mFields[$referenceColumn])) {
							$fieldInstance = $mFields[$referenceColumn];
							break;
						}
					}
					// 解決側と同じ宣言から必要な列を導くことで、両者の解釈がずれないようにする
					$parsed = Import_Reference_Model::parse($referencevalue);
					$neededColumns = Import_Reference_Model::getCacheColumns($parsed, $fieldInstance);
					foreach ($neededColumns as $refModule => $columns) {
						if (!isset($columnsForCache[$refModule])) {
							$columnsForCache[$refModule] = array();
						}
						foreach ($columns as $column) {
							if (!in_array($column, $columnsForCache[$refModule])) {
								array_push($columnsForCache[$refModule], $column);
							}
						}
					}
				}
			}
		}
		
		// キャッシュを作成
		$cache = array();
		foreach($columnsForCache as $module => $columns){
			$query = "select fieldname,tablename,entityidfield from vtiger_entityname where modulename = ?";
			$result = $adb->pquery($query, array($module));
			if (!$result || $adb->num_rows($result) == 0) continue;
			$tablename = $adb->query_result($result, 0, 'tablename');
			$entityidfield = $adb->query_result($result, 0, 'entityidfield');

			$sql = "select * from $tablename INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = $tablename.$entityidfield WHERE vtiger_crmentity.deleted = 0";
			$result = $adb->pquery($sql,array());

			$noOfRows = $adb->num_rows($result);
			for ($i = 0; $i < $noOfRows; ++$i) {	
				$row = $adb->query_result_rowdata($result, $i);
				// 行を取得できなかったときは処理しない
				if ($row === false) {
					continue;
				}
				$recordId = $row[$entityidfield];
				$recordModel = array();
				$recordModel[$entityidfield] = $recordId;
				foreach($columns as $column){
					if(isset($row[$column])){
						$recordModel[$column] = $row[$column];
					}
				}
				$cache[$module][] = $recordModel;
			}
		}

		return $cache;
	}
}
?>
