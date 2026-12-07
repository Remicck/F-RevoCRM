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

use ADOConnection;
use ADORecordSet;
use PearDatabase;
use PHPUnit\Framework\TestCase;

/**
 * DB 接続（include/database/PearDatabase.php）と、その下の ADOdb（mysqli ドライバ）の動作を固定する。
 *
 * ADOdb を入れ替えても、アプリから見た動作が変わらないことを確かめるためのテスト。
 * 検証用のテーブル（frtest_adodb_*）を作って使い、終わったら消す。
 *
 *   1  pquery(): ? の置き換え（文字列・NULL・数値・引用符・バックスラッシュ・絵文字）、
 *      パラメータなし（convert2Sql）、avoidPreparedSql、入れ子の配列のパラメータ
 *   2  結果の読み出し: num_rows・num_fields・query_result（HTML エスケープ）・query_result_rowdata・
 *      raw_query_result_rowdata・fetchByAssoc・fetch_array・getNextRow・field_name・getFieldsArray、
 *      値の型（数値も文字列で返る）、NULL、foreach で回したとき
 *   3  Insert_ID・getLastInsertID・getAffectedRowCount・getOne・limitQuery・requirePsSingleResult
 *   4  トランザクション: startTransaction / completeTransaction でのコミット、失敗した SQL での
 *      ロールバック、FailTrans、入れ子
 *   5  MetaColumns・getColumnNames・get_tables・getUniqueID（GenID）・quote・sql_escape_string・
 *      formatDate・SQL の誤りでの戻り値とエラー
 */
final class PearDatabaseAdodbTest extends TestCase
{
    private const TABLE = 'frtest_adodb_basic';

    private const SEQ = 'frtest_adodb_counter';

    private ?PearDatabase $db = null;

    private function db(): PearDatabase
    {
        $db = $this->db;
        self::assertInstanceOf(PearDatabase::class, $db);

        return $db;
    }

    private function conn(): ADOConnection
    {
        $conn = $this->db()->database;
        self::assertInstanceOf(ADOConnection::class, $conn);

        return $conn;
    }

    protected function setUp(): void
    {
        try {
            $db = PearDatabase::getInstance();
            $result = $db->pquery('SELECT 1 AS ok', []);
        } catch (\Throwable $e) {
            self::markTestSkipped('テスト用DBに接続できないため実行しない: ' . $e->getMessage());
        }
        if ($result === false) {
            self::markTestSkipped('テスト用DBに接続できないため実行しない');
        }
        $this->db = $db;
        $this->dropTables();
        $db->pquery(
            'CREATE TABLE ' . self::TABLE . ' (
                id INT NOT NULL AUTO_INCREMENT,
                name VARCHAR(100) NULL,
                amount DECIMAL(10,2) NOT NULL DEFAULT 0,
                qty INT NULL,
                created DATETIME NULL,
                flag TINYINT(1) NOT NULL DEFAULT 1,
                note TEXT NULL,
                PRIMARY KEY (id),
                KEY name_idx (name)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci',
            []
        );
    }

    protected function tearDown(): void
    {
        if ($this->db === null) {
            return;
        }
        $this->dropTables();
    }

    private function dropTables(): void
    {
        $this->db()->pquery('DROP TABLE IF EXISTS ' . self::TABLE, []);
        $this->db()->pquery('DROP TABLE IF EXISTS ' . self::SEQ . '_seq', []);
    }

    private function insert(string $name, string $amount = '1.50', ?int $qty = 3): int
    {
        $this->db()->pquery(
            'INSERT INTO ' . self::TABLE . ' (name, amount, qty, created, note) VALUES (?, ?, ?, ?, ?)',
            [$name, $amount, $qty, '2026-01-02 03:04:05', 'note of ' . $name]
        );

        return (int) $this->db()->getLastInsertID();
    }

    private function rowCount(): int
    {
        $result = $this->db()->pquery('SELECT COUNT(*) AS c FROM ' . self::TABLE, []);
        self::assertInstanceOf(ADORecordSet::class, $result);

        return (int) $this->db()->query_result($result, 0, 'c');
    }

