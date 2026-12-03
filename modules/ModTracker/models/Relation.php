<?php
/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

class ModTracker_Relation_Model extends Vtiger_Record_Model {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var ModTracker_Record_Model 関連付けの変更履歴（生成直後に setParent() で設定する） */
	public $parent;

	/**
	 * @param ModTracker_Record_Model $parent
	 * @return void
	 */
	function setParent($parent) {
		$this->parent = $parent;
	}

	/**
	 * @return ModTracker_Record_Model
	 */
	function getParent() {
		return $this->parent;
	}

	/**
	 * @return Vtiger_Record_Model|false
	 */
	function getLinkedRecord() {
        $db = PearDatabase::getInstance();
        
		/** @var string $targetId vtiger_modtracker_relations.targetid */
		$targetId = $this->get('targetid');
		/** @var string $targetModule vtiger_modtracker_relations.targetmodule */
		$targetModule = $this->get('targetmodule');
        
        if(!Users_Privileges_Model::isPermitted($targetModule, 'DetailView', $targetId)) {
			return false;
		}
        $query = 'SELECT * FROM vtiger_crmentity WHERE crmid = ?';
		$params = array($targetId);
		$result = $db->pquery($query, $params);
		$noOfRows = $db->num_rows($result);
		if($noOfRows) {
			// 以前は空の配列 $moduleModels にキーがあるかを確かめていた（常に無いので、常に取得していた）
			$moduleModel = Vtiger_Module_Model::getInstance($targetModule);
			/** @var array{crmid: string, ...<int|string, string|null>} $row 行があることは num_rows() で確かめている */
			$row = $db->query_result_rowdata($result, 0);
			$modelClassName = Vtiger_Loader::getComponentClassName('Model', 'Record', $targetModule);
			/** @var Vtiger_Record_Model $recordInstance */
			$recordInstance = new $modelClassName();
			$recordInstance->setData($row)->setModuleFromInstance($moduleModel);
			$recordInstance->set('id', $row['crmid']);
			if($targetModule == 'Emails') {
				$recordInstance->set('parent_id', $this->parent->get('crmid'));
			}
			return $recordInstance;
		}
		return false;
	}

	/**
	 * @return string|false 取得できないときは false
	 */
	public function getRecordDetailViewUrl() {
		try {
			$recordModel = Vtiger_Record_Model::getInstanceById($this->get('targetid'), $this->get('targetmodule'));
			if ($this->get('targetmodule') == 'Emails') {
				/** @var Emails_Record_Model $recordModel */
				/** @var int|string $parentId vtiger_modtracker_basic.crmid */
				$parentId = $this->parent->get('crmid');
				return $recordModel->getDetailViewUrl($parentId);
			}
			return $recordModel->getDetailViewUrl();
		} catch (Exception $e) {
			return false;
		}
	}

}
