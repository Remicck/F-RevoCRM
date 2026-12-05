<?php

declare(strict_types=1);

namespace Tests\Unit\Workflow;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use Tests\Support\CapturesPhpWarnings;
use Users;
use VTExpressionParser;
use VTExpressionSpaceFilter;
use VTExpressionSymbol;
use VTExpressionTokenizer;
use VTExpressionTreeNode;
use VTFieldExpressionEvaluater;

require_once dirname(__DIR__, 3) . '/modules/com_vtiger_workflow/expression_engine/include.inc';

/**
 * ワークフローの式（modules/com_vtiger_workflow/expression_engine）の字句解析・構文解析・評価の特性テスト。
 *
 * 項目の値を読む評価（環境あり）は vtws のモジュールメタ情報（DB）が要るため、ここでは環境を渡さずに評価する。
 * 環境が無いとき、項目名はその名前の文字列として評価される。
 */
final class ExpressionEngineTest extends TestCase
{
    use CapturesPhpWarnings;

    private static function parse(string $expression): VTExpressionTreeNode|VTExpressionSymbol|string|int|float
    {
        $parser = new VTExpressionParser(new VTExpressionSpaceFilter(new VTExpressionTokenizer($expression)));

        return $parser->expression();
    }

    private static function evaluate(string $expression): mixed
    {
        return (new VTFieldExpressionEvaluater(self::parse($expression)))->evaluate(null);
    }

    /**
     * @return array<string, array{string, mixed}>
     */
    public static function arithmeticProvider(): array
    {
        return [
            // 足し算・引き算は bcmath で、小数の桁数は多い方に合わせる（文字列で返る）
            '整数の足し算' => ['1 + 2', '3'],
            '小数の足し算' => ['1.5 + 2.25', '3.75'],
            '浮動小数の誤差が出ない' => ['0.1 + 0.2', '0.3'],
            '桁数の多い方に合わせる' => ['1.10 + 2.205', '3.305'],
            '引き算' => ['100 - 0.25', '99.75'],
            '負になる引き算' => ['3 - 5', '-2'],
            // 掛け算・割り算は PHP の演算子そのまま
            '掛け算' => ['2 * 3.5', 7.0],
            '割り算' => ['7 / 2', 3.5],
            '0 で割ると 0' => ['10 / 0', 0],
            '掛け算が先' => ['2 + 3 * 4', '14'],
            '掛け算が先（左）' => ['2 * 3 + 4', '10'],
            '括弧' => ['(10 - 3) - 2', '5'],
            '単項マイナス' => ['-5', -5],
            '単項マイナスと足し算' => ['-5 + 2', '-3'],
            // 今の動作（実バグ）: 同じ優先順位の演算子を右から結合する。
            // 10 - 3 - 2 は 10 - (3 - 2) = 9、8 / 4 / 2 は 8 / (4 / 2) = 4 になる（本来は 5 と 1）
            '引き算の連続は右結合になる' => ['10 - 3 - 2', '9'],
            '割り算の連続は右結合になる' => ['8 / 4 / 2', 4],
        ];
    }

    #[DataProvider('arithmeticProvider')]
    public function test_四則演算(string $expression, mixed $expected): void
    {
        $this->assertSame($expected, self::evaluate($expression));
    }

    /**
     * @return array<string, array{string, bool}>
     */
    public static function comparisonProvider(): array
    {
        return [
            '等しい' => ['1 == 1', true],
            '等しくない' => ['1 == 2', false],
            '以上' => ['2 >= 1', true],
            '以下' => ['2 <= 1', false],
            '未満' => ['1 < 2', true],
            '超' => ['1 > 2', false],
            '文字列は大文字小文字を区別する' => ["'a' == 'A'", false],
            '比較は算術より後' => ['2 + 3 == 5', true],
        ];
    }

    #[DataProvider('comparisonProvider')]
    public function test_比較(string $expression, bool $expected): void
    {
        $this->assertSame($expected, self::evaluate($expression));
    }

    public function test_条件式(): void
    {
        $this->assertSame('yes', self::evaluate("if 1 == 1 then 'yes' else 'no' end"));
        $this->assertSame('mid', self::evaluate("if 1 == 2 then 'yes' else if 2 == 2 then 'mid' else 'no' end"));
        $this->assertSame(2, self::evaluate('if 0 then 1 else 2 end'));
    }

    public function test_文字列と連結(): void
    {
        $this->assertSame('abc', self::evaluate("'abc'"));
        // バックスラッシュでのエスケープは stripcslashes で外す
        $this->assertSame("it's", self::evaluate("'it\\'s'"));
        $this->assertSame('abc', self::evaluate("concat('a', 'b', 'c')"));
        $this->assertSame('a1', self::evaluate("concat('a', 1)"));
    }

    public function test_環境が無いとき項目名はその名前になる(): void
    {
        $this->assertSame('firstname', self::evaluate('firstname'));
        $this->assertSame('firstname lastname', self::evaluate("concat(firstname, ' ', lastname)"));
        // 参照先の項目の書き方も 1 つの項目名として読む
        $this->assertSame('(account_id : (Accounts) phone)', self::evaluate('(account_id : (Accounts) phone)'));
    }

