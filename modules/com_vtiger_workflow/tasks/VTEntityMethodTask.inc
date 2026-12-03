<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
require_once('modules/com_vtiger_workflow/VTEntityMethodManager.inc');
class VTEntityMethodTask extends VTTask{
	
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var string|null */
	public $methodName;

	/** @var bool */
	public $executeImmediately = true;
	
	/**
	 * @return list<string>
	 */
	public function getFieldNames(){return array('methodName');}
	/**
	 * @param VTWorkflowEntity $entityData
	 * @return void
	 */
	public function doTask($entityData){
		global $adb;
		$emm = new VTEntityMethodManager($adb);
		$emm->executeMethod($entityData, $this->methodName);
	}
}
?>