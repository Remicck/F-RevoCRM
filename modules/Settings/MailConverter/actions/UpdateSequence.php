<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class Settings_MailConverter_UpdateSequence_Action extends Settings_Vtiger_Index_Action {

	/**
	 * @return bool
	 */
	public function checkPermission(Vtiger_Request $request) {
		parent::checkPermission($request);
		$scannerId = $request->get('scannerId');

		if (!$scannerId) {
			throw new AppException(vtranslate('LBL_PERMISSION_DENIED', $request->getModule(false)));
		}
		// 親（Settings_Vtiger_Index_View::checkPermission()）と同じく true を返す。呼び出し元（WebUI）は戻り値を使わない
		return true;
	}

	/**
	 * @return void
	 */
	public function process(Vtiger_Request $request) {
		$qualifiedModuleName = $request->getModule(false);
		$scannerId = $request->get('scannerId');
		$sequencesList = $request->get('sequencesList');

		$scannerModel = Settings_MailConverter_Record_Model::getInstanceById($scannerId);
		// 見つからないときは以前は false のメソッド呼び出しで Error になっていた
		if (!$scannerModel) {
			throw new AppException(vtranslate('LBL_RECORD_NOT_FOUND'));
		}

		$response = new Vtiger_Response();
		if ($sequencesList) {
			$scannerModel->updateSequence($sequencesList);
			$response->setResult(vtranslate('LBL_SEQUENCE_UPDATED_SUCCESSFULLY', $qualifiedModuleName));
		} else {
			$response->setError(vtranslate('LBL_RULES_SEQUENCE_INFO_IS_EMPTY', $qualifiedModuleName));
		}

		$response->emit();
	}
        
        /**
         * @return void
         */
        public function validateRequest(Vtiger_Request $request) { 
            $request->validateWriteAccess(); 
        } 
}