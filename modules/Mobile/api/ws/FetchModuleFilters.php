<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
class Mobile_WS_FetchModuleFilters extends Mobile_WS_Controller {
	
	/**
	 * @return Mobile_API_Response
	 */
	function process(Mobile_API_Request $request) {
		$module = $request->get('module');
		// モジュール名は文字列で届く
		if (!is_string($module)) {
			throw new Exception('Invalid module');
		}
		$current_user = $this->getLoggedInUser();

		$allFilters = CustomView_Record_Model::getAllByGroup($module);
		unset($allFilters['Public']);
		$result = array();
		if($allFilters) {
			foreach($allFilters as $group => $filters) {
				$result[$group] = array();
				foreach($filters as $filter) {
					$result[$group][] = array('id'=>$filter->get('cvid'), 'name'=>$filter->get('viewname'), 'default'=>$filter->isDefault()); 
				}
			}
		}
		$response = new Mobile_API_Response();
		$response->setResult(array('filters'=>$result, 'moduleLabel' => vtranslate($module, $module)));
		return $response;
	}

	/**
	 * @param array<int|string, string|null> $resultrow PearDatabase::fetch_array() の行
	 * @return array<string, mixed>
	 */
	protected function prepareFilterDetailUsingResultRow($resultrow) {
		$filter = array();
		$filter['cvid'] = $resultrow['cvid'];
		$filter['viewname'] = decode_html($resultrow['viewname']);
		$filter['setdefault'] = $resultrow['setdefault'];
		$filter['setmetrics'] = $resultrow['setmetrics'];
		$filter['moduleName'] = decode_html($resultrow['entitytype']);
		$filter['status']     = decode_html($resultrow['status']);
		$filter['userName']   = decode_html($resultrow['user_name']);
		return $filter;
	}
}