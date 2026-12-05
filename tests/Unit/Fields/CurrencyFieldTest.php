<?php

declare(strict_types=1);

namespace Tests\Unit\Fields;

use CurrencyField;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionProperty;
use Users;
use Vtiger_Functions;

/**
 * include/fields/CurrencyField.php の通貨の表示形式・保存形式への変換の特性テスト。
 *
 * 通貨の記号と換算レートは Vtiger_Functions の通貨キャッシュから取るため、
 * テストの間だけキャッシュに円（ID 1、レート 1）とドル（ID 2、レート 0.007）を入れて DB を使わずに動かす。
 */
final class CurrencyFieldTest extends TestCase
{
    private mixed $savedCurrencyCache = null;

    private mixed $savedCurrentUser = null;

    protected function setUp(): void
    {
        $cache = new ReflectionProperty(Vtiger_Functions::class, 'currencyInfoCache');
        $this->savedCurrencyCache = $cache->getValue();
        $cache->setValue(null, [
            1 => ['id' => 1, 'currency_name' => 'Japan, Yen', 'currency_symbol' => '¥', 'conversion_rate' => '1.00000'],
            2 => ['id' => 2, 'currency_name' => 'USA, Dollars', 'currency_symbol' => '$', 'conversion_rate' => '0.00700'],
        ]);

        $this->savedCurrentUser = $GLOBALS['current_user'] ?? null;
        $GLOBALS['current_user'] = self::user();
    }

    protected function tearDown(): void
    {
        (new ReflectionProperty(Vtiger_Functions::class, 'currencyInfoCache'))->setValue(null, $this->savedCurrencyCache);
        $GLOBALS['current_user'] = $this->savedCurrentUser;
    }

    /**
     * 通貨の表示設定だけを持つユーザーを作る（既定は 円・3 桁区切り・小数 2 桁）。
     *
     * @param array<string, int|string> $overrides
     */
    private static function user(array $overrides = []): Users
    {
        $user = (new ReflectionClass(Users::class))->newInstanceWithoutConstructor();
        $settings = $overrides + [
            'currency_grouping_pattern' => '123,456,789',
            'currency_grouping_separator' => ',',
            'currency_decimal_separator' => '.',
            'currency_id' => 1,
            'currency_symbol_placement' => '$1.0',
            'no_of_currency_decimals' => 2,
            'truncate_trailing_zeros' => 0,
        ];
        foreach ($settings as $name => $value) {
            $user->{$name} = $value;
        }

        return $user;
    }

    /**
     * @return array<string, array{int|float|string|null, string}>
     */
    public static function displayProvider(): array
    {
        return [
            'ゼロ' => [0, '0.00'],
            '3 桁以下' => [123, '123.00'],
            '4 桁' => [1234, '1,234.00'],
            '小数は四捨五入' => [1234567.891, '1,234,567.89'],
            '負の数' => [-1234567.891, '-1,234,567.89'],
            '数字の文字列' => ['1234.5', '1,234.50'],
            'null は 0' => [null, '0.00'],
            '空文字は 0' => ['', '0.00'],
            '繰り上がり' => [999.995, '1,000.00'],
            // 数字でない文字列は換算の (float) で 0 になる
            '数字でない文字列' => ['abc', '0.00'],
        ];
    }

    #[DataProvider('displayProvider')]
    public function test_ユーザーの設定で金額を表示用に整える(int|float|string|null $value, string $expected): void
    {
        $this->assertSame($expected, CurrencyField::convertToUserFormat($value, self::user()));
    }

    /**
     * @return array<string, array{string, int|float, string}>
     */
    public static function groupingProvider(): array
    {
        return [
            '区切りなし' => ['123456789', 1234567.891, '1234567,89'],
            '区切りなし・負' => ['123456789', -1234567.891, '-1234567,89'],
            // 下 3 桁だけを区切る
            '1 回だけ区切る' => ['123456,789', 1234567.891, '1234.567,89'],
            '1 回だけ区切る・負' => ['123456,789', -1234567.891, '-1234.567,89'],
            '3 桁ごと' => ['123,456,789', 1234567.891, '1.234.567,89'],
            '3 桁ごと・負' => ['123,456,789', -1234567.891, '-1.234.567,89'],
            '3 桁ごと・3 桁以下' => ['123,456,789', 12, '12,00'],
            // インド式（下 3 桁、その上は 2 桁ごと）
            'インド式' => ['12,34,56,789', 1234567.891, '12.34.567,89'],
            'インド式・負' => ['12,34,56,789', -1234567.891, '-12.34.567,89'],
            'インド式・4 桁' => ['12,34,56,789', 1234, '1.234,00'],
            'インド式・3 桁以下・負' => ['12,34,56,789', -12, '-12,00'],
        ];
    }

    #[DataProvider('groupingProvider')]
    public function test_桁区切りのパターンごとに整える(string $pattern, int|float $value, string $expected): void
    {
        $user = self::user([
            'currency_grouping_pattern' => $pattern,
            'currency_grouping_separator' => '.',
            'currency_decimal_separator' => ',',
        ]);

        $this->assertSame($expected, CurrencyField::convertToUserFormat($value, $user));
    }

