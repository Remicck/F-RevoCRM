<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

abstract class WebserviceEntityOperation{
	/** @var Users|Users_Record_Model */
	protected $user;
	/** @var Logger */
	protected $log;
	/** @var VtigerWebserviceObject */
	protected $webserviceObject;
	/** @var EntityMeta */
	protected $meta;
	/**
	 *
	 * @var PearDatabase
	 */
	protected $pearDB;
	
	/** @var array<string, array<int|string, EntityMeta>> */
	protected static $metaCache = array();
	
	/**
	 * @param VtigerWebserviceObject $webserviceObject
	 * @param Users|Users_Record_Model $user
	 * @param PearDatabase $adb
	 * @param Logger $log
	 */
	protected function __construct($webserviceObject,$user,$adb,$log)
	{
		$this->user = $user;
		$this->log = $log;
		$this->webserviceObject = $webserviceObject;
		$this->pearDB = $adb;
	}
	/**
	 * @param VtigerWebserviceObject $webserviceObject
	 * @param Users|Users_Record_Model $user
	 * @param PearDatabase $adb
	 * @param Logger $log
	 * @return void
	 */
	protected function WebserviceEntityOperation($webserviceObject,$user,$adb,$log){
		// PHP4-style constructor.
		// This will NOT be invoked, unless a sub-class that extends `foo` calls it.
		// In that case, call the new-style constructor to keep compatibility.
		self::__construct($webserviceObject,$user,$adb,$log);
	}
	
	/**
	 * @param string $elementType
	 * @param array<string, mixed> $element
	 * @return array<string, mixed>
	 */
	public function create($elementType,$element){
		throw new WebServiceException(WebServiceErrorCode::$OPERATIONNOTSUPPORTED,
		"Operation Create is not supported for this entity");
	}
	
	/**
	 * @param string $id
	 * @return array<string, mixed>
	 */
	public function retrieve($id){
		throw new WebServiceException(WebServiceErrorCode::$OPERATIONNOTSUPPORTED,
		"Operation Retrieve is not supported for this entity");
	}
	
	/**
	 * @param array<string, mixed> $element
	 * @return array<string, mixed>
	 */
	public function update($element){
		throw new WebServiceException(WebServiceErrorCode::$OPERATIONNOTSUPPORTED,
		"Operation Update is not supported for this entity");
	}
	
	/**
	 * @param array<string, mixed> $element
	 * @return array<string, mixed>
	 */
	public function revise($element){
		throw new WebServiceException(WebServiceErrorCode::$OPERATIONNOTSUPPORTED,
		"Operation Update is not supported for this entity");
	}

	/**
	 * @param string $id
	 * @return array<string, string>
	 */
	public function delete($id){
		throw new WebServiceException(WebServiceErrorCode::$OPERATIONNOTSUPPORTED,
		"Operation delete is not supported for this entity");
	}
	
	/**
	 * @param string $q
	 * @return list<array<string, mixed>>|string
	 */
	public function query($q){
		throw new WebServiceException(WebServiceErrorCode::$OPERATIONNOTSUPPORTED,
		"Operation query is not supported for this entity");
	}
	
	/**
	 * @param string $elementType
	 * @return array<string, mixed>
	 */
	public function describe($elementType){
		throw new WebServiceException(WebServiceErrorCode::$OPERATIONNOTSUPPORTED,
		"Operation describe is not supported for this entity");
	}
	
	/**
	 * @param string $id
	 * @param string $relatedModule
	 * @param string $relatedLabel
	 * @param mixed $relatedHandler
	 * @return list<string>
	 */
	public function relatedIds($id, $relatedModule, $relatedLabel, $relatedHandler=null) {
		throw new WebServiceException(WebServiceErrorCode::$OPERATIONNOTSUPPORTED,
		"Operation relatedIds is not supported for this entity");
	}
	
	/**
	 * @param WebserviceField $webserviceField
	 * @return array<string, mixed>
	 */
	function getFieldTypeDetails($webserviceField){
		global $upload_maxsize;
		$typeDetails = array();
		switch($webserviceField->getFieldDataType()){
			case 'reference': $typeDetails['refersTo'] = $webserviceField->getReferenceList();
				break;
			case 'multipicklist':
			case 'picklist': $typeDetails["picklistValues"] = $webserviceField->getPicklistDetails();
				$typeDetails['defaultValue'] = $typeDetails["picklistValues"][0]['value'];
				break;
			case 'file': $maxUploadSize = 0;
				$maxUploadSize = ini_get('upload_max_filesize');
				$maxUploadSize = strtolower((string) $maxUploadSize);
				$maxUploadSize = explode('m',$maxUploadSize);
				$maxUploadSize = $maxUploadSize[0];
				if(!is_numeric($maxUploadSize)){
					$maxUploadSize = 0;
				}
				$maxUploadSize = $maxUploadSize * 1000000;
				if($upload_maxsize > $maxUploadSize){
					$maxUploadSize = $upload_maxsize;
				}
				$typeDetails['maxUploadFileSize'] = $maxUploadSize;
				break;
			case 'date': $typeDetails['format'] = $this->user->date_format;
		}
		return $typeDetails;
	}
	
	/**
	 * @param WebserviceField $webserviceField
	 * @return bool
	 */
	function isEditable($webserviceField){
		if(((int)$webserviceField->getDisplayType()) === 2 || strcasecmp($webserviceField->getFieldDataType(),"autogenerated")
			===0 || strcasecmp($webserviceField->getFieldDataType(),"id")===0 || $webserviceField->isReadOnly() == true){
			return false;
		}
		//uitype 70 is vtiger generated fields, such as (of vtiger_crmentity table) createdtime
		//and modified time fields.
		if($webserviceField->getUIType() ==  70 || $webserviceField->getUIType() ==  4){
			return false;
		}
		return true;
	}
	
	/**
	 * @template TLabel of string|null
	 * @param TLabel $label 項目のラベル（ID の列名を渡す呼び出し元では、列名を取得できないとき null）
	 * @return array{name: string, label: TLabel, mandatory: false, editable: false, type: array{name: string}, nullable: false, default: string}
	 */
	function getIdField($label){
		return array('name'=>'id','label'=>$label,'mandatory'=>false,'editable'=>false,'type'=>
						array('name'=>'autogenerated'),'nullable'=>false,'default'=>"");
	}
	
	/**
	 * Returns: Intance of EntityMeta class.
	 *
	 * @return EntityMeta
	 */
	abstract public function getMeta();
	/**
	 * @return EntityMeta
	 */
	abstract protected  function getMetaInstance();
	
}

?>