<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class CustomerPortal_FetchRecord extends CustomerPortal_API_Abstract {

	/**
	 * @return array<string, mixed>|null
	 */
	protected function processRetrieve(CustomerPortal_API_Request $request) {
		global $adb;
		$parentId = $request->getString('parentId');
		$recordId = $request->getString('recordId');
		$module = VtigerWebserviceObject::fromId($adb, $recordId)->getEntityName();

		if (!CustomerPortal_Utils::isModuleActive($module)) {
			throw new Exception("Records not Accessible for this module", 1412);
		}

		if (!empty($parentId)) {
			if (!$this->isRecordAccessible($parentId)) {
				throw new Exception("Parent record not Accessible", 1412);
			}
			$relatedRecordIds = $this->relatedRecordIds($module, CustomerPortal_Utils::getRelatedModuleLabel($module), $parentId);

			if (!in_array($recordId, $relatedRecordIds)) {
				throw new Exception("Record not Accessible", 1412);
			}
		} else {
			if (!$this->isRecordAccessible($recordId, $module)) {
				throw new Exception("Record not Accessible", 1412);
			}
		}

		$fields = implode(',', CustomerPortal_Utils::getActiveFields($module));
		$sql = sprintf('SELECT %s FROM %s WHERE id=\'%s\';', $fields, $module, $recordId);
		$result = CustomerPortal_Utils::ensureQueryResult(vtws_query($sql, $this->getAuthenticatedUser()));
		// 該当するレコードが無いときは null
		return $result[0] ?? null;
	}

	/**
	 * @return CustomerPortal_API_Response|null
	 */
	function process(CustomerPortal_API_Request $request) {
		$response = new CustomerPortal_API_Response();
		$current_user = $this->getActiveUser();

		if ($current_user) {
			$record = $this->processRetrieve($request);

			$record = CustomerPortal_Utils::resolveRecordValues($record);
			$response->setResult(array('record' => $record));
		}
		return $response;
	}

}
