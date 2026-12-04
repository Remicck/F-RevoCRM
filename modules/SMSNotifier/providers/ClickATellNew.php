<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class SMSNotifier_ClickATellNew_Provider implements SMSNotifier_ISMSProvider_Model {

	/** @var array<string, string> */
	private $parameters = array();
    /** @var list<string> */
    private static $SKIPPED_PARAMS = array('callback');
	/** @var string */
	private $API_URI = 'https://platform.clickatell.com/messages';
	/** @var list<array{name: string, label: string, type: string, picklistvalues?: array<int|string, string>, value?: string, helpText?: string}> */
	private static $REQUIRED_PARAMETERS = array(array('name'=>'callback','label'=>'Enable delivery notifications URL','type'=>'url'),array('name'=>'api_key','label'=>'API Key','type'=>'text'));


	/**
	 * Function to get provider name
	 * @return string provider name
	 */
	public function getName() {
		return 'ClickATellNew';
	}

	/**
	 * Function to get required parameters other than (userName, password)
	 * @return list<array{name: string, label: string, type: string, picklistvalues?: array<int|string, string>, value?: string, helpText?: string}>
	 */
	public function getRequiredParams() {
        //To set default values
        foreach (self::$REQUIRED_PARAMETERS as $index => $parameters) {
            switch ($parameters['name']) {
                case 'callback' :
                    $parameters['value'] = $this->generateCallbackURL();
                    $parameters['helpText'] = vtranslate('LBL_CLICKATELLNEW_CALLBACKURL_INFO', 'Settings:SMSNotifier');
                    break;
            }
            self::$REQUIRED_PARAMETERS[$index] = $parameters;
        }
        return self::$REQUIRED_PARAMETERS;
    }

    /**
	 * Function to set authentication parameters
	 * @param string $userName
	 * @param string $password
	 * @return bool
	 */
	public function setAuthParameters($userName, $password) {
		return false;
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
		//Default parameters required by provider
		$params = array();
		foreach (self::$REQUIRED_PARAMETERS as $key=>$fieldInfo) {
			if(in_array($fieldInfo['name'], self::$SKIPPED_PARAMS)) continue;
			$params[$fieldInfo['name']] = $this->getParameter($fieldInfo['name']);
		}
		return $params;
	}
	
	/**
	 * Function to get service URL to use for a given type
	 * @param string|false $type like SEND, PING, QUERY
	 * @return string|false
	 */
	public function getServiceURL($type = false) {
		return $this->API_URI;
	}

	/**
	 * Function to handle SMS Send operation
	 * @param string $message
	 * @param string|array<int|string, string> $toNumbers One or Array of numbers
	 * @return list<array<string, mixed>>
	 */
	public function send($message, $toNumbers) {
        if (!is_array($toNumbers)) {
            $toNumbers = array($toNumbers);
        }

        $params = $this->prepareParameters();
        $params['text'] = $message;
        $params['to'] = implode(',', $toNumbers);
        $messageParams = array(
            'content' => $params['text'],
            'to' => $toNumbers,
        );
     
        $headers = array('Content-Type' => 'application/json', 'Authorization' => $params['api_key']);
        $httpClient = new Vtiger_Net_Client($this->getServiceURL());
        $httpClient->setHeaders($headers);
        $response = $httpClient->doPost(json_encode($messageParams));
        $decodedResponse = Zend_Json::decode($response);
        $results = array();

        // 応答に messages が無いときは結果なし
        $responseMessages = array();
        if (is_array($decodedResponse) && isset($decodedResponse['messages']) && is_array($decodedResponse['messages'])) {
            $responseMessages = $decodedResponse['messages'];
        }
        foreach ($responseMessages as $index => $responseMessage) {
            /** @var array<string, mixed> $responseMessage ClickATell の応答の 1 件（accepted / apiMessageId / to / error） */
            $result = array();
            if ($responseMessage['accepted'] == 1) {
                $result['id'] = $responseMessage['apiMessageId'];
                $result['to'] = $responseMessage['to'];
                $result['status'] = self::MSG_STATUS_PROCESSING;
            } else {
                $result['error'] = true;
                $result['statusmessage'] = $responseMessage['error'];
                $result['to'] = $responseMessage['to'];
            }
            $results[] = $result;
        }

        return $results;
    }

    /**
     * Function to get query for status using messgae id
     * @param string $messageId
	 * @return array<string, mixed>
     */
	public function query($messageId) {
		$result = array();
		
		$messageInfo = $this->getMessageStatus($messageId);
		$result['statusmessage'] = $messageInfo['statusmessage'];
		$result['status'] = $messageInfo['status'];
		$result['needlookup'] = 0;
		return $result;
	}
	
	
	/**
	 * @return string
	 */
	function generateCallbackURL() {
		global $site_URL;
		$secret = md5((string) strtotime(date('Y-m-d H:i:s')));
		$siteUrl = trim($site_URL, '/');
		return $siteUrl."/modules/SMSNotifier/callbacks/ClickATellNew.php?vtsecret=".$secret;
	}
	
	/**
	 * @param string $messageId
	 * @return array<int|string, string|null>
	 */
	function getMessageStatus($messageId) {
		$db = PearDatabase::getInstance();
		$query = "SELECT * FROM vtiger_smsnotifier_status WHERE smsmessageid=?";
		$result = $db->pquery($query, array($messageId));
		
		if($db->num_rows($result) > 0) {
			$row = $db->query_result_rowdata($result, 0);
			if ($row !== false) {
				return $row;
			}
		}
		return array();
	}
	/**
	 * @return string
	 */
	function getProviderEditFieldTemplateName() {
		return 'ClickATellNew.tpl';
	}
    
	/**
	 * @return void
	 */
	function updateMessageStatus(Vtiger_Request $request) {
		$messageId = $request->get('messageId');
		$status = $request->get('status');
		$messageDescription = $request->get('statusDescription');		
		$db = PearDatabase::getInstance();
		$query = "UPDATE vtiger_smsnotifier_status SET status=?, statusmessage=? WHERE smsmessageid=?";
		$db->pquery($query, array($status, $messageDescription, $messageId));
	}
	
	/**
	 * @param Vtiger_Request $request
	 * @return bool
	 */
	function validateRequest($request) {
		$db = PearDatabase::getInstance();
		$query = "SELECT id FROM vtiger_smsnotifier_servers WHERE parameters like ? AND providertype=? AND isactive=?";
		$result = $db->pquery($query, array('%'.$request->get('vtsecret').'%', $this->getName(), 1));
		
		if($db->num_rows($result) > 0) {
			return true;
		}
		return false;
	}
	

}
?>