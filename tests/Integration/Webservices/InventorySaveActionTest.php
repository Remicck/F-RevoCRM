<?php

declare(strict_types=1);

namespace Tests\Integration\Webservices;

use Inventory_Record_Model;
use PearDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Support\DocumentsTestCase;
use Vtiger_Request;

/**
 * 在庫系のレコードを編集画面と同じリクエストで保存する — <Module>_Save_Action::saveRecord()
 *
 * 保存すると明細を書き込み、保存後のワークフロー（VTEntityCache::forId → vtws_retrieve）が
 * 明細ごと読み直す。編集画面が送る値（E2E の在庫のテストが送るものと同じ）で、保存と読み直しが
 * 通り、明細と合計が保存されることを固定する。
 */
final class InventorySaveActionTest extends DocumentsTestCase
{
    /** @var list<array{0: string, 1: int}> */
    private array $created = [];

    protected function tearDown(): void
    {
        $db = PearDatabase::getInstance();
        $tables = [
            'Invoice' => ['vtiger_invoice' => 'invoiceid', 'vtiger_invoicecf' => 'invoiceid', 'vtiger_invoicebillads' => 'invoicebilladdressid', 'vtiger_invoiceshipads' => 'invoiceshipaddressid'],
            'PurchaseOrder' => ['vtiger_purchaseorder' => 'purchaseorderid', 'vtiger_purchaseordercf' => 'purchaseorderid', 'vtiger_pobillads' => 'pobilladdressid', 'vtiger_poshipads' => 'poshipaddressid'],
        ];
        foreach ($this->created as [$module, $id]) {
            foreach (($tables[$module] ?? []) + ['vtiger_inventoryproductrel' => 'id', 'vtiger_inventorychargesrel' => 'recordid', 'vtiger_crmentity' => 'crmid'] as $table => $column) {
                $db->pquery("DELETE FROM {$table} WHERE {$column} = ?", [$id]);
            }
        }
        $this->created = [];
        parent::tearDown();
    }

    private function firstId(string $module): int
    {
        $db = PearDatabase::getInstance();
        $result = $db->pquery('SELECT crmid FROM vtiger_crmentity WHERE setype = ? AND deleted = 0 ORDER BY crmid LIMIT 1', [$module]);
        if ($result === false || $db->num_rows($result) === 0) {
            self::markTestSkipped($module . ' のレコードがテスト用DB に無いため飛ばします');
        }

        return (int) $db->query_result($result, 0, 'crmid');
    }

    /**
     * @return iterable<string, array{0: string}>
     */
    public static function modules(): iterable
    {
        yield 'Invoice' => ['Invoice'];
        yield 'PurchaseOrder' => ['PurchaseOrder'];
    }

    #[DataProvider('modules')]
    public function testSavesRecordWithLineItemFromEditForm(string $module): void
    {
        $root = dirname(__DIR__, 3);
        require_once $root . '/modules/' . $module . '/actions/Save.php';

        $productId = $this->firstId('Products');
        $accountId = $this->firstId('Accounts');
        $params = [
            'module' => $module, 'action' => 'Save', 'record' => '',
            'subject' => self::PREFIX . 'inventory_' . $module,
            'account_id' => (string) $accountId,
            'assigned_user_id' => '1',
            'bill_street' => 'E2E 請求先住所', 'ship_street' => 'E2E 納品先住所',
            'postatus' => 'Created', 'vendor_id' => '',
            'totalProductCount' => '1', 'subtotal' => '1000', 'total' => '1100',
            'region_id' => '0', 'currency_id' => '1', 'conversion_rate' => '1.00000', 'taxtype' => 'group',
            'hdnProductId1' => (string) $productId, 'lineItemType1' => 'Products', 'subproduct_ids1' => '',
            'comment1' => '', 'qty1' => '1', 'purchaseCost1' => '0', 'margin1' => '1000', 'listPrice1' => '1000',
            'discount_type1' => 'zero', 'discount1' => 'on', 'discount_percentage1' => '', 'discount_amount1' => '',
            'discount_type_final' => 'zero', 'discount_final' => 'on', 'discount_percentage_final' => '', 'discount_amount_final' => '',
            'charges' => ['1' => ['value' => '0', 'taxes' => ['1' => '4.500', '2' => '10.000', '3' => '12.500']]],
            'shipping_handling_charge' => '0', 'pre_tax_total' => '1000',
            's_h_percent' => '0.00', 'adjustmentType' => '+', 'adjustment' => '0', 'received' => '0', 'balance' => '0',
        ];
        $_REQUEST = $params;
        $request = new Vtiger_Request($params, $params);
        $class = $module . '_Save_Action';
        $action = new $class();
        self::assertInstanceOf(\Inventory_Save_Action::class, $action);
        $recordModel = $action->saveRecord($request);
        $id = (int) $recordModel->getId();
        $this->created[] = [$module, $id];

        self::assertGreaterThan(0, $id);
        $saved = Inventory_Record_Model::getInstanceById($id, $module);
        self::assertInstanceOf(Inventory_Record_Model::class, $saved);
        $products = $saved->getProducts();
        self::assertIsArray($products[1] ?? null);
        self::assertEquals($productId, $products[1]['hdnProductId1'] ?? null);
        self::assertEquals(1000, $saved->get('hdnSubTotal'));
    }
}
