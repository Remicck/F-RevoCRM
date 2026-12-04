<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

/**
 * @phpstan-type EmailAttachment array{attachment: string, fileid: string|null, storedname: string, path: string|null, filenamewithpath: string, size: int|string|false, type: string|null, cid?: string|null, name?: string|null, docid?: string|null}
 */
class Emails_Record_Model extends Vtiger_Record_Model {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var string|null */
	public $trackURL;

	/**
	 * Function to get the Detail View url for the record
	 * @param int|string|bool $parentId
	 * @return string - Record Detail View Url
	 */
	public function getDetailViewUrl($parentId = false) {
		if(!$parentId) {
			/** @var string $parentIdValue */
			$parentIdValue = $this->get('parent_id');
			$parentIdList = array_filter(explode('|', $parentIdValue));
			list($parentId, $status) = explode('@', (string) reset($parentIdList));
		}
		return 'Javascript:Vtiger_Index_Js.showEmailPreview("'.$this->getId().'","'.$parentId.'")';
	}

	/**
	 * Function to save an Email
	 * @return void
	 */
	public function save() {
		//Opensource fix for MailManager data mail attachment
		if($this->get('email_flag')!='MailManager'){
			$this->set('date_start', date('Y-m-d'));
			$this->set('time_start', date('H:i'));
		}
		$this->set('activitytype', 'Emails');

		//$currentUserModel = Users_Record_Model::getCurrentUserModel();
		//$this->set('assigned_user_id', $currentUserModel->getId());
		$this->getModule()->saveRecord($this);
		$documentIds = $this->get('documentids');
		if (!empty ($documentIds)) {
			$this->deleteDocumentLink();
			$this->saveDocumentDetails();
		}
	}

