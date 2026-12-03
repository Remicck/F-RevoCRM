<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/
require_once 'modules/WSAPP/synclib/models/SyncStateModel.php';

abstract class WSAPP_BaseConnector {

	/** @var WSAPP_SynchronizeController */
	protected $syncController;
	
	function __construct() {
		
	}
	
	// pull / push / updateSyncState は子クラスが引数付きで上書きする。
	// 親を引数なしで宣言していると PHP 8 ではシグネチャ不一致の致命的エラーになるため、
	// 子クラスが受け付ける引数に合わせて宣言する。
	/**
	 * @param WSAPP_SyncStateModel $syncStateModel
	 * @return mixed
	 */
	public function pull(WSAPP_SyncStateModel $syncStateModel){
		return false;
	}

	/**
	 * @param mixed $recordList
	 * @param mixed $syncStateOrUser 同期状態（WSAPP_SyncStateModel）またはユーザー。実装クラスによって異なる
	 * @return mixed
	 */
	public function push($recordList, $syncStateOrUser){
		return false;
	}

	/**
	 * @param string $type
	 * @param list<array{source: WSAPP_SyncRecordModel, target: WSAPP_SyncRecordModel}> $synchronizedRecords
	 * @param WSAPP_SyncStateModel $syncStateModel
	 * @return bool|void
	 */
	function postEvent($type, $synchronizedRecords, $syncStateModel){
		return false;
	}

	/**
	 * @param string $type
	 * @return bool
	 */
	function preEvent($type){
		return false;
	}

	/**
	 * @return string|null
	 */
	abstract function getName();

	/**
	 * @return WSAPP_SyncStateModel
	 */
	function getSyncState(){
		return new WSAPP_SyncStateModel();
	}
	/**
	 * @param WSAPP_SyncStateModel $syncStateModel
	 * @return mixed
	 */
	function updateSyncState(WSAPP_SyncStateModel $syncStateModel){

	}

	/**
	 * @return WSAPP_SynchronizeController
	 */
	function getSynchronizeController(){
		return $this->syncController;
	}

	/**
	 * @param WSAPP_SynchronizeController $syncController
	 * @return void
	 */
	function setSynchronizeController($syncController){
		$this->syncController = $syncController;
	}

	/*
	 * This will performs basic transformation between two records
	 * <params>
	 *		The sourece records refers to record which has data
	 *			Target record refers to record to which data has to be copied
	 *
	 */
	/**
	 * @template T of WSAPP_SyncRecordModel
	 * @param T $targetRecord
	 * @return T 渡された $targetRecord
	 */
	public function performBasicTransformations(WSAPP_SyncRecordModel $sourceRecord,WSAPP_SyncRecordModel $targetRecord){
		$targetRecord->setType($sourceRecord->getType())
				     ->setMode($sourceRecord->getMode())
					 ->setSyncIdentificationKey($sourceRecord->getSyncIdentificationKey());
		return $targetRecord;
	}

	/**
	 * @template T of WSAPP_SyncRecordModel
	 * @param T $sourceRecord
	 * @return T 渡された $sourceRecord
	 */
	public function performBasicTransformationsToSourceRecords(WSAPP_SyncRecordModel $sourceRecord, WSAPP_SyncRecordModel $targetRecord){
		$sourceRecord->setId($targetRecord->getId())
					->setModifiedTime($targetRecord->getModifiedTime());
		return $sourceRecord;
	}

	/**
	 * @template T of WSAPP_SyncRecordModel
	 * @param T $sourceRecord
	 * @return T 渡された $sourceRecord
	 */
	public function performBasicTransformationsToTargetRecords(WSAPP_SyncRecordModel $sourceRecord, WSAPP_SyncRecordModel $targetRecord){
		$sourceRecord->setId($targetRecord->get('_id'))
					->setModifiedTime($targetRecord->get('_modifiedtime'));
			
		return $sourceRecord;
	}
	
}
?>
