<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

/**
 * @phpstan-import-type DbColumn from WebserviceField
 */
class VtigerCRMActorMeta extends EntityMeta {
	/** @var PearDatabase */
	protected $pearDB;
	/** @var array<string, array<string, array<int|string, string|null>|'null'>> テーブル名 => 列名 => vtiger_ws_entity_fieldtype の行（無いときは 'null'） */
	protected static $fieldTypeMapping = array();
	/** @var array<int|string, list<string>> */
	protected static $referenceTypeMapping = array();
	
	/**
	 * @param string $tableName
	 * @param VtigerWebserviceObject $webserviceObject
	 * @param PearDatabase $adb
	 * @param Users|Users_Record_Model $user
	 */
	function __construct($tableName,$webserviceObject,$adb,$user)
	{
		parent::__construct($webserviceObject,$user);
		$this->baseTable = $tableName;
		$this->idColumn = null;
		
		$this->pearDB = $adb;
		$this->tableList = array($this->baseTable);
		$this->tableIndexList = null;
		$this->defaultTableList = array();
	}
	/**
	 * @param string $tableName
	 * @param VtigerWebserviceObject $webserviceObject
	 * @param PearDatabase $adb
	 * @param Users|Users_Record_Model $user
	 * @return void
	 */
	function VtigerCRMActorMeta($tableName,$webserviceObject,$adb,$user){
		// PHP4-style constructor.
		// This will NOT be invoked, unless a sub-class that extends `foo` calls it.
		// In that case, call the new-style constructor to keep compatibility.
		self::__construct($tableName,$webserviceObject,$adb,$user);
	}
    
    /**
     * @return string|null
     */
    public function getIdColumn() {
        if($this->idColumn === null) {
            $this->getModuleFields();
        }
        return parent::getIdColumn();
    }
    
    /**
     * @return string|null
     */
    public function getObectIndexColumn() {
        return $this->getIdColumn();
    }
    
	/**
	 * @return array<string, string|null> ID 列名は主キーの無いテーブルでは null
	 */
	public function getEntityTableIndexList() {
        if($this->tableIndexList === null){
            $this->tableIndexList = array($this->baseTable=>$this->getIdColumn());
        }
        
        return parent::getEntityTableIndexList();
    }
    
	/**
	 * @return array<string, WebserviceField>
	 */
	public function getModuleFields() {
		if ($this->moduleFields === null) {
			$fieldList = $this->getTableFieldList($this->baseTable);
			$this->moduleFields = array();
			foreach ($fieldList as $field) {
				$this->moduleFields[$field->getFieldName()] = $field;
			}
		}
		return $this->moduleFields;
	}
	
	/**
	 * @param string $tableName
	 * @return list<WebserviceField>
	 */
	protected function getTableFieldList($tableName){
		$tableFieldList = array();
		
		$factory = WebserviceField::fromArray($this->pearDB,array('tablename'=>$tableName));
		$dbTableFields = $factory->getTableFields();
		foreach ($dbTableFields as $dbField) {
			if($dbField->primary_key){
				if($this->idColumn === null){
					$this->idColumn = $dbField->name;
				}else{
					throw new WebServiceException(WebServiceErrorCode::$UNKOWNENTITY,
						"Entity table with multi column primary key is not supported");
				}
			}
			$field = $this->getFieldArrayFromDBField($dbField,$tableName);
			$webserviceField = WebserviceField::fromArray($this->pearDB,$field);
			$fieldDataType = $this->getFieldType($dbField,$tableName);
			if($fieldDataType === null){
				$fieldDataType = $this->getFieldDataTypeFromDBType($dbField->type);
			}
			$webserviceField->setFieldDataType($fieldDataType);
			if(strcasecmp($fieldDataType,'reference') === 0){
				$webserviceField->setReferenceList($this->getReferenceList($dbField,$tableName));
			}
			array_push($tableFieldList,$webserviceField);
		}
		return $tableFieldList;
	}
	