	/**
	 * Function sends mail
	 * @param bool $addToQueue
	 * @return bool|string
	 */
	public function send($addToQueue = false) {
		$currentUserModel = Users_Record_Model::getCurrentUserModel();
		/** @var string $rootDirectory */
		$rootDirectory = vglobal('root_directory');

		$mailer = Emails_Mailer_Model::getInstance();
		$mailer->IsHTML(true);

		$fromEmail = $this->getFromEmailAddress();
		$replyTo = $this->getReplyToEmail();
		$userName = $currentUserModel->getName();

		// To eliminate the empty value of an array
		/** @var array<int|string, array<int|string, string>> $toEmailInfoValue */
		$toEmailInfoValue = $this->get('toemailinfo');
		$toEmailInfo = array_filter($toEmailInfoValue);
		$emailsInfo = array();
		// 下の送信処理では、このループの最後のキーを $id として使っている（宛先の情報が無いときは未定義（null）のままだった）
		$id = null;
		foreach ($toEmailInfo as $id => $emails) {
			foreach($emails as $key => $value){
				array_push($emailsInfo, $value);
			}
		}

        $allEligibleEmails = array();
		/** @var array<int|string, array<int|string, string>> $toEmailInfo */
		$toEmailInfo = array_map("unserialize", array_unique(array_map("serialize", array_map("array_unique", $toEmailInfo))));
		/** @var string $savedToId */
		$savedToId = $this->get('saved_toid');
		$toFieldData = array_diff(explode(',', $savedToId), $emailsInfo);
		$toEmailsData = array();
		$i = 1;
		foreach ($toFieldData as $value) {
			$toEmailInfo['to'.$i++] = array($value);
		}
		$attachments = $this->getAttachmentDetails();
		$status = false;
		$logo = false;

		// Merge Users module merge tags based on current user.
		/** @var string $rawDescription */
		$rawDescription = $this->get('description');
		/** @var string $rawSubject */
		$rawSubject = $this->get('subject');
		/** @var int|string $currentUserId ログイン中（または処理を実行中）のユーザーなので ID がある */
		$currentUserId = $currentUserModel->getId();
		$mergedDescription = getMergedDescription($rawDescription, $currentUserId, 'Users');
		$mergedSubject = getMergedDescription($rawSubject,$currentUserId, 'Users');
        $selectedIds = array();
        
        // push all emails to one single array
		foreach($toEmailInfo as $selectedId => $selectedEmails) {
            
            // Pushing all ids to one single array
            if($selectedId){
                array_push($selectedIds,$selectedId);
            }
            
            // For selectedEmails check and push to emails array
            foreach($selectedEmails as $selectedEmail){
                $emails=array();
                if(trim($selectedEmail)){
                    array_push($emails, $selectedEmail);
                }
      //      }
      //  }
        
			$inReplyToMessageId = ''; 
			$generatedMessageId = '';
			$mailer->reinitialize();
			$mailer->ConfigSenderInfo($fromEmail, $userName, $replyTo);
			$old_mod_strings = vglobal('mod_strings');
			$description = $rawDescription;
			$subject = $rawSubject;
			$parentModule = $this->getEntityType($id);
			// $id が無い（null）ときは getEntityType() が空文字を返すので、$id !== null は常に成り立つ
			if ($parentModule && $id !== null) {
				$currentLanguage = Vtiger_Language_Handler::getLanguage();
				$moduleLanguageStrings = Vtiger_Language_Handler::getModuleStringsFromFile($currentLanguage,$parentModule);
				vglobal('mod_strings', $moduleLanguageStrings['languageStrings']);
				$mergedDescriptionWithHyperLinkConversion = $this->replaceBrowserMergeTagWithValue($mergedDescription,$parentModule,$id); 
				if ($parentModule != 'Users') {
					//Retrieve MessageID from Mailroom table only if module is not users 
					$inReplyToMessageId = $mailer->retrieveMessageIdFromMailroom($id); 

					$generatedMessageId = $mailer->generateMessageID();
					//If there is no reference id exist in crm. 
					//Generate messageId for sending email and attach to mailer header
					if(empty($inReplyToMessageId)){
						$inReplyToMessageId = $generatedMessageId;
					}
					// Apply merge for non-Users module merge tags.
					$description = getMergedDescription($mergedDescriptionWithHyperLinkConversion, $selectedId, $parentModule);
					$subject = getMergedDescription($mergedSubject, $selectedId, $parentModule);
				} else {
					// Re-merge the description for user tags based on actual user.
					$description = getMergedDescription($mergedDescriptionWithHyperLinkConversion, $id, 'Users');
					$subject = getMergedDescription($mergedSubject, $id, 'Users');
					vglobal('mod_strings', $old_mod_strings);
				}
			}

			//If variable is not empty then add custom header 
			if(!empty($inReplyToMessageId)){ 
				$mailer->AddCustomHeader("In-Reply-To", $inReplyToMessageId); 
			} 

			if(!empty($generatedMessageId)){
				$mailer->MessageID = $generatedMessageId;
			}

			if (strpos($description, '$logo$')) {
				$description = str_replace('$logo$',"<img src='cid:companyLogo' />", $description);
				$logo = true;
			}

            // Adding all recipients in mail
            foreach($emails as $email) {
                array_push($allEligibleEmails,$email);
                $mailer->AddAddress($email);
            }
            $mailer->Body = $description;
            if ($parentModule && $id !== null) { // $id !== null は上と同じく常に成り立つ
                $mailer->Body = $this->convertUrlsToTrackUrls($mailer->Body, $id);;
                $mailer->Body .= $this->getTrackImageDetails($id, $this->isEmailTrackEnabled());
            }
            //Checking whether user requested to add signature or not
            // テキスト版にも同じ署名を付けるため、付ける署名を $signature に持っておく
            $signature = '';
            if($this->get('signature') == 'Yes'){
                /** @var string|null $userSignature */
                $userSignature = $currentUserModel->get('signature');
                $mailer->Signature = $userSignature;
                $signature = $mailer->Signature;
                if($signature != '') {
                    $mailer->Body.= '<br><br>'.decode_html($signature);
                }
            }
            $mailer->Subject = decode_html(strip_tags($subject));

            $plainBody = self::buildPlainTextBody($description, $signature);
            $plainBody = $this->convertUrlsToTrackUrls($plainBody, $id,'plain');
            $mailer->AltBody = $plainBody;
     //       $mailer->AddAddress($email);

            //Adding attachments to mail
            foreach($attachments as $attachment) {
                $fileNameWithPath = $rootDirectory.$attachment['filenamewithpath'];
                if(is_file($fileNameWithPath)) {
                    $mailer->AddAttachment($fileNameWithPath, $attachment['attachment']);
                }
            }
            if ($logo) {
                $companyDetails = Vtiger_CompanyDetails_Model::getInstanceById();
                $companyLogoDetails = $companyDetails->getLogo();
                //While sending email template and which has '$logo$' then it should replace with company logo
                /** @var string $companyLogoPath */
                $companyLogoPath = $companyLogoDetails->get('imagepath');
                $mailer->AddEmbeddedImage($companyLogoPath, 'companyLogo', 'attachment', 'base64', 'image/jpg');
            }

            /** @var string|null $ccMail */
            $ccMail = $this->get('ccmail');
            /** @var string|null $bccMail */
            $bccMail = $this->get('bccmail');
            $ccs = array_filter(explode(',',(string) $ccMail));
            $bccs = array_filter(explode(',',(string) $bccMail));

            if(!empty($ccs)) {
                foreach($ccs as $cc) {
                    array_push($allEligibleEmails,$cc);
                    $mailer->AddCC($cc);
                }
            }
            if(!empty($bccs)) {
                foreach($bccs as $bcc) {
                    array_push($allEligibleEmails,$bcc);
                    $mailer->AddBCC($bcc);
                }
            }
			// to convert external css to inline css
			$mailer->Body = Emails_Mailer_Model::convertCssToInline($mailer->Body);	
			//To convert image url to valid
			$mailer->Body = Emails_Mailer_Model::makeImageURLValid($mailer->Body);
			if ($addToQueue) {
				$status = $mailer->Send(false, $this->get('parent_id'));
			} else {
				$status = $mailer->Send(true);
			}
			if(!$status) {
				$status = $mailer->getError();
				//If mailer error, then update emailflag as saved
				if($status){
					$this->updateEmailFlag();
				}
			} else {
				//If mail sending is success store message Id for given crmId
				if($generatedMessageId && $id){
					$mailer->updateMessageIdByCrmId($generatedMessageId,$id);
				}

				/** @var string $mailString */
				$mailString=$mailer->getMailString();
				$mailBoxModel = MailManager_Mailbox_Model::activeInstance();
				$folderName = $mailBoxModel->folder();
				if(!empty($folderName) && !empty($mailString)) {
					$connector = MailManager_Connector_Connector::connectorWithModel($mailBoxModel, '');
					$message = str_replace("\n", "\r\n", $mailString);
					if (function_exists('mb_convert_encoding')) {
						$folderName = mb_convert_encoding($folderName, "UTF7-IMAP", "UTF-8");
					}
					if ($connector->mBox === false || $connector->mBox === null) {
						// 接続できなかったときは、以前も imap_append() で止まっていた
						throw new TypeError('imap_append(): Argument #1 ($imap) must be of type IMAP\\Connection, ' . get_debug_type($connector->mBox) . ' given');
					}
					imap_append($connector->mBox, $connector->mBoxUrl.$folderName, $message, "\\Seen");
				}
			}
		}
	}
		return $status;
	}

