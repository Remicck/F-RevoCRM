<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class SMSNotifier_TextAnywhere_Provider implements SMSNotifier_ISMSProvider_Model {

	/** @var string|null */
	private $userName;
	/** @var string|null */
	private $password;
	/** @var array<string, string> */
	private $parameters = array();

	const SERVICE_URI = 'http://www.textapp.net/webservice/httpservice.aspx';

	/** @var list<array{name: string, label: string, type: string, picklistvalues?: array<int|string, string>}> */
	private static $REQUIRED_PARAMETERS = array(
		array('name' => 'Originator', 'label' => 'Originator', 'type' => 'text'),
		array('name' => 'CharacterSet', 'label' => 'CharacterSet', 'type' => 'picklist', 'picklistvalues' => array('1' => 'Unicode', '2' => 'GSM'))
	);

	function __construct() {
		
	}

	/**
	 * Function to get provider name
	 * @return string provider name
	 */
	public function getName() {
		return 'TextAnywhere';
	}

	/**
	 * @return void
	 * @param string $username
	 * @param string $password
	 */
	public function setAuthParameters($username, $password) {
		$this->userName = $username;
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
	 * @param string|false $defvalue
	 * @return ($defvalue is string ? string : string|false)
	 */
	public function getParameter($key, $defvalue = false) {
		if (isset($this->parameters[$key])) {
			return $this->parameters[$key];
		}
		return $defvalue;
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
				case self::SERVICE_AUTH: return self::SERVICE_URI . '';
				case self::SERVICE_SEND: return self::SERVICE_URI . '?method=SendSMS&';
				case self::SERVICE_QUERY: return self::SERVICE_URI . '?method=GetSMSStatus&';
			}
		}
		return false;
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

		$tonumbers = $this->cleanNumbers($tonumbers);
		$clientMessageReference = $this->generateClientMessageReference();
		$response = $this->sendMessage($clientMessageReference, $message, $tonumbers);
		return $this->processSendMessageResult($response, $clientMessageReference, $tonumbers);
	}

	/**
	 * @param string $messageid
	 * @return array<string, mixed>
	 */
	public function query($messageid) {
		/** @var list<string> $messageidSplit 区切りは固定の文字列なので分割に失敗しない */
		$messageidSplit = split('--', $messageid);
		$clientMessageReference = trim($messageidSplit[0]);
		$number = trim($messageidSplit[1]);

		$response = $this->queryMessage($clientMessageReference);
		return $this->processQueryMessageResult($response, $number);
	}

	/**
	 * @param array<int|string, string> $numbers
	 * @return array<int|string, string>
	 */
	private function cleanNumbers($numbers) {
		$pattern = '/[^\+\d]/';
		$replacement = '';
		return preg_replace($pattern, $replacement, $numbers);
	}

	/**
	 * @return string
	 */
	private function generateClientMessageReference() {
		return uniqid();
	}

	/**
	 * @param string $email
	 * @return bool
	 */
	private function validEmail($email) {
		$isValid = true;
		$atIndex = strrpos($email, "@");
		if ($atIndex === false) {
			$isValid = false;
		} else {
			$domain = substr($email, $atIndex + 1);
			$local = substr($email, 0, $atIndex);
			$localLen = strlen($local);
			$domainLen = strlen($domain);
			if ($localLen < 1 || $localLen > 64) {
				// local part length exceeded
				$isValid = false;
			} else if ($domainLen < 1 || $domainLen > 255) {
				// domain part length exceeded
				$isValid = false;
			} else if ($local[0] == '.' || $local[$localLen - 1] == '.') {
				// local part starts or ends with '.'
				$isValid = false;
			} else if (preg_match('/\\.\\./', $local)) {
				// local part has two consecutive dots
				$isValid = false;
			} else if (!preg_match('/^[A-Za-z0-9\\-\\.]+$/', $domain)) {
				// character not valid in domain part
				$isValid = false;
			} else if (preg_match('/\\.\\./', $domain)) {
				// domain part has two consecutive dots
				$isValid = false;
			} else if (!preg_match('/^(\\\\.|[A-Za-z0-9!#%&`_=\\/$\'*+?^{}|~.-])+$/', str_replace("\\\\", "", $local))) {
				// character not valid in local part unless
				// local part is quoted
				if (!preg_match('/^"(\\\\"|[^"])+"$/', str_replace("\\\\", "", $local))) {
					$isValid = false;
				}
			}
		}
		return $isValid;
	}

	/**
	 * @return int
	 * @param string $originator
	 */
	private function getReplyMethodID($originator) {
		if (substr($originator, 0, 1) === '+' && is_numeric(substr($originator, 1))) {
			return 4;
		} else if ($this->validEmail($originator)) {
			return 2;
		} else {
			return 1;
		}
	}

	/**
	 * @param string $clientMessageReference
	 * @param string $message
	 * @param array<int|string, string> $tonumbers
	 * @return string|false Vtiger_Net_Client::doPost() の応答（失敗時は false）
	 */
	private function sendMessage($clientMessageReference, $message, $tonumbers) {
		// 既定値に '' を渡しているので false にはならない
		$originator = (string) $this->getParameter('Originator', '');
		$replyMethodID = $this->getReplyMethodID($originator);

		$replyData = '';
		if ($replyMethodID == 2) {
			$replyData = $originator;
			$originator = '';
		}

		$characterSetID = $this->getParameter('CharacterSet', '2');

		$current_user = new Users();
		$current_user->retrieveCurrentUserInfoFromFile(Users::getActiveAdminId());

		$serviceURL = $this->getServiceURL(self::SERVICE_SEND);
		$serviceURL = $serviceURL . 'returnCSVString=' . 'true' . '&';
		$serviceURL = $serviceURL . 'externalLogin=' . urlencode((string) $this->userName) . '&';
		$serviceURL = $serviceURL . 'password=' . urlencode((string) $this->password) . '&';
		$serviceURL = $serviceURL . 'clientBillingReference=' . urlencode('vTiger' . '-' . $current_user->user_name) . '&';
		$serviceURL = $serviceURL . 'clientMessageReference=' . urlencode($clientMessageReference) . '&';
		$serviceURL = $serviceURL . 'originator=' . urlencode($originator) . '&';
		$serviceURL = $serviceURL . 'body=' . urlencode(html_entity_decode($message)) . '&';
		$serviceURL = $serviceURL . 'destinations=' . urlencode(implode(',', $tonumbers)) . '&';
		$serviceURL = $serviceURL . 'validity=' . urlencode('72') . '&';
		$serviceURL = $serviceURL . 'characterSetID=' . urlencode($characterSetID) . '&';
		$serviceURL = $serviceURL . 'replyMethodID=' . urlencode((string) $replyMethodID) . '&';
		$serviceURL = $serviceURL . 'replyData=' . urlencode($replyData) . '&';
		$serviceURL = $serviceURL . 'statusNotificationUrl=';

		$httpClient = new Vtiger_Net_Client($serviceURL);
		return $httpClient->doPost(array());
	}

	/**
	 * @param string $clientMessageReference
	 * @param string|false $response Vtiger_Net_Client::doPost() の応答（失敗時は false）
	 * @param array<int|string, string> $tonumbers
	 * @return list<array<string, mixed>>
	 */
	private function processSendMessageResult($response, $clientMessageReference, $tonumbers) {
		$results = array();

		/** @var list<string> $responseLines 区切りは固定の改行なので分割に失敗しない（失敗時の応答 false は空文字として分割する） */
		$responseLines = split("\n", (string) $response);

		if (trim($responseLines[0]) === '#1#') {
			//Successful transaction
			/** @var list<string> $numberResults 区切りは固定の文字なので分割に失敗しない */
			$numberResults = split(",", $responseLines[1]);
			foreach ($numberResults as $numberResult) {
				/** @var list<string> $numberResultSplit 区切りは固定の文字なので分割に失敗しない */
				$numberResultSplit = split(":", $numberResult);
				$number = trim($numberResultSplit[0]);
				$code = trim($numberResultSplit[1]);

				$result = array();

				if ($code != '1') {
					$result['error'] = true;
					$result['statusmessage'] = $code;
					$result['to'] = $number;
				} else {
					$result['error'] = false;
					$result['id'] = $clientMessageReference . '--' . $number;
					$result['status'] = self::MSG_STATUS_PROCESSING;
					$result['statusmessage'] = $code;
					$result['to'] = $number;
				}
				$results[] = $result;
			}
		} else {
			//Transaction failed
			foreach ($tonumbers as $number) {
				$result = array('error' => true, 'statusmessage' => $responseLines[0], 'to' => $number);
				$results[] = $result;
			}
		}

		return $results;
	}

	/**
	 * @param string $clientMessageReference
	 * @return string|false Vtiger_Net_Client::doPost() の応答（失敗時は false）
	 */
	private function queryMessage($clientMessageReference) {
		$serviceURL = $this->getServiceURL(self::SERVICE_QUERY);
		$serviceURL = $serviceURL . 'returnCSVString=' . 'true' . '&';
		$serviceURL = $serviceURL . 'externalLogin=' . urlencode((string) $this->userName) . '&';
		$serviceURL = $serviceURL . 'password=' . urlencode((string) $this->password) . '&';
		$serviceURL = $serviceURL . 'clientMessageReference=' . urlencode($clientMessageReference);

		$httpClient = new Vtiger_Net_Client($serviceURL);
		return $httpClient->doPost(array());
	}

	/**
	 * @param string $number
	 * @param string|false $response Vtiger_Net_Client::doPost() の応答（失敗時は false）
	 * @return array<string, mixed>
	 */
	private function processQueryMessageResult($response, $number) {
		$result = array();

		/** @var list<string> $responseLines 区切りは固定の改行なので分割に失敗しない（失敗時の応答 false は空文字として分割する） */
		$responseLines = split("\n", (string) $response);

		if (trim($responseLines[0]) === '#1#') {
			//Successful transaction
			/** @var list<string> $numberResults 区切りは固定の文字なので分割に失敗しない */
			$numberResults = split(",", $responseLines[1]);
			foreach ($numberResults as $numberResult) {
				/** @var list<string> $numberResultSplit 区切りは固定の文字なので分割に失敗しない */
				$numberResultSplit = split(":", $numberResult);
				$thisNumber = trim($numberResultSplit[0]);
				$code = (int) trim($numberResultSplit[1]);

				if ($thisNumber != $number) {
					continue;
				}

				if ($code >= 400 && $code <= 499) {
					$result['error'] = false;
					$result['status'] = self::MSG_STATUS_DELIVERED;
					$result['needlookup'] = 0;
					$result['statusmessage'] = $code;
				} else if ($code >= 500 && $code <= 599) {
					$result['error'] = false;
					$result['status'] = self::MSG_STATUS_FAILED;
					$result['needlookup'] = 0;
					$result['statusmessage'] = $code;
				} else if ($code >= 600 && $code <= 699) {
					$result['error'] = false;
					$result['status'] = self::MSG_STATUS_DISPATCHED;
					$result['needlookup'] = 1;
					$result['statusmessage'] = $code;
				}
				break;
			}
		} else {
			//Transaction failed
			$result['error'] = true;
			$result['needlookup'] = 1;
			$result['statusmessage'] = $responseLines[0];
		}
		return $result;
	}

	/**
	 * @return string
	 */
	public function getProviderEditFieldTemplateName() {
		return 'TextAnyWhereEditField.tpl';
	}

}

?>