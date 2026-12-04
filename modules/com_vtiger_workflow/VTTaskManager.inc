<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

	/**
	 * Functionality to save and retrieve Tasks from the database.
	 */
	class VTTaskManager{
		// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
		/** @var PearDatabase */
		public $adb;

		/**
		 * @param PearDatabase $adb
		 */
		function __construct($adb){
			$this->adb = $adb;
		}

		/**
		 * Save the task into the database.
		 *
		 * When a new task is saved for the first time a field is added to it called
		 * id that stores the task id used in the database.
		 *
		 * @param VTTask $task The task instance to save.
		 * Returns: The id of the task
		 * @return int|string 新規のときは getUniqueID() の値
		 */
		public function saveTask($task){
			$adb = $this->adb;
			if(is_numeric($task->id)){//How do I check whether a member exists in php?
				$taskId = $task->id;
				$adb->pquery("update com_vtiger_workflowtasks set summary=?, task=? where task_id=?",
							array($task->summary, serialize($task), $taskId));
				return $taskId;
			}else{
				$taskId = $adb->getUniqueID("com_vtiger_workflowtasks");
				if ($taskId === false) {
					// 採番できないときは保存できないため止める
					throw new Exception('Could not get a new task id');
				}
				$task->id = $taskId;
				$adb->pquery("insert into com_vtiger_workflowtasks
							(task_id, workflow_id, summary, task)
							values (?, ?, ?, ?)",
					array($taskId, $task->workflowId, $task->summary, serialize($task)));
				return $taskId;
			}
		}

		/**
		 * @param int|string|null $taskId 保存前のタスクでは null（何も消さない）
		 * @return void
		 */
		public function deleteTask($taskId){
			$adb = $this->adb;
			$adb->pquery("delete from com_vtiger_workflowtasks where task_id=?", array($taskId));
		}


		/**
		 * Create a new class instance
		 * @param string $taskType タスクの種類名（com_vtiger_workflow_tasktypes.tasktypename）
		 * @param int|string|null $workflowId 保存前のワークフローでは null
		 * @return VTTask
		 */
		public function createTask($taskType, $workflowId) {
			$taskTypeInstance = VTTaskType::getInstanceFromTaskType($taskType);
			/** @var string $taskClass com_vtiger_workflow_tasktypes.classname */
			$taskClass = $taskTypeInstance->get('classname');
			$this->requireTask($taskClass, $taskTypeInstance);
			/** @var VTTask $task */
			$task = new $taskClass();
			$task->workflowId=$workflowId;
			$task->summary = "";
			$task->active=true;
			return $task;
		}


		/**
		 * Retrieve a task from the database
		 *
		 * @param int|string $taskId The id of the task to retrieve.
		 * @return VTTask|false The retrieved task. タスクが無いときは false
		 */
		public function retrieveTask($taskId){
			$adb = $this->adb;
			$result = $adb->pquery("select task from com_vtiger_workflowtasks where task_id=?", array($taskId));
			$data = $adb->raw_query_result_rowdata($result, 0);
			if ($data === false) {
				// 行が無いときは、以前も unserialize() の失敗で false を返していた
				return false;
			}
			/** @var string $task saveTask() で serialize() したタスク（task 列は NOT NULL） */
			$task = $data["task"];
			$task = $this->unserializeTask($task);
			
			return $task;
		}


		/**
		 *
		 * @param int|string|null $workflowId
		 * @return list<VTTask>
		 */
		public function getTasksForWorkflow($workflowId){
			$adb = $this->adb;
			$result = $adb->pquery("select task from com_vtiger_workflowtasks
									where workflow_id=?",
				array($workflowId));
			return $this->getTasksForResult($result);
		}


		/**
		 *
		 * @param string $str
		 * @return VTTask|false
		 */
		public function unserializeTask($str){
			$this->requireTask(self::taskName($str));
			/** @var VTTask|false $task saveTask() で serialize() したタスク */
			$task = unserialize($str);
			return $task;

		}
		/**
		 * @return list<VTTask>
		 */
		function getTasks(){
			$adb = $this->adb;
			$result = $adb->query("select task from com_vtiger_workflowtasks");
			return $this->getTasksForResult($result);
		}

		/**
		 * @param ADORecordSet|ADORecordSet_empty|false $result
		 * @return list<VTTask>
		 */
		private function getTasksForResult($result){
			$adb = $this->adb;
			$it = new SqlResultIterator($adb, $result);
			$tasks = array();
			foreach($it as $row){
				/** @var SqlResultIteratorRow $row */
				/** @var string $text saveTask() で serialize() したタスク（task 列は NOT NULL） */
				$text = $row->get('task');

				$this->requireTask(self::taskName($text));
				/** @var VTTask $task */
				$task = unserialize($text);
				$tasks[] = $task;
			}
			return $tasks;
		}

		/**
		 * @param string $serializedTask
		 * @return string
		 */
		private function taskName($serializedTask){
			$matches = array();
			preg_match ('/"([^"]+)"/', $serializedTask, $matches);
			// 見つからないときは空（requireTask() は空のときは何も読まない）
			return $matches[1] ?? '';
		}

		/**
		 * @param string $taskType タスクのクラス名
		 * @param VTTaskType|'' $taskTypeInstance
		 * @return void
		 */
		private function requireTask($taskType, $taskTypeInstance='') {
			if(!empty($taskTypeInstance)) {
				$taskClassPath = $taskTypeInstance->get('classpath');
				require_once($taskClassPath);
			} else {
                if(!empty($taskType)) {
					require_once("tasks/".$taskType.".inc");
                }
			}
		}

		/**
		 * @param VTTaskType $taskTypeInstance
		 * @param string $moduleName
		 * @return string
		 */
		public function retrieveTemplatePath($moduleName, $taskTypeInstance) {
			/** @var string|null $taskTemplatePath */
			$taskTemplatePath = $taskTypeInstance->get('templatepath');
			if(!empty($taskTemplatePath)) {
				return $taskTemplatePath;
			} else {
				/** @var string|null $taskType */
				$taskType = $taskTypeInstance->get('classname');
				return $moduleName."/taskforms/".$taskType.".tpl";
			}
		}

	}

	/**
	 * タスクは serialize() して DB に保存するため、ここに無いプロパティは宣言を追加せず、
	 * 動的プロパティ（各タスクで設定されるもの）として型だけを記す。
	 * 動的プロパティを前提にした設計のため #[\AllowDynamicProperties] を付けている
	 * （PHP 8.2 以降の非推奨警告を出さないだけで、動作・serialize の結果は変わらない）。
	 *
	 * @property int|string $id
	 * @property string|null $summary
	 * @property bool $active
	 * @property array{days: int, field: string}|null $trigger 指定日時を基準に実行を遅らせる設定
	 * @property bool $executeImmediately
	 * @property string|false|null $field_value_mapping 項目への設定内容の JSON 文字列（VTUpdateFieldsTask・VTCreateEntityTask だけが持つ）
	 * @property string|null $calendar_repeat_limit_date 繰り返しの終了日（VTCreateEventTask だけが持つ）
	 * @property string|null $content メールの本文（VTEmailTask などメール送信のタスクだけが持つ）
	 * @property string|null $fromEmail 送信元（VTEmailTask などメール送信のタスクだけが持つ）
	 * @property string|null $entity_type 作成するレコードのモジュール名（VTCreateEntityTask だけが持つ）
	 */
	#[\AllowDynamicProperties]
	abstract class VTTask{
		// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
		/** @var array<string, mixed>|string|false|null キューに積むときの内容（JSON 文字列。組み立て中は配列） */
		public $contents;
		/** @var string|null 関連情報の JSON 文字列 */
		public $relatedInfo;
		/** @var int|string|null */
		public $workflowId;

		/**
		 * @param VTWorkflowEntity $data
		 * @return void
		 */
		public abstract function doTask($data);
		/**
		 * @return list<string>
		 */
		public abstract function getFieldNames();

		/**
		 * @return list<string>
		 */
		public function getTimeFieldList() {
			return array();
		}

		/**
		 * @param VTWorkflowEntity $entity
		 * @return array<string, mixed>|string|false|null
		 */
		public function getContents($entity) {
			return $this->contents;
		}

		/**
		 * @param array<string, mixed>|string|false|null $contents
		 * @return void
		 */
		public function setContents($contents) {
			$this->contents = $contents;
		}

		/**
		 * @param string|null $relatedInfo
		 * @return void
		 */
		public function setRelatedInfo($relatedInfo){
			$this->relatedInfo = $relatedInfo;
		}

		/**
		 * @return string|null
		 */
		public function getRelatedInfo(){
			return $this->relatedInfo;
		}

		/**
		 * @param VTWorkflowEntity $entity
		 * @return bool
		 */
		public function hasContents($entity) {
			$taskContents = $this->getContents($entity);
			if ($taskContents) {
				return true;
			}
			return false;
		}

		/**
		 * @param string $time H:i:s
		 * @return string
		 */
		public function formatTimeForTimePicker($time) {
			list($h, $m, $s) = explode(':', $time);
			$mn = str_pad((string) ((int) $m - (int) $m % 15), 2, '0', STR_PAD_LEFT);
			$AM_PM = array('am', 'pm');
			return str_pad((string) ((int) $h%12), 2, '0', STR_PAD_LEFT).':'.$mn.$AM_PM[((int) $h/12)%2];
		}

		/**
		 * @return array<string, string>
		 */
		public function getMetaVariables() {
			return array(
				'Current Date' => '(general : (__VtigerMeta__) date) ($_DATE_FORMAT_)',
				'Current Time' => '(general : (__VtigerMeta__) time)',
				'System Timezone' => '(general : (__VtigerMeta__) dbtimezone)',
				'User Timezone' => '(general : (__VtigerMeta__) usertimezone)',
				'CRM Detail View URL' => '(general : (__VtigerMeta__) crmdetailviewurl)',
				'Portal Detail View URL' => '(general : (__VtigerMeta__) portaldetailviewurl)',
				'Site Url' => '(general : (__VtigerMeta__) siteurl)',
				'Portal Url' => '(general : (__VtigerMeta__) portalurl)',
				'Record Id' => '(general : (__VtigerMeta__) recordId)',
				'LBL_HELPDESK_SUPPORT_NAME' => '(general : (__VtigerMeta__) supportName)',
				'LBL_HELPDESK_SUPPORT_EMAILID' => '(general : (__VtigerMeta__) supportEmailid)',
			);
		}

	}

