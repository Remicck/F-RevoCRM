<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

/*
 * Workflow Record Model Class
 */
require_once 'modules/com_vtiger_workflow/include.inc';
require_once 'modules/com_vtiger_workflow/expression_engine/VTExpressionsManager.inc';

class Settings_Workflows_Record_Model extends Settings_Vtiger_Record_Model {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var Vtiger_Module_Model */
	public $module;
	/** @var Workflow */
	public $workflow_object;

	/**
	 * @return int|string|null ワークフロー ID（新規のときは null）
	 */
	public function getId() {
		/** @var int|string|null $workflowId */
		$workflowId = $this->get('workflow_id');
		return $workflowId;
	}

	/**
	 * @return string|null
	 */
	public function getName() {
		/** @var string|null $summary */
		$summary = $this->get('summary');
		return $summary;
	}

	/**
	 * @param string $key
	 * @return mixed
	 */
	public function get($key) {
//		if($key == 'execution_condition') {
//			$executionCondition = parent::get($key);
//			$executionConditionAsLabel = Settings_Workflows_Module_Model::$triggerTypes[$executionCondition];
//			return Vtiger_Language_Handler::getTranslatedString($executionConditionAsLabel, 'Settings:Workflows');
//		}
//		if($key == 'module_name') {
//			$moduleName = parent::get($key);
//			return Vtiger_Language_Handler::getTranslatedString($moduleName, $moduleName);
//		}
		return parent::get($key);
	}

	/**
	 * @return string
	 */
	public function getEditViewUrl() {
		return 'index.php?module=Workflows&parent=Settings&view=Edit&record='.$this->getId();
	}

	/**
	 * @return string
	 */
	public function getTasksListUrl() {
		return 'index.php?module=Workflows&parent=Settings&view=TasksList&record='.$this->getId();
	}

	/**
	 * @return string
	 */
	public function getAddTaskUrl() {
		return 'index.php?module=Workflows&parent=Settings&view=EditTask&for_workflow='.$this->getId();
	}

	/**
	 * @param Workflow $wf
	 * @return $this
	 */
	protected function setWorkflowObject($wf) {
		$this->workflow_object = $wf;
		return $this;
	}

	/**
	 * @return Workflow
	 */
	public function getWorkflowObject() {
		return $this->workflow_object;
	}

	/**
	 * @return Vtiger_Module_Model
	 */
	public function getModule() {
		return $this->module;
	}

	/**
	 * @param string|null $moduleName Workflow::$moduleName（新規作成前は null のこともある）
	 * @return $this
	 */
	public function setModule($moduleName) {
		$this->module = Vtiger_Module_Model::getInstance($moduleName);
		return $this;
	}

	/**
	 * @param bool $active
	 * @return array<int|string, Settings_Workflows_TaskRecord_Model>
	 */
	public function getTasks($active=false) {
		return Settings_Workflows_TaskRecord_Model::getAllForWorkflow($this, $active);
	}

	/**
	 * @return list<Settings_Workflows_TaskType_Model>
	 */
	public function getTaskTypes() {
		return Settings_Workflows_TaskType_Model::getAllForModule($this->getModule());
	}

	/**
	 * @return bool
	 */
	public function isDefault() {
		$wf = $this->getWorkflowObject();
		if($wf->defaultworkflow == 1) {
			return true;
		}
		return false;
	}

