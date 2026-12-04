<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class RecycleBin_ListView_Model extends Vtiger_ListView_Model {

	/**
	 * Static Function to get the Instance of Vtiger ListView model for a given module and custom view
	 * @param string $moduleName - Module Name
	 * @param int|string $viewId - Custom View Id（実際は 2 番目の引数にごみ箱で表示するモジュール名を渡している）
	 * @param array<int|string, mixed> $listHeaders
	 * @return RecycleBin_ListView_Model instance
	 */
	public static function getInstance($moduleName, $viewId='0', $listHeaders = array()) {
            list($moduleName, $sourceModule) = func_get_args();
            $db = PearDatabase::getInstance();
            /** @var Users $currentUser */
            $currentUser = vglobal('current_user');

            $modelClassName = Vtiger_Loader::getComponentClassName('Model', 'ListView', $moduleName);
            /** @var RecycleBin_ListView_Model $instance */
            $instance = new $modelClassName();

            $sourceModuleModel = Vtiger_Module_Model::getInstance($sourceModule);
            $queryGenerator = new EnhancedQueryGenerator($sourceModuleModel->get('name'), $currentUser);
            $cvidObj = CustomView_Record_Model::getAllFilterByModule($sourceModuleModel->get('name')); 
            $cvid = $cvidObj->getId(); 
            $queryGenerator->initForCustomViewById($cvid);

            $controller = new ListViewController($db, $currentUser, $queryGenerator);

            return $instance->set('module', $sourceModuleModel)->set('query_generator', $queryGenerator)->set('listview_controller', $controller);
	}

	/**
	 * Function to get the list view entries
	 * @param Vtiger_Paging_Model $pagingModel
	 * @return array<int|string, Vtiger_Record_Model> - Associative array of record id mapped to Vtiger_Record_Model instance.
	 */
	public function getListViewEntries($pagingModel) {
		$db = PearDatabase::getInstance();
		$moduleName = $this->getModule()->get('name');
		$moduleFocus = CRMEntity::getInstance($moduleName);
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);

		/** @var EnhancedQueryGenerator $queryGenerator getInstance() で設定している */
		$queryGenerator = $this->get('query_generator');
		/** @var ListViewController $listViewContoller */
		$listViewContoller = $this->get('listview_controller');

		/** @var string|null $orderBy SQL 用にエスケープしたリクエストの値 */
		$orderBy = $this->getForSql('orderby');
		/** @var string|null $sortOrder */
		$sortOrder = $this->getForSql('sortorder');

		/** @var array<int|string, array{columns: array<int|string, array<string, mixed>>, condition?: string|null}>|null $searchParams */
		$searchParams = $this->get('search_params');
		if(empty($searchParams)) {
			$searchParams = array();
		}
		$glue = "";
		if(php7_count($queryGenerator->getWhereFields()) > 0 && (php7_count($searchParams)) > 0) {
			$glue = QueryGenerator::$AND;
		}
		$queryGenerator->parseAdvFilterList($searchParams, $glue);

		$orderByFieldModel = null;
		if(!empty($orderBy)){
			/** @var EnhancedQueryGenerator $queryGenerator */
			$queryGenerator = $this->get('query_generator');
			$fieldModels = $queryGenerator->getModuleFields();
			$orderByFieldModel = $fieldModels[$orderBy] ?? null;
			if($orderByFieldModel && ($orderByFieldModel->getFieldDataType() == Vtiger_Field_Model::REFERENCE_TYPE ||
					$orderByFieldModel->getFieldDataType() == Vtiger_Field_Model::OWNER_TYPE)){
				$queryGenerator->addWhereField($orderBy);
			}
		}
		if($moduleName == 'Documents'){
			//Document source required in list view for managing delete 
			$listViewFields = $queryGenerator->getFields(); 
			if(!in_array('document_source', $listViewFields)){ 
				$listViewFields[] = 'document_source'; 
			}
			$queryGenerator->setFields($listViewFields);
		}

		$listQuery = $this->getQuery();
		$listQuery = preg_replace("/.deleted\s*=\s*0/i", '.deleted = 1', $listQuery);

		$startIndex = $pagingModel->getStartIndex();
		$pageLimit = $pagingModel->getPageLimit();

		if(!empty($orderBy) && $orderByFieldModel) {
			$listQuery .= ' ORDER BY '.$queryGenerator->getOrderByColumn($orderBy).' '.$sortOrder;
		} else if(empty($orderBy) && empty($sortOrder)){
			//List view will be displayed on recently created/modified records
			$listQuery .= ' ORDER BY vtiger_crmentity.modifiedtime DESC';
		}
		$listQuery .= " LIMIT $startIndex,".($pageLimit+1);
        
		$listResult = $db->pquery($listQuery, array());
		$listViewRecordModels = array();
		$listViewEntries =  $listViewContoller->getListViewRecords($moduleFocus,$moduleName, $listResult);
		$pagingModel->calculatePageRange($listViewEntries);

		if($db->num_rows($listResult) > $pageLimit){
			array_pop($listViewEntries);
			$pagingModel->set('nextPageExists', true);
		}else{
			$pagingModel->set('nextPageExists', false);
		}

		$index = 0;
		foreach($listViewEntries as $recordId => $record) {
			$rawData = $db->query_result_rowdata($listResult, $index++);
			$record['id'] = $recordId;
			$listViewRecordModels[$recordId] = $moduleModel->getRecordFromArray($record, $rawData);
		}
		return $listViewRecordModels;
	}

	/**
	 * Function to get the list view entries count
	 * @return string|null 件数
	 */
	public function getListViewCount() {
		$db = PearDatabase::getInstance();

		/** @var QueryGenerator $queryGenerator */
		$queryGenerator = $this->get('query_generator');

		/** @var array<int|string, array{columns: array<int|string, array<string, mixed>>, condition?: string|null}>|null $searchParams */
		$searchParams = $this->get('search_params');
		if(empty($searchParams)) {
			$searchParams = array();
		}

		$glue = "";
		if(php7_count($queryGenerator->getWhereFields()) > 0 && (php7_count($searchParams)) > 0) {
			$glue = QueryGenerator::$AND;
		}
		$queryGenerator->parseAdvFilterList($searchParams, $glue);

		$listQuery = $queryGenerator->getQuery();
		/** @var string $listQuery 固定の正規表現なので null にはならない */
		$listQuery = preg_replace("/.deleted\s*=\s*0/i", '.deleted = 1', $listQuery);

		$position = stripos($listQuery, ' from ');
		if ($position) {
			/** @var list<string> $split 固定の正規表現なので false にはならない */
			$split = preg_split('/ from /i', $listQuery);
			$splitCount = php7_count($split);
			$listQuery = 'SELECT count(*) AS count ';
			for ($i=1; $i<$splitCount; $i++) {
				$listQuery = $listQuery. ' FROM ' .$split[$i];
			}
		}

		if($this->getModule()->get('name') == 'Calendar'){
			$listQuery .= ' AND activitytype <> "Emails"';
		}

		$listResult = $db->pquery($listQuery, array());
		$listViewCount = $db->query_result($listResult, 0, 'count');
		return $listViewCount;
	}

}