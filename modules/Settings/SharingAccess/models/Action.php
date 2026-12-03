<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

/**
 * Sharing Access Action Model Class
 */
class Settings_SharingAccess_Action_Model extends Vtiger_Base_Model {

	/** @var list<string> */
	static $nonConfigurableActions = array('Hide Details', 'Hide Details and Add Events', 'Show Details', 'Show Details and Add Events');

	/**
	 * @return string|null vtiger_org_share_action_mapping.share_action_id
	 */
	public function getId() {
		/** @var string|null $id */
		$id = $this->get('share_action_id');
		return $id;
	}

	/**
	 * @return string|null
	 */
	public function getName() {
		/** @var string|null $name */
		$name = $this->get('share_action_name');
		return $name;
	}

	/**
	 * @return bool
	 */
	public function isUtilityTool() {
		return false;
	}

	/**
	 * @param Vtiger_Module_Model $module
	 * @return bool
	 */
	public function isModuleEnabled($module) {
		$db = PearDatabase::getInstance();
		$tabId = $module->getId();

		$sql = 'SELECT 1 FROM vtiger_org_share_action2tab WHERE tabid = ? AND share_action_id = ?';
		$params = array($tabId, $this->getId());
		$result = $db->pquery($sql, $params);
		if($result && $db->num_rows($result) > 0) {
			return true;
		}
		return false;
	}

	/**
	 * @param ADORecordSet|ADORecordSet_empty|false $result
	 * @param int $rowNo
	 * @return Settings_SharingAccess_Action_Model
	 */
	public static function getInstanceFromQResult($result, $rowNo=0) {
		$db = PearDatabase::getInstance();
		/** @var array<int|string, string|null> $row 呼び出し元は num_rows 未満の行番号を渡す */
		$row = $db->query_result_rowdata($result, $rowNo);
		$actionModel = new Settings_SharingAccess_Action_Model();
		return $actionModel->setData($row);
	}

	/**
	 * @param int|string $value アクション ID または名前
	 * @return Settings_SharingAccess_Action_Model|null
	 */
	public static function getInstance($value) {
		$db = PearDatabase::getInstance();

		if(Vtiger_Utils::isNumber($value)) {
			$sql = 'SELECT * FROM vtiger_org_share_action_mapping WHERE share_action_id = ?';
		} else {
			$sql = 'SELECT * FROM vtiger_org_share_action_mapping WHERE share_action_name = ?';
		}
		$params = array($value);
		$result = $db->pquery($sql, $params);
		if($db->num_rows($result) > 0) {
			return self::getInstanceFromQResult($result);
		}
		return null;
	}

	/**
	 * @param bool $configurable
	 * @return list<Settings_SharingAccess_Action_Model>
	 */
	public static function getAll($configurable=true) {
		$db = PearDatabase::getInstance();

		$sql = 'SELECT * FROM vtiger_org_share_action_mapping';
		$params = array();
		if($configurable) {
			$sql .= ' WHERE share_action_name NOT IN ('. generateQuestionMarks(self::$nonConfigurableActions) .')';
			array_push($params, self::$nonConfigurableActions);
		}
		$result = $db->pquery($sql, $params);
		$noOfRows = $db->num_rows($result);
		$actionModels = array();
		for($i=0; $i<$noOfRows; ++$i) {
			$actionModels[] = self::getInstanceFromQResult($result, $i);
		}
		return $actionModels;
	}
}