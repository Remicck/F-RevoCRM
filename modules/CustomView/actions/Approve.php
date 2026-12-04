<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class CustomView_Approve_Action extends Vtiger_Action_Controller {

	/**
	 * @return void
	 */
	public function process(Vtiger_Request $request) {
		$currentUser = Users_Record_Model::getCurrentUserModel();
		if($currentUser->isAdminUser()) {
			$customViewModel = CustomView_Record_Model::getInstanceById($request->get('record'));
			// 見つからないときは、元のコードと同じく次のメソッド呼び出しの時点の Error で止める
			if ($customViewModel === null) {
				throw new Error('Call to a member function getModule() on null');
			}
			$moduleModel = $customViewModel->getModule();
			$customViewModel->approve();
		} else {
			// 管理者でないときは $moduleModel が無く、下の getListViewUrl() の呼び出しで止まっていた
			throw new Error('Call to a member function getListViewUrl() on null');
		}
		$listViewUrl = $moduleModel->getListViewUrl();
		header("Location: $listViewUrl");
	}

	/**
	 * @return void
	 */
	public function validateRequest(Vtiger_Request $request) { 
		$request->validateWriteAccess(); 
	}
}