    /**
     * @return array<string, mixed>
     */
    private function rawRow(int $id): array
    {
        $result = $this->db()->pquery('SELECT * FROM ' . self::TABLE . ' WHERE id = ?', [$id]);
        self::assertInstanceOf(ADORecordSet::class, $result);
        $row = $this->db()->raw_query_result_rowdata($result, 0);
        self::assertIsArray($row);

        /** @var array<string, mixed> $row */
        return $row;
    }

    /**
     * ADOdb の列の情報（ADOFieldObject）の値を配列で取り出す。
     *
     * @return array<string, mixed>
     */
    private static function props(object $object): array
    {
        return get_object_vars($object);
    }

    /**
     * @return array<int|string, string>
     */
    private static function both(string $name, string $qty): array
    {
        return [0 => $name, 'name' => $name, 1 => $qty, 'qty' => $qty];
    }

    public function testPqueryBindsValues(): void
    {
        $values = [
            "O'Reilly",
            'back\\slash',
            'double "quote"',
            'question ? mark',
            '日本語の名前',
            '絵文字😀',
            '',
        ];
        foreach ($values as $value) {
            $id = $this->insert($value);
            self::assertSame($value, $this->rawRow($id)['name'], $value);
        }

        $this->db()->pquery('INSERT INTO ' . self::TABLE . ' (name, qty) VALUES (?, ?)', [null, null]);
        $id = (int) $this->db()->getLastInsertID();
        $row = $this->rawRow($id);
        self::assertNull($row['name']);
        self::assertNull($row['qty']);
    }

    /**
     * パラメータを SQL に埋め込むとき（avoidPreparedSql）、SQL の中の引用符で囲んだ文字列に当たると
     * PreparedQMark2SqlValue::call() が無いキー（$matches[3]）を読み、警告が出る（今の動作）。
     */
    public function testPqueryWithoutParamsAndAvoidPreparedSql(): void
    {
        $warnings = [];
        set_error_handler(static function (int $errno, string $errstr) use (&$warnings): bool {
            $warnings[] = $errstr;

            return true;
        }, E_WARNING);
        try {
            $this->runWithoutParamsAndAvoidPreparedSql();
        } finally {
            restore_error_handler();
        }
        self::assertSame(['Undefined array key 3', 'Undefined array key 3'], $warnings);
    }

    private function runWithoutParamsAndAvoidPreparedSql(): void
    {
        $db = $this->db();
        $db->pquery('INSERT INTO ' . self::TABLE . " (name) VALUES ('literal ? kept')", []);
        $id = (int) $db->getLastInsertID();
        self::assertSame('literal ? kept', $this->rawRow($id)['name']);

        $db->avoidPreparedSql = true;
        try {
            $db->pquery('INSERT INTO ' . self::TABLE . " (name, note) VALUES (?, 'a ? b')", ["it's"]);
            $id2 = (int) $db->getLastInsertID();
        } finally {
            $db->avoidPreparedSql = false;
        }
        self::assertSame("it's", $this->rawRow($id2)['name']);
        self::assertSame('a ? b', $this->rawRow($id2)['note']);

        // 文字列は ADOdb の Quote()（mysqli_real_escape_string）でバックスラッシュを使ってエスケープする
        self::assertSame("SELECT 'x?', 'a\\'b', NULL, 5", $db->convert2Sql("SELECT 'x?', ?, ?, ?", ["a'b", null, 5]));
    }

    public function testPqueryFlattensNestedParams(): void
    {
        $a = $this->insert('a');
        $b = $this->insert('b');
        $c = $this->insert('c');

        $result = $this->db()->pquery(
            'SELECT name FROM ' . self::TABLE . ' WHERE id IN (?, ?) OR name = ? ORDER BY id',
            [[$a, $b], ['k' => 'c']]
        );
        self::assertInstanceOf(ADORecordSet::class, $result);
        self::assertSame(3, $this->db()->num_rows($result));
        self::assertGreaterThan(0, $c);
    }

