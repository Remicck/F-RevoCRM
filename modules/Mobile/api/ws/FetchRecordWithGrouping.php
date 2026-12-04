<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
include_once 'include/Webservices/Retrieve.php';
include_once dirname(__FILE__) . '/FetchRecord.php';
include_once 'include/Webservices/DescribeObject.php';

/**
 * @phpstan-import-type MobileDescribeInfo from Mobile_WS_Utils
 * @phpstan-import-type MobileDescribeField from Mobile_WS_Utils
 */
class Mobile_WS_FetchRecordWithGrouping extends Mobile_WS_FetchRecord {
	
	/** @var MobileDescribeInfo|false */
	private $_cachedDescribeInfo = false;
	/** @var array<string, MobileDescribeField>|false */
	private $_cachedDescribeFieldInfo = false;
	
	/**
	 * @param MobileDescribeInfo $describeInfo
	 * @return void
	 */
	protected function cacheDescribeInfo($describeInfo) {
		$this->_cachedDescribeInfo = $describeInfo;
		$this->_cachedDescribeFieldInfo = array();
		if(!empty($describeInfo['fields'])) {
			foreach($describeInfo['fields'] as $describeFieldInfo) {
				$this->_cachedDescribeFieldInfo[$describeFieldInfo['name']] = $describeFieldInfo;
			}
		}
	}
	
	/**
	 * @return MobileDescribeInfo|false
	 */
	protected function cachedDescribeInfo() {
		return $this->_cachedDescribeInfo;
	}
	
	/**
	 * @param string $fieldname
	 * @return MobileDescribeField|false
	 */
	protected function cachedDescribeFieldInfo($fieldname) {
		if ($this->_cachedDescribeFieldInfo !== false) {
			if(isset($this->_cachedDescribeFieldInfo[$fieldname])) {
				return $this->_cachedDescribeFieldInfo[$fieldname];
			}
		}
		return false;
	}
	
	/**
	 * @param string $module
	 * @return list<string>
	 */
	protected function cachedEntityFieldnames($module) {
		$describeInfo = $this->cachedDescribeInfo();
		// 項目情報を取得していないときは空の項目名を 1 つ返す（explode(',', '') と同じ）
		if ($describeInfo === false) {
			return array('');
		}
		$labelFields = $describeInfo['labelFields'];
		return explode(',', $labelFields);
	}
	
	/**
	 * @return bool|int
	 */
	protected function isTemplateRecordRequest(Mobile_API_Request $request) {
		$recordid = $request->get('record');
		return (is_string($recordid) && preg_match("/([0-9]+)x0/", $recordid));
	}
	
	/**
	 * @return array<string, mixed>|false
	 */
	protected function processRetrieve(Mobile_API_Request $request) {
		$recordid = $request->get('record');

		// Create a template record for use 
		if (is_string($recordid) && $this->isTemplateRecordRequest($request)) {
			$current_user = $this->getLoggedInUser();
			
			$module = $this->detectModuleName($recordid);
			// モジュールが分からないときは vtws_describe() と同じ例外にする
			if ($module === false) {
				throw new WebServiceException(WebServiceErrorCode::$ACCESSDENIED, "Permission to perform the operation is denied for name : ");
			}
		 	/** @var MobileDescribeInfo $describeInfo */
		 	$describeInfo = vtws_describe($module, $current_user);
		 	Mobile_WS_Utils::fixDescribeFieldInfo($module, $describeInfo);

		 	$this->cacheDescribeInfo($describeInfo);

			$templateRecord = array();
			foreach($describeInfo['fields'] as $describeField) {
				$templateFieldValue = '';
				if (isset($describeField['type']['defaultValue'])) {
					$templateFieldValue = $describeField['type']['defaultValue'];
				} else if (isset($describeField['default'])) {
					$templateFieldValue = $describeField['default'];
				}
				$templateRecord[$describeField['name']] = $templateFieldValue;
			}
			if (isset($templateRecord['assigned_user_id'])) {
				$templateRecord['assigned_user_id'] = sprintf("%sx%s", Mobile_WS_Utils::getEntityModuleWSId('Users'), $current_user->id);
			} 
			// Reset the record id
			$templateRecord['id'] = $recordid;
			
			return $templateRecord;
		}
		
		// Or else delgate the action to parent
		return parent::processRetrieve($request);
	}
	
