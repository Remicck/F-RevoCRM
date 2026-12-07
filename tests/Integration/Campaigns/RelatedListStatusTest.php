<?php

declare(strict_types=1);

namespace Tests\Integration\Campaigns;

use Campaigns;
use CRMEntity;
use PearDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Support\CapturesPhpWarnings;
use Users;

/**
 * キャンペーンの関連（顧客企業・顧客担当者・リード）の取得
 * （Campaigns::get_accounts() / get_contacts() / get_leads()）のテスト。
 *
 * 関連の一覧の SQL を返す GetRelatedList() は、vtiger 7 では見出し・行を作らず array('query' => SQL) を返す。
 * 項目やリストを DB から読むため Integration に置く。
 */
final class RelatedListStatusTest extends TestCase
{
    use CapturesPhpWarnings;

    private const ADMIN_USER_ID = 1;

    private static bool $initialized = false;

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
            require_once $root . '/include/utils/utils.php';
            vimport('includes.runtime.Globals');
            vimport('includes.runtime.LanguageHandler');
            vimport('includes.runtime.BaseModel');
            require_once $root . '/modules/Users/Users.php';
            require_once $root . '/include/RelatedListView.php';
            require_once $root . '/modules/Campaigns/Campaigns.php';
            self::$initialized = true;
        }
    }

    protected function setUp(): void
    {
        parent::setUp();
        $user = CRMEntity::getInstance('Users');
        $this->assertInstanceOf(Users::class, $user);
        $user->id = self::ADMIN_USER_ID;
        $user->retrieve_entity_info(self::ADMIN_USER_ID, 'Users');
        $GLOBALS['current_user'] = $user;
        $GLOBALS['currentModule'] = 'Campaigns';
        $GLOBALS['singlepane_view'] = 'true';
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function relations(): iterable
    {
        yield '顧客企業' => ['get_accounts', 'Accounts'];
        yield '顧客担当者' => ['get_contacts', 'Contacts'];
        yield 'リード' => ['get_leads', 'Leads'];
    }

    /**
     * @return array{0: array<string, mixed>, 1: list<string>}
     */
    private function relatedList(string $method, string $relatedModule): array
    {
        $campaign = new Campaigns();

        return $this->captureWarnings(static fn () => $campaign->$method(1, getTabid('Campaigns'), getTabid($relatedModule)));
    }

    #[DataProvider('relations')]
    public function test_関連の一覧のSQLを返す(string $method, string $relatedModule): void
    {
        [$result] = $this->relatedList($method, $relatedModule);

        $this->assertIsString($result['query'] ?? null);
        $this->assertStringContainsString('campaignid = 1', $result['query']);
    }

    public function test_顧客企業では見出しが無ければ状態の選択を足さないが見出しを確かめるときに警告を出す(): void
    {
        [$result, $warnings] = $this->relatedList('get_accounts', 'Accounts');

        $this->assertArrayNotHasKey('entries', $result);
        $this->assertContains('Undefined array key "header"', $warnings);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function relationsWithoutHeaderCheck(): iterable
    {
        yield '顧客担当者' => ['get_contacts', 'Contacts'];
        yield 'リード' => ['get_leads', 'Leads'];
    }

    #[DataProvider('relationsWithoutHeaderCheck')]
    public function test_顧客担当者とリードでは見出しが無くても状態の選択を足そうとして警告を出す(string $method, string $relatedModule): void
    {
        [$result, $warnings] = $this->relatedList($method, $relatedModule);

        // 行の一覧（entries）を参照で回すため、無いキーが null で作られる
        $this->assertArrayHasKey('entries', $result);
        $this->assertNull($result['entries']);
        $this->assertContains('Undefined array key "header"', $warnings);
        $this->assertContains('foreach() argument must be of type array|object, null given', $warnings);
    }
}
