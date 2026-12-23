<?php

declare(strict_types=1);

namespace Tests\Unit\Vtlib;

use PHPUnit\Framework\TestCase;
use Vtiger_Unzip;
use Vtiger_Zip;

require_once dirname(__DIR__, 3) . '/vtlib/Vtiger/Zip.php';
require_once dirname(__DIR__, 3) . '/vtlib/Vtiger/Unzip.php';

/**
 * PHP 標準 ZipArchive に移行した Vtiger_Zip / Vtiger_Unzip の往復動作を検証する。
 */
final class ZipUnzipTest extends TestCase
{
    private string $tempDir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tempDir = sys_get_temp_dir() . '/frevocrm_zip_test_' . bin2hex(random_bytes(4));
        mkdir($this->tempDir, 0755, true);
    }

    protected function tearDown(): void
    {
        $this->removeDirectory($this->tempDir);
        parent::tearDown();
    }

    public function testZipAndUnzipRoundTripWithFilesDirectoryAndStringExtraction(): void
    {
        $srcDir = $this->tempDir . '/src';
        mkdir($srcDir . '/sub', 0755, true);
        file_put_contents($srcDir . '/manifest.xml', '<module>test</module>');
        file_put_contents($srcDir . '/sub/hello.txt', 'こんにちは世界');

        $zipPath = $this->tempDir . '/archive.zip';
        $zip = new Vtiger_Zip($zipPath);
        $this->assertTrue($zip->addFile($srcDir . '/manifest.xml', 'manifest.xml'));
        $zip->copyDirectoryFromDisk($srcDir . '/sub', 'pkg/sub');
        $this->assertTrue($zip->save());
        $this->assertFileExists($zipPath);

        $unzip = new Vtiger_Unzip($zipPath);
        $list = $unzip->getList();
        $this->assertArrayHasKey('manifest.xml', $list);
        $this->assertArrayHasKey('pkg/sub/hello.txt', $list);
        $this->assertTrue($unzip->checkFileExistsInRootFolder('manifest.xml'));
        $this->assertFalse($unzip->checkFileExistsInRootFolder('missing.xml'));

        // targetFileName=false のとき文字列を返す (PackageImport 互換)
        $this->assertSame('<module>test</module>', $unzip->unzip('manifest.xml'));

        // unzipAllEx での include / renamePaths
        $extractDir = $this->tempDir . '/extracted';
        mkdir($extractDir, 0755, true);
        $unzip->unzipAllEx(
            $extractDir,
            ['include' => ['pkg/sub/']],
            ['pkg/sub' => 'renamed']
        );
        $unzip->close();

        $this->assertFileExists($extractDir . '/renamed/hello.txt');
        $this->assertSame('こんにちは世界', file_get_contents($extractDir . '/renamed/hello.txt'));
        $this->assertFileDoesNotExist($extractDir . '/manifest.xml');
    }

    private function removeDirectory(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }
        $items = scandir($dir);
        if ($items === false) {
            return;
        }
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $dir . '/' . $item;
            if (is_dir($path)) {
                $this->removeDirectory($path);
            } else {
                @unlink($path);
            }
        }
        @rmdir($dir);
    }
}
