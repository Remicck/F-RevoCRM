<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
include_once dirname(__FILE__) . '/Query.php';

include_once 'include/Webservices/Query.php';

/**
 * @phpstan-import-type MobileDescribeInfo from Mobile_WS_Utils
 */
class Mobile_WS_QueryWithGrouping extends Mobile_WS_Query {
	
	/** @var string */
	private $queryModule;
	
	// 親（Mobile_WS_Query::processQueryResultRecord）と同じく参照渡しにしないと
	// PHP 8 ではシグネチャ不一致の致命的エラーになる。
	/**
	 * @param array<string, mixed> $record
	 * @param Users|false $user
	 * @return array<string, mixed>
	 */
	function processQueryResultRecord(&$record, $user) {
		parent::processQueryResultRecord($record, $user);

		if ($this->cachedDescribeInfo() === false) {
			/** @var MobileDescribeInfo $describeInfo */
			$describeInfo = vtws_describe($this->queryModule, $user);
			$this->cacheDescribeInfo($describeInfo);
		}
		$transformedRecord = $this->transformRecordWithGrouping($record, $this->queryModule);
		// Update entity fieldnames
		$transformedRecord['labelFields'] = $this->cachedEntityFieldnames($this->queryModule);
		return $transformedRecord;
	}
	
	function process(Mobile_API_Request $request) {
		/** @var string $queryModule */
		$queryModule = $request->get('module');
		$this->queryModule = $queryModule;
		return parent::process($request);
	}
}