	/**
	 * @return void
	 */
	public function save() {
		$db = PearDatabase::getInstance();
		$wm = new VTWorkflowManager($db);

		$wf = $this->getWorkflowObject();
		// 値は getInstanceFromWorkflowObject() で Workflow から写したものか、Save アクションでリクエストから設定したもの
		/** @var string|null $summary */
		$summary = $this->get('summary');
		/** @var string|null $moduleName */
		$moduleName = $this->get('module_name');
		/** @var int|string|null $executionCondition */
		$executionCondition = $this->get('execution_condition');
		/** @var int|string|null $filterSavedInNew */
		$filterSavedInNew = $this->get('filtersavedinnew');
		/** @var int|string|null $schtypeid */
		$schtypeid = $this->get('schtypeid');
		/** @var string|null $schtime */
		$schtime = $this->get('schtime');
		/** @var string|null $schdayofmonth JSON 文字列 */
		$schdayofmonth = $this->get('schdayofmonth');
		/** @var string|null $schdayofweek JSON 文字列 */
		$schdayofweek = $this->get('schdayofweek');
		/** @var string|null $schmonth */
		$schmonth = $this->get('schmonth');
		/** @var string|null $schannualdates JSON 文字列 */
		$schannualdates = $this->get('schannualdates');
		/** @var string|null $nexttriggerTime */
		$nexttriggerTime = $this->get('nexttrigger_time');
		/** @var int|string|null $status */
		$status = $this->get('status');
		/** @var string|null $name */
		$name = $this->get('name');
		$wf->description = $summary;
		$wf->test = Zend_Json::encode($this->get('conditions'));
		$wf->moduleName = $moduleName;
		$wf->executionCondition = $executionCondition;
		$wf->filtersavedinnew = $filterSavedInNew;
		$wf->schtypeid = $schtypeid;
		$wf->schtime = $schtime;
		$wf->schdayofmonth = $schdayofmonth;
		$wf->schdayofweek = $schdayofweek;
		$wf->schmonth = $schmonth;
		$wf->schmonth = $schmonth;
		$wf->schannualdates = $schannualdates;
		$wf->nexttrigger_time = $nexttriggerTime;
		$wf->status = $status;
		$wf->name = $name;
		$wm->save($wf);

		$this->set('workflow_id', $wf->id);
	}

	/**
	 * @return void
	 */
	public function delete() {
		$db = PearDatabase::getInstance();
		$wm = new VTWorkflowManager($db);
		$wm->delete($this->getId());
	}

	/**
	 * Functions returns the Custom Entity Methods that are supported for a module
	 * @return list<string|null>
	 */
	public function getEntityMethods() {
		$db = PearDatabase::getInstance();
		$emm = new VTEntityMethodManager($db);
		/** @var string $moduleName */
		$moduleName = $this->get('module_name');
		$methodNames = $emm->methodsForModule($moduleName);
		return $methodNames;
	}

	/**
	 * Function to get the list view actions for the record
	 * @return list<Vtiger_Link_Model> - Associate array of Vtiger_Link_Model instances
	 */
	public function getRecordLinks() {

		$links = array();

		$recordLinks = array(
			array(
				'linktype' => 'LISTVIEWRECORD',
				'linklabel' => 'LBL_EDIT_RECORD',
				'linkurl' => $this->getEditViewUrl(),
				'linkicon' => 'icon-pencil'
			),
			array(
				'linktype' => 'LISTVIEWRECORD',
				'linklabel' => 'LBL_DELETE_RECORD',
				'linkurl' => 'javascript:Vtiger_List_Js.deleteRecord('.$this->getId().');',
				'linkicon' => 'icon-trash'
			)
		);
		foreach($recordLinks as $recordLink) {
			$links[] = Vtiger_Link_Model::getInstanceFromValues($recordLink);
		}

		return $links;
	}

	/**
	 * @return Settings_Workflows_Record_Model 引数（func_get_args）にワークフロー ID を渡す
	 * @throws AppException ワークフローが無いとき
	 */
	public static function getInstance() {
            list($workflowId) = func_get_args();
            $db = PearDatabase::getInstance();
            $wm = new VTWorkflowManager($db);
            $wf = $wm->retrieve($workflowId);
            if ($wf === null) {
                // 無い ID のまま空のモデルを返すと、警告を出しながら ID の無いワークフローとして扱われる
                throw new AppException(vtranslate('LBL_RECORD_NOT_FOUND', 'Vtiger'));
            }
            return self::getInstanceFromWorkflowObject($wf);
	}

	/**
	 * @param string $moduleName
	 * @return Settings_Workflows_Record_Model
	 */
	public static function getCleanInstance($moduleName) {
		$db = PearDatabase::getInstance();
		$wm = new VTWorkflowManager($db);
		$wf = $wm->newWorkflow($moduleName);
		$wf->filtersavedinnew = 6;
		$wf->status = 1;
		return self::getInstanceFromWorkflowObject($wf);
	}

