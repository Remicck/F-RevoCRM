<?php

declare(strict_types=1);

namespace Tests\Integration\Inventory;

use CRMEntity;
use PearDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionProperty;
use Users;
use VTEntityDelta;
use VTWorkflowEntity;

/**
 * include/utils/InventoryUtils.php の updateInventoryProductRel()（ワークフローの
 * 「在庫を更新」の処理。Invoice・SalesOrder・PurchaseOrder に登録されている）のテスト。
 *
 * 項目の定義をテスト用 DB から読むため Integration に置く。
 * レコードは作らず、存在しないレコード ID で呼ぶ（明細の UPDATE・SELECT は 0 行になる）。
 * 編集時の動作を見るため、保存前の値（VTEntityDelta）はテストの中で用意する。
 */
final class UpdateInventoryProductRelTest extends TestCase
{
    private const ADMIN_USER_ID = 1;

    /** 存在しないレコード ID */
    private const RECORD_ID = 2147480000;

    private static bool $initialized = false;

    /** @var array<string, mixed> */
    private array $savedDelta = [];

    private mixed $savedCurrentUser = null;

    private mixed $savedDeductStock = null;

    private mixed $savedUpdateProductArray = null;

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
            vimport('includes.runtime.Globals');
            vimport('includes.runtime.LanguageHandler');
            vimport('includes.runtime.BaseModel');
            vimport('includes.runtime.Controller');
            vimport('includes.http.Request');
            require_once $root . '/modules/Users/Users.php';
            require_once $root . '/include/utils/InventoryUtils.php';
            require_once $root . '/include/events/VTEventHandler.inc';
            require_once $root . '/data/VTEntityDelta.php';
            require_once $root . '/modules/com_vtiger_workflow/VTEntityCache.inc';
            self::$initialized = true;
        }
    }

    protected function setUp(): void
    {
        $this->savedCurrentUser = $GLOBALS['current_user'] ?? null;
        $user = CRMEntity::getInstance('Users');
        $this->assertInstanceOf(Users::class, $user);
        $user->id = self::ADMIN_USER_ID;
        $user->retrieve_entity_info(self::ADMIN_USER_ID, 'Users');
        $GLOBALS['current_user'] = $user;

        foreach (['oldEntity', 'newEntity', 'entityDelta'] as $name) {
            $this->savedDelta[$name] = (new ReflectionProperty(VTEntityDelta::class, $name))->getValue();
        }
        $this->savedDeductStock = $GLOBALS['updateInventoryProductRel_deduct_stock'] ?? null;
        $this->savedUpdateProductArray = $GLOBALS['updateInventoryProductRel_update_product_array'] ?? null;
    }

    protected function tearDown(): void
    {
        foreach ($this->savedDelta as $name => $value) {
            (new ReflectionProperty(VTEntityDelta::class, $name))->setValue(null, $value);
        }
        $GLOBALS['updateInventoryProductRel_deduct_stock'] = $this->savedDeductStock;
        $GLOBALS['updateInventoryProductRel_update_product_array'] = $this->savedUpdateProductArray;
        $GLOBALS['current_user'] = $this->savedCurrentUser;
    }

    /**
     * 編集の保存（保存前の値がある）として updateInventoryProductRel() を呼ぶ。
     *
     * @param array<string, mixed> $data
     */
    private static function runAsEdit(string $moduleName, array $data): void
    {
        $recordId = (string) self::RECORD_ID;
        $delta = [];
        foreach ($data as $fieldName => $value) {
            $delta[$fieldName] = ['oldValue' => $value, 'currentValue' => $value];
        }
        (new ReflectionProperty(VTEntityDelta::class, 'oldEntity'))->setValue(null, [$moduleName => [$recordId => $data]]);
        (new ReflectionProperty(VTEntityDelta::class, 'entityDelta'))->setValue(null, [$moduleName => [$recordId => $delta]]);

        $entity = (new ReflectionClass(VTWorkflowEntity::class))->newInstanceWithoutConstructor();
        $entity->moduleName = $moduleName;
        $entity->id = vtws_getWebserviceEntityId($moduleName, self::RECORD_ID);
        $entity->data = $data + ['id' => $entity->id];

        $GLOBALS['updateInventoryProductRel_update_product_array'] = [];
        $GLOBALS['updateInventoryProductRel_deduct_stock'] = true;
        updateInventoryProductRel($entity);
    }

    /**
     * @return array<string, array{string, array<string, mixed>}>
     */
    public static function moduleProvider(): array
    {
        return [
            '受注' => ['SalesOrder', ['sostatus' => 'Created']],
            '発注' => ['PurchaseOrder', ['postatus' => 'Created']],
        ];
    }

    /**
     * @param array<string, mixed> $data
     */
    #[DataProvider('moduleProvider')]
    public function test_受注と発注の編集(string $moduleName, array $data): void
    {
        // 今の動作: 状態の項目が無い（Invoice 以外）のに、項目名 null で変更の有無を調べて Error になる
        $this->expectException(\Error::class);
        $this->expectExceptionMessage('getFieldDataType() on false');
        self::runAsEdit($moduleName, $data);
    }

    public function test_請求の編集は在庫を減らす処理に進む(): void
    {
        self::runAsEdit('Invoice', ['invoicestatus' => 'Created']);
        // 状態が取り消しでないので、在庫を減らす（明細が無いので何も変わらない）
        $this->assertTrue($GLOBALS['updateInventoryProductRel_deduct_stock']);
    }
}
