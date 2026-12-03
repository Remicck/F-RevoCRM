<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class Settings_MailConverter_SaveRule_Action extends Settings_Vtiger_Index_Action {

	/**
	 * @return bool
	 */
	public function checkPermission(Vtiger_Request $request) {
		parent::checkPermission($request);
		$recordId = $request->get('record');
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
		$recordId = $request->get('record');
		$scannerId = $request->get('scannerId');
		$action = $request->get('action1');
		$request->set('action', $action);
		$qualifiedModuleName = $request->getModule(false);

		if ($recordId) {
			$recordModel = Settings_MailConverter_RuleRecord_Model::getInstanceById($recordId);
			// 見つからないときは以前は false のメソッド呼び出しで Error になっていた
			if (!$recordModel) {
				throw new AppException(vtranslate('LBL_RECORD_NOT_FOUND'));
			}
		} else {
			$recordModel = Settings_MailConverter_RuleRecord_Model::getCleanInstance($scannerId);
		}

		$recordModel->assignedTo = $request->get('assignedTo');
		$recordModel->cc = $request->get('cc');
		$recordModel->bcc = $request->get('bcc');
		$fieldsList = $recordModel->getFields();
		foreach ($fieldsList as $fieldName) {
			$recordModel->set($fieldName, $request->get($fieldName));
		}
		$recordModel->set('newAction', $request->get('action'));

		$ruleId = $recordModel->save();

		$response = new Vtiger_Response();
		$response->setResult(array('message' => vtranslate('LBL_SAVED_SUCCESSFULLY', $qualifiedModuleName), 'id' => $ruleId, 'scannerId' => $scannerId));
		$response->emit();
	}
        
        /**
         * @return void
         */
        public function validateRequest(Vtiger_Request $request) { 
            $request->validateWriteAccess(); 
        }
}