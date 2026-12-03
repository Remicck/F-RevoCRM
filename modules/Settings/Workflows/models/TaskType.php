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
 * Workflow Task Type Model Class
 */
require_once 'modules/com_vtiger_workflow/VTTaskManager.inc';

class Settings_Workflows_TaskType_Model extends Vtiger_Base_Model {

	/**
	 * @return mixed
	 */
	public function getId() {
		return $this->get('id');
	}

	/**
	 * @return mixed タスクの種類名（tasktypename）
	 */
	public function getName() {
		return $this->get('tasktypename');
	}
	
	/**
	 * @return mixed
	 */
	public function getLabel() {
		return $this->get('label');
	}

	/**
	 * @return mixed
	 */
	public function getTemplatePath() {
		return $this->get('templatepath');
	}

	/**
	 * @return string
	 */
	public function getEditViewUrl() {
		return '?module=Workflows&parent=Settings&view=EditTask&type='.$this->getName();
	}
    
    /**
     * @return string
     */
    public function getV7EditViewUrl() {
		return '?module=Workflows&parent=Settings&view=EditV7Task&type='.$this->getName();
	}

	/**
	 * @param bool|class-string $taskClass
	 * @return Settings_Workflows_TaskType_Model
	 */
	public static function getInstanceFromClassName($taskClass) {
		$db = PearDatabase::getInstance();
		$result = $db->pquery("SELECT * FROM com_vtiger_workflow_tasktypes where classname=?",array($taskClass));
		$row = $db->query_result_rowdata($result, 0);
		$taskTypeObject = VTTaskType::getInstance($row);
		return self::getInstanceFromTaskTypeObject($taskTypeObject);
	}

	/**
	 * @param Vtiger_Module_Model $moduleModel
	 * @return list<Settings_Workflows_TaskType_Model>
	 */
	public static function getAllForModule($moduleModel) {
		$taskTypes = VTTaskType::getAll($moduleModel->getName());
		$taskTypeModels = array();
		foreach($taskTypes as $taskTypeObject) {
			$taskTypeModels[] = self::getInstanceFromTaskTypeObject($taskTypeObject);
		}
		return $taskTypeModels;
	}

	/**
	 * @param string $taskType タスクの種類名（tasktypename）
	 * @return Settings_Workflows_TaskType_Model
	 */
	public static function getInstance($taskType) {
		$taskTypeObject = VTTaskType::getInstanceFromTaskType($taskType);
		return self::getInstanceFromTaskTypeObject($taskTypeObject);
	}

	/**
	 * @param VTTaskType $taskTypeObject
	 * @return Settings_Workflows_TaskType_Model
	 */
	public static function getInstanceFromTaskTypeObject($taskTypeObject) {
		return new self($taskTypeObject->data);
	}

	/**
	 * @return Vtiger_Module_Model|false|null ToDo・活動の作成タスク以外は null
	 */
	public function getTaskBaseModule() {
		$taskTypeName = $this->get('tasktypename');
		switch($taskTypeName) {
			case 'VTCreateTodoTask' : return Vtiger_Module_Model::getInstance('Calendar');
			case 'VTCreateEventTask' : return Vtiger_Module_Model::getInstance('Events');
		}
	}

}