    public function testReadingResults(): void
    {
        $db = $this->db();
        $this->insert('<b>A & "B"</b>', '10.25', 7);
        $this->insert('second', '0.00', null);

        $result = $db->pquery('SELECT id, name, amount, qty, created, flag FROM ' . self::TABLE . ' ORDER BY id', []);
        self::assertInstanceOf(ADORecordSet::class, $result);

        self::assertSame(2, $db->num_rows($result));
        self::assertSame(2, $db->getRowCount($result));
        self::assertSame(6, $db->num_fields($result));

        // query_result は HTML エスケープする。数値も文字列で返る
        self::assertSame('&lt;b&gt;A &amp; &quot;B&quot;&lt;/b&gt;', $db->query_result($result, 0, 'name'));
        self::assertSame('10.25', $db->query_result($result, 0, 'amount'));
        self::assertSame('7', $db->query_result($result, 0, 'qty'));
        self::assertSame('1', $db->query_result($result, 0, 'flag'));
        self::assertSame('2026-01-02 03:04:05', $db->query_result($result, 0, 'created'));
        self::assertNull($db->query_result($result, 1, 'qty'));
        // 無い行を指すと Move() が失敗し、移動しないまま次の行を読む（今の動作）
        self::assertSame('&lt;b&gt;A &amp; &quot;B&quot;&lt;/b&gt;', $db->query_result($result, 5, 'name'));

        $rowdata = $db->query_result_rowdata($result, 0);
        self::assertIsArray($rowdata);
        self::assertSame('&lt;b&gt;A &amp; &quot;B&quot;&lt;/b&gt;', $rowdata['name']);
        self::assertSame('10.25', $rowdata['amount']);
        self::assertSame([0, 'id', 1, 'name', 2, 'amount', 3, 'qty', 4, 'created', 5, 'flag'], array_keys($rowdata), '番号と名前の両方のキー');

        $raw = $db->raw_query_result_rowdata($result, 0);
        self::assertIsArray($raw);
        self::assertSame('<b>A & "B"</b>', $raw['name']);
        self::assertIsString($raw['id']);

        $second = $db->raw_query_result_rowdata($result, 1);
        self::assertIsArray($second);
        self::assertSame('0.00', $second['amount']);
        self::assertNull($second['qty']);
    }

    public function testFetchByAssocAndOthers(): void
    {
        $db = $this->db();
        $this->insert('one & one');
        $this->insert('two');

        $result = $db->pquery('SELECT name, qty FROM ' . self::TABLE . ' ORDER BY id', []);
        self::assertInstanceOf(ADORecordSet::class, $result);
        self::assertSame(['name' => 'one &amp; one', 'qty' => '3'], $db->fetchByAssoc($result));
        self::assertSame(['name' => 'two', 'qty' => '3'], $db->fetchByAssoc($result));
        self::assertNull($db->fetchByAssoc($result));

        $result = $db->pquery('SELECT name, qty FROM ' . self::TABLE . ' ORDER BY id', []);
        self::assertInstanceOf(ADORecordSet::class, $result);
        self::assertSame(['name' => 'two', 'qty' => '3'], $db->fetchByAssoc($result, 1));
        // 最後の行を読んだ後は EOF のため、行番号を渡しても null（行番号より先に EOF を見る）
        self::assertNull($db->fetchByAssoc($result, 0, false));
        $result->MoveFirst();
        self::assertSame(['name' => 'one & one', 'qty' => '3'], $db->fetchByAssoc($result, 0, false));

        $result = $db->pquery('SELECT name, qty FROM ' . self::TABLE . ' ORDER BY id', []);
        self::assertInstanceOf(ADORecordSet::class, $result);
        // 既定の取り出し方（ADODB_FETCH_DEFAULT）では、列の番号と名前の両方のキーが入る
        self::assertSame(self::both('one &amp; one', '3'), $db->fetch_array($result));
        self::assertSame(self::both('two', '3'), $db->fetch_array($result));
        self::assertNull($db->fetch_array($result));

        $result = $db->pquery('SELECT name, qty FROM ' . self::TABLE . ' ORDER BY id', []);
        self::assertInstanceOf(ADORecordSet::class, $result);
        self::assertSame(self::both('one &amp; one', '3'), $db->getNextRow($result));
        self::assertSame(self::both('two', '3'), $db->fetch_row($result));
        self::assertFalse($db->getNextRow($result));

        $result = $db->pquery('SELECT name, qty FROM ' . self::TABLE . ' ORDER BY id', []);
        self::assertInstanceOf(ADORecordSet::class, $result);
        $rows = [];
        foreach ($result as $key => $row) {
            self::assertIsInt($key);
            $rows[$key] = $row;
        }
        self::assertSame([0 => self::both('one & one', '3'), 1 => self::both('two', '3')], $rows);

        $result = $db->pquery('SELECT name, qty FROM ' . self::TABLE . ' ORDER BY id', []);
        self::assertInstanceOf(ADORecordSet::class, $result);
        self::assertSame([self::both('one & one', '3'), self::both('two', '3')], $result->GetRows());
    }

