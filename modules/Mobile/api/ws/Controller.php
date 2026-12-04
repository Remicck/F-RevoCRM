<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
include_once 'include/Webservices/Utils.php';
include_once 'modules/Mobile/Mobile.php';
include_once dirname(__FILE__) . '/Utils.php';

/**
 * 各操作のクラス（サブクラス）が process() を実装する。
 * @method Mobile_API_Response|false process(Mobile_API_Request $request)
 */
class Mobile_WS_Controller {
	/**
	 * @return bool
	 */
	function requireLogin() {
		return true;
	}
	
	/** @var Users|false */
	private $activeUser = false;
	/**
	 * @param Users $user
	 * @return void
	 */
	public function initActiveUser($user) {
		$this->activeUser = $user;
	}
	
	/**
	 * @param Users $user
	 * @return void
	 */
	protected function setActiveUser($user) {
		$this->sessionSet('_authenticated_user_id', $user->id);
		$this->initActiveUser($user);
	}
	
	/**
	 * @return Users|false
	 */
	protected function getActiveUser() {
		if($this->activeUser === false) {
			$userid = $this->sessionGet('_authenticated_user_id');
			// セッションにはユーザー ID（数値か文字列）を保存している
			if(!empty($userid) && (is_int($userid) || is_string($userid))) {
				/** @var Users $activeUser */
				$activeUser = CRMEntity::getInstance('Users');
				$this->activeUser = $activeUser;
				$this->activeUser->retrieveCurrentUserInfoFromFile($userid);
				global $current_user;
				$current_user = $this->activeUser;
			}
		}
		return $this->activeUser;
	}

	/**
	 * ログインが必要な操作で、ログイン中のユーザーを返す。
	 * process() はログインを確かめてから呼ばれるので、通常はユーザーが必ずいる。
	 * @return Users
	 */
	protected function getLoggedInUser() {
		$user = $this->getActiveUser();
		if ($user === false) {
			throw new WebServiceException('1501', 'Login required');
		}
		return $user;
	}
	
	/**
	 * @return bool
	 */
	function hasActiveUser() {
		$user = $this->getActiveUser();
		return ($user !== false);
	}
	
	/**
	 * @param string $key
	 * @param mixed $defvaule
	 * @return mixed
	 */
	function sessionGet($key, $defvaule = '') {
		return Mobile_API_Session::get($key, $defvalue);
	}
	
	/**
	 * @param string $key
	 * @param mixed $value
	 * @return void
	 */
	function sessionSet($key, $value) {
		Mobile_API_Session::set($key, $value);
	}
}