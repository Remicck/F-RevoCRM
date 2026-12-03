<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/
class WSAPP_BaseModel {

	/** @var array<string, mixed> */
	protected $data;

	/**
	 * @param array<string, mixed> $values
	 */
	function  __construct($values = array()) {
		$this->data = $values;
	}

	/**
	 * @return array<string, mixed>
	 */
	public function getData(){
		return $this->data;
	}

	/**
	 * @param array<string, mixed> $values
	 * @return $this
	 */
	public function setData($values){
		$this->data = $values;
		return $this;
	}

	/**
	 * @param string $key
	 * @param mixed $value
	 * @return $this
	 */
	public function set($key,$value){
		$this->data[$key] = $value;
		return $this;
	}

	/**
	 * @param string $key
	 * @return mixed
	 */
	public function get($key){
		return $this->data[$key];
	}

	/**
	 * @param string $key
	 * @return bool
	 */
	public function has($key) {
		return array_key_exists($key, $this->data);
	}

	/**
	 * Function to check if the key is empty.
	 * @param string $key
	 * @return bool
	 */
	public function isEmpty($key) {
		return (!isset($this->data[$key]) || empty($this->data[$key]));
	}

}

?>
