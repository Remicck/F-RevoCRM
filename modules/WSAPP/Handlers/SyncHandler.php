<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

abstract class SyncHandler{

    // ユーザーは、Web サービス経由（Outlook など）では Users、Google 同期では Users_Record_Model が渡される
    /** @var Users|Users_Record_Model */
    protected $user;
    /** @var string アプリケーションキー（vtiger_wsapp.appkey） */
    protected $key;
    /** @var SyncServer */
    protected $syncServer;
    /** @var string */
    protected $syncModule;

    /**
     * @param string $module
     * @param mixed $token 前回同期した時刻（vtws_sync に渡す）
     * @param Users|Users_Record_Model $user
     * @return array<string, mixed>
     */
    abstract function get($module,$token,$user);
    /**
     * @param array<mixed> $element
     * @param Users|Users_Record_Model $user
     * @return array<string, mixed>
     */
    abstract function put($element,$user);
    /**
     * @param array<mixed> $element
     * @param Users|Users_Record_Model $user
     * @return mixed
     */
    abstract function map($element,$user);
    /**
     * @param array<mixed> $element
     * @return mixed
     */
    abstract function nativeToSyncFormat($element);
    /**
     * @param array<mixed> $element
     * @return array<mixed>
     */
    abstract function syncToNativeFormat($element);

}
?>