	/**
	 * @param Workflow $wf
	 * @return Settings_Workflows_Record_Model
	 */
	public static function getInstanceFromWorkflowObject($wf) {
		$workflowModel = new self();

		$workflowModel->set('summary', $wf->description);
		$workflowModel->set('conditions', Zend_Json::decode((string) $wf->test));
		$workflowModel->set('execution_condition', $wf->executionCondition);
		$workflowModel->set('module_name', $wf->moduleName);
		$workflowModel->set('workflow_id', $wf->id);
		$workflowModel->set('filtersavedinnew', $wf->filtersavedinnew);
		$workflowModel->set('schtypeid', $wf->schtypeid);
		$workflowModel->set('schtime', $wf->schtime);
		$workflowModel->set('schdayofmonth', $wf->schdayofmonth);
		$workflowModel->set('schdayofweek', $wf->schdayofweek);
		$workflowModel->set('schmonth', $wf->schmonth);
		$workflowModel->set('schannualdates', $wf->schannualdates);
		$workflowModel->set('nexttrigger_time', $wf->nexttrigger_time);
		$workflowModel->set('status', $wf->status);
		$workflowModel->set('name', $wf->workflowname);

		$workflowModel->setWorkflowObject($wf);
		$workflowModel->setModule($wf->moduleName);
		return $workflowModel;
	}

	/**
	 * @param int|string|null $executionCondition
	 * @return string
	 */
	function executionConditionAsLabel($executionCondition=null){
		if($executionCondition == null) {
			/** @var int|string|null $executionCondition */
			$executionCondition = $this->get('execution_condition');
		}
		$arr = array('ON_FIRST_SAVE', 'ONCE', 'ON_EVERY_SAVE', 'ON_MODIFY', '', 'ON_SCHEDULE', 'MANUAL');
		return $arr[(int) $executionCondition-1];
	}

	/**
	 * @param int|string|null $executionCondition
	 * @param string $module_name
	 * @return string
	 */
	function getV7executionConditionAsLabel($executionCondition, $module_name) {
		if($executionCondition == null) {
			/** @var int|string|null $executionCondition */
			$executionCondition = $this->get('execution_condition');
		}
		$module = "Settings:Workflows";
		$arr = array(vtranslate($module_name, $module_name)." ".vtranslate('LBL_CREATION', $module),
					 vtranslate('LBL_FIRST_TIME_CONDITION_MET', $module), 
					 vtranslate('LBL_EVERY_TIME_CONDITION_MET', $module),
					 vtranslate('ON_MODIFY', $module),
					 '', 
					 vtranslate('LBL_TIME_INTERVAL', $module), 
					 'MANUAL');
		return $arr[(int) $executionCondition-1];
	}

	/**
	 * @return bool
	 */
	function isFilterSavedInNew() {
		$wf = $this->getWorkflowObject();
		if($wf->filtersavedinnew == '6') {
			return true;
		}
		return false;
	}
	/**
	 * Functions transforms workflow filter to advanced filter
	 * @return array{1: array{columns: list<array<string, mixed>>|null}, 2: array{columns: list<array<string, mixed>>|null}}
	 */
	function transformToAdvancedFilterCondition() {
		/** @var array<int, array{fieldname: string, operation: string, value: string, valuetype: string, joincondition: string, groupid: string, groupjoin?: string}>|null $conditions ワークフローの条件（com_vtiger_workflows.test を JSON デコードしたもの） */
		$conditions = $this->get('conditions');
		$transformedConditions = array();
		// 該当する条件が無いグループは未定義（null）のまま返していた
		$firstGroup = null;
		$secondGroup = null;

		if(!empty($conditions)) {
			foreach($conditions as $index => $info) {
				$columnName = $info['fieldname'];
				$value = $info['value'];
				// To convert date value from yyyy-mm-dd format to user format
				$valueArray = explode(',', $value);
				$isDateValue = false;
				for($i = 0; $i < php7_count($valueArray); $i++) {
					if(Vtiger_Functions::isDateValue($valueArray[$i])) {
						$isDateValue = true;
						/** @var string $userDate 文字列の日付を渡したときは文字列が返る */
						$userDate = DateTimeField::convertToUserFormat($valueArray[$i]);
						$valueArray[$i] = $userDate;
					}
				}
				if($isDateValue) {
					$value = implode(',', $valueArray);
				}
				// End
				if($columnName == 'filelocationtype')
					$value = ($value == 'I') ? vtranslate('LBL_INTERNAL','Documents') : vtranslate('LBL_EXTERNAL','Documents');
				elseif ($columnName == 'folderid') {
					$folderInstance = Documents_Folder_Model::getInstanceById($value);
					$value = $folderInstance->getName();
				}
				if(!($info['groupid'])) {
					$firstGroup[] = array('columnname' => $columnName, 'comparator' => $info['operation'], 'value' => $value,
						'column_condition' => $info['joincondition'], 'valuetype' => $info['valuetype'], 'groupid' => $info['groupid']);
				} else {
					$secondGroup[] = array('columnname' => $columnName, 'comparator' => $info['operation'], 'value' => $value,
						'column_condition' => $info['joincondition'], 'valuetype' => $info['valuetype'], 'groupid' => $info['groupid']);
				}
			}
		}
		$transformedConditions[1] = array('columns'=>$firstGroup);
		$transformedConditions[2] = array('columns'=>$secondGroup);
		return $transformedConditions;
	}