	/**
	 * @param DbColumn $dbField
	 * @param string $tableName
	 * @return array<string, mixed>
	 */
	protected function getFieldArrayFromDBField($dbField,$tableName){
		$field = array();
		$field['fieldname'] = $dbField->name;
		$field['columnname'] = $dbField->name;
		$field['tablename'] = $tableName;
		$field['fieldlabel'] = str_replace('_', ' ',$dbField->name);
		$field['displaytype'] = 1;
		$field['uitype'] = 1;
		$fieldDataType = $this->getFieldType($dbField,$tableName);
		if($fieldDataType !== null){
			$fieldType = $this->getTypeOfDataForType($fieldDataType);
		}else{
			$fieldType = $this->getTypeOfDataForType($dbField->type);
		}
		$typeOfData = null;
		if(($dbField->not_null && !$dbField->primary_key) || $dbField->unique_key == 1){
			$typeOfData = $fieldType.'~M';
		}else{
			$typeOfData = $fieldType.'~O';
		}
		$field['typeofdata'] = $typeOfData;
		$field['tabid'] = null;
		$field['fieldid'] = null;
		$field['masseditable'] = 0;
		$field['presence'] = '0';
		return $field;
	}
	
	/**
	 * @param DbColumn $dbField
	 * @param string $tableName
	 * @return list<string>
	 */
	protected function getReferenceList($dbField, $tableName){
		static $referenceList = array();
		if(isset($referenceList[$dbField->name])){
			return $referenceList[$dbField->name];
		}
		if(!isset(VtigerCRMActorMeta::$fieldTypeMapping[$tableName][$dbField->name])){
			$this->getFieldType($dbField, $tableName);
		}
		$fieldTypeData = VtigerCRMActorMeta::$fieldTypeMapping[$tableName][$dbField->name];
		
		if (empty(VtigerCRMActorMeta::$referenceTypeMapping)) {
			$sql = "SELECT * FROM vtiger_ws_entity_referencetype";
			$result = $this->pearDB->pquery($sql, array());
			for ($index =0, $count = $this->pearDB->num_rows($result); $index < $count; ++$index) {
				$row = $this->pearDB->query_result_rowdata($result, $index);
				if ($row === false) {
					// 件数の範囲内の行は必ず取得できる
					continue;
				}
				// vtiger_ws_entity_referencetype の列は NOT NULL のため、文字列のまま
				VtigerCRMActorMeta::$referenceTypeMapping[(string)$row['fieldtypeid']][] = (string)$row['type'];
			}
		}
		
		$referenceTypes = array();
		// 参照でない列（'null'）は isset() が false になるのと同じく対象外
		$fieldTypeId = is_array($fieldTypeData) ? $fieldTypeData['fieldtypeid'] : null;
		if ($fieldTypeId !== null && isset(VtigerCRMActorMeta::$referenceTypeMapping[$fieldTypeId])) {
			$referenceTypes = VtigerCRMActorMeta::$referenceTypeMapping[$fieldTypeId];
		}
		// update private cache
		$referenceList[$dbField->name] = $referenceTypes;
		
		return $referenceTypes;
	}
	
	/**
	 * @param DbColumn $dbField
	 * @param string $tableName
	 * @return string|null
	 */
	protected function getFieldType($dbField,$tableName){
		
		if(isset(VtigerCRMActorMeta::$fieldTypeMapping[$tableName][$dbField->name])){
			if(VtigerCRMActorMeta::$fieldTypeMapping[$tableName][$dbField->name] === 'null'){
				return null;
			}
			$row = VtigerCRMActorMeta::$fieldTypeMapping[$tableName][$dbField->name];
			return $row['fieldtype'];
		}
		
		if (empty(VtigerCRMActorMeta::$fieldTypeMapping)) {
			// Optimization to avoid repeated initialization
			$sql = "select * from vtiger_ws_entity_fieldtype";
			$result = $this->pearDB->pquery($sql,array());
			$rowCount = $this->pearDB->num_rows($result);
			while ($rowCount) {
				$row = $this->pearDB->query_result_rowdata($result,$rowCount-1);
				if ($row !== false) {
					// 件数の範囲内の行は必ず取得できる。table_name・field_name は NOT NULL
					VtigerCRMActorMeta::$fieldTypeMapping[(string)$row['table_name']][(string)$row['field_name']] = $row;
				}
				--$rowCount;
			}
		}
		
		if (!isset(VtigerCRMActorMeta::$fieldTypeMapping[$tableName][$dbField->name])) {
			VtigerCRMActorMeta::$fieldTypeMapping[$tableName][$dbField->name] = 'null';
			return null;
		}
		$row = VtigerCRMActorMeta::$fieldTypeMapping[$tableName][$dbField->name];
		// 'null' のときは上の isset() で処理済み（ここに来るのは行の配列）
		return is_array($row) ? $row['fieldtype'] : null;
	}
	
