<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
include_once 'modules/CustomView/CustomView.php';

class Mobile_WS_FilterModel {
	
	/** @var int|string|null */
	var $filterid;
	/** @var string */
	var $moduleName;
	/** @var Users|false */
	var $user;
	/** @var CustomView */
	protected $customView;
	
	/**
	 * @param string $moduleName
	 */
	function __construct($moduleName) {
		$this->moduleName = $moduleName;
		$this->customView = new CustomView($moduleName);
	}
	
	/**
	 * @param Users|false $userInstance
	 * @return void
	 */
	function setUser($userInstance) {
		$this->user = $userInstance;
	}
	
	/**
	 * @return Users|false
	 */
	function getUser() {
		return $this->user;
	}
	
	/**
	 * サブクラス（Mobile_WS_SearchFilterModel）は false を返す
	 * @return string|false|null
	 */
	function query() {
		$listquery = getListQuery($this->moduleName);
		$query = $this->customView->getModifiedCvListQuery($this->filterid,$listquery,$this->moduleName);
		return $query;
	}
	
	/**
	 * @return bool
	 */
	function queryParameters() {
		return false;
	}
	
	/**
	 * @param string $moduleName
	 * @param int|string|null $filterid
	 * @return Mobile_WS_FilterModel
	 */
	static function modelWithId($moduleName, $filterid) {
		$model = new Mobile_WS_FilterModel($moduleName);
		$model->filterid = $filterid;
		return $model;
	}
	
}