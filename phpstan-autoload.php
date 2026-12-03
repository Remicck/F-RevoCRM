<?php

/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

// PHPStan の --autoload-file で読み込む（composer.json の phpstan / phpstan:baseline スクリプトで指定）。
//
// phpstan.neon の bootstrapFiles は、解析（analyse）では必要になる直前まで実行が遅らされる。
// 一方、結果キャッシュの復元（前回から変わったファイルがあるとき）は bootstrap より前に
// クラスを探すため、そこで Vtiger_Loader::autoLoad が呼ばれて
// 「checkFileAccessForInclusion() 未定義」で解析が落ちることがあった（CI はキャッシュが無いので起きない）。
// --autoload-file は起動直後に実行されるため、ここで外せば結果キャッシュの復元にも効く。
//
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
