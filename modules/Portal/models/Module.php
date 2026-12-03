<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Portal_Module_Model extends Vtiger_Module_Model {
    
    /**
     * @param array<string, mixed> $linkParams
     * @return array<string, list<Vtiger_Link_Model>>
     */
    public function getSideBarLinks($linkParams) {
		$links = array();
		$quickLink = array(
            'linktype' => 'SIDEBARLINK',
            'linklabel' => 'LBL_OUR_SITES_LIST',
            'linkurl' => $this->getListViewUrl(),
            'linkicon' => '',
		);
        $links['SIDEBARLINK'][] = Vtiger_Link_Model::getInstanceFromValues($quickLink);
		return $links;
	}
    
    /**
     * @param int|string $recordId
     * @param string|false $bookmarkName
     * @param string|false $bookmarkUrl
     * @return bool
     */
    public static function savePortalRecord($recordId, $bookmarkName = false, $bookmarkUrl = false) {
        $db = PearDatabase::getInstance();
        if(empty($recordId)) {
            $portalId = $db->getUniqueID('vtiger_portal');
            $query = "INSERT INTO vtiger_portal VALUES(?,?,?,?,?,?)";
            $params = array($portalId, $bookmarkName, $bookmarkUrl, 0, 0, date('Y-m-d H:i:s'));
        }
        else {
            $query = "UPDATE vtiger_portal SET portalname=?, portalurl=? WHERE portalid=?";
            $params = array($bookmarkName, $bookmarkUrl, $recordId);
        }
        
        $db->pquery($query, $params);
        return true;
    }
    
    /**
     * @param int|string $recordId
     * @return array{bookmarkName: string|null, bookmarkUrl: string|null}
     */
    public static function getPortalRecord($recordId) {
        $db = PearDatabase::getInstance();
        
        $result = $db->pquery('SELECT portalname, portalurl FROM vtiger_portal WHERE portalid = ?', array($recordId));
        
        $data['bookmarkName'] = $db->query_result($result, 0, 'portalname');
        $data['bookmarkUrl'] = $db->query_result($result, 0, 'portalurl');
        
        return $data;
    }
    
    /**
     * @param int|string $recordId
     * @return void
     */
    public static function deletePortalRecord($recordId) {
        $db = PearDatabase::getInstance();
        $db->pquery('DELETE FROM vtiger_portal WHERE portalid = ?', array($recordId));
    }
    
    /**
     * @param int|string $recordId
     * @return string|null
     */
    public static function getWebsiteUrl($recordId) {
        $db = PearDatabase::getInstance();
        $result = $db->pquery('SELECT portalurl FROM vtiger_portal WHERE portalid=?', array($recordId));
        
        return $db->query_result($result, 0, 'portalurl');
    }
    
    /**
     * @return list<array{id: string, portalname: string|null}>
     */
    public static function getAllRecords() {
        $db = PearDatabase::getInstance();
        $record = array();
        
        $result = $db->pquery('SELECT portalid, portalname FROM vtiger_portal', array());
        
        for($i = 0; $i < $db->num_rows($result); $i++) {
            // 第 2 引数（$encode）は使われていない。以前は行番号 $i を渡していた
            /** @var array{portalid: string, portalname: string|null} $row 行があることは num_rows() で確かめている */
            $row = $db->fetch_row($result);
            $record[] = array('id' => $row['portalid'], 'portalname' => $row['portalname']);
        }
        
        return $record;
    }
    
    /**
     * @return void
     */
    public static function deleteRecords(Vtiger_Request $request) {
        $searchValue = $request->get('search_value');
        $selectedIds = $request->get('selected_ids');
        $excludedIds = $request->get('excluded_ids');
        
        $db = PearDatabase::getInstance();
        
        $query = 'DELETE FROM vtiger_portal';
        $params = array();
        
        if(!empty($selectedIds) && $selectedIds != 'all' && php7_count($selectedIds) > 0) {
            $query .= " WHERE portalid IN (".generateQuestionMarks($selectedIds).")";
            $params = $selectedIds;
        } else if($selectedIds == 'all') {
            if(empty($searchValue) && php7_count($excludedIds) > 0) {
                $query .= " WHERE portalid NOT IN (".generateQuestionMarks($excludedIds).")";
                $params = $excludedIds;
            } else if(!empty($searchValue) && php7_count($excludedIds) < 1) {
                $query .= " WHERE portalname LIKE '%".$searchValue."%'";
            } else if(!empty($searchValue) && php7_count($excludedIds) > 0) {
                $query .= " WHERE portalname LIKE '%".$searchValue."%' AND portalid NOT IN (".generateQuestionMarks($excludedIds).")";
                $params = $excludedIds;
            }
        }
        $db->pquery($query, $params);
    }
    
    /*
     * Function to get supported utility actions for a module
     */
    /**
     * @return list<string>
     */
    function getUtilityActionsNames() {
        return array();
    }
}
