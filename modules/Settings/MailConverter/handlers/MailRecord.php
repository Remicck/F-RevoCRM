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

/**
 * This class provides structured way of accessing details of email.
 */
class Vtiger_MailRecord {
	// FROM address(es) list 
	// MailManager_Message_Model では setFrom() で文字列が入る
	/** @var list<string>|string */
	var $_from;
	// TO address(es) list
	// MailManager_Message_Model では setTo() で文字列が入る
	/** @var list<string>|string */
	var $_to;
	//var $_replyto;

	// CC address(es) list
	/** @var list<string> */
	var $_cc;
	// BCC address(es) list
	/** @var list<string> */
	var $_bcc;
	// DATE（ヘッダーの udate。MailManager_Message_Model では日付文字列も入る）
	/** @var int|string */
	var $_date;
	// SUBJECT
	/** @var string */
	var $_subject;
	// BODY (either HTML / PLAIN message)
	/** @var string */
	var $_body;
     // Name of Mail Sender 
    /** @var string */
    var $_fromname;
    // CHARSET of the body content
	/** @var string|null */
	var $_charset;
	// If HTML message was set as body content
	/** @var bool */
	var $_isbodyhtml;
	// PLAIN message of the original email
	// MailManager_Message_Model::readFromDB() では bool が入る
	/** @var string|bool */
	var $_plainmessage = false;
	// HTML message of the original email
	/** @var string|bool */
	var $_htmlmessage = false;
	// ATTACHMENTS list of the email
	// ここではファイル名 => 内容。MailManager_Message_Model ではファイル情報の配列のリスト
	/** @var array<string|int, string|false|array<string, mixed>>|false */
	var $_attachments = false;
	// UNIQUEID associated with the email (Message-ID|udate format)
	/** @var string|false */
	var $_uniqueid = false;
	// Raw Message-ID header value
	/** @var string|false */
	var $_messageid = false;

	// Flag to avoid re-parsing the email body.
	/** @var bool */
	var $_bodyparsed = false;

	/** DEBUG Functionality. */
	/** @var bool|null */
	var $debug = false;
	/**
	 * @param string|list<int|string>|bool $message
	 * @return void
	 */
	function log($message=false) {
		if(!$message) $message = $this->__toString();

		global $log;
		if($log && $this->debug) { $log->debug($message); }
		else if($this->debug) {
			echo var_export($message, true) . "\n";
		}
	}

	/**
	 * String representation of the object.
	 */
	function __toString() {
		$tostring = '';
		// MailManager_Message_Model では文字列のこともある（implode() に渡すと TypeError になっていた）
		$tostring .= 'FROM: [' . (is_array($this->_from) ? implode(',', $this->_from) : $this->_from) . ']';
		$tostring .= ',TO: [' . (is_array($this->_to) ? implode(',', $this->_to) : $this->_to) . ']';
		if (!empty($this->_cc))
		    $tostring .= ',CC: [' . implode(',', $this->_cc) . ']';
		if (!empty($this->_bcc))
		    $tostring .= ',BCC: [' . implode(',', $this->_bcc) . ']';
		$tostring .= ',DATE: [' . $this->_date . ']';
		$tostring .= ',SUBJECT: [' . $this->_subject . ']';
		return $tostring;
	}

	/**
	 * Constructor.
	 * @param IMAP\Connection $imap
	 * @param int|string $messageid
	 * @param bool $fetchbody
	 */
	function __construct($imap, $messageid, $fetchbody=true) {
		$this->__parseHeader($imap, $messageid);
		if($fetchbody) $this->__parseBody($imap, $messageid);
	}

	/**
	 * Get body content as Text.
	 * @param bool $striptags
	 * @return string|bool|null
	 */
	function getBodyText($striptags=true) {
		$bodytext = $this->_body;

		if($this->_plainmessage) {
			$bodytext = $this->_plainmessage;
		} else if($this->_isbodyhtml) {
			// TODO This conversion can added multiple lines if 
			// content is displayed directly on HTML page
			$bodytext = preg_replace("/<br>/", "\n", $bodytext);
			$bodytext = strip_tags((string) $bodytext);
		}
		return $bodytext;
	}

