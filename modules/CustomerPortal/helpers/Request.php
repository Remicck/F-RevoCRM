<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class CustomerPortal_API_Request {

	/** @var array<mixed> */
	private $valuemap;
	/** @var array<mixed> */
	private $rawvaluemap;
	/** @var array<string, mixed> */
	private $defaultmap = array();

	/**
	 * @param array<mixed> $values
	 * @param array<mixed> $rawvalues
	 */
	function __construct($values = array(), $rawvalues = array()) {
		$this->valuemap = $values;
		$this->rawvaluemap = $rawvalues;
	}

	/**
	 * @param bool $purify
	 * @param string $key
	 * @param mixed $defvalue
	 * @return mixed
	 */
	function get($key, $defvalue = '', $purify = true) {
		if (isset($this->valuemap[$key])) {
			return $purify ? vtlib_purify($this->valuemap[$key]) : $this->valuemap[$key];
		}
		if ($defvalue === '' && isset($this->defaultmap[$key])) {
			$defvalue = $this->defaultmap[$key];
		}
		return $defvalue;
	}

	/**
	 * 文字列で送られる値を取り出す。配列など文字列でない値が来たときは処理しない
	 * @param string $key
	 * @param string $defvalue
	 * @return string
	 */
	function getString($key, $defvalue = '') {
		$value = $this->get($key, $defvalue);
		if (!is_string($value)) {
			throw new Exception("Invalid value for ".$key, 1412);
		}
		return $value;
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
		$this->valuemap[$key] = $newvalue;
	}

	/**
	 * @param string $key
	 * @param mixed $defvalue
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
	function getLanguage() {
		return $this->get('language');
	}

}
