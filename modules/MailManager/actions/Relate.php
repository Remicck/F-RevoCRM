<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

require_once 'modules/Settings/MailConverter/handlers/MailScannerAction.php';
require_once 'modules/Settings/MailConverter/handlers/MailAttachmentMIME.php';
require_once 'modules/MailManager/MailManager.php';

class MailManager_Relate_Action extends Vtiger_MailScannerAction {

	/**
	 * 親クラス（Vtiger_MailScannerAction）のコンストラクタは呼ばない
	 */
	public function __construct() {
	}

	/**
	 * Create new Email record (and link to given record) including attachments
	 * @global Users $current_user
	 * @global PearDataBase $db
	 * @param  MailManager_Message_Model|null $mailrecord フォルダの指定が無いときの MailManager_Relation_View からは null
	 * @param string|null $module
	 * @param CRMEntity $linkfocus
	 * @return int|string|false|null
	 */
	public function __CreateNewEmail($mailrecord, $module, $linkfocus) {
		/** @var string $site_URL config.inc.php の文字列 */
		$site_URL = vglobal('site_URL');
		$currentUserModel = Users_Record_Model::getCurrentUserModel();
		$handler = vtws_getModuleHandlerFromName('Emails', $currentUserModel);
		$meta = $handler->getMeta();
		if ($meta->hasWriteAccess() != true) {
			return false;
		}
		if ($mailrecord === null) {
			// メールが無いときは、以前も下の getBodyHTML() を呼んだ時点で止まっていた
			throw new Error('Call to a member function getBodyHTML() on null');
		}
		$mailBoxModel = MailManager_Mailbox_Model::activeInstance();
		$username = $mailBoxModel->username();
		$recordModel = Vtiger_Record_Model::getCleanInstance('Emails');
		$recordModel->set('subject', $mailrecord->_subject);

		if(!empty($module)) $recordModel->set('parent_type', $module);
		if(!empty($linkfocus->id)) $recordModel->set('parent_id', "$linkfocus->id@-1|");

		//To display inline image in body of email when we go to detail view of email from email related tab of related record.
		$body = $mailrecord->getBodyHTML();
		$inlineAttachments = $mailrecord->inlineAttachments();
		if (is_array($inlineAttachments)) {
			foreach ($inlineAttachments as $index => $att) {
				$cid = $att['cid'];
				$attch_name = Vtiger_MailRecord::__mime_decode((string) $att['filename']);
				$id = $mailrecord->muid();
				$src = $site_URL . "/index.php?module=MailManager&view=Index&_operation=mail&_operationarg=attachment_dld&_muid=$id&_atname=" . urlencode($attch_name);
				$body = preg_replace('/cid:' . $cid . '/', $src, (string) $body);
				$inline_cid[$attch_name] = $cid;
			}
		}
		$recordModel->set('description', $body);
		$recordModel->set('assigned_user_id', $currentUserModel->get('id'));
		// 開いたメールの _date は udate（数値、または DB に保存した数字の文字列）
		$recordModel->set('date_start', date('Y-m-d', (int) $mailrecord->_date));
        $recordModel->set('time_start', date('H:i',(int) $mailrecord->_date));
		$recordModel->set('email_flag', 'MailManager');

		$from = $mailrecord->_from[0];
		// 開いたメールでは配列。文字列を implode() に渡すと TypeError になっていた
		$to = is_array($mailrecord->_to) ? implode(',', $mailrecord->_to) : $mailrecord->_to;
		$cc = (!empty($mailrecord->_cc))? implode(',', $mailrecord->_cc) : '';
		$bcc= (!empty($mailrecord->_bcc))? implode(',', $mailrecord->_bcc) : '';
		
		//emails field were restructured and to,bcc and cc field are JSON arrays
		$recordModel->set('from_email', $from);
		$recordModel->set('saved_toid', $to);
		$recordModel->set('ccmail', $cc);
		$recordModel->set('bccmail', $bcc);
		$recordModel->set('mailboxemail', $username);
		$recordModel->save();

		// TODO: Handle attachments of the mail (inline/file)
		$this->__SaveAttachements($mailrecord, 'Emails', $recordModel);

		return $recordModel->getId();
	}

