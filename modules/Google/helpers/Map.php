<?php

/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

class Google_Map_Helper {

     public function __construct() {
        self::initializeSchema();
    }
    
    /**
     *  Creates table if not exists
     * @return void
     */
    private static function initializeSchema() {
        if (!Vtiger_Utils::CheckTable('vtiger_google_map')) {
            // create table
            Vtiger_Utils::CreateTable('vtiger_google_map', '(module varchar(255), parameter_name varchar(255), parameter_field varchar(255))', true);
            // fill with defaults
            $db = PearDatabase::getInstance();
            $db->pquery("INSERT INTO `vtiger_google_map` (`module`, `parameter_name`, `parameter_field`) VALUES
                         ('Contacts', 'country', 'mailingcountry'),
                         ('Contacts', 'zip', 'mailingzip'),
                         ('Contacts', 'state','mailingstate'),
                         ('Contacts', 'city', 'mailingcity'),
                         ('Contacts', 'street', 'mailingstreet'),
                         ('Leads', 'country', 'country'),
                         ('Leads', 'zip', 'code'),
                         ('Leads', 'state', 'state'),
                         ('Leads', 'city', 'city'),
                         ('Leads', 'street', 'lane'),
                         ('Accounts', 'country', 'bill_country'),
                         ('Accounts', 'zip', 'bill_code'),
                         ('Accounts', 'state', 'bill_state'),
                         ('Accounts', 'city', 'bill_city'),
                         ('Accounts', 'street', 'bill_street')
            ");
        }
    }

	/**
	 * get the location for the record based on the module type
	 * @param Vtiger_Request $request
	 * @return array{label?: string, address: string}
	 */
	static function getLocation($request) {
		$result = array();
		$recordId = $request->get('recordid');
		$module = $request->get('source_module');
		$locationFields = self::getLocationFields($module);
		$address = array();
		if (!empty($locationFields)) {
			$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $module);
			foreach ($locationFields as $key => $value) {
				$address[$key] = Vtiger_Util_Helper::getDecodedValue($recordModel->get($value));
			}
			$result['label'] = $recordModel->getName();
		}
		$result['address'] = implode(",", $address);

		return $result;
	}

	/**
	 * get location values for:
	 * street, city, country
	 * @param string $module
	 * @return array<string, string> 住所の要素（zip・state・city・street・country） => 項目名
	 */
    static function getLocationFields($module) {
        self::initializeSchema();
        $db = PearDatabase::getInstance();
        // モジュール名はパラメータで渡す
        $result = $db->pquery("SELECT * FROM vtiger_google_map WHERE module=?", array($module));
        $number = $db->num_rows($result);
        $retArray = array();
        if ($number >= 1){
            // fill return array with db values
            for($i=0;$i<$number;$i++) {
                // 件数の範囲内で読むので行がある（列は initializeSchema() で作った varchar）
                /** @var array{parameter_name: string, parameter_field: string} $row */
                $row = $db->fetch_row($result);
                $retArray[$row['parameter_name']] = $row['parameter_field'];
            }
        } else {
            // in case nothing came from db
            switch ($module) {
                case 'Contacts': $retArray = array('zip' => 'mailingzip','state' => 'mailingstate','city' => 'mailingcity','street' => 'mailingstreet', 'country' => 'mailingcountry');
                break;
                case 'Leads' : $retArray = array('zip' => 'code', 'state' => 'state', 'city' => 'city', 'street' => 'lane', 'country' => 'country');
                break;
                case 'Accounts' : $retArray = array('zip' => 'bill_code','state' => 'bill_state', 'city' => 'bill_city', 'street' => 'bill_street', 'country' => 'bill_country');
                break;
                default : $retArray = array();
                break;
            }
        }
        return $retArray;
    }

}

?>
