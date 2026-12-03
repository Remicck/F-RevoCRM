<?php
/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

class ModTracker_Record_Model extends Vtiger_Record_Model {

	const UPDATE = 0;
	const DELETE = 1;
	const CREATE = 2;
	const RESTORE = 3;
	const LINK = 4;
	const UNLINK = 5;

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var Vtiger_Record_Model 変更履歴の対象のレコード（生成直後に setParent() で設定する） */
	public $parent;

	/**
	 * Function to get the history of updates on a record
	 * @param int|string $parentRecordId
	 * @param Vtiger_Paging_Model $pagingModel
	 * @param string $moduleName
	 * @return list<ModTracker_Record_Model> - list of  ModTracker_Record_Model
	 */
	public static function getUpdates($parentRecordId, $pagingModel,$moduleName) {
		if($moduleName == 'Calendar') {
			if(getActivityType($parentRecordId) != 'Task') {
				$moduleName = 'Events';
			}
		}
		$db = PearDatabase::getInstance();
		$recordInstances = array();

		$startIndex = (int) $pagingModel->getStartIndex();
		$pageLimit = (int) $pagingModel->getPageLimit();

		$listQuery = "SELECT * FROM vtiger_modtracker_basic WHERE crmid = ? AND module = ? ".
						" ORDER BY changedon DESC, id DESC LIMIT $startIndex, $pageLimit";

		$result = $db->pquery($listQuery, array($parentRecordId, $moduleName));
		$rows = $db->num_rows($result);

		for ($i=0; $i<$rows; $i++) {
			/** @var array{crmid: string, module: string, ...<int|string, string|null>} $row 行があることは num_rows() で確かめている */
			$row = $db->query_result_rowdata($result, $i);
			$recordInstance = new self();
			$recordInstance->setData($row)->setParent($row['crmid'], $row['module']);
			$recordInstances[] = $recordInstance;
		}
		return $recordInstances;
	}

	/**
	 * @param int|string $id
	 * @param string $moduleName
	 * @return void
	 */
	function setParent($id, $moduleName) {
		if(!Vtiger_Util_Helper::checkRecordExistance($id)) {
			$this->parent = Vtiger_Record_Model::getInstanceById($id, $moduleName);
		} else {
			$this->parent = Vtiger_Record_Model::getCleanInstance($moduleName);
			$this->parent->id = $id;
			$this->parent->setId($id);
		}
	}

	/**
	 * @return Vtiger_Record_Model
	 */
	function getParent() {
		return $this->parent;
	}

	/**
	 * @param int $callerStatus
	 * @return bool
	 */
	function checkStatus($callerStatus) {
		$status = $this->get('status');
		if ($status == $callerStatus) {
			return true;
		}
		return false;
	}

	/**
	 * @return bool
	 */
	function isCreate() {
		return $this->checkStatus(self::CREATE);
	}

	/**
	 * @return bool
	 */
	function isUpdate() {
		return $this->checkStatus(self::UPDATE);
	}

	/**
	 * @return bool
	 */
	function isDelete() {
		return $this->checkStatus(self::DELETE);
	}

	/**
	 * @return bool
	 */
	function isRestore() {
		return $this->checkStatus(self::RESTORE);
	}

	/**
	 * @return bool
	 */
	function isRelationLink() {
		return $this->checkStatus(self::LINK);
	}

	/**
	 * @return bool
	 */
	function isRelationUnLink() {
		return $this->checkStatus(self::UNLINK);
	}

	/**
	 * @return Vtiger_Record_Model
	 */
	function getModifiedBy() {
		$changeUserId = $this->get('whodid');
		return Users_Record_Model::getInstanceById($changeUserId, 'Users');
	}

	/**
	 * @return string|null vtiger_modtracker_basic.changedon
	 */
	function getActivityTime() {
		/** @var string|null $changedOn vtiger_modtracker_basic.changedon */
		$changedOn = $this->get('changedon');
		return $changedOn;
	}

	/**
	 * @return list<ModTracker_Field_Model>
	 */
	function getFieldInstances() {
		$id = $this->get('id');
		$db = PearDatabase::getInstance();

		$fieldInstances = array();
		if($this->isCreate() || $this->isUpdate()) {
			$result = $db->pquery('SELECT * FROM vtiger_modtracker_detail WHERE id = ?', array($id));
			$rows = $db->num_rows($result);
			for($i=0; $i<$rows; $i++) {
				/** @var array<int|string, string|null> $data 行があることは num_rows() で確かめている */
				$data = $db->query_result_rowdata($result, $i);
				$row = array_map('decode_html', $data);

				if($row['fieldname'] == 'record_id' || $row['fieldname'] == 'record_module') continue;

				$fieldModel = Vtiger_Field_Model::getInstance($row['fieldname'], $this->getParent()->getModule());
				if(!$fieldModel) continue;
				
				$fieldInstance = new ModTracker_Field_Model();
				$fieldInstance->setData($row)->setParent($this)->setFieldInstance($fieldModel);
				$fieldInstances[] = $fieldInstance;
			}
		}
		return $fieldInstances;
	}

	/**
	 * @return ModTracker_Relation_Model|null 関連付け・関連解除の履歴でないときは null
	 */
	function getRelationInstance() {
		$id = $this->get('id');
		$db = PearDatabase::getInstance();
		$relationInstance = null;

		if($this->isRelationLink() || $this->isRelationUnLink()) {
			$result = $db->pquery('SELECT * FROM vtiger_modtracker_relations WHERE id = ?', array($id));
			/** @var array<int|string, string|null> $row 関連付けの履歴には vtiger_modtracker_relations の行がある */
			$row = $db->query_result_rowdata($result, 0);
			$relationInstance = new ModTracker_Relation_Model();
			$relationInstance->setData($row)->setParent($this);
		}
		return $relationInstance;
	}
        
	/**
	 * @param int|string $recordId
	 * @return string|null 件数
	 */
	public static function getTotalRecordCount($recordId) {
    	$db = PearDatabase::getInstance();
        $result = $db->pquery("SELECT COUNT(*) AS count FROM vtiger_modtracker_basic WHERE crmid = ?", array($recordId));
        return $db->query_result($result, 0, 'count');
	}
}