<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Settings_MailConverter_Record_Model extends Settings_Vtiger_Record_Model {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	// getCleanInstance()・getAll() で必ず設定する
	/** @var Settings_MailConverter_Module_Model */
	public $module;

	/**
	 * Function to get Id of this record instance
	 * @return int|string|null Id
	 */
	public function getId() {
		/** @var int|string|null $id vtiger_mailscanner.scannerid の値か、保存時に設定した ID */
		$id = $this->get('scannerid');
		return $id;
	}

	/**
	 * Function to get Name of this record instance
	 * @return string|null Name
	 */
	public function getName() {
		/** @var string|null $name vtiger_mailscanner.scannername の値か、画面で入力した値 */
		$name = $this->get('scannername');
		return $name;
	}

	/**
	 * Function to set module
	 * @param Settings_MailConverter_Module_Model $moduleModel
	 * @return Settings_MailConverter_Record_Model
	 */
	public function setModule($moduleModel) {
		$this->module = $moduleModel;
		return $this;
	}

	/**
	 * Function to get module of this record
	 * @return Settings_MailConverter_Module_Model
	 */
	public function getModule() {
		return $this->module;
	}

	/**
	 * Function to check whether rules exist or not for this record
	 * @return bool true/false
	 */
	public function hasRules() {
		$db = PearDatabase::getInstance();
		$result = $db->pquery('SELECT 1 FROM vtiger_mailscanner_rules WHERE scannerid = ?', array($this->getId()));
		if ($db->num_rows($result)) {
			return true;
		}
		return false;
	}

	/**
	 * Function to get Default url
	 * @return string Url
	 */
	public function getDefaultUrl() {
		$moduleModel = $this->getModule();
		return 'index.php?module=' . $moduleModel->getName() . '&parent=' . $moduleModel->getParentName() . '&record=' . $this->getId();
	}

	/**
	 * @return string
	 */
	public function getListUrl() {
		$moduleModel = $this->getModule();
		return 'index.php?module=' . $moduleModel->getName() . '&parent=' . $moduleModel->getParentName() . '&view=List';
	}

	/**
	 * Function to get Scan url
	 * @return string Url
	 */
	public function getScanUrl() {
		$url = $this->getDefaultUrl(). '&action=ScanNow';
		return 'javascript:Settings_MailConverter_List_Js.triggerScan("'.$url.'")';
	}

	/**
	 * Function to get Rules list url
	 * @return string Url
	 */
	public function getRulesListUrl() {
		$url = $this->getDefaultUrl(). '&view=RulesList';
		return $url;
	}

	/**
	 * Function to get Editview url
	 * @return string Url
	 */
	public function getEditViewUrl() {
		return $this->getDefaultUrl() . '&create=existing&view=Edit';
	}

	/**
	 * @return string
	 */
	public function  getCreateRuleRecordUrl() {
		$moduleModel = $this->getModule();
		$url = 'index.php?module='. $moduleModel->getName() .'&parent=Settings&scannerId='.$this->getId().'&view=EditRule';
		return 'javascript:Settings_MailConverter_Index_Js.triggerRuleEdit("'.$url.'")';
	}

	/**
	 * Function to get Delete url
	 * @return string Url
	 *
	 */
	public function getDeleteUrl() {
		return $this->getDefaultUrl(). '&action=DeleteMailBox';
	}

	/**
	 * Function to get record links
	 * @return list<Vtiger_Link_Model> List of link models <Vtiger_Link_Model>
	 */
	public function getRecordLinks() {
		$qualifiedModuleName = $this->getModule()->getName(true);
		$recordLinks = array(
			array(
				'linktype' => 'LISTVIEW',
				'linklabel' => vtranslate('LBL_EDIT', $qualifiedModuleName) . ' ' . vtranslate('MAILBOX', $qualifiedModuleName),
				'linkurl' => "javascript:window.location.href = '" . $this->getEditViewUrl() . "&mode=step1'",
				'linkicon' => 'icon-pencil'
			),
			array(
				'linktype' => 'LISTVIEW',
				'linklabel' => vtranslate('LBL_SELECT_FOLDERS', $qualifiedModuleName),
				'linkurl' => "javascript:window.location.href = '" . $this->getEditViewUrl() . "&mode=step2'",
				'linkicon' => 'icon-pencil'
			),
			array(
				'linktype' => 'LISTVIEW',
				'linklabel' => vtranslate('LBL_DELETE', $qualifiedModuleName) . ' ' . vtranslate('MAILBOX', $qualifiedModuleName),
				'linkurl' => 'javascript:Settings_MailConverter_List_Js.triggerDelete("' . $this->getDeleteUrl() . '")',
				'linkicon' => 'icon-trash'
			)
		);

		$links = array();
		if ($this->hasRules()) {
			$links[] = Vtiger_Link_Model::getInstanceFromValues(array(
					'linktype' => 'LISTVIEW',
					'linklabel' => vtranslate('LBL_SCAN_NOW', $qualifiedModuleName),
					'linkurl' => $this->getScanUrl(),
					'linkicon' => ''
			));
		}

		foreach($recordLinks as $recordLink) {
			$links[] = Vtiger_Link_Model::getInstanceFromValues($recordLink);
		}

		return $links;
	}

    /**
	 * Encrypt/Decrypt input.
	 * @access private
	 * @param bool $encrypt
	 * @param string|null $password
	 * @return bool|string
	 */
	function __crypt($password, $encrypt=true) {
		vimport('~~include/utils/encryption.php');
		$cryptobj = new Encryption();
		if($encrypt) return $cryptobj->encrypt(trim((string) $password));
		else return $cryptobj->decrypt(trim((string) $password));
	}

	/**
	 * Functon to delete this record
	 * @return void
	 */
	public function delete() {
        vimport('~~modules/Settings/MailConverter/handlers/MailScannerInfo.php');
        $scanner = new Vtiger_MailScannerInfo(trim((string) $this->getName()));
		$scanner->delete();
	}

	/**
	 * Function to save this record
	 * @return bool true/false (Saved/Not Saved)
	 */
	public function save() {
        vimport('~~modules/Settings/MailConverter/handlers/MailScannerInfo.php');
		$scannerLatestInfo = new Vtiger_MailScannerInfo(false, false);
		$fieldsList = $this->getModule()->getFields();
		foreach ($fieldsList as $fieldName => $fieldModel) {
			$scannerLatestInfo->$fieldName = $this->get($fieldName);
		}
		$scannerId = $this->getId();
		if (!empty($scannerId)) {
			$scannerLatestInfo->scannerid = $this->getId();
		}
		//Checking Scanner Name
		$scannerName = $this->getName();
		if($scannerName && !validateAlphanumericInput($scannerName)) {
			return false;
		}

		//Checking Server
		$server = $this->get('server');
		// 文字列以外（配列）は以前は validateServerName() で TypeError になっていた
		if($server && (!is_string($server) || !validateServerName($server))) {
			return false;
		}

		
		$isConnected = true;
		$mailBox = null;
		$scannerOldName = $this->get('scannerOldName');
		if ($scannerOldName !== null && !is_string($scannerOldName)) {
			// 画面（Step1.tpl の hidden）からは名前の文字列が送られる
			throw new Exception('Invalid scanner name');
		}
		$scannerOldInfo = new Vtiger_MailScannerInfo($scannerOldName);

		if(!$scannerOldInfo->compare($scannerLatestInfo)) {
            vimport('~~modules/Settings/MailConverter/handlers/MailBox.php');
			$mailBox = new Vtiger_MailBox($scannerLatestInfo);
			$isConnected = $mailBox->connect();
		}
		if($isConnected) {
			// 設定が変わっていないときは $mailBox が無く、以前は未定義変数のプロパティ参照（警告・null）だった
			$scannerLatestInfo->connecturl = $mailBox ? $mailBox->_imapurl : null;
			//$scannerLatestInfo->isvalid = $scannerOldInfo->isvalid = $isConnected;
            if(!empty($scannerId)){
                $scannerOldInfo->scannerid = $scannerId;
            }
			$mailServerChanged = $scannerOldInfo->update($scannerLatestInfo);
            if(empty($scannerId)) {
                $this->set('scannerid', $scannerOldInfo->scannerid);
            }

			$rescanFolder = false;
			if ($this->get('searchfor') === 'all') {
				$rescanFolder = true;
			}
			$scannerOldInfo->updateAllFolderRescan($rescanFolder);
		}
		return $isConnected;
	}

	/**
	 * Function to scan this record
	 * @return bool|string|null true/false (Scaned/Not)。フォルダ一覧が取れないときは IMAP のエラー文字列、規則が無いときは null
	 */
	public function scanNow() {
		$isValid = $this->get('isvalid');
		if ($isValid) {
			vimport('~~modules/Settings/MailConverter/handlers/MailScannerInfo.php');
			vimport('~~modules/Settings/MailConverter/handlers/MailScanner.php');
			$scannerInfo = new Vtiger_MailScannerInfo($this->getName());
			/** Start the scanning. */
			$scanner = new Vtiger_MailScanner($scannerInfo);
			$status = $scanner->performScanNow();
			return $status;
		}
		return false;
	}

	/**
	 * Function to get Folders list of this record
	 * @return array<string, array<string, string|null>>|false Folders list
	 */
	public function getFoldersList() {
        vimport('~~modules/Settings/MailConverter/handlers/MailBox.php');
		$scannerInfo = new Vtiger_MailScannerInfo($this->getName());
		return $scannerInfo->getFolderInfo();
	}

	/**
	 * Function to get Updated folders list
	 * @return array<string, array<string, string|null>>|false Folders List
	 */
	public function getUpdatedFoldersList() {
        vimport('~~modules/Settings/MailConverter/handlers/MailBox.php');
		$scannerInfo = new Vtiger_MailScannerInfo($this->getName());
		$mailBox = new Vtiger_MailBox($scannerInfo);

		if($mailBox->connect()) {
			$folders = $mailBox->getFolders();
			$scannerInfo->updateFolderInfo($folders);
		}

		return $scannerInfo->getFolderInfo();
	}

	/**
	 * Function to Save the folders for this record
	 * @return void
	 */
	public function saveFolders() {
		$recordId = $this->getId();
		$db = PearDatabase::getInstance();
		$foldersData = $this->get('foldersData');

		$updateQuery = "UPDATE vtiger_mailscanner_folders SET enabled = CASE folderid ";
		// 配列でないときは以前も foreach が警告を出して 1 回も回らなかった
		foreach (is_array($foldersData) ? $foldersData : array() as $folderId => $enabled) {
			$updateQuery .= " WHEN $folderId THEN $enabled ";
		}
		$updateQuery .= "ELSE 0 END WHERE scannerid = ?";

		$db->pquery($updateQuery, array($this->getId()));
	}

	/**
	 * Function to update sequence of several rules
	 * @param array<int|string, int|string> $sequencesList
	 * @return void
	 */
	public function updateSequence($sequencesList) {
		$db = PearDatabase::getInstance();

		// 並び順と規則 ID はプレースホルダで渡す
		$updateQuery = "UPDATE vtiger_mailscanner_rules SET sequence = CASE";
		$params = array();
		foreach ($sequencesList as $sequence => $ruleId) {
			$updateQuery .= ' WHEN ruleid = ? THEN ? ';
			array_push($params, $ruleId, $sequence);
		}
		$updateQuery .= " END";

		$db->pquery($updateQuery, $params);
	}

	//Static functions started

	/**
	 * Function to get Clean instance of this record
	 * @return Settings_MailConverter_Record_Model
	 */
	public static function getCleanInstance() {
		$recordModel = new self();
		/** @var Settings_MailConverter_Module_Model $moduleModel getInstance() は名前からこのクラスを作る */
		$moduleModel = Settings_Vtiger_Module_Model::getInstance('Settings:MailConverter');
		return $recordModel->setModule($moduleModel);
	}

	/**
	 * Function to get instance of this record using by recordId
	 * @param mixed $recordId
	 * @return Settings_MailConverter_Record_Model|false
	 */
	public static function getInstanceById($recordId) {
		$db = PearDatabase::getInstance();
		$result = $db->pquery('SELECT * FROM vtiger_mailscanner WHERE scannerid = ?', array($recordId));
		if ($db->num_rows($result)) {
			$rowData = $db->query_result_rowdata($result);
			if ($rowData === false) return false; // 件数がある結果なので起きない
			$recordModel = self::getCleanInstance();
			$recordModel->setData($rowData);
			/** @var string|null $password vtiger_mailscanner.password の値 */
			$password = $recordModel->get('password');
            return $recordModel->set('password', $recordModel->__crypt($password,false));
		}
		return false;
	}

	/**
	 * Function to get List of mail scanner records
	 * @return array<int|string, Settings_MailConverter_Record_Model> List of record models <Settings_MailConverter_Record_Model>
	 */
	public static function getAll() {
		$db = PearDatabase::getInstance();
		/** @var Settings_MailConverter_Module_Model $moduleModel getInstance() は名前からこのクラスを作る */
		$moduleModel = Settings_Vtiger_Module_Model::getInstance('Settings:MailConverter');

		$result = $db->pquery('SELECT * FROM vtiger_mailscanner', array());
		$numOfRows = $db->num_rows($result);

		$recordModelsList = array();
		for ($i=0; $i<$numOfRows; $i++) {
			$rowData = $db->query_result_rowdata($result, $i);
			if ($rowData === false) continue; // 件数の範囲内なので起きない
			$recordModel = new self();
			$recordModelsList[$rowData['scannerid']] = $recordModel->setData($rowData)->setModule($moduleModel);
		}
		return $recordModelsList;
	}

	/**
	 * @return int|null
	 */
	public static function getCount() {
		$db = PearDatabase::getInstance();
		$moduleModel = Settings_Vtiger_Module_Model::getInstance('Settings:MailConverter');

		$result = $db->pquery('SELECT 1 FROM vtiger_mailscanner', array());
		$numOfRows = $db->num_rows($result);
		return $numOfRows;
	}

	/**
	 * @return array<string, Settings_MailConverter_Field_Model>
	 */
	public function getDetailViewFields() {
        $detailViewIgnoredFields = array('scannername');
        $module = $this->getModule();
        $fields = $module->getFields();
        foreach($detailViewIgnoredFields as $ignoreFieldName) {
            unset($fields[$ignoreFieldName]);
        }
        return $fields;

    }

	/**
	 * @param Vtiger_Field_Model $fieldModel
	 * @return bool
	 */
	public function isFieldEditable($fieldModel) {
		return $fieldModel->isEditable();
	}

	/**
	 * @param string $fieldName
	 * @return mixed 'isvalid'・'time_zone' 以外はレコードの値そのまま
	 */
	public function getDisplayValue($fieldName) {
        $value = $this->get($fieldName);
        if($fieldName == 'isvalid') {
            if($value == 1){
                return 'Enabled';
            }
            return 'Disabled';
        }
        else if($fieldName == 'time_zone') {
            /** @var string|null $timeZone vtiger_mailscanner.time_zone の値 */
            $timeZone = $value;
            return Settings_MailConverter_Field_Model::$timeZonePickListValues[$timeZone];
        }
        return $value;
    }
}