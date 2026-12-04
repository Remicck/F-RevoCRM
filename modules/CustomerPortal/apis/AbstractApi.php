<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

/**
 * 各操作のクラス（サブクラス）が process() を実装する。
 * @method CustomerPortal_API_Response|null process(CustomerPortal_API_Request $request)
 */
abstract class CustomerPortal_API_Abstract {

	/** @var Users|false */
	private $activeUser = false;
	/** @var Contacts|false */
	private $activeCustomer = false;
	/** @var array<int|string, mixed> */
	protected $resolvedValueCache = array();

	/**
	 * @param Users $user
	 * @return void
	 */
	protected function initActiveUser($user) {
		$this->activeUser = $user;
	}

	/**
	 * @return bool
	 */
	protected function hasActiveUser() {
		$user = $this->getActiveUser();
		return ($user !== false);
	}

	/**
	 * @param Users $user
	 * @return void
	 */
	protected function setActiveUser($user) {
		$this->initActiveUser($user);
	}

	/**
	 * @return Users|false
	 */
	public function getActiveUser() {
		return $this->activeUser;
	}

	/**
	 * @param Contacts $customer
	 * @return void
	 */
	protected function initActiveCustomer($customer) {
		$this->activeCustomer = $customer;
	}

	/**
	 * @return bool
	 */
	protected function hasActiveCustomer() {
		$customer = $this->getActiveCustomer();
		return ($customer !== false);
	}

	/**
	 * @param Contacts $customer
	 * @return void
	 */
	protected function setActiveCustomer($customer) {
		$this->initActiveCustomer($customer);
	}

	/**
	 * @return Contacts|false
	 */
	protected function getActiveCustomer() {
		return $this->activeCustomer;
	}

	/**
	 * 認証済みのユーザーを返す（api.php で認証してから process() を呼ぶので、process() の中では設定済み）
	 * @return Users
	 */
	protected function getAuthenticatedUser() {
		$user = $this->getActiveUser();
		if ($user === false) {
			throw new Exception("Login Required", 1412);
		}
		return $user;
	}

	/**
	 * 認証済みの顧客（担当者）を返す（api.php で認証してから process() を呼ぶので、process() の中では設定済み）
	 * @return Contacts
	 */
	protected function getAuthenticatedCustomer() {
		$customer = $this->getActiveCustomer();
		if ($customer === false) {
			throw new Exception("Login Required", 1412);
		}
		return $customer;
	}

	/**
	 * 認証済みの顧客（担当者）の crmid を返す（認証のときに設定している）
	 * @return int|string
	 */
	protected function getAuthenticatedCustomerId() {
		$customerId = $this->getAuthenticatedCustomer()->id;
		if ($customerId === null) {
			throw new Exception("Login Required", 1412);
		}
		return $customerId;
	}

	/**
	 * @param string $username
	 * @param string $password
	 * @return bool
	 */
	function authenticatePortalUser($username, $password) {
		$customerId = null;
		global $adb;
		$current_date = date("Y-m-d");
		$sql = "SELECT id, user_name, user_password,last_login_time, isactive, support_start_date, support_end_date, cryptmode FROM vtiger_portalinfo
					INNER JOIN vtiger_customerdetails ON vtiger_portalinfo.id=vtiger_customerdetails.customerid
					INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid=vtiger_portalinfo.id
						WHERE vtiger_crmentity.deleted=0 AND user_name=? AND isactive=1 AND vtiger_customerdetails.portal=1
						AND (vtiger_customerdetails.support_start_date <= ? OR vtiger_customerdetails.support_start_date IS NULL)
						AND (vtiger_customerdetails.support_end_date >= ? OR vtiger_customerdetails.support_end_date IS NULL)";

		$result = $adb->pquery($sql, array($username, $current_date, $current_date));
		$num_rows = $adb->num_rows($result);

		$isAuthenticated = false;
		$support_end_date = null;
		if ($num_rows >= 0) {
			for ($i = 0; $i < $num_rows; ++$i) {
				$customerId = $adb->query_result($result, $i, 'id');
				if (Vtiger_Functions::compareEncryptedPassword($password, $adb->query_result($result, $i, 'user_password'), $adb->query_result($result, $i, 'cryptmode'))) {
					break;
				} else {
					$customerId = null;
				}
			}
			$isActive = $adb->query_result($result, $i, 'isactive');
			if ($customerId) {
				$support_end_date = $adb->query_result($result, $i, 'support_end_date');
				if ($isActive && ($support_end_date >= $current_date || $support_end_date == null)) {
					/** @var Contacts $current_customer */
					$current_customer = CRMEntity::getInstance('Contacts');
					$current_customer->id = $customerId;
					$userName = $adb->query_result($result, $i, 'user_name');
					$current_customer->username = $userName;
					$this->setActiveCustomer($current_customer);

					global $current_user;
					/** @var Users $current_user */
					$current_user = CRMEntity::getInstance('Users');
					$userid = Users::getActiveAdminId();
					$current_user->retrieveCurrentUserInfoFromFile($userid);
					$this->setActiveUser($current_user);
					$isAuthenticated = true;
				}
			} else if ($isActive) {
				$module = Users_Module_Model::getInstance('Users');
				$module->saveLoginErrorHistory($username, true);
				throw new Exception("Access to the portal was disabled on ".$support_end_date, 1413);
			} else if ($isActive == 0) {
				$module = Users_Module_Model::getInstance('Users');
				$module->saveLoginErrorHistory($username, true);
				throw new Exception("Portal access has not been enabled for this account.", 1414);
			}
		}
		return $isAuthenticated;
	}

