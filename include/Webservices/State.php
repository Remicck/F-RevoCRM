<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/
	
	class State{
		
		/** @var bool */
		var $success ;
		/** @var mixed */
		var $result ;
		/** @var mixed */
		var $error;
		
		function __construct()
		{
			$this->success = false;
			$this->result = array();
			$this->error = array();
		}
		/**
		 * @return void
		 */
		function State(){
			// PHP4-style constructor.
			// This will NOT be invoked, unless a sub-class that extends `foo` calls it.
			// In that case, call the new-style constructor to keep compatibility.
			self::__construct();
		}
		
		
	}
?>