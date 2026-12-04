<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

vimport('~~/modules/Settings/MailConverter/handlers/MailRecord.php');

class MailManager_Message_Model extends Vtiger_MailRecord  {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var list<array{cid: string, filename: string|null, data?: string|false|null}>|null */
	public $_inline_attachments;

	/**
	 * 添付ファイル。親クラスではファイル名 => 内容だが、このクラスではファイル情報の配列
	 * @var array<int, array{filename: string|null, data: string|false|null, size?: string, path?: string, attachid?: string|null}>|false
	 */
	var $_attachments = false;

	/**
	 * Sets the Imap connection
	 * @var IMAP\Connection|null
	 */
	protected $mBox;

	/**
	 * Marks the mail Read/UnRead
	 * @var bool
	 */
	protected $mRead = false;

	/**
	 * Sets the Mail Message Number
	 * @var int|null
	 */
	protected $mMsgNo;

	/**
	 * Sets the Mail Unique Number（imap_uid() の値、または DB に保存した値）
	 * @var int|string|false|null
	 */
	protected $mUid;

	/**
	 * Constructor which gets the Mail details from the server
	 * @param IMAP\Connection|false $mBox - Mail Box Connection string
	 * @param int|string|false $msgno - Mail Message Number
	 * @param bool $fetchbody - Used to save the mail information to DB
	 * @param string $folder
	 */
	public function __construct($mBox=false, $msgno=false, $fetchbody=false, $folder = '') {
		if ($mBox && $msgno) {

			$this->mBox = $mBox;
			$this->mMsgNo = intval($msgno); // msgNo() で数値として足して返すだけなので、ここで数値にしても同じ
			$loaded = false;

			// Unique ID based on sequence number
			$this->mUid = imap_uid($mBox, (int) $msgno);
			if ($fetchbody) {
				// Lookup if there was previous cached message
				$loaded = $this->readFromDB($this->mUid, $folder);
			}
			if (!$loaded) {
				parent::__construct($mBox, $msgno, $fetchbody);
				if ($fetchbody) {
					// Save for further use
					$loaded = $this->saveToDB($this->mUid, $folder);
				}
			}
			if ($loaded) {
				$this->setRead(true);
				$this->setMsgNo(intval($msgno));
			}
		}
	}

