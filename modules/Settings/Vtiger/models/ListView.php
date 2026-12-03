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

class Settings_Vtiger_ListView_Model extends Vtiger_Base_Model {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var Settings_Vtiger_Module_Model */
	public $module;

	/**
	 * Function to get the Module Model
	 * @return Settings_Vtiger_Module_Model instance
	 */
	public function getModule() {
		return $this->module;
	}

	/**
	 * @param string $name
	 * @return $this
	 */
	public function setModule($name) {
		$modelClassName = Vtiger_Loader::getComponentClassName('Model', 'Module', $name);
		/** @var Settings_Vtiger_Module_Model $module Settings:<モジュール> の Module モデル */
		$module = new $modelClassName();
		$this->module = $module;
		return $this;
	}

	/**
	 * @param Settings_Vtiger_Module_Model $module
	 * @return $this
	 */
	public function setModuleFromInstance($module) {
		$this->module = $module;
		return $this;
	}

	/**
	 * Function to get the list view header
	 * @return array<int|string, Vtiger_Base_Model> - List of Vtiger_Field_Model instances
	 */
	public function getListViewHeaders() {
		$module = $this->getModule();
		return $module->getListFields();
	}
    
    /**
     * @return string
     */
    public function getBasicListQuery() {
        $module = $this->getModule();
        return 'SELECT * FROM '. $module->getBaseTable();
    }

	/**
	 * Function to get the list view entries
	 * @param Vtiger_Paging_Model $pagingModel
	 * @return array<int|string, Settings_Vtiger_Record_Model> - Associative array of record id mapped to Vtiger_Record_Model instance.
	 */
	public function getListViewEntries($pagingModel) {
		$db = PearDatabase::getInstance();

		$module = $this->getModule();
		$moduleName = $module->getName();
		$parentModuleName = $module->getParentName();
		$qualifiedModuleName = $moduleName;
		if (!empty($parentModuleName)) {
			$qualifiedModuleName = $parentModuleName . ':' . $qualifiedModuleName;
		}
		$recordModelClass = Vtiger_Loader::getComponentClassName('Model', 'Record', $qualifiedModuleName);
		$listQuery = $this->getBasicListQuery();
        
		$startIndex = $pagingModel->getStartIndex();
		$pageLimit = $pagingModel->getPageLimit();

		/** @var string|false $orderBy リクエストの orderby（SQL に使えない値は false） */
		$orderBy = $this->getForSql('orderby');
		if (!empty($orderBy) && $orderBy === 'smownerid') { 
			// 元は未定義の $moduleModel（= null）を渡していた。同じ動きのまま null を渡す
			$fieldModel = Vtiger_Field_Model::getInstance('assigned_user_id', null); 
			if ($fieldModel->getFieldDataType() == 'owner') { 
				$orderBy = 'COALESCE(CONCAT(vtiger_users.last_name, vtiger_users.first_name),vtiger_groups.groupname)'; 
			} 
		}
		if (!empty($orderBy)) {
			/** @var string|false $sortOrder */
			$sortOrder = $this->getForSql('sortorder');
			$listQuery .= ' ORDER BY ' . $orderBy . ' ' . $sortOrder;
		}
		if($module->isPagingSupported()) {
			$listQuery .= " LIMIT $startIndex, ".($pageLimit+1);
		}

		$listResult = $db->pquery($listQuery, array());
		$noOfRecords = $db->num_rows($listResult);

		$listViewRecordModels = array();
		for ($i = 0; $i < $noOfRecords; ++$i) {
			/** @var array<int|string, string|null> $row $i は num_rows 未満なので行は必ずある */
			$row = $db->query_result_rowdata($listResult, $i);
			/** @var Settings_Vtiger_Record_Model $record Settings:<モジュール> の Record モデル */
			$record = new $recordModelClass();
			$record->setData($row);

			if (method_exists($record, 'getModule') && method_exists($record, 'setModule')) {
				$moduleModel = Settings_Vtiger_Module_Model::getInstance($qualifiedModuleName);
				$record->setModule($moduleModel);
			}

			/** @var int|string $recordId */
			$recordId = $record->getId();
			$listViewRecordModels[$recordId] = $record;
		}
		if($module->isPagingSupported()) {
			$pagingModel->calculatePageRange($listViewRecordModels);
			if(php7_count($listViewRecordModels) > $pageLimit) {
				array_pop($listViewRecordModels);
				$pagingModel->set('nextPageExists', true);
			} else {
				$pagingModel->set('nextPageExists', false);
			}
		}
		return $listViewRecordModels;
	}
	
	/**
	 * @return array<string, list<Vtiger_Link_Model>>
	 */
	public function getListViewLinks() {
		$links = array();
		$basicLinks = $this->getBasicLinks();
		
		foreach($basicLinks as $basicLink) {
			$links['LISTVIEWBASIC'][] = Vtiger_Link_Model::getInstanceFromValues($basicLink);
		}
		return $links;
	}
	
	/**
	 * Function to get Basic links
	 * @return list<array<string, string>> of Basic links
	 */
	public function getBasicLinks(){
		$basicLinks = array();
		$moduleModel = $this->getModule();
		// getCreateRecordUrl() を持たない設定モジュールでは、元は未定義メソッドのエラーになっていた
		if($moduleModel->hasCreatePermissions() && method_exists($moduleModel, 'getCreateRecordUrl'))
			$basicLinks[] = array(
					'linktype' => 'LISTVIEWBASIC',
					'linklabel' => 'LBL_ADD_RECORD',
					'linkurl' => $moduleModel->getCreateRecordUrl(),
					'linkicon' => 'fa fa-plus'
			);
		
		return $basicLinks;
	}

	/**
	 * Function which will get the list view count  
	 * @return string|null - number of records 
	 */
	public function getListViewCount() {
		$db = PearDatabase::getInstance();

		$listQuery = $this->getBasicListQuery();

        $position = stripos($listQuery, ' from ');
		if ($position) {
			/** @var list<string> $split 正規表現は固定なので false にならない */
			$split = preg_split('/ from /i', $listQuery);
			$splitCount = php7_count($split);
			$listQuery = 'SELECT count(*) AS count ';
			for ($i=1; $i<$splitCount; $i++) {
				$listQuery = $listQuery. ' FROM ' .$split[$i];
			}
		}

		$listResult = $db->pquery($listQuery, array());
		return $db->query_result($listResult, 0, 'count');
	}

	/**
	 * Function to get the instance of Settings module model
	 * @param string $name
	 * @return Settings_Vtiger_ListView_Model instance
	 */
	public static function getInstance($name = 'Settings:Vtiger') {
		$modelClassName = Vtiger_Loader::getComponentClassName('Model', 'ListView', $name);
		/** @var Settings_Vtiger_ListView_Model $instance Settings:<モジュール> の ListView モデル */
		$instance = new $modelClassName();
		return $instance->setModule($name);
	}
}