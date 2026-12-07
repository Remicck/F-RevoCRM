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
 * Workflow Task Record Model Class
 */
require_once 'modules/com_vtiger_workflow/include.inc';
require_once 'modules/com_vtiger_workflow/VTTaskManager.inc';

class Settings_Workflows_TaskRecord_Model extends Settings_Vtiger_Record_Model {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var VTTaskManager */
	public $task_manager;
	/** @var VTTask */
	public $task_object;
	/** @var Settings_Workflows_TaskType_Model|null */
	public $task_type;
	/** @var Settings_Workflows_Record_Model */
	public $workflow;

	const TASK_STATUS_ACTIVE = 1;

	/**
	 * @return int|string|null タスク ID（新規のときは null）
	 */
	public function getId() {
		/** @var int|string|null $taskId */
		$taskId = $this->get('task_id');
		return $taskId;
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
	 * @return bool
	 */
	public function isActive() {
		return $this->get('status') == self::TASK_STATUS_ACTIVE;
	}

	/**
	 * @return VTTask
	 */
	public function getTaskObject() {
		return $this->task_object;
	}

	/**
	 * @param VTTask $task
	 * @return $this
	 */
	public function setTaskObject($task) {
		$this->task_object = $task;
		return $this;
	}

	/**
	 * @return VTTaskManager
	 */
	public function getTaskManager() {
		return $this->task_manager;
	}

	/**
	 * @param VTTaskManager $tm
	 * @return void
	 */
	public function setTaskManager($tm) {
		$this->task_manager = $tm;
	}

	/**
	 * @return string
	 */
	public function getEditViewUrl() {
		return 'index.php?module=Workflows&parent=Settings&view=EditTask&type='.$this->getTaskType()->getName().'&task_id='.$this->getId().'&for_workflow='.$this->getWorkflow()->getId();
	}
    
    /**
     * @return string
     */
    public function getV7EditViewUrl() {
		return 'index.php?module=Workflows&parent=Settings&view=EditV7Task&type='.$this->getTaskType()->getName().'&task_id='.$this->getId().'&for_workflow='.$this->getWorkflow()->getId();
	}

	/**
	 * @return string
	 */
	public function getDeleteActionUrl() {
		return 'index.php?module=Workflows&parent=Settings&action=TaskAjax&mode=Delete&task_id='.$this->getId();
	}

	/**
	 * @return string
	 */
	public function getChangeStatusUrl() {
		return 'index.php?module=Workflows&parent=Settings&action=TaskAjax&mode=ChangeStatus&task_id='.$this->getId();
	}

	/**
	 * @return Settings_Workflows_Record_Model
	 */
	public function getWorkflow() {
		return $this->workflow;
	}

	/**
	 * @param Settings_Workflows_Record_Model $workflowModel
	 * @return $this
	 */
	public function setWorkflowFromInstance($workflowModel) {
		$this->workflow = $workflowModel;
		return $this;
	}

	/**
	 * @return Settings_Workflows_TaskType_Model
	 */
	public function getTaskType() {
		if(!$this->task_type) {
			$taskObject = $this->getTaskObject();
			$taskClass = get_class($taskObject);
			$this->task_type = Settings_Workflows_TaskType_Model::getInstanceFromClassName($taskClass);
		}
		return $this->task_type;
	}

	/**
	 * @param Settings_Workflows_Record_Model $workflowModel
	 * @param bool $active true のとき有効なタスクだけを返す
	 * @return array<int|string, Settings_Workflows_TaskRecord_Model> タスク ID => タスク
	 */
	public static function getAllForWorkflow($workflowModel, $active=false) {
		$db = PearDatabase::getInstance();

		$tm = new VTTaskManager($db);
		$tasks = $tm->getTasksForWorkflow($workflowModel->getId());
		$taskModels = array();
		foreach($tasks as $task) {
			if(!$active || $task->active == self::TASK_STATUS_ACTIVE) {
				$taskModels[$task->id] = self::getInstanceFromTaskObject($task, $workflowModel, $tm);
			}
		}
		return $taskModels;
	}

	/**
	 * @return Settings_Workflows_TaskRecord_Model 引数（func_get_args）にタスク ID と、任意でワークフローを渡す
	 * @throws AppException タスクが無いとき
	 */
	public static function getInstance() {
                /**
                 * @var int|string $taskId
                 * @var Settings_Workflows_Record_Model|null $workflowModel
                 */
                list($taskId, $workflowModel) = func_get_args();
		$db = PearDatabase::getInstance();
		$tm = new VTTaskManager($db);
		$task = $tm->retrieveTask($taskId);
		if ($task === false) {
			// 無い ID のまま空のモデルを返すと、警告を出しながら ID の無いタスクとして扱われる
			throw new AppException(vtranslate('LBL_RECORD_NOT_FOUND', 'Vtiger'));
		}
		if($workflowModel == null) {
			$workflowModel = Settings_Workflows_Record_Model::getInstance($task->workflowId);
		}
		return self::getInstanceFromTaskObject($task, $workflowModel, $tm);
	}

	/**
	 * @param Settings_Workflows_Record_Model $workflowModel
	 * @param string $taskName タスクの種類名（tasktypename）
	 * @return Settings_Workflows_TaskRecord_Model
	 */
	public static function getCleanInstance($workflowModel, $taskName) {
		$db = PearDatabase::getInstance();
		$tm = new VTTaskManager($db);
		$task = $tm->createTask($taskName, $workflowModel->getId());
		return self::getInstanceFromTaskObject($task, $workflowModel, $tm);
	}

	/**
	 * @param VTTask $task
	 * @param Settings_Workflows_Record_Model $workflowModel
	 * @param VTTaskManager $tm
	 * @return Settings_Workflows_TaskRecord_Model
	 */
	public static function getInstanceFromTaskObject($task, $workflowModel, $tm) {
		$taskId = $task->id;
		$summary = $task->summary;
		$status = $task->active;

		$taskModel = new self();
		$taskModel->setTaskManager($tm);
		return $taskModel->set('task_id', $taskId)->set('summary', $summary)->set('status', $status)
				->setTaskObject($task)->setWorkflowFromInstance($workflowModel);
	}

	/**
	 * Function deletes workflow task
	 * @return void
	 */
	public function delete() {
		$this->task_manager->deleteTask($this->getId());
	}

	/**
	 * Function saves workflow task
	 * @return void
	 */
	public function save() {
		$taskObject = $this->getTaskObject();
		$this->task_manager->saveTask($taskObject);
	}
}
