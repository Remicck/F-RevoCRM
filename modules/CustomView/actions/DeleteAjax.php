<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class CustomView_DeleteAjax_Action extends Vtiger_Action_Controller {

	/**
	 * @return array<int, array<string, mixed>>
	 */
	public function requiresPermission(\Vtiger_Request $request) {
		$permissions = parent::requiresPermission($request);
		$permissions[] = array('module_parameter' => 'sourceModule', 'action' => 'DetailView');
		return $permissions;
	}
	
	public function checkPermission(Vtiger_Request $request) {
		return parent::checkPermission($request);
	}
	
	/**
	 * @return bool
	 */
	function preProcess(Vtiger_Request $request) {
		return true;
	}

	/**
	 * @return bool
	 */
	function postProcess(Vtiger_Request $request) {
		return true;
	}

	/**
	 * @return void
	 */
	public function process(Vtiger_Request $request) {
		$customViewModel = CustomView_Record_Model::getInstanceById($request->get('record'));
		// 見つからないときは、元のコードと同じく次のメソッド呼び出しの時点の Error で止める
		if ($customViewModel === null) {
			throw new Error('Call to a member function getOwnerId() on null');
		}
		$customViewOwner = $customViewModel->getOwnerId();
		$currentUser = Users_Record_Model::getCurrentUserModel();
		if ((!$currentUser->isAdminUser()) && ($customViewOwner != $currentUser->getId())) {
			throw new AppException(vtranslate('LBL_PERMISSION_DENIED'));
		}
		$customViewModel->delete();
	}
    
    /**
     * @return void
     */
    public function validateRequest(Vtiger_Request $request) {
        $request->validateWriteAccess();
    }
}
