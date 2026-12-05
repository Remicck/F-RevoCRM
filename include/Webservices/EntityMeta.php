<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

abstract class EntityMeta{
	
	/** @var string */
	public static $RETRIEVE = "DetailView";
	/** @var string */
	public static $CREATE = "CreateView";
	/** @var string */
	public static $UPDATE = "EditView";
	/** @var string */
	public static $DELETE = "Delete";
	
	/** @var VtigerWebserviceObject */
	protected $webserviceObject;
	/** @var string */
	protected $objectName;
	/** @var int|string */
	protected $objectId;
	/** @var Users|Users_Record_Model */
	protected $user;
	/** @var string */
	protected $baseTable;
	/** @var list<string> */
	protected $tableList;
	/** @var array<string, string|null>|null */
	protected $tableIndexList;
	/** @var list<string> */
	protected $defaultTableList;
	/** @var string|null */
	protected $idColumn;
	
	/** @var list<string|null>|null */
	protected $userAccessibleColumns;
	/** @var array<string, string>|null */
	protected $columnTableMapping;
	/** @var array<string, string|null>|null */
	protected $fieldColumnMapping;
	/** @var list<string>|null */
	protected $mandatoryFields;
	/** @var array<string, list<string>>|null */
	protected $referenceFieldDetails;
	/** @var list<string>|null */
	protected $emailFields;
	/** @var list<string>|null */
	protected $ownerFields;
	/** @var list<string>|null */
	protected $blankFields;
	/** @var array<string, WebserviceField>|null */
	protected $moduleFields = null;
	
	/**
	 * @param VtigerWebserviceObject $webserviceObject
	 * @param Users|Users_Record_Model $user
	 */
	protected function __construct($webserviceObject,$user)
    {
        $this->webserviceObject = $webserviceObject;
		$this->objectName = $this->webserviceObject->getEntityName();
		$this->objectId = $this->webserviceObject->getEntityId();
		
		$this->user = $user;
    }
	/**
	 * @param VtigerWebserviceObject $webserviceObject
	 * @param Users|Users_Record_Model $user
	 * @return void
	 */
	protected function EntityMeta($webserviceObject,$user){
		// PHP4-style constructor.
        // This will NOT be invoked, unless a sub-class that extends `foo` calls it.
        // In that case, call the new-style constructor to keep compatibility.
        self::__construct($webserviceObject,$user);
	}
	
	/**
	 * @return list<string>
	 */
	public function getEmailFields(){
		if($this->emailFields === null){
			$this->emailFields =  array();
			$moduleFields = $this->getModuleFields();
			foreach ($moduleFields as $fieldName=>$webserviceField) {
				if((strcasecmp($webserviceField->getFieldType(),'e') === 0) || $webserviceField->getUIType() === '13'){
					array_push($this->emailFields, $fieldName);
				}
			}
		}
		
		return $this->emailFields;
	}
	
	/**
	 * @return array<string, string|null>
	 */
	public function getFieldColumnMapping(){
		if($this->fieldColumnMapping === null){
			$this->fieldColumnMapping =  array();
			
			$moduleFields = $this->getModuleFields();
			foreach ($moduleFields as $fieldName=>$webserviceField) {
				$this->fieldColumnMapping[$fieldName] = $webserviceField->getColumnName();
			}
			$this->fieldColumnMapping['id'] = $this->idColumn;
		}
		return $this->fieldColumnMapping;
	}
	
	/**
	 * @return list<string>
	 */
	public function getMandatoryFields(){
		if($this->mandatoryFields === null){
			$this->mandatoryFields =  array();
			
			$moduleFields = $this->getModuleFields();
			foreach ($moduleFields as $fieldName=>$webserviceField) {
				if($webserviceField->isMandatory() === true && $webserviceField->getPresence() != 1){
					array_push($this->mandatoryFields,$fieldName);
				}
			}
		}
		return $this->mandatoryFields;
	}
	
	/**
	 * @return array<string, list<string>>
	 */
	public function getReferenceFieldDetails(){
		if($this->referenceFieldDetails === null){
			$this->referenceFieldDetails =  array();
			
			$moduleFields = $this->getModuleFields();
			foreach ($moduleFields as $fieldName=>$webserviceField) {
				if(strcasecmp($webserviceField->getFieldDataType(),'reference') === 0){
					$this->referenceFieldDetails[$fieldName] = $webserviceField->getReferenceList();
				}
			}
		}
		return $this->referenceFieldDetails;
	}
	