	/**
	 * Gets the Mail Body and Attachments
	 * @param IMAP\Connection $imap - Mail Box connection string
	 * @param int|string $messageid - Mail Number
	 * @param stdClass $p
	 * @param int|string $partno
	 * @return void
	 */
	// Modified: http://in2.php.net/manual/en/function.imap-fetchstructure.php#85685
	public function __getpart($imap, $messageid, $p, $partno) {
		// $partno = '1', '2', '2.1', '2.1.3', etc if multipart, 0 if not multipart

		$data = null; // 大きすぎる部品では取得せず、未定義（null）のままだった
		if($partno) {
			$maxDownLoadLimit = MailManager_Config_Model::get('MAXDOWNLOADLIMIT');
			if($p->bytes < $maxDownLoadLimit) {
				$data = imap_fetchbody($imap,(int) $messageid,(string) $partno, FT_PEEK);  // multipart
			}
		} else {
			$data = imap_body($imap,(int) $messageid, FT_PEEK); //not multipart
		}
		// Any part may be encoded, even plain text messages, so check everything.
    	if ($p->encoding==4) $data = quoted_printable_decode((string) $data);
		elseif ($p->encoding==3) $data = base64_decode((string) $data);
		// no need to decode 7-bit, 8-bit, or binary

    	// PARAMETERS
	    // get all parameters, like charset, filenames of attachments, etc.
    	$params = array();
	    if ($p->parameters) {
			foreach ($p->parameters as $x) $params[ strtolower( $x->attribute ) ] = $x->value;
		}
	    if ($p->dparameters) {
			foreach ($p->dparameters as $x) $params[ strtolower( $x->attribute ) ] = $x->value;
		}

		// ATTACHMENT
    	// Any part with a filename is an attachment,
	    // so an attached text file (type 0) is not mistaken as the message.
    	if (($params['filename'] || $params['name']) && strtolower($p->disposition) == "attachment") {
        	// filename may be given as 'Filename' or 'Name' or both
	        $filename = ($params['filename'])? $params['filename'] : $params['name'];
			// filename may be encoded, so see imap_mime_header_decode()
			if(!$this->_attachments) $this->_attachments = Array();
			$this->_attachments[] = array('filename' => @self::__mime_decode($filename), 'data' => $data); //For Fixing issue when two files have same name
	    } elseif($p->ifdisposition && strtolower($p->disposition) == "inline" && $p->bytes > 0 &&
                $p->subtype != 'PLAIN' && $p->subtype != 'HTML' && $p->ifid && !empty($p->id)) {
			$filename = ($params['filename'])? $params['filename'] : $params['name'];
			$id = substr($p->id, 1,strlen($p->id)-2);
			//if there is no file name, setting id as file name for inline images
			if(empty($filename)) {
				$filename = $id;
			}
			$this->_inline_attachments[] = array('cid'=>$id, 'filename'=>@self::__mime_decode($filename), 'data' => $data);
		} elseif(($params['filename'] || $params['name']) && $p->bytes > 0) {
			$filename = ($params['filename'])? $params['filename'] : $params['name'];
			if(!$this->_attachments) $this->_attachments = Array(); // false に [] で追加していた（結果は同じ）
			$this->_attachments[] = array('filename' => @self::__mime_decode($filename), 'data' => $data);
		}
	    // TEXT
    	elseif ($p->type==0 && $data) {
    		$this->_charset = $params['charset'];  // assume all parts are same charset
    		$data = self::__convert_encoding($data, 'UTF-8', $this->_charset);

        	// Messages may be split in different parts because of inline attachments,
	        // so append parts together with blank row.
    	    if (strtolower($p->subtype)=='plain') $this->_plainmessage .= trim((string) $data) ."\n\n";
	        else $this->_htmlmessage .= $data ."<br><br>";
		}

	    // EMBEDDED MESSAGE
    	// Many bounce notifications embed the original message as type 2,
	    // but AOL uses type 1 (multipart), which is not handled here.
    	// There are no PHP functions to parse embedded messages,
	    // so this just appends the raw source to the main message.
    	elseif ($p->type==2 && $data) {
			$this->_plainmessage .= trim($data) ."\n\n";
	    }

    	// SUBPART RECURSION
	    if ($p->parts) {
        	foreach ($p->parts as $partno0=>$p2)
            	$this->__getpart($imap,$messageid,$p2,$partno.'.'.($partno0+1));  // 1.2, 1.2.1, etc.
    	}
	}