	/**
	 * Function returns valuetype of the field filter
	 * @param string $fieldname
	 * @return mixed 条件の valuetype。見つからないときは false
	 */
	function getFieldFilterValueType($fieldname) {
		/** @var array<int, array{fieldname: string, operation: string, value: string, valuetype: string, joincondition: string, groupid: string, groupjoin?: string}>|scalar|null $conditions 条件の JSON を読んだもの（JSON によっては配列にならない） */
		$conditions = $this->get('conditions');
		if(!empty($conditions) && is_array($conditions)) {
			foreach($conditions as $filter) {
				if($fieldname == $filter['fieldname']) {
					return $filter['valuetype'];
				}
			}
		}
		return false;
	}

	/**
	 * Function transforms Advance filter to workflow conditions
	 * @return void
	 */
	function transformAdvanceFilterToWorkFlowFilter() {
		/** @var array<int|string, array{columns?: list<array{columnname: string, comparator: string, value: string, valuetype: string, column_condition: string, groupid: string}>|scalar, condition?: string}>|null $conditions 詳細検索の条件（グループ番号 => 条件） */
		$conditions = $this->get('conditions');
		$wfCondition = array();

		if(!empty($conditions)) {
			foreach($conditions as $index => $condition) {
				$columns = $condition['columns'] ?? null;
				if($index == '1' && empty($columns)) {
					$wfCondition[] = array('fieldname'=>'', 'operation'=>'', 'value'=>'', 'valuetype'=>'',
						'joincondition'=>'', 'groupid'=>'0');
				}
				if(!empty($columns) && is_array($columns)) {
					foreach($columns as $column) {
						$wfCondition[] = array('fieldname'=>$column['columnname'], 'operation'=>$column['comparator'],
							'value'=>$column['value'], 'valuetype'=>$column['valuetype'], 'joincondition'=>$column['column_condition'],
							'groupjoin'=>$condition['condition'] ?? null, 'groupid'=>$column['groupid']);
					}
				}
			}
		}
		$this->set('conditions', $wfCondition);
	}

	/**
	 * Function returns all the related modules for workflows create entity task
	 * @return array<string, Vtiger_Module_Model|false> モジュール名 => モジュール
	 */
	public function getDependentModules() {
		$modulesList = Settings_LayoutEditor_Module_Model::getEntityModulesList();
		$primaryModule = $this->getModule();

		if($primaryModule->isCommentEnabled()) {
			$modulesList['ModComments'] = 'ModComments';
		}
		$createModuleModels = array();
		// List of modules which will not be supported by 'Create Entity' workflow task
		$filterModules = array('Invoice', 'Quotes', 'SalesOrder', 'PurchaseOrder', 'Emails', 'Calendar', 'Events');

		foreach ($modulesList as $moduleName => $translatedModuleName) {
			$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
			if (in_array($moduleName, $filterModules))
				continue;
			$createModuleModels[$moduleName] = $moduleModel;
		}
		return $createModuleModels;
	}


