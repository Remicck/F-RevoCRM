<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

vimport ('~modules/MailManager/models/Message.php');

class MailManager_Connector_Connector {

	/*
	 * Cache interval time
	*/
	/** @var string */
	static $DB_CACHE_CLEAR_INTERVAL = "-1 day"; // strtotime

	/*
	 * Mail Box URL
	*/
	/** @var string|false */
	public $mBoxUrl;

	/*
	 * Mail Box connection instance
	*/
	/** @var IMAP\Connection|false|null */
	public $mBox;

	/*
	 * Last imap error
	*/
	/** @var string|false */
	protected $mError;

	/*
	 * Mail Box folders
	*/
	/** @var list<MailManager_Folder_Model>|false */
	protected $mFolders = false;

	/**
	 * Modified Time of the mail
	 */
	/** @var bool */
	protected $mModified = false;

	/*
	 * Base URL of the Mail Box excluding folder name
	*/
	/** @var string|bool */
	protected $mBoxBaseUrl;


	/**
	 * Connects to the Imap server with the given parameters
	 * @param MailManager_Mailbox_Model $model MailManager_Model_Mailbox Instance
	 * @param string $folder optional - mail box folder name
	 * @returns MailManager_Connector Object
	 * @return MailManager_Connector_Connector
	 */
	public static function connectorWithModel($model, $folder='') {
		$port = 143; // IMAP
		if (strcasecmp($model->protocol(), 'pop') === 0) $port = 110; // NOT IMPLEMENTED
		else if (strcasecmp($model->ssltype(), 'ssl') === 0) $port = 993; // IMAP SSL

		$url = sprintf('{%s:%s/%s/%s/%s}%s', $model->server(), $port, $model->protocol(),
				$model->ssltype(), $model->certvalidate(), $folder);
		$baseUrl = sprintf('{%s:%s/%s/%s/%s}', $model->server(), $port, $model->protocol(),
				$model->ssltype(), $model->certvalidate());
		return new self($url, $model->username(), $model->password(), $baseUrl, $model->serverName());
	}


	/**
	 * Opens up imap connection to the specified url
	 * @param string $url String - mail server url
	 * @param string|null $username String  - user name of the mail box
	 * @param bool|string|null $password String  - pass word of the mail box
	 * @param string|bool $baseUrl Optional - url of the mailserver excluding folder name.
	 *	This is used to fetch the folders of the mail box
	 * @param string|null $serverName
	 */
	public function __construct($url, $username, $password, $baseUrl=false, $serverName = '') {
		$boxUrl = $this->convertCharacterEncoding(html_entity_decode($url),'UTF7-IMAP','UTF-8'); //handle both utf8 characters and html entities
		$this->mBoxUrl = $boxUrl;
		$this->mBoxBaseUrl = $baseUrl; // Used for folder List

		/**
		 * disabled Kerberos authentication
		 * reference : http://sugarcrmsolutions.blogspot.in/2013/12/problems-in-email-integration.html
		 */

		if($serverName == 'gmail') {
			$this->mBox = @imap_open((string) $boxUrl, (string) $username, (string) $password);
		} else {
			$this->mBox = @imap_open((string) $boxUrl, (string) $username, (string) $password, 0, 1, array('DISABLE_AUTHENTICATOR' => 'GSSAPI'));
		}

		$this->isError();
	}


	/**
	 * Closes the connection
	 */
	public function __destruct() {
		$this->close();
	}


	/**
	 * Closes the imap connection
	 * @return void
	 */
	public function close() {
		if (!empty($this->mBox)) {

			if ($this->mModified) imap_close($this->mBox, CL_EXPUNGE);
			else imap_close($this->mBox);

			$this->mBox = null;
		}
	}


	/**
	 * Checks for the connection
	 * @return bool
	 */
	public function isConnected() {
		return !empty($this->mBox);
	}


	/**
	 * Returns the last imap error
	 * @return bool
	 */
	public function isError() {
		$errors = imap_errors();
		if($errors !== false) {
			$this->mError = implode(', ',$errors);
		} else {
			$this->mError = imap_last_error();
		}

		return $this->hasError();
	}


	/**
	 * Checks if the error exists
	 * @return bool
	 */
	public function hasError() {
		return !empty($this->mError);
	}


	/**
	 * 接続を返す。未接続（false / null）なら、imap_* に渡したときと同じく TypeError にする
	 * @return IMAP\Connection
	 */
	protected function connection() {
		if ($this->mBox === false || $this->mBox === null) {
			throw new TypeError('IMAP connection is not open');
		}
		return $this->mBox;
	}


	/**
	 * Returns the error
	 * @return string|false
	 */
	public function lastError() {
		return $this->mError;
	}


