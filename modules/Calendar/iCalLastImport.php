<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/
require_once 'vtlib/Vtiger/Utils.php';

class iCalLastImport {

	/** @var string */
	var $tableName = 'vtiger_ical_import';
	/** @var list<string> */
	var $fields = array('id', 'userid', 'entitytype', 'crmid');
	/** @var array<string, int|string|null> 列名 => 値 */
	var $fieldData = array();
	
	function  __construct() {
	}

	/**
	 * @param int|string|null $userId ログイン中のユーザーの ID（Users_Record_Model::getId()）
	 * @return void
	 */
	function clearRecords($userId) {
		$adb = PearDatabase::getInstance();
		if(Vtiger_Utils::CheckTable($this->tableName)) {
			$adb->pquery('DELETE FROM '.$this->tableName .' WHERE userid = ?', array($userId));
		}
	}

	/**
	 * @param array<string, int|string|null> $data 列名 => 値（ID は Vtiger_Record_Model::getId() の値）
	 * @return void
	 */
	function setFields($data) {
		if(!empty($data)) {
			foreach($data as $name => $value) {
				$this->fieldData[$name] = $value;
			}
		}
	}

	/**
	 * @return void
	 */
	function save() {
		$adb = PearDatabase::getInstance();

		if(php7_count($this->fieldData) == 0) return;
		
		if(!Vtiger_Utils::CheckTable($this->tableName)) {
			Vtiger_Utils::CreateTable(
				$this->tableName,
				"(id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
					userid INT NOT NULL,
					entitytype VARCHAR(200) NOT NULL,
					crmid INT NOT NULL)",
				true);
		}

		$fieldNames = array_keys($this->fieldData);
		$fieldValues = array_values($this->fieldData);
		$adb->pquery('INSERT INTO '.$this->tableName.'('. implode(',',$fieldNames) .') VALUES ('. generateQuestionMarks($fieldValues) .')',
				array($fieldValues));
	}

	/**
	 * @param string $moduleName
	 * @param int|string|null $userId ログイン中のユーザーの ID（Users_Record_Model::getId()）
	 * @return mixed 取り消した件数（ADOdb の Affected_Rows() の値）。表が無ければ null
	 */
	function undo($moduleName, $userId) {
		$adb = PearDatabase::getInstance();
		if(Vtiger_Utils::CheckTable($this->tableName)) {
			$result = $adb->pquery('UPDATE vtiger_crmentity SET deleted=1 WHERE crmid IN
								(SELECT crmid FROM '.$this->tableName .' WHERE userid = ? AND entitytype = ?)',
						array($userId, $moduleName));
			CRMEntity::updateBasicInformation($moduleName);
			return $adb->getAffectedRowCount($result);
		}
		return null;
	}
}
?>
