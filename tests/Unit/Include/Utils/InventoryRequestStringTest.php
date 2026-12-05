<?php

declare(strict_types=1);

namespace Tests\Unit\Include\Utils;

use PHPUnit\Framework\TestCase;
use TypeError;

require_once dirname(__DIR__, 4) . '/include/utils/InventoryUtils.php';

/**
 * 明細の保存で使うリクエストの値の変換（include/utils/InventoryUtils.php の getInventoryRequestString()）と、
 * 明細の金額・率の値の変換（getInventoryNumericValue()）の特性テスト。
 * bootstrap が include/utils/utils.php（vtlib_purify() を含む）を読み込み済み。
 */
final class InventoryRequestStringTest extends TestCase
{
    public function test_文字列はvtlib_purifyと同じく浄化した文字列になる(): void
    {
        $this->assertSame('12', getInventoryRequestString('12'));
        $this->assertSame('1.5', getInventoryRequestString('1.5'));
        $this->assertSame('<b>x</b>', getInventoryRequestString('<b onclick="y">x</b>'));
        $this->assertSame(vtlib_purify('a &amp; b'), getInventoryRequestString('a &amp; b'));
    }

    public function test_数値は文字列になる(): void
    {
        $this->assertSame('5', getInventoryRequestString(5));
    }

    public function test_配列はTypeErrorにする(): void
    {
        $this->expectException(TypeError::class);
        getInventoryRequestString(['1', '2']);
    }

    public function test_数値の文字列は数値になり符号を反転できる(): void
    {
        $this->assertSame(-5, -getInventoryNumericValue('5'));
        $this->assertSame(-2.5, -getInventoryNumericValue('2.5'));
        $this->assertSame(0, -getInventoryNumericValue(null));
    }

    public function test_数値でない文字列はTypeErrorにする(): void
    {
        $this->expectException(TypeError::class);
        getInventoryNumericValue('');
    }
}
