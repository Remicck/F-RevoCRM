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
require_once 'modules/WSAPP/SyncServer.php';
require_once 'modules/WSAPP/Handlers/SyncHandler.php';

class WSAPP_VtigerSyncEventHandler extends SyncHandler{

	/** @var array<int|string, mixed> クライアント側 ID => 同期識別キー */
	private $putOperationClientIdAndSyncKeyMapping = array();

	/**
	 * @param string $appkey
	 */
	function __construct($appkey){
        $this->syncServer = $this->getSyncServerInstance();
        $this->key = $appkey;
    }

	/**
	 * @return SyncServer
	 */
	public function getSyncServerInstance(){
		return new SyncServer();
	}

	 /**
	  * @param string $module
	  * @param mixed $token
	  * @param Users|Users_Record_Model $user
	  * @return array<string, mixed>
	  */
	 public function get($module, $token, $user) {
		$this->syncModule = $module;
        $this->user = $user;
        $result = $this->syncServer->get($this->key,$module,$token,$user);
		$nativeForamtElementList = $result;
        $nativeForamtElementList['created'] = $this->syncToNativeFormat($result['created']);
        $nativeForamtElementList['updated'] = $this->syncToNativeFormat($result['updated']);
		$nativeForamtElementList['deleted'] = $this->convertedDeletedRecordToNativeFormat($result['deleted']);
        return $nativeForamtElementList;
	 }

	 /**
	  * @param list<array<string, mixed>> $element
	  * @param Users|Users_Record_Model $user
	  * @return array<string, mixed>
	  */
	 public function put($element,$user){
		$this->user = $user;
        $this->storeClientIdAndSynkeyMapping($element);
	    $values = $this->syncServer->put($this->key,$element,$user);
		$nativeForamtElementList = $values;
        $nativeForamtElementList['created'] = $this->syncToNativeFormat($values['created']);
        $nativeForamtElementList['updated'] = $this->syncToNativeFormat($values['updated']);
		$nativeForamtElementList['deleted'] = $this->convertedDeletedRecordToNativeFormat($values['deleted']);
		if (array_key_exists('skipped', $values)) {
			$nativeForamtElementList['skipped'] = $this->convertSkippedRecordsToNativeFormat($values['skipped']);
		}
		return $nativeForamtElementList;
	 }

	 /**
	  * @param array{create: array<array{serverid: mixed, modifiedtime: mixed, _modifiedtime: mixed}>, update: array<array{serverid: mixed, modifiedtime: mixed, _modifiedtime: mixed}>, delete: list<int|string>} $olMapElement
	  * @param Users|Users_Record_Model $user
	  * @return null
	  */
	 public function map($olMapElement,$user){
		$this->user = $user;
        $this->syncServer->map($this->key,$olMapElement, $user);
        return null;
	 }

	 /**
	  * @param array<mixed> $element
	  * @return void
	  */
	 public function nativeToSyncFormat($element){

	 }

	 /**
	  * @param array<array<string, mixed>> $recordList
	  * @return list<array<string, mixed>>
	  */
	 public function syncToNativeFormat($recordList){
		$nativeFormatRecordList = array();
		foreach($recordList as $record){
			$nativeRecord = $record;
			$nativeRecord['id'] = $record['_id'];
			$nativeRecord['_id'] = $record['id'];
			$nativeRecord['modifiedtime'] = $record['_modifiedtime'];
			$nativeRecord['_modifiedtime'] = $record['modifiedtime'];
			//restoring the synckey which will help synchronize controller to identify the record
			/** @var int|string $clientRecordId クライアント側の ID（SyncServer::put() が id に入れる） */
			$clientRecordId = $record['id'];
			$nativeRecord['_syncidentificationkey'] = $this->putOperationClientIdAndSyncKeyMapping[$clientRecordId];
			$nativeFormatRecordList[] = $nativeRecord;
        }
        return $nativeFormatRecordList;
	 }

	 /**
	  * @param array<int|string|null> $deletedRecords
	  * @return list<array{_id: int|string|null, _syncidentificationkey: mixed}>
	  */
	 public function convertedDeletedRecordToNativeFormat($deletedRecords){
		 $nativeDeletedRecordFormat = array();
         foreach($deletedRecords as $deletedRecord){
			 $deletedRecordResponse = array();
			 $deletedRecordResponse['_id'] = $deletedRecord;
			 $deletedRecordResponse['_syncidentificationkey'] = $this->putOperationClientIdAndSyncKeyMapping[$deletedRecord];
			 $nativeDeletedRecordFormat[] = $deletedRecordResponse;
		 }
		 return $nativeDeletedRecordFormat;
	 }

	 /**
	  * Keeps the mapping of client id and synckey
	  * @param list<array<string, mixed>> $records
	  * @return void
	  */
	 public function storeClientIdAndSynkeyMapping($records){
		 foreach($records as $record){
             /** @var int|string|null $clientRecordId クライアント側の ID（WSAPP_SyncRecordModel::getId()） */
             $clientRecordId = $record['id'];
             if(!empty($record['values'])){
                /** @var array<string, mixed> $recordValues */
                $recordValues = $record['values'];
                $this->putOperationClientIdAndSyncKeyMapping[$clientRecordId] = $recordValues['_syncidentificationkey'];
             } else{
                $this->putOperationClientIdAndSyncKeyMapping[$clientRecordId] = $record['_syncidentificationkey']; 
             }
		 }
	 }

	 /**
	  * @param list<array<string, mixed>> $skippedRecords
	  * @return list<array<string, mixed>>
	  */
	 public function convertSkippedRecordsToNativeFormat($skippedRecords) {
		$nativeSkippedRecordFormat = array();
		foreach ($skippedRecords as $skippedRecord) {
			$skippedRecordResponse = $skippedRecord;
			/** @var array<string, mixed> $skippedSourceRecord 同期できなかったレコード */
			$skippedSourceRecord = $skippedRecord['record'];
			$skippedRecordResponse['_syncidentificationkey'] = $skippedSourceRecord['_syncidentificationkey'];
			$nativeSkippedRecordFormat[] = $skippedRecordResponse;
		}
		return $nativeSkippedRecordFormat;
	}
}
?>
