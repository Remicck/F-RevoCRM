<?php
/*+********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ******************************************************************************* */
require_once 'modules/Webforms/model/WebformsModel.php';
require_once 'modules/Webforms/Webforms.php';

class Webforms_Field_Model {

	/** @var array<string, mixed> */
	protected $data;

	/**
	 * @param array<string, mixed> $data
	 */
	function __construct($data=array()) {
		$this->data = $data;
	}

	/**
	 * @param int|string $id
	 * @return void
	 */
	function setId($id) {
		$this->data["id"] = $id;
	}

	/**
	 * @param int|string $webformid
	 * @return void
	 */
	function setWebformId($webformid) {
		$this->data["webformid"] = $webformid;
	}

	/**
	 * @param string $fieldname
	 * @return void
	 */
	function setFieldName($fieldname) {
		$this->data["fieldname"] = $fieldname;
	}

	/**
	 * @param string $fieldname
	 * @param string|false $fieldlabel
	 * @return void
	 */
	function setNeutralizedField($fieldname, $fieldlabel=false) {
		$fieldlabel = str_replace(" ", "_", (string) $fieldlabel);
		if (Webforms_Model::isCustomField($fieldname)) {
			$this->data["neutralizedfield"] = 'label:' . $fieldlabel;
		} else {
			$this->data["neutralizedfield"] = $fieldname;
		}
	}

	/**
	 * @param int|string $enabled
	 * @return void
	 */
	function setEnabled($enabled) {
		$this->data["enabled"] = $enabled;
	}

	/**
	 * @param mixed $defaultvalue
	 * @return void
	 */
	function setDefaultValue($defaultvalue) {
		if (is_array($defaultvalue)) {
			$defaultvalue = implode(" |##| ", $defaultvalue);
		}
		$this->data["defaultvalue"] = $defaultvalue;
	}

	/**
	 * @param int $required
	 * @return void
	 */
	function setRequired($required) {
		$this->data["required"] = $required;
	}

	/**
	 * @return int|string
	 */
	function getId() {
		/** @var int|string $value */
		$value = $this->data["id"];
		return $value;
	}

	/**
	 * @return int|string
	 */
	function getWebformId() {
		/** @var int|string $value */
		$value = $this->data["webformid"];
		return $value;
	}

	/**
	 * @return string
	 */
	function getFieldName() {
		/** @var string $value */
		$value = $this->data["fieldname"];
		return $value;
	}

	/**
	 * @return string
	 */
	function getNeutralizedField() {
		/** @var string $value */
		$value = $this->data['neutralizedfield'];
		$neutralizedfield = str_replace(" ", "_", $value);
		return $neutralizedfield;
	}

	/**
	 * @return mixed
	 */
	function getEnabled() {
		return $this->data["enabled"];
	}

	/**
	 * @return string|null
	 */
	function getDefaultValue() {
		/** @var string|null $data vtiger_webforms_field.defaultvalue */
		$data=$this->data["defaultvalue"];
		return $data;
	}

	/**
	 * @return int|string
	 */
	function getRequired() {
		/** @var int|string $value */
		$value = $this->data["required"];
		return $value;
	}

	/**
	 * @param int|string $webformid
	 * @param string $fieldname
	 * @return string|null
	 */
	static function retrieveNeutralizedField($webformid, $fieldname) {
		global $adb;
		$sql = "SELECT neutralizedfield FROM vtiger_webforms_field WHERE webformid=? and fieldname=?";
		$result = $adb->pquery($sql, array($webformid, $fieldname));
		$model = false;
		$neutralizedfield = null;
		if ($adb->num_rows($result)) {
			$neutralizedfield = $adb->query_result($result, 0, "neutralizedfield");
		}
		return $neutralizedfield;
	}

}

?>