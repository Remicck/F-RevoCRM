<?php

declare(strict_types=1);

namespace Tests\Integration\Webservices;

use PearDatabase;
use Tests\Support\DocumentsTestCase;

/**
 * 在庫系のレコード（請求など）を Web サービスで作成・取得する
 *
 * 在庫系のレコードを保存すると、ワークフローのイベント（VTEntityCache::forId）が
 * vtws_retrieve() で明細（LineItem）ごと読み直す。明細の parent_id には数値の ID が
 * 入るため、参照項目の値を文字列として扱えないと保存そのものが落ちる。
 */
final class InventoryRetrieveTest extends DocumentsTestCase
{
    /** @var list<int> */
    private array $createdIds = [];

    protected function tearDown(): void
    {
        $db = PearDatabase::getInstance();
        foreach ($this->createdIds as $id) {
            foreach (['vtiger_inventoryproductrel' => 'id', 'vtiger_inventorychargesrel' => 'recordid', 'vtiger_invoice' => 'invoiceid', 'vtiger_invoicecf' => 'invoiceid', 'vtiger_invoicebillads' => 'invoicebilladdressid', 'vtiger_invoiceshipads' => 'invoiceshipaddressid'] as $table => $column) {
                $db->pquery("DELETE FROM {$table} WHERE {$column} = ?", [$id]);
            }
            $db->pquery('DELETE FROM vtiger_crmentity WHERE crmid = ?', [$id]);
        }
        $this->createdIds = [];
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

    public function testCreateAndRetrieveInvoiceWithLineItems(): void
    {
        $root = dirname(__DIR__, 3);
        require_once $root . '/include/Webservices/Create.php';
        require_once $root . '/include/Webservices/Retrieve.php';

        $productId = $this->firstId('Products');
        $accountId = $this->firstId('Accounts');
        $user = $GLOBALS['current_user'];
        self::assertInstanceOf(\Users::class, $user);

        $created = vtws_create('Invoice', [
            'subject' => self::PREFIX . 'invoice',
            'account_id' => vtws_getWebserviceEntityId('Accounts', $accountId),
            'bill_street' => 'a',
            'ship_street' => 'a',
            'invoicestatus' => 'Created',
            'assigned_user_id' => vtws_getWebserviceEntityId('Users', 1),
            'hdnTaxType' => 'group',
            'productid' => vtws_getWebserviceEntityId('Products', $productId),
            'currency_id' => vtws_getWebserviceEntityId('Currency', 1),
            'conversion_rate' => '1',
            'LineItems' => [[
                'productid' => vtws_getWebserviceEntityId('Products', $productId),
                'quantity' => '2',
                'listprice' => '100',
            ]],
        ], $user);
        $createdId = $created['id'] ?? null;
        self::assertIsString($createdId);
        $idParts = vtws_getIdComponents($createdId);
        $this->createdIds[] = (int) $idParts[1];

        $retrieved = vtws_retrieve($createdId, $user);

        self::assertSame($createdId, $retrieved['id']);
        $lineItems = $retrieved['LineItems'];
        self::assertIsArray($lineItems);
        self::assertCount(1, $lineItems);
        self::assertIsArray($lineItems[0]);
        self::assertSame(vtws_getWebserviceEntityId('Products', $productId), $lineItems[0]['productid']);
    }
}
