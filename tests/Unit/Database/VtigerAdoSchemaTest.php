<?php

declare(strict_types=1);

namespace Tests\Unit\Database;

use PHPUnit\Framework\TestCase;
use VtigerAdoSchema;

require_once dirname(__DIR__, 3) . '/vendor/adodb/adodb-php/adodb.inc.php';
require_once dirname(__DIR__, 3) . '/include/database/VtigerAdoSchema.php';

/**
 * Composer 管理の adodb/adodb-php 上で動作する VtigerAdoSchema が、
 * schema/DatabaseSchema.xml の CREATE TABLE および vtiger 独自拡張の
 * <table alter="true"><constraint>...</constraint></table> を正しく SQL 化することを検証する。
 */
final class VtigerAdoSchemaTest extends TestCase
{
    public function testParsesDatabaseSchemaXmlWithCreateAndAlterConstraints(): void
    {
        $conn = ADONewConnection('mysqli');
        $this->assertNotFalse($conn);

        $schema = new VtigerAdoSchema($conn);
        set_error_handler(static function (int $severity, string $message, string $file): bool {
            return $severity === E_WARNING
                && str_ends_with($file, 'adodb-xmlschema.inc.php')
                && str_contains($message, 'must be passed by reference');
        });
        try {
            $sqls = $schema->ParseSchema(dirname(__DIR__, 3) . '/schema/DatabaseSchema.xml');
        } finally {
            restore_error_handler();
        }

        $this->assertGreaterThan(100, count($sqls));

        $hasCreateBlocks = false;
        $hasAlterBlocksFk = false;
        foreach ($sqls as $sql) {
            if (!is_string($sql)) {
                continue;
            }
            if (preg_match('/CREATE TABLE\s+vtiger_blocks\b/i', $sql) === 1) {
                $hasCreateBlocks = true;
            }
            if (
                preg_match('/ALTER TABLE\s+vtiger_blocks\b/i', $sql) === 1
                && str_contains($sql, 'ADD CONSTRAINT fk_1_vtiger_blocks')
            ) {
                $hasAlterBlocksFk = true;
            }
        }

        $this->assertTrue($hasCreateBlocks, 'vtiger_blocks の CREATE TABLE SQL が生成されること');
        $this->assertTrue($hasAlterBlocksFk, 'vtiger_blocks の alter="true" 制約 ALTER TABLE SQL が生成されること');
    }
}
