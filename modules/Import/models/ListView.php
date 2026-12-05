<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

/**
 * Vtiger ListView Model Class
 */
class Import_ListView_Model extends Vtiger_ListView_Model {

	/**
	 * Function to get the list of listview links for the module
	 * @param array<string, mixed> $linkParams
	 * @return false - no List View Links needed on Import pages
	 */
	public function getListViewLinks($linkParams) {
		return false;
	}

	/**
	 * Function to get the list of Mass actions for the module
	 * @param array<string, mixed> $linkParams
	 * @return false - no List View Links needed on Import pages
	 */
	public function getListViewMassActions($linkParams) {
		return false;
	}

	/**
	 * Function to get the list view entries
	 * @param Vtiger_Paging_Model $pagingModel
	 * @param int|string|null $importid
	 * @return array<int|string, Vtiger_Record_Model> - Associative array of record id mapped to Vtiger_Record_Model instance.
	 */
	public function getListViewEntries($pagingModel,$importid = null) {
		$db = PearDatabase::getInstance();

		$moduleName = $this->getModule()->get('name');
		$moduleFocus = CRMEntity::getInstance($moduleName);
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);

		/** @var EnhancedQueryGenerator $queryGenerator getInstanceWith() で設定 */
		$queryGenerator = $this->get('query_generator');
		/** @var ListViewController $listViewContoller getInstanceWith() で設定 */
		$listViewContoller = $this->get('listview_controller');

		/** @var array<int|string, array{columns: array<int|string, array<string, mixed>>, condition?: string|null}>|null $searchParams */
		$searchParams = $this->get('search_params');
		if(empty($searchParams)) {
			$searchParams = array();
		}
		$glue = "";
		$whereFields = $queryGenerator->getWhereFields();
		// 条件の項目が無い（null の）ときは、元も count() の TypeError で止まっていた
		if ($whereFields === null) {
			throw new TypeError('count(): Argument #1 ($value) must be of type Countable|array, null given');
		}
		if(count($whereFields) > 0 && (count($searchParams)) > 0) {
			$glue = QueryGenerator::$AND;
		}
		$queryGenerator->parseAdvFilterList($searchParams, $glue);

		$searchKey = $this->get('search_key');
		$searchValue = $this->get('search_value');
		if(!empty($searchValue)) {
			$queryGenerator->addUserSearchConditions(array('search_field' => $searchKey, 'search_text' => $searchValue, 'operator' => 'c'));
		}

		/** @var string|null $orderBy リクエストの並び替え項目名 */
		$orderBy = $this->get('orderby');
		/** @var string|null $sortOrder リクエストの並び順（ASC / DESC） */
		$sortOrder = $this->get('sortorder');
		if(!empty($orderBy)) {
			$fieldModels = $queryGenerator->getModuleFields();
			// 項目が無いときは null（以前も未定義のキーとして null になっていた）
			$orderByFieldModel = $fieldModels[$orderBy] ?? null;
			if($orderByFieldModel && ($orderByFieldModel->getFieldDataType() == Vtiger_Field_Model::REFERENCE_TYPE ||
					$orderByFieldModel->getFieldDataType() == Vtiger_Field_Model::OWNER_TYPE)){
				$queryGenerator->addWhereField($orderBy);
			}
		}

		$listQuery = $queryGenerator->getQuery();

		$startIndex = $pagingModel->getStartIndex();
		$pageLimit = $pagingModel->getPageLimit();

