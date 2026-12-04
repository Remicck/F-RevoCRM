<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Settings_Workflows_RecordStructure_Model extends Vtiger_RecordStructure_Model {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var Settings_Workflows_Record_Model */
	public $workFlowModel;

	const RECORD_STRUCTURE_MODE_DEFAULT = '';
	const RECORD_STRUCTURE_MODE_FILTER = 'Filter';
	const RECORD_STRUCTURE_MODE_EDITTASK = 'EditTask';

	/**
	 * @param Settings_Workflows_Record_Model $workFlowModel
	 * @return void
	 */
	function setWorkFlowModel($workFlowModel) {
		$this->workFlowModel = $workFlowModel;
	}

	/**
	 * @return Settings_Workflows_Record_Model
	 */
	function getWorkFlowModel() {
		return $this->workFlowModel;
	}
	/**
	 * Function to get the values in stuctured format
	 * @return array<string, array<string, Vtiger_Field_Model>> - values in structure array('block'=>array(fieldinfo));
	 */
	public function getStructure() {
		if(!empty($this->structuredValues)) {
			return $this->structuredValues;
		}

		$recordModel = $this->getWorkFlowModel();
		$recordId = $recordModel->getId();

		// タスクの設定を持つのは EditTask のモード（Settings_Workflows_EditTaskRecordStructure_Model）だけ。
		// それ以外のモードではこのメソッドを呼んでいない（呼ぶと未定義のメソッドの呼び出しで止まっていた）
		if (!$this instanceof Settings_Workflows_EditTaskRecordStructure_Model) {
			throw new Exception('Task record model is required');
		}
		$taskRecordModel = $this->getTaskRecordModel();
		if ($taskRecordModel === false) {
			throw new Exception('Task record model is not set');
		}
		$taskTypeModel = $taskRecordModel->getTaskType();
		$taskTypeName = $taskTypeModel->getName();
		$values = array();

		$baseModuleModel = $moduleModel = $this->getModule();
		$blockModelList = $moduleModel->getBlocks();
		if($taskTypeName == 'VTUpdateFieldsTask'){
			unset($blockModelList['LBL_ITEM_DETAILS']);
		}
		foreach($blockModelList as $blockLabel=>$blockModel) {
			/** @var array<string, Vtiger_Field_Model> $fieldModelList */
			$fieldModelList = $blockModel->getFields();
			if (!empty ($fieldModelList)) {
				$values[$blockLabel] = array();
				foreach($fieldModelList as $fieldName=>$fieldModel) {
					if($fieldModel->isViewable()) {
						if (in_array($moduleModel->getName(), array('Calendar', 'Events'))&& $fieldName != 'modifiedby'  && $fieldModel->getDisplayType() == 3) {
							/* Restricting the following fields(Event module fields) for "Calendar" module
							 * time_start, time_end, eventstatus, activitytype,	visibility, duration_hours,
							 * duration_minutes, reminder_time, recurringtype, notime
							 */
							continue;
						}
						//Should not show starred and tag fields in edit task view
						if($fieldModel->getDisplayType() == '6') {
							continue;
						}
						if(!empty($recordId)) {
							//Set the fieldModel with the valuetype for the client side.
							$fieldValueType = $recordModel->getFieldFilterValueType($fieldName);
							$fieldInfo = $fieldModel->getFieldInfo();
							$fieldInfo['workflow_valuetype'] = $fieldValueType;
							$fieldInfo['workflow_columnname'] = $fieldName;
							$fieldModel->setFieldInfo($fieldInfo);
						}
						// This will be used during editing task like email, sms etc
						$fieldModel->set('workflow_columnname', $fieldName)->set('workflow_columnlabel', vtranslate($fieldModel->get('label'), $moduleModel->getName()));
						// This is used to identify the field belongs to source module of workflow
						$fieldModel->set('workflow_sourcemodule_field', true);
						$fieldModel->set('workflow_fieldEditable',$fieldModel->isEditable());
						$values[$blockLabel][$fieldName] = clone $fieldModel;
					}
				}
			}
		}

		//All the reference fields should also be sent
		$fields = $moduleModel->getFieldsByType(array('reference', 'owner', 'multireference'));
		foreach($fields as $parentFieldName => $field) {
			$type = $field->getFieldDataType();
			$referenceModules = $field->getReferenceList();
			if($type == 'owner') $referenceModules = array('Users');
			foreach($referenceModules as $refModule) {
				$moduleModel = Vtiger_Module_Model::getInstance($refModule);
				$blockModelList = $moduleModel->getBlocks();
				if($taskTypeName == 'VTUpdateFieldsTask'){
					unset($blockModelList['LBL_ITEM_DETAILS']);
				}
				foreach($blockModelList as $blockLabel=>$blockModel) {
					/** @var array<string, Vtiger_Field_Model> $fieldModelList */
					$fieldModelList = $blockModel->getFields();
					if (!empty ($fieldModelList)) {
						foreach($fieldModelList as $fieldName=>$fieldModel) {
							if($fieldModel->isViewable()) {
								//Should not show starred and tag fields in edit task view
								if($fieldModel->getDisplayType() == '6') {
									continue;
								}
								$name = "($parentFieldName : ($refModule) $fieldName)";
								$label = vtranslate($field->get('label'), $baseModuleModel->getName()).' : ('.vtranslate($refModule, $refModule).') '.vtranslate($fieldModel->get('label'), $refModule);
								$fieldModel->set('workflow_columnname', $name)->set('workflow_columnlabel', $label);
								if(!empty($recordId)) {
									$fieldValueType = $recordModel->getFieldFilterValueType($name);
									$fieldInfo = $fieldModel->getFieldInfo();
									$fieldInfo['workflow_valuetype'] = $fieldValueType;
									$fieldInfo['workflow_columnname'] = $name;
									$fieldModel->setFieldInfo($fieldInfo);
								}
								$fieldModel->set('workflow_fieldEditable',$fieldModel->isEditable());
								//if field is not editable all the field of that reference field should also shd be not editable
								//eg : created by is not editable . so all user field refered by created by field shd also be non editable
								// owner fields should also be non editable
								if(!$field->isEditable() || $type == "owner") {
									$fieldModel->set('workflow_fieldEditable',false);
								}
								$values[$field->get('label')][$name] = clone $fieldModel;
							}
						}
					}
				}
			}
		}
		$this->structuredValues = $values;
		return $values;
	}

	/**
	 * Function returns all the email fields for the workflow record structure
	 * @return array<string, Vtiger_Field_Model> 項目キー（getStructure() のキー）=> 項目
	 */
	public function getAllEmailFields() {
		return $this->getFieldsByType('email');
	}

	/**
	 * Function returns all the date time fields for the workflow record structure
	 * @return array<string, Vtiger_Field_Model> 項目キー（getStructure() のキー）=> 項目
	 */
	public function getAllDateTimeFields() {
		$fieldTypes = array('date','datetime');
		return $this->getFieldsByType($fieldTypes);
	}

	/**
	 * Function returns fields based on type
	 * @param string|list<string> $fieldTypes
	 * @return array<string, Vtiger_Field_Model> 項目キー（getStructure() のキー）=> 項目
	 */
	public function getFieldsByType($fieldTypes) {
		$fieldTypesArray = array();
		if(gettype($fieldTypes) == 'string'){
			array_push($fieldTypesArray,$fieldTypes);
		} else {
			$fieldTypesArray = $fieldTypes;
		}
		$structure = $this->getStructure();
		$fieldsBasedOnType = array();
		if(!empty($structure)) {
			foreach($structure as $block => $fields) {
				foreach($fields as $metaKey => $field) {
					$type = $field->getFieldDataType();
					if(in_array($type, $fieldTypesArray)){
						$fieldsBasedOnType[$metaKey] = $field;
					}
				}
			}
		}
		return $fieldsBasedOnType;
	}

	/**
	 * @param string $mode
	 * @param Settings_Workflows_Record_Model $workFlowModel
	 * @return Settings_Workflows_RecordStructure_Model
	 */
	public static function getInstanceForWorkFlowModule($workFlowModel, $mode) {
		$className = Vtiger_Loader::getComponentClassName('Model', $mode.'RecordStructure', 'Settings:Workflows');
		/** @var Settings_Workflows_RecordStructure_Model $instance */
		$instance = new $className();
		$instance->setWorkFlowModel($workFlowModel);
		$instance->setModule($workFlowModel->getModule());
		return $instance;
	}

	/**
	 * @return array<string, Vtiger_Field_Model> 名前項目（キーは getStructure() の項目キー）
	 */
	public function getNameFields() {
		$moduleModel = $this->getModule();
		$nameFieldsList[$moduleModel->getName()] = $moduleModel->getNameFields();

		$fields = $moduleModel->getFieldsByType(array('reference', 'owner', 'multireference'));
		foreach($fields as $parentFieldName => $field) {
			$type = $field->getFieldDataType();
			$referenceModules = $field->getReferenceList();
			if($type == 'owner') $referenceModules = array('Users');
			foreach($referenceModules as $refModule) {
				$moduleModel = Vtiger_Module_Model::getInstance($refModule);
				$nameFieldsList[$refModule] = $moduleModel->getNameFields();
			}
		}

		$nameFields = array();
		$recordStructure = $this->getStructure();
		foreach ($nameFieldsList as $moduleName => $fieldNamesList) {
			foreach ($fieldNamesList as $fieldName) {
				foreach($recordStructure as $block => $fields) {
					foreach($fields as $metaKey => $field) {
						if ($fieldName === $field->get('name')) {
							$nameFields[$metaKey] = $field;
						}
					}
				}
			}
		}
		return $nameFields;
	}
}