	/**
	 * Function to get reference field name
	 * @param string $relatedModule
	 * @return string|false fieldname。見つからないときは false
	 */
	public function getReferenceFieldName($relatedModule) {
		if ($relatedModule) {
			$db = PearDatabase::getInstance();

			$relatedModuleModel = Vtiger_Module_Model::getInstance($relatedModule);
			if ($relatedModuleModel) {
				$referenceFieldsList = $relatedModuleModel->getFieldsByType('reference');

				foreach ($referenceFieldsList as $fieldName => $fieldModel) {
					if (in_array($this->getModule()->getName(), $fieldModel->getReferenceList())) {
						return $fieldName;
					}
				}
			}
		}
		return false;
	}
	/**
	 * @return void
	 */
	public function updateNextTriggerTime() {
		$db = PearDatabase::getInstance();
		$wm = new VTWorkflowManager($db);
		$wf = $this->getWorkflowObject();
		$wm->updateNexTriggerTime($wf);
	}

	/**
	 * function to delete the update workflow related to a field
	 * @param string $moduleName
	 * @param string $fieldName
	 * @return void
	 */
	public static function deleteUpadateFieldWorkflow($moduleName, $fieldName) {
		$ids = Settings_Workflows_Record_Model::getUpdateFieldTaskIdsForModule($moduleName, $fieldName);
		if($ids) {
			foreach ($ids as $id) {
				$taskModel = Settings_Workflows_TaskRecord_Model::getInstance($id);
				$taskTypeModel = $taskModel->getTaskType();
				if($taskTypeModel->get('tasktypename') == 'VTUpdateFieldsTask') {
					$taskObject = $taskModel->getTaskObject();
					/** @var array<int, array{fieldname: string, value: string, valuetype: string}> $fieldMapping */
					$fieldMapping = Zend_Json::decode((string) $taskObject->field_value_mapping);
					foreach ($fieldMapping as $key=>$field) {
						if($field['fieldname'] == $fieldName || strpos($field['value'],$fieldName) !== false) {
							unset($fieldMapping[$key]);
						}
					}
					$taskObject->field_value_mapping = Zend_Json::encode($fieldMapping);
					$taskModel->setTaskObject($taskObject);
					$taskModel->save();
				}
			}
		}
	}

	/**
	 * Function to get the update field task ids from modulename and fieldname
	 * @param string $moduleName
	 * @param string $fieldName
	 * @return list<string|null>|false $ids
	 */
	public static function getUpdateFieldTaskIdsForModule($moduleName, $fieldName) {
		$ids = array();
		$db = PearDatabase::getInstance();
		$sql = 'SELECT * FROM com_vtiger_workflows
				INNER JOIN com_vtiger_workflowtasks ON com_vtiger_workflows.workflow_id = com_vtiger_workflowtasks.workflow_id
				WHERE module_name = ?
				AND task LIKE ? 
				AND task LIKE ? ';
		$result = $db->pquery($sql, array($moduleName, '%VTUpdateFieldsTask%', "%".$fieldName."%"));
		$count = $db->num_rows($result);
		if($count > 0) {
			for($i=0;$i<$count;$i++) {
				$ids[] = $db->query_result($result, $i, 'task_id');
			}
			return $ids;
		}
		return false;
	}

	/**
	 * @param int|string $record
	 * @param int|string $status
	 * @return void
	 */
	public static function updateWorkflowStatus($record, $status){
	  $db = PearDatabase::getInstance();
	  $sql = 'UPDATE com_vtiger_workflows SET status = ? WHERE workflow_id = ?';
	  $db->pquery($sql, array($status, $record));
	}

