<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

vimport('~~modules/Settings/MailConverter/handlers/MailScannerAction.php');
vimport('~~modules/Settings/MailConverter/handlers/MailScannerRule.php');
require_once "include/events/SqlResultIterator.inc";


class Settings_MailConverter_RuleRecord_Model extends Settings_Vtiger_Record_Model {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var non-empty-array<string, Vtiger_MailScannerAction>|null actionid => 処理（getActions() で 1 件以上あるときだけ入れる） */
	public $actions;

	// 以下は Settings_MailConverter_SaveRule_Action がリクエストの値を入れる
	/** @var mixed */
	var $assignedTo = false;
	/** @var mixed */
	var $cc = false;
	/** @var mixed */
	var $bcc = false;

	/**
	 * Function to get Id of this record instance
	 * @return int|string|null Id
	 */
	public function getId() {
		/** @var int|string|null $id vtiger_mailscanner_rules.ruleid の値か、保存時に設定した ID */
		$id = $this->get('ruleid');
		return $id;
	}

	/**
	 * Function to get Name
	 * @return string
	 */
	public function getName() {
		return '';
	}

	/**
	 * Function to get List of fields for this record
	 * @return list<string> List of fields
	 */
	public function getFields() {
		return array('fromaddress', 'toaddress', 'cc', 'bcc', 'subjectop', 'subject', 'bodyop', 'body', 'matchusing');
	}

	/**
	 * Function to get Scanner id of this record
	 * @return int|string|null Scanner id（DB の値か、リクエストの値）
	 */
	public function getScannerId() {
		/** @var int|string|null $scannerId vtiger_mailscanner_rules.scannerid の値か、getCleanInstance() で設定した ID（リクエストの値） */
		$scannerId = $this->get('scannerid');
		return $scannerId;
	}

	/**
	 * Function to get Default url of this record
	 * @return string Url
	 */
	public function getDefaultUrl() {
		return 'index.php?module=MailConverter&parent=Settings&record='. $this->getId() .'&scannerId='. $this->getScannerId();
	}

	/**
	 * Function to get Edit view url of this record
	 * @return string Url
	 */
	public function getEditViewUrl() {
		$url = $this->getDefaultUrl(). '&view=EditRule';
		return 'javascript:Settings_MailConverter_Index_Js.triggerRuleEdit("'.$url.'")';
	}

	/**
	 * Function to get Delete Url
	 * @return string Url
	 */
	public function getDeleteUrl() {
		$url = $this->getDefaultUrl(). '&action=DeleteRule';
		return 'javascript:Settings_MailConverter_Index_Js.triggerDeleteRule(this,"'.$url.'")';
	}

	/**
	 * Function to get record links
	 * @return list<Vtiger_Link_Model> List of link models <Vtiger_Link_Model>
	 */
	public function getRecordLinks() {
		$qualifiedModuleName = 'Settings::MailConverter';
		$recordLinks = array(
				array(
						'linktype' => 'LISTVIEW',
						'linklabel' => vtranslate('LBL_EDIT', $qualifiedModuleName). ' ' .vtranslate('RULE', $qualifiedModuleName),
						'linkurl' => $this->getEditViewUrl(),
						'linkicon' => 'fa fa-pencil'
				),
				array(
						'linktype' => 'LISTVIEW',
						'linklabel' => vtranslate('LBL_DELETE', $qualifiedModuleName). ' ' .vtranslate('RULE', $qualifiedModuleName),
						'linkurl' => $this->getDeleteUrl(),
						'linkicon' => 'fa fa-trash'
				)
		);
		$links = array();
		foreach($recordLinks as $recordLink) {
			$links[] = Vtiger_Link_Model::getInstanceFromValues($recordLink);
		}

		return $links;
	}

	/**
	 * Function to get Actions of this record
	 * @return non-empty-array<string, Vtiger_MailScannerAction>|null List of actions <Vtiger_MailScannerAction>
	 */
	public function getActions() {
		$ruleId = $this->getId();
		if (!$this->actions && $ruleId) {
			$db = PearDatabase::getInstance();
			$result = $db->pquery("SELECT actionid FROM vtiger_mailscanner_ruleactions WHERE ruleid = ?", array($ruleId));
			$numOfRows = $db->num_rows($result);

			for($i=0; $i<$numOfRows; $i++) {
				$actionId = $db->query_result($result, $i, 'actionid');
				$this->actions[(string) $actionId] = new Vtiger_MailScannerAction($actionId); // キーの null は '' になっていた
			}
		}
		return $this->actions;
	}

