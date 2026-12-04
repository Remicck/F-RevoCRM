<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

include_once 'include/Webservices/DescribeObject.php';
include_once 'include/Webservices/Query.php';

class Mobile_WS_FetchReferenceRecords extends Mobile_WS_Controller {
    
    /**
     * @return Mobile_API_Response
     */
    function process(Mobile_API_Request $request) {
        
        $response = new Mobile_API_Response();
		$current_user = $this->getLoggedInUser();
        
        //fetch reference records request params
        $referenceModule = $request->get('module');
        $searchKey = $request->get('searchValue');
        // モジュール名と検索語は文字列で届く
        if (!is_string($referenceModule) || !is_string($searchKey)) {
            throw new Exception('Invalid request');
        }
        
        /** @var array{labelFields: string} $describe */
        $describe = vtws_describe($referenceModule, $current_user);
        $labelFields = $describe['labelFields'];
        
        $labelFieldsArray = explode(',', $labelFields);
        
        $sql = sprintf("SELECT %s FROM %s WHERE ",$labelFields,$referenceModule);
        
        foreach($labelFieldsArray as $labelField) {
            
            $sql .= $labelField . " LIKE '%" . $searchKey . "%' OR ";
        }
        $sql = rtrim($sql,' OR ') . ';';

        $wsresult = vtws_query($sql,$current_user);
        
        $referenceRecords = array();
        // 問い合わせの解析に失敗したとき（文字列が返る）は 1 件も無い
        foreach((is_array($wsresult) ? $wsresult : array()) as $result) {
            $record = array('label' => '');
            foreach($labelFieldsArray as $labelField) {
                /** @var string|null $labelValue 名前の項目の値 */
                $labelValue = $result[$labelField];
                $record['label'] .= $labelValue . ' ';
            }
            $record['label'] = trim($record['label']);
            /** @var string $recordId webservice ID */
            $recordId = $result['id'];
            $record['value'] = decode_html($recordId);
            $referenceRecords[] = $record;
        }
        
        $response->setResult($referenceRecords);
        return $response;
    }
    
}
?>