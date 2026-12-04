<?php
/*+********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ******************************************************************************* */
require_once 'modules/Webforms/model/WebformsFieldModel.php';

class Webforms_Model {

	/** @var array<string, mixed> */
	public $data;
	/** @var list<Webforms_Field_Model> */
	protected $fields = array();

	/**
	 * @param array<string, mixed> $values
	 */
	function __construct($values = array()) {
		$this->setData($values);
	}

	/**
	 * @return void
	 */
	protected function addField(Webforms_Field_Model $field) {
		$this->fields[] = $field;
	}

	/**
	 * @param array<string, mixed> $data
	 * @return void
	 */
	function setData($data) {
		$this->data = $data;
		if (isset($data["fields"])) {
			$this->setFields(vtlib_purify($data["fields"]), vtlib_purify($data["required"]), vtlib_purify($data["value"]));
		}
		if (isset($data['id'])) {
			if (($data['enabled'] == 'on') || ($data['enabled'] == 1)) {
				$this->setEnabled(1);
			} else {
				$this->setEnabled(0);
			}
		} else {
			$this->setEnabled(1);
		}
	}

	/**
	 * @return bool
	 */
	function hasId() {
		return!empty($this->data['id']);
	}

	/**
	 * @param int|string $id
	 * @return void
	 */
	function setId($id) {
		$this->data["id"] = $id;
	}

	/**
	 * @param string $name
	 * @return void
	 */
	function setName($name) {
		$this->data["name"] = $name;
	}

	/**
	 * @param string $module
	 * @return void
	 */
	function setTargetModule($module) {
		$this->data["targetmodule"] = $module;
	}

	/**
	 * @param string $publicid
	 * @return void
	 */
	protected function setPublicId($publicid) {
		$this->data["publicid"] = $publicid;
	}

	/**
	 * @param int $enabled
	 * @return void
	 */
	function setEnabled($enabled) {
		$this->data["enabled"] = $enabled;
	}

	/**
	 * @param string|null $description
	 * @return void
	 */
	function setDescription($description) {
		$this->data["description"] = $description;
	}

	/**
	 * @param string|null $returnurl
	 * @return void
	 */
	function setReturnUrl($returnurl) {
		$this->data["returnurl"] = $returnurl;
	}

	/**
	 * @param int|string $ownerid
	 * @return void
	 */
	function setOwnerId($ownerid) {
		$this->data["ownerid"] = $ownerid;
	}

	/**
	 * @param array<int|string, string> $fieldNames
	 * @param array<string> $required
	 * @param array<string, mixed> $value
	 * @return void
	 */
	function setFields(array $fieldNames, $required, $value) {
		require_once 'include/fields/DateTimeField.php';
		foreach ($fieldNames as $ind => $fieldname) {
			$fieldInfo = Webforms::getFieldInfo($this->getTargetModule(), $fieldname);
			$fieldModel = new Webforms_Field_Model();
			$fieldModel->setFieldName($fieldname);
			$fieldModel->setNeutralizedField($fieldname, $fieldInfo['label']);
			$field = Webforms::getFieldInfo('Leads', $fieldname);
			if (($field['type']['name'] == 'date')) {
				$defaultvalue = DateTimeField::convertToDBFormat($value[$fieldname]);
			}else if (($field['type']['name'] == 'boolean')){
				if(in_array($fieldname,$required)){
					if(empty($value[$fieldname])){
						$defaultvalue='off';
					}else{
						$defaultvalue='on';
					}
				}else{
					$defaultvalue=$value[$fieldname];
				}
			}
			else {
				$defaultvalue = vtlib_purify($value[$fieldname]);
			}
			$fieldModel->setDefaultValue($defaultvalue);
			if ((!empty($required) && in_array($fieldname, $required))) {
				$fieldModel->setRequired(1);
			} else {
				$fieldModel->setRequired(0);
			}
			$this->addField($fieldModel);
		}
	}

	/**
	 * @return string
	 */
	function getId() {
		/** @var int|string $value vtiger_webforms.id */
		$value = $this->data["id"];
		return vtlib_purify($value);
	}

	/**
	 * @return string
	 */
	function getName() {
		/** @var string $value vtiger_webforms.name（NOT NULL） */
		$value = $this->data["name"];
		return html_entity_decode(vtlib_purify($value));
	}

	/**
	 * @return string
	 */
	function getTargetModule() {
		/** @var string $value vtiger_webforms.targetmodule（NOT NULL） */
		$value = $this->data["targetmodule"];
		return vtlib_purify($value);
	}

