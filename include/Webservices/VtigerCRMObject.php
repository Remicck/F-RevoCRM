<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class VtigerCRMObject{
	
	/** @var string */
	private $moduleName ;
	/** @var int|string|null */
	private $moduleId ;
	/** @var CRMEntity */
	private $instance ;
	/**
	 * @param string|int|null $moduleCredential module name, or tabid when $isId is true
	 * @param bool $isId
	 */
	function __construct($moduleCredential, $isId=false)
	{
		
		if($isId){
			$this->moduleId = $moduleCredential;
			$this->moduleName = $this->getObjectTypeName($this->moduleId);
		}else{
			// $isId が false のときはモジュール名を受け取る
			$this->moduleName = (string)$moduleCredential;
			$this->moduleId = $this->getObjectTypeId($this->moduleName);
		}
		$this->instance = $this->getModuleClassInstance($this->moduleName);
	}
	/**
	 * @param int|string $moduleCredential
	 * @param bool $isId
	 * @return void
	 */
	function VtigerCRMObject($moduleCredential, $isId=false){
		// PHP4-style constructor.
		// This will NOT be invoked, unless a sub-class that extends `foo` calls it.
		// In that case, call the new-style constructor to keep compatibility.
		self::__construct($moduleCredential, $isId);
	}
	
	/**
	 * @return string
	 */
	public function getModuleName(){
		return $this->moduleName;
	}
	
	/**
	 * @return int|string|null
	 */
	public function getModuleId(){
		return $this->moduleId;
	}
	
	/**
	 * @return CRMEntity
	 */
	public function getInstance(){
		if($this->instance == null){
			$this->instance = $this->getModuleClassInstance($this->moduleName);
		}
		return $this->instance;
	}
	
	/**
	 * @return int|string|null
	 */
	public function getObjectId(){
		if($this->instance==null){
			$this->getInstance();
		}
		return $this->instance->id;
	}
	
	/**
	 * @param string $id
	 * @return void
	 */
	public function setObjectId($id){
		if($this->instance==null){
			$this->getInstance();
		}
		$this->instance->id = $id;
	}
	
	/**
	 * @param string $objectName
	 * @return string|null
	 */
	private function getObjectTypeId($objectName){
		
		// Use getTabid API
		$tid = getTabid($objectName);

		if($tid === false) {
			global $adb;
		
			$sql = "select * from vtiger_tab where name=?;";
			$params = array($objectName);
			$result = $adb->pquery($sql, $params);
			$data1 = $adb->fetchByAssoc($result,1,false);
		
			$tid = $data1["tabid"];
		}
		// END
		
		return $tid;
		
	}
	
	/**
	 * @param string $moduleName
	 * @return CRMEntity
	 */
	private function getModuleClassInstance($moduleName){
		return CRMEntity::getInstance($moduleName);
	}
	
	/**
	 * @param int|string|null $moduleId
	 * @return string|null
	 */
	private function getObjectTypeName($moduleId){
		
		return getTabModuleName($moduleId);
		
	}
	
	/**
	 * @return string
	 */
	private function getTabName(){
		if($this->moduleName == 'Events'){
			return 'Calendar';
		}
		return $this->moduleName;
	}
	
	/**
	 * @param int|string|null $id null（getObjectId() でレコードが無い）ときは retrieve_entity_info() がレコードが無い例外を投げる
	 * @return bool
	 */
	public function read($id){
		global $adb;
		
		$error = false;
		$adb->startTransaction();
		$this->instance->retrieve_entity_info($id,$this->getTabName());
		$error = $adb->hasFailedTransaction();
		$adb->completeTransaction();
		return !$error;
	}
	
	/**
	 * @param array<string, mixed> $element
	 * @return bool
	 */
	public function create($element){
		global $adb;
		
		$error = false;
		foreach($element as $k=>$v){
			$this->instance->column_fields[$k] = $v;
		}
		
		$adb->startTransaction();
		$this->instance->Save($this->getTabName());
		$error = $adb->hasFailedTransaction();
		$adb->completeTransaction();
		return !$error;
	}
	
	/**
	 * @param array<string, mixed> $element
	 * @return bool
	 */
	public function update($element){
		
		global $adb;
		$error = false;
		$error = $this->read($this->getObjectId());
		if ($error == false) {
			return $error;
		}

		foreach($element as $k=>$v){
			$this->instance->column_fields[$k] = $v;
		}
		
		$adb->startTransaction();
		$this->instance->mode = "edit";
		$this->instance->Save($this->getTabName());
		$error = $adb->hasFailedTransaction();
		$adb->completeTransaction();
		return !$error;
	}
	
	/**
	 * @param array<string, mixed> $element
	 * @return bool
	 */
	public function revise($element){
		global $adb;
		$error = false;

		$error = $this->read($this->getObjectId());
		if($error == false){
			return $error;
		}

		foreach($element as $k=>$v){
			$this->instance->column_fields[$k] = $v;
		}

		//added to fix the issue of utf8 characters
		foreach($this->instance->column_fields as $key=>$value){
			if (!is_array($value)) {
				if ($value !== null && !is_scalar($value)) {
					// decode_html() は値を文字列にしてから扱うため、文字列にできない値は処理しない
					throw new TypeError('The field value must be of type string, '.gettype($value).' given');
				}
				$value = decode_html($value === null ? null : (string)$value);
			}
			$this->instance->column_fields[$key] = $value;
		}

		$adb->startTransaction();
		$this->instance->mode = "edit";
		$this->instance->Save($this->getTabName());
		$error = $adb->hasFailedTransaction();
		$adb->completeTransaction();
		return !$error;
	}

	/**
	 * @param string $id
	 * @return bool
	 */
	public function delete($id){
		global $adb;
		$error = false;
		$adb->startTransaction();
		$returnid = null;
		DeleteEntity($this->getTabName(), $this->getTabName(), $this->instance, $id,$returnid);
		$error = $adb->hasFailedTransaction();
		$adb->completeTransaction();
		return !$error;
	}
	
	/**
	 * 読み込んだレコードの項目の値（CRMEntity::$column_fields。retrieve_entity_info() の後は TrackableObject）
	 * @return TrackableObject|array<string, mixed>
	 */
	public function getFields(){
		return $this->instance->column_fields;
	}
	
	/**
	 * @param int|string $id
	 * @return bool
	 */
	function exists($id){
		global $adb;
		
		$exists = false;
		$sql = "select * from vtiger_crmentity where crmid=? and deleted=0";
		$result = $adb->pquery($sql , array($id));
		if($result != null){
			if($adb->num_rows($result)>0){
				$exists = true;
			}
		}
		return $exists;
	}
	
	/**
	 * @param int|string $id
	 * @return mixed
	 */
	function getSEType($id){
		global $adb;
		
		$seType = null;
		$sql = "select * from vtiger_crmentity where crmid=? and deleted=0";
		$result = $adb->pquery($sql , array($id));
		if($result != null){
			if($adb->num_rows($result)>0){
				$seType = $adb->query_result($result,0,"setype");
			}
		}
		return $seType;
	}
	
}

?>
