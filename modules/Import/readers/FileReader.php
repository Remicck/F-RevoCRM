<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Import_FileReader_Reader {

	/** @var string */
	var $status='success';
	/** @var int */
	var $numberOfRecordsRead = 0;
	/** @var string */
	var $errorMessage='';
	/** @var Users|Users_Record_Model */
	var $user;
	/** @var Vtiger_Request */
	var $request;
	/** @var Vtiger_Module_Model */
	var $moduleModel;

	/**
	 * @param Vtiger_Request $request
	 * @param Users|Users_Record_Model $user
	 */
	public function  __construct($request, $user) {
		$this->request = $request;
		$this->user = $user;
		$this->moduleModel = Vtiger_Module_Model::getInstance($this->request->get('module'));
	}

	/**
	 * @return string
	 */
	public function getStatus() {
		return $this->status;
	}

	/**
	 * @return string
	 */
	public function getErrorMessage() {
		return $this->errorMessage;
	}

	/**
	 * @return int
	 */
	public function getNumberOfRecordsRead() {
		return $this->numberOfRecordsRead;
	}

	/**
	 * To set number of records read from CSV to DB
	 * @param string $table
	 * @param PearDatabase $db
	 * @return void
	 */
	public function setNumberOfRecordsRead($table,$db){
		$query = "SELECT count(*) AS count FROM $table";
		$result = $db->pquery($query,array());
		$count = $db->query_result($result,0,'count');
		$this->numberOfRecordsRead = (int) $count;
	}

	/**
	 * @return bool
	 */
	public function hasHeader() {
		if($this->request->get('has_header') == 'on'
				|| $this->request->get('has_header') == 1
				|| $this->request->get('has_header') == true) {
			return true;
		}
		return false;
	}

	/**
	 * @param bool $hasHeader
	 * @return array<int|string, bool|string>|null
	 */
	public function getFirstRowData($hasHeader=true) {
		return null;
	}

	/**
	 * @return string
	 */
	public function getFilePath() {
		return Import_Utils_Helper::getImportFilePath($this->user);
	}

	/**
	 * @return resource|false 開けなかったときは status・errorMessage を設定して false
	 */
	public function getFileHandler() {
		$filePath = $this->getFilePath();
		if(!file_exists($filePath)) {
			$this->status = 'failed';
			$this->errorMessage = "ERR_FILE_DOESNT_EXIST";
			return false;
		}

		$fileHandler = fopen($filePath, 'r');
		if(!$fileHandler) {
			$this->status = 'failed';
			$this->errorMessage = "ERR_CANT_OPEN_FILE";
			return false;
		}
		return $fileHandler;
	}

	/**
	 * @param string|null $value
	 * @param string $fromCharset
	 * @param string $toCharset
	 * @return string|false 変換に失敗したときは false（mb_convert_encoding()・iconv() の結果）
	 */
	public function convertCharacterEncoding($value, $fromCharset, $toCharset) {
		if (function_exists("mb_convert_encoding")) {
			$value = mb_convert_encoding((string)$value, $toCharset, $fromCharset);
		} else {
			$value = iconv($fromCharset, $toCharset, (string)$value);
		}
		return $value;
	}

	/**
	 * @return bool|null
	 */
	public function read() {
		// Sub-class need to implement this
		return null;
	}

	/**
	 * @return void
	 */
	public function deleteFile() {
		$filePath = $this->getFilePath();
		@unlink($filePath);
	}

	/**
	 * @return bool
	 */
	public function createTable() {
		$db = PearDatabase::getInstance();

		$tableName = Import_Utils_Helper::getDbTableName($this->user);
		$fieldMapping = $this->request->get('field_mapping');

		$moduleFields = $this->moduleModel->getFields();
		$moduleImportableFields = $this->moduleModel->getAdditionalImportFields();
		$moduleFields = array_merge($moduleFields, $moduleImportableFields);

		$columnsListQuery = 'id INT PRIMARY KEY AUTO_INCREMENT, status INT DEFAULT 0, recordid INT';
		$fieldTypes = $this->getModuleFieldDBColumnType();

		if($this->moduleModel->getName() == 'Calendar'){
			$eventModule = Vtiger_Module_Model::getInstance("Events");
			$eventModuleFields = $eventModule->getFields();
			$moduleFields = array_merge($moduleFields, $eventModuleFields);

			$eventFieldTypes = $this->getModuleFieldDBColumnType($eventModule);
			$fieldTypes = array_merge($fieldTypes, $eventFieldTypes);
		}

		foreach($fieldMapping as $fieldName => $index) {
			$fieldObject = $moduleFields[$fieldName];
			$columnsListQuery .= $this->getDBColumnType($fieldObject, $fieldTypes);
		}
		$createTableQuery = 'CREATE TABLE '. $tableName . ' ('.$columnsListQuery.') ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ';
		$db->pquery($createTableQuery, array());
		return true;
	}

	/**
	 * @param list<int|string> $columnNames
	 * @param list<bool|string|null>|list<bool|string> $fieldValues
	 * @return void
	 */
	public function addRecordToDB($columnNames, $fieldValues) { 
		$db = PearDatabase::getInstance(); 
		$newField = array();
		foreach($fieldValues as $key => $fieldVal){ 
			$newField[$key] = htmlspecialchars_decode((string)$fieldVal, ENT_QUOTES); 
		} 
		$fieldValues = $newField; 
		$tableName = Import_Utils_Helper::getDbTableName($this->user);
		$db->pquery('INSERT INTO '.$tableName.' ('. implode(',', $columnNames).') VALUES ('. generateQuestionMarks($fieldValues) .')', $fieldValues); 
		$this->numberOfRecordsRead++;
	}

	/** Function returns the database column type of the field
	 * @param Vtiger_Field_Model $fieldObject <Vtiger_Field_Model>
	 * @param array<int|string, string|null> $fieldTypes <Array> - fieldnames with column type
	 * @return string - column name with type for sql creation of table
	 */	
	public function getDBColumnType($fieldObject,$fieldTypes){
		$columnsListQuery = '';
		$fieldName = $fieldObject->getName();
		$dataType = $fieldObject->getFieldDataType();
		$skipDataType = array('reference','owner', 'currencyList', 'date', 'datetime', 'productTax', 'ownergroup', 'multireference');
		if($fieldObject->get('name') == 'tags' && $fieldObject->get('displaytype') == 6){
			$columnsListQuery .= ','.$fieldName.' varchar(500)';
		} elseif(in_array($dataType, $skipDataType)){
			$columnsListQuery .= ','.$fieldName.' varchar(250)';
		} else {
			if (strpos((string)$fieldTypes[$fieldObject->get('column')], 'varchar') !== false) {
				preg_match('/(?<=\().*?(?=\))/', (string)$fieldTypes[$fieldObject->get('column')], $match);
				// 桁数が無いときは 0（以前も未定義のキーとして null を intval() していた）
				if (intval($match[0] ?? null) > 200) {
					$columnsListQuery .= ',' . $fieldName . ' text';
				} else {
					$columnsListQuery .= ',' . $fieldName . ' ' . $fieldTypes[$fieldObject->get('column')];
				}
			} else {
				$columnsListQuery .= ',' . $fieldName . ' ' . $fieldTypes[$fieldObject->get('column')];
			}
		}

		return $columnsListQuery;
	}

	/** Function returns array of columnnames and their column datatype
	 * @param Vtiger_Module_Model|null $specificModuleModel
	 * @return array<int|string, string|null>
	 */
	public function getModuleFieldDBColumnType($specificModuleModel = null) {
		$moduleModel = $this->moduleModel;
		if($specificModuleModel){
			$moduleModel = $specificModuleModel;
		}
		$db = PearDatabase::getInstance();
		$result = $db->pquery('SELECT tablename FROM vtiger_field WHERE tabid=? GROUP BY tablename', array($moduleModel->getId()));
		$tables = array();
		if ($result && $db->num_rows($result) > 0) {
			while ($row = $db->fetch_array($result)) {
				$tables[] = $row['tablename'];
			}
		}
		$fieldTypes = array();
		foreach ($tables as $table) {
			$result = $db->pquery("DESC $table", array());
			if ($result && $db->num_rows($result) > 0) {
				while ($row = $db->fetch_array($result)) {
					$fieldTypes[$row['field']] = $row['type'];
				}
			}
		}
		return $fieldTypes;
	}
}
?>