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
 * Roles Record Model Class
 */
abstract class Settings_Vtiger_Record_Model extends Vtiger_Base_Model {

	/**
	 * @return mixed 子クラスごとに異なる
	 */
	abstract function getId();
	/**
	 * @return mixed 子クラスごとに異なる
	 */
	abstract function getName();

    /**
	 * Function to get the instance of Settings module model
	 * @return Settings_Vtiger_Record_Model instance
	 */
	 public static function getInstance() {
                /** @var string|null $name 第 1 引数（省略時は Settings:Vtiger） */
                list($name) = func_get_args() + array(null);
                if(empty($name)){
                    $name='Settings:Vtiger';
                }
		$modelClassName  = Vtiger_Loader::getComponentClassName('Model', 'Record', $name);
		/** @var Settings_Vtiger_Record_Model $instance */
		$instance = new $modelClassName();
		 return $instance;
	 }
    
    
	/**
	 * 一覧の各行に出すリンク。子クラスが上書きする（このクラスでは空）
	 * @return list<Vtiger_Link_Model>
	 */
	public function getRecordLinks() {
		// 元は空の配列を foreach してリンクに変換していた（何も足されない）
		return array();
	}
	
	/**
	 * @param string $key
	 * @return mixed
	 */
	public function getDisplayValue($key) {
		return $this->get($key);
	}
}
