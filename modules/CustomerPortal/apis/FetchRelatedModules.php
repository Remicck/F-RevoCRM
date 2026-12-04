<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class CustomerPortal_FetchRelatedModules extends CustomerPortal_API_Abstract {

	/**
	 * @return CustomerPortal_API_Response
	 */
	function process(CustomerPortal_API_Request $request) {
		$current_user = $this->getActiveUser();
		$response = new CustomerPortal_API_Response();

		if ($current_user) {
			$module = $request->getString("module");

			if (!CustomerPortal_Utils::isModuleActive($module)) {
				throw new Exception("Module not accessible", 1412);
			}
			global $adb;
			$sql = "SELECT  vtiger_customerportal_relatedmoduleinfo.relatedmodules FROM  vtiger_customerportal_relatedmoduleinfo 
                    INNER JOIN vtiger_tab ON  vtiger_customerportal_relatedmoduleinfo.tabid = vtiger_tab.tabid 
                    WHERE vtiger_tab.name= ?";
			$result = $adb->pquery($sql, array($module));
			if ($adb->num_rows($result) > 0) {
				$relatedModulesJSON = $adb->query_result($result, 0, 'relatedmodules');
				/** @var list<array{name: string, value: mixed}> $data ポータルの設定画面で保存した関連モジュールの JSON */
				$data = Zend_Json::decode(decode_html($relatedModulesJSON));
				$relatedModules = array();
				foreach ($data as $module) {
					if ($module["value"] == 1 && CustomerPortal_Utils::isModuleActive($module["name"])) {
						$relatedModules[] = $module["name"];
					}
				}
				$response->setResult($relatedModules);
			}
		}
		return $response;
	}

}
