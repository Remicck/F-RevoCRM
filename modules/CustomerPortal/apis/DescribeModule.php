<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class CustomerPortal_DescribeModule extends CustomerPortal_API_Abstract {

	/**
	 * @return CustomerPortal_API_Response
	 */
	function process(CustomerPortal_API_Request $request) {
		$fieldList = null;
		$current_user = $this->getActiveUser();
		$response = new CustomerPortal_API_Response();

		if ($current_user) {
			$module = $request->getString('module');

			if (!CustomerPortal_Utils::isModuleActive($module)) {
				throw new Exception('Module not accessible', 1412);
			}

			$describeInfo = vtws_describe($module, $current_user);
			// Get active fields with read, write permissions
			$activeFields = CustomerPortal_Utils::getActiveFields($module, true);
			$activeFieldKeys = array_keys($activeFields);
			/** @var array<int, array{name: string, label: string, default?: string|null, type: array{name: string, picklistValues?: list<array{label: string, value: string}>, ...<string, mixed>}, ...<string, mixed>}> $describeFields VtigerModuleOperation::getDescribeFieldArray() が作る項目の情報 */
			$describeFields = $describeInfo['fields'];
			foreach ($describeFields as $key => $value) {
				if (!in_array($value['name'], $activeFieldKeys)) {
					unset($describeFields[$key]);
				} else {
					// Handling UTF-8 charecters in Picklist values
					// default は初期値がある項目だけに入る（無いときは null）
					$value['default'] = decode_html($value['default'] ?? null);
					if ($value['type']['name'] === 'picklist' || $value['type']['name'] === 'metricpicklist') {
						$pickList = $value['type']['picklistValues'] ?? null;

						if (is_array($pickList)) {
							foreach ($pickList as $pickListKey => $pickListValue) {
								$pickListValue['label'] = decode_html(vtranslate($pickListValue['value'], $module));
								$pickListValue['value'] = decode_html($pickListValue['value']);
								$pickList[$pickListKey] = $pickListValue;
							}
						}
						$value['type']['picklistValues'] = $pickList;
					} else if ($value['type']['name'] === 'time') {
						$value['default'] = Vtiger_Time_UIType::getTimeValueWithSeconds($value['default']);
					}
					$value['label'] = decode_html($value['label']);
					if ($activeFields[$value['name']]) {
						$value['editable'] = true;
					} else {
						$value['editable'] = false;
					}
					$describeFields[$key] = $value;

					$position = array_search($value['name'], $activeFieldKeys);
					$fieldList[$position] = $describeFields[$key];
				}
			}
			$describeInfo['fields'] = $describeFields;
			if ($fieldList) {
				unset($describeInfo['fields']);
				$describeInfo['fields'] = $fieldList;
			}

			$describeInfo['label'] = decode_html(vtranslate($describeInfo['label'], $module));
			$response->addToResult('describe', $describeInfo);
		}
		return $response;
	}

}
