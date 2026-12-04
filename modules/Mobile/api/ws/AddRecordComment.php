<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
include_once dirname(__FILE__) . '/SaveRecord.php';

class Mobile_WS_AddRecordComment extends Mobile_WS_SaveRecord {
	
	/**
	 * @return Mobile_API_Response|false
	 */
	function process(Mobile_API_Request $request) {
		$valuesJSON = $request->get('values','',false);
		// values は JSON 文字列で届く
		if (!is_string($valuesJSON)) {
			throw new Exception('Invalid values');
		}
		$values = Zend_Json::decode($valuesJSON);
		if (!is_array($values)) {
			$values = array();
		}
		
		$user = $this->getLoggedInUser();
		
		$targetModule = 'ModComments';
		
		$response = false;
			if (vtlib_isModuleActive($targetModule)) {
				$request->set('module', $targetModule);
				$values['assigned_user_id'] = sprintf('%sx%s', Mobile_WS_Utils::getEntityModuleWSId('Users'), $user->id);
            $request->set('values', Vtiger_Functions::jsonEncode($values) );
				$response = parent::process($request);
			}
        
		return $response;
	}
}