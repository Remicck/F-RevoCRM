<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class VtigerWebserviceObject{
	
	/** @var int|string */
	private $id;
	/** @var string */
	private $name;
	/** @var string */
	private $handlerPath;
	/** @var string */
	private $handlerClass;
	
	/**
	 * @param int|string $entityId
	 * @param string $entityName
	 * @param string $handler_path
	 * @param string $handler_class
	 */
	private function __construct($entityId,$entityName,$handler_path,$handler_class)
	{
		$this->id = $entityId;
		$this->name = $entityName;
		// Quick Fix to override default Actor class & path (good to update DB itself)
		if ($entityName == 'CompanyDetails') {
			$handler_path = 'include/Webservices/Custom/VtigerCompanyDetails.php';
			$handler_class= 'VtigerCompanyDetails';
		}
		// END
		$this->handlerPath = $handler_path;
		$this->handlerClass = $handler_class;
	}
	
	/**
	 * @param int|string $entityId
	 * @param string $entityName
	 * @param string $handler_path
	 * @param string $handler_class
	 * @return void
	 */
	private function VtigerWebserviceObject($entityId,$entityName,$handler_path,$handler_class){
		// PHP4-style constructor.
		// This will NOT be invoked, unless a sub-class that extends `foo` calls it.
		// In that case, call the new-style constructor to keep compatibility.
		self::__construct($entityId,$entityName,$handler_path,$handler_class);
	}
	
	// Cache variables to enable result re-use
	/** @var array<string, array<int|string, string|null>> vtiger_ws_entity の行（name => 行） */
	private static $_fromNameCache = array();
		
	/**
	 * @param PearDatabase $adb
	 * @param string $entityName
	 * @return VtigerWebserviceObject
	 */
	static function fromName($adb,$entityName){
		$rowData = false;
		
		// If the information not available in cache?
		if(!isset(self::$_fromNameCache[$entityName])) {
			$cacheLength = php7_count(self::$_fromNameCache);
			
			$result = null;
			if ($cacheLength == 0) {
				$result = $adb->pquery("select * from vtiger_ws_entity where name=?",array($entityName));
			} else {
				$result = $adb->pquery("select * from vtiger_ws_entity", array());
			}
			
			if($result){
				$rowCount = $adb->num_rows($result);
				while ($rowCount > 0) {
					$rowData = $adb->query_result_rowdata($result,$rowCount-1);
					if ($rowData !== false) {
						// 件数の範囲内の行は必ず取得できる。name は NOT NULL
						self::$_fromNameCache[(string)$rowData['name']] = $rowData;
					}
					--$rowCount;
				}
			}
		}
		
		$rowData = self::$_fromNameCache[$entityName];
		if($rowData) {
			// vtiger_ws_entity の列はすべて NOT NULL のため、文字列のまま
			return new VtigerWebserviceObject((string)$rowData['id'],(string)$rowData['name'],(string)$rowData['handler_path'],(string)$rowData['handler_class']);
		}
		throw new WebServiceException(WebServiceErrorCode::$ACCESSDENIED,"Permission to perform the operation is denied for name : $entityName");
	}

	// Cache variables to enable result re-use
	/** @var array<int|string, array<int|string, string|null>|false> vtiger_ws_entity の行（id => 行） */
	private static $_fromIdCache = array();	
	
	/**
	 * @param PearDatabase $adb
	 * @param int|string $entityId
	 * @return VtigerWebserviceObject
	 */
	static function fromId($adb,$entityId){		
		$rowData = false;
		
		// If the information not available in cache?
		if(!isset(self::$_fromIdCache[$entityId])) {
			$result = $adb->pquery("select * from vtiger_ws_entity where id=?",array($entityId));
			if($result){
				$rowCount = $adb->num_rows($result);
				if($rowCount === 1){
					$rowData = $adb->query_result_rowdata($result,0);
					self::$_fromIdCache[$entityId] = $rowData;
				}
			}
		}
		
		$rowData = self::$_fromIdCache[$entityId];
		
		if($rowData) {
			// vtiger_ws_entity の列はすべて NOT NULL のため、文字列のまま
			return new VtigerWebserviceObject((string)$rowData['id'],(string)$rowData['name'],
					(string)$rowData['handler_path'],(string)$rowData['handler_class']);
		}
		
		throw new WebServiceException(WebServiceErrorCode::$ACCESSDENIED,"Permission to perform the operation is denied for id");
	}
	
	/**
	 * @param PearDatabase $adb
	 * @param string $query
	 * @return VtigerWebserviceObject
	 */
	static function fromQuery($adb,$query){
		$moduleRegex = "/[fF][rR][Oo][Mm]\s+([^\s;]+)/";
		$matches = array();
		$found = preg_match($moduleRegex,$query,$matches);
		if($found === 1){
			return VtigerWebserviceObject::fromName($adb,trim($matches[1]));
		}
		throw new WebServiceException(WebServiceErrorCode::$ACCESSDENIED,"Permission to perform the operation is denied for query");
	}
	
	/**
	 * @return string
	 */
	public function getEntityName(){
		return $this->name;
	}
	
	/**
	 * @return int|string
	 */
	public function getEntityId(){
		return $this->id;
	}
	
	/**
	 * @return string
	 */
	public function getHandlerPath(){
		return $this->handlerPath;
	}
	
	/**
	 * @return string
	 */
	public function getHandlerClass(){
		return $this->handlerClass;
	}
	
}
?>