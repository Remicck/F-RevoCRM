<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
include_once 'include/Webservices/Query.php';
include_once dirname(__FILE__) . '/Filter.php';

class Mobile_WS_SearchFilterModel extends Mobile_WS_FilterModel {
	
	/** @var array<int|string, mixed>|false */
	protected $criterias;
	
	/**
	 * @param string $moduleName
	 */
	function __construct($moduleName) {
		$this->moduleName = $moduleName;
	}
	
	/**
	 * @return bool
	 */
	function query() {
		return false;
	}
	
	/**
	 * @return bool
	 */
	function queryParameters() {
		return false;
	}
	
	/**
	 * @param array<int|string, mixed>|false $criterias
	 * @return void
	 */
	function setCriterias($criterias) {
		$this->criterias = $criterias;
	}
	
	/**
	 * @param list<string> $fieldnames
	 * @param Mobile_WS_PagingModel|false $pagingModel
	 * @return list<array<string, mixed>>|string
	 */
	function execute($fieldnames, $pagingModel = false) {
		
		$selectClause = sprintf("SELECT %s", implode(',', $fieldnames));
		$fromClause = sprintf("FROM %s", $this->moduleName);
		$whereClause = "";
		$orderClause = "";
		$groupClause = "";
		$limitClause = $pagingModel? " LIMIT {$pagingModel->currentCount()},{$pagingModel->limit()}" : "" ;
		
		if (!empty($this->criterias)) {
			$_sortCriteria = $this->criterias['_sort'] ?? null;
			// 並び順の指定は文字列
			if(!empty($_sortCriteria) && is_string($_sortCriteria)) {
				$orderClause = $_sortCriteria;
			}
		}
		
		$query = sprintf("%s %s %s %s %s %s;", $selectClause, $fromClause, $whereClause, $orderClause, $groupClause, $limitClause);
		return vtws_query($query, $this->getUser()); 
	}
	
	/**
	 * @param string $moduleName
	 * @param array<int|string, mixed>|false $criterias
	 * @return Mobile_WS_SearchFilterModel
	 */
	static function modelWithCriterias($moduleName, $criterias = false) {
		$model = new Mobile_WS_SearchFilterModel($moduleName);
		$model->setCriterias($criterias);
		return $model;
	}
}