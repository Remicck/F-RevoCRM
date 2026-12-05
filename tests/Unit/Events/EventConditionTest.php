<?php

declare(strict_types=1);

namespace Tests\Unit\Events;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Support\CapturesPhpWarnings;
use VTEventCondition;

/**
 * イベントハンドラの登録条件（include/events/VTEventCondition.php）の特性テスト。
 *
 * 条件式は ANTLR で生成した構文解析器（VTEventConditionParserParser）で読む。
 * 同梱の ANTLR ランタイム（libraries/antlr）は PHP 8 で未定義プロパティの警告を出すため、
 * 解析・評価は警告を集めながら行う（警告の中身は固定しない）。
 * bootstrap が include/events/include.inc 経由で読み込み済み。
 */
final class EventConditionTest extends TestCase
{
    use CapturesPhpWarnings;

    /** @var array<string, string> */
    private const ENTITY = ['moduleName' => 'Accounts', 'status' => 'Active'];

    public static function setUpBeforeClass(): void
    {
        // 字句解析器は DFA の表をファイルのトップレベルの変数に作り、global で読む。
        // PHPUnit は bootstrap を関数の中で読むため、その変数がグローバルに届かず、
        // どの入力も NoViableAltException（print_r で出力される）になる。テストでは作り直して置く。
        if (!isset($GLOBALS['VTEventConditionParserLexer_DFA9'])) {
            $GLOBALS['VTEventConditionParserLexer_DFA9'] = \VTEventConditionParserLexer_DFA9_static();
        }
    }

    private function check(string $condition, mixed $entity): mixed
    {
        [$result] = $this->captureWarnings(static fn (): mixed => (new VTEventCondition($condition))->test($entity));

        return $result;
    }

    public function test_条件が空なら常に真(): void
    {
        $condition = new VTEventCondition('');

        $this->assertNull($condition->expr);
        $this->assertTrue($condition->test(self::ENTITY));
    }

    /**
     * @return array<string, array{string, bool}>
     */
    public static function conditionProvider(): array
    {
        return [
            '等しい' => ["moduleName == 'Accounts'", true],
            '等しくない' => ["moduleName == 'Contacts'", false],
            '別の項目' => ["status == 'Active'", true],
            'リストに含まれる' => ["moduleName in ['Accounts', 'Leads']", true],
            'リストに含まれない' => ["moduleName in ['Leads']", false],
        ];
    }

    #[DataProvider('conditionProvider')]
    public function test_配列の値で条件を判定する(string $condition, bool $expected): void
    {
        $this->assertSame($expected, $this->check($condition, self::ENTITY));
    }

    public function test_オブジェクトはget付きのメソッドで値を読む(): void
    {
        $entity = new class () {
            public function getModuleName(): string
            {
                return 'Leads';
            }
        };

        $this->assertTrue($this->check("moduleName == 'Leads'", $entity));
        $this->assertFalse($this->check("moduleName in ['Accounts']", $entity));
    }

    public function test_構文木の形(): void
    {
        [$condition] = $this->captureWarnings(static fn (): VTEventCondition => new VTEventCondition("moduleName in ['Accounts', 'Leads']"));

        $this->assertIsArray($condition->expr);
        $this->assertSame('in', $condition->expr[0]);
        $this->assertSame(['list', 'Accounts', 'Leads'], $condition->expr[2]);
    }

    public function test_数値との比較は解析できない(): void
    {
        // 今の動作（実バグ）: 数値のリテラルを含む条件は、ANTLR ランタイムが例外の行番号に null を
        // 入れようとして TypeError になる（PHP 8 の型付きプロパティ Exception::$line のため）。
        // 文字列として書けば比較できる（'3' == 3 は緩い比較で真）。
        $this->expectException(\TypeError::class);
        $this->expectExceptionMessage('Cannot assign null to property Exception::$line of type int');

        $this->check('n == 3', ['n' => 3]);
    }

    public function test_数値は文字列として書けば比較できる(): void
    {
        $this->assertTrue($this->check("n == '3'", ['n' => 3]));
    }
}
