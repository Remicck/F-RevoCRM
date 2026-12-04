<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

/**
 * vtws_describe() の fields の 1 項目（VtigerModuleOperation::getDescribeFieldArray() が作る）
 * @phpstan-type DescribeField array{name: string, mandatory: bool, type: array{name: string, ...<string, mixed>}, ...<string, mixed>}
 */
class CustomerPortal_Utils {

	/**
	 * vtws_query() / vtws_query_related() の結果を返す。クエリの解析に失敗すると文字列（エラー内容）が返るので、そのときは処理しない
	 * @param list<array<string, mixed>>|string $result
	 * @return list<array<string, mixed>>
	 */
	static function ensureQueryResult($result) {
		if (!is_array($result)) {
			throw new Exception($result, 1412);
		}
		return $result;
	}

	/**
	 * @param string $module
	 * @param int|string $recordId
	 * @return array{imagetype: string, imagedata: string}|null
	 */
	static function getImageDetails($recordId, $module) {
		global $adb;
		$sql = "SELECT vtiger_attachments.*, vtiger_crmentity.setype FROM vtiger_attachments
					INNER JOIN vtiger_seattachmentsrel ON vtiger_seattachmentsrel.attachmentsid = vtiger_attachments.attachmentsid
					INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_attachments.attachmentsid
						WHERE vtiger_crmentity.setype = ? and vtiger_seattachmentsrel.crmid = ?";

		$result = $adb->pquery($sql, array($module.' Image', $recordId));

		$imageId = $adb->query_result($result, 0, 'attachmentsid');
		$imagePath = $adb->query_result($result, 0, 'path');
		$imageName = $adb->query_result($result, 0, 'name');
		$imageType = $adb->query_result($result, 0, 'type');
		$imageOriginalName = urlencode(decode_html($imageName));

		if (!empty($imageName)) {
			$imageDetails[] = array(
				'id' => $imageId,
				'orgname' => $imageOriginalName,
				'path' => $imagePath.$imageId,
				'name' => $imageName,
				'type' => $imageType
			);
		}

		if (!isset($imageDetails))
			return null;
		else
			return self::getEncodedImage($imageDetails[0]);
	}

	/**
	 * @param array{id: string, orgname: string, path: string, name: string, type: string} $imageDetails
	 * @return array{imagetype: string, imagedata: string}
	 */
	static function getEncodedImage($imageDetails) {
		global $root_directory;
		$image = $root_directory.'/'.$imageDetails['path'].'_'.$imageDetails['name'];
		$image_data = file_get_contents($image);
		$encoded_image = base64_encode((string) $image_data);
		$encodedImageData = array();
		$encodedImageData['imagetype'] = $imageDetails['type'];
		$encodedImageData['imagedata'] = $encoded_image;
		return $encodedImageData;
	}

	/**
	 * @return array<int, string>
	 */
	public static function getActiveModules() {
		/** @var array<int, string>|false|null $activeModules */
		$activeModules = Vtiger_Cache::get('CustomerPortal', 'activeModules'); // need to flush cache when modules updated at CRM settings

		if (empty($activeModules)) {
			$activeModules = array();
			global $adb;
			$sql = "SELECT vtiger_tab.name FROM vtiger_customerportal_tabs INNER JOIN vtiger_tab 
						ON vtiger_customerportal_tabs.tabid= vtiger_tab.tabid AND vtiger_tab.presence= ? WHERE vtiger_customerportal_tabs.visible = ? ";
			$sqlResult = $adb->pquery($sql, array(0, 1));

			for ($i = 0; $i < $adb->num_rows($sqlResult); $i++) {
				$activeModules[] = $adb->query_result($sqlResult, $i, 'name');
			}
			//Checking if module is active at Module Manager 
			foreach ($activeModules as $index => $moduleName) {
				$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
				if (!$moduleModel || !$moduleModel->isActive() || Vtiger_Runtime::isRestricted('modules', $moduleName)) {
					unset($activeModules[$index]);
				}
			}
			Vtiger_Cache::set('CustomerPortal', 'activeModules', $activeModules);
		}
		return $activeModules;
	}

	/**
	 * @param string $module
	 * @return bool
	 */
	public static function isModuleActive($module) {
		$activeModules = self::getActiveModules();
		$defaultAllowedModules = array("ModComments", "History", "Contacts", "Accounts");

		if (in_array($module, $defaultAllowedModules)) {
			return true;
		} else if (in_array($module, $activeModules) && !Vtiger_Runtime::isRestricted('modules', $module)) {
			return true;
		}
		return false;
	}

