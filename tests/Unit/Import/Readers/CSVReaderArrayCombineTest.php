<?php

declare(strict_types=1);

namespace Tests\Unit\Import\Readers;

use Import_CSVReader_Reader;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

require_once dirname(__DIR__, 4) . '/tests/Support/VtigerActionTestSupport.php';
require_once dirname(__DIR__, 4) . '/modules/Import/readers/FileReader.php';
require_once dirname(__DIR__, 4) . '/modules/Import/readers/CSVReader.php';

/**
 * インポートの CSV の見出しと値の組み合わせ（Import_CSVReader_Reader::arrayCombine()）の特性テスト。
 * 同じ見出しには (2)・(3) を付け、文字コードの変換に失敗した見出し（false）は配列のキー 0 として扱う。
 * コンストラクタは DB（モジュールの取得）を使うため通さない。
 */
final class CSVReaderArrayCombineTest extends TestCase
{
    private function createReader(): Import_CSVReader_Reader
    {
        return (new ReflectionClass(Import_CSVReader_Reader::class))->newInstanceWithoutConstructor();
    }

    /**
     * 重なった見出しを初めて数えるとき、元のコードは未設定の数（$dup）を読むので警告が出る。その警告を集めて返す。
     *
     * @param array<int, string|false> $keys
     * @param array<int, string|false> $values
     * @return array{0: array<int|string, string|false>, 1: list<string>}
     */
    private function combineCollectingWarnings(array $keys, array $values): array
    {
        $warnings = [];
        set_error_handler(static function (int $errno, string $errstr) use (&$warnings): bool {
            $warnings[] = $errstr;
            return true;
        }, E_WARNING);
        try {
            $result = $this->createReader()->arrayCombine($keys, $values);
        } finally {
            restore_error_handler();
        }
        return [$result, $warnings];
    }

    public function test_見出しと値を組み合わせる(): void
    {
        $this->assertSame(
            ['name' => '山田', 'phone' => '03-0000'],
            $this->createReader()->arrayCombine(['name', 'phone'], ['山田', '03-0000'])
        );
    }

    public function test_同じ見出しには番号を付ける(): void
    {
        [$result, $warnings] = $this->combineCollectingWarnings(['name', 'name', 'name'], ['a', 'b', 'c']);
        $this->assertSame(['name' => 'a', 'name(2)' => 'b', 'name(3)' => 'c'], $result);
        $this->assertSame(['Undefined array key "name"'], $warnings);
    }

    public function test_falseの見出しはキー0として扱い重なると番号を付ける(): void
    {
        // false は連結では '' になるので、2 つ目は '(2)' になる
        [$result, $warnings] = $this->combineCollectingWarnings([false, false], ['a', 'b']);
        $this->assertSame([0 => 'a', '(2)' => 'b'], $result);
        $this->assertSame(['Undefined array key 0'], $warnings);
    }

    public function test_falseの見出しと数字の0の見出しは同じキーになる(): void
    {
        [$result, $warnings] = $this->combineCollectingWarnings(['0', false], ['a', 'b']);
        $this->assertSame([0 => 'a', '(2)' => 'b'], $result);
        $this->assertSame(['Undefined array key 0'], $warnings);
    }
}
