<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

vimport('~~/modules/MailManager/runtime/Request.php');
vimport('modules/MailManager/MailManager.php');
//vimport('modules/MailManager/helpers/Utils.php');
//vimport('modules/MailManager/connectors/Connector.php');
vimport('modules/Settings/MailConverter/handlers/MailRecord.php');

abstract class MailManager_Abstract_View extends Vtiger_Index_View {

	/**
	 * @return array<int, array<string, mixed>>
	 */
	public function requiresPermission(\Vtiger_Request $request) {
		return array();
	}
    
    /**
     * @param bool $display
     * @return bool|null
     */
    public function preProcess (Vtiger_Request $request, $display = true) {
		if ($this->getOperationArg($request) === 'attachment_dld') {
			return true;
		} else {
			parent::preProcess($request, $display);
			return null;
		}
	}

	/**
	 * @return bool|null
	 */
	public function postProcess(Vtiger_Request $request) {
		if ($this->getOperationArg($request) === 'attachment_dld') {
			return true;
		} else {
			parent::postProcess($request);
			return null;
		}
	}

	/**
	 * Function which gets the template handler
	 * @global String $currentModule
	 * @return Vtiger_Viewer
	 */
	public function getViewer(Vtiger_Request $request) {
		$viewer = parent::getViewer($request);
		$viewer->assign('MAILBOX', $this->getMailboxModel());
		$viewer->assign('QUALIFIED_MODULE', $request->get('module'));
		return $viewer;
	}

	/**
	 * Function to extract operation argument from request.
	 * @param Vtiger_Request $request
	 * @return mixed
	 */
	public function getOperationArg(Vtiger_Request $request) {
		return $request->get('_operationarg');
	}

	/**
	 * Mail Manager Connector（下書きフォルダでは MailManager_Draft_Model）
	 * @var MailManager_Connector_Connector|MailManager_Draft_Model|false
	 */
	protected $mConnector = false;

	/**
	 * MailBox folder name（リクエストの値）
	 * @var mixed
	 */
	protected $mFolder = false;

	/**
	 * Connector to the IMAP server
	 * @var MailManager_Mailbox_Model|false
	 */
	protected $mMailboxModel = false;

	/**
	 * Returns the active Instance of Current Users MailBox
	 * @return MailManager_Mailbox_Model
	 */
	protected function getMailboxModel() {
		if ($this->mMailboxModel === false) {
			$this->mMailboxModel = MailManager_Mailbox_Model::activeInstance();
		}
		return $this->mMailboxModel;
	}

	/**
	 * Checks if the current users has provided Mail Server details
	 * @return bool
	 */
	protected function hasMailboxModel() {
		$model = $this->getMailboxModel();
		return $model->exists();
	}

	/**
	 * Returns a Connector to either MailBox or Internal Drafts
	 * @param mixed $folder - Name of the folder
	 * @return ($folder is '__vt_drafts' ? MailManager_Draft_Model : MailManager_Connector_Connector)
	 */
	protected function getConnector($folder='') {
		if (!$this->mConnector || ($this->mFolder != $folder)) {
			if($folder == "__vt_drafts") {
				// 以前は new MailManager_Draft_View() の connectorWithModel() で作っていた（新しいインスタンスでは必ず下の値になる）
				$this->mConnector = MailManager_Draft_Model::getInstance();
			} else {
				if ($this->mConnector instanceof MailManager_Connector_Connector) {
					$this->mConnector->close();
				} elseif ($this->mConnector) {
					// 下書きの Connector には close() が無く、以前もここで止まっていた
					throw new Error('Call to undefined method MailManager_Draft_Model::close()');
				}

				$model = $this->getMailboxModel();
				if ($folder !== null && !is_scalar($folder)) {
					// 画面からはフォルダ名の文字列が送られる
					throw new Exception('Invalid folder');
				}
				// sprintf() の %s に渡しており、文字列にしても同じ値になる
				$this->mConnector = MailManager_Connector_Connector::connectorWithModel($model, (string) $folder);
			}
			$this->mFolder = $folder;
		}
		return $this->mConnector;
	}

	/**
	 * Function that closes connection to IMAP server
	 * @return void
	 */
	public function closeConnector() {
		if ($this->mConnector instanceof MailManager_Connector_Connector) {
			$this->mConnector->close();
			$this->mConnector = false;
		} elseif ($this->mConnector) {
			// 下書きの Connector には close() が無く、以前もここで止まっていた
			throw new Error('Call to undefined method MailManager_Draft_Model::close()');
		}
	}

	/**
	 * メールサーバーへの Connector を返す
	 * 下書きフォルダ（MailManager_Draft_Model）にはメールサーバー用のメソッドが無く、以前も呼び出した時点で止まっていた
	 * @param mixed $folder - Name of the folder（リクエストの値）
	 * @return MailManager_Connector_Connector
	 */
	protected function getMailServerConnector($folder='') {
		$connector = $this->getConnector($folder);
		if (!($connector instanceof MailManager_Connector_Connector)) {
			throw new Error('Call to undefined method MailManager_Draft_Model on mail server operation');
		}
		return $connector;
	}
}
?>