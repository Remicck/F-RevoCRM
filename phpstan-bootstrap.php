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

// Vtiger_Loader::autoLoad（includes/Loader.php で登録される実行時の自動読み込み）を PHPStan に使わせない。
// 使わせると、PHPStan がクラスの場所を探すたびにアプリのファイルを実際に include し、
// ファイル先頭の処理（vimport による古い Zend の読み込み、config.inc.php の
// memory_limit=512M の設定など）まで実行されて、解析が途中で落ちる。
// 外しても、クラスは phpstan.neon の解析対象・scanDirectories から静的に見つかる。
//
// PHPStan は起動時（vendor/autoload.php 読み込み直後）に登録済みの自動読み込みを
// $GLOBALS['__phpstanAutoloadFunctions'] に控え、解析対象のディレクトリより先にそれを使う。
// spl_autoload_unregister() では控えた一覧から消えないため、一覧のほうから取り除く。
// （PHPStan の内部実装に依存する。PHPStan 更新で解析が再び落ちたらここを疑う）
spl_autoload_unregister('Vtiger_Loader::autoLoad');
if (isset($GLOBALS['__phpstanAutoloadFunctions']) && is_array($GLOBALS['__phpstanAutoloadFunctions'])) {
    $GLOBALS['__phpstanAutoloadFunctions'] = array_values(array_filter(
        $GLOBALS['__phpstanAutoloadFunctions'],
        static fn ($autoloader): bool => !(is_string($autoloader) && strcasecmp($autoloader, 'Vtiger_Loader::autoLoad') === 0)
            && !(is_array($autoloader) && ($autoloader[0] ?? null) === 'Vtiger_Loader'),
    ));
}
