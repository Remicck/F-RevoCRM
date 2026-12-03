<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

require_once 'include/Webservices/GetUpdates.php';
require_once 'modules/WSAPP/Utils.php';

/**
 * @param string $key
 * @param string|null $module
 * @param mixed $token
 * @param Users|Users_Record_Model $user
 * @return array<string, mixed>
 */
function wsapp_get ($key, $module, $token, $user) {
    $name = wsapp_getApplicationName($key);
    if ($name) {
        $handlerDetails = wsapp_getHandler($name);
        require_once $handlerDetails['handlerpath'];
        // vtiger_wsapp_handlerdetails に登録した同期ハンドラ（SyncHandler の子クラス）
        /** @var SyncHandler $handler */
        $handler = new $handlerDetails['handlerclass']($key);
        return $handler->get($module,$token,$user);
    }
    return array();
}
