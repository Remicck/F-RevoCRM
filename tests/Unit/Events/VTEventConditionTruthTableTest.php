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

namespace Tests\Unit\Events;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;
use VTEventCondition;

/**
 * イベントハンドラの登録条件（include/events/VTEventCondition.php）の真偽表を固定する。
 *
 * 条件（vtiger_eventhandlers.cond）は、拡張モジュールのパッケージ（manifest.xml の <condition>）から
 * 登録される。書き方は 2 つだけ:
 *   項目名 == '文字列'
 *   項目名 in ['文字列', '文字列', ...]
 * 今は ANTLR 3 で作った字句解析・構文解析（VTEventConditionParserLexer / Parser と libraries/antlr）で読む。
 * 置き換えても同じ結果になることを確かめるための表。
 *
 * 判定は緩い比較（== と in_array の第 3 引数なし）。値は配列ならキー、オブジェクトなら get<項目名>() で読む。
 * 読み込み・評価のあいだに出る警告と出力は集め、結果・例外と合わせて固定する。
 * 読み込むとグローバルに状態が残るため、テストごとに別のプロセスで動かす。
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class VTEventConditionTruthTableTest extends TestCase
{
    /** 例外のメッセージの中のパスは、リポジトリ直下からの相対パスにして比べる */
    private const ANTLR_LEXER = 'libraries/antlr/AntlrLexer.php';

    protected function setUp(): void
    {
        $root = dirname(__DIR__, 3);
        require_once $root . '/include/events/include.inc';
        // 字句解析器は DFA の表をファイルのトップレベルの変数に作り、global で読む。
        // テストではファイルを関数の中で読むため、グローバルに置き直す。
        if (!isset($GLOBALS['VTEventConditionParserLexer_DFA9'])) {
            $GLOBALS['VTEventConditionParserLexer_DFA9'] = \VTEventConditionParserLexer_DFA9_static();
        }
    }

    /**
     * 条件を読んで評価し、結果・例外・警告・出力を返す。
     *
     * @return array{result: mixed, exception: string|null, warnings: list<string>, output: string}
     */
    private function evaluate(string $condition, mixed $entity): array
    {
        $warnings = [];
        set_error_handler(static function (int $errno, string $errstr) use (&$warnings): bool {
            $warnings[] = $errstr;

            return true;
        });
        ob_start();
        $result = null;
        $exception = null;
        try {
            $result = (new VTEventCondition($condition))->test($entity);
        } catch (\Throwable $e) {
            $exception = get_class($e) . ': ' . str_replace(dirname(__DIR__, 3) . '/', '', $e->getMessage());
        } finally {
            $output = (string) ob_get_clean();
            restore_error_handler();
        }

        return ['result' => $result, 'exception' => $exception, 'warnings' => $warnings, 'output' => $output];
    }

    /**
     * 読めて評価できる条件の真偽表。
     *
     * @return array<string, array{string, array<string, mixed>, bool}>
     */
    public static function truthTableProvider(): array
    {
        $entity = ['moduleName' => 'Accounts', 'status' => 'Active', 'n' => 3, 'zero' => 0, 'empty' => '', 'nil' => null, 'text' => "a\nb", 'quote' => "O''Reilly"];

        return [
            '空の条件は真' => ['', $entity, true],
            '等しい' => ["moduleName == 'Accounts'", $entity, true],
            '等しくない' => ["moduleName == 'Contacts'", $entity, false],
            '大文字小文字は区別する' => ["moduleName == 'accounts'", $entity, false],
            '空白なし' => ["moduleName=='Accounts'", $entity, true],
            '空白・タブ・改行' => ["  moduleName \t==\n 'Accounts'  ", $entity, true],
            '別の項目' => ["status == 'Active'", $entity, true],
            'in に含まれる' => ["moduleName in ['Leads', 'Accounts']", $entity, true],
            'in に含まれない' => ["moduleName in ['Leads']", $entity, false],
            'in は大文字でもよい' => ["moduleName IN ['Accounts']", $entity, true],
            'in は混ざっていてもよい' => ["moduleName iN ['Accounts']", $entity, true],
            'in の空白なし' => ["moduleName in['Leads','Accounts']", $entity, true],
            '数値と文字列は緩く比べる' => ["n == '3'", $entity, true],
            '数値と文字列（違う）' => ["n == '03'", $entity, true],
            '0 と文字列の 0' => ["zero == '0'", $entity, true],
            'null と文字列の 0' => ["nil == '0'", $entity, false],
            'in も緩く比べる' => ["n in ['1', '3']", $entity, true],
            '\\n は改行になる（stripcslashes）' => ["text == 'a\\nb'", $entity, true],
            '後ろに続く文字は無視する' => ["moduleName == 'Accounts' and status == 'x'", $entity, true],
            '2 つ目の条件は見ない' => ["moduleName == 'Contacts' status == 'Active'", $entity, false],
            '日本語の文字列' => ["moduleName == '取引先'", ['moduleName' => '取引先'], true],
            '項目名に数字と _' => ["cf_123 == 'x'", ['cf_123' => 'x'], true],
        ];
    }

    /**
     * @param array<string, mixed> $entity
     */
    #[DataProvider('truthTableProvider')]
    public function testTruthTable(string $condition, array $entity, bool $expected): void
    {
        $run = $this->evaluate($condition, $entity);

        self::assertNull($run['exception']);
        self::assertSame($expected, $run['result']);
        self::assertSame('', $run['output']);
    }

    public function testObjectIsReadWithGetter(): void
    {
        $entity = new class () {
            public function getModuleName(): string
            {
                return 'Leads';
            }

            public function getCf_1(): string
            {
                return 'x';
            }
        };

        self::assertTrue($this->evaluate("moduleName == 'Leads'", $entity)['result']);
        self::assertFalse($this->evaluate("moduleName in ['Accounts']", $entity)['result']);
        // get + ucwords(項目名)
        self::assertTrue($this->evaluate("cf_1 == 'x'", $entity)['result']);
    }

    public function testMissingKeyIsNullWithWarning(): void
    {
        $run = $this->evaluate("missing == 'x'", ['moduleName' => 'Accounts']);

        self::assertFalse($run['result']);
        self::assertContains('Undefined array key "missing"', $run['warnings']);
    }

    public function testBacktickSymbolKeepsBackticks(): void
    {
        // `...` で囲んだ項目名は、囲みの ` を含めた名前で読む（無いキーになる）
        $run = $this->evaluate("`moduleName` == 'Accounts'", ['moduleName' => 'Accounts', '`moduleName`' => 'Accounts']);

        self::assertNull($run['exception']);
        self::assertTrue($run['result']);
    }

    public function testExpressionTree(): void
    {
        $warnings = [];
        set_error_handler(static function (int $errno, string $errstr) use (&$warnings): bool {
            $warnings[] = $errstr;

            return true;
        });
        ob_start();
        try {
            $in = new VTEventCondition("moduleName in ['Accounts', 'Leads']");
            $eq = new VTEventCondition("status == 'Active'");
        } finally {
            ob_end_clean();
            restore_error_handler();
        }

        $inExpr = get_object_vars($in)['expr'] ?? null;
        self::assertIsArray($inExpr);
        self::assertSame('in', $inExpr[0]);
        self::assertInstanceOf(\VTEventConditionSymbol::class, $inExpr[1]);
        self::assertSame('moduleName', get_object_vars($inExpr[1])['name'] ?? null);
        self::assertSame(['list', 'Accounts', 'Leads'], $inExpr[2]);

        $eqExpr = get_object_vars($eq)['expr'] ?? null;
        self::assertIsArray($eqExpr);
        self::assertSame('==', $eqExpr[0]);
        self::assertInstanceOf(\VTEventConditionSymbol::class, $eqExpr[1]);
        self::assertSame('status', get_object_vars($eqExpr[1])['name'] ?? null);
        self::assertSame('Active', $eqExpr[2]);
    }

    /**
     * 読めない条件。今の動作（直していない）として、例外・出力を固定する。
     *
     * @return array<string, array{string, string|null, mixed}>
     */
    public static function invalidProvider(): array
    {
        return [
            '数値のリテラル' => ['n == 3', 'TypeError: Cannot assign null to property Exception::$line of type int', null],
            '= が 1 つ' => ["moduleName = 'Accounts'", sprintf('ArgumentCountError: Too few arguments to function AntlrLexer::recover(), 1 passed in ' . self::ANTLR_LEXER . ' on line %d and exactly 2 expected', 134), null],
            '!= は無い' => ["moduleName != 'Accounts'", 'Exception: The condition you provided is invalid', null],
            '二重引用符' => ['moduleName == "Accounts"', 'Exception: The condition you provided is invalid', null],
            '空の文字列（1 文字以上が要る）' => ["empty == ''", 'Exception: The condition you provided is invalid', null],
            'in の中の空の文字列' => ["nil in ['']", 'Exception: The condition you provided is invalid', null],
            "文字列の中の ''" => ["quote == 'O''Reilly'", sprintf('ArgumentCountError: Too few arguments to function AntlrLexer::recover(), 1 passed in ' . self::ANTLR_LEXER . ' on line %d and exactly 2 expected', 134), null],
            '項目名だけ' => ['moduleName', 'TypeError: Cannot assign null to property Exception::$line of type int', null],
            'ドットでつなぐ' => ["entity.moduleName == 'Accounts'", 'TypeError: Cannot assign null to property Exception::$line of type int', null],
            '空のリスト' => ['moduleName in []', 'TypeError: Cannot assign null to property Exception::$line of type int', null],
            '閉じていない文字列' => ["moduleName == 'Accounts", sprintf('ArgumentCountError: Too few arguments to function AntlrLexer::recover(), 1 passed in ' . self::ANTLR_LEXER . ' on line %d and exactly 2 expected', 154), null],
            '空白だけ' => ['   ', 'TypeError: Cannot assign null to property Exception::$line of type int', null],
        ];
    }

    #[DataProvider('invalidProvider')]
    public function testInvalidConditions(string $condition, ?string $exception, mixed $result): void
    {
        $run = $this->evaluate($condition, ['moduleName' => 'Accounts', 'n' => 3]);

        self::assertSame($exception, $run['exception']);
        self::assertSame($result, $run['result']);
    }
}
