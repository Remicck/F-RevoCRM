<?php
/*********************************************************************************
 ** The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *
 ********************************************************************************/

require_once('modules/Settings/MailConverter/handlers/MailScannerInfo.php');
require_once('modules/Settings/MailConverter/handlers/MailRecord.php');

/**
 * Class to work with server mailbox.
 *
 * Vtiger_MailScannerInfo::getAsMap() の値に port・readonly を足したもの
 * @phpstan-type MailBoxSettings array{scannerid: int|string|false|null, scannername: string|false|null, server: string|false|null, protocol: string|false|null, username: string|false|null, password: bool|string|null, ssltype: string|false|null, sslmethod: string|false|null, connecturl: string|false|null, searchfor: string|false|null, markas: string|false|null, isvalid: bool|string|null, time_zone: string|false|null, rules: list<Vtiger_MailScannerRule>|false, requireRescan: int|string|false, port?: string, readonly?: string}
 */
class Vtiger_MailBox {
	// Mailbox credential information
	// 以前は既定値 false だったが、コンストラクタで必ず設定する
	/** @var Vtiger_MailScannerInfo */
	var $_scannerinfo;
	// IMAP connection instance
	/** @var IMAP\Connection|false */
	var $_imap = false;
	// IMAP url to use for connecting
	/** @var string|false|null */
	var $_imapurl = false;
	// IMAP folder currently opened
	/** @var string|false */
	var $_imapfolder = false;
	// Should we need to expunge while closing imap connection?
	/** @var bool */
	var $_needExpunge = false;

	// Mailbox crendential information (as a map)
	// 以前は既定値 false だったが、コンストラクタで必ず設定する
	/** @var MailBoxSettings */
	var $_mailboxsettings;

	/** DEBUG functionality. */
	/** @var bool|null */
	var $debug = false;
	/**
	 * @param string $message
	 * @param bool $force
	 * @return void
	 */
	function log($message, $force=false) {
		global $log;
		if($log && ($force || $this->debug)) { $log->debug($message); }
		else if( ($force || $this->debug) ) echo "$message\n";
	}

	/**
	 * Constructor
	 * @param Vtiger_MailScannerInfo $scannerinfo
	 */
	function __construct($scannerinfo) {
		$this->_scannerinfo = $scannerinfo;
		$this->_mailboxsettings = $scannerinfo->getAsMap();

		if($this->_mailboxsettings['ssltype'] == '')  $this->_mailboxsettings['ssltype'] = 'notls';
		if($this->_mailboxsettings['sslmethod']== '') $this->_mailboxsettings['sslmethod'] = 'novalidate-cert';

		$server = $this->_mailboxsettings['server'];
		$serverPort = explode(':', (string) $server);
		if(empty($serverPort[1])) {
			if($this->_mailboxsettings['protocol'] == 'pop3') { $port = '110'; }
			else {
				if($this->_mailboxsettings['ssltype'] == 'tls' ||
					$this->_mailboxsettings['ssltype'] == 'ssl') {
						$port = '993';
				}
				else $port = '143';
			}
		} else {
			$port = $serverPort[1];
			$this->_mailboxsettings['server'] = $serverPort[0];
		}
		$this->_mailboxsettings['port'] = $port;
		
		if($this->_scannerinfo->markas == "UNCHANGED") $this->_mailboxsettings['readonly'] = "/readonly";
	}

	/**
	 * Connect to mail box folder.
	 * @param string $folder
	 * @return bool
	 */
	function connect($folder='INBOX') {
		$imap = false;
		$mailboxsettings = $this->_mailboxsettings;
		$isconnected = false;

		// Connect using last successful url
		if($mailboxsettings['connecturl']) {
			$connecturl = $mailboxsettings['connecturl'];
			if($mailboxsettings['readonly'] ?? null) $connecturl = str_replace("}", "/readonly}", $connecturl);
			$this->log("Trying to connect using connecturl $connecturl$folder", true);
			$imap = @imap_open("$connecturl$folder", (string) $mailboxsettings['username'], (string) $mailboxsettings['password']);
			if($imap) {
				$this->_imapurl = $connecturl;
				$this->_imapfolder = $folder;
				$isconnected = true;

				$this->log("Successfully connected", true);
			}
		}

		if(!$imap) {
			$connectString = '{'. $mailboxsettings['server'].':'.($mailboxsettings['port'] ?? null).'/'.$mailboxsettings['protocol'].'/'.$mailboxsettings['ssltype'].'/'.$mailboxsettings['sslmethod'] .($mailboxsettings['readonly'] ?? null) ."}";
			$connectStringShort = '{'. $mailboxsettings['server'].'/'.$mailboxsettings['protocol'].':'.($mailboxsettings['port'] ?? null) .($mailboxsettings['readonly'] ?? null) ."}";

			$this->log("Trying to connect using $connectString$folder", true);
			if(!$imap = @imap_open("$connectString$folder", (string) $mailboxsettings["username"], (string) $mailboxsettings["password"])) {
				$this->log("Connect failed using $connectString$folder, trying with $connectStringShort$folder...", true);
				$imap = @imap_open("$connectStringShort$folder", (string) $mailboxsettings["username"], (string) $mailboxsettings["password"]);
				if($imap) {
					$this->_imapurl = $connectStringShort;
					$this->_imapfolder = $folder;
					$isconnected = true;
					$this->log("Successfully connected", true);
				} else {
					$this->log("Connect failed using $connectStringShort$folder", true);
				}
			} else {
				$this->_imapurl = $connectString;
				$this->_imapfolder = $folder;
				$isconnected = true;
				$this->log("Successfully connected", true);
			}
		}

		$this->_imap = $imap;
		return $isconnected;
	}