	/**
	 * @return array<string, list<string>>
	 */
	function getConditonDisplayValue() {
		/** @var string|null $test 条件の JSON 文字列（com_vtiger_workflows.test） */
		$test = $this->get('raw_test');
		/** @var string $moduleName */
		$moduleName = $this->get('raw_module_name');
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
		/** @var list<array{fieldname: string, operation: string, value: string, valuetype: string, joincondition: string, groupid: string, groupjoin?: string}>|null $wfCond */
		$wfCond = json_decode((string) $test,true);
		$conditionList = array();
		if(is_array($wfCond)) {
			for ($k=0; $k<(php7_count($wfCond)); ++$k){
				$fieldName = $wfCond[$k]['fieldname'];
				preg_match('/\((\w+) : \(([_\w]+)\) (\w+)\)/', $fieldName, $matches);

				if(count($matches)==0){
					$fieldModel = Vtiger_Field_Model::getInstance($fieldName, $moduleModel);
					if($fieldModel) {
						$fieldLabel = vtranslate($fieldModel->get('label'), $moduleName);
					} else {
						$fieldLabel = $fieldName;
					}
				} else {
					list($full, $referenceField, $referenceModule, $fieldName) = $matches;
					$referenceModuleModel = Vtiger_Module_Model::getInstance($referenceModule);
					$fieldModel = Vtiger_Field_Model::getInstance($fieldName, $referenceModuleModel);
					$referenceFieldModel = Vtiger_Field_Model::getInstance($referenceField, $moduleModel);
					if($fieldModel) {
						$translatedReferenceModule = vtranslate($referenceModule, $referenceModule);
						$referenceFieldLabel = vtranslate($referenceFieldModel->get('label'), $moduleName);
						$fieldLabel = vtranslate($fieldModel->get('label'), $referenceModule);
						$fieldLabel = "(".$translatedReferenceModule.") ".$referenceFieldLabel." - ".$fieldLabel;
					} else {
						$fieldLabel = $fieldName;
					}
				}
				$value = $wfCond[$k]['value'];
				$operation = $wfCond[$k]['operation'];
				if(($wfCond[$k]['groupjoin'] ?? null) == 'and') {
					$conditionGroup = 'All';
				} else {
					$conditionGroup = 'Any';
				}

				$fieldDataType = '';
				if ($fieldModel) {
					$fieldDataType = $fieldModel->getFieldDataType();
				}
				if($value == 'true:boolean' || ($fieldModel && $fieldDataType == 'boolean' && $value == '1') || ($fieldModel && $fieldDataType == 'fileLocationType' && $value == 'I')) {
                    $value = vtranslate('LBL_ENABLED', $moduleName);
                }
				if($value == 'false:boolean' || ($fieldModel && $fieldDataType == 'boolean' && $value == '0' || ($fieldModel && $fieldDataType == 'fileLocationType' && $value == 'E'))) {
					$value = vtranslate('LBL_DISABLED', $moduleName);
                }
				if ($fieldModel && (($fieldModel->column === 'smownerid') || (($fieldModel->column === 'smgroupid')))) {
					if (vtws_getOwnerType($value) == 'Users') {
						$value = getUserFullName($value);
					} else {
						$groupNameList = getGroupName($value);
						// グループが見つからないときは null（以前も無いキーを読んで null になっていた）
						$value = $groupNameList[0] ?? null;
					}
				}
				if ($value) {
					if ($fieldModel && in_array('Currency', $fieldModel->getReferenceList())) {
						$currencyNamewithSymbol = getCurrencyName($value);
						$currencyName = explode(':', (string) $currencyNamewithSymbol);
						$value = $currencyName[0];
					}
					if ($fieldModel && (in_array($fieldDataType, array('picklist', 'multipicklist')))) {
						if ($value && strpos($value, ' |##| ') !== false){
							$picklistValues = explode(' |##| ', $value);
						} else {
							$picklistValues = explode(',', $value);
						}
						if (php7_count($picklistValues) > 1) {
							$translatedValues = array();
							foreach ($picklistValues as $selectedValue) {
								array_push($translatedValues, vtranslate($selectedValue, $moduleName));
							}
							$value = implode(',', $translatedValues);
						} else {
							$value = vtranslate($value, $moduleName);
						}
					}
				}
				if($fieldLabel == '_VT_add_comment') {
					$fieldLabel = 'Comment';
				}
				$conditionList[$conditionGroup][] = vtranslate($fieldLabel, 'Settings:Workflows').' '.vtranslate($operation, 'Settings:Workflows'). ' '.$value;
			}
		}

		return $conditionList;
	}

	/**
	 * @return array<string, int> タスクの種類名 => 件数
	 */
	function getActionsDisplayValue() {
		$actions = array();
		$tasks = Settings_Workflows_TaskRecord_Model::getAllForWorkflow($this, true);
		foreach($tasks as $task) {
			/** @var string $taskName com_vtiger_workflow_tasktypes.tasktypename */
			$taskName = $task->getTaskType()->get('tasktypename');
			$actions[$taskName] = $actions[$taskName] + 1;
		}
		return $actions;
	}
}
