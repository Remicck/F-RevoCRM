<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Settings_SMSNotifier_Record_Model extends Settings_Vtiger_Record_Model {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var Settings_SMSNotifier_Module_Model */
	public $module;

	/**
	 * Function to get Id of this record instance
	 * @return int|string|null Id
	 */
	public function getId() {
		/** @var int|string|null $id vtiger_smsnotifier_servers.id（新規のときは未設定） */
		$id = $this->get('id');
		return $id;
	}

	/**
	 * Function to get Name of this record instance
	 * @return string Name
	 */
	public function getName() {
		return '';
	}

	/**
	 * Function to get module of this record instance
	 * @return Settings_SMSNotifier_Module_Model $moduleModel
	 */
	public function getModule() {
		return $this->module;
	}

	/**
	 * Function to set module instance to this record instance
	 * @param Settings_SMSNotifier_Module_Model $moduleModel
	 * @return $this this record
	 */
	public function setModule($moduleModel) {
		$this->module = $moduleModel;
		return $this;
	}

	/**
	 * Function to get Edit view url
	 * @return string Url
	 */
	public function getEditViewUrl() {
		$moduleModel = $this->getModule();
		return 'index.php?module='.$moduleModel->getName().'&parent='.$moduleModel->getParentName().'&view=Edit&record='.$this->getId();
	}

	/**
	 * Function to get Delete url
	 * @return string Url
	 */
	public function getDeleteUrl() {
		$moduleModel = $this->getModule();
		return 'index.php?module='.$moduleModel->getName().'&parent='.$moduleModel->getParentName().'&action=Delete&record='.$this->getId();
	}

	/**
	 * Function to get record links
	 * @return list<Vtiger_Link_Model> list of link models <Vtiger_Link_Model>
	 */
	public function getRecordLinks() {
		$links = array();
		$recordLinks = array(
				array(
						'linktype' => 'LISTVIEWRECORD',
						'linklabel' => 'LBL_EDIT',
						'linkurl' => "javascript:Settings_SMSNotifier_List_Js.triggerEdit(event, '".$this->getEditViewUrl()."');",
						'linkicon' => 'icon-pencil'
				),
				array(
						'linktype' => 'LISTVIEWRECORD',
						'linklabel' => 'LBL_DELETE',
						'linkurl' => "javascript:Settings_SMSNotifier_List_Js.triggerDelete(event, '".$this->getDeleteUrl()."');",
						'linkicon' => 'icon-trash'
				)
		);
		foreach($recordLinks as $recordLink) {
			$links[] = Vtiger_Link_Model::getInstanceFromValues($recordLink);
		}

		return $links;
	}

	/**
	 * Function to getDisplay value of every field
	 * @param string $key field name
	 * @return string|null field value
	 */
	public function getDisplayValue($key) {
		/** @var string|null $value vtiger_smsnotifier_servers の列の値、または parameters の JSON の値 */
		$value = $this->get($key);
		if ($key === 'isactive') {
			if ($value) {
				$value = 'Yes';
			} else {
				$value = 'No';
			}
		}
		return $value;
	}

	/**
	 * Function to get Editable fields for this instance
	 * @return array<string, Settings_SMSNotifier_Field_Model> field models list <Settings_SMSNotifier_Field_Model>
	 */
	public function getEditableFields() {
		$editableFieldsList = $this->getModule()->getEditableFields();
		return $editableFieldsList;
	}

	/**
	 * Function to save the record
	 * @return void
	 */
	public function save() {
		$db = PearDatabase::getInstance();

		$password = $this->get('password');
		$id = $this->getId();
		if ($id && !Vtiger_Functions::isProtectedText($password)) {
			$password = Vtiger_Functions::toProtectedText($password);
		} else {
			$password = Vtiger_Functions::toProtectedText($password);
		}

		$params = array($this->get('providertype'), $this->get('isactive'), $this->get('username'), $password, $this->get('parameters'));

		if ($id) {
			$query = 'UPDATE vtiger_smsnotifier_servers SET providertype = ?, isactive = ?, username = ?, password = ?, parameters = ? WHERE id = ?';
			array_push($params, $id);
		} else {
			$query = 'INSERT INTO vtiger_smsnotifier_servers(providertype, isactive, username, password, parameters) VALUES(?, ?, ?, ?, ?)';
		}
		$db->pquery($query, $params);
	}

	/**
	 * Function to get record instance by using id and moduleName
	 * @param int $recordId
	 * @param string $qualifiedModuleName
	 * @return self|false RecordModel
	 */
	static public function getInstanceById($recordId, $qualifiedModuleName) {
		$db = PearDatabase::getInstance();
		$result = $db->pquery('SELECT * FROM vtiger_smsnotifier_servers WHERE id = ?', array($recordId));

		if ($db->num_rows($result)) {
			/** @var Settings_SMSNotifier_Module_Model $moduleModel 'Settings:SMSNotifier' を渡す */
			$moduleModel = Settings_Vtiger_Module_Model::getInstance($qualifiedModuleName);
			$rowData = $db->query_result_rowdata($result, 0);
			// 行を取得できないときはレコードが無いときと同じ扱い
			if ($rowData === false) {
				return false;
			}

			$recordModel = new self();
			$recordModel->setData($rowData)->setModule($moduleModel);

			/** @var string $parametersJson vtiger_smsnotifier_servers.parameters */
			$parametersJson = $recordModel->get('parameters');
			/** @var array<string, string> $parameters 設定画面で保存した JSON（項目名 => 値） */
			$parameters = Zend_Json::decode(decode_html($parametersJson));
			foreach ($parameters as $fieldName => $fieldValue) {
				$recordModel->set($fieldName, $fieldValue);
			}

			return $recordModel;
		}
		return false;
	}

	/**
	 * Function to get clean record instance by using moduleName
	 * @param string $qualifiedModuleName
	 * @return Settings_SMSNotifier_Record_Model
	 */
	static public function getCleanInstance($qualifiedModuleName) {
		$recordModel = new self();
		/** @var Settings_SMSNotifier_Module_Model $moduleModel 'Settings:SMSNotifier' を渡す */
		$moduleModel = Settings_Vtiger_Module_Model::getInstance($qualifiedModuleName);
		return $recordModel->setModule($moduleModel);
	}
}