    /**
     * パラメータ付きの SELECT でも、パラメータなしと同じく値は文字列で返る（整数の列も）。
     * ? の置き換えは ADOdb が SQL の文字列を組み立てて行う（サーバー側のプリペアドステートメントではない）。
     */
    public function testSelectWithParamsReturnsStrings(): void
    {
        $db = $this->db();
        $id = $this->insert('typed', '10.25', 7);

        $result = $db->pquery('SELECT id, name, amount, qty, created, flag, ? AS literal FROM ' . self::TABLE . ' WHERE id = ? AND qty = ?', ['lit', $id, 7]);
        self::assertInstanceOf(ADORecordSet::class, $result);
        $row = $db->raw_query_result_rowdata($result, 0);
        self::assertIsArray($row);
        self::assertSame([
            0 => (string) $id, 'id' => (string) $id,
            1 => 'typed', 'name' => 'typed',
            2 => '10.25', 'amount' => '10.25',
            3 => '7', 'qty' => '7',
            4 => '2026-01-02 03:04:05', 'created' => '2026-01-02 03:04:05',
            5 => '1', 'flag' => '1',
            6 => 'lit', 'literal' => 'lit',
        ], $row);

        // 数値の文字列と数値は同じに扱われる
        $byString = $db->pquery('SELECT COUNT(*) AS c FROM ' . self::TABLE . ' WHERE id = ?', [(string) $id]);
        self::assertInstanceOf(ADORecordSet::class, $byString);
        self::assertSame('1', $db->query_result($byString, 0, 'c'));
    }

    /**
     * パラメータを使う SQL では、文字列のリテラルの中の ? もパラメータの数に数える。数が合わないと
     * ADOdb がメッセージを出力し（画面にそのまま出る）、pquery() は false を返す（今の動作）。
     */
    public function testQuestionMarkInLiteralWithParamsFails(): void
    {
        ob_start();
        try {
            $literal = $this->db()->pquery("SELECT '?' AS q, ? AS v", ['x']);
        } finally {
            $output = ob_get_clean();
        }

        self::assertFalse($literal);
        self::assertSame("Input array has 1 params, does not match query: 'SELECT &#039;?&#039; AS q, ? AS v'\n", $output);
    }

    public function testFieldInformation(): void
    {
        $db = $this->db();
        $this->insert('x');
        $result = $db->pquery('SELECT id, name, amount, created, note FROM ' . self::TABLE, []);
        self::assertInstanceOf(ADORecordSet::class, $result);

        $field = $db->field_name($result, 1);
        self::assertIsObject($field);
        self::assertSame('name', self::props($field)['name']);
        self::assertSame(['id', 'name', 'amount', 'created', 'note'], $db->getFieldsArray($result));

        $types = [];
        for ($i = 0; $i < 5; $i++) {
            $f = $result->FetchField($i);
            self::assertIsObject($f);
            $props = self::props($f);
            self::assertIsString($props['name']);
            // mysqli の列の型は MYSQLI_TYPE_* の数値
            self::assertIsInt($props['type']);
            $types[$props['name']] = [$props['type'], $props['max_length'], $result->MetaType($props['type'])];
        }
        self::assertSame([
            'id' => [3, 0, 'I'],
            'name' => [253, 0, 'C'],
            'amount' => [246, 0, 'N'],
            'created' => [12, 0, 'T'],
            'note' => [252, 0, 'X'],
        ], $types);
    }

