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
 * Settings Module Model Class
 */
class Settings_Vtiger_Module_Model extends Vtiger_Base_Model {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var array<int|string, Vtiger_Base_Model>|null */
	public $listFieldModels;
	/** @var int|string|null */
	public $max_sequence;

	/** @var string */
	var $baseTable = 'vtiger_settings_field';
	/** @var string */
	var $baseIndex = 'fieldid';
	/** @var array<int|string, string> 列名 => ラベル（Settings_Vtiger_CompanyDetails_Model は列名の一覧） */
	var $listFields = array('name' => 'Name', 'description' => 'Description');
	/** @var list<string> */
	var $nameFields = array('name');
	/** @var string */
	var $name = 'Vtiger';

	/**
	 * @param bool $includeParentIfExists
	 * @return string
	 */
	public function getName($includeParentIfExists = false) {
		if($includeParentIfExists) {
			return  $this->getParentName() .':'. $this->name;
		}
		return $this->name;
	}

	/**
	 * @return string
	 */
	public function getParentName() {
		return 'Settings';
	}

	/**
	 * @return string
	 */
	public function getBaseTable() {
		return $this->baseTable;
	}

	/**
	 * @return string
	 */
	public function getBaseIndex() {
		return $this->baseIndex;
	}

	/**
	 * @param array<string, string> $fieldNames 列名 => ラベル
	 * @return $this
	 */
	public function setListFields($fieldNames) {
		$this->listFields = $fieldNames;
		return $this;
	}

	/**
	 * @return array<int|string, Vtiger_Base_Model>
	 */
	public function getListFields() {
		if(!$this->listFieldModels) {
			$fields = $this->listFields;
			$fieldObjects = array();
			foreach($fields as $fieldName => $fieldLabel) {
				$fieldObjects[$fieldName] = new Vtiger_Base_Model(array('name' => $fieldName, 'label' => $fieldLabel));
			}
			$this->listFieldModels = $fieldObjects;
		}
		return $this->listFieldModels;
	}

	/**
	 * Function to get name fields of this module
	 * @return list<string> list field names
	 */
	public function getNameFields() {
		return $this->nameFields;
	}

	/**
	 * Function to get field using field name
	 * @param string $fieldName
	 * @return mixed
	 */
	public function getField($fieldName) {
		return new Vtiger_Base_Model(array('name' => $fieldName, 'label' => $fieldName));
	}

	/**
	 * @return bool
	 */
	public function hasCreatePermissions() {
		return true;
	}

	/**
	 * Function to get all the Settings menus
	 * @return array<int|string, Settings_Vtiger_Menu_Model> - List of Settings_Vtiger_Menu_Model instances
	 */
	public function getMenus() {
		return Settings_Vtiger_Menu_Model::getAll();
	}

	/**
	 * Function to get all the Settings menu items for the given menu
	 * @param string|false $menu メニュー（ブロック）のラベル
	 * @return array<int|string, Settings_Vtiger_MenuItem_Model> - List of Settings_Vtiger_MenuItem_Model instances
	 */
	public function getMenuItems($menu=false) {
		$menuModel = false;
		if($menu) {
			$menuModel = Settings_Vtiger_Menu_Model::getInstance($menu);
		}
		return Settings_Vtiger_MenuItem_Model::getAll($menuModel);
	}

	/**
	 * @return bool
	 */
	public function isPagingSupported(){
		return true;
	}

	/**
	 * Function to get the instance of Settings module model
	 * @return Settings_Vtiger_Module_Model instance
	 */
	public static function getInstance() {
            list($name) = func_get_args();
            if(empty($name)){
                $name='Settings:Vtiger';
            }
            $modelClassName = Vtiger_Loader::getComponentClassName('Model', 'Module', $name);
            /** @var Settings_Vtiger_Module_Model $instance Settings:<モジュール> の Module モデル（無ければ Settings_Vtiger_Module_Model） */
            $instance = new $modelClassName();
            return $instance;
	}

	/**
	 * Function to get Index view Url
	 * @return string URL
	 */
	public function getIndexViewUrl() {
		return 'index.php?module='.$this->getName().'&parent='.$this->getParentName().'&view=Index';
	}

	/**
	 * Function to get supported utility actions for a module
	 * @return list<string>
	 */
	function getUtilityActionsNames() {
		return array();
	}

