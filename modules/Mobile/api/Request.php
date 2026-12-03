<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
class Mobile_API_Request {
	/** @var array<mixed>|null */
	private $valuemap;
	/** @var array<mixed> */
	private $rawvaluemap;
	/** @var array<string, string> */
	private $defaultmap = array();
	
	/**
	 * @param array<mixed>|null $values
	 * @param array<mixed> $rawvalues
	 */
	function __construct($values = array(), $rawvalues = array()) {
		$this->valuemap = $values;
		$this->rawvaluemap = $rawvalues;
	}

	/**
	 * @param string $key
	 * @param mixed $defvalue
	 * @param bool $purify
	 * @return mixed
	 */
	function get($key, $defvalue = '', $purify=true) {
		if(isset($this->valuemap[$key])) {
			return $purify ? vtlib_purify($this->valuemap[$key]) : $this->valuemap[$key];
		}
		if($defvalue === '' && isset($this->defaultmap[$key])) {
			$defvalue = $this->defaultmap[$key];
		}
		return $defvalue;
	}
	
	/**
	 * @param string $key
	 * @return bool
	 */
	function has($key) {
		return isset($this->valuemap[$key]);
	}
	
	/**
	 * @param string $key
	 * @param mixed $defvalue
	 * @return mixed
	 */
	function getRaw($key, $defvalue = '') {
		if (isset($this->rawvaluemap[$key])) {
			return $this->rawvaluemap[$key];
		}
		return $this->get($key, $defvalue);
	}
	
	/**
	 * @param string $key
	 * @param mixed $newvalue
	 * @return void
	 */
	function set($key, $newvalue) {
		$this->valuemap[$key]= $newvalue;
	}
	
	/**
	 * @param string $key
	 * @param string $defvalue
	 * @return void
	 */
	function setDefault($key, $defvalue) {
		$this->defaultmap[$key] = $defvalue;
	}
	
	/**
	 * @return mixed
	 */
	function getOperation() {
		return $this->get('_operation');
	}
	
	/**
	 * @return mixed
	 */
	function getSession() {
		return $this->get('_session');
	}
	
	/**
	 * @param string $key
	 * @param bool $skipEmtpy
	 * @return mixed
	 */
	function getForSql($key, $skipEmtpy=true) {
		return Vtiger_Util_Helper::validateStringForSql($this->get($key), $skipEmtpy);
	}
}