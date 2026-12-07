<?php

/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

/*
 * composer install / update の後に TCPDF のフォントを libraries/tcpdf/fonts/ へ写す。
 * composer.json の post-install-cmd / post-update-cmd から呼ぶ。手で実行してもよい:
 *
 *   php setup/composer/sync_tcpdf_fonts.php
 */

require_once __DIR__ . '/TcpdfFontSync.php';

$root = dirname(__DIR__, 2);
$copied = TcpdfFontSync::sync($root . '/vendor/tecnickcom/tcpdf/fonts', $root . '/libraries/tcpdf/fonts');
echo 'TCPDF のフォントを libraries/tcpdf/fonts/ に写しました（' . $copied . ' 件）' . PHP_EOL;
