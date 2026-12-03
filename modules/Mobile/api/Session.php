<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
include_once 'libraries/HTTP_Session/Session.php';

class Mobile_API_Session {

	function __construct() {
	}

	/**
	 * @param string|false $sessionid
	 * @return void
	 */
	static function destroy($sessionid = false) {
		HTTP_Session::destroy($sessionid);
	}

	/**
	 * @param string|false|null $sessionid
	 * @return string|false
	 */
	static function init($sessionid = false) {
		if(empty($sessionid)) {
			HTTP_Session::start(null, null);
			$sessionid = HTTP_Session::id();
		} else {
			HTTP_Session::start(null, $sessionid);
		}

		if(HTTP_Session::isIdle() || HTTP_Session::isExpired()) {
			return false;
		}
		return $sessionid;
	}

	/**
	 * @param string $key
	 * @param mixed $defvalue
	 * @return mixed
	 */
	static function get($key, $defvalue = '') {
		return HTTP_Session::get($key, $defvalue);
	}

	/**
	 * @param string $key
	 * @param mixed $value
	 * @return void
	 */
	static function set($key, $value) {
		HTTP_Session::set($key, $value);
	}

}