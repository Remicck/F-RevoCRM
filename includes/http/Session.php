<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

// Import dependencies
include_once 'include/session/FRHttpSession.php';

/**
 * Session class
 */
class Vtiger_Session {

	/**
	 * Constructor
	 * Avoid creation of instances.
	 */
	private function __construct() {
	}

	/**
	 * Destroy session
	 */
	static function destroy($sessionid = false) {
		FRHttpSession::destroy($sessionid);
	}

	/**
	 * Initialize session
	 */
	static function init($sessionid = false) {
		global $IS_PRODUCTION;

		// セッションCookieのセキュリティ属性を設定
		// #4: Secure属性（本番環境のみHTTPS必須）
		// #24: SameSite属性（CSRF保護）
		// #26: HttpOnly属性（JavaScript からのアクセス禁止）
		$cookiePath = ini_get('session.cookie_path') ?: '/';
		$cookieParams = [
			'lifetime' => 0,
			'path' => $cookiePath,
			'domain' => '',
			'secure' => ($IS_PRODUCTION === true),
			'httponly' => true,
			'samesite' => 'Lax'
		];
		session_set_cookie_params($cookieParams);

		if(empty($sessionid)) {
			FRHttpSession::start(null, null);
			$sessionid = FRHttpSession::id();
		} else {
			FRHttpSession::start(null, $sessionid);
		}

		if(FRHttpSession::isIdle() || FRHttpSession::isExpired()) {
			return false;
		}
		return $sessionid;
	}

	/**
	 * Is key defined in session?
	 */
	static function has($key) {
		// FRHttpSession に is_set() は無いため、get()/set() と同じく $_SESSION を直接参照する
		return isset($_SESSION[$key]);
	}

	/**
	 * Get value for the key.
	 */
	static function get($key, $defvalue = '') {
		return FRHttpSession::get($key, $defvalue);
	}

	/**
	 * Set value for the key.
	 */
	static function set($key, $value) {
		FRHttpSession::set($key, $value);
	}

	static function readonly() {
		FRHttpSession::pause();
	}
}