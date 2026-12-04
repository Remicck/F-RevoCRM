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

class Mobile_WS_FetchRecord extends Mobile_WS_Controller {
	
	/** @var string|false */
	private $module = false;
	
	/** @var array<int|string, string> */
	protected $resolvedValueCache = array();
	
	/**
	 * @param string $recordid
	 * @return string|false
	 */
	protected function detectModuleName($recordid) {
		if($this->module === false) {
			$this->module = Mobile_WS_Utils::detectModulenameFromRecordId($recordid);
		}
		return $this->module;
	}
	
	/**
	 * サブクラス（Mobile_WS_SaveRecord）は false を返すことがある
	 * @return array<string, mixed>|false
	 */
	protected function processRetrieve(Mobile_API_Request $request) {
		$current_user = $this->getLoggedInUser();

		$recordid = $request->get('record');
		if($request->get('view_mode') == 'web'){
			$module = $request->get('module');
			// モジュール名は文字列、レコード ID は数値か文字列で届く
			if (!is_string($module) || !(is_int($recordid) || is_string($recordid))) {
				throw new Exception('Invalid record');
			}
			$recordid = vtws_getWebserviceEntityId($module, $recordid);
		}
		// webservice のレコード ID は文字列
		if (!is_string($recordid)) {
			throw new Exception('Invalid record');
		}
		$record = vtws_retrieve($recordid, $current_user);
		
		return $record;
	}
	
	/**
	 * @return Mobile_API_Response
	 */
	function process(Mobile_API_Request $request) {
		$current_user = $this->getLoggedInUser();
		$mode = $request->get('mode');
		if(!empty($mode) && is_string($mode) && method_exists($this, $mode)) {
			$result = $this->$mode($request);
			
			$response = new Mobile_API_Response();
			$response->setResult($result);
        
			return $response;
		}
		else{
			$record = $this->processRetrieve($request);
		
			// 取得できなかったとき（false）は解決するものが無い
			if ($record !== false) {
				$this->resolveRecordValues($record, $current_user);
			}
		
			$response = new Mobile_API_Response();
			$response->setResult(array('record' => $record));
		
			return $response;
		}
	}
	
	/**
	 * @param array<string, mixed> $record
	 * @param Users $user
	 * @param bool $ignoreUnsetFields
	 * @return array<string, mixed>|null
	 */
	public function resolveRecordValues(&$record, $user, $ignoreUnsetFields=false) {
		if(empty($record)) return $record;

		$recordId = $record['id'];
		$module = is_string($recordId) ? $this->detectModuleName($recordId) : false;
		// モジュールが分からないときは解決する項目が無い
		if ($module === false) {
			return null;
		}
        $fieldnamesToResolve = Mobile_WS_Utils::detectFieldnamesToResolve($module);
		
		if(!empty($fieldnamesToResolve)) {
			foreach($fieldnamesToResolve as $resolveFieldname) {
				if ($ignoreUnsetFields === false || isset($record[$resolveFieldname])) {
					/** @var string|null $fieldvalueid 参照項目の値（webservice ID） */
					$fieldvalueid = $record[$resolveFieldname];
					$fieldvalue = $this->fetchRecordLabelForId($fieldvalueid, $user);
					$record[$resolveFieldname] = array('value' => $fieldvalueid, 'label'=>decode_html($fieldvalue));
				}
			}
		}
		return null;
	}
	
	/**
	 * @param string|null $id webservice ID
	 * @param Users $user
	 * @return string
	 */
	function fetchRecordLabelForId($id, $user) {
		$value = null;
		
		if (isset($this->resolvedValueCache[$id])) {
			$value = $this->resolvedValueCache[$id];
		} else if(!empty($id)) {
			$value = trim((string)vtws_getName($id, $user));
			$this->resolvedValueCache[$id] = $value;
		} else {
			$value = $id;
		}
		return decode_html($value);
	}
	
	/**
	 * @return array<string, array{count: mixed, relatedModule: mixed}>
	 */
	function getRelatedRecordCount(Mobile_API_Request $request) {
		$record = $request->get('record');
		$module = $request->get('module');
        global $currentModule;
        $currentModule = $module;
        
		$parentModuleModel = Vtiger_Module_Model::getInstance($module);
        $parentRecordModel = Vtiger_Record_Model::getInstanceById($record, $parentModuleModel);
        $relationModels = $parentModuleModel->getRelations();
        $relatedRecordsCount = array();
		
		foreach($relationModels as $relation) {
            $relatedModuleName = $relation->get('relatedModuleName');
            if($relatedModuleName === 'ModTracker') {
                continue;
            }
            $relationId = $relation->getId();
			$relationListView = Vtiger_RelationListView_Model::getInstance($parentRecordModel, $relatedModuleName, $relation->get('label'));
			$count = $relationListView->getRelatedEntriesCount();
			$relatedLabel = vtranslate($relation->get('label'), $relatedModuleName);
			$relatedRecordsCount[$relatedLabel] = array('count'=>$count,'relatedModule'=>$relatedModuleName);
        }

		return $relatedRecordsCount;
	}
}
