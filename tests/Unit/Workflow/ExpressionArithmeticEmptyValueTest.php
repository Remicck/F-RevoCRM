<?php

declare(strict_types=1);

namespace Tests\Unit\Workflow;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TypeError;

require_once dirname(__DIR__, 3) . '/modules/com_vtiger_workflow/expression_engine/include.inc';

/**
 * ワークフローの式の掛け算・割り算・符号の反転・日付の加減（__vt_mul / __vt_div / __vt_sub / __vt_add_days / __vt_sub_days）に、
 * 空の項目の値（空文字）が来たときの特性テスト。
 *
 * 項目の値は文字列で来るので、値の無い項目は空文字になる。
 */
final class ExpressionArithmeticEmptyValueTest extends TestCase
{
    /**
     * @return array<string, array{callable(array<int, string|int|float|bool|null>): mixed, array<int, string|int|float|bool|null>}>
     */
    public static function emptyOperandProvider(): array
    {
        return [
            '掛け算の左' => ['__vt_mul', ['', '3']],
            '掛け算の右' => ['__vt_mul', ['3', '']],
            '割り算の左' => ['__vt_div', ['', '3']],
            '符号の反転' => ['__vt_sub', ['']],
            '日付に足す日数' => ['__vt_add_days', ['2026-03-01', '']],
            '日付から引く日数' => ['__vt_sub_days', ['2026-03-01', '']],
        ];
    }

    /**
     * @param callable(array<int, string|int|float|bool|null>): mixed $function
     * @param array<int, string|int|float|bool|null> $arguments
     */
    #[DataProvider('emptyOperandProvider')]
    public function test_空の値はTypeErrorになる(callable $function, array $arguments): void
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage('Unsupported operand types');
        $function($arguments);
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