    public function test_構文木の形(): void
    {
        $tree = self::parse("concat(firstname, 'x')");

        $this->assertInstanceOf(VTExpressionTreeNode::class, $tree);
        $name = $tree->getName();
        $this->assertInstanceOf(VTExpressionSymbol::class, $name);
        $this->assertSame('concat', $name->value);
        $params = $tree->getParams();
        $this->assertCount(2, $params);
        $this->assertInstanceOf(VTExpressionSymbol::class, $params[0]);
        $this->assertSame('firstname', $params[0]->value);
        $this->assertSame('VTExpressionSymbol(firstname)', (string) $params[0]);
        $this->assertSame('x', $params[1]);
    }

    public function test_べき乗(): void
    {
        $this->assertSame(1024, self::evaluate('power(2, 10)'));
        // 底が 0（empty）なら 0
        $this->assertSame(0, self::evaluate('power(0, 3)'));

        // 今の動作: 指数を省くと警告が出て、指数 0 として 1 を返す
        [$result, $warnings] = $this->captureWarnings(static fn (): mixed => self::evaluate('power(3)'));
        $this->assertSame(1, $result);
        $this->assertSame(['Undefined array key 1'], $warnings);
    }

    public function test_日数の足し引き(): void
    {
        $this->assertSame('2026-04-03', self::evaluate("add_days('2026-03-04', 30)"));
        $this->assertSame('2026-02-28', self::evaluate("sub_days('2026-03-04', 4)"));
        // 日時を渡すと日付の部分だけを使う
        $this->assertSame('2026-03-05', self::evaluate("add_days('2026-03-04 10:00:00', 1)"));
        // 基準日を省くと今日から数える
        $this->assertSame(date('Y-m-d', (int) strtotime(date('Y-m-d')) + 10 * 86400), self::evaluate('add_days(10)'));
    }

    public function test_分の足し引き(): void
    {
        $this->assertSame('11:30:00', self::evaluate("add_time('10:00:00', 90)"));
        $this->assertSame('09:30:00', self::evaluate("sub_time('10:00:00', 30)"));
        // 日をまたぐと時刻だけが残る
        $this->assertSame('00:15:00', self::evaluate("add_time('23:30', 45)"));
    }

    public function test_年齢(): void
    {
        $twentyYearsAgo = date('Y-m-d', (int) strtotime('-20 years'));
        $this->assertSame(20, self::evaluate("get_age('" . $twentyYearsAgo . "')"));
        $tomorrowTwentyYearsAgo = date('Y-m-d', (int) strtotime('-20 years +1 day'));
        $this->assertSame(19, self::evaluate("get_age('" . $tomorrowTwentyYearsAgo . "')"));
    }

    public function test_日付の取得(): void
    {
        $this->assertSame(date('Y-m-d'), self::evaluate("get_date('today')"));
        // 知らない種類は今日
        $this->assertSame(date('Y-m-d'), self::evaluate("get_date('someday')"));
    }

    public function test_日時の差(): void
    {
        $saved = $GLOBALS['current_user'] ?? null;
        $user = (new ReflectionClass(Users::class))->newInstanceWithoutConstructor();
        $user->{'date_format'} = 'yyyy-mm-dd';
        $user->time_zone = 'UTC';
        $GLOBALS['current_user'] = $user;
        try {
            // 日時どうしの差は秒。ユーザーのタイムゾーンに変換してから比べる
            [$seconds] = $this->captureWarnings(
                static fn (): mixed => self::evaluate("time_diff('2026-03-04 10:00:00', '2026-03-04 09:00:00')")
            );
            // 日付どうしの差（日数）。今の動作: 時刻が無いと内部で多数の「Undefined array key 1」警告が出る
            [$days, $warnings] = $this->captureWarnings(
                static fn (): mixed => self::evaluate("time_diffdays('2026-03-10', '2026-03-04')")
            );
        } finally {
            $GLOBALS['current_user'] = $saved;
        }

        $this->assertSame(3600, $seconds);
        $this->assertSame(6.0, $days);
        $this->assertContains('Undefined array key 1', $warnings);
    }

    public function test_書けない式は例外になる(): void
    {
        $this->assertParseFails('1 +', '');
        $this->assertParseFails('concat(1,2', 'Was expecting a closing bracket');
        // 今の動作: 字句解析はバッククォートで囲んだ項目名（ESCAPED_SYMBOL）を読めるが、
        // 構文解析の atom() がそのトークンを受け付けないため、使うと必ず例外になる
        $this->assertParseFails('`first name`', '');
    }

    public function test_知らない関数はエラーになる(): void
    {
        [$error, $warnings] = $this->captureWarnings(static function (): ?\Throwable {
            try {
                self::evaluate('unknown(1)');
            } catch (\Throwable $e) {
                return $e;
            }

            return null;
        });

        $this->assertInstanceOf(\Error::class, $error);
        $this->assertSame('Value of type null is not callable', $error->getMessage());
        $this->assertSame(['Undefined array key "unknown"'], $warnings);
    }

    private function assertParseFails(string $expression, string $message): void
    {
        try {
            self::parse($expression);
        } catch (\Exception $e) {
            $this->assertSame($message, $e->getMessage(), $expression);

            return;
        }
        $this->fail($expression . ' が例外にならなかった');
    }
}