	/**
	 * Get body content as HTML.
	 * @return string|null
	 */
	function getBodyHTML() {
		$bodyhtml = $this->_body;
		if(!$this->_isbodyhtml) {
			$bodyhtml = preg_replace( Array("/\r\n/", "/\n/"), Array('<br>','<br>'), $bodyhtml );
		}
		if ($bodyhtml) $bodyhtml = str_replace("\xc2\xa0",' ', $bodyhtml);
		return $bodyhtml;
	}		

	/**
	 * Fetch the mail body from server.
	 * @param IMAP\Connection|false $imap 接続できていないときは false
	 * @param int|string $messageid
	 * @return void
	 */
	function fetchBody($imap, $messageid) {
		if(!$this->_bodyparsed) {
			if ($imap === false) {
				// 接続できていないときは、以前も imap_fetchstructure() で止まっていた
				throw new TypeError('imap_fetchstructure(): Argument #1 ($imap) must be of type IMAP\Connection, false given');
			}
			$this->__parseBody($imap, $messageid);
		}
	}

	/**
	 * Parse the email id from the mail header text.
	 * @access private
	 * @param list<stdClass>|null $inarray
	 * @return list<string>
	 */
	function __getEmailIdList($inarray) {
		if(empty($inarray)) return Array();
		$emails = Array();
		foreach($inarray as $emailinfo) {
			$emails[] = $emailinfo->mailbox . '@' . $emailinfo->host;
		}
		return $emails;
	}
	
	/**
	 * Helper function to convert the encoding of input to target charset.
	 * @param string $input
	 * @param string $to
	 * @param string|false|null $from
	 * @return string|false
	 */
	static function __convert_encoding($input, $to, $from = false) {
		static $mb_function = NULL;
		static $iconv_function = NULL;

		if ($mb_function === NULL) $mb_function = function_exists('mb_convert_encoding');
		if ($iconv_function === NULL) $iconv_function = function_exists('iconv');

		if($mb_function) {
			if(!$from) $from = (string) mb_detect_encoding($input);

			if(strtolower(trim($to)) == strtolower(trim($from))) {                         
					return $input;
			} else {
				return mb_convert_encoding($input, $to, $from);
			}
		}
		return $input;
	}
	
	/**
	 * MIME decode function to parse IMAP header or mail information
	 * @param string $input
	 * @param list<string|false>|null $words
	 * @param string $targetEncoding
	 * @return string
	 */
	static function __mime_decode($input, &$words=null, $targetEncoding='UTF-8') {
		if(is_null($words)) $words = array();
		$returnvalue = $input;
		
		preg_match_all('/=\?([^\?]+)\?([^\?]+)\?([^\?]+)\?=/', $input, $matches);
                if(php7_count($matches[0])>0){
                $decodedArray=  imap_mime_header_decode($input);
                foreach($decodedArray ?: array() as $part=>$prop){
                            $decodevalue=$prop->text;
                            $charset=$prop->charset;
				if($charset == "default") {
					$charset = "UTF-8";
				}
				$value = self::__convert_encoding($decodevalue, $targetEncoding, $charset);				
				array_push($words, $value);				
			}
		}
		if(!empty($words)) {
			$returnvalue = implode('', $words);
		}
		return $returnvalue;
	}
	
	/**
	 * MIME encode function to prepare input to target charset supported by normal IMAP clients.
	 * @param string $input
	 * @param string $encoding
	 * @param string $charset
	 * @return string|false
	 */
	static function __mime_encode($input, $encoding='Q', $charset='iso-8859-1') {
		$returnvalue = $input;		
		$encoded = false;
		
		if(strtoupper($encoding) == 'B' ) {
			$returnvalue = self::__convert_encoding($input, $charset);
			$returnvalue = base64_encode((string) $returnvalue);
			$encoded = true;
		} else {
			$returnvalue = self::__convert_encoding($input, $charset);
			if(function_exists('imap_qprint')) {
				$returnvalue = imap_qprint((string) $returnvalue);
				$encoded = true;
			} else {
				// TODO: Handle case when imap_qprint is not available.
			}
		}
		if($encoded) {
			$returnvalue = "=?$charset?$encoding?$returnvalue?=";
		}
		return $returnvalue;
	}