	/**
	 * @return string
	 */
	function getPublicId() {
		/** @var string $value vtiger_webforms.publicid（NOT NULL） */
		$value = $this->data["publicid"];
		return vtlib_purify($value);
	}

	/**
	 * @return string
	 */
	function getEnabled() {
		/** @var int|string $value setData() が 1 / 0 を設定する */
		$value = $this->data["enabled"];
		return vtlib_purify($value);
	}
    
	/**
	 * @return string
	 */
	function getDescription() {
		/** @var string|null $value vtiger_webforms.description */
		$value = $this->data["description"];
		return vtlib_purify($value);
	}

	/**
	 * @return string
	 */
	function getReturnUrl() {
		/** @var string|null $value vtiger_webforms.returnurl */
		$value = $this->data["returnurl"];
		return vtlib_purify($value);
	}

	/**
	 * @return string
	 */
	function getOwnerId() {
		/** @var int|string $value vtiger_webforms.ownerid（NOT NULL） */
		$value = $this->data["ownerid"];
		return vtlib_purify($value);
	}
    
    /**
     * @return string
     */
    function getRoundrobin() {
        /** @var int|string $value vtiger_webforms.roundrobin（NOT NULL） */
        $value = $this->data["roundrobin"];
        return vtlib_purify($value);
    }
    
    /**
     * @return string
     */
    function getRoundrobinOwnerId() {
        global $adb;
        /** @var string|null $roundrobinUseridValue vtiger_webforms.roundrobin_userid（ユーザー ID の JSON） */
        $roundrobinUseridValue = $this->data["roundrobin_userid"];
        /** @var int|string $roundrobinLogicValue vtiger_webforms.roundrobin_logic（NOT NULL の整数列） */
        $roundrobinLogicValue = $this->data["roundrobin_logic"];
        $roundrobin_userid = vtlib_purify($roundrobinUseridValue);
        // 整数列の値なので、整数にしても比較・添字の結果は変わらない
        $roundrobin_logic = (int) vtlib_purify($roundrobinLogicValue);
        $useridList = json_decode($roundrobin_userid,true);
        if (!is_array($useridList)) {
            // 以前もこの先の count() で同じ TypeError になっていた
            throw new TypeError('count(): Argument #1 ($value) must be of type Countable|array, '.get_debug_type($useridList).' given');
        }
        if($roundrobin_logic >= count($useridList))
            $roundrobin_logic=0;
        /** @var int|string $roundrobinOwnerId 担当者に選んだユーザーの ID */
        $roundrobinOwnerId = $useridList[$roundrobin_logic];
        $nextRoundrobinLogic = ($roundrobin_logic+1)%count($useridList);
        $adb->pquery("UPDATE vtiger_webforms SET roundrobin_logic = ? WHERE id = ?", array($nextRoundrobinLogic,$this->getId()));
        return vtlib_purify($roundrobinOwnerId);
    }

	/**
	 * @return list<Webforms_Field_Model>
	 */
	function getFields() {
		return $this->fields;
	}

	/**
	 * @param string $name
	 * @return string
	 */
	function generatePublicId($name) {
		global $adb, $log;
		$uid = md5(microtime(true) + $name);
		return $uid;
	}

	/**
	 * @return $this
	 */
	function retrieveFields() {
		global $adb;
		$fieldsResult = $adb->pquery("SELECT * FROM vtiger_webforms_field WHERE webformid=?", array($this->getId()));
		while ($fieldRow = $adb->fetch_array($fieldsResult)) {
			$this->addField(new Webforms_Field_Model($fieldRow));
		}
		return $this;
	}

