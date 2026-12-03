<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Settings_PBXManager_Module_Model extends Settings_Vtiger_Module_Model{
    
    /**
	 * Function to get the module model
	 * @return Settings_PBXManager_Module_Model
	 */
    public static function getCleanInstance(){
        return new self;
    }
    
    /**
	 * Function to get the ListView Component Name
	 * @return string
	 */
    public function getDefaultViewName() {
		return 'Index';
	}
    
	/**
	 * Function to get the EditView Component Name
	 * @return string
	 */
	public function getEditViewName(){
		return 'Edit';
	}
    
    /**
	 * Function to get the Module Name
	 * @return string
	 */
    public function getModuleName(){
        return "PBXManager";
    }
    
     public function getParentName() {
        return parent::getParentName();
    }
    
    /**
     * @param bool $raw
     * @return string
     */
    public function getModule($raw=true) {
		$moduleName = Settings_PBXManager_Module_Model::getModuleName();
		if(!$raw) {
			$parentModule = Settings_PBXManager_Module_Model::getParentName();
			if(!empty($parentModule)) {
				$moduleName = $parentModule.':'.$moduleName;
			}
		}
		return $moduleName;
	}
    
    /**
     * @return Settings_Vtiger_MenuItem_Model|false
     */
    public function getMenuItem() {
        $menuItem = Settings_Vtiger_MenuItem_Model::getInstance('LBL_PBXMANAGER');
        return $menuItem;
    }
    
    /**
    * Function to get the url for default view of the module
    * @return string - url
    */
    public function getDefaultUrl() {
            return 'index.php?module='.$this->getModuleName().'&parent=Settings&view='.$this->getDefaultViewName();
    }

    /**
     * @return string
     */
    public function getDetailViewUrl() {
        return 'index.php?module='.$this->getModuleName().'&parent=Settings&view='.$this->getDefaultViewName().$this->getMenuItemUrlParams();
    }


   /**
    * Function to get the url for Edit view of the module
    * @return string - url
    */
    public function getEditViewUrl() {
            return 'index.php?module='.$this->getModuleName().'&parent=Settings&view='.$this->getEditViewName().$this->getMenuItemUrlParams();
    }

    /**
     * 設定メニューの項目（ブロック・項目 ID）を示す URL パラメータ
     * @return string
     */
    private function getMenuItemUrlParams() {
        $menuItem = $this->getMenuItem();
        if (!$menuItem) {
            return '&block=&fieldid=';
        }
        /** @var int|string|null $blockId vtiger_settings_field.blockid */
        $blockId = $menuItem->get('blockid');
        /** @var int|string|null $fieldId vtiger_settings_field.fieldid */
        $fieldId = $menuItem->get('fieldid');
        return '&block='.$blockId.'&fieldid='.$fieldId;
    }
    
}
