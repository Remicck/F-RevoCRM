<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class Documents_List_View extends Vtiger_Index_View {

	/**
	 * @return array<int, array<string, string>> 確認する権限（module_parameter・action・record_parameter）
	 */
	public function requiresPermission(Vtiger_Request $request) {
		$permissions = parent::requiresPermission($request);
		$permissions[] = array('module_parameter' => 'module', 'action' => 'DetailView');
		return $permissions;
	}

	public function checkPermission(Vtiger_Request $request) {
		return parent::checkPermission($request);
	}

	/**
	 * @return void
	 * @param bool $display
	 */
	public function preProcess(Vtiger_Request $request, $display = true) {
		parent::preProcess($request, $display);
	}

	/**
	 * 新UIではReact側に登録ボタンがあるため、ヘッダーの旧登録ドロップダウンを非表示にする
	 * @param Vtiger_Request $request
	 * @param Vtiger_Module_Model $moduleModel
	 * @return void
	 */
	public function setModuleInfo($request, $moduleModel) {
		parent::setModuleInfo($request, $moduleModel);
		$viewer = $this->getViewer($request);
		$viewer->assign('MODULE_BASIC_ACTIONS', array());
		$viewer->assign('MODULE_SETTING_ACTIONS', array());
	}

	/**
	 * @return void
	 */
	public function process(Vtiger_Request $request) {
		$viewer = $this->getViewer($request);
		$moduleName = $request->getModule();
		$currentUser = Users_Record_Model::getCurrentUserModel();

		$folderId = $request->get('folder_id', '');
		$viewMode = $request->get('view_mode', 'list');

		$viewer->assign('MODULE', $moduleName);
		$viewer->assign('CURRENT_USER_ID', $currentUser->getId());
		$viewer->assign('FOLDER_ID', $folderId);
		$viewer->assign('VIEW_MODE', $viewMode);

		$viewer->view('ListRedesign.tpl', $moduleName);
	}

	/**
	 * @return array<int|string, Vtiger_JsScript_Model>
	 */
	public function getHeaderScripts(Vtiger_Request $request) {
		return parent::getHeaderScripts($request);
	}

	/**
	 * @return bool
	 */
	public function validateRequest(Vtiger_Request $request) {
		return true;
	}
}
