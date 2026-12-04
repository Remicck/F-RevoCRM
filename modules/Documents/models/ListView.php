<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Documents_ListView_Model extends Vtiger_ListView_Model {

	/**
	 * $_SESSION['lvs'][$moduleName][$viewId]['start'] に一覧のページ番号を書く（入れ子の書き込みと同じ結果にする）。
	 * 途中が未設定（null）・false なら、PHP が入れ子の書き込みで作るのと同じく空の配列から作る。
	 * 文字列などの配列でない値が入っていたときは、入れ子の書き込みと同じく止める
	 * @param string $moduleName
	 * @param int|string $viewId
	 * @param mixed $page
	 * @return void
	 */
	private static function setListViewStartPage($moduleName, $viewId, $page) {
		$listViewState = self::toWritableArray($_SESSION['lvs'] ?? null);
		$moduleState = self::toWritableArray($listViewState[$moduleName] ?? null);
		$viewState = self::toWritableArray($moduleState[$viewId] ?? null);
		$viewState['start'] = $page;
		$moduleState[$viewId] = $viewState;
		$listViewState[$moduleName] = $moduleState;
		$_SESSION['lvs'] = $listViewState;
	}

	/**
	 * 入れ子の書き込みの途中の値を配列にする（未設定・null・false は空の配列）
	 * @param mixed $value
	 * @return array<mixed>
	 */
	private static function toWritableArray($value) {
		if (is_array($value)) {
			return $value;
		}
		if ($value === null || $value === false) {
			return array();
		}
		throw new TypeError('Cannot use a scalar value as an array');
	}

	/**
	 * Function to get the list of listview links for the module
	 * @param array<string, mixed> $linkParams
	 * @return array<string, list<Vtiger_Link_Model>> - Associate array of Link Type to List of Vtiger_Link_Model instances
	 */
	public function getListViewLinks($linkParams) {
		$currentUserModel = Users_Record_Model::getCurrentUserModel();
		/** @var Documents_Module_Model $moduleModel */
		$moduleModel = $this->getModule();

		$linkTypes = array('LISTVIEWBASIC', 'LISTVIEW', 'LISTVIEWSETTING');
		$links = Vtiger_Link_Model::getAllByType($moduleModel->getId(), $linkTypes, $linkParams);

		$createPermission = Users_Privileges_Model::isPermitted($moduleModel->getName(), 'CreateView');
		if($createPermission) {
            $vtigerDocumentTypes = array(
                array(
                    'type' => 'I',
                    'label' => 'LBL_INTERNAL_DOCUMENT_TYPE',
                    'url' => 'index.php?module=Documents&view=EditAjax&type=I'
                ),
                array(
                    'type' => 'E',
                    'label' => 'LBL_EXTERNAL_DOCUMENT_TYPE',
                    'url' => 'index.php?module=Documents&view=EditAjax&type=E'
                ),
                array(
                    'type' => 'W',
                    'label' => 'LBL_WEBDOCUMENT_TYPE',
                    'url' => 'index.php?module=Documents&view=EditAjax&type=W'
                )
            );
			$basicLinks = array(
					array(
							'linktype' => 'LISTVIEWBASIC',
							'linklabel' => 'Vtiger',
							'linkurl' => $moduleModel->getCreateRecordUrl(),
							'linkicon' => 'Vtiger.png',
                            'linkdropdowns' => $vtigerDocumentTypes,
                            'linkclass' => 'addDocumentToVtiger',
					),
                    array(
                            'linktype' => 'LISTVIEWBASIC',
							'linklabel' => 'LBL_ADD_FOLDER',
							'linkurl' => 'javascript:Documents_List_Js.triggerAddFolder("'.$moduleModel->getAddFolderUrl().'")',
							'linkicon' => ''
					)
			);
			foreach($basicLinks as $basicLink) {
				$links['LISTVIEWBASIC'][] = Vtiger_Link_Model::getInstanceFromValues($basicLink);
			}
		}

		$exportPermission = Users_Privileges_Model::isPermitted($moduleModel->getName(), 'Export');
		if($exportPermission) {
			$advancedLink = array(
					'linktype' => 'LISTVIEW',
					'linklabel' => 'LBL_EXPORT',
					'linkurl' => 'javascript:Vtiger_List_Js.triggerExportAction("'.$moduleModel->getExportUrl().'")',
					'linkicon' => ''
			);
			$links['LISTVIEW'][] = Vtiger_Link_Model::getInstanceFromValues($advancedLink);
		}

		if($currentUserModel->isAdminUser()) {
			$settingsLinks = $this->getSettingLinks();
			foreach($settingsLinks as $settingsLink) {
				$links['LISTVIEWSETTING'][] = Vtiger_Link_Model::getInstanceFromValues($settingsLink);
			}
		}
		return $links;
	}

	/**
	 * Function to get the list of Mass actions for the module
	 * @param array<string, mixed> $linkParams
	 * @return array<string, list<Vtiger_Link_Model>> - Associative array of Link type to List of  Vtiger_Link_Model instances for Mass Actions
	 */
	public function getListViewMassActions($linkParams) {
		$currentUserModel = Users_Privileges_Model::getCurrentUserPrivilegesModel();
		$moduleModel = $this->getModule();

		$linkTypes = array('LISTVIEWMASSACTION');
		$links = Vtiger_Link_Model::getAllByType($moduleModel->getId(), $linkTypes, $linkParams);
        
		//Opensource fix to make documents module mass editable
        if($currentUserModel->hasModuleActionPermission($moduleModel->getId(), 'EditView')) {
            $massActionLink = array(
                    'linktype' => 'LISTVIEWMASSACTION',
                    'linklabel' => 'LBL_EDIT',
                    'linkurl' => 'javascript:Vtiger_List_Js.triggerMassEdit("index.php?module='.$moduleModel->get('name').'&view=MassActionAjax&mode=showMassEditForm");',
                    'linkicon' => ''
            );
            $links['LISTVIEWMASSACTION'][] = Vtiger_Link_Model::getInstanceFromValues($massActionLink);
        }
        
		if ($currentUserModel->hasModuleActionPermission($moduleModel->getId(), 'Delete')) {
			$massActionLink = array(
				'linktype' => 'LISTVIEWMASSACTION',
				'linklabel' => 'LBL_DELETE',
				'linkurl' => 'javascript:Vtiger_List_Js.massDeleteRecords("index.php?module=' . $moduleModel->getName() . '&action=MassDelete");',
				'linkicon' => ''
			);

			$links['LISTVIEWMASSACTION'][] = Vtiger_Link_Model::getInstanceFromValues($massActionLink);
		}

		$massActionLink = array(
			'linktype' => 'LISTVIEWMASSACTION',
			'linklabel' => 'LBL_MOVE',
			'linkurl' => 'javascript:Documents_List_Js.massMove("index.php?module=' . $moduleModel->getName() . '&view=MoveDocuments");',
			'linkicon' => ''
		);

		$links['LISTVIEWMASSACTION'][] = Vtiger_Link_Model::getInstanceFromValues($massActionLink);

		return $links;
	}

    /**
	 * Function to get the list view entries
	 * @param Vtiger_Paging_Model $pagingModel
	 * @return array<int|string, Vtiger_Record_Model> - Associative array of record id mapped to Vtiger_Record_Model instance.
	 */
	public function getListViewEntries($pagingModel) {

		$db = PearDatabase::getInstance();

		/** @var string $moduleName モジュール名（vtiger_tab.name） */
		$moduleName = $this->getModule()->get('name');
		$moduleFocus = CRMEntity::getInstance($moduleName);
		/** @var Vtiger_Module_Model $moduleModel */
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);

		/** @var QueryGenerator $queryGenerator */
		$queryGenerator = $this->get('query_generator');
		/** @var ListViewController $listViewContoller */
		$listViewContoller = $this->get('listview_controller');

        /** @var string $folderKey */
        $folderKey = $this->get('folder_id');
        $folderValue = $this->get('folder_value');
        if(!empty($folderValue)) {
            // added to check if there are filter conditions already there then we need to add a glue between them
            $glue = "";
            if(php7_count($queryGenerator->getWhereFields()) > 0) {
                $glue = QueryGenerator::$AND;
            }
            $queryGenerator->addCondition($folderKey,$folderValue,'e',$glue);
        }

        /** @var array<int, array{columns: array<int|string, array<string, mixed>>, condition?: string|null}>|null $searchParams */
        $searchParams = $this->get('search_params');
        if(empty($searchParams)) {
            $searchParams = array();
        }

        $glue = "";
        if(php7_count($queryGenerator->getWhereFields()) > 0 && (php7_count($searchParams)) == 1 && php7_count($searchParams[0]) > 0) { // searchParams do exist but first array is empty, so added a check
            $glue = QueryGenerator::$AND;
        }
        $queryGenerator->parseAdvFilterList($searchParams, $glue);

		$searchKey = $this->get('search_key');
		$searchValue = $this->get('search_value');
		$operator = $this->get('operator');
		if(!empty($searchKey)) {
			$queryGenerator->addUserSearchConditions(array('search_field' => $searchKey, 'search_text' => $searchValue, 'operator' => $operator));
		}
        
		$sortConditions = $this->getSortConditions();
		$this->setupQueryGeneratorForSort($queryGenerator, $sortConditions);

        //Document source required in list view for managing delete 
        $listViewFields = $queryGenerator->getFields(); 
        if(!in_array('document_source', $listViewFields)){ 
            $listViewFields[] = 'document_source'; 
        }
        $queryGenerator->setFields($listViewFields);
		$listQuery = $this->getQuery();

		/** @var string|null $sourceModule */
		$sourceModule = $this->get('src_module');
		if(!empty($sourceModule)) {
			if(method_exists($moduleModel, 'getQueryByModuleField')) {
				/** @var string $srcField */
				$srcField = $this->get('src_field');
				/** @var int $srcRecord */
				$srcRecord = $this->get('src_record');
				$overrideQuery = $moduleModel->getQueryByModuleField($sourceModule, $srcField, $srcRecord, $listQuery);
				if(!empty($overrideQuery)) {
					$listQuery = $overrideQuery;
				}
			}
            //allow source module to modify the query
            /** @var Vtiger_Module_Model|false $sourceModuleModel */
            $sourceModuleModel = Vtiger_Module_Model::getInstance($sourceModule);
            if($sourceModuleModel && method_exists($sourceModuleModel, 'getQueryByModuleField')) {
                $sourceOverrideQuery = $sourceModuleModel->getQueryByModuleField($moduleModel->getName(),$this->get('src_field'),$this->get('src_record'),$listQuery);
                if(!empty($sourceOverrideQuery)) {
                    $listQuery = $sourceOverrideQuery;
                }
            }
		}

		$startIndex = $pagingModel->getStartIndex();
		$pageLimit = $pagingModel->getPageLimit();

		$listQuery .= $this->getOrderBySql($queryGenerator, $sortConditions, $moduleFocus);

		/** @var int|string|null $viewid */
		$viewid = ListViewSession::getCurrentView($moduleName);
        if(empty($viewid)){
            /** @var int|string $viewid */
            $viewid = $pagingModel->get('viewid');
        }
        self::setListViewStartPage($moduleName, $viewid, $pagingModel->get('page'));
		ListViewSession::setSessionQuery($moduleName, $listQuery, $viewid);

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
			/** @var array<int|string, string|null> $rawData 行は num_rows の範囲内 */
			$rawData = $db->query_result_rowdata($listResult, $index++);
			$record['id'] = $recordId;
			$listViewRecordModels[$recordId] = $moduleModel->getRecordFromArray($record, $rawData);
		}
		return $listViewRecordModels;
	}

}
