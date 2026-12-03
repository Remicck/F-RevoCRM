<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/
require_once 'include/fields/DateTimeField.php';
require_once 'modules/WSAPP/SyncServer.php';
require_once 'modules/WSAPP/Handlers/SyncHandler.php';
require_once 'modules/WSAPP/OutlookSyncServer.php';

Class OutlookHandler extends SyncHandler {

    /**
     * @param string $appkey
     */
    public function __construct($appkey){
        $this->syncServer = new OutlookSyncServer();
        $this->key = $appkey;
    }

    /**
     * @param string $module
     * @param mixed $token
     * @param Users|Users_Record_Model $user
     * @return array<string, mixed>
     */
    public function get($module,$token,$user){
        $this->syncModule = $module;
        $this->user = $user;
        $result = $this->syncServer->get($this->key,$module,$token,$user);
        $nativeForamtElementList = $result;
        $nativeForamtElementList['created'] = $this->syncToNativeFormat($result['created']);
        $nativeForamtElementList['updated'] = $this->syncToNativeFormat($result['updated']);
        return $nativeForamtElementList;
    }
    /**
     * @param array<array<string, mixed>> $element
     * @param Users|Users_Record_Model $user
     * @return array<string, mixed>
     */
    public function put($element,$user){
        $this->user = $user;
        $element = $this->nativeToSyncFormat($element);
        // 元はここで「$element == 'Events'」（配列と文字列の比較で常に偽）のときだけ、通知の時間を分から秒に
        // 直す convertReminderTimeToSecond() を呼んでいた。到達しないため、呼び出しとメソッドを消した
        return $this->syncServer->put($this->key,$element,$user);
    }
    /**
     * @param array<array<string, mixed>> $olMapElement
     * @param Users|Users_Record_Model $user
     * @return null
     */
    function map($olMapElement,$user){
        $this->user = $user;
        $element = $this->convertMapRecordsToSyncFormat($olMapElement);
        $this->syncServer->map($this->key,$element, $user);
        return null;
    }
    /**
     * @param array<array<string, mixed>> $element
     * @return list<array<string, mixed>>
     */
    function nativeToSyncFormat($element){
        $syncFormatElementList = array();
        // Outlook から送られたレコード（module はモジュール名、values は項目の値。削除のときは values が無い）
        /** @var array{module: string, values?: array<string, mixed>, ...<string, mixed>} $recordDetails */
        foreach($element as $recordDetails){
            if(!empty($recordDetails['values'])){
                $recordDetails['values'] = $this->convertRecordToSyncFormat($recordDetails['module'], $recordDetails['values']);
            }
            $syncFormatElementList[] = $recordDetails;
        }
        return $syncFormatElementList;
    }
    /**
     * @param array<array<string, mixed>> $recordList
     * @return list<array<string, mixed>>
     */
    function syncToNativeFormat($recordList){
        $nativeFormatRecordList = array();
        foreach($recordList as $record){
            $nativeFormatRecordList[] = $this->convertRecordToNativeFormat($this->syncModule, $record);
        }
        return $nativeFormatRecordList;
    }

    /**
     * @param mixed $module
     * @param array<string, mixed> $record
     * @return array<string, mixed>
     */
    private function convertRecordToSyncFormat($module,$record){
        if($module == 'Events' || $module =='Calendar'){
            // Outlook の開始・終了の日時（文字列）
            /** @var string $startTime */
            $startTime = $record['start_time'];
            /** @var string $endTime */
            $endTime = $record['end_time'];
            $dateFormat = "Y-m-d";
            $timeFormat = "H:i:s";

            $record['date_start'] = date($dateFormat,(int) strtotime($startTime));
            $record['time_start'] = date($timeFormat,(int) strtotime($startTime));

            $record['due_date'] = date($dateFormat,(int) strtotime($endTime));
            // Because there is no end time for Task module
            if($module == 'Events')
                $record['time_end'] = date($timeFormat,(int) strtotime($endTime));

            $record['duration_hours'] = date('H',(strtotime($endTime)-strtotime($startTime)));
            $record['duration_minutes'] = date('i',(strtotime($endTime)-strtotime($startTime)));
	
        }
        $record['modifiedtime'] = $record['utclastmodifiedtime'];
        return $record;
    }

    /**
     * @param string $module
     * @param array<string, mixed> $record
     * @return array<string, mixed>
     */
    private function convertRecordToNativeFormat($module, $record){
        if($module == 'Events'){
            // webservice 形式の活動の項目の値（文字列）
            /** @var array{date_start: string, time_start: string, due_date: string, time_end: string} $dateTimeValues */
            $dateTimeValues = $record;
            $record['start_time'] = $dateTimeValues['date_start']." ".$dateTimeValues['time_start'];
            $record['end_time'] = $dateTimeValues['due_date']." ".$dateTimeValues['time_end'];
        } else if($module == 'Calendar') {
            $dformat = "Y-m-d H:i:s";
            // webservice 形式の ToDo の項目の値（文字列）
            /** @var array{date_start: string, time_start: string, due_date: string} $dateTimeValues */
            $dateTimeValues = $record;
            $record['start_time'] = date($dformat,(int) strtotime($dateTimeValues['date_start']." ".$dateTimeValues['time_start']));
            $record['end_time'] = date($dformat,(int) strtotime($dateTimeValues['due_date']));

            /**
             * convert the start time to user time zone as outlook does not take the datetime in utc
             * Because, in Outlook , there is no time field for Tasks 
             */
            $oldDateFormat = $this->user->date_format;
            $this->user->date_format = 'yyyy-mm-dd';
            $dateTimeField = new DateTimeField($record['start_time']);
            $record['start_time'] = $dateTimeField->getDisplayDateTimeValue($this->user);
        }
        return $record;
    }
    
    /**
     * @param array<array<string, mixed>> $elements
     * @return array{create: array<int|string, array{serverid: mixed, modifiedtime: mixed, _modifiedtime: mixed}>, delete: list<int|string>, update: array<int|string, array{serverid: mixed, modifiedtime: mixed, _modifiedtime: mixed}>}
     */
    private function convertMapRecordsToSyncFormat($elements){
        $syncMapFormatElements = array();
        $syncMapFormatElements['create'] = array();
        $syncMapFormatElements['delete'] = array();
        $syncMapFormatElements['update'] = array();
        
        // Outlook から送られた対応付け（clientid は Outlook 側の ID。削除のときは values が無い）
        /** @var array{mode: string, clientid: int|string, values?: array{serverid: mixed, modifiedtime: mixed, _modifiedtime: mixed}} $olElement */
        foreach($elements as $olElement){
            if($olElement['mode']=="create"){
                $syncMapFormatElements['create'][$olElement['clientid']] = $olElement['values'];
            }
            else if($olElement['mode']=="update"){
                $syncMapFormatElements['update'][$olElement['clientid']] = $olElement['values'];
            }
            else if($olElement['mode']=="delete"){
                $syncMapFormatElements['delete'][] = $olElement['clientid'];
            }
        }
        return $syncMapFormatElements;
    }






}

?>
