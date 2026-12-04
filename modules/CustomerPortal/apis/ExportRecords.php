<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class CustomerPortal_ExportRecords extends CustomerPortal_API_Abstract {

	/**
	 * @return CustomerPortal_API_Response|null
	 */
	function process(CustomerPortal_API_Request $request) {
		$groupConditionsBy = null;
		$moduleLabel = null;
		$parentId = null;
		$response = new CustomerPortal_API_Response();
		$current_user = $this->getActiveUser();
		$db = PearDatabase::getInstance();
		if ($current_user) {
			$customerId = $this->getAuthenticatedCustomerId();
			$contactWebserviceId = vtws_getWebserviceEntityId('Contacts', $customerId);
			$accountId = $this->getParent($contactWebserviceId);
			$mode = $request->getString('mode');
			$module = $request->getString('module');
			$fieldsArray = $request->getString('fields');
			$fieldsArray = Zend_Json::decode($fieldsArray);
			// 検索条件は「項目名 => 値」の JSON で送られる
			if ($fieldsArray !== null && !is_array($fieldsArray)) {
				throw new Exception("Invalid fields", 1412);
			}

			//validate module with portal settings
			if (!CustomerPortal_Utils::isModuleActive($module)) {
				throw new Exception("Module not accessible", 1412);
			}

			//validate filter fields with portal settings
			$activeFields = CustomerPortal_Utils::getActiveFields($module);
			if ($fieldsArray !== null) {
				foreach ($fieldsArray as $key => $value) {
					if (!in_array($key, $activeFields)) {
						throw new Exception($key." is not accessible.", 1412);
					}
				}
			}

			$fields = $fields = implode(',', $activeFields);
			if (empty($mode)) {
				$mode = CustomerPortal_Settings_Utils::getDefaultMode($module);
			}
			if ($mode == 'all' && in_array($module, array('Products', 'Services'))) {
				$countSql = sprintf('SELECT count(*) FROM %s;', $module);
				$countResult = CustomerPortal_Utils::ensureQueryResult(vtws_query($countSql, $current_user));
				/** @var int|numeric-string $count 件数（count(*)） */
				$count = $countResult[0]['count'];
			} else {
				//setting parentId based on mode
				$parentId = null;
				if ($mode == 'mine') {
					$parentId = $contactWebserviceId;
				} else if ($mode == 'all') {
					if (!empty($accountId)) {
						if (CustomerPortal_Settings_Utils::getDefaultMode($module) == 'all')
							$parentId = $accountId;
						else
							$parentId = $contactWebserviceId;
					}
					else {
						$parentId = $contactWebserviceId;
					}
				}
				$groupConditionsBy = $request->getString('groupConditions');
				if (empty($groupConditionsBy))
					$groupConditionsBy = 'AND';
				$countSql = sprintf('SELECT count(*) FROM %s', $module);

				if (!empty($fieldsArray)) {
					$countSql = sprintf('SELECT count(*) FROM %s WHERE ', $module);
					foreach ($fieldsArray as $key => $value) {
						if (!is_scalar($value) && $value !== null) {
							throw new Exception("Invalid fields", 1412);
						}
						$value = (string) preg_replace('/[\']/', "''", (string) $value);
						$value = (string) preg_replace('/["]/', '""', $value);
						$countSql.= $key.'=\''.$value."' ".$groupConditionsBy." ";
					}
					$countSql = CustomerPortal_Utils::str_replace_last($groupConditionsBy, '', $countSql);
				}
				$moduleLabel = (string) CustomerPortal_Utils::getRelatedModuleLabel($module);
				if ($parentId === null) {
					// mode が mine・all 以外のときは、vtws_query_related() に null を渡したときと同じ例外にする
					throw new WebServiceException(WebServiceErrorCode::$ACCESSDENIED, "Permission to perform the operation is denied for id");
				}
				$countResult = CustomerPortal_Utils::ensureQueryResult(vtws_query_related($countSql, $parentId, $moduleLabel, $current_user));
				/** @var int|numeric-string $count 件数（count(*)） */
				$count = $countResult[0]['count'];
			}
			//vtws_query gives max of 100 records per request.loop for records if more than 100
			$pageLimit = 100;
			$loopCount = $count / $pageLimit;
			$records = array();

			for ($i = 0; $i < $loopCount; $i++) {
				if (!empty($fieldsArray)) {
					$sql = sprintf('SELECT %s FROM %s WHERE ', $fields, $module);
					foreach ($fieldsArray as $key => $value) {
						if (!is_scalar($value) && $value !== null) {
							throw new Exception("Invalid fields", 1412);
						}
						$value = (string) preg_replace('/[\']/', "''", (string) $value);
						$value = (string) preg_replace('/["]/', '""', $value);
						$sql.= $key.'=\''.$value."' ".$groupConditionsBy." ";
					}
					$sql = CustomerPortal_Utils::str_replace_last((string) $groupConditionsBy, '', $sql);
				} else {
					$sql = sprintf('SELECT %s FROM %s', $fields, $module);
				}
				$filterClause = sprintf(" LIMIT %s,%s", $i * $pageLimit, $pageLimit);
				if ($mode == 'all' && in_array($module, array('Products', 'Services'))) {
					$result = CustomerPortal_Utils::ensureQueryResult(vtws_query($sql.' '.$filterClause.';', $current_user));
				} else {
					// この分岐では、件数を数えたときに $parentId・$moduleLabel を設定済み
					$result = CustomerPortal_Utils::ensureQueryResult(vtws_query_related($sql, (string) $parentId, (string) $moduleLabel, $current_user, $filterClause));
				}
				// process result
				foreach ($result as $key => $recordValues) {
					$records[] = CustomerPortal_Utils::resolveRecordValues($recordValues);
				}
			}
			$response->setResult($records);
			return $response;
		}
		return null;
	}

}
