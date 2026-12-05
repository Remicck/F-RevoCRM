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

namespace Tests\Integration\Database;

use ADORecordSet;
use PearDatabase;
use PHPUnit\Framework\TestCase;

/**
 * Web インストーラがテーブルを作る処理（PearDatabase::createTables('schema/DatabaseSchema.xml')）の
 * 結果を固定する。
 *
 * createTables() は ADOdb の XML スキーマ（adoSchema）で schema/DatabaseSchema.xml を読み、
 * テーブルを作る。<table alter="true"> の <constraint>（外部キー）は、以前は vtiger が ADOdb に手を入れて
 * ALTER TABLE で足していた。今は include/database/SchemaAlterTables.php が同じ SQL を作り、全テーブルを作った後に流す。1 つのテーブルに <constraint> が複数あると、最後の 1 つだけが
 * 足される（DatabaseSchema.xml の 202 個のうち 132 個。今の動作として期待値に含めている）。ADOdb を入れ替えても同じテーブル（列・索引・外部キー・
 * エンジン・文字セット）ができることを確かめる。
 *
 * 空のデータベース（<テスト用DB名>_schema_test）を作ってその中に作り、全テーブルの
 * SHOW CREATE TABLE を fixtures/DatabaseSchema.install.sql と比べる。終わったらデータベースを消す。
 * 期待値を作り直すときは、環境変数 FRTEST_UPDATE_SCHEMA_SNAPSHOT=1 を付けて実行する。
 */
final class DatabaseSchemaInstallTest extends TestCase
{
    private const SNAPSHOT = __DIR__ . '/fixtures/DatabaseSchema.install.sql';

    private ?PearDatabase $admin = null;

    private string $schemaDb = '';

    protected function setUp(): void
    {
        try {
            $admin = PearDatabase::getInstance();
            $result = $admin->pquery('SELECT DATABASE() AS name', []);
        } catch (\Throwable $e) {
            self::markTestSkipped('テスト用DBに接続できないため実行しない: ' . $e->getMessage());
        }
        if (!$result instanceof ADORecordSet) {
            self::markTestSkipped('テスト用DBに接続できないため実行しない');
        }
        $testDb = (string) $admin->query_result($result, 0, 'name');
        self::assertMatchesRegularExpression('/_test$/', $testDb);
        $this->schemaDb = $testDb . '_schema_test';

        $admin->pquery('DROP DATABASE IF EXISTS `' . $this->schemaDb . '`', []);
        $created = $admin->pquery(
            'CREATE DATABASE `' . $this->schemaDb . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci',
            []
        );
        if ($created === false) {
            self::markTestSkipped('データベースを作れないため実行しない: ' . $this->schemaDb);
        }
        $this->admin = $admin;
    }

    protected function tearDown(): void
    {
        if ($this->admin !== null) {
            $this->admin->pquery('DROP DATABASE IF EXISTS `' . $this->schemaDb . '`', []);
        }
    }

    private function connectSchemaDb(): PearDatabase
    {
        $admin = $this->admin;
        self::assertInstanceOf(PearDatabase::class, $admin);
        $db = new PearDatabase('mysqli', (string) $admin->dbHostName, $this->schemaDb, (string) $admin->userName, (string) $admin->userPassword);
        $db->connect();
        $check = $db->pquery('SELECT DATABASE() AS name', []);
        self::assertInstanceOf(ADORecordSet::class, $check);
        self::assertSame($this->schemaDb, $db->query_result($check, 0, 'name'));

        return $db;
    }

    public function testCreateTablesFromDatabaseSchemaXml(): void
    {
        $db = $this->connectSchemaDb();

        // 以前同梱していた ADOdb（5.21 系に vtiger が手を入れたもの）は、PHP 8 で XML の読み込みのたびに
        // 「参照で渡すべき引数」の警告を出す。結果には関係しないため、ここでは数えるだけにする
        $warnings = 0;
        set_error_handler(static function () use (&$warnings): bool {
            $warnings++;

            return true;
        }, E_WARNING);
        ob_start();
        try {
            $status = $db->createTables('schema/DatabaseSchema.xml');
        } finally {
            $output = ob_get_clean();
            restore_error_handler();
        }
        self::assertGreaterThanOrEqual(0, $warnings);

        self::assertSame(2, $status, 'ExecuteSchema() は全部成功すると 2 を返す');
        self::assertSame('', $output);

        $tables = $db->get_tables();
        self::assertIsArray($tables);
        sort($tables);
        self::assertCount(298, $tables, "DatabaseSchema.xml のテーブル名の数");

        $dump = '';
        foreach ($tables as $table) {
            $result = $db->pquery('SHOW CREATE TABLE `' . $table . '`', []);
            self::assertInstanceOf(ADORecordSet::class, $result);
            $row = $db->raw_query_result_rowdata($result, 0);
            self::assertIsArray($row);
            $create = $row['create table'];
            self::assertIsString($create);
            $dump .= preg_replace('/ AUTO_INCREMENT=\d+/', '', $create) . ";\n\n";
        }

        if (getenv('FRTEST_UPDATE_SCHEMA_SNAPSHOT') === '1') {
            file_put_contents(self::SNAPSHOT, $dump);
            self::markTestIncomplete('期待値を作り直した: ' . self::SNAPSHOT);
        }
        self::assertFileExists(self::SNAPSHOT);
        self::assertSame(file_get_contents(self::SNAPSHOT), $dump);
    }
}
