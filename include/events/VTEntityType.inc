<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

require_once('include/events/SqlResultIterator.inc');

class VTEntityType{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var PearDatabase */
	public $adb;
	/** @var string */
	public $moduleName;
	/** @var string|null vtiger_tab.tabid */
	public $tabId;

	/**
	 * @param PearDatabase $adb
	 * @param string $setype
	 */
	function __construct($adb, $setype){
		$this->moduleName=$setype;
		require_once("modules/".$setype."/".$setype.".php"); 
		$result = $adb->pquery("select tabid from vtiger_tab where name=?", 
			array($setype));
		$tabId = $adb->query_result($result,0,"tabid");
		$this->tabId = $tabId;
		$this->adb = $adb;
	}
	
	/**
	 * @return string|null
	 */
	function getTabId(){
		return $this->tabId;
	}
	
	/**
	 * @return string
	 */
	function getModuleName(){
		return $this->moduleName;
	}

	/**
	 * @return list<string>
	 */
	function getFieldNames(){
		$adb = $this->adb;
		$arr = array();
		$result = $adb->pquery("select fieldname from vtiger_field where tabid=? and vtiger_field.presence in (0,2)", 
			array($this->getTabId()));
		$it = new SqlResultIterator($adb, $result);
		foreach($it as $row){
			/** @var string $fieldName vtiger_field.fieldname は NOT NULL */
			$fieldName = $row->get('fieldname');
			$arr[] = $fieldName;
		}
		return $arr;
	}
	
	/**
	 * @param string $fieldName
	 * @return VTFieldType
	 */
	function getFieldType($fieldName){
		$adb = $this->adb;
		$result = $adb->pquery("select * from vtiger_field where fieldname=? and tabid=? and vtiger_field.presence in (0,2)", 
			array($fieldName, $this->tabId));
		$uitype = $adb->query_result($result,0,"uitype");
		$fieldType = new VTFieldType();
		if(in_array($uitype, array(50, 51, 73))){
			$fieldType->type = "Related";
			$fieldType->relatedTo = "Accounts";	
		}else if($uitype == 71){
			$fieldType->type = "Number";
		}else{
			$fieldType->type = "String";
		}
		return $fieldType;
	}
	
	/**
	 * @return array<string, VTFieldType>
	 */
	function getFieldTypes(){
		$adb = $this->adb;
		$fieldNames = $this->getFieldNames();
		$fieldTypes = array();
		foreach($fieldNames as $fieldName){
			$fieldTypes[$fieldName]=$this->getFieldType($fieldName);
		}
		return $fieldTypes;
	}
	

}

class VTFieldType{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var string|null */
	public $relatedTo;
	/** @var string|null */
	public $type;

	/**
	 * @return array<string, mixed>
	 */
	function toArray(){
		$ro = new ReflectionObject($this);
		$props = $ro->getProperties();
		$arr = array();
		foreach($props as $prop){
			$arr[$prop->getName()]=$prop->getValue($this);
		}
		return $arr;
	}
	
}

?>
