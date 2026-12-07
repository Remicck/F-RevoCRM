<?php

/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

// Google カレンダー同期（modules/Google/connectors/Calendar.php）の Unit テスト用スタブ。
// コネクタが静的に呼ぶ DB 依存のクラスを、DB を使わない代わりのクラスに置き換える。
// 本物のクラスと同名なので、プロセス分離したテストの中でだけ読み込むこと。

/**
 * Google_Utils_Helper（modules/Google/helpers/Utils.php）の代わり。
 * 同期の時刻と選んだカレンダーを DB ではなく静的プロパティで持つ。
 */
class Google_Utils_Helper
{
    /** @var string|false getSyncTime() が返す前回の同期時刻 */
    public static string|false $syncTime = false;

    /** getSelectedCalendarForUser() が返すカレンダー ID */
    public static string $selectedCalendar = 'primary';

    /** @var list<array{string, string|false}> updateSyncTime() に渡された（モジュール名, 時刻） */
    public static array $updatedSyncTimes = [];

    public static function reset(): void
    {
        self::$syncTime = false;
        self::$selectedCalendar = 'primary';
        self::$updatedSyncTimes = [];
    }

    public static function getSyncTime(string $sourceModule, mixed $user = false): string|false
    {
        return self::$syncTime;
    }

    public static function getSelectedCalendarForUser(mixed $user = false): string
    {
        return self::$selectedCalendar;
    }

    public static function updateSyncTime(string $sourceModule, string|false $modifiedTime = false, mixed $user = false): void
    {
        self::$updatedSyncTimes[] = [$sourceModule, $modifiedTime];
    }
}

/**
 * Google_Contacts_Model（modules/Google/models/Contacts.php）の代わり。
 *
 * カレンダーのコネクタは Google_Contacts_Model::vtigerFormat() を静的に呼ぶが、本物は
 * インスタンスメソッドのため PHP 8 では Error になる（ライブラリとは関係のない既存の不具合）。
 * ここではライブラリが返す値の扱いを固定したいので、本物と同じ変換をする静的メソッドで代用する。
 */
class Google_Contacts_Model
{
    public static function vtigerFormat(string $date): string
    {
        [$date, $timestring] = explode('T', $date);
        [$time] = explode('.', $timestring);

        return $date . ' ' . $time;
    }
}

/**
 * WSAPP_TargetConnector（modules/WSAPP/synclib/connectors/TargetConnector.php と
 * BaseConnector.php）の代わり。
 *
 * 本物の WSAPP_BaseConnector は pull() / push() を引数なしで宣言しているが、
 * Google_Calendar_Connector は引数を必須にして上書きしている。PHP 8 ではこの食い違いが
 * クラス宣言時の Fatal error になり、本物の親クラスのままでは読み込めない（ライブラリとは
 * 関係のない既存の不具合）。ここでは子と食い違わない宣言にし、コネクタが使うメソッドだけを
 * 本物と同じ中身で持つ。
 */
abstract class WSAPP_TargetConnector
{
    /** @var mixed */
    protected $syncController;

    public function __construct()
    {
    }

    /**
     * @param mixed $SyncState
     * @param mixed $user
     * @return mixed
     */
    abstract public function pull($SyncState, $user = false);

    /**
     * @param mixed $records
     * @param mixed $user
     * @return mixed
     */
    abstract public function push($records, $user);

    /**
     * @param mixed $sourceRecords
     * @param mixed $user
     * @return mixed
     */
    abstract public function transformToTargetRecord($sourceRecords, $user);

    /**
     * @return mixed
     */
    public function getSynchronizeController()
    {
        return $this->syncController;
    }

    /**
     * @param mixed $syncController
     */
    public function setSynchronizeController($syncController): void
    {
        $this->syncController = $syncController;
    }

    public function performBasicTransformations(WSAPP_SyncRecordModel $sourceRecord, WSAPP_SyncRecordModel $targetRecord): WSAPP_SyncRecordModel
    {
        $targetRecord->setType($sourceRecord->getType())
            ->setMode($sourceRecord->getMode())
            ->setSyncIdentificationKey($sourceRecord->getSyncIdentificationKey());
        return $targetRecord;
    }

    public function performBasicTransformationsToSourceRecords(WSAPP_SyncRecordModel $sourceRecord, WSAPP_SyncRecordModel $targetRecord): WSAPP_SyncRecordModel
    {
        $sourceRecord->setId($targetRecord->getId())
            ->setModifiedTime($targetRecord->getModifiedTime());
        return $sourceRecord;
    }

    public function performBasicTransformationsToTargetRecords(WSAPP_SyncRecordModel $sourceRecord, WSAPP_SyncRecordModel $targetRecord): WSAPP_SyncRecordModel
    {
        $sourceRecord->setId($targetRecord->get('_id'))
            ->setModifiedTime($targetRecord->get('_modifiedtime'));
        return $sourceRecord;
    }
}

// Calendar.php はファイルの先頭で vimport() により本物の TargetConnector.php を読み込む。
// vimport()（includes/Loader.php。composer の autoload.files で読み込み済み）は読み込んだ名前を
// Vtiger_Loader::$includeCache に覚えるので、上のスタブを読み込み済みとして登録しておく。
(static function (): void {
    $cache = new ReflectionProperty(Vtiger_Loader::class, 'includeCache');
    /** @var array<string, string> $included */
    $included = $cache->getValue();
    $included['~~/modules/WSAPP/synclib/connectors/TargetConnector.php'] = __FILE__;
    $cache->setValue(null, $included);
})();