	/**
	 * @param string $type
	 * @return string
	 */
	protected function getTypeOfDataForType($type){
		switch($type){
			case 'email': return 'E';
			case 'password': return 'P';
			case 'date': return 'D';
			case 'datetime': return 'DT';
			case 'timestamp': return 'T';
			case 'int':
			case 'integer': return 'I';
			case 'decimal':
			case 'numeric': return 'N';
			case 'varchar':
			case 'text':
			default: return 'V';
		}
	}
	
	/**
	 * @param string $type
	 * @return string
	 */
	protected function getFieldDataTypeFromDBType($type){
		switch($type){
			case 'date': return 'date';
			case 'datetime': return 'datetime';
			case 'timestamp': return 'time';
			case 'int':
			case 'integer': return 'integer';
			case 'real':
			case 'decimal':
			case 'numeric': return 'double';
			case 'text': return 'text';
			case 'varchar': return 'string';
			default: return $type;
		}
	}
	
	/**
	 * @param string $operation
	 * @param string|null $webserviceId 使っていない
	 * @return bool
	 */
	public function hasPermission($operation,$webserviceId){
		if(is_admin($this->user)){
			return true;
		}else{
			if(strcmp($operation,EntityMeta::$RETRIEVE)===0){
				return true;
			}
			return false;
		}
	}
	
	/**
	 * @param string $ownerWebserviceId
	 * @return bool
	 */
	public function hasAssignPrivilege($ownerWebserviceId){
		if(is_admin($this->user)){
			return true;
		}else{
			$idComponents = vtws_getIdComponents($webserviceId);
			$userId=$idComponents[1];
			if($this->user->id === $userId){
				return true;
			}
			return false;
		}
	}
	
	/**
	 * @return bool
	 */
	public function hasDeleteAccess(){
		if(is_admin($this->user)){
			return true;
		}else{
			return false;
		}
	}
	
	/**
	 * @return bool
	 */
	public function hasAccess(){
		return true;
	}
	
	/**
	 * @return bool
	 */
	public function hasReadAccess(){
		return true;
	}

	/**
	 * @return bool
	 */
	public function hasCreateAccess() {
		if (is_admin($this->user)) {
			return true;
		} else {
			return false;
		}
	}

	/**
	 * @return bool
	 */
	public function hasWriteAccess(){
		if(is_admin($this->user)){
			return true;
		}else{
			return false;
		}
	}
	
	/**
	 * @return string
	 */
	public function getEntityName(){
		return $this->webserviceObject->getEntityName();
	}
	/**
	 * @return int|string
	 */
	public function getEntityId(){
		return $this->webserviceObject->getEntityId();
	}
	
	/**
	 * @param string $webserviceId
	 * @return string|null
	 */
	function getObjectEntityName($webserviceId){
		
		$idComponents = vtws_getIdComponents($webserviceId);
		$id=$idComponents[1];

		if($this->exists($id)){
			return $this->webserviceObject->getEntityName();
		}
		return null;
	}
	
	/**
	 * @param string $recordId
	 * @return bool
	 */
	function exists($recordId){
		$exists = false;
		$sql = 'select 1 from '.$this->baseTable.' where '.$this->getObectIndexColumn().'=?';
		$result = $this->pearDB->pquery($sql , array($recordId));
		if($result != null){
			if($this->pearDB->num_rows($result)>0){
				$exists = true;
			}
		}
		return $exists;
	}
	
	/**
	 * @return string
	 */
	public function getNameFields(){
		$query = "select name_fields from vtiger_ws_entity_name where entity_id = ?";
		$result = $this->pearDB->pquery($query, array($this->objectId));
		$fieldNames = '';
		if($result){
			$rowCount = $this->pearDB->num_rows($result);
			if($rowCount > 0){
				// vtiger_ws_entity_name.name_fields は NOT NULL
				$fieldNames = (string)$this->pearDB->query_result($result,0,'name_fields');
			}
		}
		return $fieldNames;
	}
	
	/**
	 * @param string $webserviceId
	 * @return string|null
	 */
	public function getName($webserviceId){
		
		$idComponents = vtws_getIdComponents($webserviceId);
		$entityId = $idComponents[0];
		$id=$idComponents[1];
		
		$nameList = vtws_getActorEntityNameById($entityId, array($id));
		return $nameList[$id];
	}

	/**
	 * @return string
	 */
	public function getEntityAccessControlQuery() {
		return '';
	}

	/**
	 * @return string
	 */
	public function getEntityDeletedQuery() {
		if($this->getEntityName() == 'Currency'){
			return 'vtiger_currency_info.deleted=0';
		}

		return '';
	}

	/**
	 * @return bool
	 */
	public function isModuleEntity() {
		return false;
	}
}
?>