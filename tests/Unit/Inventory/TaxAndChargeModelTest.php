<?php

declare(strict_types=1);

namespace Tests\Unit\Inventory;

use Inventory_Charges_Model;
use Inventory_TaxRecord_Model;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionProperty;
use Users;
use Vtiger_Functions;

require_once dirname(__DIR__, 3) . '/modules/Inventory/models/TaxRecord.php';
require_once dirname(__DIR__, 3) . '/modules/Inventory/models/Charges.php';

/**
 * 在庫系の税（Inventory_TaxRecord_Model）と諸費用（Inventory_Charges_Model）のモデルのうち、
 * DB を使わない部分（地域ごとの値・JSON の列の読み取り・表示用の値）の特性テスト。
 */
final class TaxAndChargeModelTest extends TestCase
{
    private mixed $savedCurrencyCache = null;

    private mixed $savedCurrentUser = null;

    protected function setUp(): void
    {
        $cache = new ReflectionProperty(Vtiger_Functions::class, 'currencyInfoCache');
        $this->savedCurrencyCache = $cache->getValue();
        $cache->setValue(null, [
            1 => ['id' => 1, 'currency_name' => 'Japan, Yen', 'currency_symbol' => '¥', 'conversion_rate' => '1.00000'],
        ]);

        $this->savedCurrentUser = $GLOBALS['current_user'] ?? null;
        $user = (new ReflectionClass(Users::class))->newInstanceWithoutConstructor();
        self::setProperties($user, [
            'currency_grouping_pattern' => '123,456,789',
            'currency_grouping_separator' => ',',
            'currency_decimal_separator' => '.',
            'currency_id' => '1',
            'currency_symbol_placement' => '$1.0',
            'no_of_currency_decimals' => 2,
            'truncate_trailing_zeros' => 0,
        ]);
        $GLOBALS['current_user'] = $user;
    }

    /**
     * ユーザーの通貨の設定を入れる（宣言の無い動的なプロパティも含む）。
     *
     * @param array<string, int|string> $properties
     */
    private static function setProperties(Users $user, array $properties): void
    {
        foreach ($properties as $name => $value) {
            $user->{$name} = $value;
        }
    }

    protected function tearDown(): void
    {
        (new ReflectionProperty(Vtiger_Functions::class, 'currencyInfoCache'))->setValue(null, $this->savedCurrencyCache);
        $GLOBALS['current_user'] = $this->savedCurrentUser;
    }

    public function test_地域ごとの値を地域IDの配列にする(): void
    {
        $regions = [
            ['list' => [1, 2], 'value' => '8'],
            ['list' => ['3'], 'value' => '10'],
            // list が配列でない要素は読み飛ばす
            ['list' => 'x', 'value' => '99'],
        ];

        $this->assertSame([1 => '8', 2 => '8', '3' => '10'], Inventory_TaxRecord_Model::getValuesByRegionId($regions));
        // 後の要素が同じ地域 ID を上書きする
        $this->assertSame([1 => 'b'], Inventory_TaxRecord_Model::getValuesByRegionId([['list' => [1], 'value' => 'a'], ['list' => [1], 'value' => 'b']]));
        // 配列でなければ空
        $this->assertSame([], Inventory_TaxRecord_Model::getValuesByRegionId(null));
    }

    public function test_地域ごとの値のlistが配列でないとき読み飛ばさない指定なら例外(): void
    {
        $this->expectException(\TypeError::class);

        Inventory_TaxRecord_Model::getValuesByRegionId([['list' => 'x', 'value' => '1']], false);
    }

    public function test_税のJSONの列を読む(): void
    {
        $tax = new Inventory_TaxRecord_Model([
            'taxid' => '1',
            'taxlabel' => '消費税',
            'percentage' => '10.000',
            'regions' => '[{&quot;list&quot;:[&quot;1&quot;],&quot;value&quot;:&quot;8&quot;}]',
            'compoundon' => '[&quot;2&quot;,&quot;3&quot;]',
            'deleted' => '0',
        ]);

        // 列の値は実体参照になって保存されているため、戻してから JSON として読む
        $this->assertSame([['list' => ['1'], 'value' => '8']], $tax->getRegionTaxes());
        $this->assertSame(['2', '3'], $tax->getTaxesOnCompound());
        $this->assertSame('消費税', $tax->getName());
        $this->assertSame('10.000', $tax->getTax());
        $this->assertFalse($tax->isDeleted());

        $tax->markDeleted();
        $this->assertTrue($tax->isDeleted());
        $tax->unMarkDeleted();
        $this->assertFalse($tax->isDeleted());

        $this->assertSame([], (new Inventory_TaxRecord_Model([]))->getRegionTaxes());
        $this->assertSame([], (new Inventory_TaxRecord_Model([]))->getTaxesOnCompound());
    }

    public function test_税の種類(): void
    {
        $tax = new Inventory_TaxRecord_Model(['taxid' => '5']);

        // 種類を決めていないと null == 0 で商品の税とみなす
        $this->assertTrue($tax->isProductTax());
        $this->assertFalse($tax->isShippingTax());

        // 設定画面からはリクエストの文字列が入る
        $tax->setType('1');
        $this->assertFalse($tax->isProductTax());
        $this->assertTrue($tax->isShippingTax());
        $this->assertSame('?module=Vtiger&parent=Settings&view=TaxAjax&mode=editTax&type=1&taxid=5', $tax->getEditTaxUrl());
    }

    public function test_諸費用の表示用の値(): void
    {
        // 定額は通貨の書式（換算はしない）
        $flat = new Inventory_Charges_Model(['chargeid' => '1', 'name' => '送料', 'format' => 'Flat', 'value' => '1500']);
        $this->assertSame('1,500.00', $flat->getDisplayValue());

        // 割合は小数の桁数をユーザーの設定に合わせて % を付ける
        $percent = new Inventory_Charges_Model(['format' => 'Percent', 'value' => '5']);
        $this->assertSame('5.00%', $percent->getDisplayValue());
    }

    public function test_諸費用の地域とURL(): void
    {
        $charge = new Inventory_Charges_Model([
            'chargeid' => '3',
            'regions' => '[{&quot;list&quot;:[1,2],&quot;value&quot;:&quot;100&quot;}]',
            'istaxable' => '1',
        ]);

        $this->assertSame([['list' => [1, 2], 'value' => '100']], $charge->getSelectedRegions());
        $this->assertSame('1', $charge->isTaxable());
        $this->assertSame([], (new Inventory_Charges_Model([]))->getSelectedRegions());
    }
}
