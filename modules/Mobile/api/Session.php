<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
include_once 'includes/http/Session.php';

class Mobile_API_Session {

	function __construct() {
	}

	static function destroy($sessionid = false) {
		Vtiger_Session::destroy($sessionid);
	}

	static function init($sessionid = false) {
		if(empty($sessionid)) {
			Vtiger_Session::start(null, null);
			$sessionid = Vtiger_Session::id();
		} else {
			Vtiger_Session::start(null, $sessionid);
		}

		if(Vtiger_Session::isIdle() || Vtiger_Session::isExpired()) {
			return false;
		}
		return $sessionid;
	}

	static function get($key, $defvalue = '') {
		return Vtiger_Session::get($key, $defvalue);
	}

	static function set($key, $value) {
		Vtiger_Session::set($key, $value);
	}

}