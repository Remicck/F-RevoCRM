<?php

declare(strict_types=1);

namespace Tests\Unit\Workflow;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ValueError;

require_once dirname(__DIR__, 3) . '/modules/com_vtiger_workflow/expression_engine/include.inc';

/**
 * ワークフローの式の足し算・引き算（__vt_add / __vt_sub）が bcadd() / bcsub() に渡す値の変換
 * （__vt_bcmath_operand）の特性テスト。bcmath に値をそのまま渡していたときと同じ結果・同じ例外になることを固定する。
 */
final class ExpressionBcmathOperandTest extends TestCase
{
    /**
     * @return array<string, array{string|int|float|bool|null, string}>
     */
    public static function operandProvider(): array
    {
        return [
            '整数' => [12, '12'],
            '負の整数' => [-3, '-3'],
            '小数' => [1.5, '1.5'],
            '数値の文字列' => ['0.25', '0.25'],
            '先頭が小数点' => ['.5', '.5'],
            // bcmath は空・符号だけ・小数点だけを 0 として受け取る
            '空文字' => ['', '0'],
            'null' => [null, '0'],
            'false' => [false, '0'],
            'true は 1' => [true, '1'],
            'マイナスだけ' => ['-', '0'],
            'プラスだけ' => ['+', '0'],
            '小数点だけ' => ['.', '0'],
            '符号と小数点だけ' => ['-.', '0'],
            // 数値の形だが bcmath が受け付けない書き方は、そのまま渡して bcmath の例外にする
            '指数表記' => ['1e5', '1e5'],
            '前に空白' => [' 12', ' 12'],
        ];
    }

    #[DataProvider('operandProvider')]
    public function test_bcmathに渡す値の変換(string|int|float|bool|null $value, string $expected): void
    {
        self::assertSame($expected, __vt_bcmath_operand($value, 'bcadd', 1));
    }

    public function test_数値でない文字列はbcmathと同じValueErrorになる(): void
    {
        $this->expectException(ValueError::class);
        $this->expectExceptionMessage('bcsub(): Argument #2 ($num2) is not well-formed');
        __vt_bcmath_operand('abc', 'bcsub', 2);
    }

    /**
     * @return array<string, array{array<int, string|int|float|bool|null>, string}>
     */
    public static function addProvider(): array
    {
        return [
            '整数' => [[1, 2], '3'],
            '桁数の多い方に合わせる' => [['1.10', '2.205'], '3.305'],
            '空は 0' => [['', '1.25'], '1.25'],
            'null は 0' => [[null, '2'], '2'],
            'マイナスだけは 0' => [['-', '2'], '2'],
        ];
    }

    /**
     * @param array<int, string|int|float|bool|null> $arguments
     */
    #[DataProvider('addProvider')]
    public function test_足し算(array $arguments, string $expected): void
    {
        self::assertSame($expected, __vt_add($arguments));
    }

    public function test_引き算(): void
    {
        self::assertSame('99.75', __vt_sub(['100', '0.25']));
        self::assertSame('-2', __vt_sub([3, 5]));
        self::assertSame('-1.5', __vt_sub(['', '1.5']));
    }

    public function test_足し算で数値でない値はValueErrorになる(): void
    {
        $this->expectException(ValueError::class);
        $this->expectExceptionMessage('bcadd(): Argument #1 ($num1) is not well-formed');
        __vt_add(['abc', '1']);
    }

    public function test_bcmathが受け付けない数値の形は以前と同じくValueErrorになる(): void
    {
        $this->expectException(ValueError::class);
        $this->expectExceptionMessage('bcadd(): Argument #1 ($num1) is not well-formed');
        __vt_add(['1e5', '1']);
    }
}
