<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class PurchaseOrder_CompanyDetails_Action extends Vtiger_Action_Controller {

	function __construct() {
        parent::__construct();
        $this->exposeMethod('getCompanyDetails');
        $this->exposeMethod('getAddressDetails');
    }

	/**
	 * @return array<int, array<string, mixed>>
	 */
	public function requiresPermission(Vtiger_Request $request){
		$permissions = parent::requiresPermission($request);
		$mode = $request->getMode();
		if(!empty($mode)) {
			switch ($mode) {
				case 'getCompanyDetails':
					$permissions[] = array('module_parameter' => 'module', 'action' => 'DetailView');
					break;
				case 'getAddressDetails':
					$permissions[] = array('module_parameter' => 'module', 'action' => 'DetailView', 'record_parameter' => 'recordId');
					break;
				default:
					break;
			}
		}
		return $permissions;
	}
     
	/**
	 * @return false|null モード指定時は出力して null、無ければ false
	 */
	function process(Vtiger_Request $request) {
		$mode = $request->getMode();
		if(!empty($mode)) {
			echo $this->invokeExposedMethod($mode, $request);
			return null;
		}
		return false;
	}

    /**
     * @param Vtiger_Request $request
     * @return void
     */
    function getCompanyDetails($request){
        $companyModel = Vtiger_CompanyDetails_Model::getInstanceById();
        $companyDetails = array(
            'street' => decode_html($companyModel->get('organizationname') .' '.$companyModel->get('address')),
            'city' => decode_html($companyModel->get('city')),
            'state' => decode_html($companyModel->get('state')),
            'code' => decode_html($companyModel->get('code')),
            'country' =>  decode_html($companyModel->get('country')),
            );
		$response = new Vtiger_Response();
		$response->setResult($companyDetails);
		$response->emit();
	}

	/**
	 * @param Vtiger_Request $request
	 * @return void
	 */
	function getAddressDetails($request){
		$recordModel = Vtiger_Record_Model::getInstanceById($request->get('recordId'));
		$addressType = $request->get('type');
		$code = 'code';
		if($recordModel->getModuleName() == 'Vendors'){
			$addressType = '';
			$code = 'postalcode';
		} else if($recordModel->getModuleName() == 'Contacts'){
			$code = 'zip';
			if($addressType == 'bill')
				$addressType = 'mailing';
			else
				$addressType = 'other';
		} else {
			$addressType = $addressType.'_';
		}
		$addressDetails = array(
			'street'	=> html_entity_decode($recordModel->get($addressType.'street'),	ENT_COMPAT, 'UTF-8'),
			'city'		=> html_entity_decode($recordModel->get($addressType.'city'),	ENT_COMPAT, 'UTF-8'), 
			'state'		=> html_entity_decode($recordModel->get($addressType.'state'),	ENT_COMPAT, 'UTF-8'), 
			'code'		=> html_entity_decode($recordModel->get($addressType.$code),	ENT_COMPAT, 'UTF-8'),
			'pobox'		=> html_entity_decode($recordModel->get($addressType.'pobox'),	ENT_COMPAT, 'UTF-8'),
			'country'	=> html_entity_decode($recordModel->get($addressType.'country'),ENT_COMPAT, 'UTF-8'),
		);
		$response = new Vtiger_Response();
		$response->setResult($addressDetails);
		$response->emit();
	}
}

?>