<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

	require_once("include/Webservices/WebServiceErrorCode.php");
	class WebServiceException extends Exception {
		
		/** @var int|string WebServiceErrorCode の文字列のほか、Mobile の API は数値のコードも使う */
		public $code;
		/** @var string */
		public $message;
		/**
		 * @param int|string $errCode
		 * @param string $msg
		 */
		function __construct($errCode,$msg)
		{
			$this->code = $errCode;
			$this->message = $msg;
		}
		/**
		 * @param int|string $errCode
		 * @param string $msg
		 * @return void
		 */
		function WebServiceException($errCode,$msg){
			// PHP4-style constructor.
			// This will NOT be invoked, unless a sub-class that extends `foo` calls it.
			// In that case, call the new-style constructor to keep compatibility.
			self::__construct($errCode,$msg);
		}
		
	}
	
?>