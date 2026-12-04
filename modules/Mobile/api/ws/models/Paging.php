<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
class Mobile_WS_PagingModel {
	
	/** @var int|float */
	var $_start;
	/** @var int */
	var $_limit;
	/** @var int|float|numeric-string */
	var $_page;
	
	function __construct() {
		/** @var int $limit */
		$limit = Mobile::config('API_RECORD_FETCH_LIMIT', 20);
		$this->_limit = $limit;
	}
	
	/**
	 * @return int|float
	 */
	function start() {
		return $this->_start;
	}
	
	/**
	 * @return int
	 */
	function limit() {
		return $this->_limit;
	}
	
	/**
	 * @return float|int
	 */
	function currentCount() {
		return ($this->current() * $this->limit());
	}
	
	/**
	 * @return int|float|numeric-string
	 */
	function current() {
		return $this->_page;
	}
	
	/**
	 * @return float|int
	 */
	function next() {
		return ($this->current()+1);
	}
	
	/**
	 * @return float|int
	 */
	function previous() {
		return ($this->current() < 1? 0 : ($this->current()-1));
	}
	
	/**
	 * @param int $countOnPage
	 * @return bool
	 */
	function hasNext($countOnPage) {
		return ($countOnPage >= $this->limit());
	}
	
	/**
	 * @return bool
	 */
	function hasPrevious() {
		return ($this->start() != 0);
	}
	
	/**
	 * @param mixed $page リクエストの値（数値でなければ先頭ページ）
	 * @return void
	 */
	function initStart($page) {
		
		// 数値でないページ番号は先頭ページとして扱う
		if(empty($page) || !is_numeric($page)) $page = 0;
		$this->_page = $page;		
		
		if($page < 1) $this->_start = 0;
		else $this->_start = ($page * $this->_limit);
	}
	
	/**
	 * @param int $limit
	 * @return void
	 */
	function setLimit($limit) {
		$this->_limit = $limit;
	}
	
	/**
	 * @param mixed $start リクエストの値（数値でなければ先頭ページ）
	 * @return Mobile_WS_PagingModel
	 */
	static function modelWithPageStart($start) {
		$instance = new self();
		$instance->initStart($start);
		return $instance;
	}
}
?>