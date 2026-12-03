<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class Settings_Vtiger_UI5Embed_View extends Settings_Vtiger_Index_View {

	/**
	 * 埋め込む画面の URL。子クラス（ListUI5 など）が上書きする
	 * （元はこのクラスに無く、このビューを直接開くと未定義メソッドのエラーになっていた）
	 * @return string|null
	 */
	protected function getUI5EmbedURL(Vtiger_Request $request) {
		return null;
	}
	
	/**
	 * @return void
	 */
	public function process(Vtiger_Request $request) {
		$qualifiedModuleName = $request->getModule(false);
		
		$viewer = $this->getViewer($request);
		$viewer->assign('UI5_URL', $this->getUI5EmbedURL($request));
		$viewer->view('UI5EmbedView.tpl', $qualifiedModuleName);
	}
}