    public function testInsertIdAffectedRowsGetOneLimitQuery(): void
    {
        $db = $this->db();
        $first = $this->insert('a');
        $second = $this->insert('b');
        self::assertSame($first + 1, $second);
        self::assertSame((string) $second, (string) $this->conn()->Insert_ID());

        $db->pquery('UPDATE ' . self::TABLE . ' SET qty = ? WHERE id IN (?, ?)', [9, $first, $second]);
        $unused = null;
        self::assertSame(2, $db->getAffectedRowCount($unused));
        $db->pquery('UPDATE ' . self::TABLE . ' SET qty = ? WHERE id IN (?, ?)', [9, $first, $second]);
        self::assertSame(0, $db->getAffectedRowCount($unused), '値が同じなら 0 行');

        self::assertSame('b', $db->getOne('SELECT name FROM ' . self::TABLE . ' WHERE id = ' . $second));
        self::assertNull($db->getOne('SELECT name FROM ' . self::TABLE . ' WHERE id = -1'));

        $this->insert('c');
        $limited = $db->limitQuery('SELECT name FROM ' . self::TABLE . ' ORDER BY id', 1, 2);
        self::assertInstanceOf(ADORecordSet::class, $limited);
        self::assertSame(2, $db->num_rows($limited));
        self::assertSame('b', $db->query_result($limited, 0, 'name'));
        self::assertSame('c', $db->query_result($limited, 1, 'name'));

        $single = $db->requirePsSingleResult('SELECT name FROM ' . self::TABLE . ' WHERE id = ?', [$first]);
        self::assertInstanceOf(ADORecordSet::class, $single);
        self::assertSame('', $db->requirePsSingleResult('SELECT name FROM ' . self::TABLE, []));
    }

    /**
     * PearDatabase の startTransaction()・completeTransaction() は何もしない（AUTOCOMMIT=1 にするだけ）。
     * 途中の SQL が失敗しても、それまでの変更はそのまま残る。
     */
    public function testPearDatabaseTransactionMethodsDoNotWrap(): void
    {
        $db = $this->db();
        $db->startTransaction();
        $this->insert('kept');
        $failed = $db->pquery('INSERT INTO frtest_adodb_missing_table (x) VALUES (?)', [1]);
        self::assertFalse($failed);
        self::assertFalse($db->hasFailedTransaction());
        $db->completeTransaction();

        self::assertSame(1, $this->rowCount());
    }

    public function testAdodbSmartTransactionCommits(): void
    {
        $conn = $this->conn();
        $conn->StartTrans();
        $this->insert('in transaction');
        self::assertFalse($conn->HasFailedTrans());
        self::assertTrue($conn->CompleteTrans());

        self::assertSame(1, $this->rowCount());
    }

    public function testAdodbSmartTransactionRollsBackOnFailedQuery(): void
    {
        $conn = $this->conn();
        $conn->StartTrans();
        $this->insert('will be rolled back');
        self::assertFalse($this->db()->pquery('INSERT INTO frtest_adodb_missing_table (x) VALUES (?)', [1]));
        self::assertTrue($conn->HasFailedTrans());
        self::assertFalse($conn->CompleteTrans());

        self::assertSame(0, $this->rowCount());
        self::assertFalse($conn->HasFailedTrans(), 'CompleteTrans の後は失敗の印が消える');
    }

    public function testAdodbFailTransRollsBack(): void
    {
        $conn = $this->conn();
        $conn->StartTrans();
        $this->insert('x');
        $conn->FailTrans();
        self::assertFalse($conn->CompleteTrans());

        self::assertSame(0, $this->rowCount());
    }

    public function testAdodbNestedTransactionsCommitAtOuterEnd(): void
    {
        $conn = $this->conn();
        $conn->StartTrans();
        $this->insert('outer');
        $conn->StartTrans();
        $this->insert('inner');
        self::assertTrue($conn->CompleteTrans());
        self::assertSame(1, $conn->transOff);
        $conn->FailTrans();
        self::assertFalse($conn->CompleteTrans());

        self::assertSame(0, $this->rowCount(), '内側を終えてもコミットせず、外側の失敗で全部戻る');
        self::assertSame(0, $conn->transOff);
    }