class VTTaskType {
	/** @var array<int|string, mixed> com_vtiger_workflow_tasktypes の 1 行（raw_query_result_rowdata の結果は列番号のキーも持つ） */
	var $data;

	/**
	 * @param string $key
	 * @return mixed
	 */
	public function get($key) {
		return $this->data[$key];
	}

	/**
	 * @param string $key
	 * @param mixed $value
	 * @return $this
	 */
	public function set($key, $value) {
		$this->data[$key] = $value;
		return $this;
	}

	/**
	 * @param array<int|string, mixed> $valueMap
	 * @return $this
	 */
	public function setData($valueMap) {
		$this->data = $valueMap;
		return $this;
	}

	/**
	 * @param array<int|string, mixed> $values
	 * @return VTTaskType
	 */
	public static function getInstance($values) {
		$instance = new self();
		return $instance->setData($values);
	}

	/**
	 * @param array<string, array<string, list<string>>|string> $taskType
	 * @return void
	 */
	public static function registerTaskType($taskType) {
		$adb = PearDatabase::getInstance();
		if (!Vtiger_Utils::CheckTable('com_vtiger_workflow_tasktypes')) {
			Vtiger_Utils::CreateTable(
					'com_vtiger_workflow_tasktypes',
					"(id int(11) NOTNULL,
						tasktypename varchar(255) NOTNULL,
						label varchar(255),
						classname varchar(255),
						classpath varchar(255),
						templatepath varchar(255),
						modules text(500),
						sourcemodule varchar(255))",
					true);
		}

