<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class Mobile_WS_TaxByType extends Mobile_WS_Controller{
    
    /**
     * @return Mobile_API_Response
     */
    function process(Mobile_API_Request $request) {
		global $current_user;
		$response = new Mobile_API_Response();
		$current_user = $this->getLoggedInUser();

		$taxType = $request->get('taxType');
        $recordId = $request->get('record');
        
        if ($taxType == "charges" && $recordId){
            $result = $this->getCharges($recordId);
            $response->setResult($result);
            return $response;
        } else {
        	$result = $this->getTaxDetails($taxType);
			$response->setResult($result);
			return $response;
		}
	}
    
    /**
     * @param mixed $taxType リクエストの値（getTableName() で種類と比べる）
     * @return list<array<string, mixed>>|null
     */
    protected function getTaxDetails($taxType){
       $recordDetails = null;
       global $adb;
       $tableName = $this->getTableName($taxType);
       $result = $adb->pquery("SELECT * FROM $tableName WHERE deleted = 0", array());
       $rowCount =  $adb->num_rows($result);
        if($rowCount){
            for($i = 0; $i < $rowCount; $i++){
                $row = $adb->query_result_rowdata($result, $i);
                $recordDetails[] = $row;
            }
        }
        return $recordDetails;
    }
    
    /**
     * @param mixed $recordId リクエストの値（SQL のパラメータとして渡す）
     * @return mixed 保存されている JSON を復元した値。無いときは false
     */
    protected function getCharges($recordId) {
		global $adb;
		$chargesAndItsTaxes = array();
                
		if ($recordId) {
			$result = $adb->pquery('SELECT * FROM vtiger_inventorychargesrel WHERE recordid = ?', array($recordId));
			while ($rowData = $adb->fetch_array($result)) {
				$chargesAndItsTaxes = Zend_Json::decode(html_entity_decode($rowData['charges']));
			}
		}
		if ($chargesAndItsTaxes) {
			return $chargesAndItsTaxes;
		} else {
			return False;
		}
    }
    
    /**
     * @param mixed $taxType リクエストの値（種類の名前と比べる）
     * @return string|null
     */
    protected function getTableName($taxType){
        switch($taxType){
            case 'shipping':
                return 'vtiger_shippingtaxinfo';
            case 'inventory':
                return 'vtiger_inventorytaxinfo';
            case 'charges':
                return 'vtiger_inventorychargesrel';
        }
        return null;
    }
}
