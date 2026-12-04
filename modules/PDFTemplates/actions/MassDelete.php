<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class PDFTemplates_MassDelete_Action extends Vtiger_Mass_Action {

	/**
	 * @return list<array<string, mixed>>
	 */
	public function requiresPermission(\Vtiger_Request $request) {
		return array();
	}

    public function checkPermission($request) {
        $moduleName = $request->getModule();
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
        if(!$moduleModel->isActive()){
            return false;
        }
        return true;
    }
    
	/**
	 * @return bool
	 */
	function preProcess(Vtiger_Request $request) {
		return true;
	}

	/**
	 * @return bool
	 */
	function postProcess(Vtiger_Request $request) {
		return true;
	}

	/**
	 * @return void
	 */
	public function process(Vtiger_Request $request) {
		$moduleName = $request->getModule();

		$systemTemplate = false;
		$recordModel = new PDFTemplates_Record_Model();
		$recordModel->setModule($moduleName);
		$selectedIds = $request->get('selected_ids');
		$excludedIds = $request->get('excluded_ids');

		if($selectedIds == 'all' && empty($excludedIds)){
			$recordModel->deleteAllRecords();
		}else{
			$recordIds = $this->getRecordsListFromRequest($request, $recordModel);
			// 対象が無い（null）ときは何も削除しない（以前も foreach が何もしなかった）
			foreach($recordIds ?? array() as $recordId) {
				$recordModel = PDFTemplates_Record_Model::getInstanceById($recordId);
				if($recordModel->isSystemTemplate()) {
                    $systemTemplate = true;
                } else {
                    $recordModel->delete();
                }
			}
		}
		
		$response = new Vtiger_Response();
		if($systemTemplate) {
			 $response->setError('502', vtranslate('LBL_NO_PERMISSIONS_TO_DELETE_SYSTEM_TEMPLATE', $moduleName));
        } else {
			$response->setResult(array('module'=>$moduleName));
		}
		$response->emit();
	}
	
	/**
	 * 親(Vtiger_Mass_Action::getRecordsListFromRequest)は $request のみを取るため、
	 * $recordModel はオプショナルにして LSP 互換を保つ
	 * (必須引数のままだと PHP 8 で「must be compatible」の Fatal error になり
	 *  一括削除が一切動かなくなる)。
	 * @param PDFTemplates_Record_Model|null $recordModel
	 * @return list<int|string>|null 選択したレコード ID の一覧（リクエストの selected_ids、または除外した ID 以外の全件）
	 */
	public function getRecordsListFromRequest(Vtiger_Request $request, $recordModel = null) {
		/** @var list<int|string>|'all'|null $selectedIds レコード ID の配列、または 'all' */
		$selectedIds = $request->get('selected_ids');
		/** @var list<int|string>|null $excludedIds */
		$excludedIds = $request->get('excluded_ids');
		
		if(!empty($selectedIds) && $selectedIds !== 'all') {
			if(php7_count($selectedIds) > 0) {
				return $selectedIds;
			}
		}
		if(!empty($excludedIds)){
			$moduleModel = $recordModel ? $recordModel->getModule()
					: Vtiger_Module_Model::getInstance($request->getModule());
			$recordIds  = $moduleModel->getRecordIds($excludedIds);
			return $recordIds;
		}
		return null;
	}
}