	/**
	 * Save attachments from the email and add it to the module record.
	 * @global PearDataBase $db
	 * @global String $root_directory
	 * @param MailManager_Message_Model $mailrecord
	 * @param String $basemodule
	 * @param Vtiger_Record_Model $recordModel
	 * @return void
	 */
	public function __SaveAttachements($mailrecord, $basemodule, $recordModel) {
		$db = PearDatabase::getInstance();

		// If there is no attachments return
		if(!$mailrecord->_attachments) return;

		$userid = $recordModel->get('assigned_user_id');
		$recordId = $recordModel->getId();
		$setype = "$basemodule Attachment";

		$date_var = $db->formatDate(date('YmdHis'), true);

		foreach($mailrecord->_attachments as $attachmentData) {
			$filename = $attachmentData['filename'];
			$filecontent = $attachmentData['data'];
			
			if(empty($filecontent)) continue;

			$attachid = $db->getUniqueId('vtiger_crmentity');
			$description = $filename;
			$usetime = $db->formatDate($date_var, true);

			$db->pquery("INSERT INTO vtiger_crmentity(crmid, smcreatorid, smownerid,
				modifiedby, setype, description, createdtime, modifiedtime, presence, deleted)
				VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
					Array($attachid, $userid, $userid, $userid, $setype, $description, $usetime, $usetime, 1, 0));

			$issaved = $this->__SaveAttachmentFile($attachid, $filename, $filecontent);

			if($issaved) {
				// To compute file size & type
				$attachRes = $db->pquery("SELECT * FROM vtiger_attachments WHERE attachmentsid = ?", array($attachid));
				if($db->num_rows($attachRes)) {
					$filePath = $db->query_result($attachRes, 0, 'path');
					/** @var string $root_directory config.inc.php の文字列 */
					$root_directory = vglobal('root_directory');
					$completeFilePath = $root_directory.$filePath. $attachid.'_'. $filename;
					if(file_exists($completeFilePath)) {
						$fileSize = filesize($completeFilePath);
						$mimetype = MailAttachmentMIME::detect($completeFilePath);
					}
				}

				// Link file attached to emails also, for it to appear on email's page
				if(!empty($recordId) && !empty($attachid)) {
					$this->relateAttachment($recordId, $attachid);
				}
			}
		}
	}

	/**
	 *
	 * @global Users $current_user
	 * @param MailManager_Message_Model|null $mailrecord フォルダの指定が無いときの MailManager_Relation_View からは null
	 * @param int|string $linkto
	 * @return array{record: int|string|null, module: string|null, label: string|null, detailviewlink: string}
	 */
	public static function associate($mailrecord, $linkto) {
		$instance = new self();

		$modulename = getSalesEntityType($linkto);
		if ($modulename === null) {
			// レコードが無いときは、以前も CRMEntity::getInstance() で止まっていた
			throw new Exception('Record not found: ' . $linkto);
		}
		$linkfocus = CRMEntity::getInstance($modulename);
		$linkfocus->retrieve_entity_info($linkto, $modulename);
		$linkfocus->id = $linkto;

		$emailid = $instance->__CreateNewEmail($mailrecord, $modulename, $linkfocus);

		// メールが無いときは __CreateNewEmail() で止まるか、Emails の書き込み権限が無く false が返る
		if (!empty($emailid) && $mailrecord !== null) {
			MailManager::updateMailAssociation($mailrecord->uniqueid(), $emailid, $linkfocus->id);
			// To add entry in ModTracker for email relation
			relateEntities($linkfocus, $modulename, $linkto, 'Emails', $emailid);
		}

		$name = getEntityName($modulename, $linkto);
		$detailInformation =  self::buildDetailViewLink($modulename, $linkfocus->id, $name[$linkto]);
		return $detailInformation;
	}

	/**
	 * Returns the information about the Parent
	 * @param string|null $module
	 * @param int|string|null $record
	 * @param string|null $label
	 * @return array{record: int|string|null, module: string|null, label: string|null, detailviewlink: string}
	 */
	public static function buildDetailViewLink($module, $record, $label) {
		$detailViewLink = sprintf("<a target='_blank' href='index.php?module=%s&view=Detail&record=%s'>%s</a>",
				$module, $record, textlength_check((string) $label));
		return array('record'=>$record, 'module'=>$module, 'label'=>$label, 'detailviewlink'=> $detailViewLink);
	}

	/**
	 * Returns the related entity for a Mail
	 * @global PearDataBase $db
	 * @param string $mailuid - Mail Number
	 * @return array{record: int|string|null, module: string|null, label: string|null, detailviewlink: string}|false|null
	 */
	public static function associatedLink($mailuid) {
		$info = MailManager::lookupMailAssociation($mailuid);
		if ($info) {
			return self::getSalesEntityInfo($info['crmid']);
		}
		return false;
	}

	/**
	 * Returns the information about the Parent
	 * @global PearDataBase $db
	 * @param int|string|null $crmid
	 * @return array{record: int|string|null, module: string|null, label: string|null, detailviewlink: string}|null
	 */
	public static function getSalesEntityInfo($crmid) {
		if ($crmid === null) {
			// crmid が NULL の行は無いので、問い合わせても見つからない
			return null;
		}
		$db = PearDatabase::getInstance();
		$result = $db->pquery("SELECT setype FROM vtiger_crmentity WHERE crmid=? AND deleted=0", array($crmid));
		if ($db->num_rows($result)) {
			// setype は NOT NULL の列
			$modulename = (string) $db->query_result($result, 0, 'setype');
			$recordlabels = getEntityName($modulename, array($crmid));
			return self::buildDetailViewLink($modulename, $crmid, $recordlabels[$crmid]);
		}
		return null;
	}

	/**
	 *
	 * @global PearDataBase $db
	 * @param mixed $modulewsid
	 * @return mixed
	 */
	public static function ws_modulename($modulewsid) {
		$db = PearDatabase::getInstance();
		$result = $db->pquery("SELECT name FROM vtiger_ws_entity WHERE id=?", array($modulewsid));
		if ($db->num_rows($result)) return $db->query_result($result, 0, 'name');
		return false;
	}

	/**
	 * Related an attachment to a Email record
	 * @global PearDataBase $db
	 * @param int|string $crmId
	 * @param int $attachId
	 * @return void
	 */
	public function relateAttachment($crmId, $attachId) {
		$db = PearDatabase::getInstance();
		$db->pquery("INSERT INTO vtiger_seattachmentsrel(crmid, attachmentsid) VALUES(?,?)",
				array($crmId, $attachId));
	}

}
?>