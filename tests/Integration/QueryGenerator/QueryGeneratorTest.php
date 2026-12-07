<?php

declare(strict_types=1);

namespace Tests\Integration\QueryGenerator;

use CRMEntity;
use EnhancedQueryGenerator;
use PearDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use QueryGenerator;
use Tests\Support\CapturesPhpWarnings;
use Users;

/**
 * include/QueryGenerator/QueryGenerator.php が組み立てる SQL の特性テスト。
 *
 * 項目の定義（vtiger_field など）をテスト用 DB から読むため Integration に置く。
 * レコードは作らず、getQuery() の文字列だけを固定する（初期データの取引先の項目だけを使う）。
 * 期待値は今の動作を実際に動かして取り、コードを読んで確かめたもの。
 */
final class QueryGeneratorTest extends TestCase
{
    use CapturesPhpWarnings;

    private const ADMIN_USER_ID = 1;

    /** 取引先の一覧の SQL の共通部分（FROM 句と既定の条件） */
    private const FROM = ' FROM vtiger_account  INNER JOIN vtiger_crmentity ON vtiger_account.accountid = vtiger_crmentity.crmid ';

    private static bool $initialized = false;

    private Users $user;

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        try {
            $db = PearDatabase::getInstance();
            $result = $db->pquery('SELECT COUNT(*) AS cnt FROM vtiger_tab', []);
            $count = ($result !== false && $db->num_rows($result) === 1) ? (int) $db->query_result($result, 0, 'cnt') : 0;
        } catch (\Throwable $e) {
            $count = 0;
        }
        if ($count === 0) {
            self::markTestSkipped('テスト用DBに接続できないか初期データがないため飛ばします（tests/README.md のテスト用DBを参照）');
        }