	/**
	 * @return list<string>
	 */
	public function getOwnerFields(){
		if($this->ownerFields === null){
			$this->ownerFields =  array();
			
			$moduleFields = $this->getModuleFields();
			foreach ($moduleFields as $fieldName=>$webserviceField) {
				if(strcasecmp($webserviceField->getFieldDataType(),'owner') === 0){
					array_push($this->ownerFields, $fieldName);
				}
			}
		}
		return $this->ownerFields;
	}

	/**
	 * @return list<string>
	 */
	public function getBlankFields()
	{
		if ($this->blankFields === null) {
			$this->blankFields =  array();

			$moduleFields = $this->getModuleFields();
			foreach ($moduleFields as $fieldName => $webserviceField) {
				if (strcasecmp($webserviceField->getFieldDataType(), 'blank') === 0) {
					array_push($this->blankFields, $fieldName);
				}
			}
		}
		return $this->blankFields;
	}

	/**
	 * @return string|null
	 */
	public function getObectIndexColumn(){
		return $this->idColumn;
	}
	
	/**
	 * @return list<string|null>
	 */
	public function getUserAccessibleColumns(){
		if($this->userAccessibleColumns === null){
			$this->userAccessibleColumns =  array();
			
			$moduleFields = $this->getModuleFields();
			foreach ($moduleFields as $fieldName=>$webserviceField) {
				array_push($this->userAccessibleColumns,$webserviceField->getColumnName());
			}
			array_push($this->userAccessibleColumns,$this->idColumn);
		}
		return $this->userAccessibleColumns;
	}

	/**
	 * @param string $column
	 * @return WebserviceField|null
	 */
	public function getFieldByColumnName($column){
		$fields = $this->getModuleFields();
		foreach ($fields as $fieldName=>$webserviceField) {
			if($column == $webserviceField->getColumnName()) {
				return $webserviceField;
			}
		}
		return null;
	}
	
	/**
	 * @return array<string, string>
	 */
	public function getColumnTableMapping(){
		if($this->columnTableMapping === null){
			$this->columnTableMapping =  array();
			
			$moduleFields = $this->getModuleFields();
			foreach ($moduleFields as $fieldName=>$webserviceField) {
				$this->columnTableMapping[$webserviceField->getColumnName()] = $webserviceField->getTableName();
			}
			$this->columnTableMapping[$this->idColumn] = $this->baseTable;
		}
		return $this->columnTableMapping;
	}
	
	/**
	 * @return Users|Users_Record_Model
	 */
	function getUser(){
		return $this->user;
	}
	
	/**
	 * 必須項目に値が無いときは WebServiceException を投げる（戻り値は常に true）
	 * @param array<string, mixed> $row
	 * @return true
	 */
	function hasMandatoryFields($row){
		
		$mandatoryFields = $this->getMandatoryFields();
		$hasMandatory = true;
		foreach($mandatoryFields as $ind=>$field){
			// dont use empty API as '0'(zero) is a valid value.
			if( !isset($row[$field]) || $row[$field] === "" ){
				throw new WebServiceException(WebServiceErrorCode::$MANDFIELDSMISSING,
						"$field does not have a value");
			}
		}
		return $hasMandatory;
		
	}
	/**
	 * @param mixed $element
	 * @return bool
	 */
	public function isUpdateMandatoryFields($element){
		if(!is_array($element)){
			throw new WebServiceException(WebServiceErrorCode::$MANDFIELDSMISSING,
							"Mandatory field does not have a value");
		}
		$mandatoryFields = $this->getMandatoryFields();
		$updateFields = array_keys($element);
		$hasMandatory = true;
		$updateMandatoryFields = array_intersect($updateFields, $mandatoryFields);
		if(!empty($updateMandatoryFields)){
			foreach($updateMandatoryFields as $ind=>$field){
				// dont use empty API as '0'(zero) is a valid value.
				if( !isset($element[$field]) || $element[$field] === "" ){
					throw new WebServiceException(WebServiceErrorCode::$MANDFIELDSMISSING,
							"$field does not have a value");
				}
			}
		}
		return $hasMandatory;
	}
	