	/**
	 * Parse header of the email.
	 * @access private
	 * @param IMAP\Connection $imap
	 * @param int|string $messageid
	 * @return void
	 */
	function __parseHeader($imap, $messageid) {
		$this->_from = Array();
		$this->_to = Array();

		$mailheader = imap_headerinfo($imap, (int) $messageid);
		// 取得できなかったときは false のプロパティを読んで null になっていた。空のオブジェクトにしても同じく null になる
		if ($mailheader === false) $mailheader = new stdClass();

		$this->_messageid = $mailheader->message_id;
		$this->_uniqueid = $mailheader->message_id . '|' . $mailheader->udate;

		$this->_from = $this->__getEmailIdList($mailheader->from);
                $this->_fromname = self::__mime_decode($mailheader->from[0]->personal);
		$this->_to   = $this->__getEmailIdList($mailheader->to);
		$this->_cc   = $this->__getEmailIdList($mailheader->cc);
		$this->_bcc  = $this->__getEmailIdList($mailheader->bcc);

		$this->_date = $mailheader->udate;

		$this->_subject = self::__mime_decode($mailheader->subject);
		if(!$this->_subject) $this->_subject = 'Untitled';
	}
	// Modified: http://in2.php.net/manual/en/function.imap-fetchstructure.php#85685
	/**
	 * @param IMAP\Connection $imap
	 * @param int|string $messageid
	 * @return void
	 */
	function __parseBody($imap, $messageid) {
		$structure = imap_fetchstructure($imap, (int) $messageid);
		// 取得できなかったときは false のプロパティを読んで null になっていた。空のオブジェクトにしても同じく null になる
		if ($structure === false) $structure = new stdClass();

		$this->_plainmessage = '';
		$this->_htmlmessage = '';
		$this->_body = '';
		$this->_isbodyhtml = false;

		if($structure->parts) { /* multipart */
			foreach($structure->parts as $partno0=>$p) {
				$this->__getpart($imap, $messageid, $p, $partno0+1);
			}
		} else { /* not multipart */
			$this->__getpart($imap, $messageid, $structure, 0);
		}

		// Set the body (either plain or html content)
		if($this->_htmlmessage != '') {
			$this->_body = (string) $this->_htmlmessage; // ここでは必ず文字列
			$this->_isbodyhtml = true;
		} else {
			$this->_body = (string) $this->_plainmessage; // ここでは必ず文字列
		}

		if($this->_attachments) {
			$attachments = $this->_attachments;
			$this->log("Attachments: ");
		    $filename = array();
		    $content = array();
		    $attachmentKeys = array_keys($attachments);
		    for ($i = 0; $i < php7_count($attachmentKeys); $i++) {
				$filename[$i] = self::__mime_decode((string) $attachmentKeys[$i]);
				$content[$i] = $attachments[$attachmentKeys[$i]];
		    }
		    unset($this->_attachments);
		    $renamed = array();
		    for ($i = 0; $i < php7_count($attachmentKeys); $i++) {
				$renamed[$filename[$i]] = $content[$i];
		    }
		    $this->_attachments = $renamed;
			$this->log(array_keys($this->_attachments));
		}

		$this->_bodyparsed = true;
	}
	// Modified: http://in2.php.net/manual/en/function.imap-fetchstructure.php#85685	
	/**
	 * @param IMAP\Connection $imap
	 * @param int|string $messageid
	 * @param stdClass $p imap_fetchstructure() の部品
	 * @param int|string $partno
	 * @return void
	 */
	function __getpart($imap, $messageid, $p, $partno) {
	    // $partno = '1', '2', '2.1', '2.1.3', etc if multipart, 0 if not multipart
    	
	    // DECODE DATA
    	$data = ($partno)? 
			imap_fetchbody($imap,(int) $messageid,(string) $partno):  // multipart
			imap_body($imap,(int) $messageid);               // not multipart
	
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
    	if ($params['filename'] || $params['name']) {
        	// filename may be given as 'Filename' or 'Name' or both
	        $filename = ($params['filename'])? $params['filename'] : $params['name'];
			// filename may be encoded, so see imap_mime_header_decode()
			if(!$this->_attachments) $this->_attachments = Array();
			$this->_attachments[$filename] = $data;  // TODO: this is a problem if two files have same name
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
}
?>
