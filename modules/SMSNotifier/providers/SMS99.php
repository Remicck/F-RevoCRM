<?php
/*********************************************************************************
 ** The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ********************************************************************************/

class SMSNotifier_SMS99_Provider implements SMSNotifier_ISMSProvider_Model {

	/** @var string|null */
	private $_username;
	/** @var string|null */
	private $_password;
	/** @var array<string, string> */
	private $_parameters = array();

	const SERVICE_URI = 'http://labs.sms99.in/';

	/** @var list<string> */
	private static $REQUIRED_PARAMETERS = array('from');

	function __construct() {
		
	}

	/**
	 * @return string
	 */
	public function getName() {
		return 'SMS99';
	}

	/**
	 * @return void
	 * @param string $username
	 * @param string $password
	 */
	public function setAuthParameters($username, $password) {
		$this->_username = $username;
		$this->_password = $password;
	}

	/**
	 * @return void
	 * @param string $key
	 * @param string $value
	 */
	public function setParameter($key, $value) {
		$this->_parameters[$key] = $value;
	}

	/**
	 * @param string $key
	 * @param string|false $defvalue
	 * @return string|false
	 */
	public function getParameter($key, $defvalue = false) {
		if (isset($this->_parameters[$key])) {
			return $this->_parameters[$key];
		}
		return $defvalue;
	}

	/**
	 * @return list<string>
	 */
	public function getRequiredParams() {
		return self::$REQUIRED_PARAMETERS;
	}

	/**
	 * @return string|false
	 * @param string|false $type
	 */
	public function getServiceURL($type = false) {
		if ($type) {
			switch (strtoupper($type)) {
				case self::SERVICE_AUTH : return self::SERVICE_URI . 'spanelv2/api.php';
				case self::SERVICE_SEND : return self::SERVICE_URI . 'spanelv2/api.php';
				case self::SERVICE_QUERY : return self::SERVICE_URI . 'spanelv2/api.php';
			}
		}
		return false;
	}

	/**
	 * @return array<string, string|false|null>
	 */
	protected function prepareParameters() {
		$params = array('username' => $this->_username, 'password' => $this->_password);
		foreach (self::$REQUIRED_PARAMETERS as $key) {
			$params[$key] = $this->getParameter($key);
		}
		return $params;
	}

	/**
	 * @param string $message
	 * @param string|array<int|string, string> $tonumbers
	 * @return array<int|string, array<string, mixed>>
	 */
	public function send($message, $tonumbers) {
		if (!is_array($tonumbers)) {
			$tonumbers = array($tonumbers);
		}
		foreach ($tonumbers as $i => $tonumber) {
			$tonumbers[$i] = str_replace(array('(', ')', ' ', '+', '-'), '', $tonumber);
		}

		$params = $this->prepareParameters();
		$params['message'] = $message;
		$params['to'] = implode(',', $tonumbers);

		$serviceURL = $this->getServiceURL(self::SERVICE_SEND);
		$httpClient = new Vtiger_Net_Client($serviceURL);
		$messageId = $httpClient->doGet($params);
		$queryResult = $this->query($messageId);
		$result = array(
			'id' => $messageId,
			'status' => $queryResult['status'],
			'error' => false
		);
		if ($queryResult['status'] == self::MSG_STATUS_FAILED) {
			$result['error'] = true;
		}
		$results = array();
		foreach ($tonumbers as $i => $tonumber) {
			$results[$i] = $result;
			$results[$i]['to'] = $tonumber;
		}

		return $results;
	}

	/**
	 * @return array<string, int|string>
	 * @param string $messageid
	 */
	public function query($messageid) {
		$params = array('username' => $this->_username, 'password' => $this->_password, 'msgid' => $messageid);
		$serviceURL = $this->getServiceURL(self::SERVICE_QUERY);
		$httpClient = new Vtiger_Net_Client($serviceURL);
		$response = $httpClient->doGet($params);
		$result = array();
		if (stripos($response, 'Delivered') !== false) {
			$result['status'] = self::MSG_STATUS_DISPATCHED;
			$result['needlookup'] = 0;
			$result['statusmessage'] = 'Message delivered';
		} else if (stripos($response, 'Submitted') !== false) {
			$result['status'] = self::MSG_STATUS_PROCESSING;
			$result['needlookup'] = 1;
			$result['statusmessage'] = 'Message submitted for processing';
		} else {
			$result['status'] = self::MSG_STATUS_FAILED;
			$result['needlookup'] = 0;
			$result['statusmessage'] = 'Message delivery failed.';
		}

		return $result;
	}

}

?>