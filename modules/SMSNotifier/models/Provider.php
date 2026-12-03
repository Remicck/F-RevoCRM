<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class SMSNotifier_Provider_Model extends Vtiger_Base_Model {

	/**
	 * Function to get instance of provider model
	 * @param string $providerName
	 * @return SMSNotifier_ISMSProvider_Model|false provider object
	 */
	public static function getInstance($providerName) {
		if(!empty($providerName)) {
			$providerName = trim($providerName);
			$className = Vtiger_Loader::getComponentClassName('Provider', $providerName, 'SMSNotifier');
			/** @var SMSNotifier_ISMSProvider_Model $provider providers/ 配下のクラスはすべてこのインターフェースを実装している */
			$provider = new $className();
			return $provider;
		}
		return false;
	}

	/**
	 * Function to get All providers
	 * @return list<SMSNotifier_ISMSProvider_Model|false> list of all providers（ファイル名が「.php」だけのときは false が入る）
	 */
	public static function getAll() {
		$providers = array();
		if ($handle = opendir( dirname(__FILE__) . '/../providers')) {
			while ($file = readdir($handle)) {
				if (!in_array($file, array('.', '..', 'MyProvider.php', 'CVS'))) {
					if(preg_match("/(.*)\.php$/", $file, $matches)) {
						$providers[] = self::getInstance($matches[1]);
					}
				}
			}
		}
		return $providers;
	}
}
?>