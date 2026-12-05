<?php

declare(strict_types=1);

namespace Tests\Unit\Import\Readers;

use Import_CSVReader_Reader;
use PHPUnit\Framework\TestCase;
use TypeError;
use Vtiger_Request;

require_once dirname(__DIR__, 4) . '/tests/Support/VtigerActionTestSupport.php';
require_once dirname(__DIR__, 4) . '/modules/Import/readers/FileReader.php';
require_once dirname(__DIR__, 4) . '/modules/Import/readers/CSVReader.php';

/**
 * インポートの CSV の先頭行の読み込み（Import_CSVReader_Reader::getFirstRowData()）の特性テスト。
 * ファイルの代わりにメモリ上の CSV を読む。コンストラクタは DB（モジュールの取得）を使うため通さない。
 * bootstrap が include/utils/utils.php（decode_html() を含む）を読み込み済み。
 */
final class CSVReaderFirstRowTest extends TestCase
{
    private function createReader(string $csv): Import_CSVReader_Reader
    {
        $handle = fopen('php://memory', 'r+');
        self::assertNotFalse($handle);
        fwrite($handle, $csv);
        rewind($handle);
        $reader = new class ($handle) extends Import_CSVReader_Reader {
            /** @var resource */
            private $handle;

            /**
             * @param resource $handle
             */
            public function __construct($handle)
            {
                $this->handle = $handle;
            }

            /**
             * @return resource
             */
            public function getFileHandler()
            {
                return $this->handle;
            }
        };
        $values = ['file_encoding' => 'UTF-8', 'delimiter' => ','];
        $reader->request = new Vtiger_Request($values, $values);
        return $reader;
    }

    public function test_見出しと1行目を組み合わせる(): void
    {
        $GLOBALS['default_charset'] = 'UTF-8';
        $reader = $this->createReader("\xEF\xBB\xBF\"name\",\"phone\"\n\"山田\",\"03-0000\"\n");
        $this->assertSame(['name' => '山田', 'phone' => '03-0000'], $reader->getFirstRowData(true));
    }

    public function test_見出しが無いときは1行目を列番号で返す(): void
    {
        $GLOBALS['default_charset'] = 'UTF-8';
        $reader = $this->createReader("\"<b>x</b>\",y\n1,2\n");
        // 値は cleanUpCsvValue() で HTML のタグを外す
        $this->assertSame([0 => 'x', 1 => 'y'], $reader->getFirstRowData(false));
    }

    public function test_先頭が空行のときはTypeErrorで止まる(): void
    {
        $GLOBALS['default_charset'] = 'UTF-8';
        $reader = $this->createReader("\na,b\n1,2\n");
        $this->expectException(TypeError::class);
        $reader->getFirstRowData(true);
    }
}
