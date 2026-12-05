<?php

declare(strict_types=1);

namespace Tests\Integration\Products;

use CRMEntity;
use PearDatabase;
use PHPUnit\Framework\TestCase;
use Products_Record_Model;
use Users_Record_Model;
use Vtiger_Record_Model;

/**
 * 製品から見積などを作るときに明細へ入れる価格（Products_Record_Model::getDetailsForInventoryModule()）のテスト。
 *
 * 製品の詳細の「見積を作成」などから開くと、Inventory_Edit_View がこのメソッドで 1 行目の明細を作る。
 * 製品に通貨ごとの価格（vtiger_productcurrencyrel.actual_price）があればそれを、
 * 無ければ単価を利用者の通貨に換算した値を使う（明細で製品を選んだときの Inventory_Record_Model と同じ）。
 *
 * 製品をテスト用 DB に入れて確かめるため Integration に置く。
 */
final class DetailsForInventoryModuleTest extends TestCase
{
    private const ADMIN_USER_ID = 1;

    private const PRODUCT_ID = 990501;

    private const UNIT_PRICE = '1000.50';

    private const ACTUAL_PRICE = '1200.75';

    private static bool $initialized = false;

    private PearDatabase $db;

    private int $currencyId = 0;

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        try {
            $db = PearDatabase::getInstance();
            $result = $db->pquery('SELECT COUNT(*) AS cnt FROM vtiger_tab', []);
            $count = ($result !== false && $db->num_rows($result) === 1) ? (int) $db->query_result($result, 0, 'cnt') : 0;
        } catch (\Throwable $e) {
            $count = 0;
        }
        if ($count === 0) {
            self::markTestSkipped('テスト用DBに接続できないか初期データがないため飛ばします（tests/README.md のテスト用DBを参照）');
        }

        if (!self::$initialized) {
            // tests/bootstrap.php が外した Vtiger_Loader のオートロードを戻す
            if (class_exists('Vtiger_Loader', false)) {
                spl_autoload_register(['Vtiger_Loader', 'autoLoad']);
            }
            $root = dirname(__DIR__, 3);
            require_once $root . '/include/utils/utils.php';
            vimport('includes.runtime.Globals');
            vimport('includes.runtime.LanguageHandler');
            vimport('includes.runtime.BaseModel');
            require_once $root . '/modules/Users/Users.php';
            require_once $root . '/vtlib/Vtiger/Module.php';
            self::$initialized = true;
        }
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->db = PearDatabase::getInstance();
        $currentUser = CRMEntity::getInstance('Users');
        $currentUser->id = self::ADMIN_USER_ID;
        $currentUser->retrieve_entity_info(self::ADMIN_USER_ID, 'Users');
        $GLOBALS['current_user'] = $currentUser;
        $currencyId = $currentUser->column_fields['currency_id'];
        $this->assertIsNumeric($currencyId);
        $this->currencyId = (int) $currencyId;

        $this->deleteProduct();
        $now = date('Y-m-d H:i:s');
        $common = [
            'smcreatorid' => self::ADMIN_USER_ID,
            'smownerid' => self::ADMIN_USER_ID,
            'modifiedby' => self::ADMIN_USER_ID,
            'createdtime' => $now,
            'modifiedtime' => $now,
            'deleted' => 0,
            'label' => 'price-test',
        ];
        $this->insert('vtiger_crmentity', ['crmid' => self::PRODUCT_ID, 'setype' => 'Products'] + $common);
        $this->insert('vtiger_products', [
            'productid' => self::PRODUCT_ID,
            'product_no' => 'price-test-' . self::PRODUCT_ID,
            'productname' => 'price-test',
            'unit_price' => self::UNIT_PRICE,
            'currency_id' => $this->currencyId,
            'discontinued' => 1,
        ] + $common);
        $this->insert('vtiger_productcf', ['productid' => self::PRODUCT_ID]);
    }

    protected function tearDown(): void
    {
        $this->deleteProduct();
        parent::tearDown();
    }

    private function deleteProduct(): void
    {
        foreach (['vtiger_productcurrencyrel', 'vtiger_productcf', 'vtiger_products'] as $table) {
            $this->db->pquery("DELETE FROM $table WHERE productid = ?", [self::PRODUCT_ID]);
        }
        $this->db->pquery('DELETE FROM vtiger_crmentity WHERE crmid = ?', [self::PRODUCT_ID]);
    }

    /**
     * @param array<string, int|string|null> $columns
     */
    private function insert(string $table, array $columns): void
    {
        $this->db->pquery(
            "INSERT INTO $table (" . implode(', ', array_keys($columns)) . ') VALUES (' . generateQuestionMarks($columns) . ')',
            array_values($columns)
        );
    }

    /**
     * @return array<string, mixed> 1 行目の明細
     */
    private function firstLine(): array
    {
        /** @var Products_Record_Model $product */
        $product = Products_Record_Model::getInstanceById(self::PRODUCT_ID, 'Products');
        $details = $product->getDetailsForInventoryModule(Vtiger_Record_Model::getCleanInstance('Quotes'));
        $this->assertArrayHasKey(1, $details);
        return $details[1];
    }

    private function format(float $value): string
    {
        $decimals = Users_Record_Model::getCurrentUserModel()->get('no_of_currency_decimals');
        $this->assertIsNumeric($decimals);
        $decimals = (int) $decimals;
        return number_format($value, $decimals, '.', '');
    }

    public function test_通貨ごとの価格がある製品(): void
    {
        $this->insert('vtiger_productcurrencyrel', [
            'productid' => self::PRODUCT_ID,
            'currencyid' => $this->currencyId,
            'converted_price' => self::ACTUAL_PRICE,
            'actual_price' => self::ACTUAL_PRICE,
        ]);

        $line = $this->firstLine();

        // 今の動作: 単価の欄は通貨ごとの価格を使わずに単価を換算した値、
        // 値引き後の合計は通貨ごとの価格の小数を切り捨てた値になっていて、食い違う
        $this->assertSame($this->format((float) self::UNIT_PRICE), $line['listPrice1']);
        $this->assertSame($this->format(1200.0), $line['totalAfterDiscount1']);
    }

    public function test_通貨ごとの価格が無い製品(): void
    {
        $line = $this->firstLine();

        // 今の動作: 単価の欄は単価を換算した値、値引き後の合計は小数を切り捨てた値
        $this->assertSame($this->format((float) self::UNIT_PRICE), $line['listPrice1']);
        $this->assertSame($this->format(1000.0), $line['totalAfterDiscount1']);
    }
}