	/**
	 * @param string $contactId
	 * @return string|null
	 */
	protected function getParent($contactId) {
		$sql = sprintf("SELECT account_id FROM Contacts WHERE id = '%s';", $contactId);
		$result = CustomerPortal_Utils::ensureQueryResult(vtws_query($sql, $this->getAuthenticatedUser()));
		/** @var string|null $accountId 参照項目は webservice の ID（例: 11x5）か null */
		$accountId = $result[0]['account_id'];
		return $accountId;
	}

	/**
	 * @param string $module
	 * @param string|false|null $moduleLabel
	 * @param string|null $parentId
	 * @return list<string> webservice の ID（例: 12x34）
	 */
	protected function relatedRecordIds($module, $moduleLabel, $parentId = null) {
		global $adb, $log;
		$relatedIds = array();
		$mode = CustomerPortal_Settings_Utils::getDefaultMode($module);
		if ($parentId == null) {
			$contactWebserviceId = vtws_getWebserviceEntityId('Contacts', $this->getAuthenticatedCustomerId());
			if ($mode == 'mine') {
				$parentId = $contactWebserviceId;
			} else {
				if (in_array($module, array('Products', 'Services'))) {
					$relatedIds = CustomerPortal_Utils::getAllRecordIds($module, $this->getAuthenticatedUser());
					return $relatedIds;
				} else {
					$parentId = $this->getParent($contactWebserviceId);
					if (empty($parentId)) {
						$parentId = $contactWebserviceId;
					}
				}
			}
		}
		$webserviceObject = VtigerWebserviceObject::fromId($adb, $parentId);
		$handlerPath = $webserviceObject->getHandlerPath();
		$handlerClass = $webserviceObject->getHandlerClass();
		require_once $handlerPath;
		/** @var WebserviceEntityOperation $handler */
		$handler = new $handlerClass($webserviceObject, $this->getActiveUser(), $adb, $log);
		/** @var list<string> $relatedIds 関連レコードの webservice の ID */
		$relatedIds = $handler->relatedIds($parentId, $module, (string) $moduleLabel);
		return $relatedIds;
	}

	/**
	 * @param int|string $recordId
	 * @param string|null $module
	 * @param string|false|null $moduleLabel
	 * @return bool
	 */
	protected function isRecordAccessible($recordId, $module = null, $moduleLabel = null) {
		global $adb;

		if (empty($module)) {
			$module = VtigerWebserviceObject::fromId($adb, $recordId)->getEntityName();
			$moduleLabel = CustomerPortal_Utils::getRelatedModuleLabel($module);
		}

		if (empty($moduleLabel)) {
			$moduleLabel = CustomerPortal_Utils::getRelatedModuleLabel($module);
		}
		$mode = CustomerPortal_Settings_Utils::getDefaultMode($module);
		$relatedIds = $this->relatedRecordIds($module, $moduleLabel);
		if (in_array($recordId, $relatedIds) || ($mode == 'all' && in_array($module, array('Products', 'Services')))) {
			return true;
		} else {
			return false;
		}
	}

	/**
	 * @param int|string $recordId
	 * @return bool
	 */
	protected function isFaqPublished($recordId) {
		$sql = sprintf('SELECT faqstatus FROM %s WHERE id=\'%s\';', 'Faq', $recordId);
		$result = CustomerPortal_Utils::ensureQueryResult(vtws_query($sql, $this->getAuthenticatedUser()));
		if ($result[0]['faqstatus'] == 'Published') {
			return true;
		} else {
			return false;
		}
	}

}
