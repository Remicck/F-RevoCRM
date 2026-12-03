<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Settings_Vtiger_ConfigModule_Model extends Settings_Vtiger_Module_Model {

	/** @var string */
	var $fileName = 'config.inc.php';
	/** @var string|false|null 設定ファイルの中身（読み込み前は null、読めなければ false） */
	var $completeData;
	/** @var null どこからも代入されない */
	var $data;

	/**
	 * Function to read config file
	 * @return string|false The data of config file
	 */
	public function readFile() {
		if (!$this->completeData) {
			$this->completeData = file_get_contents($this->fileName);
		}
		return $this->completeData;
	}
	
	/**
	 * Function to get CompanyDetails Menu item
	 * Returns: menu item Model
	 * @return Settings_Vtiger_MenuItem_Model|false
	 */
	public function getMenuItem() {
		$menuItem = Settings_Vtiger_MenuItem_Model::getInstance('Configuration Editor');
		return $menuItem;
	}

	/**
	 * Function to get Edit view Url
	 * @return string Url
	 */
	public function getEditViewUrl() {
		$menuItem = $this->getMenuItem();
		if (!$menuItem) {
			throw new Error('Settings menu item not found: Configuration Editor');
		}
		/** @var string $blockId */
		$blockId = $menuItem->get('blockid');
		/** @var string $fieldId */
		$fieldId = $menuItem->get('fieldid');
		return '?module=Vtiger&parent=Settings&view=ConfigEditorEdit&block='.$blockId.'&fieldid='.$fieldId;
	}

	/**
	 * Function to get Detail view Url
	 * @return string Url
	 */
	public function getDetailViewUrl() {
		$menuItem = $this->getMenuItem();
		if (!$menuItem) {
			throw new Error('Settings menu item not found: Configuration Editor');
		}
		/** @var string $blockId */
		$blockId = $menuItem->get('blockid');
		/** @var string $fieldId */
		$fieldId = $menuItem->get('fieldid');
		return '?module=Vtiger&parent=Settings&view=ConfigEditorDetail&block='.$blockId.'&fieldid='.$fieldId;
	}

	/**
	 * Function to get Viewable data of config details
	 * @return array<string, mixed>
	 */
	public function getViewableData() {
		if (!$this->getData()) {
			$fileContent = $this->readFile();
			$pattern = '/\$([^=]+)=([^;]+);/';
			$matches = null;
			$matchesFound = preg_match_all($pattern, (string) $fileContent, $matches);
			$configContents = array();
			if ($matchesFound) {
				$configContents = $matches[0];
			}

			$data = array();
			$editableFileds = $this->getEditableFields();
			foreach ($editableFileds as $fieldName => $fieldDetails) {
				foreach ($configContents as $configContent) {
					if (strpos($configContent, $fieldName)) {
						$fieldValue = explode(' = ', $configContent);
						$fieldValue = $fieldValue[1];
						if ($fieldName === 'upload_maxsize') {
							$fieldValue = round((float) number_format((float) $fieldValue / 1048576, 2));
						}

						$data[$fieldName] = str_replace(";", '', str_replace("'", '', (string) $fieldValue));
						break;
					}
				}
			}
			$this->setData($data);
		}
		return $this->getData();
	}

	/**
	 * Function to get picklist values
	 * @param string $fieldName
	 * @return list<string> list of module names
	 */
	public function getPicklistValues($fieldName) {
		return array('true', 'false');
	}

	/**
	 * Function to get editable fields
	 * @return array<string, array{label: string, fieldType: string}> list of field names
	 */
	public function getEditableFields() {
		return array(
			'HELPDESK_SUPPORT_EMAIL_ID'		=> array('label' => 'LBL_HELPDESK_SUPPORT_EMAILID',			'fieldType' => 'input'),
			'HELPDESK_SUPPORT_NAME'			=> array('label' => 'LBL_HELPDESK_SUPPORT_NAME',			'fieldType' => 'input'),
			'upload_maxsize'				=> array('label' => 'LBL_MAX_UPLOAD_SIZE',					'fieldType' => 'input'),
			'listview_max_textlength'		=> array('label' => 'LBL_MAX_TEXT_LENGTH_IN_LISTVIEW',		'fieldType' => 'input'),
			'list_max_entries_per_page'		=> array('label' => 'LBL_MAX_ENTRIES_PER_PAGE_IN_LISTVIEW',	'fieldType' => 'input')
		);
	}

	/**
	 * Function to save the data
	 * @return string|true 保存できたら true、検証エラーなら翻訳キー
	 */
	public function save() {
		$fileContent = (string) $this->completeData;
		/** @var array<string, string> $updatedFields 画面から送られた 項目名 => 値 */
		$updatedFields = $this->get('updatedFields');
		$validationInfo = $this->validateFieldValues($updatedFields);
        $editableFields = $this->getEditableFields();
		if ($validationInfo === true) {
			foreach ($updatedFields as $fieldName => $fieldValue) {
                if(!in_array($fieldName, array_keys($editableFields))){
                    continue;
                }
				$patternString = "\$%s = '%s';";
				if ($fieldName === 'upload_maxsize') {
					$fieldValue = (int) $fieldValue * 1048576; //(1024 * 1024) validateFieldValues() で整数か確かめている
					$patternString = "\$%s = %s;";
				}
				if($fieldName==='list_max_entries_per_page' || $fieldName ==='listview_max_textlength'){
					$fieldValue= intval($fieldValue);
				}
				$pattern = '/\$' . $fieldName . '[\s]+=([^;]+);/';
				$replacement = sprintf($patternString, $fieldName, ltrim((string) $fieldValue, '0'));
				$fileContent = (string) preg_replace($pattern, $replacement, $fileContent);
			}
			$filePointer = fopen($this->fileName, 'w');
			if ($filePointer === false) {
				throw new Error('Cannot open '.$this->fileName);
			}
			fwrite($filePointer, $fileContent);
			fclose($filePointer);
		}
		return $validationInfo;
	}

	/**
	 * Function to validate the field values
	 * @param array<string, string> $updatedFields
	 * @return string|true True/Error message
	 */
	public function validateFieldValues($updatedFields){
		if (array_key_exists('HELPDESK_SUPPORT_EMAIL_ID',$updatedFields) && !filter_var($updatedFields['HELPDESK_SUPPORT_EMAIL_ID'], FILTER_VALIDATE_EMAIL)) {
			return "LBL_INVALID_EMAILID";
		} else if(array_key_exists('HELPDESK_SUPPORT_NAME',$updatedFields) && preg_match ('/[\'";?><]/', $updatedFields['HELPDESK_SUPPORT_NAME'])) {
			return "LBL_INVALID_SUPPORT_NAME";
		} else if((array_key_exists('upload_maxsize',$updatedFields) && !filter_var(ltrim($updatedFields['upload_maxsize'],'0'), FILTER_VALIDATE_INT))
				|| (array_key_exists('list_max_entries_per_page',$updatedFields) &&  !filter_var(ltrim($updatedFields['list_max_entries_per_page'], '0'), FILTER_VALIDATE_INT))
				|| (array_key_exists('listview_max_textlength',$updatedFields) && !filter_var(ltrim($updatedFields['listview_max_textlength'], '0'), FILTER_VALIDATE_INT))) {
			return "LBL_INVALID_NUMBER";
		}
		return true;
	}

	/**
	 * Function to get the instance of Config module model
	 * @return Settings_Vtiger_ConfigModule_Model $moduleModel
	 */
	public static function getInstance() {
		$moduleModel = new self();
		$moduleModel->getViewableData();
		return $moduleModel;
	}
}