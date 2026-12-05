<?php

declare(strict_types=1);
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

namespace Tests\Unit\Install;

use PHPUnit\Framework\TestCase;

/**
 * 新規インストールで旧スマホアプリ向け API（Mobile モジュール）を登録しないことの検証。
 *
 * modules/Mobile は削除した。既存環境の登録は setup/migration/scripts の
 * 20261205160627_remove_mobile_module.php が外すが、新規インストールは初期データ側に
 * 残っていると、存在しないモジュールが登録された状態で始まる。
 *
 *   - setup/sql/dump_firstinstall.sql（setup/setup.sh が投入する初期データ）
 *   - Install_Utils_Model::initSchemas()（Web インストーラがモジュールを入れる処理）
 *
 * DB を使わず定義ファイルを直接読むため Unit に置く。
 */
final class MobileModuleNotInstalledTest extends TestCase
{
    private function readSource(string $relativePath): string
    {
        $contents = file_get_contents(dirname(__DIR__, 3) . '/' . $relativePath);
        self::assertIsString($contents, $relativePath . ' が読み込めない');

        return $contents;
    }

    public function testFirstInstallDumpDoesNotRegisterMobile(): void
    {
        $sql = $this->readSource('setup/sql/dump_firstinstall.sql');

        self::assertDoesNotMatchRegularExpression("/\\(\\d+,'Mobile',/", $sql, 'vtiger_tab に Mobile が残っている');
        self::assertStringNotContainsString('modules/Mobile/', $sql, 'Mobile の Web サービス操作が残っている');
        self::assertStringNotContainsString("'mobile.", $sql, 'mobile.* の Web サービス操作が残っている');
        self::assertStringNotContainsString('vtiger_mobile_alerts', $sql);
    }

    public function testWebInstallerDoesNotInstallMobilePackage(): void
    {
        $source = $this->readSource('modules/Install/models/Utils.php');

        self::assertStringNotContainsString('Mobile.zip', $source);
        self::assertFileDoesNotExist(dirname(__DIR__, 3) . '/packages/vtiger/mandatory/Mobile.zip');
    }
}
