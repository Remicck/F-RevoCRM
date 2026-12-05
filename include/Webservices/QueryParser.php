<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

	require_once("include/Webservices/VTQL_Lexer.php");
	require_once("include/Webservices/VTQL_Parser.php");
	
	class Parser{
		
		/** @var string */
		private $query = "";
		/** @var array<string, mixed> */
		private $out;
		/** @var EntityMeta */
		private $meta;
		/** @var bool */
		private $hasError ;
		/** @var string */
		private $error ;
		/** @var Users|Users_Record_Model */
		private $user; 
		/**
		 * @param Users|Users_Record_Model $user
		 * @param string $q
		 */
		function __construct($user, $q)
		{
			$this->query = $q;
			$this->out = array();
			$this->hasError = false;
			$this->user = $user;
		}

		/**
		 * @param Users|Users_Record_Model $user
		 * @param string $q
		 * @return void
		 */
		function Parser($user, $q){
			// PHP4-style constructor.
			// This will NOT be invoked, unless a sub-class that extends `foo` calls it.
			// In that case, call the new-style constructor to keep compatibility.
			self::__construct($user, $q);
		}
		
		/**
		 * @return bool
		 */
		function parse(){
			
			$lex = new VTQL_Lexer($this->query);
			$parser = new VTQL_Parser($this->user, $lex,$this->out);
			while ($lex->yylex()) {
				$parser->doParse($lex->token, $lex->value);
			}
			$parser->doParse(0, 0);
			
			if($parser->isSuccess()){
				$this->hasError = false;
				$this->query = $parser->getQuery();
				$this->meta = $parser->getObjectMetaData();
			}else{
				$this->hasError = true;
				$this->error = $parser->getErrorMsg();
			}
			
			return $this->hasError;
			
		}
		
		/**
		 * @return string
		 */
		function getSql(){
			return $this->query;
		}
		
		/**
		 * @return EntityMeta
		 */
		function getObjectMetaData(){
			return $this->meta;
		}
		
		/**
		 * @return string
		 */
		function getError(){
			return $this->error;
		}
		
	}
?>