	/**
	 * Function to Delete this record
	 * @return void
	 */
	public function delete() {
		$rule = new Vtiger_MailScannerRule($this->getId());
		$rule->delete();
	}

	/**
	 * Function to save the record
	 * @return int|string|false|null
	 */
	public function save() {
		$recordId = $this->getId();
		$ruleModel = new Vtiger_MailScannerRule($recordId);
		$fieldsList = $this->getFields();
		$ruleModel->scannerid = $this->get('scannerid');
		$ruleModel->assigned_to = $this->assignedTo;
		// cc・bcc は下のループで getFields() の値に上書きしていた（以前の $this->cc・$this->bcc の代入は効いていなかった）
		foreach ($fieldsList as $fieldName) {
			$ruleModel->$fieldName = $this->get($fieldName);
		}
		//Saving the Rule data
		$ruleModel->update();
		$this->set('ruleid', $ruleModel->ruleid);

		$actionString = $this->get('action');
		$newActionString = $this->get('newAction');
		if ($actionString != $newActionString) {
			$actionId = '';
			$actions = $this->getActions();
			if ($actions) {
				$actionModel = reset($actions);
				$actionId = $actionModel->actionid;
			}
			//Svaing the Action info
			// 以前は $actionModel->actionid を渡し、処理が無いときは未定義変数（null）だった。'' と null は updateAction() で同じに扱われる
			if ($newActionString !== null && !is_string($newActionString)) {
				// 画面からは処理名の文字列が送られる
				throw new Exception('Invalid action');
			}
			// null は str_replace() で空文字と同じに扱われていた
			$ruleModel->updateAction($actionId, str_replace('_', ',', $newActionString ?? ''));
		}
		return $ruleModel->ruleid;
	}

	//Static functions Started

	/**
	 * Function to get Clean instance
	 * @param int|string $scannerId
	 * @return Settings_MailConverter_RuleRecord_Model
	 */
	public static function getCleanInstance($scannerId) {
		$recordModel = new self();
		return $recordModel->set('scannerid', $scannerId);
	}

	/**
	 * Function to get Instance of this class using by record id
	 * @param mixed $recordId
	 * @return Settings_MailConverter_RuleRecord_Model|false
	 */
	public static function getInstanceById($recordId) {
		$db = PearDatabase::getInstance();
		$result = $db->pquery('SELECT * FROM vtiger_mailscanner_rules WHERE ruleid = ?', array($recordId));
		if ($db->num_rows($result)) {
			$rowData = $db->query_result_rowdata($result);
			if ($rowData === false) return false; // 件数がある結果なので起きない
			$recordModel = new self();
			$recordModel->setData($rowData);
			$actions = $recordModel->getActions();
			if ($actions === null) {
				// 処理が無いときは、以前も reset() で止まっていた
				throw new TypeError('reset(): Argument #1 ($array) must be of type array, null given');
			}
			$action = reset($actions);
			return $recordModel->set('action', str_replace(',', '_', (string) $action->actiontext)); // 読み込めなかった処理の false は空文字と同じに扱われていた
		}
		return false;
	}

	/**
	 * Function to get List of mail scanner rule records
	 * @param mixed $scannerId
	 * @return array<string, Settings_MailConverter_RuleRecord_Model> List of rule record models <Settings_MailConverter_RuleRecord_Model>
	 */
	public static function getAll($scannerId) {
		$db = PearDatabase::getInstance();
		$ruleModelsList = array();

		$result = $db->pquery("SELECT * FROM vtiger_mailscanner_rules WHERE scannerid = ? ORDER BY sequence", array($scannerId));
		$numOfRows = $db->num_rows($result);
		for($i=0; $i<$numOfRows; $i++) {
			$rowData = $db->query_result_rowdata($result,$i);
			if ($rowData === false) continue; // 件数の範囲内なので起きない
			$ruleModel = new self();
			$ruleModel->setData($rowData);
			$actions = $ruleModel->getActions();
			if ($actions === null) {
				// 処理が無いときは、以前も reset() で止まっていた
				throw new TypeError('reset(): Argument #1 ($array) must be of type array, null given');
			}
			$action = reset($actions);
			$ruleModel->set('action', str_replace(',', '_', (string) $action->actiontext)); // 読み込めなかった処理の false は空文字と同じに扱われていた
			$assignedTo = Settings_MailConverter_RuleRecord_Model::getAssignedTo($rowData['scannerid'], $rowData['ruleid']);
			$ruleModel->set('assigned_to', $assignedTo[1]);
			$ruleModelsList[$rowData['ruleid']] = $ruleModel;
		}
		return $ruleModelsList;
	}

