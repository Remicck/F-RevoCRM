<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

	require_once("include/session/FRHttpSession.php");
	// Later may we can move this to config file.
	
	global $maxWebServiceSessionLifeSpan, $maxWebServiceSessionIdleTime;
	
	$maxWebServiceSessionLifeSpan = 86400; //Max life span of a session is a day.
	$maxWebServiceSessionIdleTime = 1800; //Max life span session should be kept alive after the last transaction.
	
	// Till Here.
	
	class SessionManager{
		/** @var int */
		private $maxLife ;  
		/** @var int */
		private $idleLife ;
		//Note: the url lookup part of http_session will have String null or this be used as id instead of ignoring it.
		//private $sessionName = "sessionName";
		/** @var string */
		private $sessionVar = "__SessionExists";
		/** @var mixed */
		private $error ;
		
		function __construct()
		{
			global $maxWebServiceSessionLifeSpan, $maxWebServiceSessionIdleTime;
			
			$now = time();
			$this->maxLife = $now + $maxWebServiceSessionLifeSpan;
			$this->idleLife = $now + $maxWebServiceSessionIdleTime;
			
			FRHttpSession::useCookies(false); //disable cookie usage. may this could be moved out constructor?
			// only first invocation of following method, which is setExpire 
			//have an effect and any further invocation will be have no effect.
			FRHttpSession::setExpire($this->maxLife);
			// this method replaces the new with old time if second params is true 
			//otherwise it subtracts the time from previous time
			FRHttpSession::setIdle($this->idleLife, true);
		}
		/**
		 * @return void
		 */
		function SessionManager(){
			// PHP4-style constructor.
			// This will NOT be invoked, unless a sub-class that extends `foo` calls it.
			// In that case, call the new-style constructor to keep compatibility.
			self::__construct();
			
		}
		
		/**
		 * @return bool
		 */
		function isValid(){
			
			$valid = true;
			// expired
			if (FRHttpSession::isExpired()) {
				$valid = false;
				FRHttpSession::destroy();
				throw new WebServiceException(WebServiceErrorCode::$SESSLIFEOVER,"Session has life span over please login again");
			}
			
			// idled
			if (FRHttpSession::isIdle()) {
				$valid = false;
				FRHttpSession::destroy();
				throw new WebServiceException(WebServiceErrorCode::$SESSIONIDLE,"Session has been invalidated to due lack activity");
			}
			//echo "<br>is new: ", FRHttpSession::isNew();
			//invalid sessionId provided.
			//echo "<br>get: ",$this->get($this->sessionVar);
			if(!$this->get($this->sessionVar) && !FRHttpSession::isNew()){
				$valid = false;
				FRHttpSession::destroy();
				throw new WebServiceException(WebServiceErrorCode::$SESSIONIDINVALID,"Session Identifier provided is Invalid");
			}
			
			return $valid;
		}
		
		/**
		 * @param string|null $sid
		 * @param bool $adoptSession
		 * @return string|false|null FRHttpSession::id()（session_id()）が失敗したときは false
		 */
		function startSession($sid = null,$adoptSession=false){
			
//			if($sid){
//				FRHttpSession::id($sid);
//			}
			
			if(!$sid){
				$sid = null;
			}
			
			//session name is used for guessing the session id by http_session so pass null.
			FRHttpSession::start(null, $sid);
			
			$newSID = FRHttpSession::id();
			
			if(!$sid || $adoptSession==true){
				$this->set($this->sessionVar,"true");
			}else{
				if(!$this->get($this->sessionVar)){
					FRHttpSession::destroy();
					throw new WebServiceException(WebServiceErrorCode::$SESSIONIDINVALID,"Session Identifier provided is Invalid");
				}
			}
			
			if(!$this->isValid()){
				$newSID = null;
			}
			$sid = $newSID;
			return $sid;
			
		}
		
		/**
		 * @return string|false FRHttpSession::id()（session_id()）が失敗したときは false
		 */
		function getSessionId(){
			return FRHttpSession::id();
		}
		
		/**
		 * @param string $var_name
		 * @param mixed $var_value
		 * @return void
		 */
		function set($var_name, $var_value){
			//TODO test setRef and getRef combination
			//echo "<br>setting name: ",$var_name," :value: ",$var_value;
			FRHttpSession::set($var_name, $var_value);
		}
		
		/**
		 * @param string $name
		 * @return mixed
		 */
		function get($name){
			//echo "<br> getting for: ",$name," :value: ",FRHttpSession::get($name);
			return FRHttpSession::get($name);
		}
		
		/**
		 * @return mixed
		 */
		FUNCTION getError(){
			return $this->error;
		}
		
		/**
		 * @return void
		 */
		function destroy(){
			FRHttpSession::destroy();
		}
		
	}
	
?>