	/**
	 * メールのテキスト版 (AltBody) の本文を、HTML 版の本文と署名から組み立てる
	 * @param string $description - HTML 版の本文
	 * @param string|null $signature - 付ける署名。付けないときは空文字
	 * @return string - テキスト版の本文 (UTF-8)
	 */
	public static function buildPlainTextBody($description, $signature) {
		$plainBody = decode_emptyspace_html($description);
		// 署名は HTML 版と同じく decode_html してから付ける
		if ($signature != '') {
			$plainBody .= "\n\n".decode_html($signature);
		}
		$plainBody = preg_replace(array("/<p>/i","/<br>/i","/<br \/>/i"),array("\n","\n","\n"),$plainBody);
		// 本文は UTF-8 のまま扱う (ISO-8859-1 からの変換や ASCII 変換をすると日本語が文字化けする)
		// strip_tags を先にするのは、デコードで出てくる "<" ">" をタグとして消さないため
		return html_entity_decode(strip_tags((string) $plainBody), ENT_QUOTES, 'UTF-8');
	}

	/**
	 * Returns the From Email address that will be used for the sent mails
	 * @return string - from email address
	 */
	public static function getFromEmailAddress() {
		$db = PearDatabase::getInstance();
		$currentUserModel = Users_Record_Model::getCurrentUserModel();

		$fromEmail = false;
		$result = $db->pquery('SELECT from_email_field FROM vtiger_systems WHERE server_type=?', array('email'));
		if ($db->num_rows($result)) {
			$fromEmail = decode_html($db->query_result($result, 0, 'from_email_field'));
		}
		if (empty($fromEmail)) {
			/** @var string $fromEmail */
			$fromEmail = $currentUserModel->get('email1');
		}
		return $fromEmail;
	}