	/**
	 * @param array<string, mixed>|null $record
	 * @param Users|null $user
	 * @param bool $ignoreUnsetFields
	 * @return array<string, mixed>|null
	 */
	static function resolveRecordValues(&$record, $user = null, $ignoreUnsetFields = false) {
		$userTypeFields = array('assigned_user_id', 'creator', 'userid', 'created_user_id', 'modifiedby', 'folderid');

		if (empty($record))
			return $record;

		$module = Vtiger_Util_Helper::detectModulenameFromRecordId($record['id']);
		$fieldnamesToResolve = Vtiger_Util_Helper::detectFieldnamesToResolve($module);
		$activeFields = self::getActiveFields($module);

		if ($module !== 'ModComments') {
			foreach ($fieldnamesToResolve as $key => $field) {
				if (!in_array($field, $activeFields)) {
					unset($fieldnamesToResolve[$key]);
				}
			}
		}

		if (!empty($fieldnamesToResolve)) {
			foreach ($fieldnamesToResolve as $resolveFieldname) {

				if (isset($record[$resolveFieldname]) && !empty($record[$resolveFieldname])) {
					/** @var string $fieldvalueid 参照・担当者の項目は webservice の ID（例: 19x1） */
					$fieldvalueid = $record[$resolveFieldname];

					if (in_array($resolveFieldname, $userTypeFields)) {
						$fieldvalue = decode_html(trim((string) vtws_getName($fieldvalueid, $user)));
					} else {
						$fieldvalue = Vtiger_Util_Helper::fetchRecordLabelForId($fieldvalueid);
					}
					$record[$resolveFieldname] = array('value' => $fieldvalueid, 'label' => $fieldvalue);
				}
			}
		}
		return $record;
	}

	/**
	 * @param string $relatedModule
	 * @param string $parentModule
	 * @return string|false|null
	 */
	static function getRelatedModuleLabel($relatedModule, $parentModule = "Contacts") {
		$relatedModuleLabel = Vtiger_Cache::get('CustomerPortal', $relatedModule.':label');

		if (empty($relatedModuleLabel)) {
			global $adb;

			if (in_array($relatedModule, array('ProjectTask', 'ProjectMilestone')))
				$parentModule = 'Project';

			$sql = "SELECT vtiger_relatedlists.label FROM vtiger_relatedlists
						INNER JOIN vtiger_customerportal_tabs ON vtiger_relatedlists.related_tabid =vtiger_customerportal_tabs.tabid
						INNER JOIN vtiger_tab ON vtiger_customerportal_tabs.tabid =vtiger_tab.tabid WHERE vtiger_tab.name=? AND vtiger_relatedlists.tabid=?";
			$sqlResult = $adb->pquery($sql, array($relatedModule, getTabid($parentModule)));

			if ($adb->num_rows($sqlResult) > 0) {
				$relatedModuleLabel = $adb->query_result($sqlResult, 0, 'label');
				Vtiger_Cache::set('CustomerPortal', $relatedModule.':label', $relatedModuleLabel);
			}
		}
		return $relatedModuleLabel;
	}

	/**
	 * @param bool $withPermissions
	 * @param string $module
	 * @return ($withPermissions is true ? array<string, mixed> : list<string>)
	 */
	static function getActiveFields($module, $withPermissions = false) {
		/** @var array<string, string>|false|null $activeFields */
		$activeFields = Vtiger_Cache::get('CustomerPortal', 'activeFields'); // need to flush cache when fields updated at CRM settings

		if (empty($activeFields)) {
			$activeFields = array();
			global $adb;
			$sql = "SELECT name, fieldinfo FROM vtiger_customerportal_fields INNER JOIN vtiger_tab ON vtiger_customerportal_fields.tabid=vtiger_tab.tabid";
			$sqlResult = $adb->pquery($sql, array());
			$num_rows = $adb->num_rows($sqlResult);

			for ($i = 0; $i < $num_rows; $i++) {
				$retrievedModule = $adb->query_result($sqlResult, $i, 'name');
				$fieldInfo = $adb->query_result($sqlResult, $i, 'fieldinfo');
				$activeFields[$retrievedModule] = $fieldInfo;
			}
			Vtiger_Cache::set('CustomerPortal', 'activeFields', $activeFields);
		}

		$fieldsJSON = $activeFields[$module];
		$data = Zend_Json::decode(decode_html($fieldsJSON));
		$fields = array();

		if (!empty($data) && is_array($data)) {
			foreach ($data as $key => $value) {
				if (self::isViewable($key, $module)) {
					if ($withPermissions) {
						$fields[(string) $key] = $value;
					} else {
						$fields[] = (string) $key;
					}
				}
			}
		}
		return $fields;
	}

