<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/
	
	class WebServiceErrorCode {
		
		/** @var string */
		public static $SESSLIFEOVER = "SESSION_EXPIRED";
		/** @var string */
		public static $REFERENCEINVALID = "REFERENCE_INVALID";
		/** @var string */
		public static $SESSIONIDLE = "SESSION_LEFT_IDLE";
		/** @var string */
		public static $SESSIONIDINVALID = "INVALID_SESSIONID";
		/** @var string */
		public static $INVALIDUSERPWD = "INVALID_USER_CREDENTIALS";
		/** @var string */
		public static $AUTHREQUIRED = "AUTHENTICATION_REQUIRED";
		/** @var string */
		public static $AUTHFAILURE = "AUTHENTICATION_FAILURE";
		/** @var string */
		public static $ACCESSDENIED = "ACCESS_DENIED";
		/** @var string */
		public static $DATABASEQUERYERROR = "DATABASE_QUERY_ERROR";
		/** @var string */
		public static $MANDFIELDSMISSING = "MANDATORY_FIELDS_MISSING";
		/** @var string */
		public static $INVALIDID = "INVALID_ID_ATTRIBUTE";
		/** @var string */
		public static $QUERYSYNTAX = "QUERY_SYNTAX_ERROR";
		/** @var string */
		public static $INVALIDTOKEN = "INVALID_AUTH_TOKEN";
		/** @var string */
		public static $ACCESSKEYUNDEFINED = "ACCESSKEY_UNDEFINED";
		/** @var string */
		public static $RECORDNOTFOUND = "RECORD_NOT_FOUND";
		/** @var string */
		public static $UNKNOWNOPERATION = "UNKNOWN_OPERATION";
		/** @var string */
		public static $INTERNALERROR = "INTERNAL_SERVER_ERROR";
		/** @var string */
		public static $OPERATIONNOTSUPPORTED = "OPERATION_NOT_SUPPORTED";
		/** @var string */
		public static $UNKOWNENTITY = "UNKOWN_ENTITY";
		/** @var string */
		public static $INVALID_POTENTIAL_FOR_CONVERT_LEAD = "INVALID_POTENTIAL_FOR_CONVERTLEAD";
		/** @var string */
		public static $LEAD_ALREADY_CONVERTED = "LEAD_ALREADY_CONVERTED";
		/** @var string */
		public static $LEAD_RELATED_UPDATE_FAILED = "LEAD_RELATEDLIST_UPDATE_FAILED";
		/** @var string */
		public static $FAILED_TO_CREATE_RELATION = "FAILED_TO_CREATE_RELATION";
		/** @var string */
		public static $FAILED_TO_MARK_CONVERTED = "FAILED_TO_MARK_LEAD_CONVERTED";
		/** @var string */
		public static $INVALIDOLDPASSWORD = "INVALID_OLD_PASSWORD";
		/** @var string */
		public static $NEWPASSWORDMISMATCH = "NEW_PASSWORD_MISMATCH";
		/** @var string */
		public static $CHANGEPASSWORDFAILURE = "CHANGE_PASSWORD_FAILURE";
        /** @var string */
        public static $POTENTIAL_ALREADY_CONVERTED = "POTENTIAL_ALREADY_CONVERTED";
        /** @var string */
        public static $FAILED_TO_MARK_POTENTIAL_CONVERTED = "FAILED_TO_MARK_POTENTIAL_CONVERTED";
        /** @var string */
        public static $POTENTIAL_RELATED_UPDATE_FAILED = "POTENTIAL_RELATEDLIST_UPDATE_FAILED";
        /** @var string */
        public static $FAILED_TO_CREATE = "FAILED_TO_CREATE";
		/** @var string */
		public static $INACTIVECURRENCY = "CURRENCY_INACTIVE";
	}
	
?>
