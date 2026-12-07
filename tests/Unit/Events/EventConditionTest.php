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
 * 条件式は手書きの構文解析器（VTEventConditionParser）で読む。
 * 解析・評価は警告を集めながら行う（警告の中身は固定しない）。
 * bootstrap が include/events/include.inc 経由で読み込み済み。
 */
final class EventConditionTest extends TestCase
{
    use CapturesPhpWarnings;

    /** @var array<string, string> */
    private const ENTITY = ['moduleName' => 'Accounts', 'status' => 'Active'];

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
        // 今の動作（実バグ）: 数値のリテラルを含む条件は読めず TypeError になる（もとの ANTLR の実装で、
        // 例外の行番号に null を入れようとして PHP 8 の型付きプロパティ Exception::$line で落ちていた動作をそのまま残している）。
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
