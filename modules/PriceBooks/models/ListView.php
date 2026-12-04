<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class PriceBooks_ListView_Model extends Vtiger_ListView_Model {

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
	/*
	 * Function to give advance links of a module
	 *	@RETURN array of advanced links
	*/
	/**
	 * @return list<array<string, string>>
	 */
	public function getAdvancedLinks() {
		$moduleModel = $this->getModule();
		$advancedLinks = array();

		$createPermission = Users_Privileges_Model::isPermitted($moduleModel->getName(), 'CreateView');
		$importPermission = Users_Privileges_Model::isPermitted($moduleModel->getName(), 'Import');
		if($importPermission && $createPermission) {
			$advancedLinks[] = array(
							'linktype' => 'LISTVIEW',
							'linklabel' => 'LBL_IMPORT',
							'linkurl' => $moduleModel->getImportUrl(),
							'linkicon' => ''
			);
		}

		$exportPermission = Users_Privileges_Model::isPermitted($moduleModel->getName(), 'Export');
		if($exportPermission) {
			$advancedLinks[] = array(
					'linktype' => 'LISTVIEW',
					'linklabel' => 'LBL_EXPORT',
					'linkurl' => 'javascript:Vtiger_List_Js.triggerExportAction("'.$this->getModule()->getExportUrl().'")',
					'linkicon' => ''
				);
		}
		return $advancedLinks;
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
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);

		/** @var QueryGenerator $queryGenerator */
		$queryGenerator = $this->get('query_generator');
		/** @var ListViewController $listViewContoller */
		$listViewContoller = $this->get('listview_controller');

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
        
		$searchKey = $this->get('search_key');
		$searchValue = $this->get('search_value');
		$operator = $this->get('operator');
		if(!empty($searchKey)) {
			$queryGenerator->addUserSearchConditions(array('search_field' => $searchKey, 'search_text' => $searchValue, 'operator' => $operator));
		}

		$sortConditions = $this->getSortConditions();
		$this->setupQueryGeneratorForSort($queryGenerator, $sortConditions);

		$listQuery = $this->getQuery();

		$sourceModule = $this->get('src_module');
		$sourceField = $this->get('src_field');
		if(!empty($sourceModule)) {
			if($moduleModel instanceof Vtiger_Module_Model && method_exists($moduleModel, 'getQueryByModuleField')) {
				$overrideQuery = $moduleModel->getQueryByModuleField($sourceModule, $this->get('src_field'), $this->get('src_record'), $listQuery, $this->get('currency_id'));
				if(!empty($overrideQuery)) {
					$listQuery = $overrideQuery;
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
		
		//For Pricebooks popup in Products and Services Related list
		if($sourceField !== 'productsRelatedList') {
			$listQuery .= " LIMIT $startIndex,".($pageLimit+1);
		}
		$listResult = $db->pquery($listQuery, array());

		$listViewRecordModels = array();
		$listViewEntries =  $listViewContoller->getListViewRecords($moduleFocus,$moduleName, $listResult);

		$pagingModel->calculatePageRange($listViewEntries);

		//To check if next page
		if($db->num_rows($listResult) > $pageLimit && $sourceField !== 'productsRelatedList'){
			array_pop($listViewEntries);
			$pagingModel->set('nextPageExists', true);
		} else {
			$pagingModel->set('nextPageExists', false);
		}

		$index = 0;
		foreach($listViewEntries as $recordId => $record) {
			$rawData = $db->query_result_rowdata($listResult, $index++);
			// 行を取得できなかったときは処理しない
			if ($rawData === false) {
				continue;
			}
			$record['id'] = $recordId;

			// Pass through the src_record state to dependent model
			if ($this->has('src_record')) {
				$rawData['src_record'] = $this->get('src_record');
			}

			$listViewRecordModels[$recordId] = $moduleModel->getRecordFromArray($record, $rawData);
		}

		return $listViewRecordModels;
	}

	/**
	 * Function to get the list view entries
	 * @return string|null 件数
	 */
	public function getListViewCount() {
		$db = PearDatabase::getInstance();

		/** @var QueryGenerator $queryGenerator */
		$queryGenerator = $this->get('query_generator');

		$moduleName = $this->getModule()->get('name');
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);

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
        
        $searchKey = $this->get('search_key');
		$searchValue = $this->get('search_value');
		$operator = $this->get('operator');
		if(!empty($searchKey)) {
			$queryGenerator->addUserSearchConditions(array('search_field' => $searchKey, 'search_text' => $searchValue, 'operator' => $operator));
		}
        
        

		$listQuery = $this->getQuery();
		$sourceModule = $this->get('src_module');
		if(!empty($sourceModule)) {
			if($moduleModel instanceof Vtiger_Module_Model && method_exists($moduleModel, 'getQueryByModuleField')) {
				$overrideQuery = $moduleModel->getQueryByModuleField($sourceModule, $this->get('src_field'), $this->get('src_record'), $listQuery, $this->get('currency_id'));
				if(!empty($overrideQuery)) {
					$listQuery = $overrideQuery;
				}
			}
		}
		$position = stripos($listQuery, ' from ');
		if ($position) {
			/** @var list<string> $split 固定の正規表現で分割するため false にならない */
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
		return $db->query_result($listResult, 0, 'count');
	}

}
