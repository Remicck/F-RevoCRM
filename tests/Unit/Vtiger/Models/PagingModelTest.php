<?php

declare(strict_types=1);

namespace Tests\Unit\Vtiger\Models;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Vtiger_Paging_Model;

require_once dirname(__DIR__, 4) . '/includes/runtime/BaseModel.php';
require_once dirname(__DIR__, 4) . '/modules/Vtiger/models/Paging.php';

/**
 * 一覧のページング（modules/Vtiger/models/Paging.php）の特性テスト。
 * ページ番号・件数から決まる開始位置と、表示した件数から決まる範囲・前後のページの有無。
 */
final class PagingModelTest extends TestCase
{
    private mixed $savedListMax = null;

    protected function setUp(): void
    {
        $this->savedListMax = $GLOBALS['list_max_entries_per_page'] ?? null;
        $GLOBALS['list_max_entries_per_page'] = 20;
    }

    protected function tearDown(): void
    {
        $GLOBALS['list_max_entries_per_page'] = $this->savedListMax;
    }

    /**
     * @param array<string, mixed> $values
     */
    private static function paging(array $values = []): Vtiger_Paging_Model
    {
        $paging = new Vtiger_Paging_Model();
        foreach ($values as $key => $value) {
            $paging->set($key, $value);
        }

        return $paging;
    }

    public function test_ページ番号が無ければ1ページ目(): void
    {
        $paging = self::paging();
        $this->assertSame(1, $paging->getCurrentPage());
        $this->assertSame(2, $paging->getNextPage());
        // 今の動作: 0 や空文字も「無い」として 1 ページ目にする
        $this->assertSame(1, self::paging(['page' => 0])->getCurrentPage());
        $this->assertSame(1, self::paging(['page' => ''])->getCurrentPage());
        // 今の動作: 文字列のページ番号はそのまま返す（次のページは数値になる）
        $this->assertSame('3', self::paging(['page' => '3'])->getCurrentPage());
        $this->assertSame(4, self::paging(['page' => '3'])->getNextPage());
    }

    public function test_件数が無ければ設定の件数を使い_設定も無ければ20件(): void
    {
        $this->assertSame(5, self::paging(['limit' => 5])->getPageLimit());

        $GLOBALS['list_max_entries_per_page'] = 50;
        $this->assertSame(50, self::paging()->getPageLimit());

        $GLOBALS['list_max_entries_per_page'] = null;
        $this->assertSame(Vtiger_Paging_Model::PAGE_LIMIT, self::paging()->getPageLimit());
    }

    /**
     * @return array<string, array{int, int, int}>
     */
    public static function startIndexProvider(): array
    {
        return [
            '1 ページ目' => [1, 20, 0],
            '2 ページ目' => [2, 20, 20],
            // 更新履歴の「その他」は 5 件ずつ読む。表示済み 20 件の続きは 5 ページ目
            '5 件ずつの 5 ページ目' => [5, 5, 20],
        ];
    }

    #[DataProvider('startIndexProvider')]
    public function test_開始位置はページ番号と件数から決まる(int $page, int $limit, int $expected): void
    {
        $this->assertSame($expected, self::paging(['page' => $page, 'limit' => $limit])->getStartIndex());
    }

    public function test_範囲が無ければ0(): void
    {
        $paging = self::paging();
        $this->assertNull($paging->getRecordRange());
        $this->assertSame(0, $paging->getRecordStartRange());
        $this->assertSame(0, $paging->getRecordEndRange());
        // 計算する前は前後のページがあるものとして扱う
        $this->assertTrue($paging->isPrevPageExists());
        $this->assertTrue($paging->isNextPageExists());
    }

    public function test_1ページ目で件数ちょうどなら次のページは無い(): void
    {
        $paging = self::paging(['page' => 1, 'limit' => 3])->calculatePageRange([1, 2, 3]);

        $this->assertSame(['start' => 1, 'end' => 3], $paging->getRecordRange());
        $this->assertSame(1, $paging->getRecordStartRange());
        $this->assertSame(3, $paging->getRecordEndRange());
        $this->assertFalse($paging->isPrevPageExists());
        $this->assertFalse($paging->isNextPageExists());
    }

    public function test_件数より1件多く読めたら次のページがある(): void
    {
        // 一覧は次のページの有無を知るために 1 件多く読む。範囲の終わりは件数で切る
        $paging = self::paging(['page' => 2, 'limit' => 3])->calculatePageRange([1, 2, 3, 4]);

        $this->assertSame(['start' => 4, 'end' => 6], $paging->getRecordRange());
        $this->assertTrue($paging->isPrevPageExists());
        $this->assertTrue($paging->isNextPageExists());
    }

    public function test_レコードが無いときは2ページ目以降なら前のページがある(): void
    {
        $first = self::paging(['page' => 1, 'limit' => 3])->calculatePageRange([]);
        $this->assertFalse($first->isPrevPageExists());
        $this->assertFalse($first->isNextPageExists());
        $this->assertNull($first->getRecordRange());

        $later = self::paging(['page' => 3, 'limit' => 3])->calculatePageRange([]);
        $this->assertTrue($later->isPrevPageExists());
        $this->assertFalse($later->isNextPageExists());
    }
}