	/**
	 * Function to get mail scanner rule record
	 * @param mixed $scannerId
	 * @param mixed $ruleId
	 * @return Settings_MailConverter_RuleRecord_Model|false
	 */
	public static function getRule($scannerId, $ruleId) {
		$db = PearDatabase::getInstance();

		$result = $db->pquery("SELECT * FROM vtiger_mailscanner_rules WHERE scannerid = ? AND ruleid = ?", array($scannerId, $ruleId));
		if ($db->num_rows($result)) {
			$rowData = $db->query_result_rowdata($result);
			if ($rowData === false) return false; // 件数がある結果なので起きない
			$ruleModel = new self();
			$ruleModel->setData($rowData);
			$assignedTo = Settings_MailConverter_RuleRecord_Model::getAssignedTo($scannerId, $ruleId);
			$ruleModel->set('assigned_to', $assignedTo[1]);
			$actions = $ruleModel->getActions();
			if ($actions === null) {
				// 処理が無いときは、以前も reset() で止まっていた
				throw new TypeError('reset(): Argument #1 ($array) must be of type array, null given');
			}
			$action = reset($actions);
			 return $ruleModel->set('action', str_replace(',', '_', (string) $action->actiontext)); // 読み込めなかった処理の false は空文字と同じに扱われていた
		}
		return false;
	}
	
	/**
	 * Function to get Default conditions
	 * @return list<string> List of default conditions
	 */
	public static function getDefaultConditions() {
		return array('Contains', 'Not Contains', 'Equals', 'Not Equals', 'Begins With', 'Ends With', 'Regex');
	}

	/**
	 * Function to get Default actions
	 * @return list<string> List of default actions
	 */
	public static function getDefaultActions() {
		return array('CREATE_HelpDesk_FROM', 'UPDATE_HelpDesk_SUBJECT', 'LINK_Contacts_FROM', 'LINK_Contacts_TO', 'LINK_Leads_FROM', 'LINK_Leads_TO', 'LINK_Accounts_FROM', 'LINK_Accounts_TO');
	}
	/**
	 * @return list<string>
	 */
	public static function getCustomActions()
    {
        $db = PearDatabase::getInstance();

        $result = $db->pquery("SELECT module_name,method_name FROM vtiger_mailscanner_entitymethod WHERE 1=1", array());
        $it = new SqlResultIterator($db, $result);
        $methodNames = array();
        foreach ($it as $row) {
            unset($method_name);
            // $row->method_name（__get()）と同じく get() で読む
            $method_name = $row->get('method_name');
            $module_name = $row->get('module_name');

            $methodNames[] = $method_name . "_" . $module_name . "_" . "FROM";
            $methodNames[] = $method_name . "_" . $module_name . "_" . "TO";
            $methodNames[] = $method_name . "_" . $module_name . "_" . "SUBJECT";

        }

        return $methodNames;
    }
	/**
	 * @param mixed $scannerId
	 * @param mixed $ruleId
	 * @return array{mixed, mixed} 担当者 ID と名前
	 */
	public static function getAssignedTo($scannerId, $ruleId) {
		$db = PearDatabase::getInstance();
		$result = $db->pquery("SELECT assigned_to FROM vtiger_mailscanner_rules WHERE scannerid = ? AND ruleid = ?", array($scannerId, $ruleId));
		$id = $db->query_result($result, 0, 'assigned_to');
		if (empty($id)) {
			global $current_user;
			$id = $current_user->id;
		}
		$assignedUserName = getUserFullName($id);
		if (empty($assignedUserName)) {
			$groupInfo = getGroupName($id);
			$assignedUserName = $groupInfo[0] ?? null; // 無いときは以前も警告を出して null だった
		}
		return array($id, $assignedUserName);
	}
}