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
        // 値は vtiger_organizationdetails の列（文字列）
        /** @var string|null $organizationName */
        $organizationName = $companyModel->get('organizationname');
        /** @var string|null $address */
        $address = $companyModel->get('address');
        /** @var string|null $city */
        $city = $companyModel->get('city');
        /** @var string|null $state */
        $state = $companyModel->get('state');
        /** @var string|null $code */
        $code = $companyModel->get('code');
        /** @var string|null $country */
        $country = $companyModel->get('country');
        $companyDetails = array(
            'street' => decode_html($organizationName .' '.$address),
            'city' => decode_html($city),
            'state' => decode_html($state),
            'code' => decode_html($code),
            'country' =>  decode_html($country),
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
		// 値は住所の項目（文字列の項目）
		/** @var string|null $street */
		$street = $recordModel->get($addressType.'street');
		/** @var string|null $city */
		$city = $recordModel->get($addressType.'city');
		/** @var string|null $state */
		$state = $recordModel->get($addressType.'state');
		/** @var string|null $postalCode */
		$postalCode = $recordModel->get($addressType.$code);
		/** @var string|null $pobox */
		$pobox = $recordModel->get($addressType.'pobox');
		/** @var string|null $country */
		$country = $recordModel->get($addressType.'country');
		$addressDetails = array(
			'street'	=> html_entity_decode((string)$street,	ENT_COMPAT, 'UTF-8'),
			'city'		=> html_entity_decode((string)$city,	ENT_COMPAT, 'UTF-8'), 
			'state'		=> html_entity_decode((string)$state,	ENT_COMPAT, 'UTF-8'), 
			'code'		=> html_entity_decode((string)$postalCode,	ENT_COMPAT, 'UTF-8'),
			'pobox'		=> html_entity_decode((string)$pobox,	ENT_COMPAT, 'UTF-8'),
			'country'	=> html_entity_decode((string)$country,ENT_COMPAT, 'UTF-8'),
		);
		$response = new Vtiger_Response();
		$response->setResult($addressDetails);
		$response->emit();
	}
}

?>