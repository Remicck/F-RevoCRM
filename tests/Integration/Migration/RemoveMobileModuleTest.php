<?php

declare(strict_types=1);
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

namespace Tests\Integration\Migration;

use Migration20261205160627_RemoveMobileModule as RemoveMobileMigration;
use PearDatabase;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;

/**
 * remove_mobile_module マイグレーション（旧スマホアプリ向け API の登録を外す）
 *
 * 対象: setup/migration/scripts/20261205160627_remove_mobile_module.php
 *
 *   1  vtiger_tab の Mobile と、tabid で結びつく行（権限・メニュー・リンク・版情報）を消す
 *   2  Web サービスの操作 mobile.*（handler_path が modules/Mobile/）とその引数を消す
 *   3  vtiger_mobile_alerts を削除する
 *   4  ほかのモジュール・ほかの Web サービス操作の行には触らない
 *   5  モジュール一覧のキャッシュファイル（tabdata.php）から Mobile が消える
 *   6  2 回実行しても、Mobile が無い DB で実行しても失敗しない（冪等性）
 *
 * テスト用DB に本物の Mobile の登録があれば退避して消し、検証用の登録（tabid FIXTURE_TAB_ID、
 * 操作 FIXTURE_OPERATION_IDS）を作って実行する。終了時に本物を戻す。
 * マイグレーションが作り直す tabdata.php・parent_tabdata.php も退避して戻す。
 *
 * マイグレーションの基底クラスが includes/runtime/LanguageHandler.php を実物で読み込み、
 * tests/Support/ のスタブと同名クラスになるため、独立したプロセスで動かす。
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class RemoveMobileModuleTest extends TestCase
{
    private const FIXTURE_TAB_ID = 9936;

    private const FIXTURE_OPERATION_IDS = [99022, 99023];

    private const ALERTS_BACKUP_TABLE = 'frtest_mobile_alerts_backup';

    private const CACHE_FILES = ['tabdata.php', 'parent_tabdata.php'];

    private ?PearDatabase $db = null;

    /** @var array<string, list<array<int|string, mixed>>> 退避した本物の行（テーブル名 => 行） */
    private array $savedRows = [];

    private bool $alertsBackedUp = false;

    /** @var array<string, string> 退避したキャッシュファイルの中身 */
    private array $savedFiles = [];

    private function db(): PearDatabase
    {
        $db = $this->db;
        if (!$db instanceof PearDatabase) {
            $db = PearDatabase::getInstance();
            $this->db = $db;
        }

        return $db;
    }

    protected function setUp(): void
    {
        // 分離した子プロセス側で読み込む。親プロセスにはスタブが居るため二重宣言になる。
        $root = dirname(__DIR__, 3);
        require_once $root . '/include/utils/CommonUtils.php';
        require_once $root . '/setup/migration/scripts/20261205160627_remove_mobile_module.php';

        try {
            $result = $this->db()->pquery('SELECT 1 AS ok FROM vtiger_tab LIMIT 1', []);
        } catch (\Throwable $e) {
            self::markTestSkipped('テスト用DBに接続できないため実行しない: ' . $e->getMessage());
        }
        if ($result === false) {
            self::markTestSkipped('テスト用DBに接続できないため実行しない');
        }

        foreach (self::CACHE_FILES as $file) {
            $contents = file_get_contents($root . '/' . $file);
            self::assertIsString($contents, $file . ' を読めない');
            $this->savedFiles[$file] = $contents;
        }

        $this->backUpRealRegistration();
        $this->insertFixture();
    }

    protected function tearDown(): void
    {
        if ($this->db === null) {
            return;
        }
        $this->removeFixture();
        $this->restoreRealRegistration();

        $root = dirname(__DIR__, 3);
        foreach ($this->savedFiles as $file => $contents) {
            file_put_contents($root . '/' . $file, $contents);
        }
    }

    public function testRemovesModuleRegistrationOperationsAndAlertsTable(): void
    {
        $otherProfileRows = $this->countRows('SELECT COUNT(*) AS n FROM vtiger_profile2tab WHERE tabid <> ?', [self::FIXTURE_TAB_ID]);
        $otherOperations = $this->countRows('SELECT COUNT(*) AS n FROM vtiger_ws_operation WHERE operationid NOT IN (?, ?)', self::FIXTURE_OPERATION_IDS);
        $otherParameters = $this->countRows('SELECT COUNT(*) AS n FROM vtiger_ws_operation_parameters WHERE operationid NOT IN (?, ?)', self::FIXTURE_OPERATION_IDS);

        $this->runMigration();

        self::assertSame(0, $this->countRows('SELECT COUNT(*) AS n FROM vtiger_tab WHERE name = ?', ['Mobile']));
        foreach (RemoveMobileMigration::TABID_TABLES as $table) {
            self::assertSame(
                0,
                $this->countRows("SELECT COUNT(*) AS n FROM `{$table}` WHERE tabid = ?", [self::FIXTURE_TAB_ID]),
                $table . ' に Mobile の行が残っている'
            );
        }
        self::assertSame(0, $this->countRows('SELECT COUNT(*) AS n FROM vtiger_ws_operation WHERE handler_path LIKE ?', ['modules/Mobile/%']));
        self::assertSame(0, $this->countRows('SELECT COUNT(*) AS n FROM vtiger_ws_operation_parameters WHERE operationid IN (?, ?)', self::FIXTURE_OPERATION_IDS));
        self::assertFalse($this->tableExists(RemoveMobileMigration::ALERTS_TABLE));

        // ほかの行には触らない
        self::assertSame($otherProfileRows, $this->countRows('SELECT COUNT(*) AS n FROM vtiger_profile2tab WHERE tabid <> ?', [self::FIXTURE_TAB_ID]));
        self::assertSame($otherOperations, $this->countRows('SELECT COUNT(*) AS n FROM vtiger_ws_operation', []));
        self::assertSame($otherParameters, $this->countRows('SELECT COUNT(*) AS n FROM vtiger_ws_operation_parameters', []));
        self::assertSame(1, $this->countRows('SELECT COUNT(*) AS n FROM vtiger_ws_operation WHERE name = ?', ['login']));
        self::assertSame(1, $this->countRows('SELECT COUNT(*) AS n FROM vtiger_tab WHERE name = ?', ['Accounts']));
    }

    public function testRegeneratesTabDataWithoutMobile(): void
    {
        $this->runMigration();

        $contents = file_get_contents(dirname(__DIR__, 3) . '/tabdata.php');
        self::assertIsString($contents);
        self::assertStringNotContainsString("'Mobile'", $contents);
        self::assertStringContainsString("'Accounts'", $contents);
    }

    public function testRunningTwiceOrWithoutMobileDoesNotFail(): void
    {
        $this->runMigration();
        $this->runMigration();

        self::assertSame(0, $this->countRows('SELECT COUNT(*) AS n FROM vtiger_tab WHERE name = ?', ['Mobile']));
        self::assertFalse($this->tableExists(RemoveMobileMigration::ALERTS_TABLE));
    }

    /**
     * process() を直接呼ぶ。実行記録（com_vtiger_migrations）は残さない。進捗の echo は捨てる。
     */
    private function runMigration(): void
    {
        ob_start();
        try {
            (new RemoveMobileMigration())->process();
        } finally {
            ob_end_clean();
        }
    }

    private function insertFixture(): void
    {
        $tabId = self::FIXTURE_TAB_ID;
        $this->db()->pquery(
            'INSERT INTO vtiger_tab (tabid, name, presence, tabsequence, tablabel, customized, ownedby, isentitytype, version, parent)'
            . " VALUES (?, 'Mobile', 0, -1, 'Mobile', 1, 0, 0, '2.0', '')",
            [$tabId]
        );
        $this->db()->pquery('INSERT INTO vtiger_profile2tab (profileid, tabid, permissions) VALUES (1, ?, 0), (2, ?, 0)', [$tabId, $tabId]);
        $this->db()->pquery('INSERT INTO vtiger_profile2standardpermissions (profileid, tabid, operation, permissions) VALUES (1, ?, 0, 0)', [$tabId]);
        $this->db()->pquery('INSERT INTO vtiger_profile2utility (profileid, tabid, activityid, permission) VALUES (1, ?, 1, 0)', [$tabId]);
        $this->db()->pquery('INSERT INTO vtiger_parenttabrel (parenttabid, tabid, sequence) VALUES (1, ?, 99)', [$tabId]);
        $this->db()->pquery("INSERT INTO vtiger_app2tab (tabid, appname, sequence, visible) VALUES (?, 'TOOLS', 99, 1)", [$tabId]);
        $this->db()->pquery(
            "INSERT INTO vtiger_links (linkid, tabid, linktype, linklabel, linkurl) VALUES (?, ?, 'HEADERSCRIPT', 'FRTestMobile', 'modules/Mobile/x.js')",
            [999936, $tabId]
        );
        $this->db()->pquery("INSERT INTO vtiger_tab_info (tabid, prefname, prefvalue) VALUES (?, 'vtiger_min_version', '6.0.0rc')", [$tabId]);

        [$fetchAlerts, $fetchRecord] = self::FIXTURE_OPERATION_IDS;
        $this->db()->pquery(
            'INSERT INTO vtiger_ws_operation (operationid, name, handler_path, handler_method, type, prelogin) VALUES'
            . " (?, 'mobile.fetchallalerts', 'modules/Mobile/api/wsapi.php', 'mobile_ws_fetchAllAlerts', 'POST', 0),"
            . " (?, 'mobile.fetchrecord', 'modules/Mobile/api/wsapi.php', 'mobile_ws_fetchRecord', 'POST', 0)",
            [$fetchAlerts, $fetchRecord]
        );
        $this->db()->pquery("INSERT INTO vtiger_ws_operation_parameters (operationid, name, type, sequence) VALUES (?, 'record', 'string', 1)", [$fetchRecord]);

        $this->db()->pquery(
            'CREATE TABLE `' . RemoveMobileMigration::ALERTS_TABLE . '` (
                `id` int NOT NULL AUTO_INCREMENT,
                `handler_path` varchar(500) DEFAULT NULL,
                `handler_class` varchar(50) DEFAULT NULL,
                `sequence` int DEFAULT NULL,
                `deleted` int NOT NULL DEFAULT 0,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci',
            []
        );
        $this->db()->pquery(
            'INSERT INTO `' . RemoveMobileMigration::ALERTS_TABLE . "` (handler_path, handler_class, deleted) VALUES ('modules/Mobile/api/ws/models/alerts/Projects.php', 'Mobile_WS_AlertModel_Projects', 0)",
            []
        );
    }

    private function removeFixture(): void
    {
        $tabId = self::FIXTURE_TAB_ID;
        foreach (RemoveMobileMigration::TABID_TABLES as $table) {
            $this->db()->pquery("DELETE FROM `{$table}` WHERE tabid = ?", [$tabId]);
        }
        $this->db()->pquery('DELETE FROM vtiger_tab WHERE tabid = ?', [$tabId]);
        $this->db()->pquery('DELETE FROM vtiger_ws_operation_parameters WHERE operationid IN (?, ?)', self::FIXTURE_OPERATION_IDS);
        $this->db()->pquery('DELETE FROM vtiger_ws_operation WHERE operationid IN (?, ?)', self::FIXTURE_OPERATION_IDS);
        $this->db()->pquery('DROP TABLE IF EXISTS `' . RemoveMobileMigration::ALERTS_TABLE . '`', []);
    }

    /**
     * 本物の Mobile の登録を退避して消す（あれば）
     */
    private function backUpRealRegistration(): void
    {
        // 前回の実行が異常終了して tearDown が走らなかった場合、退避したテーブルが残っている
        if ($this->tableExists(self::ALERTS_BACKUP_TABLE)) {
            $this->db()->pquery('DROP TABLE IF EXISTS `' . RemoveMobileMigration::ALERTS_TABLE . '`', []);
            $this->db()->pquery('RENAME TABLE `' . self::ALERTS_BACKUP_TABLE . '` TO `' . RemoveMobileMigration::ALERTS_TABLE . '`', []);
        }

        $tabIds = $this->column('SELECT tabid FROM vtiger_tab WHERE name = ?', ['Mobile'], 'tabid');
        foreach ($tabIds as $tabId) {
            foreach (RemoveMobileMigration::TABID_TABLES as $table) {
                $this->saveAndDelete($table, 'tabid = ?', [$tabId]);
            }
            $this->saveAndDelete('vtiger_tab', 'tabid = ?', [$tabId]);
        }

        $operationIds = $this->column(
            'SELECT operationid FROM vtiger_ws_operation WHERE handler_path LIKE ?',
            ['modules/Mobile/%'],
            'operationid'
        );
        foreach ($operationIds as $operationId) {
            $this->saveAndDelete('vtiger_ws_operation_parameters', 'operationid = ?', [$operationId]);
            $this->saveAndDelete('vtiger_ws_operation', 'operationid = ?', [$operationId]);
        }

        if ($this->tableExists(RemoveMobileMigration::ALERTS_TABLE)) {
            $this->db()->pquery('RENAME TABLE `' . RemoveMobileMigration::ALERTS_TABLE . '` TO `' . self::ALERTS_BACKUP_TABLE . '`', []);
            $this->alertsBackedUp = true;
        }
    }

    private function restoreRealRegistration(): void
    {
        // 親（vtiger_tab・vtiger_ws_operation）を先に戻す
        $order = ['vtiger_tab', 'vtiger_ws_operation'];
        $tables = array_unique(array_merge(
            array_values(array_intersect($order, array_keys($this->savedRows))),
            array_keys($this->savedRows)
        ));
        foreach ($tables as $table) {
            foreach ($this->savedRows[$table] as $row) {
                $columns = array_keys($row);
                $this->db()->pquery(
                    "INSERT INTO `{$table}` (`" . implode('`, `', $columns) . '`) VALUES ('
                    . implode(', ', array_fill(0, count($columns), '?')) . ')',
                    array_values($row)
                );
            }
        }
        $this->savedRows = [];

        if ($this->alertsBackedUp) {
            $this->db()->pquery('DROP TABLE IF EXISTS `' . RemoveMobileMigration::ALERTS_TABLE . '`', []);
            $this->db()->pquery('RENAME TABLE `' . self::ALERTS_BACKUP_TABLE . '` TO `' . RemoveMobileMigration::ALERTS_TABLE . '`', []);
            $this->alertsBackedUp = false;
        }
    }

    /**
     * @param list<int|string> $params
     */
    private function saveAndDelete(string $table, string $where, array $params): void
    {
        $result = $this->db()->pquery("SELECT * FROM `{$table}` WHERE {$where}", $params);
        self::assertNotFalse($result);
        while ($row = $this->db()->fetchByAssoc($result, -1, false)) {
            $this->savedRows[$table][] = $row;
        }
        $this->db()->pquery("DELETE FROM `{$table}` WHERE {$where}", $params);
    }

    /**
     * @param list<int|string> $params
     *
     * @return list<int>
     */
    private function column(string $sql, array $params, string $column): array
    {
        $result = $this->db()->pquery($sql, $params);
        self::assertNotFalse($result);
        $values = [];
        while ($row = $this->db()->fetchByAssoc($result)) {
            $values[] = (int) $row[$column];
        }

        return $values;
    }

    /**
     * @param list<int|string> $params
     */
    private function countRows(string $sql, array $params): int
    {
        $result = $this->db()->pquery($sql, $params);
        self::assertNotFalse($result);

        return (int) $this->db()->query_result($result, 0, 'n');
    }

    private function tableExists(string $table): bool
    {
        $result = $this->db()->pquery('SHOW TABLES LIKE ?', [$table]);

        return $result !== false && $this->db()->num_rows($result) > 0;
    }
}