	/**
	 * @param string $replace
	 * @param string $str
	 * @param string $search
	 * @return string
	 */
	static function str_replace_last($search, $replace, $str) {
		if (( $pos = strrpos($str, $search) ) !== false) {
			$search_length = strlen($search);
			$str = substr_replace($str, $replace, $pos, $search_length);
		}
		return $str;
	}

	/**
	 * @param int|string $fieldName
	 * @param string $module
	 * @return bool|null
	 */
	static function isViewable($fieldName, $module) {
		$tabId = null;
		global $db;
		$db = PearDatabase::getInstance();
		$tabidSql = "SELECT tabid from vtiger_tab WHERE name = ?";
		$tabidResult = $db->pquery($tabidSql, array($module));
		if ($db->num_rows($tabidResult)) {
			$tabId = $db->query_result($tabidResult, 0, 'tabid');
		}
		$presenceSql = "SELECT presence,displaytype FROM vtiger_field WHERE fieldname=? AND tabid = ?";
		$presenceResult = $db->pquery($presenceSql, array($fieldName, $tabId));
		$num_rows = $db->num_rows($presenceResult);
		if ($num_rows) {
			$fieldPresence = $db->query_result($presenceResult, 0, 'presence');
			$displayType = $db->query_result($presenceResult, 0, 'displaytype');
			if ($fieldPresence == 0 || $fieldPresence == 2 && $displayType !== 4) {
				return true;
			} else {
				return false;
			}
		}
		return null;
	}

	/**
	 * @param string $fieldName
	 * @param array<string, mixed> $describe
	 * @return bool
	 */
	static function isReferenceType($fieldName, $describe) {
		$type = self::getFieldType($fieldName, $describe);

		if ($type === 'reference') {
			return true;
		}
		return false;
	}

	/**
	 * @param string $fieldName
	 * @param array<string, mixed> $describe
	 * @return bool
	 */
	static function isOwnerType($fieldName, $describe) {
		$type = self::getFieldType($fieldName, $describe);

		if ($type === 'owner') {
			return true;
		}
		return false;
	}

	/**
	 * @param string $fieldName
	 * @param array<string, mixed> $describe
	 * @return mixed
	 */
	static function getFieldType($fieldName, $describe) {
		/** @var list<DescribeField> $fields */
		$fields = $describe['fields'];

		foreach ($fields as $field) {
			if ($fieldName === $field['name']) {
				return $field['type']['name'];
			}
		}
		return null;
	}

	/**
	 * @param array<string, mixed> $describe
	 * @return array<string, array{name: string, ...<string, mixed>}> 必須項目の項目名 => type
	 */
	static function getMandatoryFields($describe) {

		/** @var list<DescribeField> $fields */
		$fields = $describe["fields"];
		$mandatoryFields = array();
		foreach ($fields as $field) {
			if ($field['mandatory'] == 1) {
				$mandatoryFields[$field['name']] = $field['type'];
			}
		}
		return $mandatoryFields;
	}

	/**
	 * @param string $module
	 * @return string|null
	 */
	static function isModuleRecordCreatable($module) {
		global $db;
		$db = PearDatabase::getInstance();
		$recordPermissionQuery = "SELECT createrecord from vtiger_customerportal_tabs WHERE tabid=?";
		$createPermissionResult = $db->pquery($recordPermissionQuery, array(getTabid($module)));
		$createPermission = $db->query_result($createPermissionResult, 0, 'createrecord');
		return $createPermission;
	}

	/**
	 * @param string $module
	 * @return string|null
	 */
	static function isModuleRecordEditable($module) {
		global $db;
		$db = PearDatabase::getInstance();
		$recordPermissionQuery = "SELECT editrecord from vtiger_customerportal_tabs WHERE tabid=?";
		$editPermissionResult = $db->pquery($recordPermissionQuery, array(getTabid($module)));
		$editPermission = $db->query_result($editPermissionResult, 0, 'editrecord');
		return $editPermission;
	}

	//Function to get all Ids when mode is set to published.

	/**
	 * @param string $module
	 * @param Users $current_user
	 * @return list<string> webservice の ID（例: 14x5）
	 */
	static function getAllRecordIds($module, $current_user) {
		$relatedIds = array();
		$sql = sprintf('SELECT id FROM %s;', $module);
		$result = vtws_query($sql, $current_user);
		// クエリの解析に失敗したとき（文字列が返る）は空のまま返す
		if (is_array($result)) {
			foreach ($result as $resultArray) {
				/** @var string $id */
				$id = $resultArray['id'];
				$relatedIds[] = $id;
			}
		}
		return $relatedIds;
	}

}
