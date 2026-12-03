<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
class ModComments_CommentsModel {
	/** @var TrackableObject|array<string, mixed> コメントの項目名 => 値（CRMEntity::$column_fields） */
	private $data;
	
	/** @var array<int|string, string|null> 所有者 ID => 名前 */
	static $ownerNamesCache = array();
	
	/**
	 * @param TrackableObject|array<string, mixed> $datarow コメントの項目名 => 値（CRMEntity::$column_fields）
	 */
	function __construct($datarow) {
		$this->data = $datarow;
	}
	
	/**
	 * @return string|null
	 */
	function author() {
		/** @var int|string $authorid */
		$authorid = $this->data['smcreatorid'];
		if(!isset(self::$ownerNamesCache[$authorid])) {
			self::$ownerNamesCache[$authorid] = getOwnerName($authorid);
		}
		return self::$ownerNamesCache[$authorid];
	}
	
	/**
	 * @return string
	 */
	function timestamp(){
		/** @var string|null $modifiedTime */
		$modifiedTime = $this->data['modifiedtime'];
		$date = new DateTimeField($modifiedTime);
		return $date->getDisplayDateTimeValue();
	}
	
	/**
	 * @return string
	 */
	function content() {
		/** @var string|null $content */
		$content = $this->data['commentcontent'];
		return decode_html($content);
	}
}