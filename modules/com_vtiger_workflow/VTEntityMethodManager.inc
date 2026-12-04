<?php
/*+*******************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ******************************************************************************/
require_once("include/events/SqlResultIterator.inc");
class VTEntityMethodManager{
	
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var PearDatabase */
	public $adb;

	/**
	 * @param PearDatabase $adb
	 */
	function __construct($adb){
		$this->adb = $adb;
	}
	
	
	/**
	 * @param string $moduleName
	 * @param string $methodName
	 * @param string $functionPath
	 * @param string $functionName
	 * @return void
	 */
	function addEntityMethod($moduleName, $methodName, $functionPath, $functionName){
		$adb = $this->adb;
		$id = $adb->getUniqueId("com_vtiger_workflowtasks_entitymethod");
		$adb->pquery("insert into com_vtiger_workflowtasks_entitymethod (workflowtasks_entitymethod_id, module_name, function_path, function_name, method_name) values (?,?,?,?,?)", array($id, $moduleName, $functionPath, $functionName, $methodName));
	}
	
	
	
	/**
	 * @param VTWorkflowEntity $entityData
	 * @param string|null $methodName
	 * @return void
	 */
	function executeMethod($entityData, $methodName){
		$adb = $this->adb;
		$moduleName = $entityData->getModuleName();
		$result = $adb->pquery("select function_path, function_name from com_vtiger_workflowtasks_entitymethod where module_name=? and method_name=?", array($moduleName, $methodName));
		if($adb->num_rows($result)!=0){
			/** @var array{function_path: string, function_name: string} $data 1 行以上あるので false にならない。登録時に必ず入れている */
			$data = $adb->raw_query_result_rowdata($result, 0);
			$functionPath = $data['function_path'];
			$functionName = $data['function_name'];
			require_once($functionPath);
			if (!is_callable($functionName)) {
				// 登録された関数が無いときは、以前も未定義の関数の呼び出しで止まっていた
				throw new Exception('Entity method function not found: ' . $functionName);
			}
			$functionName($entityData);
		}
	}
	
	/**
	 * @param string $moduleName
	 * @return list<string|null>
	 */
	function methodsForModule($moduleName){
		$adb = $this->adb;
		$result = $adb->pquery("select method_name from com_vtiger_workflowtasks_entitymethod where module_name=?", array($moduleName));
		$it = new SqlResultIterator($adb, $result);
		$methodNames = array();
		foreach($it as $row){
			/** @var SqlResultIteratorRow $row */
			$methodNames[] = $row->get('method_name');
		}
		return $methodNames;
	}
	/*
	private function methodExists($object, $methodName){
		$className = get_class($object);
		$class = new ReflectionClass($className);
		$methods = $class->getMethods();
		foreach($methods as $method){
			if($method->getName()==$methodName){
				return true;
			}
		}
		return false;
	}*/

	/**
	 * Function to remove workflowtasks entity method 
	 * @param string $moduleName Module Name
	 * @param string $methodName Entity Method Name.
	 * @return void
	 */
	function removeEntityMethod($moduleName, $methodName){
		$adb = $this->adb;
		$adb->pquery("DELETE FROM com_vtiger_workflowtasks_entitymethod WHERE module_name = ? and method_name= ?", array($moduleName, $methodName));
	}
}
?>