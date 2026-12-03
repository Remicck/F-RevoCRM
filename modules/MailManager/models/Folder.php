<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class MailManager_Folder_Model {

	/** @var string */
	protected $mName;
	/** @var int|null */
	protected $mCount;
	/** @var int|null */
	protected $mUnreadCount;
	/** @var list<MailManager_Message_Model|array<string, mixed>>|null */
	protected $mMails;
	/** @var int|null */
	protected $mPageCurrent;
	/** @var int|null */
	protected $mPageStart;
	/** @var int|null */
	protected $mPageEnd;
	/** @var int|null */
	protected $mPageLimit;
	/** @var list<int>|null */
	protected $mMailIds;
	/** @var int|null */
	protected $startCount;
	/** @var int|null */
	protected $endCount;

	/**
	 * @param string $name
	 */
	public function __construct($name='') {
		$this->setName($name);
	}

	/**
	 * @param string|false $prefix
	 * @return string
	 */
	public function name($prefix='') {
		if (!empty($prefix) && strrpos($prefix, $this->mName) === strlen($prefix)-strlen($this->mName)) {
			return $prefix;
		} else {
			return $prefix.$this->mName;
		}
	}
	
	/**
	 * @return bool
	 */
	public function isSentFolder() {
		$mailBoxModel = MailManager_Mailbox_Model::activeInstance();
		$folderName = $mailBoxModel->folder();
		if($this->mName == $folderName) {
			return true;
		}
		return false;
	}
	
	/**
	 * @param string $name
	 * @return void
	 */
	public function setName($name) {
		$this->mName = $name;
	}

	/**
	 * @return list<MailManager_Message_Model|array<string, mixed>>|null
	 */
	public function mails() {
		return $this->mMails;
	}

	/**
	 * @return list<int>|null
	 */
	public function mailIds(){
		return $this->mMailIds;
	}

	/**
	 * @param list<int> $ids
	 * @return void
	 */
	public function setMailIds($ids){
		$this->mMailIds = $ids;
	}

	/**
	 * @param list<MailManager_Message_Model>|list<array<string, mixed>> $mails
	 * @return void
	 */
	public function setMails($mails) {
		$this->mMails = $mails;
	}

	/**
	 * @param int|float|string $start
	 * @param int|float|string $end
	 * @param int|float|string $limit
	 * @param int|float|string $total
	 * @param int|float|string $current
	 * @return void
	 */
	public function setPaging($start, $end, $limit, $total, $current) {
		$this->mPageStart = intval($start);
		$this->mPageEnd = intval($end);
		$this->mPageLimit = intval($limit);
		$this->mCount = intval($total);
		$this->mPageCurrent = intval($current);
	}

	/**
	 * @return int|null
	 */
	public function pageStart() {
		return $this->mPageStart;
	}

	/**
	 * @return int|null
	 */
	public function pageEnd() {
		return $this->mPageEnd;
	}

	/**
	 * @return string
	 */
	public function pageInfo() {
		$offset = 0;
		if($this->mPageCurrent != 0) {	// this is needed as set the start correctly
			$offset = 1;
		}
		$s = max(1, $this->mPageCurrent * $this->mPageLimit + $offset);

		$st = ($s==1)? 0 : $s-1;  // this is needed to set end page correctly

		$e = min($st + $this->mPageLimit, $this->mCount);
		$t = $this->mCount;

		$this->startCount = $s;
		$this->endCount = $e;

		return sprintf("%s - %s of %s", $s, $e, $t);
	}

	/**
	 * @param int $offset
	 * @return int
	 */
	public function pageCurrent($offset=0) {
		return $this->mPageCurrent + $offset;
	}

	/**
	 * @return bool
	 */
	public function hasNextPage() {
		return ($this->mPageStart > 1);
	}

	/**
	 * @return bool
	 */
	public function hasPrevPage() {
		return ($this->mPageStart != $this->mPageEnd) && ($this->mPageEnd < $this->mCount);
	}

	/**
	 * @return int|null
	 */
	public function count() {
		return $this->mCount;
	}

	/**
	 * @param int $count
	 * @return void
	 */
	public function setCount($count) {
		$this->mCount = $count;
	}

	/**
	 * @return int|null
	 */
	public function unreadCount() {
		return $this->mUnreadCount;
	}

	/**
	 * @param int $unreadCount
	 * @return void
	 */
	public function setUnreadCount($unreadCount) {
		$this->mUnreadCount = $unreadCount;
	}

	/**
	 * @return int|null
	 */
	public function getStartCount() {
		return $this->startCount;
	}

	/**
	 * @return int|null
	 */
	public function getEndCount() {
		return $this->endCount;
	}
}

?>