	/** 
	 * Fucntion to get the settings menu item for vtiger7
	 * @return array<string, Settings_Vtiger_MenuItem_Model> $settingsMenItems
	 */
	static function getSettingsMenuItem() {
		$settingsModel = Settings_Vtiger_Module_Model::getInstance();
		$menuModels = $settingsModel->getMenus();

		//Specific change for Vtiger7
		$settingsMenItems = array();
		foreach($menuModels as $menuModel) {
			$menuItems = $menuModel->getMenuItems();
			foreach($menuItems as $menuItem) {
				/** @var string $menuItemName vtiger_settings_field.name */
				$menuItemName = $menuItem->get('name');
				$settingsMenItems[$menuItemName] = $menuItem;
			}
		}

		return $settingsMenItems;
	}

	/**
	 * @param Vtiger_Request $request
	 * @return array<string, string|null>|null
	 */
	static function getActiveBlockName($request) {
		$finalResult = array();
		$view = $request->get('view');
		$moduleName = $request->getModule();
		$qualifiedModuleName = $request->getModule(false);

		$arrayParams = array();
		$whereCondition = '';
		$whereCondition .= "linkto LIKE ?  ";
        $arrayParams[] = "%$moduleName%";
 		if ($moduleName != 'LanguageEditor') {
 			$whereCondition .= "AND (linkto LIKE '%parent=Settings%' OR linkto LIKE '%parenttab=Settings%')";
 		}

		$db = PearDatabase::getInstance();
		$query = "SELECT vtiger_settings_blocks.label AS blockname, vtiger_settings_field.name AS menu FROM vtiger_settings_blocks
					INNER JOIN vtiger_settings_field ON vtiger_settings_field.blockid=vtiger_settings_blocks.blockid
					WHERE $whereCondition";
		$result = $db->pquery($query, $arrayParams);
		$numOfRows = $db->num_rows($result);
		if ($numOfRows == 1) {
			$finalResult = array(	'block' => $db->query_result($result, 0, 'blockname'),
									'menu'	=> $db->query_result($result, 0, 'menu'));
		} elseif ($numOfRows > 1) {
            $query = "$query AND linkto LIKE ? ";
            $arrayParams[] = "%view=$view%";
			$result = $db->pquery($query, $arrayParams);
			$numOfRows = $db->num_rows($result);
			if ($numOfRows == 1) {
				$finalResult = array(	'block' => $db->query_result($result, 0, 'blockname'),
										'menu'	=> $db->query_result($result, 0, 'menu'));
			}
		}

		if (!$finalResult) {
			if ($moduleName === 'Users') {
				$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
			} else {
				$moduleModel = Settings_Vtiger_Module_Model::getInstance($qualifiedModuleName);
			}
			$finalResult = $moduleModel->getSettingsActiveBlock($view);
		}
		
		$currentUserModel = Users_Record_Model::getCurrentUserModel();
		if($moduleName === 'Users' && $view == 'Calendar' && $request->get('record') != $currentUserModel->id) {
			$finalResult = array('block' => 'LBL_USER_MANAGEMENT', 'menu' => 'LBL_USERS');
		}

		return $finalResult;
	}

	/**
	 * @param string $viewName
	 * @return array<string, string>|null 該当する画面が無いときは null
	 */
	public function getSettingsActiveBlock($viewName) {
		$blocksList = array('OutgoingServerEdit' => array('block' => 'LBL_CONFIGURATION', 'menu' => 'LBL_MAIL_SERVER_SETTINGS'));
		return $blocksList[$viewName] ?? null;
	}

	/**
	 * @return string HTML
	 */
	public function getModuleIcon() {
		$moduleName = $this->getName();
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
		if ($moduleModel) {
			$moduleIcon = $moduleModel->getModuleIcon();
		} else {
			$lowerModuleName = strtolower($moduleName);
			$title = vtranslate($moduleName, $moduleName);
			$moduleIcon = "<i class='vicon-$lowerModuleName' title='$title'></i>";
		}
		return $moduleIcon;
	}

	/**
	 * @return array<string, array<string, string>>
	 */
	static function getSettingsMenuListForNonAdmin() {
		$currentUser = Users_Record_Model::getCurrentUserModel();
		$myTagSettingsUrl = $currentUser->getMyTagSettingsListUrl();

		$settingsMenuList = array('LBL_MY_PREFERENCES'	=> array('My Preferences'	=> '',
																 'Calendar Settings'=> '',
																 'LBL_MY_TAGS'		=> $myTagSettingsUrl),
									'LBL_EXTENSIONS'	=> array('LBL_GOOGLE'		=> 'index.php?module=Contacts&parent=Settings&view=Extension&extensionModule=Google&extensionView=Index&mode=settings')
								);
		if(!vtlib_isModuleActive('Google')) {
			unset($settingsMenuList['LBL_EXTENSIONS']['LBL_GOOGLE']);
		}

		return $settingsMenuList;
	}
}
