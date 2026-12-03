<?php

/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

// PHPStan bootstrap stub: only marks the PHPSTAN constant so action files can
// short-circuit top-level execution. Helper functions like php7_count() and
// vtranslate() are defined unconditionally by the main bootstrap chain
// (vtlib/Vtiger/Utils.php -> include/utils/VtlibUtils.php and
// includes/runtime/LanguageHandler.php), so pre-defining them here would cause
// "Cannot redeclare" fatals during PHPStan's bootstrap pass.
define('PHPSTAN', true);

// 後続の bootstrapFiles（vtlib/Vtiger/Utils.php）が config.inc.php を読み込み、その中の
// ini_set('memory_limit','512M') で PHPStan ワーカーのメモリ上限（--memory-limit の値）を
// 下げてしまう。巨大なファイルの解析で上限に達してワーカーが落ちるため、ここで先に一度だけ
// 読み込んで上限を元に戻す。config.php は config.inc.php を _once なしの include で読むため、
// config.inc.php だけでなく config.php ごと読んでおく（以降の *_once は読み込み済みとして飛ばされる）。
// CI などで config.inc.php が無い場合は、もともと上限を下げる処理も走らないので何もしない。
if (is_file(__DIR__ . '/config.inc.php')) {
    $phpstanMemoryLimit = ini_get('memory_limit');
    require_once __DIR__ . '/config.php';
    ini_set('memory_limit', (string) $phpstanMemoryLimit);
    unset($phpstanMemoryLimit);
}

// modules/Google/connectors/Oauth.php などは、設定ファイル（config.inc.php）で定義される
// $root_directory を前提に include/ を include_path に足してから Zend を読み込む。
// PHPStan 実行時は設定ファイルを読まないため、ここで同じ include_path を用意しておく。
set_include_path(__DIR__ . '/include' . PATH_SEPARATOR . get_include_path());

// Vtiger_Loader::autoLoad を PHPStan に使わせない処理は phpstan-autoload.php にある。
// --autoload-file（composer scripts で指定）で bootstrap より前に実行されるが、
// 並列解析のワーカーで確実に効かせるため、ここでも読み込んでおく（2 回実行しても害は無い）。
require_once __DIR__ . '/phpstan-autoload.php';
