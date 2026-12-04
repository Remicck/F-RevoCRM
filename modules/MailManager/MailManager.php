<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
require_once 'include/Webservices/Query.php';

class MailManager {

	/**
	 * @param string|false $mailuid
	 * @param int|string $emailid
	 * @param int|string $crmid
	 * @return void
	 */
	static function updateMailAssociation($mailuid, $emailid, $crmid) {
		global $adb;
		$adb->pquery("INSERT INTO vtiger_mailmanager_mailrel (mailuid, emailid, crmid) VALUES (?,?,?)", array($mailuid, $emailid, $crmid));
	}

	/**
	 * @param string $searchTerm
	 * @param Users_Record_Model $user
	 * @return list<array{id: mixed, name: string, record: string, module: string}>
	 */
	static function lookupMailInVtiger($searchTerm, $user) {
		$handler = vtws_getModuleHandlerFromName('Emails', $user);
		$meta = $handler->getMeta();
		$moduleFields = $meta->getModuleFields();
		$parentIdFieldInstance = $moduleFields['parent_id'];
		$referenceModules = $parentIdFieldInstance->getReferenceList();

		$filteredResult = array();
		$referenceModuleEntityFieldsArray = null; // モジュールが無いときは未定義（null）、または前のモジュールの値のままだった
		foreach($referenceModules as $referenceModule) {
			$referenceModuleHandler = vtws_getModuleHandlerFromName($referenceModule, $user);
			$referenceModuleMeta = $referenceModuleHandler->getMeta();
			$referenceModuleEmailFields = $referenceModuleMeta->getEmailFields();
			$referenceModuleModel = Vtiger_Module_Model::getInstance($referenceModule);
			if($referenceModuleModel){
				$referenceModuleEntityFieldsArray = $referenceModuleModel->getNameFields();
			}
			if ($referenceModuleEntityFieldsArray === null) {
				// 以前も null を array_merge() に渡した時点で止まっていた
				throw new TypeError('array_merge(): Argument #2 must be of type array, null given');
			}
			$searchFieldList = array_merge($referenceModuleEmailFields, $referenceModuleEntityFieldsArray);
			if(!empty($searchFieldList) && !empty($referenceModuleEmailFields)) {
				$searchFieldListString = implode(',', $referenceModuleEmailFields);
				$where = null;
				for($i=0; $i<php7_count($searchFieldList); $i++) {
					if($i == php7_count($searchFieldList) - 1) {
						$where .= sprintf($searchFieldList[$i]." like '%s'", $searchTerm);
					} else {
						$where .= sprintf($searchFieldList[$i]." like '%s' or ", $searchTerm);
					}
				}
				if(!empty($where)) $where = "WHERE $where";
				if($referenceModule == 'Users' && !is_admin($user)){
					//Have to do seperate query since webservices will throw permission denied for users module for non admin users
					global $adb;
					$where .= " AND vtiger_users.status='Active'";
					$query = "select $searchFieldListString,id from vtiger_users $where";
					$dbResult = $adb->pquery($query,array());
					$num_rows = $adb->num_rows($dbResult);
					$result = array();
					for($i=0;$i<$num_rows;$i++) {
						$row = $adb->query_result_rowdata($dbResult,$i);
						$id = $row['id'];
						$webserviceId = vtws_getWebserviceEntityId($referenceModule, $id);
						$row['id'] = $webserviceId;
						$result[] = $row;
					}
				}else{
					$result = vtws_query("select $searchFieldListString from $referenceModule $where;", $user);
					if (!is_array($result)) {
						$result = array(); // 文字列のときは foreach で何もしていなかった
					}
				}


				foreach($result as $record) {
					foreach($searchFieldList as $searchField) {
						if(!empty($record[$searchField])) {
							/** @var string $recordWsId webservice の id（"12x34" の形） */
							$recordWsId = $record['id'];
							$filteredResult[] = array('id'=> $record[$searchField], 'name'=>$record[$searchField]." - ".getTranslatedString($referenceModule),
													'record'=>$recordWsId, 'module'=>$referenceModule);
						}
					}
				}
			}
		}
		return $filteredResult;
	}

	/**
	 * @param string $mailuid
	 * @return array<int|string, string|null>|false|null
	 */
	static function lookupMailAssociation($mailuid) {
		global $adb;

		// Mail could get associated with two-or-more records if they get deleted after linking.
		$result = $adb->pquery(
			"SELECT vtiger_mailmanager_mailrel.* FROM vtiger_mailmanager_mailrel INNER JOIN
			vtiger_crmentity ON vtiger_crmentity.crmid=vtiger_mailmanager_mailrel.crmid AND vtiger_crmentity.deleted=0
			AND vtiger_mailmanager_mailrel.mailuid=? LIMIT 1", array(decode_html($mailuid)));
		if ($adb->num_rows($result)) {
			$resultrow = $adb->fetch_array($result);
			return $resultrow;
		}
		return false;
	}

	/**
	 * @param mixed $emailId
	 * @return array<int|string, string|null>|false|null
	 */
	static function lookupVTEMailAssociation($emailId) {
		global $adb;
		$result = $adb->pquery(
			"SELECT vtiger_mailmanager_mailrel.* FROM vtiger_mailmanager_mailrel INNER JOIN
			vtiger_crmentity ON vtiger_crmentity.crmid=vtiger_mailmanager_mailrel.crmid AND vtiger_crmentity.deleted=0
			AND vtiger_mailmanager_mailrel.mailuid=? LIMIT 1", array(decode_html($mailuid)));
		if ($adb->num_rows($result)) {
			$resultrow = $adb->fetch_array($result);
			return $resultrow;
		}
		return false;
	}

	/**
	 * @param string $module
	 * @return bool
	 */
	static function checkModuleWriteAccessForCurrentUser($module) {
		global $current_user;
		if (isPermitted($module, 'CreateView') == "yes" && vtlib_isModuleActive($module)) {
			return true;
		}
		return false;
	}

	/**
	 * function to check the read access for the current user
	 * @global Users Instance $current_user
	 * @param String $module - Name of the module
	 * @return bool
	 */
	static function checkModuleReadAccessForCurrentUser($module) {
		global $current_user;
		if (isPermitted($module, 'DetailView') == "yes" && vtlib_isModuleActive($module)) {
			return true;
		}
		return false;
	}

	/**
	 * Invoked when special actions are performed on the module.
	 * @param String $modulename - Module name
	 * @param String $event_type - Event Type (module.postinstall, module.disabled, module.enabled, module.preuninstall)
	 * @return void
	 */
	function vtlib_handler($modulename, $event_type) {
		if($event_type == 'module.postinstall') {
			// TODO Handle actions when this module is installed.
		} else if($event_type == 'module.disabled') {
			// TODO Handle actions when this module is disabled.
		} else if($event_type == 'module.enabled') {
			// TODO Handle actions when this module is enabled.
		} else if($event_type == 'module.preuninstall') {
			// TODO Handle actions when this module is about to be deleted.
		} else if($event_type == 'module.preupdate') {
			// TODO Handle actions before this module is updated.
		} else if($event_type == 'module.postupdate') {
			// TODO Handle actions when this module is updated.
		}
	}
}

?>
