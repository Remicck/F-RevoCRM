<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class PDFTemplates_ShowTemplateContent_Action extends Vtiger_Action_Controller {

	function __construct() {
		$this->exposeMethod('getContent');
	}

    public function checkPermission($request) {
        $moduleName = $request->getModule();
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
        if(!$moduleModel->isActive()){
            return false;
        }
        return true;
    }
    
	/**
	 * @return void
	 */
	public function process(Vtiger_Request $request) {
		$mode = $request->getMode();
		if (!empty($mode)) {
			$this->invokeExposedMethod($mode, $request);
		} else {
			throw new Exception("Invalid Mode");
		}
	}

	/**
	 * @return void
	 */
	public function getContent(Vtiger_Request $request) {
		$response = new Vtiger_Response();
		$recordId = $request->get('record');
		$recordModel = PDFTemplates_Record_Model::getInstanceById($recordId);
		/** @var string|null $body vtiger_pdftemplates.body の値 */
		$body = $recordModel->get('body');
		$response->setResult(array("content" => decode_html($body)));
		$response->emit();
	}

}
