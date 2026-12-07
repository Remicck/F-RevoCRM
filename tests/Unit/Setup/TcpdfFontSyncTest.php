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

namespace Tests\Unit\Setup;

use PHPUnit\Framework\TestCase;
use TcpdfFontSync;

require_once dirname(__DIR__, 3) . '/setup/composer/TcpdfFontSync.php';

/**
 * composer install 後に TCPDF のフォントを libraries/tcpdf/fonts/ へ写す処理（TcpdfFontSync）
 *
 *   1  無いファイルを写す（サブディレクトリも）
 *   2  同じ内容のファイルは写さない（2 回目は 0 件）
 *   3  内容が違うファイルは TCPDF 側で上書きする
 *   4  TCPDF に無いファイル（ume-tgo4 など）には触らない
 *   5  写し元が無ければ例外
 */
final class TcpdfFontSyncTest extends TestCase
{
    private string $tmpDir = '';

    protected function setUp(): void
    {
        $this->tmpDir = sys_get_temp_dir() . '/frevo_fontsync_' . uniqid('', true);
        mkdir($this->tmpDir . '/source/sub', 0700, true);
        mkdir($this->tmpDir . '/target', 0700, true);
        file_put_contents($this->tmpDir . '/source/helvetica.php', 'helvetica');
        file_put_contents($this->tmpDir . '/source/times.php', 'times-new');
        file_put_contents($this->tmpDir . '/source/sub/LICENSE', 'license');
        file_put_contents($this->tmpDir . '/target/times.php', 'times-old');
        file_put_contents($this->tmpDir . '/target/ume-tgo4.php', 'ume');
    }

    protected function tearDown(): void
    {
        $this->remove($this->tmpDir);
    }

    public function testCopiesMissingAndChangedFilesOnly(): void
    {
        $copied = TcpdfFontSync::sync($this->tmpDir . '/source', $this->tmpDir . '/target');

        self::assertSame(3, $copied);
        self::assertStringEqualsFile($this->tmpDir . '/target/helvetica.php', 'helvetica');
        self::assertStringEqualsFile($this->tmpDir . '/target/times.php', 'times-new');
        self::assertStringEqualsFile($this->tmpDir . '/target/sub/LICENSE', 'license');
        self::assertStringEqualsFile($this->tmpDir . '/target/ume-tgo4.php', 'ume');

        self::assertSame(0, TcpdfFontSync::sync($this->tmpDir . '/source', $this->tmpDir . '/target'));
    }

    public function testCreatesTargetDirectory(): void
    {
        $copied = TcpdfFontSync::sync($this->tmpDir . '/source', $this->tmpDir . '/new/fonts');

        self::assertSame(3, $copied);
        self::assertFileExists($this->tmpDir . '/new/fonts/sub/LICENSE');
    }

    public function testThrowsWhenSourceIsMissing(): void
    {
        $this->expectException(\RuntimeException::class);

        TcpdfFontSync::sync($this->tmpDir . '/missing', $this->tmpDir . '/target');
    }

    private function remove(string $path): void
    {
        if (is_file($path)) {
            unlink($path);

            return;
        }
        if (!is_dir($path)) {
            return;
        }
        foreach (scandir($path) ?: [] as $name) {
            if ($name !== '.' && $name !== '..') {
                $this->remove($path . '/' . $name);
            }
        }
        rmdir($path);
    }
}
