<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

/*
 * Settings List View Model Class
 */
class Settings_Workflows_ListView_Model extends Settings_Vtiger_ListView_Model {

	/**
	 * Function to get the list view entries
	 * @param Vtiger_Paging_Model $pagingModel
	 * @return array<int|string, Settings_Workflows_Record_Model> - Associative array of record id mapped to Vtiger_Record_Model instance.
	 */
	public function getListViewEntries($pagingModel) {
		/** @var int $listview_max_textlength config.inc.php の一覧の最大文字数 */
		$listview_max_textlength = vglobal('listview_max_textlength');
		$db = PearDatabase::getInstance();

		/** @var Settings_Workflows_Module_Model $module */
		$module = $this->getModule();
		$moduleName = $module->getName();
		$parentModuleName = $module->getParentName();
		$qualifiedModuleName = $moduleName;
		if(!empty($parentModuleName)) {
			$qualifiedModuleName = $parentModuleName.':'.$qualifiedModuleName;
		}
		$recordModelClass = Vtiger_Loader::getComponentClassName('Model', 'Record', $qualifiedModuleName);
		/** @var string|null $search_value 一覧の検索語（リクエストの値） */
		$search_value = $this->get('search_value');

		$listFields = $module->listFields;
		$listQuery = "SELECT ";
		foreach ($listFields as $fieldName => $fieldLabel) {
			$listQuery .= "$fieldName, ";
		}

		$listQuery .= "status, ";

		$listQuery .= $module->baseIndex . " FROM ". $module->baseTable.
					  ' INNER JOIN vtiger_tab ON vtiger_tab.name='. $module->baseTable.'.module_name';
		$params = array();
		$sourceModule = $this->get('sourceModule');
		if(!empty($sourceModule)) {
			$listQuery .= ' WHERE vtiger_tab.presence IN (0,2) AND module_name = ?';
			$params[] = $sourceModule;
		} else {
			$listQuery .= ' WHERE vtiger_tab.presence IN (0,2)';
		}

		if(!empty($search_value)) {
			$listQuery .= ' AND workflowname like ?';
            array_push($params, "%$search_value%");
		}

		$startIndex = $pagingModel->getStartIndex();
		$pageLimit = $pagingModel->getPageLimit();

		/** @var string $orderBy */
		$orderBy = $this->getForSql('orderby');
		if (!empty($orderBy) && $orderBy === 'smownerid') { 
			$fieldModel = Vtiger_Field_Model::getInstance('assigned_user_id', $moduleModel); 
			if ($fieldModel->getFieldDataType() == 'owner') { 
				$orderBy = 'COALESCE(CONCAT(vtiger_users.last_name, vtiger_users.first_name),vtiger_groups.groupname)'; 
			} 
		}
		if(!empty($orderBy)) {
			/** @var string $sortOrder */
			$sortOrder = $this->getForSql('sortorder');
			$listQuery .= ' ORDER BY '. $orderBy . ' ' .$sortOrder;
		}
		$nextListQuery = $listQuery.' LIMIT '.($startIndex+$pageLimit).',1';
		$listQuery .= " LIMIT $startIndex,".($pageLimit+1);

		$listResult = $db->pquery($listQuery, $params);
		$noOfRecords = $db->num_rows($listResult);

		$listViewRecordModels = array();
		for($i=0; $i<$noOfRecords; ++$i) {
			/** @var array<int|string, mixed> $row 行の数だけ回しているので false にはならない（値は DB の文字列。後で配列も入れる） */
			$row = $db->query_result_rowdata($listResult, $i);
			/** @var string $module_name */
			$module_name = $row['module_name'];
			/** @var string|null $summary */
			$summary = $row['summary'];
			/** @var string|null $test */
			$test = $row['test'];
			/** @var int|string|null $executionCondition */
			$executionCondition = $row['execution_condition'];
			/** @var Settings_Workflows_Record_Model $record */
			$record = new $recordModelClass();
			$row['raw_module_name'] = $module_name;

			//To handle translation of calendar to To Do
			if($module_name == 'Calendar'){
				$module_name = vtranslate('LBL_TASK', $module_name);
			}else{
				$module_name = vtranslate($module_name, $module_name);
			}

			$row['module_name'] = $module_name;
			$row['v7_execution_condition'] = $record->getV7executionConditionAsLabel($executionCondition, $module_name);
			$row['execution_condition'] = vtranslate($record->executionConditionAsLabel($executionCondition), 'Settings:Workflows');
			if(mb_strlen(decode_html($summary), 'UTF-8') > $listview_max_textlength) {
				$row['summary'] = mb_substr(decode_html($summary), 0, $listview_max_textlength, 'UTF-8')."...";
			}

			$test = decode_html($test);
			$row['raw_test'] = $test;
			if(!empty($test) && $test != ''){
			   /** @var list<array{fieldname: string, operation: string, value: string}>|null $wfCond */
			   $wfCond = json_decode($test,true);
			   $conditionList = array();
			   if(is_array($wfCond)) {
					for ($k=0; $k<(php7_count($wfCond)); ++$k){
					   $conditionList[] = $wfCond[$k]['fieldname'].' '.$wfCond[$k]['operation'].' '.$wfCond[$k]['value'];
					}
			   }
			   $row['test'] = $conditionList;
			}
			$record->setData($row);
			$listViewRecordModels[$record->getId()] = $record;
		}
		$pagingModel->calculatePageRange($listViewRecordModels);

		if($db->num_rows($listResult) > $pageLimit){
			array_pop($listViewRecordModels);
			$pagingModel->set('nextPageExists', true);
		}else{
			$pagingModel->set('nextPageExists', false);
		}

		$nextPageResult = $db->pquery($nextListQuery, $params);
		$nextPageNumRows = $db->num_rows($nextPageResult);
		if($nextPageNumRows <= 0) {
			$pagingModel->set('nextPageExists', false);
		}
		return $listViewRecordModels;
	}

	/*	 * *
	 * Function which will get the list view count
	 * @return - number of records
	 */

	/**
	 * @return string|null number of records（query_result の値）
	 */
	public function getListViewCount() {
		$db = PearDatabase::getInstance();

		/** @var Settings_Workflows_Module_Model $module */
		$module = $this->getModule();
        $params = array();
		$listQuery = 'SELECT count(*) AS count FROM ' . $module->baseTable . ' 
						INNER JOIN vtiger_tab ON vtiger_tab.name = '. $module->baseTable .'.module_name
						AND vtiger_tab.presence IN (0,2)';

		$sourceModule = $this->get('sourceModule');
		if($sourceModule) {
			$listQuery .= " WHERE module_name = ?";
            array_push($params, $sourceModule);
		}
		/** @var string|null $search_value 一覧の検索語（リクエストの値） */
		$search_value = $this->get('search_value');
		if(!empty($search_value)) {
			$listQuery .= ' AND workflowname like ?';
            array_push($params, "%$search_value%");
		}

		$listResult = $db->pquery($listQuery, $params);
		return $db->query_result($listResult, 0, 'count');
	}
}