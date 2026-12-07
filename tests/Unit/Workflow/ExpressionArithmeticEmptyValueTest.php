<?php

declare(strict_types=1);

namespace Tests\Unit\Workflow;

use PHPUnit\Framework\TestCase;
use TypeError;

require_once dirname(__DIR__, 3) . '/modules/com_vtiger_workflow/expression_engine/include.inc';

/**
 * ワークフローの式の掛け算・割り算・符号の反転・日付の加減（__vt_mul / __vt_div / __vt_sub / __vt_add_days / __vt_sub_days）に、
 * 空の項目の値（空文字）が来たときのテスト。
 *
 * 項目の値は文字列で来るので、値の無い項目は空文字になる。空の値は、足し算・引き算（__vt_bcmath_operand）と同じく 0 として計算する。
 */
final class ExpressionArithmeticEmptyValueTest extends TestCase
{
    public function test_掛け算では空の値を0として計算する(): void
    {
        self::assertSame(0, __vt_mul(['', '3']));
        self::assertSame(0, __vt_mul(['3', '']));
    }

    public function test_割り算では割られる数が空なら0として計算する(): void
    {
        self::assertSame(0, __vt_div(['', '3']));
    }

    public function test_符号の反転では空の値を0として計算する(): void
    {
        self::assertSame(0, __vt_sub(['']));
    }

    public function test_日付の加減では空の日数を0日として計算する(): void
    {
        self::assertSame('2026-03-01', __vt_add_days(['2026-03-01', '']));
        self::assertSame('2026-03-01', __vt_sub_days(['2026-03-01', '']));
    }

    public function test_値があるときは今までどおり計算する(): void
    {
        self::assertSame(6, __vt_mul(['2', '3']));
        self::assertSame(2, __vt_div(['6', '3']));
        self::assertSame(-5, __vt_sub(['5']));
        self::assertSame('2026-03-04', __vt_add_days(['2026-03-01', '3']));
        self::assertSame('2026-02-26', __vt_sub_days(['2026-03-01', '3']));
    }

    public function test_数値でない値は今までどおりTypeErrorになる(): void
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage('Unsupported operand types');
        $result = __vt_mul(['abc', '3']);
        self::fail('TypeError にならず ' . var_export($result, true) . ' を返した');
    }

    public function test_nullの値は0として計算する(): void
    {
        self::assertSame(0, __vt_mul([null, '3']));
        self::assertSame(0, __vt_div([null, '3']));
        self::assertSame('2026-03-01', __vt_add_days(['2026-03-01', null]));
    }

    public function test_割る数が空なら0を返す(): void
    {
        self::assertSame(0, __vt_div(['6', '']));
    }
}
