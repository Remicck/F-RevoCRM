<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class Settings_MailConverter_DeleteMailBox_Action extends Settings_Vtiger_Index_Action {

	/**
	 * @return bool
	 */
	public function checkPermission(Vtiger_Request $request) {
		parent::checkPermission($request);
		$recordId = $request->get('record');

		if (!$recordId) {
			throw new AppException(vtranslate('LBL_PERMISSION_DENIED', $request->getModule(false)));
		}
		// 親（Settings_Vtiger_Index_View::checkPermission()）と同じく true を返す。呼び出し元（WebUI）は戻り値を使わない
		return true;
	}

	/**
	 * @return void
	 */
	public function process(Vtiger_Request $request) {
		$recordId = $request->get('record');
		$qualifiedModuleName = $request->getModule(false);
        
		$recordModel = Settings_MailConverter_Record_Model::getInstanceById($recordId);
		// 見つからないときは以前は false のメソッド呼び出しで Error になっていた
		if (!$recordModel) {
			throw new AppException(vtranslate('LBL_RECORD_NOT_FOUND'));
		}
		$recordModel->delete();

		$response = new Vtiger_Response();
        $result = array('message' => vtranslate('LBL_DELETED_SUCCESSFULLY', $qualifiedModuleName));
        $result['id'] = $recordId;
		$response->setResult($result);
		$response->emit();
	}
        
        /**
         * @return void
         */
        public function validateRequest(Vtiger_Request $request) { 
            $request->validateWriteAccess(); 
        }
}