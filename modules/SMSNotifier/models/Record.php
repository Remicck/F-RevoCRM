<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/
vimport('~~/modules/SMSNotifier/SMSNotifier.php');

class SMSNotifier_Record_Model extends Vtiger_Record_Model {

	/**
	 * @param string $message
	 * @param string $moduleName
	 * @return int|string|null
	 * @param array<int|string, string> $toNumbers
	 * @param int|string|null $currentUserId
	 * @param array<int|string, int|string> $recordIds
	 */
	public static function SendSMS($message, $toNumbers, $currentUserId, $recordIds, $moduleName) {
		return SMSNotifier::sendsms($message, $toNumbers, $currentUserId, $recordIds, $moduleName);
	}

	/**
	 * @return $this
	 */
	public function checkStatus() {
		/** @var int|string $recordId */
		$recordId = $this->get('id');
		$statusDetails = SMSNotifier::smsquery($recordId);
		$statusColor = $this->getColorForStatus($statusDetails[0]['status']);

		$this->setData($statusDetails[0]);

		return $this;
	}

	/**
	 * @return string
	 */
	public function getCheckStatusUrl() {
		return "index.php?module=".$this->getModuleName()."&view=CheckStatus&record=".$this->getId();
	}

	/**
	 * @return string
	 * @param mixed $smsStatus vtiger_smsnotifier_status.status の値（== で比べるだけ）
	 */
	public function getColorForStatus($smsStatus) {
		if ($smsStatus == 'Processing') {
			$statusColor = '#FFFCDF';
		} elseif ($smsStatus == 'Dispatched') {
			$statusColor = '#E8FFCF';
		} elseif ($smsStatus == 'Failed') {
			$statusColor = '#FFE2AF';
		} else {
			$statusColor = '#FFFFFF';
		}
		return $statusColor;
	}
}