    public function test_区切り文字の_nbsp_は空白にする(): void
    {
        $user = self::user(['currency_grouping_separator' => '&nbsp;']);

        $this->assertSame('1 234 567.50', CurrencyField::convertToUserFormat(1234567.5, $user));
    }

    public function test_小数の桁数はユーザーの設定に従う(): void
    {
        $this->assertSame('1,235', CurrencyField::convertToUserFormat(1234.56, self::user(['no_of_currency_decimals' => 0])));
        $this->assertSame('1,234.500', CurrencyField::convertToUserFormat(1234.5, self::user(['no_of_currency_decimals' => 3])));
    }

    /**
     * @return array<string, array{int|float, string}>
     */
    public static function truncateProvider(): array
    {
        return [
            '末尾の 0 を削る' => [1234.5, '1,234.5'],
            '小数が全部 0 なら小数点ごと削る' => [1234, '1,234'],
            '削る 0 が無い' => [1234.56, '1,234.56'],
            'ゼロ' => [0, '0'],
            '整数部の 0 は残す' => [1000.10, '1,000.1'],
        ];
    }

    #[DataProvider('truncateProvider')]
    public function test_末尾の0を削る設定(int|float $value, string $expected): void
    {
        $this->assertSame($expected, CurrencyField::convertToUserFormat($value, self::user(['truncate_trailing_zeros' => 1])));
    }

    public function test_ユーザーの通貨に換算して表示する(): void
    {
        $dollarUser = self::user(['currency_id' => 2]);

        // 10000 円 × 0.007 = 70 ドル
        $this->assertSame('70.00', CurrencyField::convertToUserFormat(10000, $dollarUser));
        // 換算を省くと元の金額のまま
        $this->assertSame('10,000.00', CurrencyField::convertToUserFormat(10000, $dollarUser, true));
    }

    public function test_通貨記号を付けて表示する(): void
    {
        $this->assertSame('¥1,234.00', (new CurrencyField(1234))->getDisplayValueWithSymbol(self::user()));
        // 記号の位置が「1.0$」なら後ろに付ける
        $this->assertSame(
            '70.00$',
            (new CurrencyField(10000))->getDisplayValueWithSymbol(self::user(['currency_id' => 2, 'currency_symbol_placement' => '1.0$']))
        );
        // 今の動作: 負の数でも記号はマイナスの前に付く
        $this->assertSame('¥-1,234.00', (new CurrencyField(-1234))->getDisplayValueWithSymbol(self::user()));
    }

    public function test_通貨記号の位置(): void
    {
        $this->assertSame('100¥', CurrencyField::appendCurrencySymbol('100', '¥', '1.0$'));
        $this->assertSame('¥100', CurrencyField::appendCurrencySymbol('100', '¥', '$1.0'));
        // 知らない値は前に付ける
        $this->assertSame('¥100', CurrencyField::appendCurrencySymbol('100', '¥', 'x'));
        // 位置が空なら現在のユーザーの設定を使う
        $GLOBALS['current_user'] = self::user(['currency_symbol_placement' => '1.0$']);
        $this->assertSame('100¥', CurrencyField::appendCurrencySymbol('100', '¥'));
    }

    /**
     * @return array<string, array{string, float}>
     */
    public static function dbValueProvider(): array
    {
        return [
            '桁区切りを外す' => ['1,234.50', 1234.5],
            '区切りなし' => ['1234', 1234.0],
            '負の数' => ['-1,234.5', -1234.5],
            '空文字は 0' => ['', 0.0],
            // ユーザーの区切り文字と違う書き方は解釈を誤る（カンマを桁区切りとして消す）
            '別の書式の値' => ['1.234,50', 1.2345],
        ];
    }

    #[DataProvider('dbValueProvider')]
    public function test_表示形式の金額を保存用の数値に戻す(string $value, float $expected): void
    {
        $this->assertSame($expected, CurrencyField::convertToDBFormat($value, self::user()));
    }

    public function test_保存用の数値に戻すときはユーザーの区切り文字とレートを使う(): void
    {
        $europe = self::user(['currency_grouping_separator' => '.', 'currency_decimal_separator' => ',']);
        $this->assertSame(1234.5, CurrencyField::convertToDBFormat('1.234,50', $europe));

        $this->assertSame(1234.5, CurrencyField::convertToDBFormat('1 234.5', self::user(['currency_grouping_separator' => ' '])));

        $dollarUser = self::user(['currency_id' => 2]);
        // 70 ドル ÷ 0.007 = 10000 円（基準通貨）
        $this->assertSame(10000.0, CurrencyField::convertToDBFormat('70', $dollarUser));
        $this->assertSame(70.0, CurrencyField::convertToDBFormat('70', $dollarUser, true));
    }

    public function test_換算の計算(): void
    {
        // レート 0 は 0 除算せず 0 を返す
        $this->assertSame(0, CurrencyField::convertToDollar(100, 0));
        $this->assertSame(25.0, CurrencyField::convertToDollar(100, '4'));
        // 基準通貨から換算するときは小数 5 桁に丸める
        $this->assertSame(0.12346, CurrencyField::convertFromDollar(1, '0.123456789'));
        $this->assertSame(4.5, CurrencyField::convertFromMasterCurrency('3', '1.5'));
    }
}
