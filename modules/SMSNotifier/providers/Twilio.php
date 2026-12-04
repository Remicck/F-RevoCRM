<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class SMSNotifier_Twilio_Provider implements SMSNotifier_ISMSProvider_Model {

	/** @var string|null */
	private $userName;
	/** @var string|null */
	private $password;
	/** @var array<string, string> */
	private $parameters = array();

	/** @var string */
	private $SERVICE_URI = 'https://api.twilio.com/2010-04-01/Accounts/{sid}/SMS/Messages';
	/** @var list<array{name: string, label: string, type: string, picklistvalues?: array<int|string, string>}> */
	private static $REQUIRED_PARAMETERS = array(array('name'=>'AccountSID','label'=>'Account SID','type'=>'text'),
												array('name'=>'AuthToken','label'=>'Auth Token','type'=>'text'),
												array('name'=>'From','label'=>'From','type'=>'text'));

	/**
	 * Function to get provider name
	 * @return string provider name
	 */
	public function getName() {
		return 'Twilio';
	}

	/**
	 * Function to get required parameters other than (userName, password)
	 * @return list<array{name: string, label: string, type: string, picklistvalues?: array<int|string, string>}>
	 */
	public function getRequiredParams() {
		return self::$REQUIRED_PARAMETERS;
	}

	/**
	 * Function to get service URL to use for a given type
	 * @param string|false $type like SEND, PING, QUERY
	 * @return string|false
	 */
	public function getServiceURL($type = false) {
		$accountSID = $this->getParameter('AccountSID');
		$this->SERVICE_URI = str_replace('{sid}', (string) $accountSID, $this->SERVICE_URI);
		if($type) {
			switch(strtoupper($type)) {
				case self::SERVICE_AUTH:	return $this->SERVICE_URI . '/http/auth';
				case self::SERVICE_SEND:	return $this->SERVICE_URI . '/http/sendmsg';
				case self::SERVICE_QUERY:	return $this->SERVICE_URI . '/http/querymsg';
			}
		}
		return $this->SERVICE_URI;
	}

	/**
	 * Function to set authentication parameters
	 * @param string $userName
	 * @param string $password
	 * @return void
	 */
	public function setAuthParameters($userName, $password) {
		$this->userName = $userName;
		$this->password = $password;
	}

	/**
	 * Function to set non-auth parameter.
	 * @param string $key
	 * @param string $value
	 * @return void
	 */
	public function setParameter($key, $value) {
		$this->parameters[$key] = $value;
	}

	/**
	 * Function to get parameter value
	 * @param string $key
	 * @param string|false $defaultValue
	 * @return string|false
	 */
	public function getParameter($key, $defaultValue = false) {
		if(isset($this->parameters[$key])) {
			return $this->parameters[$key];
		}
		return $defaultValue;
	}

	/**
	 * Function to prepare parameters
	 * @return array<string, string|false>
	 */
	protected function prepareParameters() {
		$params = array();
		foreach (self::$REQUIRED_PARAMETERS as $key=>$fieldInfo) {
			$params[$fieldInfo['name']] = $this->getParameter($fieldInfo['name']);
		}
		return $params;
	}

	/**
	 * Function to handle SMS Send operation
	 * @param string $message
	 * @param string|array<int|string, string> $toNumbers One or Array of numbers
	 * @return list<array<string, mixed>>
	 */
	public function send($message, $toNumbers) {
		if(!is_array($toNumbers)) {
			$toNumbers = array($toNumbers);
		}
		$params = $this->prepareParameters();
		$httpClient = new Vtiger_Net_Client($this->getServiceURL());
		$httpClient->setHeaders(array('Authorization' => 'Basic '.base64_encode($params['AccountSID'].':'.$params['AuthToken'])));
		
		
		$results = array();
		foreach($toNumbers as $toNumber) {
			$xmlResponse = $httpClient->doPost(array('From'=>$params['From'], 'To'=>$toNumber,'Body'=>$message));
			
			$xmlObject = simplexml_load_string($xmlResponse);
			$result = array();
			// 応答を XML として読めないときは失敗として扱う
			if($xmlObject !== false && $xmlObject->SMSMessage) {
				$result['id'] = (string)$xmlObject->SMSMessage->Sid;
				$status = (string)$xmlObject->SMSMessage->Status;
				$result['status'] = (string)$xmlObject->SMSMessage->Status;
				$result['to'] = (string)$xmlObject->SMSMessage->To;

				switch($status) {
					case 'queued'		:
					case 'sending'		:	$status = self::MSG_STATUS_PROCESSING;
											break;
					case 'sent'			:	$status = self::MSG_STATUS_DISPATCHED;
											break;
					case 'delivered'	:	$status = self::MSG_STATUS_DELIVERED;
											break;
					case 'undelivered'	:
					case 'failed'		:	$status = self::MSG_STATUS_FAILED;
											break;
				}
				$results[] = $result;
			} else {
				$result['error'] = true;
				$result['statusmessage'] = $xmlObject !== false ? (string)$xmlObject->RestException->Message : '';
				$result['to'] = $toNumber;
				$results[] = $result;
			}
		}
		return $results;
	}

	/**
	 * Function to get query for status using messgae id
	 * @param string $messageId
	 * @return array<string, bool|int|string>
	 */
	public function query($messageId) {
		$params = $this->prepareParameters();
		$params['Sid'] = $messageId;

		$params = $this->prepareParameters();
		$httpClient = new Vtiger_Net_Client($this->getServiceURL().'/'.$messageId);
		$httpClient->setHeaders(array('Authorization' => 'Basic '.base64_encode($params['AccountSID'].':'.$params['AuthToken'])));
		
		$xmlResponse = $httpClient->doGet(array());
		$xmlObject = simplexml_load_string($xmlResponse);

		$result = array();
		$result['error'] = false;
		$status = $xmlObject !== false ? (string)$xmlObject->Message->Status : '';

		switch($status) {
			case 'queued'		:
			case 'sending'		:	$status = self::MSG_STATUS_PROCESSING;
									$result['needlookup'] = 1;
									break;
								
			case 'sent'			:	$status = self::MSG_STATUS_DISPATCHED;
									$result['needlookup'] = 1;
									break;
								
			case 'delivered'	:	$status = self::MSG_STATUS_DELIVERED;
									$result['needlookup'] = 0;
									break;
								
			case 'undelivered'	:
			case 'failed'		:	
			default				:	$status = self::MSG_STATUS_FAILED;
									$result['needlookup'] = 1;
									break;
		}

		$result['status'] = $status;
		$result['statusmessage'] = $status;
		
		return $result;
	}

	/**
	 * @return string
	 */
	function getProviderEditFieldTemplateName() {
		return 'Twilio.tpl';
	}
}
?>