	/**
	 * Open the mailbox folder.
	 * @param string $folder Folder name to open
	 * @param bool $reopen set to true for re-opening folder if open (default=false)
	 * @return bool true if connected, false otherwise
	 */
	function open($folder, $reopen=false) {
		/** Avoid re-opening of the box if not requested. */
		if(!$reopen && ($folder == $this->_imapfolder)) return true;

		if(!$this->_imap) return $this->connect($folder);

		$mailboxsettings = $this->_mailboxsettings;

		$isconnected = false;
		$connectString = $this->_imapurl;
		$this->log("Trying to open folder using $connectString$folder");
		$imap = @imap_open("$connectString$folder", (string) $mailboxsettings["username"], (string) $mailboxsettings["password"]);
		if($imap) {

			// Perform cleanup task before re-initializing the connection
			$this->close();

			$this->_imapfolder = $folder;
			$this->_imap = $imap;
			$isconnected = true;
		}
		return $isconnected;
	}

	/**
	 * Get the mails based on searchquery.
	 * @param string $folder Folder in which mails to be read.
	 * @param string|false $searchQuery IMAP query, (default false: fetches mails newer from lastscan)
	 * Returns: imap_search records or false
	 * @return list<int>|false
	 */
	function search($folder, $searchQuery=false) {
		if(!$searchQuery) {
			$lastscanOn = $this->_scannerinfo->getLastscan($folder);
			$searchfor = $this->_scannerinfo->searchfor;

			if($searchfor && $lastscanOn) {
				if($searchfor == 'ALL') {
					$searchQuery = "SINCE $lastscanOn";
				} else {
					$searchQuery = "$searchfor SINCE $lastscanOn";
				}
			} else {
				$searchQuery = $lastscanOn? "SINCE $lastscanOn" : "BEFORE ". $this->_scannerinfo->dateBasedOnMailServerTimezone('d-M-Y');
			}
		}
		// 開けたときは必ず接続がある（$imap が false になることは無い）
		if($this->open($folder) && ($imap = $this->_imap)) {
			$this->log("Searching mailbox[$folder] using query: $searchQuery");
			/** @var list<int>|false $found imap_search() はメッセージ番号の配列を返す */
			$found = imap_search($imap, $searchQuery);
			return $found;
		}
		return false;
	}

	/**
	 * Get folder names (as list) for the given mailbox connection
	 * @return list<string>|string|false 一覧を取れないときは imap_last_error() の値
	 */
	function getFolders() {
		$folders = false;
		if($this->_imap) {
			$imapfolders = imap_list($this->_imap, (string) $this->_imapurl, '*');
			if($imapfolders) {
				foreach($imapfolders as $imapfolder) {
					$folders[] = substr($imapfolder, strlen((string) $this->_imapurl));
				}
			} else {
                            return imap_last_error();
                        }
		}
		return $folders;
	}

	/**
	 * Fetch the email based on the messageid.
	 * @param int|string $messageid messageid of the email
	 * @param bool $fetchbody set to false to defer fetching the body, (default: true)
	 * @return Vtiger_MailRecord
	 */
	function getMessage($messageid, $fetchbody=true) {
		if ($this->_imap === false) {
			// 接続できていないときは、以前も imap_headerinfo() で止まっていた
			throw new TypeError('imap_headerinfo(): Argument #1 ($imap) must be of type IMAP\Connection, false given');
		}
		return new Vtiger_MailRecord($this->_imap, $messageid, $fetchbody);
	}

	/**
	 * Mark the message in the mailbox.
	 * @param int|string $messageid
	 * @return void
	 */
	function markMessage($messageid) {
		$markas = $this->_scannerinfo->markas;
		if ($this->_imap && $markas) {
		    if (strtoupper($markas) == 'SEEN') {
				$markas = "\\Seen";
				imap_setflag_full($this->_imap, (string) $messageid, $markas);
		    } else if (strtoupper($markas) == 'UNSEEN') {
				imap_clearflag_full($this->_imap, (string) $messageid, "\\Seen");
		    }
		}
	}

	/**
	 * Close the open IMAP connection.
	 * @return void
	 */
	function close() {
		if($this->_needExpunge) {
			if ($this->_imap === false) {
				// 接続できていないときは、以前も imap_expunge() で止まっていた
				throw new TypeError('imap_expunge(): Argument #1 ($imap) must be of type IMAP\Connection, false given');
			}
			imap_expunge($this->_imap);
		}
		$this->_needExpunge = false;
		if($this->_imap) {
			imap_close($this->_imap);
			$this->_imap = false;
		}
	}
}

?>
