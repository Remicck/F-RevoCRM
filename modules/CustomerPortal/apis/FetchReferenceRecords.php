<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class CustomerPortal_FetchReferenceRecords extends CustomerPortal_API_Abstract {

	/**
	 * @return CustomerPortal_API_Response
	 */
	function process(CustomerPortal_API_Request $request) {
		$result = null;
		$response = new CustomerPortal_API_Response();
		$current_user = $this->getActiveUser();

		if ($current_user) {
			$customerId = $this->getAuthenticatedCustomerId();
			$contactWebserviceId = vtws_getWebserviceEntityId('Contacts', $customerId);
			$module = $request->getString('module');
			$searchKey = $request->getString('searchKey');

			if (!CustomerPortal_Utils::isModuleActive($module)) {
				throw new Exception("Module not accessible", 1412);
			}

			$describe = vtws_describe($module, $current_user);
			/** @var string $labelFields ラベルに使う項目名をカンマでつないだもの */
			$labelFields = $describe['labelFields'];
			$sql = sprintf("SELECT %s FROM %s ", $labelFields, $module);
			$labelFieldsArray = explode(',', $labelFields);

			if (!empty($searchKey)) {
				$sql .= "WHERE ";
				foreach ($labelFieldsArray as $labelField) {
					$sql .= $labelField . " LIKE '%" . $searchKey . "%' OR ";
				}
				$sql = rtrim($sql, ' OR ');
			}
			$accountId = $this->getParent($contactWebserviceId);
			$mode = CustomerPortal_Settings_Utils::getDefaultMode($module);
			$relatedId = null;
			$referenceRecords = array();
			if ($mode == 'mine') {
				$relatedId = $contactWebserviceId;
				$result = vtws_query_related($sql, $relatedId, (string) CustomerPortal_Utils::getRelatedModuleLabel($module), $current_user);
			} else if ($mode == 'all') {
				if (in_array($module, array('Products', 'Services'))) {
					$sql = $sql . ';';
					$result = vtws_query($sql, $current_user);
				} else {
					if (!empty($accountId)) {
						$relatedId = $accountId;
					} else {
						$relatedId = $contactWebserviceId;
					}
					$result = vtws_query_related($sql, $relatedId, (string) CustomerPortal_Utils::getRelatedModuleLabel($module), $current_user);
				}
			}

			// クエリの解析に失敗したとき（文字列が返る）や mode が無いときは空のまま返す
			if (is_array($result)) {
				foreach ($result as $value) {
					$record = array('label' => '');
					foreach ($labelFieldsArray as $labelField) {
						/** @var string|null $labelValue */
						$labelValue = $value[$labelField];
						/** @var string $recordId */
						$recordId = $value['id'];
						$record['label'].= ' ' . decode_html($labelValue);
						$record['id'] = decode_html($recordId);
					}
					$referenceRecords[] = $record;
				}
			}
			$response->setResult($referenceRecords);
		}
		return $response;
	}

}