	/**
	 * Clears the cache data
	 * @global PearDataBase Instance $db
	 * @global Users Instance $currentUserModel
	 * @param int $waybacktime
	 * @return void
	 */
	public static function pruneOlderInDB($waybacktime) {
		$db = PearDatabase::getInstance();
		$currentUserModel = Users_Record_Model::getCurrentUserModel();

		//remove the saved attachments
		self::removeSavedAttachmentFiles($waybacktime);

		$db->pquery("DELETE FROM vtiger_mailmanager_mailrecord
		WHERE userid=? AND lastsavedtime < ?", array($currentUserModel->getId(), $waybacktime));
		$db->pquery("DELETE FROM vtiger_mailmanager_mailattachments
		WHERE userid=? AND lastsavedtime < ?", array($currentUserModel->getId(), $waybacktime));
	}

	/**
	 * Used to remove the saved attachments
	 * @global Users Instance $currentUserModel
	 * @global PearDataBase Instance $db
	 * @param int $waybacktime - timestamp
	 * @return void
	 */
	public static function removeSavedAttachmentFiles($waybacktime) {
		$db = PearDatabase::getInstance();
		$currentUserModel = Users_Record_Model::getCurrentUserModel();

		$mailManagerAttachments = $db->pquery("SELECT attachid, aname, path FROM vtiger_mailmanager_mailattachments
			WHERE userid=? AND lastsavedtime < ?", array($currentUserModel->getId(), $waybacktime));

		for($i=0; $i<$db->num_rows($mailManagerAttachments); $i++) {
			$atResultRow = $db->raw_query_result_rowdata($mailManagerAttachments, $i);
			if ($atResultRow === false) continue; // 件数の範囲内なので起きない

			$db->pquery("UPDATE vtiger_crmentity set deleted = 1 WHERE crmid = ?", array($atResultRow['attachid']));

			$filepath = $atResultRow['path'] ."/". $atResultRow['attachid'] ."_". $atResultRow['aname'];
			if(file_exists($filepath)) {
				unlink($filepath);
			}
		}
	}

	/**
	 * Reads the Mail information from the Database
	 * @global PearDataBase Instance $db
	 * @global User Instance $currentUserModel
	 * @param int|string|false|null $uid
	 * @param string|false $folder
	 * @return bool
	 */

	public function readFromDB($uid, $folder = false) {
		$db = PearDatabase::getInstance();
		$currentUserModel = Users_Record_Model::getCurrentUserModel();
		$query = "SELECT * FROM vtiger_mailmanager_mailrecord WHERE userid=? AND muid=?";
		$params = array($currentUserModel->getId(), $uid);
		if($folder) {
			$query .= " AND mfolder = ?";
			array_push($params, $folder);
		}
		$result = $db->pquery($query, $params);
		if ($db->num_rows($result)) {
			$resultrow = $db->fetch_array($result);
			// 行が無いとき（false / null）は各値が null になっていた。空の配列でも同じく null になる
			if (!is_array($resultrow)) $resultrow = array();
			// decode_html() は null を '' と同じに扱う
			$this->mUid  = decode_html((string) $resultrow['muid']);

			// saveToDB() で Zend_Json::encode() した値
			/** @var list<string>|string $from */
			$from = Zend_Json::decode(decode_html((string) $resultrow['mfrom']));
			/** @var list<string>|string $to */
			$to = Zend_Json::decode(decode_html((string) $resultrow['mto']));
			/** @var list<string> $cc */
			$cc = Zend_Json::decode(decode_html((string) $resultrow['mcc']));
			/** @var list<string> $bcc */
			$bcc = Zend_Json::decode(decode_html((string) $resultrow['mbcc']));
			$this->_from = $from;
			$this->_to   = $to;
			$this->_cc   = $cc;
			$this->_bcc  = $bcc;

			$this->_date	= decode_html((string) $resultrow['mdate']);
			$subject = str_replace("_"," ",decode_html((string) $resultrow['msubject']));
			$this->_subject = @self::__mime_decode($subject);
			$this->_body    = decode_html((string) $resultrow['mbody']);
			$this->_charset = decode_html((string) $resultrow['mcharset']);

			$this->_isbodyhtml   = intval($resultrow['misbodyhtml'])? true : false;
			$this->_plainmessage = intval($resultrow['mplainmessage'])? true:false;
			$this->_htmlmessage  = intval($resultrow['mhtmlmessage'])? true :false;
			$this->_uniqueid     = decode_html((string) $resultrow['muniqueid']);
			$this->_bodyparsed   = intval($resultrow['mbodyparsed'])? true : false;

			return true;
		}
		return false;
	}

	/**
	 * Loads the Saved Attachments from the DB
	 * @global PearDataBase Instance$db
	 * @global Users Instance $currentUserModel
	 * @global Array $upload_badext - List of bad extensions
	 * @param bool $withContent - Used to load the Attachments with/withoud content
	 * @param string|false $aName - Attachment Name
	 * @param int|string|false $aId - Attachment Id (to eliminate friction with same Attachment Name)
	 * @return void
	 */
	protected function loadAttachmentsFromDB($withContent, $aName=false, $aId=false) {
		$db = PearDatabase::getInstance();
		$currentUserModel = Users_Record_Model::getCurrentUserModel();

		if (empty($this->_attachments)) {
			$this->_attachments = array();

			$params = array($currentUserModel->getId(), $this->muid());

			$filteredColumns = "aname, attachid, path, cid";

			$whereClause = "";
			if ($aName) { $whereClause .= " AND aname=?"; $params[] = $aName; }
			if ($aId)   { $whereClause .= " AND attachid=?"; $params[] = $aId; }

			$atResult = $db->pquery("SELECT {$filteredColumns} FROM vtiger_mailmanager_mailattachments
						WHERE userid=? AND muid=? $whereClause", $params);

			if ($db->num_rows($atResult)) {
				/** @var array<string> $upload_badext config.inc.php で配列として定義している */
				$upload_badext = vglobal('upload_badext');
				for($atIndex = 0; $atIndex < $db->num_rows($atResult); ++$atIndex) {
					$atResultRow = $db->raw_query_result_rowdata($atResult, $atIndex);
					if ($atResultRow === false) continue; // 件数の範囲内なので起きない
					$fileContent = null; // ファイルが無いときは未定義（null）のままだった
					if($withContent) {
						$binFile = sanitizeUploadFileName((string) $atResultRow['aname'], $upload_badext);
						$saved_filename = $atResultRow['path'] . $atResultRow['attachid']. '_' .$binFile;
						if(file_exists($saved_filename)) {
							$fp = @fopen($saved_filename, "r");
							$savedFileSize = @filesize($saved_filename);
							// 開けない・空のファイルは、以前も fread() で止まっていた
							if ($fp === false) {
								throw new TypeError('fread(): Argument #1 ($stream) must be of type resource, false given');
							}
							if ($savedFileSize === false || $savedFileSize < 1) {
								throw new ValueError('fread(): Argument #2 ($length) must be greater than 0');
							}
							$fileContent = @fread($fp, $savedFileSize);
						}
					}
					if(!empty($atResultRow['cid'])) {
						$this->_inline_attachments[] = array('filename'=>$atResultRow['aname'], 'cid'=>$atResultRow['cid']);
					}
					$filePath = $atResultRow['path'].$atResultRow['attachid'].'_'.sanitizeUploadFileName((string) $atResultRow['aname'], $upload_badext);
					$fileSize = $this->convertFileSize(filesize($filePath));
					$data = ($withContent? $fileContent: false);
					$this->_attachments[] = array('filename'=>$atResultRow['aname'], 'data' => $data, 'size' => $fileSize, 'path' => $filePath, 'attachid' => $atResultRow['attachid']);
					unset($fileContent); // Clear immediately
				}

				if ($atResult instanceof ADORecordSet) $atResult->free(); // 件数がある結果なので ADORecordSet（false・空の結果ではない）
				unset($atResult); // Indicate cleanup
			}
		}
	}

	/**
	 * Save the Mail information to DB
	 * @global PearDataBase Instance $db
	 * @global Users Instance $currentUserModel
	 * @param int|string|false|null $uid - Mail Unique Number
	 * @param string $folder
	 * @return bool
	 */
	protected function saveToDB($uid, $folder = '') {
		$db = PearDatabase::getInstance();
		$currentUserModel = Users_Record_Model::getCurrentUserModel();

		$savedtime = strtotime("now");

		$params = array($currentUserModel->getId());
		$params[] = $uid;
		$params[] = Zend_Json::encode($this->_from);
		$params[] = Zend_Json::encode($this->_to);
		$params[] = Zend_Json::encode($this->_cc);
		$params[] = Zend_Json::encode($this->_bcc);
		$params[] = $this->_date;
		$params[] = $this->_subject;
		$params[] = $this->_body;
		$params[] = $this->_charset;
		$params[] = $this->_isbodyhtml;
		$params[] = $this->_plainmessage;
		$params[] = $this->_htmlmessage;
		$params[] = $this->_uniqueid;
		$params[] = $this->_bodyparsed;
		$params[] = $savedtime;
		$params[] = $folder;

		$db->pquery("INSERT INTO vtiger_mailmanager_mailrecord (userid, muid, mfrom, mto, mcc, mbcc,
				mdate, msubject, mbody, mcharset, misbodyhtml, mplainmessage, mhtmlmessage, muniqueid,
				mbodyparsed, lastsavedtime, mfolder) VALUES (".generateQuestionMarks($params).")", $params);

		// Take care of attachments...
		if (!empty($this->_attachments)) {
			foreach($this->_attachments as $index => $aValue) {
				
				// __SaveAttachmentFile() は必ず空でない配列を返す（以前の is_array() && !empty() の確認は常に真だった）
				$attachInfo = $this->__SaveAttachmentFile($aValue['filename'], $aValue['data']);
				
				$db->pquery("INSERT INTO vtiger_mailmanager_mailattachments
				(userid, muid, attachid, aname, path, lastsavedtime) VALUES (?, ?, ?, ?, ?, ?)",
				array($currentUserModel->getId(), $uid, $attachInfo['attachid'], $attachInfo['name'], $attachInfo['path'], $savedtime));
				
				unset($this->_attachments[$index]);					// This is needed first when we save attachment with invalid file extension,
				$this->_attachments[] = array('filename' => $attachInfo['name'], 'data' => $aValue['data']); // so the file name has to renamed.
			}
		}

		if(is_array($this->_inline_attachments))
		foreach($this->_inline_attachments as $index => $info) {
			// __SaveAttachmentFile() は必ず空でない配列を返す（以前の is_array() && !empty() の確認は常に真だった）
			$attachInfo = $this->__SaveAttachmentFile($info['filename'], $info['data'] ?? null);
			$db->pquery("INSERT INTO vtiger_mailmanager_mailattachments
			(userid, muid, attachid, aname, path, lastsavedtime, cid) VALUES (?, ?, ?, ?, ?, ?, ?)",
			array($currentUserModel->getId(), $uid, $attachInfo['attachid'], @self::__mime_decode($attachInfo['name']), $attachInfo['path'], $savedtime, $info['cid']));
			
			if(!$this->_attachments) $this->_attachments = Array(); // false に [] で追加していた（結果は同じ）
			$this->_attachments[] = array('filename' => @self::__mime_decode((string) $info['filename']), 'data' => $info['data'] ?? null); // so the file name has to renamed.
		}

		return true;
	}

	/**
	 * Save the Mail Attachments to DB
	 * @global PearDataBase Instance $db
	 * @global Users Instance $currentUserModel
	 * @global Array $upload_badext
	 * @param string|null $filename - name of the file
	 * @param string|false|null $filecontent Text
	 * @return array{attachid: int|false, path: string, name: string, type: mixed, size: int|false} with attachment information
	 */
	public function __SaveAttachmentFile($filename, $filecontent) {
		require_once 'modules/Settings/MailConverter/handlers/MailAttachmentMIME.php';

		$db = PearDatabase::getInstance();
		$currentUserModel = Users_Record_Model::getCurrentUserModel();

		$filename = imap_utf8((string) $filename);
		$dirname = decideFilePath();
		$usetime = $db->formatDate(date('Y-m-d H:i:s'), true);
		/** @var array<string> $upload_badext config.inc.php で配列として定義している */
		$upload_badext = vglobal('upload_badext');
		$binFile = sanitizeUploadFileName($filename, $upload_badext);

		$attachid = $db->getUniqueId('vtiger_crmentity');
		$saveasfile = "$dirname/$attachid". "_" .$binFile;

		$fh = fopen($saveasfile, 'wb');
		if ($fh === false) {
			// 開けないときは、以前も fwrite() で止まっていた
			throw new TypeError('fwrite(): Argument #1 ($stream) must be of type resource, false given');
		}
		fwrite($fh, (string) $filecontent);
		fclose($fh);

		$mimetype = MailAttachmentMIME::detect($saveasfile);

		$db->pquery("INSERT INTO vtiger_crmentity(crmid, smcreatorid, smownerid,
				modifiedby, setype, description, createdtime, modifiedtime, presence, deleted)
				VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
				Array($attachid, $currentUserModel->getId(), $currentUserModel->getId(), $currentUserModel->getId(), "MailManager Attachment", $binFile, $usetime, $usetime, 1, 0));

		$db->pquery("INSERT INTO vtiger_attachments SET attachmentsid=?, name=?, description=?, type=?, path=?",
			Array($attachid, $binFile, $binFile, $mimetype, $dirname));

		$attachInfo = array('attachid'=>$attachid, 'path'=>$dirname, 'name'=>$binFile, 'type'=>$mimetype, 'size'=>filesize($saveasfile));

		return $attachInfo;
	}

	/**
	 * Gets the Mail Attachments
	 * @param bool $withContent
	 * @param string|false $aName
	 * @param int|string|false $aId
	 * @return array<int, array{filename: string|null, data: string|false|null, size?: string, path?: string, attachid?: string|null}>|false List of Attachments
	 */
	public function attachments($withContent=true, $aName=false, $aId=false) {
		$this->loadAttachmentsFromDB($withContent, $aName, $aId);
		return $this->_attachments;
	}

	/**
	 * @return list<array{cid: string, filename: string|null, data?: string|false|null}>|null
	 */
	public function inlineAttachments() {
		return $this->_inline_attachments;
	}

	/**
	 * Gets the Mail Subject
	 * @param bool $safehtml
	 * @return String
	 */
	public function subject($safehtml=true) {
		$mailSubject = str_replace("_", " ", $this->_subject);
		if ($safehtml==true) {
			return MailManager_Utils_Helper::safe_html_string($mailSubject);
		}
		return $mailSubject;
	}

	/**
	 * Sets the Mail Subject
	 * @param String $subject
	 * @return void
	 */
	public function setSubject($subject) {
		$mailSubject = str_replace("_", " ", $subject);
		$this->_subject = @self::__mime_decode($mailSubject);
	}

	/**
	 * Gets the Mail Body
	 * @param bool $safehtml
	 * @return string|null
	 */
	public function body($safehtml=true) {
		return $this->getBodyHTML($safehtml);
	}

	/**
	 * Gets the Mail Body
	 * @param bool $safehtml
	 * @return string|null
	 */
	public function getBodyHTML($safehtml=true) {
		$bodyhtml = parent::getBodyHTML();
		if ($safehtml) {
			$bodyhtml = MailManager_Utils_Helper::safe_html_string($bodyhtml);
		}
		return $bodyhtml;
	}

	/**
	 * Gets the Mail From
	 * @param int $maxlen
	 * @return list<string>|string
	 */
	public function from($maxlen = 0) {
		$fromString = $this->_from;
		// 配列（ヘッダーから読んだとき）を mb_strlen() に渡すと TypeError になっていた
		if ($maxlen && is_string($fromString) && mb_strlen($fromString, 'UTF-8') > $maxlen) {
			$fromString = mb_substr($fromString, 0, $maxlen-3, 'UTF-8').'...';
		}
		return $fromString;
	}

	/**
	 * Sets the Mail From Email Address
	 * @param string $from Email
	 * @return void
	 */
	public function setFrom($from) {
		$mailFrom = str_replace("_", " ", $from);
		$this->_from = @self::__mime_decode($mailFrom);
	}
	
	/**
	 * Sets the Mail To Email Address
	 * @param string $to Email
	 * @return void
	 */
	public function setTo($to) {
		$mailTo = str_replace("_", " ", $to);
		$this->_to = @self::__mime_decode($mailTo);
	}

	/**
	 * Gets the Mail To Email Addresses
	 * @param int $maxlen
	 * @return list<string>|string Email(s)
	 */
	public function to($maxlen = 0) {
		$toString =  $this->_to;
		// 配列（ヘッダーから読んだとき）を mb_strlen() に渡すと TypeError になっていた
		if ($maxlen && is_string($toString) && mb_strlen($toString, 'UTF-8') > $maxlen) {
			$toString = mb_substr($toString, 0, $maxlen-3, 'UTF-8').'...';
		}
		return $toString;
	}

	/**
	 * Gets the Mail CC Email Addresses
	 * @return list<string> Email(s)
	 */
	public function cc() {
		return $this->_cc;
	}

	/**
	 * Gets the Mail BCC Email Addresses
	 * @return list<string> Email(s)
	 */
	public function bcc() {
		return $this->_bcc;
	}

	/**
	 * Gets the Mail Unique Identifier
	 * @return string|false
	 */
	public function uniqueid() {
		return $this->_uniqueid;
	}

	/**
	 * Gets the Mail Unique Number
	 * @return int|string|false|null
	 */
	public function muid() {
		// unique message sequence id = imap_uid($msgno)
		return $this->mUid;
	}

	/**
	 * Gets the Mail Date
	 * @param bool $format
	 * @return string
	 */
	public function date($format = false) {
		$date = $this->_date;
		if ($date) {
			if ($format) {
				$dateTimeFormat = Vtiger_Util_Helper::convertDateTimeIntoUsersDisplayFormat(date('Y-m-d H:i:s', (int) strtotime((string) $date)));
				list($date, $time, $AMorPM) = explode(' ', $dateTimeFormat);

				$pos = strpos($dateTimeFormat, date(DateTimeField::getPHPDateFormat()));
				if ($pos === false) {
					return $date.' '.$time.' '.$AMorPM ;
				} else {
					return vtranslate('LBL_TODAY').' '.$time. ' ' .$AMorPM;
				}
			} else {
				if (!is_int($date) && !is_numeric($date)) {
					// 数字でない文字列は、以前も date() で止まっていた
					throw new TypeError('date(): Argument #2 ($timestamp) must be of type ?int, string given');
				}
				// 数字の文字列は date() でも整数として扱われていた
				return Vtiger_Util_Helper::convertDateTimeIntoUsersDisplayFormat(date('Y-m-d H:i:s', (int) $date));
			}
		}
		return '';
	}

	/**
	 * Sets the Mail Date
	 * @param string $date
	 * @return void
	 */
	public function setDate($date) {
		$this->_date = $date;
	}

	/**
	 * Checks if the Mail is read
	 * @return bool
	 */
	public function isRead() {
		return $this->mRead;
	}

	/**
	 * Sets if the Mail is read
	 * @param bool $read
	 * @return void
	 */
	public function setRead($read) {
		$this->mRead = $read;
	}

	/**
	 * Gets the Mail Message Number
	 * @param int $offset
	 * @return int
	 */
	public function msgNo($offset=0) {
		return $this->mMsgNo + $offset;
	}

	/**
	 * Sets the Mail Message Number
	 * @param int $msgno
	 * @return void
	 */
	public function setMsgNo($msgno) {
		$this->mMsgNo = $msgno;
	}

	/**
	 * Sets the Mail Headers
	 * @param stdClass $result imap_fetch_overview() の要素
	 * @param IMAP\Connection|false $mbox
	 * @return self
	 */
	public static function parseOverview($result, $mbox = false) {
		if($mbox) {
			$instance = new self($mbox, $result->msgno, true);
		} else {
			$instance = new self();
		}
		// 件名などはヘッダーに無いとプロパティが無い（null）。str_replace() では null も '' も同じ結果になる
		$instance->setSubject($result->subject ?? '');
		$instance->setFrom($result->from ?? '');
		$instance->setDate($result->date ?? '');
		$instance->setRead((bool) $result->seen);
		$instance->setMsgNo($result->msgno);
		$instance->setTo($result->to ?? '');
		return $instance;
	}
	
	/**
	 * @return string|null
	 */
	public function getInlineBody() {
		$bodytext = $this->body();
		$bodytext = preg_replace("/<br>/", " ", (string) $bodytext); // null は '' と同じ結果になる
		$bodytext = strip_tags((string) $bodytext);
		$bodytext = preg_replace("/\n/", " ", $bodytext);
		return $bodytext;
	}

	/**
	 * @param bool|int $size
	 * @return string
	 */
	function convertFileSize($size) {
		$type = 'Bytes';
		if($size > 1048575) {
			$size = round(($size/(1024*1024)), 2);
			$type = 'MB';
		} else if($size > 1023) {
			$size = round(($size/1024), 2);
			$type = 'KB';
		}
		return $size.' '.$type;
	}
	
	/**
	 * @param string $fileName
	 * @return string
	 */
	public function getAttachmentIcon($fileName) {
		$ext = pathinfo($fileName, PATHINFO_EXTENSION);
		$icon = '';
		switch(strtolower($ext)) {
			case 'txt' : $icon = 'fa-file-text';
				break;
			case 'doc' :
			case 'docx' : $icon = 'fa-file-word-o';
				break;
			case 'zip' :
			case 'tar' :
			case '7z' :
			case 'apk' :
			case 'bin' :
			case 'bzip' :
			case 'bzip2' :
			case 'gz' :
			case 'jar' :
			case 'rar' :
			case 'xz' : $icon = 'fa-file-archive-o';
				break;
			case 'jpeg' :
			case 'jfif' :
			case 'rif' :
			case 'gif' :
			case 'bmp' :
			case 'jpg' :
			case 'png' : $icon = 'fa-file-image-o';
				break;
			case 'pdf' : $icon = 'fa-file-pdf-o';
				break;
			case 'mp3' :
			case 'wma' :
			case 'wav' :
			case 'ogg' : $icon = 'fa-file-audio-o';
				break;
			case 'xls' :
			case 'xlsx' : $icon = 'fa-file-excel-o';
				break;
			case 'webm' :
			case 'mkv' :
			case 'flv' :
			case 'vob' :
			case 'ogv' :
			case 'ogg' :
			case 'avi' :
			case 'mov' :
			case 'mp4' :
			case 'mpg' :
			case 'mpeg' :
			case '3gp' : $icon = 'fa-file-video-o';
				break;
			default : $icon = 'fa-file-o';
				break;
		}
		
		return $icon;
	}
}
?>