        if (!self::$initialized) {
            // tests/bootstrap.php が外した Vtiger_Loader のオートロードを戻す
            if (class_exists('Vtiger_Loader', false)) {
                spl_autoload_register(['Vtiger_Loader', 'autoLoad']);
            }
            $root = dirname(__DIR__, 3);
            vimport('includes.runtime.Globals');
            vimport('includes.runtime.LanguageHandler');
            vimport('includes.runtime.BaseModel');
            vimport('includes.runtime.Controller');
            vimport('includes.http.Request');
            require_once $root . '/modules/Users/Users.php';
            self::$initialized = true;
        }
    }

    protected function setUp(): void
    {
        $user = CRMEntity::getInstance('Users');
        $this->assertInstanceOf(Users::class, $user);
        $user->id = self::ADMIN_USER_ID;
        $user->retrieve_entity_info(self::ADMIN_USER_ID, 'Users');
        $GLOBALS['current_user'] = $user;
        $this->user = $user;
    }

    /**
     * @param list<string> $fields
     */
    private function generator(array $fields): QueryGenerator
    {
        $generator = new QueryGenerator('Accounts', $this->user);
        $generator->setFields($fields);

        return $generator;
    }

    private static function accountQuery(string $select, string $where, string $join = ''): string
    {
        return 'SELECT ' . $select . self::FROM . $join . ' WHERE vtiger_account.deleted=0 AND ' . $where . 'vtiger_account.accountid > 0';
    }

    public function test_項目を選んだだけのSQL(): void
    {
        $this->assertSame(
            self::accountQuery('vtiger_account.accountid, vtiger_account.accountname, vtiger_account.phone', ''),
            $this->generator(['id', 'accountname', 'phone'])->getQuery()
        );
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function operatorProvider(): array
    {
        return [
            '等しい' => ['e', 'ABC', "vtiger_account.accountname = 'ABC'"],
            '等しくない' => ['n', 'ABC', "vtiger_account.accountname <> 'ABC'"],
            '含む' => ['c', 'AB', "vtiger_account.accountname LIKE '%AB%'"],
            '含まない' => ['k', 'AB', "vtiger_account.accountname NOT LIKE '%AB%'"],
            '前方一致' => ['s', 'AB', "vtiger_account.accountname LIKE 'AB%'"],
            '後方一致' => ['ew', 'AB', "vtiger_account.accountname LIKE '%AB'"],
            '空' => ['y', '', "vtiger_account.accountname IS NULL OR vtiger_account.accountname = ''"],
            '空でない' => ['ny', '', "vtiger_account.accountname IS NOT NULL AND vtiger_account.accountname != ''"],
            // 引用符はエスケープする
            '引用符' => ['e', "O'Reilly", "vtiger_account.accountname = 'O\\'Reilly'"],
            // 今の動作: 値の中の % は LIKE のワイルドカードとしてそのまま効く（エスケープしない）
            '値の中の %' => ['c', '50%', "vtiger_account.accountname LIKE '%50%%'"],
        ];
    }

    #[DataProvider('operatorProvider')]
    public function test_文字列の項目の演算子(string $operator, string $value, string $expectedCondition): void
    {
        $generator = $this->generator(['id']);
        $generator->addCondition('accountname', $value, $operator);

        $this->assertSame(
            self::accountQuery('vtiger_account.accountid', '( ' . $expectedCondition . ')  AND '),
            $generator->getQuery()
        );
    }

    public function test_数値の比較と複数条件のAND(): void
    {
        $generator = $this->generator(['id']);
        $generator->addCondition('annual_revenue', '1000', 'g');
        $generator->addCondition('employees', '10', 'l', 'AND');

        $this->assertSame(
            self::accountQuery(
                'vtiger_account.accountid',
                "( vtiger_account.annualrevenue > '1000')  AND ( vtiger_account.employees < '10')  AND "
            ),
            $generator->getQuery()
        );
    }

    public function test_選択肢の項目はカンマ区切りの値をORでつなぐ(): void
    {
        $generator = $this->generator(['id']);
        $generator->addCondition('industry', 'Banking,Apparel', 'e');

        $this->assertSame(
            self::accountQuery(
                'vtiger_account.accountid',
                "( vtiger_account.industry = 'Banking' OR vtiger_account.industry = 'Apparel')  AND "
            ),
            $generator->getQuery()
        );
    }

    public function test_グループで括弧をつける(): void
    {
        $generator = $this->generator(['id']);
        $generator->startGroup('');
        $generator->addCondition('accountname', 'A', 'e');
        $generator->addCondition('accountname', 'B', 'e', 'OR');
        $generator->endGroup();
        $generator->addConditionGlue('AND');
        $generator->addCondition('phone', '1', 'e');

        $this->assertSame(
            self::accountQuery(
                'vtiger_account.accountid',
                "  (( vtiger_account.accountname = 'A')  OR ( vtiger_account.accountname = 'B') ) AND ( vtiger_account.phone = '1')  AND "
            ),
            $generator->getQuery()
        );
    }

    public function test_グループにしないORは削除済みの条件の外に出る(): void
    {
        // 今の動作（実バグの疑い）: 条件を括弧でまとめないため、OR でつなぐと
        // 「deleted=0 AND (A) OR (B) AND accountid > 0」となり、B に当てはまる削除済みのレコードも拾う。
        // 画面の検索などはグループで囲んで呼ぶが、addCondition() を直接 OR で呼ぶと起きる。
        $generator = $this->generator(['id']);
        $generator->addCondition('accountname', 'AB', 'ew');
        $generator->addCondition('phone', '03', 'k', 'OR');

        $this->assertSame(
            self::accountQuery(
                'vtiger_account.accountid',
                "( vtiger_account.accountname LIKE '%AB')  OR ( vtiger_account.phone NOT LIKE '%03%')  AND "
            ),
            $generator->getQuery()
        );
    }

    public function test_日時の項目の範囲は日付のまま比べる(): void
    {
        // 今の動作: 作成日時（datetime）に日付だけの範囲を渡すと、終わりの日が '2026-03-31'（0 時 0 分）になり、
        // 3 月 31 日の 0 時より後に作ったレコードは範囲に入らない
        $generator = $this->generator(['id']);
        $generator->addCondition('createdtime', '2026-03-01,2026-03-31', 'bw');

        $this->assertSame(
            self::accountQuery(
                'vtiger_account.accountid',
                "( vtiger_crmentity.createdtime BETWEEN '2026-03-01' AND '2026-03-31')  AND "
            ),
            $generator->getQuery()
        );
    }

    public function test_担当の項目はユーザーとグループの名前で探す(): void
    {
        $generator = $this->generator(['id', 'assigned_user_id']);
        $generator->addCondition('assigned_user_id', 'Administrator', 'e');

        $this->assertSame(
            self::accountQuery(
                'vtiger_account.accountid, vtiger_account.smownerid',
                "( (trim(vtiger_users.userlabel) = 'Administrator' or vtiger_groups.groupname = 'Administrator'))  AND ",
                'LEFT JOIN vtiger_users ON vtiger_account.smownerid = vtiger_users.id'
                . ' LEFT JOIN vtiger_groups ON vtiger_account.smownerid = vtiger_groups.groupid '
            ),
            $generator->getQuery()
        );
    }

    public function test_参照の項目は参照先のレコード名で探す(): void
    {
        $generator = $this->generator(['id', 'account_id']);
        $generator->addCondition('account_id', 'Parent Co', 'c');

        $this->assertSame(
            self::accountQuery(
                'vtiger_account.accountid, vtiger_account.parentid',
                "( trim(vtiger_accountaccount_id.accountname) LIKE '%Parent Co%')  AND ",
                'LEFT JOIN vtiger_account vtiger_accountaccount_id  ON vtiger_account.parentid = vtiger_accountaccount_id.accountid '
            ),
            $generator->getQuery()
        );
    }

    /**
     * @return iterable<string, array{class-string<QueryGenerator>}>
     */
    public static function generatorClasses(): iterable
    {
        yield 'QueryGenerator' => [QueryGenerator::class];
        yield 'EnhancedQueryGenerator' => [EnhancedQueryGenerator::class];
    }

    /**
     * @param class-string<QueryGenerator> $class
     */
    #[DataProvider('generatorClasses')]
    public function test_日付の項目のbetweenは渡した範囲で比べ綴りの誤ったキーを読まない(string $class): void
    {
        // 終わりの値の補正は getConditionValue() が行う（管理者は UTC なので時刻はそのまま）
        $generator = new $class('Accounts', $this->user);
        $generator->setFields(['id']);
        $generator->addCondition('createdtime', ['2026-03-01 00:00:00', '2026-03-31 00:00:00'], 'between');

        [$query, $warnings] = $this->captureWarnings(static fn () => $generator->getQuery());

        $this->assertSame(
            self::accountQuery(
                'vtiger_account.accountid',
                "( vtiger_crmentity.createdtime BETWEEN '2026-03-01 00:00:00' AND '2026-03-31 00:00:00')  AND "
            ),
            $query
        );
        $this->assertNotContains('Undefined array key "values"', $warnings);
    }

    /**
     * @param class-string<QueryGenerator> $class
     */
    #[DataProvider('generatorClasses')]
    public function test_日付の項目のbetweenで開始と終わりが同じ日なら終わりをその日の終わりにする(string $class): void
    {
        $generator = new $class('Accounts', $this->user);
        $generator->setFields(['id']);
        $generator->addCondition('createdtime', ['2026-03-01 00:00:00', '2026-03-01 00:00:00'], 'between');

        [$query, $warnings] = $this->captureWarnings(static fn () => $generator->getQuery());

        $this->assertSame(
            self::accountQuery(
                'vtiger_account.accountid',
                "( vtiger_crmentity.createdtime BETWEEN '2026-03-01 00:00:00' AND '2026-03-01 23:59:59')  AND "
            ),
            $query
        );
        // 日付だけを DB の形式にする DateTimeField の警告（Undefined array key 1）は、今のまま出る
        $this->assertNotContains('Undefined array key "values"', $warnings);
    }
}
