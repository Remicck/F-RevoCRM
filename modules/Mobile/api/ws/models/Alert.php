<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
abstract class Mobile_WS_AlertModel {
	
	/** @var int|string */
	var $alertid;    // Unique id refering the instance
	/** @var string */
	var $name;       // Name of the alert - should be unique to make it easy on client side
	/** @var string|null */
	var $moduleName; // If alert is targeting module record count, this should be set along with $recordsLinked 
	/** @var int */
	var $refreshRate;// Recommended lookup rate in SECONDS
	/** @var string */
	var $description;// Describe the purpose of alert to client
	/** @var bool */
	var $recordsLinked;// TRUE if message is based on records of module, FALSE otherwise
	
	/** @var Users */
	protected $user;
	
	function __construct() {
		$this->recordsLinked = true;
	}
	
	/**
	 * @param Users $userInstance
	 * @return void
	 */
	function setUser($userInstance) {
		$this->user = $userInstance;
	}
	
	/**
	 * @return Users
	 */
	function getUser() {
		return $this->user;
	}
	
	/**
	 * @return array{alertid: string, name: string, category: string, refreshRate: int, description: string, recordsLinked: bool}
	 */
	function serializeToSend() {
		$category = $this->moduleName;
		if (empty($category)) {
			$category = "General";
		}
		return array(
			'alertid' => (string)$this->alertid,
			'name' => $this->name,
			'category' => $category,
			'refreshRate'=> $this->refreshRate,
			'description'=> $this->description,
			'recordsLinked'=> $this->recordsLinked
		);
	}
	
	/**
	 * @return string|false
	 */
 	abstract function query();
	/**
	 * @return list<mixed>|false
	 */
	abstract function queryParameters();
	
	/**
	 * @return string
	 */
	function message() {
		return (string) $this->executeCount();
	}
	
	/*function execute() {
		global $adb;
		$result = $adb->pquery($this->query(), $this->queryParameters());
		return $result;
	}*/
	
	/**
	 * @return int|string
	 */
	function executeCount() {
		global $adb;
		$result = $adb->pquery($this->countQuery(), $this->queryParameters());
		return $adb->query_result($result, 0, 'count');
	}
	
	// Function provided to enable sub-classes to over-ride in case required 
	/**
	 * @return string
	 */
	protected function countQuery() {
		return Vtiger_Functions::mkCountQuery($this->query());
	}
	
	/**
	 * @return list<Mobile_WS_AlertModel>
	 */
	static function models() {
		global $adb;
		
		$models = array();
		$handlerResult = $adb->pquery("SELECT * FROM vtiger_mobile_alerts WHERE deleted = 0", array());
		if ($adb->num_rows($handlerResult)) {
			while ($handlerRow = $adb->fetch_array($handlerResult)) {
				$handlerPath = $handlerRow['handler_path'];
				if (file_exists($handlerPath)) {
					checkFileAccessForInclusion($handlerPath);
					include_once $handlerPath;
					/** @var Mobile_WS_AlertModel $alertModel */
					$alertModel = new $handlerRow['handler_class'];
					$alertModel->alertid = $handlerRow['id'];
					$models[] = $alertModel; 
				}
			}
		}
		return $models;
	}
	
	/**
	 * @param mixed $alertid リクエストの値（alertid と == で比べる）
	 * @return Mobile_WS_AlertModel|false
	 */
	static function modelWithId($alertid) {
		$models = self::models();
		foreach($models as $model) {
			if ($model->alertid == $alertid) return $model;
		}
		return false;
	}
}

