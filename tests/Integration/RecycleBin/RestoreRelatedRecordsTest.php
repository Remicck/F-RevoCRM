<?php

declare(strict_types=1);

namespace Tests\Integration\RecycleBin;

use CRMEntity;
use PearDatabase;
use PHPUnit\Framework\TestCase;

/**
 * ごみ箱から戻すときの関連の復元（CRMEntity::restoreRelatedRecords()）のテスト。
 *
 * レコードを削除すると、一緒に削除した関連レコードや外した関連を vtiger_relatedlists_rb に控える
 * （例: Accounts::unlinkDependencies()）。ごみ箱から戻すと、控えを読んで関連を元に戻す。
 *
 * 関連の控えとレコードをテスト用 DB に入れて確かめるため Integration に置く。
 */
final class RestoreRelatedRecordsTest extends TestCase
{
    private const ADMIN_USER_ID = 1;

    private const ACCOUNT_ID = 990401;

    private const POTENTIAL_ID = 990402;

    private const CONTACT_ID = 990403;

    private const PRODUCT_ID = 990404;

    private static bool $initialized = false;

    private PearDatabase $db;

    /** @var list<array{0: string, 1: string, 2: int}> 投入した行（テーブル名, ID列名, ID） */
    private array $rows = [];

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
    }

    protected function tearDown(): void
    {
        foreach (array_reverse($this->rows) as [$table, $idColumn, $id]) {
            $this->db->pquery("DELETE FROM $table WHERE $idColumn = ?", [$id]);
        }
        $this->rows = [];
        foreach ([self::ACCOUNT_ID, self::PRODUCT_ID] as $entityId) {
            $this->db->pquery('DELETE FROM vtiger_relatedlists_rb WHERE entityid = ?', [$entityId]);
        }
        $this->db->pquery('DELETE FROM vtiger_seproductsrel WHERE productid = ?', [self::PRODUCT_ID]);
        parent::tearDown();
    }

    /**
     * @param array<string, int|string|null> $columns
     */
    private function insertRow(string $table, string $idColumn, int $id, array $columns): void
    {
        $this->db->pquery("DELETE FROM $table WHERE $idColumn = ?", [$id]);
        $columns = [$idColumn => $id] + $columns;
        $this->db->pquery(
            "INSERT INTO $table (" . implode(', ', array_keys($columns)) . ') VALUES (' . generateQuestionMarks($columns) . ')',
            array_values($columns)
        );
        $this->rows[] = [$table, $idColumn, $id];
    }

    /**
     * vtiger_crmentity と基本テーブルにレコードを入れる（#899 以降、削除の印は両方に持つ）
     *
     * @param array<string, int|string|null> $baseColumns
     */
    private function createRecord(string $module, int $id, string $baseTable, string $baseIdColumn, array $baseColumns, int $deleted): void
    {
        $now = date('Y-m-d H:i:s');
        $common = [
            'smcreatorid' => self::ADMIN_USER_ID,
            'smownerid' => self::ADMIN_USER_ID,
            'modifiedby' => self::ADMIN_USER_ID,
            'createdtime' => $now,
            'modifiedtime' => $now,
            'deleted' => $deleted,
            'label' => 'rb-test-' . $id,
        ];
        $this->insertRow('vtiger_crmentity', 'crmid', $id, ['setype' => $module] + $common);
        $this->insertRow($baseTable, $baseIdColumn, $id, $baseColumns + $common);
    }

    private function backup(int $entityId, string $action, string $table, string $relColumn, string $refColumn, string $relatedIds): void
    {
        $this->db->pquery(
            'INSERT INTO vtiger_relatedlists_rb VALUES(?,?,?,?,?,?)',
            [$entityId, $action, $table, $relColumn, $refColumn, $relatedIds]
        );
    }

    private function fetchValue(string $sql, int $id): ?string
    {
        $result = $this->db->pquery($sql, [$id]);
        $this->assertNotFalse($result);
        if ($this->db->num_rows($result) === 0) {
            return null;
        }
        $value = $this->db->query_result($result, 0, 0);
        return $value === null ? null : (string) $value;
    }

    private function restore(string $module, int $id): void
    {
        $focus = CRMEntity::getInstance($module);
        $focus->restoreRelatedRecords($module, $id);
    }

    public function test_一緒に削除した関連レコード(): void
    {
        // 取引先と一緒に削除した案件（Accounts::unlinkDependencies() が控える形）
        $this->createRecord('Potentials', self::POTENTIAL_ID, 'vtiger_potential', 'potentialid', [
            'potential_no' => 'rb-test-' . self::POTENTIAL_ID,
            'potentialname' => 'rb-test',
            'related_to' => self::ACCOUNT_ID,
        ], 1);
        $this->backup(self::ACCOUNT_ID, RB_RECORD_UPDATED, 'vtiger_crmentity', 'deleted', 'crmid', (string) self::POTENTIAL_ID);

        $this->restore('Accounts', self::ACCOUNT_ID);

        // vtiger_crmentity と基本テーブルの両方で削除の印を外す
        $this->assertSame('0', $this->fetchValue('SELECT deleted FROM vtiger_crmentity WHERE crmid = ?', self::POTENTIAL_ID));
        $this->assertSame('0', $this->fetchValue('SELECT deleted FROM vtiger_potential WHERE potentialid = ?', self::POTENTIAL_ID));
        // 控えは消える
        $this->assertNull($this->fetchValue('SELECT entityid FROM vtiger_relatedlists_rb WHERE entityid = ?', self::ACCOUNT_ID));
    }

    public function test_外した参照項目(): void
    {
        // 取引先の削除で顧客担当者の取引先を 0 にした（Accounts::unlinkDependencies() が控える形）
        $this->createRecord('Contacts', self::CONTACT_ID, 'vtiger_contactdetails', 'contactid', [
            'contact_no' => 'rb-test-' . self::CONTACT_ID,
            'lastname' => 'rb-test',
            'accountid' => 0,
        ], 0);
        $this->backup(self::ACCOUNT_ID, RB_RECORD_UPDATED, 'vtiger_contactdetails', 'accountid', 'contactid', (string) self::CONTACT_ID);

        $this->restore('Accounts', self::ACCOUNT_ID);

        // 戻した取引先を参照し直す
        $this->assertSame((string) self::ACCOUNT_ID, $this->fetchValue('SELECT accountid FROM vtiger_contactdetails WHERE contactid = ?', self::CONTACT_ID));
    }

    public function test_削除した関連の行(): void
    {
        // 製品の削除で外した製品の関連（Products::unlinkDependencies() が控える形）
        $this->createRecord('Products', self::PRODUCT_ID, 'vtiger_products', 'productid', [
            'product_no' => 'rb-test-' . self::PRODUCT_ID,
            'productname' => 'rb-test',
        ], 0);
        $this->backup(self::PRODUCT_ID, RB_RECORD_DELETED, 'vtiger_seproductsrel', 'productid', 'crmid', (string) self::CONTACT_ID);
        $this->createRecord('Contacts', self::CONTACT_ID, 'vtiger_contactdetails', 'contactid', [
            'contact_no' => 'rb-test-' . self::CONTACT_ID,
            'lastname' => 'rb-test',
        ], 0);

        $this->restore('Products', self::PRODUCT_ID);

        // 関連の行を入れ直す（setype は関連先のモジュール）
        $this->assertSame((string) self::CONTACT_ID, $this->fetchValue('SELECT crmid FROM vtiger_seproductsrel WHERE productid = ?', self::PRODUCT_ID));
        $this->assertSame('Contacts', $this->fetchValue('SELECT setype FROM vtiger_seproductsrel WHERE productid = ?', self::PRODUCT_ID));
    }
}