		$importedRecordIds = $this->getLastImportedRecord($importid);
		$listViewRecordModels = array();
		if(count($importedRecordIds) != 0) {
			/** @var Vtiger_Module_Model $moduleModel getInstanceWith() で設定 */
			$moduleModel = $this->get('module');
			$listQuery .= ' AND '.$moduleModel->basetable.'.'.$moduleModel->basetableid.' IN ('. implode(',', $importedRecordIds).')';

			if(!empty($orderBy) && $orderByFieldModel) {
				$listQuery .= ' ORDER BY '.$queryGenerator->getOrderByColumn($orderBy).' '.$sortOrder;
			} else if(empty($orderBy) && empty($sortOrder) && $moduleName != "Users"){
				$listQuery .= ' ORDER BY vtiger_crmentity.crmid ASC';
			}

			$listQuery .= " LIMIT $startIndex, ".($pageLimit+1);

			$listResult = $db->pquery($listQuery, array());

			$listViewEntries =  $listViewContoller->getListViewRecords($moduleFocus,$moduleName, $listResult);
			$pagingModel->calculatePageRange($listViewEntries);
			if($db->num_rows($listResult) > $pageLimit){
				array_pop($listViewEntries);
				$pagingModel->set('nextPageExists', true);
			}else{
				$pagingModel->set('nextPageExists', false);
			}
			foreach($listViewEntries as $recordId => $record) {
				$record['id'] = $recordId;
				$listViewRecordModels[$recordId] = $moduleModel->getRecordFromArray($record);
			}

		}
		return $listViewRecordModels;
	}

	/**
	 * Function to get the list view entries
	 * @return int|null
	 */
	public function getListViewCount() {
		$db = PearDatabase::getInstance();

		/** @var EnhancedQueryGenerator $queryGenerator getInstanceWith() で設定 */
		$queryGenerator = $this->get('query_generator');

		$searchKey = $this->get('search_key');
		$searchValue = $this->get('search_value');
		if(!empty($searchValue)) {
			$queryGenerator->addUserSearchConditions(array('search_field' => $searchKey, 'search_text' => $searchValue, 'operator' => 'c'));
		}

		//$queryGenerator->setFields(array('id'));

		$listQuery = $queryGenerator->getQuery();

		$importedRecordIds = $this->getLastImportedRecord();
		if(count($importedRecordIds) != 0) {
			/** @var Vtiger_Module_Model $moduleModel getInstanceWith() で設定 */
			$moduleModel = $this->get('module');
			$listQuery .= ' AND '.$moduleModel->basetable.'.'.$moduleModel->basetableid.' IN ('. implode(',', $importedRecordIds).')';
		}

		$listResult = $db->pquery($listQuery, array());
		return $db->num_rows($listResult);
	}

	/**
	 * Static Function to get the Instance of Vtiger ListView model for a given module and custom view
	 * @param string $moduleName - Module Name
	 * @param int|string $viewId - Custom View Id
	 * @return Import_ListView_Model instance
	 */
	public static function getInstanceWith($moduleName, $viewId='0') {
		$db = PearDatabase::getInstance();
		$currentUser = Users_Record_Model::getCurrentUserModel();

		$modelClassName = Vtiger_Loader::getComponentClassName('Model', 'ListView', 'Import');
		/** @var Import_ListView_Model $instance */
		$instance = new $modelClassName();

		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
		$queryGenerator = new EnhancedQueryGenerator($moduleModel->get('name'), $currentUser);

		$customView = new CustomView();
		$viewId = $customView->getViewIdByName('All', $moduleName);
		$queryGenerator->initForCustomViewById($viewId);

		$controller = new ListViewController($db, $currentUser, $queryGenerator);

		return $instance->set('module', $moduleModel)->set('query_generator', $queryGenerator)->set('listview_controller', $controller);
	}

	/**
	 * @param int|string|null $importid
	 * @return list<string|null> vtiger_import_*.recordid
	 */
	public function getLastImportedRecord($importid = null) {
		$db = PearDatabase::getInstance();

		$user = Users_Record_Model::getCurrentUserModel();
		$userDBTableName = Import_Utils_Helper::getDbTableName($user, $importid);

		$result = $db->pquery('SELECT recordid FROM '.$userDBTableName.' WHERE status NOT IN (?,?) AND recordid IS NOT NULL',Array(Import_Data_Action::$IMPORT_RECORD_FAILED,  Import_Data_Action::$IMPORT_RECORD_SKIPPED));
		$noOfRecords = $db->num_rows($result);

		$importedRecordIds = array();
		for($i=0; $i<$noOfRecords; ++$i) {
			$importedRecordIds[] = $db->query_result($result, $i, 'recordid');
		}
		return $importedRecordIds;
	}
}