	/**
	 * @return array<string, WebserviceField>
	 */
	public function getModuleFields(){
		return $this->moduleFields ?? array();
	}

	/**
	 * @param string $type
	 * @return list<string>
	 */
	public function getFieldNameListByType($type) { 
		$type = strtolower($type); 
		$typeList = array(); 
		$moduleFields = $this->getModuleFields(); 
		foreach ($moduleFields as $fieldName=>$webserviceField) { 
			if(strcmp($webserviceField->getFieldDataType(),$type) === 0){ 
				array_push($typeList, $fieldName); 
			} 
		} 
		return $typeList; 
	}

	/**
	 * @param string $type
	 * @return list<WebserviceField>
	 */
	public function getFieldListByType($type) {
		$type = strtolower($type);
		$typeList = array();
		$moduleFields = $this->getModuleFields();
		foreach ($moduleFields as $fieldName=>$webserviceField) {
			if(strcmp($webserviceField->getFieldDataType(),$type) === 0){
				array_push($typeList, $webserviceField);
			}
		}
		return $typeList;
	}
	
	/**
	 * @return string|null
	 */
	public function getIdColumn(){
		return $this->idColumn;
	}

	/**
	 * @return string
	 */
	public function getEntityBaseTable() {
		return $this->baseTable;
	}

	/**
	 * テーブル名 => ID 列名。VtigerCRMObjectMeta はコンストラクタで（CRMEntity::$tab_name_index）、
	 * VtigerCRMActorMeta は自身の getEntityTableIndexList() で設定してから返す。
	 * ID 列名は、主キーの無いテーブル（ProductTaxes の vtiger_producttaxrel）では null になる。
	 *
	 * @return array<string, string|null>
	 */
	public function getEntityTableIndexList() {
		// 設定されていないときは、使う側でテーブルと ID 列を組み立てられないため処理しない
		if ($this->tableIndexList === null) {
			throw new WebServiceException(WebServiceErrorCode::$UNKOWNENTITY,
				"Entity table index list is not set");
		}
		return $this->tableIndexList;
	}

	/**
	 * @return list<string>
	 */
	public function getEntityDefaultTableList() {
		return $this->defaultTableList;
	}

	/**
	 * @return list<string>
	 */
	public function getEntityTableList() {
		return $this->tableList;
	}

	/**
	 * @return string
	 */
	public function getEntityAccessControlQuery(){
		$accessControlQuery = '';
		return $accessControlQuery;
	}

	/**
	 * @return string
	 */
	public function getEntityDeletedQuery(){
		$baseTable = $this->getEntityBaseTable();
		if($this->getEntityName() == 'Leads') {
			return "$baseTable.deleted=0 and vtiger_leaddetails.converted=0";
		}
		if($this->getEntityName() != "Users"){
			return "$baseTable.deleted=0";
		}
		// not sure whether inactive users should be considered deleted or not.
		return "vtiger_users.status='Active'";
	}

	/**
	 * @param string $operation
	 * @param string|null $webserviceId Actor の一覧取得では crmid 列が無く null のことがある
	 * @return bool
	 */
	abstract function hasPermission($operation,$webserviceId);
	/**
	 * @param string $ownerWebserviceId
	 * @return bool
	 */
	abstract function hasAssignPrivilege($ownerWebserviceId);
	/**
	 * @return bool
	 */
	abstract function hasDeleteAccess();
	/**
	 * @return bool
	 */
	abstract function hasAccess();
	/**
	 * @return bool
	 */
	abstract function hasReadAccess();
	/**
	 * @return bool
	 */
	abstract function hasCreateAccess();
	/**
	 * @return bool
	 */
	abstract function hasWriteAccess();
	/**
	 * @return string
	 */
	abstract function getEntityName();
	/**
	 * @return int|string
	 */
	abstract function getEntityId();
	/**
	 * @param int|string $recordId
	 * @return bool
	 */
	abstract function exists($recordId);
	/**
	 * @param string $webserviceId
	 * @return string|null
	 */
	abstract function getObjectEntityName($webserviceId);
	/**
	 * @return string
	 */
	abstract public function getNameFields();
	/**
	 * @param string $webserviceId
	 * @return string|null
	 */
	abstract public function getName($webserviceId);
	/**
	 * @return bool
	 */
	abstract public function isModuleEntity();
}
?>