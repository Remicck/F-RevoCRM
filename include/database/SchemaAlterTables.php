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

/**
 * ADOdb の XML スキーマ（schema/DatabaseSchema.xml）から <table alter="true"> を取り出し、
 * ALTER TABLE の SQL にする。
 *
 * vtiger は ADOdb に手を入れ（libraries/adodb_vtigerfix）、<table alter="true"> の <constraint> を
 * 「ALTER TABLE <テーブル名>\n<constraint の中身>」として流していた。composer の ADOdb は
 * この書き方を知らないため、ここで同じ SQL を作り、ADOdb には alter="true" を除いた XML を渡す。
 *
 * 手を入れた ADOdb と同じ動作にしてある:
 *   - <constraint> が複数あっても、最後の 1 つだけを使う（ADOdb のテーブルの設定を同じキーで上書きしていた）
 *   - <opt>・<data> は使わない
 *   - <constraint> の無い <table alter="true"> は SQL を作らない
 *
 * 使うところ: PearDatabase::createTables()。動作は tests/Integration/Database/DatabaseSchemaInstallTest.php と
 * tests/Unit/Database/SchemaAlterTablesTest.php で固定している。
 */
final class SchemaAlterTables
{
    /**
     * @param list<string> $alterSql
     */
    private function __construct(
        private readonly string $schemaWithoutAlterTables,
        private readonly array $alterSql
    ) {
    }

    public static function fromFile(string $path): self
    {
        $xml = file_get_contents($path);
        if ($xml === false) {
            throw new RuntimeException('スキーマのファイルを読めない: ' . $path);
        }

        return self::fromString($xml);
    }

    public static function fromString(string $xml): self
    {
        $document = new DOMDocument();
        $document->preserveWhiteSpace = true;
        if (!$document->loadXML($xml)) {
            throw new RuntimeException('スキーマの XML を読めない');
        }
        $root = $document->documentElement;
        if ($root === null) {
            throw new RuntimeException('スキーマの XML が空');
        }

        $alterSql = [];
        $remove = [];
        foreach ($root->childNodes as $node) {
            if (!$node instanceof DOMElement || $node->tagName !== 'table' || !$node->hasAttribute('alter')) {
                continue;
            }
            $remove[] = $node;
            $constraint = null;
            foreach ($node->childNodes as $child) {
                if ($child instanceof DOMElement && $child->tagName === 'constraint') {
                    $constraint = $child->textContent;
                }
            }
            if ($constraint !== null) {
                $alterSql[] = 'ALTER TABLE ' . $node->getAttribute('name') . "\n" . $constraint;
            }
        }
        foreach ($remove as $node) {
            $root->removeChild($node);
        }

        $schema = $document->saveXML();
        if ($schema === false) {
            throw new RuntimeException('スキーマの XML を書き出せない');
        }

        return new self($schema, $alterSql);
    }

    /**
     * <table alter="true"> を除いた XML。
     */
    public function getSchemaWithoutAlterTables(): string
    {
        return $this->schemaWithoutAlterTables;
    }

    /**
     * <table alter="true"> から作った ALTER TABLE の SQL（XML の順）。
     *
     * @return list<string>
     */
    public function getAlterSql(): array
    {
        return $this->alterSql;
    }
}
