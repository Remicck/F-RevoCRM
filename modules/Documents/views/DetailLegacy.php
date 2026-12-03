<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

require_once 'modules/Documents/utils/FolderPermission.php';

class Documents_DetailLegacy_View extends Vtiger_Detail_View {

	/**
	 * フォルダ権限を確認する（標準の権限判定はフォルダを見ない）
	 */
	public function checkPermission(Vtiger_Request $request) {
		parent::checkPermission($request);
		Documents_FolderPermission::checkRequestAccess($request);
		return true;
	}

	/**
	 * @return void
	 * @param bool $display
	 */
	function preProcess(Vtiger_Request $request, $display = true) {
		$viewer = $this->getViewer($request);
		$viewer->assign('NO_SUMMARY', true);
		parent::preProcess($request);
	}
	
	/**
	 * Function to get Ajax is enabled or not
	 * @param Vtiger_Record_Model $recordModel record model
	 * @return bool true/false
	 */
	public function isAjaxEnabled($recordModel) {
		return true;
	}

	/**
	 * Function shows basic detail for the record
	 * @param Vtiger_Request $request
	 * @return string|bool 詳細の HTML
	 */
	function showModuleBasicView($request) {
		return $this->showModuleDetailView($request);
	}

}