<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

vimport('~~/vtlib/Vtiger/Net/Client.php');

/**
 * 同梱のプロバイダはすべて getName() を実装しており、設定画面（Settings_SMSNotifier）が呼んでいる
 * @method string getName()
 */
interface SMSNotifier_ISMSProvider_Model {

	const MSG_STATUS_DISPATCHED = 'Dispatched';
	const MSG_STATUS_PROCESSING = 'Processing';
	const MSG_STATUS_DELIVERED  = 'Delivered';
	const MSG_STATUS_FAILED     = 'Failed';
	const MSG_STATUS_ERROR      = 'ERR: ';

	const SERVICE_SEND = 'SEND';
	const SERVICE_QUERY= 'QUERY';
	const SERVICE_PING = 'PING';
	const SERVICE_AUTH = 'AUTH';

	/**
	 * Function to get required parameters other than (userName, password)
	 * @return list<string>|list<array{name: string, label: string, type: string, picklistvalues?: array<int|string, string>, value?: string, helpText?: string}> 項目名の一覧、または項目定義の一覧
	 */
	public function getRequiredParams();

	/**
	 * Function to get service URL to use for a given type
	 * @param string|false $type like SEND, PING, QUERY
	 * @return string|false
	 */
	public function getServiceURL($type = false);

	/**
	 * Function to set authentication parameters
	 * @param string $userName
	 * @param string $password
	 * @return void
	 */
	public function setAuthParameters($userName, $password);

	/**
	 * Function to set non-auth parameter.
	 * @param string $key
	 * @param string $value
	 * @return void
	 */
	public function setParameter($key, $value);

	/**
	 * Function to handle SMS Send operation
	 * @param string $message
	 * @param string|array<int|string, string> $toNumbers One or Array of numbers
	 * @return array<int|string, array<string, mixed>>
	 */
	public function send($message, $toNumbers);

	/**
	 * Function to get query for status using messgae id
	 * @param string $messageId
	 * @return array<string, mixed>
	 */
	public function query($messageId);

}
?>
