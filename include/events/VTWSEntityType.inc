<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

require_once 'include/Webservices/Utils.php';
require_once("modules/Users/Users.php");
require_once("include/Webservices/VtigerCRMObject.php");
require_once("include/Webservices/VtigerCRMObjectMeta.php");
require_once("include/Webservices/DataTransform.php");
require_once("include/Webservices/WebServiceError.php");
require_once 'include/utils/utils.php';
require_once 'include/Webservices/ModuleTypes.php';
require_once('include/Webservices/DescribeObject.php');
require_once 'include/Webservices/WebserviceField.php';
require_once 'include/Webservices/EntityMeta.php';
require_once 'include/Webservices/VtigerWebserviceObject.php';

/*
 * An implementation of VTEntityType that uses the webservices api to reflect on vtiger's types.
 */
class VTWSEntityType{
	
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var PearDatabase|null 代入していない */
	public $adb;
	/** @var array<string, mixed> vtws_describe() の結果 */
	public $description;
	/** @var string */
	public $entityTypeName;
	/** @var array<string, string>|null */
	public $fieldLabels;
	/** @var list<string>|null */
	public $fieldNames;
	/** @var array<string, VTWSFieldType>|null */
	public $fieldTypes;
	/** @var string|null 代入していない */
	public $moduleName;
	/** @var string|null */
	public $tabId;

	/**
	 * @param string $entityTypeName
	 * @param Users $user
	 */
	function __construct($entityTypeName, $user){
		$describeResult = vtws_describe($entityTypeName, $user);
		//print_r($describeResult);
		$this->entityTypeName = $entityTypeName;
		$this->description = $describeResult;
	}
	
	/**
	 * @param string $entityTypeName
	 * @return VTWSEntityType
	 */
	static function usingGlobalCurrentUser($entityTypeName){
		global $current_user;
		return new VTWSEntityType($entityTypeName, $current_user);
		
		
	}
	
	/**
	 * @param string $entityTypeName
	 * @param Users $user
	 * @return VTWSEntityType
	 */
	static function forUser($entityTypeName, $user){
		return new VTWSEntityType($entityTypeName, $user);
	}
	/**
	 * @return string|null
	 */
	function getTabId(){
		global $adb;
		if(!isset($this->tabId)){
			$result = $adb->pquery("select tabid from vtiger_tab where name=?", 
				array($this->entityTypeName));
			$this->tabId = $adb->query_result($result,0,"tabid");
		}
		return $this->tabId;
	}
	
	/**
	 * @return string|null
	 */
	function getModuleName(){
		return $this->moduleName;
	}

	/**
	 * @return list<string>
	 */
	function getFieldNames(){
		if(!isset($this->fieldNames)){
			/** @var list<array{name: string, label: string, type: array{name: string, refersTo?: list<string>, picklistValues?: list<array<string, mixed>>}}> $fields vtws_describe() の fields */
			$fields = $this->description['fields'];
			$arr = array();
			foreach($fields as $field){
				$arr[]=$field["name"];
			}
			$this->fieldNames = $arr;
		}
		return $this->fieldNames;
	}
	
	
	
	/**
	 * @param string $fieldName
	 * @return string|null 項目が無いときは null
	 */
	function getFieldLabel($fieldName){
		if(!isset($this->fieldLabels)){
			$this->getFieldLabels();
		}
		// 項目が無いときは未定義のキー（null）を返していた
		return $this->fieldLabels[$fieldName] ?? null;
	}
	
	/**
	 * @return array<string, string>|null
	 */
	function getFieldLabels(){
		if(!isset($this->fieldLabels)){
			/** @var list<array{name: string, label: string, type: array{name: string, refersTo?: list<string>, picklistValues?: list<array<string, mixed>>}}> $fields vtws_describe() の fields */
			$fields = $this->description['fields'];
			foreach($fields as $field){
				$this->fieldLabels[$field['name']] = $field['label'];
			}
		}
		return $this->fieldLabels;
	}
	
	/**
	 * @param string $fieldName
	 * @return VTWSFieldType
	 */
	function getFieldType($fieldName){
		if(!isset($this->fieldTypes[$fieldName])){
			/** @var list<array{name: string, label: string, type: array{name: string, refersTo?: list<string>, picklistValues?: list<array<string, mixed>>}}> $fields vtws_describe() の fields */
			$fields = $this->description['fields'];
			foreach($fields as $field){
				if($field['name']==$fieldName){
					$type = $field['type'];
					$et = new VTWSFieldType();
					switch($type['name']){
						case 'reference':
							$et->type = 'Related';
							// vtws_describe() は参照項目に refersTo を付ける。無いときは未定義のキー（null）を入れていた
							$et->relatedTo = $type['refersTo'] ?? null;
							break;
						case 'integer':
							$et->type = 'Number';
							$et->format = 'Integer';
							break;
						case 'url':
							$et->type = 'Url';
							break;
						case 'string':
							$et->type = 'String';
							break;
						case 'picklist':
							$et->type = 'Select';
							// vtws_describe() は選択肢の項目に picklistValues を付ける。無いときは未定義のキー（null）を入れていた
							$et->values = $type['picklistValues'] ?? null;
							break;
						case 'datetime':
							$et->type = 'DateTime';
							break;
						case 'email':
							$et->type = 'Email';
							break;
						case 'boolean':
							$et->type = 'Boolean';
							break;
						case 'phone':
							$et->type = 'Phone';
							break;
						case 'text':
							$et->type = 'String';
							break;
						case 'a'://Autogenerated type is getting messed up for Accounts
							$et->type = 'Id';
							break;
						case 'date':
							$et->type = 'Date';
							break;
						case 'time':
							$et->type = 'Time';
							break;
						case 'double':
							$et->type = 'Number';
							$et->format = 'Decimal';
							break;
						case 'autogenerated':
							$et->type = 'Id';
							break;
						case 'owner':
							$et->type = 'Owner';
							break;
						case 'multipicklist':
							$et->type = 'Select';
							$et->values = array();
							break;
						case 'skype':
							$et->type = 'Skype';
							break;
						case 'password':
							$et->type = 'Password';
							break;
						case 'decimal':
							$et->type = 'Number';
							$et->format = 'Decimal';
							break;
						case 'currency':
							$et->type = 'Number';
							$et->format = 'Decimal';
							break;
						default:	
							print_r($type);
							throw new Exception($type["name"]." is not supported yet.");
					}
					$this->fieldTypes[$fieldName] = $et;
					break;
				}
			}
		
		}
		return $this->fieldTypes[$fieldName];
	}
	
	/**
	 * @return array<string, VTWSFieldType>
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



class VTWSFieldType{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var string|null */
	public $format;
	/** @var list<string>|null 参照先のモジュール名 */
	public $relatedTo;
	/** @var string|null */
	public $type;
	/** @var list<array<string, mixed>>|null 選択肢 */
	public $values;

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
