<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
include_once dirname(__FILE__) . '/../../../include/Zend/Json.php';

class Mobile_API_Response {
	/** @var array{code: int|string, message: string}|null */
	private $error = NULL;
	/** @var mixed */
	private $result = NULL;
	
	/**
	 * @param int|string $code
	 * @param string $message
	 * @return void
	 */
	function setError($code, $message) {
		$error = array('code' => $code, 'message' => $message);
		$this->error = $error;
	}
	
	/**
	 * @return array{code: int|string, message: string}|null
	 */
	function getError() {
		return $this->error;
	}
	
	/**
	 * @return bool
	 */
	function hasError() {
		return !is_null($this->error);
	}
	
	/**
	 * @param mixed $result
	 * @return void
	 */
	function setResult($result) {
		$this->result = $result;
	}
	
	/**
	 * @return mixed
	 */
	function getResult() {
		return $this->result;
	}
	
	/**
	 * @param string $key
	 * @param mixed $value
	 * @return void
	 */
	function addToResult($key, $value) {
		// 結果が未設定のときは配列として作る
		$result = is_array($this->result) ? $this->result : array();
		$result[$key] = $value;
		$this->result = $result;
	}
	
	/**
	 * @return array{success: bool, error?: array{code: int|string, message: string}|null, result?: mixed}
	 */
	function prepareResponse() {
		$response = array();
		if($this->result === NULL) {
			$response['success'] = false;
			$response['error'] = $this->error;
		} else {
			$response['success'] = true;
			$response['result'] = $this->result;
		}
		return $response;
	}
	
	/**
	 * @return string
	 */
	function emitJSON() {
		return Zend_Json::encode($this->prepareResponse());
	}
	
	/**
	 * @return mixed
	 */
	function emitHTML() {
		if($this->result === NULL) return var_export($this->error, true);
		return $this->result;
	}
	
}