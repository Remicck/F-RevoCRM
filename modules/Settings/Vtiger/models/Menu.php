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
 * Settings Menu Model Class
 */
class Settings_Vtiger_Menu_Model extends Vtiger_Base_Model {

	/** @var string */
	protected static $menusTable = 'vtiger_settings_blocks';
	/** @var string */
	protected static $menuId = 'blockid';

	/**
	 * Function to get the Id of the Menu Model
	 * @return int|string - Menu Id
	 */
	public function getId() {
		/** @var int|string $id vtiger_settings_blocks.blockid */
		$id = $this->get(self::$menuId);
		return $id;
	}

	/**
	 * Function to get the menu label
	 * @return string - Menu Label
	 */
	public function getLabel() {
		/** @var string $label vtiger_settings_blocks.label */
		$label = $this->get('label');
		return $label;
	}

	/**
	 * Function to get the url to list the items of the Menu
	 * @return string - List url
	 */
	public function getListUrl() {
		return 'index.php?module=Vtiger&parent=Settings&view=ListMenu&block='.$this->getId();
	}

	/**
	 * Function to get all the menu items of the current menu
	 * @return array<int|string, Settings_Vtiger_MenuItem_Model> - List of Settings_Vtiger_MenuItem_Model instances
	 */
	public function getItems() {
		return Settings_Vtiger_MenuItem_Model::getAll($this);
	}

	/**
	 * Static function to get the list of all the Settings Menus
	 * @return array<int|string, Settings_Vtiger_Menu_Model> - List of Settings_Vtiger_Menu_Model instances
	 */
	public static function getAll() {
		$db = PearDatabase::getInstance();
		$result = $db->pquery('SELECT * FROM '.self::$menusTable.' ORDER BY sequence', array());
		$noOfMenus = $db->num_rows($result);

		$menuModels = array();
		for($i=0; $i<$noOfMenus; ++$i) {
			$blockId = $db->query_result($result, $i, self::$menuId);
			/** @var array<int|string, string|null> $rowData $i は num_rows 未満なので行は必ずある */
			$rowData = $db->query_result_rowdata($result, $i);
			$menuModels[$blockId] = Settings_Vtiger_Menu_Model::getInstanceFromArray($rowData);
		}
		return $menuModels;
	}

	/**
	 * Static Function to get the instance of Settings Menu model with the given value map array
	 * @param array<int|string, mixed> $valueMap
	 * @return Settings_Vtiger_Menu_Model instance
	 */
	public static function getInstanceFromArray($valueMap) {
		return new self($valueMap);
	}

	/**
	 * Static Function to get the instance of Settings Menu model for given menu id
	 * @param int|string|null $id - Menu Id
	 * @return Settings_Vtiger_Menu_Model|false instance
	 */
	public static function getInstanceById($id) {
		$db = PearDatabase::getInstance();

		$sql = 'SELECT * FROM '.self::$menusTable. ' WHERE ' .self::$menuId. ' = ?';
		$params = array($id);

		$result = $db->pquery($sql, $params);

		if($db->num_rows($result) > 0) {
			/** @var array<int|string, string|null> $rowData num_rows > 0 なので行は必ずある */
			$rowData = $db->query_result_rowdata($result, 0);
			return Settings_Vtiger_Menu_Model::getInstanceFromArray($rowData);
		}
		return false;
	}

	/**
	 * Static Function to get the instance of Settings Menu model for the given menu name
	 * @param string $name - Menu Name
	 * @return Settings_Vtiger_Menu_Model|false instance
	 */
	public static function getInstance($name) {
		$db = PearDatabase::getInstance();

		$sql = 'SELECT * FROM '.self::$menusTable. ' WHERE label = ?';
		$params = array($name);

		$result = $db->pquery($sql, $params);

		if($db->num_rows($result) > 0) {
			/** @var array<int|string, string|null> $rowData num_rows > 0 なので行は必ずある */
			$rowData = $db->query_result_rowdata($result, 0);
			return Settings_Vtiger_Menu_Model::getInstanceFromArray($rowData);
		}
		return false;
	}

	/**
	 * Function returns menu items for the current menu
	 * @return array<int|string, Settings_Vtiger_MenuItem_Model>
	 */
	public function getMenuItems() {
		return Settings_Vtiger_MenuItem_Model::getAll($this);
	}

}