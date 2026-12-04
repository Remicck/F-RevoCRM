<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class MailManager_Mailbox_Model {

	/** @var string|null */
	protected $mServer;
	/** @var string|null */
	public $mUsername;
	/** @var string|null */
	protected $mPassword;
	/** @var string */
	protected $mProtocol = 'IMAP4';
	/** @var string */
	protected $mSSLType  = 'ssl';
	/** @var string */
	protected $mCertValidate = 'novalidate-cert';
	/** @var string|null */
	protected $mRefreshTimeOut;
	/** @var int|string|null */
	protected $mId;
	/** @var string|null */
	protected $mServerName;
	/** @var string|null */
    protected $mFolder;

	/**
	 * @return bool
	 */
	public function exists() {
		return !empty($this->mId);
	}

	/**
	 * @param string|null $value
	 * @return bool|string
	 */
	public function decrypt($value) {
		require_once('include/utils/encryption.php');
		$e = new Encryption();
		// null は str_replace() などで空文字と同じに扱われていた
		return $e->decrypt((string) $value);
	}

	/**
	 * @param string $value
	 * @return string
	 */
	public function encrypt($value) {
		require_once('include/utils/encryption.php');
		$e = new Encryption();
		return $e->encrypt($value);
	}

	/**
	 * @return string|null
	 */
	public function server() {
		return $this->mServer;
	}

	/**
	 * @param string $server
	 * @return void
	 */
	public function setServer($server) {
		$this->mServer = trim($server);
	}

	/**
	 * @return string|null
	 */
	public function serverName() {
		return $this->mServerName;
	}

	/**
	 * @return string|null
	 */
	public function username() {
		return $this->mUsername;
	}

	/**
	 * @param string $username
	 * @return void
	 */
	public function setUsername($username) {
		$this->mUsername = trim($username);
	}

	/**
	 * @param bool $decrypt
	 * @return bool|string|null
	 */
	public function password($decrypt=true) {
		if ($decrypt) return $this->decrypt($this->mPassword);
		return $this->mPassword;
	}

	/**
	 * @param string $password
	 * @return void
	 */
	public function setPassword($password) {
		$this->mPassword = $this->encrypt(trim($password));
	}

	/**
	 * @return string
	 */
	public function protocol() {
		return $this->mProtocol;
	}

	/**
	 * @param string $protocol
	 * @return void
	 */
	public function setProtocol($protocol) {
		$this->mProtocol = trim($protocol);
	}

	/**
	 * @return string
	 */
	public function ssltype() {
		if (strcasecmp($this->mSSLType, 'ssl') === 0) {
			return $this->mSSLType;
		}
		return $this->mSSLType;
	}

	/**
	 * @param string $ssltype
	 * @return void
	 */
	public function setSSLType($ssltype) {
		$this->mSSLType = trim($ssltype);
	}

	/**
	 * @return string
	 */
	public function certvalidate() {
		return $this->mCertValidate;
	}

	/**
	 * @param string $certvalidate
	 * @return void
	 */
	public function setCertValidate($certvalidate) {
		$this->mCertValidate = trim($certvalidate);
	}

	/**
	 * @param string|null $value
	 * @return void
	 */
	public function setRefreshTimeOut($value) {
		$this->mRefreshTimeOut = $value;
	}

	/**
	 * @return string|null
	 */
	public function refreshTimeOut() {
		return $this->mRefreshTimeOut;
	}

    /**
     * @param string|null $value
     * @return void
     */
    public function setFolder($value) {
		$this->mFolder = $value;
	}

	/**
	 * @return string
	 */
	public function folder() {
		return decode_html((string) $this->mFolder); // decode_html() は null を '' と同じに扱う
	}

	/**
	 * @return void
	 */
	public function delete() {
		$db = PearDatabase::getInstance();
		$currentUserModel = Users_Record_Model::getCurrentUserModel();
		$db->pquery("DELETE FROM vtiger_mail_accounts WHERE user_id = ? AND account_id = ?", array($currentUserModel->getId(), $this->mId));
	}

	/**
	 * @return void
	 */
	public function save() {
		$db = PearDatabase::getInstance();
		$currentUserModel = Users_Record_Model::getCurrentUserModel();

		$account_id = 1;
		$maxresult = $db->pquery("SELECT max(account_id) as max_account_id FROM vtiger_mail_accounts", array());
		if ($db->num_rows($maxresult)) $account_id += intval($db->query_result($maxresult, 0, 'max_account_id'));

		$isUpdate = !empty($this->mId);

		$sql = "";
		$parameters = array($this->username(), $this->server(), $this->username(), $this->password(false), $this->protocol(), $this->ssltype(), $this->certvalidate(), $this->refreshTimeOut(),$this->folder(), $currentUserModel->getId());

		if ($isUpdate) {
			$sql = "UPDATE vtiger_mail_accounts SET display_name=?, mail_servername=?, mail_username=?, mail_password=?, mail_protocol=?, ssltype=?, sslmeth=?, box_refresh=?, sent_folder=? WHERE user_id=? AND account_id=?";
			$parameters[] = $this->mId;
		} else {
			$sql = "INSERT INTO vtiger_mail_accounts(display_name, mail_servername, mail_username, mail_password, mail_protocol, ssltype, sslmeth, box_refresh,sent_folder, user_id, mails_per_page, account_name, status, set_default, account_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
			$parameters[] = vglobal('list_max_entries_per_page'); // Number of emails per page
			$parameters[] = $this->username();
			$parameters[] = 1; // Status
			$parameters[] = '0'; // Set Default
			$parameters[] = $account_id;
		}
		$db->pquery($sql, $parameters);
		if (!$isUpdate) {
			$this->mId = $account_id;
		}
	}

	/**
	 * @param Users_Record_Model|false $currentUserModel
	 * @return MailManager_Mailbox_Model
	 */
	public static function activeInstance($currentUserModel = false) {
		$db = PearDatabase::getInstance();
        if(!$currentUserModel)
            $currentUserModel = Users_Record_Model::getCurrentUserModel();
		$instance = new MailManager_Mailbox_Model();

		$result = $db->pquery("SELECT * FROM vtiger_mail_accounts WHERE user_id=? AND status=1 AND set_default=0", array($currentUserModel->getId()));
		if ($db->num_rows($result)) {
			$instance->mServer = trim((string) $db->query_result($result, 0, 'mail_servername'));
			$instance->mUsername = trim((string) $db->query_result($result, 0, 'mail_username'));
			$instance->mPassword = trim((string) $db->query_result($result, 0, 'mail_password'));
			$instance->mProtocol = trim((string) $db->query_result($result, 0, 'mail_protocol'));
			$instance->mSSLType = trim((string) $db->query_result($result, 0, 'ssltype'));
			$instance->mCertValidate = trim((string) $db->query_result($result, 0, 'sslmeth'));
			$instance->mId = trim((string) $db->query_result($result, 0, 'account_id'));
			$instance->mRefreshTimeOut = trim((string) $db->query_result($result, 0, 'box_refresh'));
            $instance->mFolder = trim((string) $db->query_result($result, 0, 'sent_folder'));
			$instance->mServerName = self::setServerName($instance->mServer);
		}
		return $instance;
	}

	/**
	 * @param string $mServer
	 * @return string
	 */
	public static function setServerName($mServer) {
		if($mServer == 'imap.gmail.com') {
			$mServerName = 'gmail';
		} else if($mServer == 'imap.mail.yahoo.com') {
			$mServerName = 'yahoo';
		} else if($mServer == 'mail.messagingengine.com') {
			$mServerName = 'fastmail';
		} else {
			$mServerName = 'other';
		}
		return $mServerName;
	}

}

?>