<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Settings_Webforms_Module_Model extends Settings_Vtiger_Module_Model {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var array<string, Settings_Webforms_Block_Model>|null */
	public $blocks;
	/** @var array<string, Settings_Webforms_Field_Model>|null */
	public $fields;

	/** @var string */
	var $baseTable = 'vtiger_webforms';
	/** @var string */
	var $baseIndex = 'id';
	/** @var list<string> */
	var $nameFields = array('name');
	/** @var array<string, string> */
	var $listFields = array('name'=>'WebForm Name', 'targetmodule' => 'Module', 'publicid'=>'Public Id', 'returnurl' => 'Return Url', 'enabled' => 'Status');
	/** @var string */
	var $name = 'Webforms';
	/** @var int */
	var $allowedAllFilesSize = 52428800; //50MB

	/**
	 * @return array<string, string>
	 */
	public static function getSupportedModulesList() {
		$webformModules = array('Contacts', 'Accounts', 'Leads', 'Potentials', 'HelpDesk', 'Vendors');
		$sourceModule = array();
		foreach ($webformModules as $key => $moduleName) {
			$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
			$presenceValues = array(0,2);
			if($moduleModel && in_array($moduleModel->presence, $presenceValues)){
				$sourceModule[$moduleName] = vtranslate($moduleName, $moduleName);
			}
		}
		return $sourceModule;
	}

	/**
	 * Function to get Create view url
	 * @return string Url
	 */
	public function getCreateRecordUrl() {
		return "index.php?module=".$this->getName()."&parent=".$this->getParentName()."&view=Edit";
	}

	/**
	 * Function to get List view url
	 * @return string Url
	 */
	public function getListViewUrl() {
		return "index.php?module=".$this->getName()."&parent=".$this->getParentName()."&view=List";
	}

	/**
	 * Function to get list of Blocks
	 * @return array<string, Settings_Webforms_Block_Model> list of Block models <Settings_Webforms_Block_Model>
	 */
	public function getBlocks() {
		if(empty($this->blocks)) {
			$this->blocks =  Settings_Webforms_Block_Model::getAllForModule($this);
		}
		return $this->blocks;
	}

	/**
	 * Function to get list of fields
	 * @return array<string, Settings_Webforms_Field_Model> list of Field models <Settings_Webforms_Field_Model>
	 */
	public function getFields() {
		if (!$this->fields) {
			$fieldsList = array();
			$blocks = $this->getBlocks();
			foreach ($blocks as $blockModel) {
				$fieldsList = array_merge($fieldsList, $blockModel->getFields());
			}
			$this->fields = $fieldsList;
		}
		return $this->fields;
	}

	/**
	 * Function to get field using field name
	 * @param string $fieldName
	 * @return Settings_Webforms_Field_Model
	 */
	public function getField($fieldName) {
		$fields = $this->getFields();
		return $fields[$fieldName];
	}

	/**
	 * Function to delete record
	 * @param Settings_Webforms_Record_Model $recordModel
	 * @return bool true
	 */
	public function deleteRecord($recordModel) {
		$recordId = $recordModel->getId();
		$db = PearDatabase::getInstance();

		$db->pquery("DELETE from vtiger_webforms_field WHERE webformid = ?", array($recordId));
		$db->pquery("DELETE from vtiger_webforms WHERE id = ?", array($recordId));
		return true;
	}

	/**
	 * Function to get Module Header Links (for Vtiger7)
	 * @return list<array<string, string>>
	 */
	public function getModuleBasicLinks(){
	   $createPermission = Users_Privileges_Model::isPermitted($this->getName(), 'CreateView');
		$moduleName = $this->getName();
		$basicLinks = array();
		if($createPermission) {
		   $basicLinks[] = array(
			   'linktype' => 'BASIC',
			   'linklabel' => 'LBL_ADD_RECORD',
			   'linkurl' => $this->getCreateRecordUrl(),
			   'linkicon' => 'fa-plus'
		   );
		}
		 return $basicLinks;
	}

	/**
	 * @return bool
	 */
	function isStarredEnabled(){
		return false;
	}

	/**
	 * @return int
	 */
	public function allowedAllFilesSize() {
		return $this->allowedAllFilesSize;
	}
}
