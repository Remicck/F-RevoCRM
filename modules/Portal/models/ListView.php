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
 * Portal ListView Model Class
 */
class Portal_ListView_Model extends Vtiger_ListView_Model {
    
	/**
	 * @param Vtiger_Paging_Model $pagingModel
	 * @return array<int|string, Vtiger_Record_Model> ブックマーク ID => レコード
	 */
	public function getListViewEntries($pagingModel) {
        $db = PearDatabase::getInstance();
        $moduleModel = Vtiger_Module_Model::getInstance('Portal');
        
		$listQuery = $this->getQuery();

		$startIndex = $pagingModel->getStartIndex();
		$pageLimit = $pagingModel->getPageLimit();
        
        /** @var string|null $orderBy SQL 用にエスケープしたリクエストの値 */
        $orderBy = $this->getForSql('orderby');
        /** @var string|null $sortOrder */
        $sortOrder = $this->getForSql('sortorder');

        if(!empty($orderBy))
            $listQuery .= ' ORDER BY '.$orderBy.' '.$sortOrder;
        

		$listQuery .= " LIMIT $startIndex,".($pageLimit+1);
        
		$listResult = $db->pquery($listQuery, array());

		$listViewEntries = array();
        
        for($i = 0; $i < $db->num_rows($listResult); $i++) {
            // 第 2 引数（$encode）は使われていない。以前は行番号 $i を渡していた
            /** @var array{portalid: string, portalname: string|null, portalurl: string|null, createdtime: string|null} $row 行があることは num_rows() で確かめている */
            $row = $db->fetch_row($listResult);
            $listViewEntries[$row['portalid']] = array();
            $listViewEntries[$row['portalid']]['portalname'] = $row['portalname'];
            $listViewEntries[$row['portalid']]['portalurl'] = $row['portalurl'];
            $listViewEntries[$row['portalid']]['createdtime'] = Vtiger_Date_UIType::getDisplayDateValue($row['createdtime']);
        }
        $pagingModel->calculatePageRange($listViewEntries);
        $index = 0;
        $listViewRecordModels = array();
		foreach($listViewEntries as $recordId => $record) {
			/** @var array<int|string, string|null> $rawData 同じ結果の行を先頭から読む */
			$rawData = $db->query_result_rowdata($listResult, $index++);
			$record['id'] = $recordId;
			$listViewRecordModels[$recordId] = $moduleModel->getRecordFromArray($record, $rawData);
		}
		if(php7_count($listViewRecordModels) > $pageLimit) {
			array_pop($listViewRecordModels);
			$pagingModel->set('nextPageExists', true);
		} else {
			$pagingModel->set('nextPageExists', false);
		}
        
        return $listViewRecordModels;
    }
    
    /**
     * @return string
     */
    public function getQuery() {
        $query = 'SELECT portalid, portalname, portalurl, createdtime FROM vtiger_portal';
		/** @var string|null $requestSearchValue */
		$requestSearchValue = $this->get('search_value');
		$searchValue = Vtiger_Functions::realEscapeString((string) $requestSearchValue);
        if(!empty($searchValue))
            $query .= " WHERE portalname LIKE '".$searchValue."%'";
        
        return $query;
    }

    /**
     * @param array<int|string, Vtiger_Record_Model> $record 一覧のレコード
     * @param Vtiger_Paging_Model $pagingModel
     * @return array{startSequence: int, endSequence: int, recordCount: string|null, pageCount: int, nextPageExists: bool, pageLimit: int}
     */
    public function calculatePageRange($record, $pagingModel) {
        $pageLimit = $pagingModel->getPageLimit();
        /** @var int|string $page */
        $page = $pagingModel->get('page');
        
        $startSequence = ((int) $page - 1) * $pageLimit + 1;
        $endSequence = $startSequence + php7_count($record) - 1;
        $recordCount = $this->getRecordCount();
        
        $pageCount = intval($recordCount / $pageLimit);
        if(($recordCount % $pageLimit) != 0)
            $pageCount++;
        if($pageCount == 0)
            $pageCount = 1;
        if($page < $pageCount)
            $nextPageExists = true;
        else
            $nextPageExists = false;
        
        $result = array(
            'startSequence' => $startSequence,
            'endSequence' => $endSequence,
            'recordCount' => $recordCount,
            'pageCount' => $pageCount,
            'nextPageExists' => $nextPageExists,
            'pageLimit' => $pageLimit
        );
        
        return $result;
    }
    
    /**
     * @return string|null 件数
     */
    public function getRecordCount() {
        $db = PearDatabase::getInstance();
        $listQuery = $this->getQuery();
        $queryParts = explode('FROM', $listQuery);
        $query = 'SELECT COUNT(*) AS count FROM '.$queryParts[1];
        $result = $db->pquery($query, array());
        
        return $db->query_result($result, 0, 'count');
    }
}
