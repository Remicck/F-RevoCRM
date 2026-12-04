<?php
/*********************************************************************************
 ** The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ********************************************************************************/

class SMSNotifier_SolutionsInfini_Provider implements SMSNotifier_ISMSProvider_Model {

	/** @var string|null */
	private $username;
	/** @var string|null */
	private $password;
	/** @var array<string, string> */
	private $parameters = array();

	const SERVICE_URI = 'http://global.sinfini.com/api/v3';

	/**
	 * API の応答（json_decode() した値）から添字の値を読む。添字アクセスと同じ動作にする
	 * （配列ならその値・無ければ null、文字列なら TypeError、それ以外（null など）は null）
	 * @param mixed $container
	 * @param int|string $key
	 * @return mixed
	 */
	private static function getResponseValue($container, $key) {
		if (is_array($container)) {
			return $container[$key] ?? null;
		}
		if (is_string($container)) {
			throw new TypeError('Cannot access offset of type '.gettype($key).' on string');
		}
		return null;
	}

	/** @var list<array{name: string, label: string, type: string, picklistvalues?: array<int|string, string>}> */
	private static $REQUIRED_PARAMETERS = array(
		array('name' => 'api_key', 'label' => 'API Key', 'type' => 'text'),
		array('name' => 'sender', 'label' => 'Sender ID', 'type' => 'text'),
		array('name' => 'unicode', 'label' => 'Character Set', 'type' => 'picklist', 'picklistvalues' => array('1' => 'Unicode', '0' => 'GSM', 'auto' => 'Auto Detect'))
	);

	/**
	 * @return string
	 */
	public function getName() {
		return 'SolutionsInfini';
	}

	/**
	 * @return void
	 * @param string $username
	 * @param string $password
	 */
	public function setAuthParameters($username, $password) {
		$this->username = $username;
		$this->password = $password;
	}

	/**
	 * @return void
	 * @param string $key
	 * @param string $value
	 */
	public function setParameter($key, $value) {
		$this->parameters[$key] = $value;
	}

	/**
	 * @param string $key
	 * @param string|false $defaultvalue
	 * @return string|false
	 */
	public function getParameter($key, $defaultvalue = false) {
		if (isset($this->parameters[$key])) {
			return $this->parameters[$key];
		}
		return $defaultvalue;
	}

	/**
	 * @return list<array{name: string, label: string, type: string, picklistvalues?: array<int|string, string>}>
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
				case self::SERVICE_SEND : return self::SERVICE_URI . '/index.php?method=sms';
				case self::SERVICE_QUERY : return self::SERVICE_URI . '/index.php?method=sms.status';
			}
		}
		return false;
	}

	/**
	 * @return array<string, string|false>
	 */
	protected function prepareParameters() {
		foreach (self::$REQUIRED_PARAMETERS as $requiredParam) {
			$paramName = $requiredParam['name'];
			$params[$paramName] = $this->getParameter($paramName);
		}
		$params['output'] = 'json';
		return $params;
	}

	/**
	 * @param string $message
	 * @param string|array<int|string, string> $tonumbers
	 * @return list<array<string, mixed>>
	 */
	public function send($message, $tonumbers) {
		if (!is_array($tonumbers)) {
			$tonumbers = array($tonumbers);
		}
		foreach ($tonumbers as $i => $tonumber) {
			$tonumbers[$i] = str_replace(array('(', ')', ' ', '-'), '', $tonumber);
		}

		$params = $this->prepareParameters();
		$params['message'] = $message;
		$params['to'] = implode(',', $tonumbers);

		$serviceURL = $this->getServiceURL(self::SERVICE_SEND);
		$httpClient = new Vtiger_Net_Client($serviceURL);
		$response = $httpClient->doGet($params);
		$rows = json_decode($response, true);

		$numbers = explode(',', $params['to']);
		$results = array();
		$i = 0;

		if (self::getResponseValue($rows, 'status') != 'OK') {
			foreach ($numbers as $number) {
				$result = array();
				$result['to'] = $number;
				$result['error'] = true;
				$result['statusmessage'] = self::getResponseValue($rows, 'message');
				$result['id'] = self::getResponseValue(self::getResponseValue(self::getResponseValue($rows, 'data'), $i++), 'id');
				$result['status'] = self::MSG_STATUS_ERROR;
				$results[] = $result;
			}
		} else {
			$data = self::getResponseValue($rows, 'data');
			// data が配列でないときは、以前も foreach で読み飛ばしていた
			foreach (is_array($data) ? $data : array() as $value) {
				if (is_array($value)) {
					$result = array();
					$result['error'] = false;
					$result['to'] = $value['mobile'];
					$result['id'] = $value['id'];
					$result['statusmessage'] = self::getResponseValue($rows, 'message');
					$result['status'] = $this->checkstatus($value['status']);
					$results[] = $result;
				}
			}
		}
		return $results;
	}

	/**
	 * @return string
	 * @param mixed $status API 応答の status（文字列と == で比べるだけ）
	 */
	public function checkstatus($status) {
		if ($status == 'AWAITED-DLR') {
			$result = self::MSG_STATUS_PROCESSING;
		} elseif ($status == 'DELIVRD') {
			$result = self::MSG_STATUS_DELIVERED;
		} else {
			$result = self::MSG_STATUS_FAILED;
		}
		return $result;
	}

	/**
	 * @param string $messageid
	 * @return array<string, mixed>
	 */
	public function query($messageid) {
		$params = $this->prepareParameters();
		$params['id'] = $messageid;
		$serviceURL = $this->getServiceURL(self::SERVICE_QUERY);
		$httpClient = new Vtiger_Net_Client($serviceURL);
		$response = $httpClient->doGet($params);
		$rows = json_decode($response, true);
		$result = array();
		if (self::getResponseValue($rows, 'status') != 'OK') {
			$result['error'] = true;
			$result['status'] = self::MSG_STATUS_ERROR;
			$result['needlookup'] = 1;
			$result['statusmessage'] = self::getResponseValue($rows, 'message');
		} else {
			$result['error'] = false;
			$result['status'] = $this->checkstatus(self::getResponseValue(self::getResponseValue(self::getResponseValue($rows, 'data'), '0'), 'status'));
			$result['needlookup'] = 0;
			$result['statusmessage'] = self::getResponseValue($rows, 'message');
		}
		return $result;
	}

	/**
	 * @return string
	 */
	function getProviderEditFieldTemplateName() {
		return 'BaseProviderEditFields.tpl';
	}

}
