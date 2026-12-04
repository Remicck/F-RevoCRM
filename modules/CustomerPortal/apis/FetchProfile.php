<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class CustomerPortal_FetchProfile extends CustomerPortal_API_Abstract {

	/**
	 * @return CustomerPortal_API_Response
	 */
	function process(CustomerPortal_API_Request $request) {
		$response = new CustomerPortal_API_Response();
		$current_user = $this->getActiveUser();

		if ($current_user) {
			$contactId = vtws_getWebserviceEntityId('Contacts', $this->getAuthenticatedCustomerId());
			$encodedContactImage = CustomerPortal_Utils::getImageDetails($this->getAuthenticatedCustomerId(), 'Contacts');
			$accountId = $this->getParent($contactId);

			$contact = vtws_retrieve($contactId, $current_user);
			$contact = CustomerPortal_Utils::resolveRecordValues($contact);
			// 画像が無いときは null
			$contact['imagedata'] = $encodedContactImage['imagedata'] ?? null;
			$contact['imagetype'] = $encodedContactImage['imagetype'] ?? null;
			$response->addToResult('customer_details', $contact);

			if (!empty($accountId)) {
				$idComponents = explode('x', $accountId);
				$encodedAccountImage = CustomerPortal_Utils::getImageDetails($idComponents[1], 'Accounts');
				$account = vtws_retrieve($accountId, $current_user);
				$account = CustomerPortal_Utils::resolveRecordValues($account);
				$account['imagedata'] = $encodedAccountImage['imagedata'] ?? null;
				$account['imagetype'] = $encodedAccountImage['imagetype'] ?? null;
				$response->addToResult('company_details', $account);
			}
		}
		return $response;
	}

}
