<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/
	
	/**
	 * @param array{id: string, ...<string, mixed>} $element
	 * @param Users|Users_Record_Model $user
	 * @return array<string, mixed>
	 */
	function vtws_update($element,$user){
		
		global $log,$adb,$app_strings;
    
        //setting $app_strings 
        if(empty($app_strings)) { 
            $currentLanguage = Vtiger_Language_Handler::getLanguage(); 
            $moduleLanguageStrings = Vtiger_Language_Handler::getModuleStringsFromFile($currentLanguage); 
            $app_strings = $moduleLanguageStrings['languageStrings']; 
        }
        
		$idList = vtws_getIdComponents($element['id']);
		$webserviceObject = VtigerWebserviceObject::fromId($adb,$idList[0]);
		$handlerPath = $webserviceObject->getHandlerPath();
		$handlerClass = $webserviceObject->getHandlerClass();
		
		require_once $handlerPath;
		
		/** @var WebserviceEntityOperation $handler */
		$handler = new $handlerClass($webserviceObject,$user,$adb,$log);
		$meta = $handler->getMeta();
		$entityName = $meta->getObjectEntityName($element['id']);
		
		$types = vtws_listtypes(null, $user);
		if(!in_array($entityName,$types['types'])){
			throw new WebServiceException(WebServiceErrorCode::$ACCESSDENIED,"Permission to perform the operation is denied");
		}
		
		if($entityName !== $webserviceObject->getEntityName()){
			throw new WebServiceException(WebServiceErrorCode::$INVALIDID,"Id specified is incorrect");
		}
		
		if(!$meta->hasPermission(EntityMeta::$UPDATE,$element['id'])){
			throw new WebServiceException(WebServiceErrorCode::$ACCESSDENIED,"Permission to read given object is denied");
		}
		
		if(!$meta->exists($idList[1])){
			throw new WebServiceException(WebServiceErrorCode::$RECORDNOTFOUND,"Record you are trying to access is not found");
		}
		
		if($meta->hasWriteAccess()!==true){
			throw new WebServiceException(WebServiceErrorCode::$ACCESSDENIED,"Permission to write is denied");
		}
		
		$referenceFields = $meta->getReferenceFieldDetails();
		foreach($referenceFields as $fieldName=>$details){
			$referenceValue = isset($element[$fieldName]) ? $element[$fieldName] : null;
			if ($referenceValue !== null && !is_scalar($referenceValue)) {
				// 文字列にできない値は strlen() と同じく TypeError にする
				throw new TypeError('strlen(): Argument #1 ($string) must be of type string');
			}
			// strlen() と同じく文字列にして扱う
			$referenceId = (string)$referenceValue;
			if (isset($element[$fieldName]) && strlen($referenceId) > 0) {
				$ids = vtws_getIdComponents($referenceId);
				$elemTypeId = $ids[0];
				$elemId = $ids[1];
				$referenceObject = VtigerWebserviceObject::fromId($adb,$elemTypeId);
				if (!in_array($referenceObject->getEntityName(),$details)){
					throw new WebServiceException(WebServiceErrorCode::$REFERENCEINVALID,
						"Invalid reference specified for $fieldName");
				}
				if ($referenceObject->getEntityName() == 'Users') {
					if(!$meta->hasAssignPrivilege($referenceId)) {
						throw new WebServiceException(WebServiceErrorCode::$ACCESSDENIED, "Cannot assign record to the given user");
					}
				}
				if (!in_array($referenceObject->getEntityName(), $types['types']) && $referenceObject->getEntityName() != 'Users') {
					throw new WebServiceException(WebServiceErrorCode::$ACCESSDENIED,
						"Permission to access reference type is denied ".$referenceObject->getEntityName());
				}
			}else if($element[$fieldName] !== NULL){
				unset($element[$fieldName]);
			}
		}
		
		$meta->hasMandatoryFields($element);
		
		$ownerFields = $meta->getOwnerFields();
		if(sizeof($ownerFields) >0){
			foreach($ownerFields as $ownerField){
				$ownerValue = isset($element[$ownerField]) ? $element[$ownerField] : null;
				if ($ownerValue !== null && !is_scalar($ownerValue)) {
					// 文字列にできない値は explode() と同じく TypeError にする
					throw new TypeError('explode(): Argument #2 ($string) must be of type string');
				}
				if (isset($element[$ownerField]) &&
						!$meta->hasAssignPrivilege((string)$ownerValue)){
					throw new WebServiceException(WebServiceErrorCode::$ACCESSDENIED, "Cannot assign record to the given user");
				}
			}
		}

		// 空白項目のfieldNameを取得
		$blankFields = $meta->getBlankFields();

		// fieldNameををキーにした配列に変換
		$blankFieldsFlipped = array_flip($blankFields);

		// 空白項目を除外する
		$element = array_diff_key($element, $blankFieldsFlipped);

		$entity = $handler->update($element);
		VTWS_PreserveGlobal::flush();
		return $entity;
	}
	
?>