	/**
	 * Function returns the attachment details for a email
	 * @return array<int, EmailAttachment> List of attachments
	 */
	function getAttachmentDetails() {
		$db = PearDatabase::getInstance();

		$attachmentRes = $db->pquery("SELECT * FROM vtiger_attachments
						INNER JOIN vtiger_seattachmentsrel ON vtiger_attachments.attachmentsid = vtiger_seattachmentsrel.attachmentsid
						WHERE vtiger_seattachmentsrel.crmid = ?", array($this->getId()));
		$numOfRows = $db->num_rows($attachmentRes);
		$attachmentsList = array();
		if($numOfRows) {
			for($i=0; $i<$numOfRows; $i++) {
                                $attachmentId = $db->query_result($attachmentRes, $i, 'attachmentsid');
                                $rawFileName = $db->query_result($attachmentRes, $i, 'name');
                                $storedName = $db->query_result($attachmentRes, $i, 'storedname');
                                $path = $db->query_result($attachmentRes, $i, 'path');
                                if($storedName) { 
                                    $filename = $storedName;
                                } else {
                                    $filename = $rawFileName;
                                }
                                $attachmentsList[$i]['attachment'] = decode_html($rawFileName);
                                $attachmentsList[$i]['fileid'] = $attachmentId;
                                $attachmentsList[$i]['storedname'] = decode_html($storedName);
				$attachmentsList[$i]['path'] = $path;
                                $saved_filename = $attachmentId."_".$filename;
                                $filenamewithpath = $path.$saved_filename;
                                $filesize = filesize($filenamewithpath);
                                $attachmentsList[$i]['filenamewithpath'] = $filenamewithpath;
				$attachmentsList[$i]['size'] = $filesize;
				$attachmentsList[$i]['type'] = $db->query_result($attachmentRes, $i, 'type');
				$attachmentsList[$i]['cid'] = $db->query_result($attachmentRes, $i, 'cid');
			}
		}

		$documentsList = $this->getRelatedDocuments();

		//Attachments are getting duplicated when forwarding a mail in Mail Manager.
		if($documentsList) {
			foreach ($documentsList as $document) {
				$flag = false;
				foreach ($attachmentsList as $attachment) {
					if($attachment['fileid'] == $document['fileid']) {
						$flag = true;
						break;
					}
				}
				if(!$flag) $attachmentsList[] = $document;
			}
		}

		return $attachmentsList;
	}

	/**
	 * Function returns the document details for a email
	 * @return array<int, EmailAttachment> List of Documents
	 */
	public function getRelatedDocuments() {
		$db = PearDatabase::getInstance();

		$documentRes = $db->pquery("SELECT * FROM vtiger_senotesrel
						INNER JOIN vtiger_crmentity ON vtiger_senotesrel.notesid = vtiger_crmentity.crmid AND vtiger_senotesrel.crmid = ?
						INNER JOIN vtiger_notes ON vtiger_notes.notesid = vtiger_senotesrel.notesid
						INNER JOIN vtiger_seattachmentsrel ON vtiger_seattachmentsrel.crmid = vtiger_notes.notesid
						INNER JOIN vtiger_attachments ON vtiger_attachments.attachmentsid = vtiger_seattachmentsrel.attachmentsid
						WHERE vtiger_crmentity.deleted = 0", array($this->getId()));
		$numOfRows = $db->num_rows($documentRes);

		$documentsList = array();
		if($numOfRows) {
			for($i=0; $i<$numOfRows; $i++) {
				$documentsList[$i]['name'] = $db->query_result($documentRes, $i, 'filename');
				$filesize = (int) $db->query_result($documentRes, $i, 'filesize');
				$documentsList[$i]['size'] = $this->getFormattedFileSize($filesize);
				$documentsList[$i]['docid'] = $db->query_result($documentRes, $i, 'notesid');
				$documentsList[$i]['path'] = $db->query_result($documentRes, $i, 'path');
				$documentsList[$i]['fileid'] = $db->query_result($documentRes, $i, 'attachmentsid');
				$documentsList[$i]['attachment'] = decode_html($db->query_result($documentRes, $i, 'name'));
                $documentsList[$i]['storedname'] = decode_html($db->query_result($documentRes, $i, 'storedname'));
				$documentsList[$i]['type'] = $db->query_result($documentRes, $i, 'type');
				$documentsList[$i]['filenamewithpath'] = $documentsList[$i]['path'].$documentsList[$i]['fileid'].'_'.$documentsList[$i]['storedname'];
			}
		}
		return $documentsList;
	}

	/**
	 * Function to get File size
	 * @param int $filesize
	 * @return int|string filesize
	 */
	public function getFormattedFileSize($filesize) {
		if($filesize < 1024) {
			$filesize = sprintf("%0.2f",round($filesize, 2)).'B';
		} else if($filesize > 1024 && $filesize < 1048576) {
			$filesize = sprintf("%0.2f",round($filesize/1024, 2)).'KB';
		} else if($filesize > 1048576) {
			$filesize = sprintf("%0.2f",round($filesize/(1024*1024), 2)).'MB';
		}
		return $filesize;
	}

	/**
	 * Function to save details of document and email
	 * @return void
	 */
	public function saveDocumentDetails() {
		$db = PearDatabase::getInstance();
		$record = $this->getId();

		/** @var array<int, int|string> $documentIdList */
		$documentIdList = $this->get('documentids');
		$documentIds = array_unique($documentIdList);

		$count = php7_count($documentIds);
		for ($i=0; $i<$count; $i++) {
			$db->pquery("INSERT INTO vtiger_senotesrel(crmid, notesid) VALUES(?, ?)", array($record, $documentIds[$i]));
		}
	}

	/**
	 * Function which will remove all the exising document links with email
	 * @param array<int, int|string|null> $idList - array of ids
	 * @return void
	 */
	public function deleteDocumentLink($idList = array()){
		$db = PearDatabase::getInstance();
		$query = 'DELETE FROM vtiger_senotesrel where crmid=?';
		$params = array($this->getId());
		if(php7_count($idList) > 0) {
			$query .= 'AND notesid IN ('.generateQuestionMarks($idList).')';
			$params = array_merge($params,$idList);
		}
		$db->pquery($query,$params);
	}

	/**
	 * Function which will delete the existing attachments for the emails
	 * @param array<int|string, array<string, mixed>> $emailAttachmentDetails - array of value which will be having fileid key as attachement id which need to be deleted
	 * @return void
	 */
	public function deleteAttachment($emailAttachmentDetails = array()) {
		$db = PearDatabase::getInstance();

		if(php7_count($emailAttachmentDetails) <= 0) {
			return;
		}
		$attachmentIdList = array();
		foreach($emailAttachmentDetails as $index => $attachInfo){
			$attachmentIdList[] = $attachInfo['fileid'];
		}

		$db->pquery('UPDATE vtiger_crmentity SET deleted=0 WHERE crmid IN('.generateQuestionMarks($attachmentIdList).')',$attachmentIdList);
		$db->pquery('DELETE FROM vtiger_attachments WHERE attachmentsid IN('.generateQuestionMarks($attachmentIdList).')',$attachmentIdList);
		$db->pquery('DELETE FROM vtiger_seattachmentsrel WHERE crmid=? and attachmentsid IN('.generateQuestionMarks($attachmentIdList).')',
				array_merge(array($this->getId()),$attachmentIdList));

	}

	/**
	 * Function to check the total size of files is morethan max upload size or not
	 * @param array<int, int|string>|string|false|null $documentIds
	 * @return bool true/false
	 */
	public function checkUploadSize($documentIds = false) {
		$totalFileSize = 0;
		if (!empty ($_FILES)) {
			foreach ($_FILES as $fileDetails) {
				/** @var array{size: int} $fileDetails */
				$totalFileSize = $totalFileSize + (int) $fileDetails['size'];
			}
		}
		if (!empty ($documentIds)) {
			$count = php7_count($documentIds);
			for ($i=0; $i<$count; $i++) {
				try {
					$documentRecordModel = Vtiger_Record_Model::getInstanceById($documentIds[$i], 'Documents');
					/** @var int|string|null $documentFileSize */
					$documentFileSize = $documentRecordModel->get('filesize');
					$totalFileSize = $totalFileSize + (int) $documentFileSize;
				} catch(Exception $ex) {
					continue;
				}
			}
		}
		$uploadLimit = Vtiger_Util_Helper::getMaxUploadSizeInBytes();
		if ($totalFileSize > $uploadLimit) {
			return false;
		}
		return true;
	}

	/**
	 * Function to get Track image details
	 * @param int|string $crmId
	 * @param bool $emailTrack true/false
	 * @return string|null
	 */
	public function getTrackImageDetails($crmId, $emailTrack = true) {
		// return open tracking shorturl only if email tracking is enabled in configuration editor
		if($emailTrack){
			$emailId = $this->getId();
			$imageDetails = Vtiger_Functions::getTrackImageContent($emailId, $crmId);
			return $imageDetails;
		} else {
			return null;
		}
	}


	/**
	 * Function check email track enabled or not
	 * @return bool true/false
	 */
	public function isEmailTrackEnabled() {
		$emailTracking = vglobal("email_tracking");
		if($emailTracking == 'Yes'){
			return true;
		} else {
			return false;
		}
	}

	/**
	 * Function to update Email track(opens) details.
	 * @param int|string $parentId
	 * @return void
	 */
	public function updateTrackDetails($parentId) {
		$db = PearDatabase::getInstance();
		$recordId = $this->getId();

		$db->pquery("INSERT INTO vtiger_email_access(crmid, mailid, accessdate, accesstime) VALUES(?, ?, ?, ?)", array($parentId, $recordId, date('Y-m-d'), date('Y-m-d H:i:s')));

		$result = $db->pquery("SELECT 1 FROM vtiger_email_track WHERE crmid = ? AND mailid = ?", array($parentId, $recordId));
		if ($db->num_rows($result)>0) {
			$db->pquery("UPDATE vtiger_email_track SET access_count = access_count+1 WHERE crmid = ? AND mailid = ?", array($parentId, $recordId));
		} else {
			$db->pquery("INSERT INTO vtiger_email_track(crmid, mailid, access_count) values(?, ?, ?)", array($parentId, $recordId, 1));
		}
	}

	/**
	 * Function to set Access count value by default as 0
	 * @return void
	 */
	public function setAccessCountValue() {
		$record = $this->getId();
		$moduleName = $this->getModuleName();

		/** @var Emails $focus */
		$focus = new $moduleName();
		$focus->setEmailAccessCountValue($record);
	}

	/**
	 * @param int|string $parentId
	 * @return string|null
	 */
	public function getClickCountValue($parentId){
		$db = PearDatabase::getInstance();

		$result = $db->pquery("SELECT click_count FROM vtiger_email_track WHERE crmid = ? AND mailid = ?", array($parentId, $this->getId()));
		return $db->query_result($result, 0, 'click_count');
	}

	/**
	 * Function to get Access count value
	 * @param string $parentId
	 * @return string|null
	 */
	public function getAccessCountValue($parentId) {
		$db = PearDatabase::getInstance();

		$result = $db->pquery("SELECT access_count FROM vtiger_email_track WHERE crmid = ? AND mailid = ?", array($parentId, $this->getId()));
		return $db->query_result($result, 0, 'access_count');
	}

	/**
	 * @param int|string|array<int, int|string> $emailIds
	 * @param int|string $parentId
	 * @return array<int|string, array{access_count: string|null, click_count: string|null}>
	 */
	public static function getTrackingInfo($emailIds,$parentId) {
		if(!is_array($emailIds)) {
			$emailIds = array($emailIds);
		}
		$trackingInfo = array();

		if(empty($emailIds)) {
			return $trackingInfo;
		}
		$db = PearDatabase::getInstance();

		$sql = 'SELECT mailid, access_count,click_count FROM vtiger_email_track WHERE crmid = ? AND mailid IN('.generateQuestionMarks($emailIds).')';
		$result = $db->pquery($sql, array($parentId, $emailIds));
		$numRows = $db->num_rows($result);
		if($numRows > 0) {
			for($i=0;$i<$numRows;$i++){
				/** @var array<int|string, string|null> $row 行は num_rows の範囲内 */
				$row = $db->query_result_rowdata($result,$i);
				$trackingInfo[$row['mailid']] = array('access_count' => $row['access_count'],'click_count' => $row['click_count']);
			}
		}
		return $trackingInfo;
	}

	/**
	 * @return mixed email_flag の値（DB に行が無いときは false）
	 */
	public function getEmailFlag() {
		if(!array_key_exists('email_flag', $this->getData())) {
			$db = PearDatabase::getInstance();
			$result = $db->pquery("SELECT email_flag FROM vtiger_emaildetails WHERE emailid = ?", array($this->getId()));
			if($db->num_rows($result) > 0) {
				$this->set('email_flag', $db->query_result($result, 0, 'email_flag'));
			} else {
				return false;
			}
		}
		return $this->get('email_flag');
	}

	/**
	 * @param int|string|null $id 無いときは空文字を返す
	 * @return string|null
	 */
	function getEntityType($id) {
		$db = PearDatabase::getInstance();
		/** @var Emails_Module_Model $moduleModel */
		$moduleModel = $this->getModule();
		$emailRelatedModules = $moduleModel->getEmailRelatedModules();
		$relatedModule = '';
		if (!empty($id)) {
			$sql = "SELECT setype FROM vtiger_crmentity WHERE crmid=?";
			$result = $db->pquery($sql, array($id));
			$relatedModule = $db->query_result($result, 0, "setype");

			if(!in_array($relatedModule, $emailRelatedModules)){
				$sql = 'SELECT id FROM vtiger_users WHERE id=?';
				$result = $db->pquery($sql, array($id));
				if($db->num_rows($result) > 0){
					$relatedModule = 'Users';
				}
			}
		}
		return $relatedModule;
	}

	/**
	 * Function stores emailid,parentmodule and generates shorturl 
	 * @param string $parentModule 
	 * @return string 
	 */
	public function getTrackingShortUrl($parentModule) {
		$options = array(
			'handler_path' => 'modules/Emails/handlers/ViewInBrowser.php',
			'handler_class' => 'Emails_ViewInBrowser_Handler',
			'handler_function' => "viewInBrowser",
			'handler_data' => array(
				'emailId' => $this->getId(),
				'parentModule' => $parentModule
			)
		);
		$trackURL = Vtiger_ShortURL_Helper::generateURL($options);
		return $trackURL;
	}

	/**
	 * Function to replace browser merge tag with value 
	 * @param string $mergedDescription 
	 * @param string $parentModule 
	 * @param int|string $recipientId 
	 * @return string 
	 */
	public function replaceBrowserMergeTagWithValue($mergedDescription, $parentModule, $recipientId) {
		global $application_unique_key;
		if (!$this->trackURL) {
			$this->trackURL = $this->getTrackingShortUrl($parentModule);
		}
		$receiverId = $parentModule[0] . $recipientId;
		$urlParameters = http_build_query(array('rid' => $receiverId, 'applicationKey' => $application_unique_key));
		$rlock = $this->generateSecureKey($urlParameters);
		$URL = $this->trackURL . "&$urlParameters" . "&rv=$rlock";
		return str_replace(EmailTemplates_Module_Model::$BROWSER_MERGE_TAG, $URL, $mergedDescription);
	}

	/**
	 * @param string $urlParameters
	 * @return string
	 */
	public function generateSecureKey($urlParameters) {
		return md5($urlParameters);
	}

	/**
	 * Functiont to track clicks
	 * @param int|string $parentId
	 * @return void
	 */
	public function trackClicks($parentId) {
		$db = PearDatabase::getInstance();
		$recordId = $this->getId();
		$currentDateTime = date('Y-m-d H:i:s');
		
		$db->pquery("INSERT INTO vtiger_email_access(crmid, mailid, accessdate, accesstime) VALUES(?, ?, ?, ?)", array($parentId, $recordId, date('Y-m-d'),$currentDateTime ));

		$result = $db->pquery("SELECT access_count,click_count FROM vtiger_email_track WHERE crmid = ? AND mailid = ?", array($parentId, $recordId));
		$accessCount = $db->query_result($result,0,'access_count');
		if ($db->num_rows($result)>0) {
			$updatedAccessCount = $accessCount;
			
			//If click is unique (i.e first click on mail), then also increase open count to 1
			if($accessCount == 0)
				$updatedAccessCount = (int) $accessCount+1;
			
			$db->pquery("UPDATE vtiger_email_track SET click_count = click_count+1,access_count=? WHERE crmid = ? AND mailid = ?", array($updatedAccessCount, $parentId, $recordId));
		} else {
			$db->pquery("INSERT INTO vtiger_email_track(crmid, mailid, access_count,click_count) values(?, ?, ?,?)", array($parentId, $recordId, 1,1));
		}
	}

	/**
	 * Function to get Sender Name for the email
	 * @param string|false $relatedModule
	 * @param int|string|false $relatedRecordId
	 * @return mixed Sender Name or Email（設定値 HELPDESK_SUPPORT_NAME・送信元アドレス・宛先の名前。メールが無いときは false）
	 */
	public function getSenderName($relatedModule = false, $relatedRecordId = false) {
			$db = PearDatabase::getInstance();
			$result = $db->pquery("SELECT from_email,idlists FROM vtiger_emaildetails WHERE emailid = ?", array($this->getId()));
		if ($db->num_rows($result) > 0) {
				$fromEmail = $db->query_result($result, 0, 'from_email');
				$supportEmail = vglobal('HELPDESK_SUPPORT_EMAIL_ID');
				$supportName = vglobal('HELPDESK_SUPPORT_NAME');
				if ($fromEmail == $supportEmail && !empty($supportName)) {
					return $supportName;
				}
				/** @var Emails_Module_Model $moduleModel */
				$moduleModel = $this->getModule();
				$emails = $moduleModel->searchEmails((string) $fromEmail);
				if ($emails) {
					if (!empty($emails[$relatedModule][$relatedRecordId])) {
						return $emails[$relatedModule][$relatedRecordId][0]['name'];
					}

					if (!empty($emails['Users'])) {
						$emailInfo = array_values($emails['Users']);
					} else {
						$emailsInfo = array_values($emails);
						$emailInfo = array_values($emailsInfo[0]);
					}
					return $emailInfo[0][0]['name'];
				}
				return $fromEmail;
			} else {
				return false;
			}
	}

	/**
	 * @param string $content
	 * @param int|string|null $crmid 送信先が無いとき（send() の宛先の情報が無いとき）は null
	 * @param string $type
	 * @return string
	 */
	public function convertUrlsToTrackUrls($content, $crmid, $type = 'html') {
		if ($this->isEmailTrackEnabled()) {
			$extractedUrls = Vtiger_Functions::getUrlsFromHtml($content);

			foreach ($extractedUrls as $sourceUrl => $value) {
				$trackingUrl = $this->getTrackUrlForClicks($crmid, $sourceUrl);
				$content = $this->replaceLinkWithShortUrl($content, $trackingUrl, $sourceUrl, $type);
			}
		}
		return $content;
	}

	/**
	 * @param string $content
	 * @param string $toReplace
	 * @param string $search
	 * @param string $type
	 * @return string
	 */
	public function replaceLinkWithShortUrl($content, $toReplace, $search, $type) {
		if ($type == 'html') {
			$search = '"' . $search . '"';
			$toReplace = '"' . $toReplace . '"';
		}
		$pos = strpos($content, $search);

		if ($pos != false) {
			$replacedContent = substr_replace($content, $toReplace, $pos) . substr($content, $pos + strlen($search));
			return $replacedContent;
		}

		return $content;
	}

	/**
	 * @param int|string|null $parentId
	 * @param string|false $redirectUrl
	 * @param string|false $linkName
	 * @return string
	 */
	public function getTrackUrlForClicks($parentId, $redirectUrl = false, $linkName = false) {
                $params = array();
                $recordId = $this->getId();
		if($redirectUrl) $params['redirectUrl'] = $redirectUrl;
                if($linkName) $params['linkName'] = $linkName;
                $params['record'] = $recordId;
                $params['parentId'] = $parentId;
                $params['method'] = 'click';
                return Vtiger_Functions::generateTrackingURL($params);
	}

	/**
	 * Function to save email lookup value for searching
	 * @param int|string $fieldId
	 * @param array<int|string, mixed> $values
	 * @return void
	 */
	function recieveEmailLookup($fieldId, $values) {
		$db = PearDatabase::getInstance();
		$params = array($values['crmid'], $values['setype'], $values[$fieldId], $fieldId);

		$db->pquery('INSERT INTO vtiger_emailslookup
					(crmid, setype, value, fieldid) 
					VALUES(?,?,?,?) 
					ON DUPLICATE KEY 
					UPDATE value=VALUES(value)', $params);
	}

	 /**
	 * Function to delete email lookup value for searching
	 * @param mixed $crmid
	 * @param mixed $fieldid
	 * @return void
	 */
	function deleteEmailLookup($crmid, $fieldid = false) {
		$db = PearDatabase::getInstance();
		if ($fieldid) {
			$params = array($crmid, $fieldid);
			$db->pquery('DELETE FROM vtiger_emailslookup WHERE crmid=? AND fieldid=?', $params);
		} else {
			$params = array($crmid);
			$db->pquery('DELETE FROM vtiger_emailslookup WHERE crmid=?', $params);
		}
	}

	 /**
	 * Function to update Email flag if SMTP fails
	 * @return void
	 */
	public function updateEmailFlag() {
		$db = PearDatabase::getInstance();
		$query = 'UPDATE vtiger_emaildetails SET email_flag="SAVED" WHERE emailid=?';
		$db->pquery($query, array($this->get('id')));
	}

	/**
	 * @param int|string $id
	 * @return void
	 */
	function replaceMergeTags($id) {
		$currentUserModel = Users_Record_Model::getCurrentUserModel();
		$entityType = $this->getEntityType($id);

		/** @var string $rawDescription */
		$rawDescription = $this->get('description');
		/** @var string $rawSubject */
		$rawSubject = $this->get('subject');
		/** @var int|string $currentUserId ログイン中（または処理を実行中）のユーザーなので ID がある */
		$currentUserId = $currentUserModel->getId();
		$description = getMergedDescription($rawDescription, $currentUserId, 'Users');
		$subject = getMergedDescription($rawSubject, $currentUserId, 'Users');

		// モジュールが分からないときは、元のコードと同じく getMergedDescription() の中（VtigerWebserviceObject::fromName()）と同じ例外で止める
		if ($entityType === null) {
			throw new WebServiceException(WebServiceErrorCode::$ACCESSDENIED, "Permission to perform the operation is denied for name : ");
		}
		$description = getMergedDescription($description, $id, $entityType);
		$subject = getMergedDescription($subject, $id, $entityType);

		if (strpos($description, '$logo$')) {
			$description = str_replace('$logo$', "<img src='cid:logo' />", $description);
		}

		$this->set('description', $description);
		$this->set('subject', strip_tags($subject));
	}

	/**
	 * @return string
	 */
	function getReplyToEmail() {
		$db = PearDatabase::getInstance();
		$defaultReplyTo = vglobal('default_reply_to');
		$currentUserModel = Users_Record_Model::getCurrentUserModel();
		/** @var string $replyTo */
		$replyTo = $currentUserModel->get('email1');

		if ($defaultReplyTo == 'outgoing_server_from_email') {
			$result = $db->pquery('SELECT from_email_field FROM vtiger_systems WHERE server_type=?', array('email'));
			if ($db->num_rows($result)) {
				$fromEmail = decode_html($db->query_result($result, 0, 'from_email_field'));
			}
			if (!empty($fromEmail)) {
				$replyTo = $fromEmail;
			}
		} else if ($defaultReplyTo == 'hepldesk_support_email') {
			/** @var string $helpDeskEmail */
			$helpDeskEmail = vglobal('HELPDESK_SUPPORT_EMAIL_ID');
			if (!empty($helpDeskEmail)) {
				$replyTo = $helpDeskEmail;
			}
		}

		return $replyTo;
	}
        
        
        /**
	 * Function to check if email is opened within 1 hour.
	 * @param int|string $parentId Parent record id
	 * @return bool Returns TRUE if opened within 1 hr else FALSE.
	 */
	function isEmailOpenedRecently($parentId) {
		$db = PearDatabase::getInstance();
		$lastOpenTime = date('Y-m-d H:i:s', (int) strtotime("-1 hours"));
		
		$result = $db->pquery("SELECT 1 FROM vtiger_email_access WHERE crmid = ? AND mailid = ? AND accesstime > ?", array($parentId, $this->getId(), $lastOpenTime));
		if($db->num_rows($result)) {
			return true;
		}
		return false;
	}
}