    public function testMetaColumns(): void
    {
        $columns = $this->conn()->MetaColumns(self::TABLE);
        self::assertIsArray($columns);
        self::assertSame(['ID', 'NAME', 'AMOUNT', 'QTY', 'CREATED', 'FLAG', 'NOTE'], array_keys($columns));

        $summary = [];
        foreach ($columns as $key => $column) {
            $props = self::props($column);
            $summary[$key] = [];
            foreach (['name', 'type', 'max_length', 'scale', 'not_null', 'primary_key', 'auto_increment', 'binary', 'unsigned', 'zerofill', 'has_default', 'default_value'] as $prop) {
                $summary[$key][$prop] = $props[$prop] ?? null;
            }
        }
        $base = ['scale' => null, 'not_null' => false, 'primary_key' => false, 'auto_increment' => false, 'binary' => false, 'unsigned' => false, 'zerofill' => false, 'has_default' => false, 'default_value' => null];
        $expected = [
            // 長さ・桁は文字列。長さの無い型は -1（数値）
            'ID' => ['name' => 'id', 'type' => 'int', 'max_length' => -1, 'not_null' => true, 'primary_key' => true, 'auto_increment' => true] + $base,
            'NAME' => ['name' => 'name', 'type' => 'varchar', 'max_length' => '100'] + $base,
            'AMOUNT' => ['name' => 'amount', 'type' => 'decimal', 'max_length' => '10', 'scale' => '2', 'not_null' => true, 'has_default' => true, 'default_value' => '0.00'] + $base,
            'QTY' => ['name' => 'qty', 'type' => 'int', 'max_length' => -1] + $base,
            'CREATED' => ['name' => 'created', 'type' => 'datetime', 'max_length' => -1] + $base,
            'FLAG' => ['name' => 'flag', 'type' => 'tinyint', 'max_length' => '1', 'not_null' => true, 'has_default' => true, 'default_value' => '1'] + $base,
            'NOTE' => ['name' => 'note', 'type' => 'text', 'max_length' => -1] + $base,
        ];
        foreach ([&$expected, &$summary] as &$table) {
            foreach ($table as &$column) {
                ksort($column);
            }
        }
        unset($table, $column);
        self::assertSame($expected, $summary);

        self::assertSame(['id', 'name', 'amount', 'qty', 'created', 'flag', 'note'], $this->db()->getColumnNames(self::TABLE));
        self::assertFalse($this->conn()->MetaColumns('frtest_adodb_missing_table'));
    }

    public function testTablesSequencesQuoting(): void
    {
        $db = $this->db();
        $tables = $db->get_tables();
        self::assertIsArray($tables);
        self::assertContains(self::TABLE, $tables);

        // GenID は「<名前>_seq」テーブルが無ければ作り、1 から数える
        self::assertSame(1, $db->getUniqueID(self::SEQ));
        self::assertSame(2, $db->getUniqueID(self::SEQ));
        self::assertSame('2', $db->getOne('SELECT id FROM ' . self::SEQ . '_seq'));

        self::assertSame("'it\\'s \\\\ \\\"q\\\"'", $db->quote('it\'s \\ "q"'));
        self::assertSame("it\\'s \\\\ \\\"q\\\"", $db->sql_escape_string('it\'s \\ "q"'));
        self::assertSame("'2026-01-02 03:04:05'", $db->formatDate('2026-01-02 03:04:05'));
        self::assertSame('2026-01-02 03:04:05', $db->formatDate('2026-01-02 03:04:05', true));
        self::assertSame("DATE_FORMAT(created,'%Y-%m-%d, %H:%i:%s')", $db->getDBDateString('created'));
    }

    public function testErrorsReturnFalse(): void
    {
        $db = $this->db();
        self::assertFalse($db->pquery('SELEC broken', []));
        self::assertSame(1064, $this->conn()->ErrorNo());
        self::assertStringContainsString('You have an error in your SQL syntax', $this->conn()->ErrorMsg());

        self::assertFalse($db->pquery('SELECT * FROM frtest_adodb_missing_table WHERE id = ?', [1]));
        self::assertSame(1146, $this->conn()->ErrorNo());

        // 次の SQL が通るとエラーは消える
        $db->pquery('SELECT 1', []);
        self::assertSame(0, $this->conn()->ErrorNo());
        self::assertSame('', $this->conn()->ErrorMsg());
    }
}
