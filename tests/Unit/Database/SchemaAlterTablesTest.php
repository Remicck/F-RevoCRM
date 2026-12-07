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

namespace Tests\Unit\Database;

use PHPUnit\Framework\TestCase;
use SchemaAlterTables;

/**
 * XML スキーマの <table alter="true"> を ALTER TABLE の SQL にする処理（include/database/SchemaAlterTables.php）。
 *
 * 以前の ADOdb（libraries/adodb_vtigerfix）に vtiger が入れていた手直しと同じ SQL になることを固定する。
 * インストール全体の結果は tests/Integration/Database/DatabaseSchemaInstallTest.php で確かめている。
 */
final class SchemaAlterTablesTest extends TestCase
{
    protected function setUp(): void
    {
        require_once dirname(__DIR__, 3) . '/include/database/SchemaAlterTables.php';
    }

    public function testExtractsAlterTablesAndKeepsOthers(): void
    {
        $xml = <<<'XML'
<?xml version="1.0"?>
<schema version="0.3">
	<table name="t1">
		<field name="id" type="I" size="19"><KEY/></field>
	</table>
	<table name="t1" alter="true">
		<constraint>ADD CONSTRAINT fk_1 FOREIGN KEY (id) REFERENCES t0(id)</constraint>
		<opt>Engine=InnoDB</opt>
		<data>
		</data>
	</table>
	<table name="t2" alter="true">
		<constraint>ADD CONSTRAINT fk_a FOREIGN KEY (a) REFERENCES x(a)</constraint>
		<constraint>ADD CONSTRAINT fk_b FOREIGN KEY (b) REFERENCES y(b)</constraint>
	</table>
	<table name="t3" alter="true">
		<opt>Engine=InnoDB</opt>
	</table>
	<table name="t4">
		<field name="id" type="I" size="19"/>
	</table>
</schema>
XML;

        $tables = SchemaAlterTables::fromString($xml);

        self::assertSame([
            "ALTER TABLE t1\nADD CONSTRAINT fk_1 FOREIGN KEY (id) REFERENCES t0(id)",
            // <constraint> が複数あると最後の 1 つだけ
            "ALTER TABLE t2\nADD CONSTRAINT fk_b FOREIGN KEY (b) REFERENCES y(b)",
            // <constraint> の無い t3 は SQL を作らない
        ], $tables->getAlterSql());

        $schema = $tables->getSchemaWithoutAlterTables();
        self::assertStringNotContainsString('alter=', $schema);
        self::assertStringNotContainsString('constraint', $schema);
        self::assertSame(2, substr_count($schema, '<table '));
        self::assertStringContainsString('<table name="t1">', $schema);
        self::assertStringContainsString('<table name="t4">', $schema);
    }

    public function testDatabaseSchemaXml(): void
    {
        $tables = SchemaAlterTables::fromFile(dirname(__DIR__, 3) . '/schema/DatabaseSchema.xml');

        $sql = $tables->getAlterSql();
        self::assertCount(133, $sql);
        self::assertSame("ALTER TABLE vtiger_blocks\nADD CONSTRAINT fk_1_vtiger_blocks FOREIGN KEY (tabid) REFERENCES vtiger_tab(tabid) ON DELETE CASCADE", $sql[0]);
        foreach ($sql as $statement) {
            self::assertStringStartsWith('ALTER TABLE vtiger_', $statement);
        }
        self::assertStringNotContainsString('alter="true"', $tables->getSchemaWithoutAlterTables());
    }

    public function testInvalidXmlThrows(): void
    {
        $this->expectException(\RuntimeException::class);
        set_error_handler(static fn (): bool => true);
        try {
            SchemaAlterTables::fromString('<schema>');
        } finally {
            restore_error_handler();
        }
    }
}
