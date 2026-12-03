<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

include_once dirname(__FILE__) . '/Block.php';

class Mobile_UI_ModuleRecordModel {
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var array<string, mixed> */
	public $data;

	/** @var int|string */
	private $_id;
	/** @var array<string, Mobile_UI_BlockModel> */
	private $_blocks = array();
	
	/**
	 * @param array<string, mixed> $recordData
	 * @return void
	 */
	function initData($recordData) {
		$this->data = $recordData;
		if (isset($recordData['blocks'])) {
			$blocks = Mobile_UI_BlockModel::buildModelsFromResponse($recordData['blocks']);
			foreach($blocks as $block) {
				$this->_blocks[$block->label()] = $block;
			}
		}
	}
	
	/**
	 * @param int|string $newId
	 * @return void
	 */
	function setId($newId) {
		$this->_id = $newId;
	}
	
	/**
	 * @return mixed
	 */
	function id() {
		return $this->data['id'];
	}
	
	/**
	 * @return mixed
	 */
	function label() {
		return $this->data['label'];
	}
	
	/**
	 * @return array<string, Mobile_UI_BlockModel>
	 */
	function blocks() {
		return $this->_blocks;
	}
	
	/**
	 * @param array<string, mixed> $recordData
	 * @return Mobile_UI_ModuleRecordModel
	 */
	static function buildModelFromResponse($recordData) {
		$instance = new self();
		$instance->initData($recordData);
		return $instance;
	}
	
	/**
	 * @param iterable<array<string, mixed>> $records
	 * @return list<Mobile_UI_ModuleRecordModel>
	 */
	static function buildModelsFromResponse($records) {
		$instances = array();
		foreach($records as $recordData) {
			$instance = new self();
			$instance->initData($recordData);
			$instances[] = $instance;
		}
		return $instances;
	}
	
}