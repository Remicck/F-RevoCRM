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

	protected $mName;
	protected $mCount;
	protected $mUnreadCount;
	protected $mMails;
	protected $mPageCurrent;
	protected $mPageStart;
	protected $mPageEnd;
	protected $mPageLimit;
	protected $mMailIds;
	protected $startCount;
	protected $endCount;

	/**
	 * @param string $name
	 */
	public function __construct($name='') {
		$this->setName($name);
	}

	public function name($prefix='') {
		$endswith = false;
		if (!empty($prefix)) {
			$endswith = (strrpos($prefix, $this->mName) === strlen($prefix)-strlen($this->mName));
		}
		if ($endswith) {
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

	public function mails() {
		return $this->mMails;
	}

	public function mailIds(){
		return $this->mMailIds;
	}

	/**
	 * @return void
	 */
	public function setMailIds($ids){
		$this->mMailIds = $ids;
	}

	/**
	 * @param list<MailManager_Message_Model> $mails
	 * @return void
	 */
	public function setMails($mails) {
		$this->mMails = $mails;
	}

	/**
	 * @param int $start
	 * @param int $end
	 * @param int $limit
	 * @param int $total
	 * @param int $current
	 * @return void
	 */
	public function setPaging($start, $end, $limit, $total, $current) {
		$this->mPageStart = intval($start);
		$this->mPageEnd = intval($end);
		$this->mPageLimit = intval($limit);
		$this->mCount = intval($total);
		$this->mPageCurrent = intval($current);
	}

	public function pageStart() {
		return $this->mPageStart;
	}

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

	public function count() {
		return $this->mCount;
	}

	/**
	 * @return void
	 */
	public function setCount($count) {
		$this->mCount = $count;
	}

	public function unreadCount() {
		return $this->mUnreadCount;
	}

	/**
	 * @return void
	 */
	public function setUnreadCount($unreadCount) {
		$this->mUnreadCount = $unreadCount;
	}

	public function getStartCount() {
		return $this->startCount;
	}

	public function getEndCount() {
		return $this->endCount;
	}
}

?>