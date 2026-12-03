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
	 * Time based Queue of tasks ready for execution.
	 *
	 */
	class VTTaskQueue{
		
        // 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
        /** @var PearDatabase */
        public $adb;

        /**
         * @param PearDatabase $adb
         */
        public function __construct($adb){
			$this->adb = $adb;
		}
		
		/**
		 * Queue a task for execution.
		 *
		 * @param int|string $taskId The id of the task to queue
		 * @param int|string $entityId The id of the crm entity the task is assiciated with.
		 * @param float|int $when The time after which the task should be executed. This is 
		 *        an optional value with a default value of 0.
		 * @param array<string, mixed>|string|false|null $taskContents
		 * @param array<string, mixed>|false $relatedInfo
		 * @return bool
		 */
		public function queueTask($taskId, $entityId, $when=0, $taskContents = false, $relatedInfo = array()){
			$adb = $this->adb;
		//Mention all related info for the given $entityId
			$relatedInfo = json_encode($relatedInfo);
			if ($entityId) {
				$adb->pquery('INSERT INTO com_vtiger_workflowtask_queue (task_id, entity_id, do_after, task_contents,relatedinfo) VALUES(?, ?, ?, ?,?)', array($taskId, $entityId, $when, $taskContents, $relatedInfo));
			}
			return true;
		}
		
		/**
		 * Get a list of taskId/entityId pairs ready for execution.
		 *
		 * The method fetches task id/entity id where the when timestamp
		 * is less than the current time when the method was called.
		 *
		 * Returns: A list of pairs of the form array(taskId, entityId)
		 * @return list<array{string, string, string|null, string|null}> [タスク ID, Webservice ID, 内容の JSON, 関連情報の JSON]
		 */
		public function getReadyTasks(){
			$adb = $this->adb;
			$time = time();
			$result = $adb->pquery('SELECT task_id, entity_id, task_contents,relatedinfo FROM com_vtiger_workflowtask_queue WHERE do_after<?', array($time));
			$it =  new SqlResultIterator($adb, $result);
			$arr = array();
			foreach($it as $row){
				/** @var SqlResultIteratorRow $row */
				/** @var string $taskId queueTask() が必ず入れる */
				$taskId = $row->get('task_id');
				/** @var string $entityId Webservice ID。queueTask() が必ず入れる */
				$entityId = $row->get('entity_id');
				if($this->checkEntityExists($entityId)) {
					$arr[]=array($taskId, $entityId, $row->get('task_contents'),$row->get('relatedinfo'));
				}
			}
			$adb->pquery("delete from com_vtiger_workflowtask_queue where do_after<?", array($time));
			return $arr;
		}

	/**
	 * @param string $id Webservice ID
	 * @return bool
	 */
	public function checkEntityExists($id) {
		$idParts = explode('x', $id);
		$recordId = $idParts[1];
		$status = Vtiger_Util_Helper::checkRecordExistance($recordId);
		if ($status == 0) {
			$db = PearDatabase::getInstance();
			$webServiceObject = VtigerWebserviceObject::fromId($db, $idParts[0]);
			if ($webServiceObject->getEntityName() == 'Leads' && isLeadConverted($recordId)) {
				return false;
			}
			return true;
		}
		return false;
	}
}
?>