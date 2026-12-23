<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

/**
 * Native PHP session wrapper (replaces legacy PEAR HTTP_Session / HTTP_Session2).
 */
class Vtiger_Session {

	private const SESSION_STARTED = 1;
	private const SESSION_CONTINUED = 2;

	/**
	 * Constructor
	 * Avoid creation of instances.
	 */
	private function __construct() {
	}

	/**
	 * Start native PHP session with optional name and session id.
	 *
	 * @param string|null $name
	 * @param string|null $id
	 * @return void
	 */
	static function start($name = null, $id = null) {
		if (is_string($name) && $name !== '') {
			session_name($name);
		}
		if (session_status() !== PHP_SESSION_ACTIVE) {
			if (self::detectId() === null && is_string($id) && $id !== '') {
				session_id($id);
			}
			session_start();
		}
		if (!isset($_SESSION['__Vtiger_Session_Info'])) {
			$_SESSION['__Vtiger_Session_Info'] = self::SESSION_STARTED;
		} else {
			$_SESSION['__Vtiger_Session_Info'] = self::SESSION_CONTINUED;
		}
	}

	/**
	 * Get or set current session ID.
	 *
	 * @param string|null $id
	 * @return string
	 */
	static function id($id = null) {
		if (is_string($id) && $id !== '') {
			return (string)session_id($id);
		}
		return (string)session_id();
	}

	/**
	 * Detect session ID from cookie or GET/POST parameters.
	 *
	 * @return string|null
	 */
	static function detectId() {
		$name = session_name();
		if ($name === false || $name === '') {
			return null;
		}
		if (self::useCookies()) {
			if (isset($_COOKIE[$name]) && is_string($_COOKIE[$name])) {
				return $_COOKIE[$name];
			}
		} else {
			if (isset($_GET[$name]) && is_string($_GET[$name])) {
				return $_GET[$name];
			}
			if (isset($_POST[$name]) && is_string($_POST[$name])) {
				return $_POST[$name];
			}
		}
		return null;
	}

	/**
	 * Get or set whether cookies are used for session ID transport.
	 *
	 * @param bool|null $useCookies
	 * @return bool
	 */
	static function useCookies($useCookies = null) {
		$current = (bool)ini_get('session.use_cookies');
		if ($useCookies !== null) {
			if (session_status() !== PHP_SESSION_ACTIVE) {
				@ini_set('session.use_cookies', $useCookies ? '1' : '0');
			}
			return (bool)$useCookies;
		}
		return $current;
	}

	/**
	 * Set session expiration duration / timestamp.
	 *
	 * @param int $time
	 * @param bool $add
	 * @return void
	 */
	static function setExpire($time, $add = false) {
		if ($add && isset($_SESSION['__Vtiger_Session_Expire'])) {
			$_SESSION['__Vtiger_Session_Expire'] += (int)$time;
		} else {
			$_SESSION['__Vtiger_Session_Expire'] = (int)$time;
		}
		if (!isset($_SESSION['__Vtiger_Session_Expire_TS'])) {
			$_SESSION['__Vtiger_Session_Expire_TS'] = time();
		}
	}

	/**
	 * Set session maximum idle duration.
	 *
	 * @param int $time
	 * @param bool $add
	 * @return void
	 */
	static function setIdle($time, $add = false) {
		if ($add && isset($_SESSION['__Vtiger_Session_Idle'])) {
			$_SESSION['__Vtiger_Session_Idle'] += (int)$time;
		} else {
			$_SESSION['__Vtiger_Session_Idle'] = (int)$time;
		}
		if (!isset($_SESSION['__Vtiger_Session_Idle_TS'])) {
			$_SESSION['__Vtiger_Session_Idle_TS'] = time();
		}
	}

	/**
	 * Check whether session has expired.
	 *
	 * @return bool
	 */
	static function isExpired() {
		if (
			isset($_SESSION['__Vtiger_Session_Expire'])
			&& $_SESSION['__Vtiger_Session_Expire'] > 0
			&& isset($_SESSION['__Vtiger_Session_Expire_TS'])
			&& ($_SESSION['__Vtiger_Session_Expire_TS'] + $_SESSION['__Vtiger_Session_Expire']) <= time()
		) {
			return true;
		}
		return false;
	}

	/**
	 * Check whether session has idled out.
	 *
	 * @return bool
	 */
	static function isIdle() {
		if (
			isset($_SESSION['__Vtiger_Session_Idle'])
			&& $_SESSION['__Vtiger_Session_Idle'] > 0
			&& isset($_SESSION['__Vtiger_Session_Idle_TS'])
			&& ($_SESSION['__Vtiger_Session_Idle_TS'] + $_SESSION['__Vtiger_Session_Idle']) <= time()
		) {
			return true;
		}
		return false;
	}

	/**
	 * Check whether the current session was just started.
	 *
	 * @return bool
	 */
	static function isNew() {
		return !isset($_SESSION['__Vtiger_Session_Info'])
			|| $_SESSION['__Vtiger_Session_Info'] === self::SESSION_STARTED;
	}

	/**
	 * Destroy session
	 */
	static function destroy($sessionid = false) {
		$_SESSION = array();
		if (session_status() === PHP_SESSION_ACTIVE) {
			session_unset();
			session_destroy();
		}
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
		if (session_status() !== PHP_SESSION_ACTIVE) {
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
		}

		if(empty($sessionid)) {
			self::start(null, null);
			$sessionid = self::id();
		} else {
			self::start(null, $sessionid);
		}

		if(self::isIdle() || self::isExpired()) {
			return false;
		}
		return $sessionid;
	}

	/**
	 * Is key defined in session?
	 */
	static function has($key) {
		return isset($_SESSION[$key]);
	}

	/**
	 * Get value for the key.
	 */
	static function get($key, $defvalue = '') {
		if (!isset($_SESSION[$key])) {
			return $defvalue;
		}
		return $_SESSION[$key];
	}

	/**
	 * Set value for the key.
	 */
	static function set($key, $value) {
		if ($value === null) {
			unset($_SESSION[$key]);
		} else {
			$_SESSION[$key] = $value;
		}
	}

	static function readonly() {
		if (session_status() === PHP_SESSION_ACTIVE) {
			session_write_close();
		}
	}
}