	/**
	 * Reads mail box folders
	 * @param string $ref Optional -
	 * @return list<MailManager_Folder_Model>|false
	 */
	public function folders($ref="{folder}") {
		if ($this->mFolders) return $this->mFolders;

		$result = imap_getmailboxes($this->connection(), $ref, "*");
		if ($this->isError()) return false;

		$folders = array();
		foreach($result ?: array() as $row) {
			$folderName = str_replace($ref, "", $row->name);
			$folder = $this->convertCharacterEncoding( $folderName, "UTF-8", "UTF7-IMAP"  ); //Decode folder name
			$folders[] = $this->folderInstance((string) $folder);
		}
		$this->mFolders = $folders;
		return $folders;
	}


	/**
	 * Used to update the folders optionus
	 * @param int $options imap_stats flag $options
	 * @return void
	 */
	public function updateFolders($options=SA_UNSEEN) {
		$this->folders(); // Initializes the folder Instance
		foreach($this->mFolders ?: array() as $folder) {
			$this->updateFolder($folder, $options);
		}
	}


	/**
	 * Updates the mail box's folder
	 * @param MailManager_Folder_Model $folder - folder instance
	 * @param int $options imap_status flags like SA_UNSEEN, SA_MESSAGES etc
	 * @return void
	 */
	public function updateFolder($folder, $options) {
		$mailbox = $this->convertCharacterEncoding($folder->name($this->mBoxUrl), "UTF7-IMAP","ISO-8859-1"); //Encode folder name
		$result = @imap_status($this->connection(), (string) $mailbox, $options);
		if ($result) {
			if (isset($result->unseen)) $folder->setUnreadCount($result->unseen);
			if (isset($result->messages)) $folder->setCount($result->messages);
		}
	}


	/**
	 * Returns MailManager_Model_Folder Instance
	 * @param String $name - folder name
	 * @return MailManager_Folder_Model
	 */
	public function folderInstance($name) {
		vimport('modules/MailManager/models/Folder.php');
		return new MailManager_Folder_Model($name);
	}


	/**
	 * Sets a list of mails with paging
	 * @param MailManager_Folder_Model $folder - MailManager_Model_Folder Instance
	 * @param int $start - Page number
	 * @param int|numeric-string $maxLimit - Number of mails
	 * @return void
	 */
	public function folderMails($folder, $start, $maxLimit) {
		$folderCheck = @imap_check($this->connection());
		if ($folderCheck && $folderCheck->Nmsgs) {

			$reverse_start = $folderCheck->Nmsgs - ($start*$maxLimit);
			$reverse_end = $reverse_start - $maxLimit + 1;

			if ($reverse_start < 1) $reverse_start = 1;
			if ($reverse_end < 1) $reverse_end = 1;

			$sequence = sprintf("%s:%s", $reverse_start, $reverse_end);

			$records = imap_fetch_overview($this->connection(), $sequence);
			$mails = array();
			$mailIds = array();

			// to make sure this should not break in Vtiger6
			$layout = Vtiger_Viewer::getDefaultLayoutName();
			if($layout == "v7"){
				$mbox = false;
			} else {
				$mbox = $this->connection(); // ここまでに connection() で接続を確かめている
			}

			foreach($records ?: array() as $result) {
				$message = MailManager_Message_Model::parseOverview($result,$mbox);
				$mailIds[] = $message->msgNo();
				array_unshift($mails, $message);
			}
			$folder->setMails($mails);
			$folder->setMailIds($mailIds);
			$folder->setPaging($reverse_end, $reverse_start, $maxLimit, $folderCheck->Nmsgs, $start);
		}
	}


	/**
	 * Return the cache interval
	 * @return int|false
	 */
	public function clearDBCacheInterval() {
		// TODO Provide configuration option.
		if (self::$DB_CACHE_CLEAR_INTERVAL) {
			return strtotime(self::$DB_CACHE_CLEAR_INTERVAL);
		}
		return false;
	}


	/**
	 * Clears the cache data
	 * @return void
	 */
	public function clearDBCache() {
		// Trigger purne any older mail saved in DB first
		$interval = $this->clearDBCacheInterval();

		$timenow = strtotime("now");

		// Optimization to avoid trigger for ever mail open (with interval specified)
		$lastClearTimeFromSession = false;
		if ($interval && isset($_SESSION) && isset($_SESSION['mailmanager_clearDBCacheIntervalLast'])) {
			/** @var int $lastClearTime 下で strtotime("now") の値を保存している */
			$lastClearTime = $_SESSION['mailmanager_clearDBCacheIntervalLast'];
			$lastClearTimeFromSession = intval($lastClearTime);
			if (($timenow - $lastClearTimeFromSession) < ($timenow - $interval)) {
				$interval = false; 
			}
		}
		if ($interval) {
			MailManager_Message_Model::pruneOlderInDB($interval);
			$_SESSION['mailmanager_clearDBCacheIntervalLast'] = $timenow;
		}
	}