	/**
	 * @return bool
	 */
	function save() {
		global $adb, $log;

		$isNew = !$this->hasId();

		// Create?
		if ($isNew) {
			if (self::existWebformWithName($this->getName())) {
				throw new Exception('LBL_DUPLICATE_NAME');
			}
			$this->setPublicId($this->generatePublicId($this->getName()));
			$insertSQL = "INSERT INTO vtiger_webforms(name, targetmodule, publicid, enabled, description,ownerid,returnurl) VALUES(?,?,?,?,?,?,?)";
			$result = $adb->pquery($insertSQL, array($this->getName(), $this->getTargetModule(), $this->getPublicid(), $this->getEnabled(), $this->getDescription(), $this->getOwnerId(), $this->getReturnUrl()));
			$this->setId($adb->getLastInsertID());
		} else {
			// Udpate
			$updateSQL = "UPDATE vtiger_webforms SET description=? ,returnurl=?,ownerid=?,enabled=? WHERE id=?";
			$result = $adb->pquery($updateSQL, array($this->getDescription(), $this->getReturnUrl(), $this->getOwnerId(), $this->getEnabled(), $this->getId()));
		}

		// Delete fields and re-add enabled once
		$adb->pquery("DELETE FROM vtiger_webforms_field WHERE webformid=?", array($this->getId()));
		$fieldInsertSQL = "INSERT INTO vtiger_webforms_field(webformid, fieldname, neutralizedfield, defaultvalue,required) VALUES(?,?,?,?,?)";
		foreach ($this->fields as $field) {
			$params = array();
			$params[] = $this->getId();
			$params[] = $field->getFieldName();
			$params[] = $field->getNeutralizedField();
			$params[] = $field->getDefaultValue();
			$params[] = $field->getRequired();
			$adb->pquery($fieldInsertSQL, $params);
		}
		return true;
	}

	/**
	 * @return bool
	 */
	function delete() {
		global $adb, $log;

		$adb->pquery("DELETE from vtiger_webforms_field where webformid=?", array($this->getId()));
		$adb->pquery("DELETE from vtiger_webforms where id=?", array($this->getId()));
		return true;
	}

	/**
	 * @param mixed $publicid
	 * @return Webforms_Model|false
	 */
	static function retrieveWithPublicId($publicid) {
		global $adb, $log;

		$model = false;
		// Retrieve model and populate information
		$result = $adb->pquery("SELECT * FROM vtiger_webforms WHERE publicid=? AND enabled=?", array($publicid, 1));
		if ($adb->num_rows($result)) {
			$model = new Webforms_Model($adb->fetch_array($result));
			$model->retrieveFields();
		}
		return $model;
	}

	/**
	 * @param int|string $data
	 * @return Webforms_Model|false
	 */
	static function retrieveWithId($data) {
		global $adb, $log;

		$id = $data;
		$model = false;
		// Retrieve model and populate information
		$result = $adb->pquery("SELECT * FROM vtiger_webforms WHERE id=?", array($id));
		if ($adb->num_rows($result)) {
			$model = new Webforms_Model($adb->fetch_array($result));
			$model->retrieveFields();
		}
		return $model;
	}

	/**
	 * @return list<Webforms_Model>
	 */
	static function listAll() {
		global $adb, $log;
		$webforms = array();

		$sql = "SELECT * FROM vtiger_webforms";
		$result = $adb->pquery($sql, array());

		for ($index = 0, $len = $adb->num_rows($result); $index < $len; $index++) {
			$webform = new Webforms_Model($adb->fetch_array($result));
			$webforms[] = $webform;
		}


		return $webforms;
	}

	/**
	 * @param int|string $webformid
	 * @param string $fieldname
	 * @return bool
	 */
	static function isWebformField($webformid, $fieldname) {
		global $adb, $log;

		$checkSQL = "SELECT 1 from vtiger_webforms_field where webformid=? AND fieldname=?";
		$result = $adb->pquery($checkSQL, array($webformid, $fieldname));
		return (($adb->num_rows($result)) ? true : false);
	}

	/**
	 * @param string $fieldname
	 * @return bool
	 */
	static function isCustomField($fieldname) {
		if (substr($fieldname, 0, 3) === "cf_") {
			return true;
		}
		return false;
	}

	/**
	 * @param int|string $webformid
	 * @param string $fieldname
	 * @return string|false
	 */
	static function isRequired($webformid, $fieldname) {
		global $adb;
		$sql = "SELECT required FROM vtiger_webforms_field where webformid=? AND fieldname=?";
		$result = $adb->pquery($sql, array($webformid, $fieldname));
		$required = false;
		if ($adb->num_rows($result)) {
			$required = $adb->query_result($result, 0, "required");
		}
		return $required;
	}

	/**
	 * @param int|string $webformid
	 * @param string $fieldname
	 * @return false|list<string>
	 */
	static function retrieveDefaultValue($webformid, $fieldname) {
		require_once 'include/fields/DateTimeField.php';
		global $adb,$current_user,$current_;
		$dateformat=$current_user->date_format;
		$sql = "SELECT defaultvalue FROM vtiger_webforms_field WHERE webformid=? and fieldname=?";
		$result = $adb->pquery($sql, array($webformid, $fieldname));
		$defaultvalue = false;
		if ($adb->num_rows($result)) {
			$defaultvalue = $adb->query_result($result, 0, "defaultvalue");
			$field = Webforms::getFieldInfo('Leads', $fieldname);
			// 項目が見つからないとき（false）・type が配列でないときは日付として扱わない（元の比較も一致しない）
			if (is_array($field) && is_array($field['type']) && ($field['type']['name'] == 'date') && !empty($defaultvalue)) {
				$defaultvalue = DateTimeField::convertToUserFormat($defaultvalue);
			}
			$defaultvalue = explode(' |##| ', $defaultvalue);
		}
		return $defaultvalue;
	}

