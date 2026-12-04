<?php
/*********************************************************************************
** The contents of this file are subject to the vtiger CRM Public License Version 1.0
* ("License"); You may not use this file except in compliance with the License
* The Original Code is:  vtiger CRM Open Source
* The Initial Developer of the Original Code is vtiger.
* Portions created by vtiger are Copyright (C) vtiger.
* All Rights Reserved.
*
********************************************************************************/

require_once('include/logging.php');
require_once('include/ListView/ListViewSession.php');

/**initializes Related ListViewSession
 * Portions created by vtigerCRM are Copyright (C) vtigerCRM.
 * All Rights Reserved.
 */
class RelatedListViewSession {

	/** @var string|null */
	var $module = null;
	/** @var int|null */
	var $start = null;
	/** @var null 使っていない */
	var $sorder = null;
	/** @var null 使っていない */
	var $sortby = null;
	/** @var null 使っていない */
	var $page_view = null;
	
	function __construct()
    {
        global $log,$currentModule;
		$log->debug("Entering RelatedListViewSession() method ...");

		$this->module = $currentModule;
		$this->start =1;
    }
	/**
	 * @return void
	 */
	function RelatedListViewSession() {
		// PHP4-style constructor.
        // This will NOT be invoked, unless a sub-class that extends `foo` calls it.
        // In that case, call the new-style constructor to keep compatibility.
        self::__construct();
	}

	/**
	 * @param int|string $relationId
	 * @param mixed $header
	 * @return void
	 */
	public static function addRelatedModuleToSession($relationId, $header) {
		global $currentModule;
		$_SESSION['relatedlist'][$currentModule][$relationId] = $header;
		$start = RelatedListViewSession::getRequestStartPage();
		RelatedListViewSession::saveRelatedModuleStartPage($relationId, $start);
	}

	/**
	 * @param int|string $relationId
	 * @param mixed $header 使っていない
	 * @return void
	 */
	public static function removeRelatedModuleFromSession($relationId, $header) {
		global $currentModule;

		unset($_SESSION['relatedlist'][$currentModule][$relationId]);
	}

	/**
	 * @return list<mixed>
	 */
	public static function getRelatedModulesFromSession() {
		global $currentModule;

		$allRelatedModuleList = isPresentRelatedLists($currentModule);
		$moduleList = array();
		if(is_array($_SESSION['relatedlist'][$currentModule])){
			foreach ($allRelatedModuleList as $relationId=>$label) {
				if(array_key_exists($relationId, $_SESSION['relatedlist'][$currentModule])){
					$moduleList[] = $_SESSION['relatedlist'][$currentModule][$relationId];
				}
			}
		}
		return $moduleList;
	}

	/**
	 * @param float $start
	 * @param int|string $relationId
	 * @return void
	 */
	public static function saveRelatedModuleStartPage($relationId, $start) {
		global $currentModule;

		$_SESSION['rlvs'][$currentModule][$relationId]['start'] = $start;
	}

	/**
	 * @param int|string $relationId
	 * @return mixed セッションに保存した開始ページ（無ければ 1）
	 */
	public static function getCurrentPage($relationId) {
		global $currentModule;

		// セッションに保存した開始ページ（$_SESSION['rlvs'][モジュール名][関連 ID]['start']）があれば使う
		$relatedListState = $_SESSION['rlvs'] ?? null;
		$moduleState = is_array($relatedListState) ? ($relatedListState[$currentModule] ?? null) : null;
		$relationState = is_array($moduleState) ? ($moduleState[$relationId] ?? null) : null;
		if(is_array($relationState) && !empty($relationState['start'])){
			return $relationState['start'];
		}
		return 1;
	}

	/**
	 * @return float
	 */
	public static function getRequestStartPage(){
		$start = $_REQUEST['start'];
		if(!is_numeric($start)){
			$start = 1;
		}
		if($start < 1){
			$start = 1;
		}
		$start = ceil((float) $start);
		return $start;
	}

	/**
	 * @param string $query
	 * @param int|string $relationId
	 * @return mixed
	 */
	public static function getRequestCurrentPage($relationId, $query) {
		global $list_max_entries_per_page, $adb;

		$start = 1;
		if(!empty($_REQUEST['start'])){
			$start = $_REQUEST['start'];
			if($start == 'last'){
				$count_result = $adb->query( Vtiger_Functions::mkCountQuery( $query));
				$noofrows = $adb->query_result($count_result,0,"count");
				if($noofrows > 0){
					$start = ceil($noofrows/$list_max_entries_per_page);
				}
			}
			if(!is_numeric($start)){
				$start = 1;
			}elseif($start < 1){
				$start = 1;
			}
			$start = ceil((float) $start);
		}else {
			$start = RelatedListViewSession::getCurrentPage($relationId);
		}
		return $start;
	}

}
?>