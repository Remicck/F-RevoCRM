<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

/**
 * log4php.properties を読み、ロガー名ごとの設定（レベル・出力先・残す日数）を持つ。
 *
 * @phpstan-import-type LoggerConfig from Logger
 */
class LoggerPropertyConfigurator {

	/** @var LoggerPropertyConfigurator|false */
	static $singleton = false;
	/** @var array<string, LoggerConfig> */
	public $types;
	/** @var array<string, mixed> */
	public $appenders;

	function __construct() {
	}
	
	/**
	 * @param string $configfile
	 * @return void
	 */
	function configure($configfile) {
		/** @var array<string, string>|false $configinfo */
		$configinfo = parse_ini_file($configfile);
		if ($configinfo === false) {
			$configinfo = array();
		}
		
		$types = array();
		$appenders = array();
		
		foreach($configinfo as $k=>$v) {
			if(preg_match("/log4php.rootLogger/i", $k, $m)) {
				$name = 'ROOT';
				list($level, $appender) = explode(',', $v);
				$types[$name] = array(
					'level' => $level,
					'MaxBackupIndex' => $configinfo['log4php.appender.'.$appender.'.MaxBackupIndex'],
					'File' => $configinfo['log4php.appender.'.$appender.'.File'],
				);
			}
			if(preg_match("/log4php.logger.(.*)/i", $k, $m)) {
				$name = $m[1];
				list($level, $appender) = explode(',', $v);
				$types[$name] = array(
					'level' => $level,
					'MaxBackupIndex' => $configinfo['log4php.appender.'.$appender.'.MaxBackupIndex'],
					'File' => $configinfo['log4php.appender.'.$appender.'.File'],
				);
			}
			
		}
		
		$this->types = $types;
		$this->appenders = $appenders;		
	}

	/**
	 * @param string $type ロガー名。設定に無ければ ROOT の設定を返す
	 * @return LoggerConfig
	 */
	function getConfigInfo($type) {
		if(isset($this->types[$type])) {
			$typeinfo = $this->types[$type];
			return $typeinfo;
		} else {
			return $this->types['ROOT'];
		}
	}
	
	/**
	 * @return LoggerPropertyConfigurator
	 */
	static function getInstance() {
		if (!self::$singleton) self::$singleton = new self();
		return self::$singleton;
	}
}
?>
