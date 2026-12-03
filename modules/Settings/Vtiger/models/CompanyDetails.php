<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Settings_Vtiger_CompanyDetails_Model extends Settings_Vtiger_Module_Model {

	/** @var list<string> */
	STATIC $logoSupportedFormats = array('jpeg', 'jpg', 'png', 'gif', 'pjpeg', 'x-png');

	var $baseTable = 'vtiger_organizationdetails';
	var $baseIndex = 'organization_id';
	var $listFields = array('organizationname');
	var $nameFields = array('organizationname');
	/** @var string */
	var $logoPath = 'public/logo/';

	/** @var array<string, string> 項目名 => 入力の種類 */
	var $fields = array(
		'organizationname' => 'text',
		'logoname' => 'text',
		'logo' => 'file',
		'country' => 'text',
		'code'  => 'text',
		'state' => 'text',
		'city' => 'text',
		'address' => 'textarea',
		'phone' => 'text',
		'fax' => 'text',
		'website' => 'text',
		'vatid' => 'text' 
	);

	/** @var array<string, string> 項目名 => 入力の種類 */
	var $companyBasicFields = array(
		'organizationname' => 'text',
		'logoname' => 'text',
		'logo' => 'file',
		'country' => 'text',
		'code'  => 'text',
		'state' => 'text',
		'city' => 'text',
		'address' => 'textarea',
		'phone' => 'text',
		'fax' => 'text',
		'vatid' => 'text'
	);

	/** @var array<string, string> 項目名 => 入力の種類 */
	var $companySocialLinks = array(
		'website' => 'text',
	);

	/**
	 * Function to get Edit view Url
	 * @return string Url
	 */
	public function getEditViewUrl() {
		return 'index.php?module=Vtiger&parent=Settings&view=CompanyDetailsEdit';
	}

	/**
	 * Function to get CompanyDetails Menu item
	 * Returns: menu item Model
	 * @return Settings_Vtiger_MenuItem_Model|false
	 */
	public function getMenuItem() {
		$menuItem = Settings_Vtiger_MenuItem_Model::getInstance('LBL_COMPANY_DETAILS');
		return $menuItem;
	}

	/**
	 * Function to get Index view Url
	 * @return string URL
	 */
	public function getIndexViewUrl() {
		$menuItem = $this->getMenuItem();
		if (!$menuItem) {
			throw new Error('Settings menu item not found: LBL_COMPANY_DETAILS');
		}
		/** @var string $blockId */
		$blockId = $menuItem->get('blockid');
		/** @var string $fieldId */
		$fieldId = $menuItem->get('fieldid');
		return 'index.php?module=Vtiger&parent=Settings&view=CompanyDetails&block='.$blockId.'&fieldid='.$fieldId;
	}

	/**
	 * Function to get fields
	 * @return array<string, string>
	 */
	public function getFields() {
		return $this->fields;
	}

	/**
	 * Function to get Logo path to display
	 * @return string path
	 */
	public function getLogoPath() {
		$logoPath = $this->logoPath;
		$handler = @opendir('public/'.$logoPath);
		/** @var string|null $rawLogoName vtiger_organizationdetails.logoname */
		$rawLogoName = $this->get('logoname');
		$logoName = decode_html($rawLogoName);
		if ($logoName && $handler) {
			while ($file = readdir($handler)) {
				if($logoName === $file && in_array(str_replace('.', '', strtolower(substr($file, -4))), self::$logoSupportedFormats) && $file != "." && $file!= "..") {
					closedir($handler);
					return $logoPath.$logoName;
				}
			}
		}
		return '';
	}

	/**
	 * Function to save the logoinfo
	 * @param string $logoName
	 * @return void
	 */
	public function saveLogo($logoName) {
		/** @var string $rootDirectory config.inc.php の $root_directory */
		$rootDirectory = vglobal('root_directory');
		$uploadDir = $rootDirectory. '/' .$this->logoPath;
		$logoName = $uploadDir.$logoName;
		/** @var array{tmp_name: string} $logoFile アップロードされたロゴ（呼び出し元で存在を確かめている） */
		$logoFile = $_FILES["logo"];
		move_uploaded_file($logoFile["tmp_name"], $logoName);
		copy($logoName, $uploadDir.'application.ico');
	}

	/**
	 * Function to save the Company details
	 * @return void
	 */
	public function save() {
		$db = PearDatabase::getInstance();
		$id = $this->get('id');
		$fieldsList = $this->getFields();
		unset($fieldsList['logo']);
		$tableName = $this->baseTable;

		if ($id) {
			$params = array();

			$query = "UPDATE $tableName SET ";
			foreach ($fieldsList as $fieldName => $fieldType) {
				$query .= " $fieldName = ?, ";
				array_push($params, $this->get($fieldName));
			}
			$query .= " logo = NULL WHERE organization_id = ?";

			array_push($params, $id);
		} else {
			$params = $this->getData();

			$query = "INSERT INTO $tableName (";
			foreach ($fieldsList as $fieldName => $fieldType) {
				$query .= " $fieldName,";
			}
			$query .= " organization_id) VALUES (". generateQuestionMarks($params). ", ?)";

			array_push($params, $db->getUniqueID($this->baseTable));
		}
		$db->pquery($query, $params);
	}

	/**
	 * Function to get the instance of Company details module model
	 * @param string $name
	 * @return Settings_Vtiger_CompanyDetails_Model $moduleModel
	 */
	public static function getInstance($name = '') {
		$moduleModel = new self();
		$db = PearDatabase::getInstance();

		$result = $db->pquery("SELECT * FROM vtiger_organizationdetails", array());
		if ($db->num_rows($result) == 1) {
			/** @var array<int|string, string|null> $row num_rows が 1 なので行は必ずある */
			$row = $db->query_result_rowdata($result);
			$moduleModel->setData($row);
			$moduleModel->set('id', $moduleModel->get('organization_id'));
		}

		return $moduleModel;
	}
}