		$modules = Zend_Json::encode($taskType['modules']);

		$taskTypeId = $adb->getUniqueID("com_vtiger_workflow_tasktypes");
		$taskType['id'] = $taskTypeId;

		$adb->pquery("INSERT INTO com_vtiger_workflow_tasktypes
									(id, tasktypename, label, classname, classpath, templatepath, modules, sourcemodule)
									values (?,?,?,?,?,?,?,?)",
				array($taskTypeId, $taskType['name'], $taskType['label'], $taskType['classname'],  $taskType['classpath'], $taskType['templatepath'], $modules, $taskType['sourcemodule']));



	}

	/**
	 * @param string $moduleName
	 * @return array<string, VTTaskType>
	 */
	public static function getAll($moduleName='') {
		$adb = PearDatabase::getInstance();
		$referenceModules = false;
		$taskTypeInstances = array();
		
		$result = $adb->pquery("SELECT * FROM com_vtiger_workflow_tasktypes",array());
		$numrows = $adb->num_rows($result);
		for ($i = 0; $i < $numrows; $i++) {
			/** @var array<int|string, string|null> $rawData 行の数だけ回しているので false にはならない */
			$rawData = $adb->raw_query_result_rowdata($result,$i);
			$taskName = $rawData['tasktypename'];
			$moduleslist = $rawData['modules'];
			$sourceModule = $rawData['sourcemodule'];
			/** @var array{include: list<string>, exclude: list<string>} $modules registerTaskType() が書き込んだ形 */
			$modules = Zend_Json::decode((string) $moduleslist);
			$includeModules = $modules['include'];
			$excludeModules = $modules['exclude'];
			
			if(in_array($taskName, array('VTCreateTodoTask','VTCreateEventTask'))) {
				if($referenceModules == false) {
					$referenceModules = Vtiger_Util_Helper::getCalendarReferenceModulesList();
				}
				$includeModules = array_unique(array_merge($includeModules, $referenceModules));
			}
			if(!empty ($sourceModule)) {
				if(getTabid($sourceModule) == null || !vtlib_isModuleActive($sourceModule)) {
					continue;
				}
			}

			if(empty($includeModules) && empty($excludeModules)) {
				$taskTypeInstances[$taskName] = self::getInstance($rawData);
				continue;
			} elseif(!empty($includeModules)) {
				if(in_array($moduleName, $includeModules)) {
					$taskTypeInstances[$taskName] = self::getInstance($rawData);
				}
				continue;
			} else {
				// ここに来るのは include が空で exclude が空でないときだけ
				if(!(in_array($moduleName, $excludeModules))) {
					$taskTypeInstances[$taskName] = self::getInstance($rawData);
				}
				continue;
			}
		}
		return $taskTypeInstances;
	}

	/**
	 * @param string $taskType タスクの種類名（tasktypename）
	 * @return VTTaskType
	 */
	public static function getInstanceFromTaskType($taskType) {
		$adb = PearDatabase::getInstance();

		$result = $adb->pquery("SELECT * FROM com_vtiger_workflow_tasktypes where tasktypename=?",array($taskType));
		$taskTypes['name'] = $adb->query_result($result, 0, 'tasktypename');
		$taskTypes['label'] = $adb->query_result($result, 0, 'label');
		$taskTypes['classname'] = $adb->query_result($result, 0, 'classname');
		$taskTypes['classpath'] = $adb->query_result($result, 0, 'classpath');
		$taskTypes['templatepath'] = $adb->query_result($result, 0, 'templatepath');
		$taskTypes['sourcemodule'] = $adb->query_result($result, 0, 'sourcemodule');

		$taskDetails = self::getInstance($taskTypes);
		return $taskDetails;
	}
}

?>