	function process(Mobile_API_Request $request) {
		$response = parent::process($request);
		return $this->processWithGrouping($request, $response);
	}
	
	/**
	 * @param Mobile_API_Response $response
	 * @return Mobile_API_Response
	 */
	protected function processWithGrouping(Mobile_API_Request $request, $response) {
		$isTemplateRecord = $this->isTemplateRecordRequest($request);
		$result = $response->getResult();
		
		// 結果にレコードが無いとき（mode を指定したときの結果など）は空のレコードとして扱う
		/** @var array<string, mixed> $resultRecord 項目名 => 値 */
		$resultRecord = (is_array($result) && isset($result['record']) && is_array($result['record'])) ? $result['record'] : array();
		$recordId = $resultRecord['id'] ?? null;
		$module = $this->detectModuleName(is_string($recordId) ? $recordId : '');
		// モジュールが分からないときは空のモジュール名として扱う（項目のグループは見つからない）
		if ($module === false) {
			$module = '';
		}
		
		$modifiedRecord = $this->transformRecordWithGrouping($resultRecord, $module, $isTemplateRecord);
		$response->setResult(array('record' => $modifiedRecord));
		
		return $response;
	}
	
	/**
	 * @param array<string, mixed> $resultRecord
	 * @param bool|int $isTemplateRecord
	 * @param string $module
	 * @return array<string, mixed>
	 */
	protected function transformRecordWithGrouping($resultRecord, $module, $isTemplateRecord=false) {
		$current_user = $this->getLoggedInUser();

		$moduleFieldGroups = Mobile_WS_Utils::gatherModuleFieldGroupInfo($module);

		$modifiedResult = array();
		
		$blocks = array(); $labelFields = false;
		foreach($moduleFieldGroups as $blocklabel => $fieldgroups) {
			$fields = array();
			foreach($fieldgroups as $fieldname => $fieldinfo) {
				// Pickup field if its part of the result
				if(isset($resultRecord[$fieldname])) {
					$field = array(
						'name'  => $fieldname,
						'value' => $resultRecord[$fieldname],
						'label' => $fieldinfo['label'],
						'uitype'=> $fieldinfo['uitype'] 
					);
					
					// Template record requested send more details if available
					if ($isTemplateRecord) {
						$describeFieldInfo = $this->cachedDescribeFieldInfo($fieldname);
						if ($describeFieldInfo) {
							foreach($describeFieldInfo as $k=>$v) {
								if (isset($field[$k])) continue;
								$field[$k] = $v;
							}
						}
						// Entity fieldnames
						$labelFields = $this->cachedEntityFieldnames($module);
					}
					// Fix the assigned to uitype
					if ($field['uitype'] == '53') {
						$field['type']['defaultValue'] = array('value' => "19x{$current_user->id}", 'label' => $current_user->column_fields['last_name']);
					} else if($field['uitype'] == '117') {
						$field['type']['defaultValue'] = $field['value'];
					}
               		// Special case handling to pull configured Terms & Conditions given through webservices.
					else if($field['name'] == 'terms_conditions' && in_array($module, array('Quotes','Invoice', 'SalesOrder', 'PurchaseOrder'))){ 
                        $field['type']['defaultValue'] = $field['value'];
                    }
                    //Special case handling to set defaultValue for visibility field in calendar.
                    else if ($field['name'] == 'visibility' && in_array($module, array('Calendar','Events'))){
   						$field['type']['defaultValue'] = $field['value']; 
                    } else if(($field['type']['name'] ?? null) != 'reference') {
                        $field['type']['defaultValue'] = $field['default'] ?? null;
                    }
					$fields[] = $field;
				}
			}
			$blocks[] = array( 'label' => $blocklabel, 'fields' => $fields );
		}
		
		$modifiedResult = array('blocks' => $blocks, 'id' => $resultRecord['id']);
		if($labelFields) $modifiedResult['labelFields'] = $labelFields;
		
		if (isset($resultRecord['LineItems'])) {
			$modifiedResult['LineItems'] = $resultRecord['LineItems'];
		}
		
		return $modifiedResult;
	}
}
