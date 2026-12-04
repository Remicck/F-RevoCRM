<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
include_once 'include/Webservices/Delete.php';

class Mobile_WS_DeleteRecords extends Mobile_WS_Controller {
	
	/**
	 * @return Mobile_API_Response
	 */
	function process(Mobile_API_Request $request) {
		global $current_user;
		
		$current_user = $this->getLoggedInUser();
		$records = $request->get('records');
		if (empty($records)) {
			$records = array($request->get('record'));
		} else {
			// records は JSON 文字列で届く
			if (!is_string($records)) {
				throw new Exception('Invalid records');
			}
			$records = Zend_Json::decode($records);
		}
		// JSON が配列でなかったときは削除しない
		if (!is_array($records)) {
			$records = array();
		}
		$deleted = array();
		foreach($records as $record) {
			// レコード ID は数値か文字列
			if (!is_int($record) && !is_string($record)) {
				continue;
			}
			try {
				$recordModel = Vtiger_Record_Model::getInstanceById($record);
				$recordModel->delete();
				$result = true;
			} catch(Exception $e) {
				$result = false;
			}
			$deleted[$record] = $result;
		}
		
		$response = new Mobile_API_Response();
		$response->setResult(array('deleted' => $deleted));
		
		return $response;
	}
}