	/**
	 * Function which deletes the mails
	 * @param String $msgno - List of message number seperated by commas.
	 * @return void
	 */
	public function deleteMail($msgno) {
		$msgno = trim($msgno,',');
		$msgno = explode(',',$msgno);
		for($i = 0;$i<php7_count($msgno);$i++) {
			@imap_delete($this->connection(), $msgno[$i]);
		}
		imap_expunge($this->connection());
	}


	/**
	 * Function which moves mail to another folder
	 * @param String $msgno - List of message number separated by commas
	 * @param String $folderName - folder name
	 * @return void
	 */
	public function moveMail($msgno, $folderName) {
		$msgno = trim($msgno,',');
		$msgno = explode(',',$msgno);
		$folder = $this->convertCharacterEncoding(html_entity_decode($folderName),'UTF7-IMAP','UTF-8'); //handle both utf8 characters and html entities
		for($i = 0;$i<php7_count($msgno);$i++) {
			@imap_mail_move($this->connection(), $msgno[$i], (string) $folder);
		}
		@imap_expunge($this->connection());
	}


	/**
	 * Creates an instance of Message
	 * @param String $msgno - Message number
	 * Returns: MailManager_Model_Message
	 * @param string $folder
	 * @return MailManager_Message_Model
	 */
	public function openMail($msgno, $folder) {
		$this->clearDBCache();
		// 閉じた後（null）も false と同じく空のメッセージになる
		return new MailManager_Message_Model($this->mBox ?: false, $msgno, true, $folder);

	}


	/**
	 * Marks the mail as Unread
	 * @param string $msgno - Message Number
	 * @return void
	 */
	public function markMailUnread($msgno) {
		imap_clearflag_full( $this->connection(), $msgno, '\\Seen');
		$this->mModified = true;
	}


	/**
	 * Marks the mail as Read
	 * @param String $msgno - Message Number
	 * @return void
	 */
	public function markMailRead($msgno) {
		imap_setflag_full($this->connection(), $msgno, '\\Seen');
		$this->mModified = true;
	}


	/**
	 * Searches the Mail Box with the query
	 * @param String $query - imap search format
	 * @param MailManager_Folder_Model $folder - folder instance
	 * @param int $start - Page number
	 * @param int|numeric-string $maxLimit - Number of mails
	 * @return void
	 */
	public function searchMails($query, $folder, $start, $maxLimit) {
		$nos = imap_search($this->connection(), $query);

		if (!empty($nos)) {
			$nmsgs = php7_count($nos);

			$reverse_start = $nmsgs - ($start*$maxLimit);
			$reverse_end   = $reverse_start - $maxLimit;

			if ($reverse_start < 1) $reverse_start = 1;
			if ($reverse_end < 1) $reverse_end = 0;

			if($nmsgs > 1)
				$nos = array_slice($nos, (int) $reverse_end, (int) ($reverse_start-$reverse_end)); // 整数値の float（件数 × 数字の文字列）

			// Reverse order the messages
			rsort($nos, SORT_NUMERIC);

			$mails = array();
			$records = imap_fetch_overview($this->connection(), implode(',', $nos));

			// to make sure this should not break in Vtiger6
			$layout = Vtiger_Viewer::getDefaultLayoutName();
			if($layout == "v7"){
				$mbox = false;
			} else {
				$mbox = $this->connection(); // ここまでに connection() で接続を確かめている
			}

			foreach($records ?: array() as $result) {
				array_unshift($mails, MailManager_Message_Model::parseOverview($result,$mbox));
			}
			$folder->setMails($mails);
			$folder->setMailIds($nos);
			$folder->setPaging($reverse_end, $reverse_start, $maxLimit, $nmsgs, $start);  //-1 as it starts from 0
		}
	}


	/**
	 * Returns list of Folder for the Mail Box
	 * @return list<string>|null folder list
	 */
	public function getFolderList() {
		// フォルダが無いときは未定義変数（null）を返していた。同じく null を返す
		$folderList = null;
		if(!empty($this->mBoxBaseUrl)) {
			$list = @imap_list($this->connection(), (string) $this->mBoxBaseUrl, '*');
			if (is_array($list)) {
				foreach ($list as $val) {
					$folder = $this->convertCharacterEncoding( $val, 'UTF-8', 'UTF7-IMAP' ); //Decode folder name
					$folderList[] =  (string) preg_replace("/{(.*?)}/", "", (string) $folder);
				}
			}
		}
		return $folderList;
	}

	/**
	 * @param string $value
	 * @param string $toCharset
	 * @param string $fromCharset
	 * @return string|false
	 */

	public function convertCharacterEncoding($value, $toCharset, $fromCharset) {
		if (function_exists('mb_convert_encoding')) {
			$value = mb_convert_encoding($value, $toCharset, $fromCharset);
		} else {
			$value = iconv($toCharset, $fromCharset, $value);
		}
		return $value;
	}
}
?>
