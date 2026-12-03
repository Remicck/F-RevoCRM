<?php
/*+*******************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ******************************************************************************/
require_once("include/events/SqlResultIterator.inc");
class VTExpressionsManager{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var PearDatabase */
	public $adb;

	/**
	 * @param PearDatabase $adb
	 */
	function __construct($adb){
		$this->adb = $adb;
	}

	/** Caching logic **/
	/** @var array<string, mixed> */
	private static $cache = array();
	/**
	 * @param string $key
	 * @param mixed $value
	 * @return void
	 */
	static function addToCache($key, $value) {
		 self::$cache[$key] = $value;
	}
	/**
	 * @param string $key
	 * @return mixed キャッシュに無いときは false
	 */
	static function fromCache($key) {
		if(isset(self::$cache[$key])) return self::$cache[$key];
		return false;
	}
	/**
	 * @return void
	 */
	static function clearCache() {
		self::$cache = array();
	}
	/**
	 * END *
	 * @param string $moduleName
	 * @return array<string, string> 項目名 => ラベル
	 */

	function fields($moduleName){
		global $current_user;
		/** @var array{fields: list<array{name: string, label: string}>} $result vtws_describe() の結果（必要な部分だけ） */
		$result = vtws_describe($moduleName, $current_user);
		$fields = $result['fields'];
		$arr = array();
		foreach($fields as $field){
			$arr[$field['name']] = $field['label'];
		}
		return $arr;
	}

	/**
	 * @return array<string, string>
	 */
	function expressionFunctions() {
		return array('concat' => 'concat(a,b)', 'time_diffdays(a,b)' => 'time_diffdays(a,b)', 'time_diffdays(a)' => 'time_diffdays(a)', 'time_diff(a,b)' => 'time_diff(a,b)','time_diff(a)' => 'time_diff(a)',
			'add_days' => 'add_days(datefield, noofdays)', 'sub_days' => 'sub_days(datefield, noofdays)', 'add_time(timefield, minutes)' => 'add_time(timefield, minutes)', 'sub_time(timefield, minutes)' => 'sub_time(timefield, minutes)','age' => "get_age(date)",
			'today' => "get_date('today')", 'tomorrow' => "get_date('tomorrow')",  'yesterday' => "get_date('yesterday')", 'power(base,exponential)' => "power(base,exponential)");
	}
}

?>