	/**
	 * @param string $name
	 * @return bool
	 */
	static function existWebformWithName($name) {
		global $adb;
		$checkSQL = "SELECT 1 FROM vtiger_webforms WHERE name=?";
		$check = $adb->pquery($checkSQL, array($name));
		if ($adb->num_rows($check) > 0) {
			return true;
		}
		return false;
	}

	/**
	 * @param string $field
	 * @param string $mod
	 * @return bool
	 */
	static function isActive($field, $mod) {
		global $adb;
		$tabid = getTabid($mod);
		$query = 'SELECT 1 FROM vtiger_field WHERE fieldname = ?  AND tabid = ? AND presence IN (0,2)';
		$res = $adb->pquery($query, array($field, $tabid));
		$rows = $adb->num_rows($res);
		if ($rows > 0) {
			return true;
		} else {
			return false;
		}
	}

	/**
	 * Function to create document records for each submitted files in webform and relate to created target module record.
	 * @global $current_user
	 * @param array<string, mixed> $wsRecord - Webservice record array of created target module record returned by vtws_create().
	 * @throws Exception - Throws exception if size of all uploaded files exceeds 50MB.
	 * @return void
	 */
	function createDocuments($wsRecord) {
		global $current_user;
		/** @var list<string> $createdDocumentRecords */
		$createdDocumentRecords = array();
		$sourceModule = $this->getTargetModule();
		if (Vtiger_Functions::isDocumentsRelated($sourceModule)) {
			$allFileSize = 0;
			/** @var array<string, array{name: string, type: string, tmp_name: string, error: int, size: int}> $postedFiles */
			$postedFiles = $_FILES;
			foreach ($postedFiles as $file) {
				$allFileSize += $file['size'];
			}

			$recordModel = Settings_Webforms_Record_Model::getInstanceById($this->getId(), 'Settings:Webforms');
			// 取得できないときは処理しない（以前もこの先のメソッド呼び出しで Error になっていた）
			if ($recordModel === false) {
				throw new Error('Webform not found');
			}
			$allowedFilesSize = $recordModel->getModule()->allowedAllFilesSize();
			if ($allFileSize > $allowedFilesSize) {
				throw new Exception('Allowed files size exceeded. Allowed file size including all files is 50MB.');
			}

			$fileFields = $recordModel->getFileFields();
			$fileFieldsArray = array();
			$fileFieldsNameArray = array();
			foreach ($fileFields as $fileField) {
				/** @var string $fileFieldName vtiger_webform_file_fields.fieldname */
				$fileFieldName = $fileField['fieldname'];
				$fileFieldsArray[$fileFieldName] = $fileField['fieldlabel'];
				$fileFieldsNameArray[] = $fileFieldName;
			}

			$uploadedFiles = $postedFiles;
			foreach ($uploadedFiles as $fileFieldName => $uploadedFile) {
				if (in_array($fileFieldName, $fileFieldsNameArray) && $uploadedFile['error'] == 0 && $uploadedFile['name']) {
					$data['notes_title'] = $fileFieldsArray[$fileFieldName];
					$data['document_source'] = 'Vtiger';
					$data['filename'] = $uploadedFile['name'];
					$data['filelocationtype'] = 'I';
					$data['source'] = 'WEBFORM';
					$data['assigned_user_id'] = $wsRecord['assigned_user_id'];
					$data['filestatus'] = 1;
					unset($_FILES);
					$_FILES['filename'] = $uploadedFile;
					$record = vtws_create('Documents', $data, $current_user);
					/** @var string $documentId */
					$documentId = $record['id'];
					array_push($createdDocumentRecords, $documentId);
				}
			}

			if (!empty($createdDocumentRecords)) {
				/** @var string $wsRecordId vtws_create() が返す Webservice ID */
				$wsRecordId = $wsRecord['id'];
				vtws_add_related($wsRecordId, $createdDocumentRecords);
			}
		}
	}
}

?>