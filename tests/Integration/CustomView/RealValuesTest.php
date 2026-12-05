<?php

declare(strict_types=1);

namespace Tests\Integration\CustomView;

use CRMEntity;
use CustomView;
use PearDatabase;
use PHPUnit\Framework\TestCase;

/**
 * リストの詳細条件を SQL の条件にする CustomView::getRealValues() のテスト。
 *
 * getModifiedCvListQuery()・getMetricsCvListQuery() から getCVAdvFilterSQL() を通って呼ばれる
 * （モバイルの API の filterDetailsWithCount のリストの件数など）。
 * 特別な扱いの無い項目では、項目の UI タイプを見て、チェックボックスの yes/no を 1/0 にする。
 *
 * 項目の情報を DB から読むため Integration に置く。
 */
final class RealValuesTest extends TestCase
{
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
            require_once $root . '/vtlib/Vtiger/Module.php';
            require_once $root . '/modules/CustomView/CustomView.php';
            self::$initialized = true;
        }
    }

    protected function setUp(): void
    {
        parent::setUp();
        $currentUser = CRMEntity::getInstance('Users');
        $currentUser->id = self::ADMIN_USER_ID;
        $currentUser->retrieve_entity_info(self::ADMIN_USER_ID, 'Users');
        $GLOBALS['current_user'] = $currentUser;
        $GLOBALS['mod_strings'] = [];
    }

    public function test_活動のチェックボックスの項目(): void
    {
        $customView = new CustomView('Calendar');

        // チェックボックスの yes は 1 にして比べる（活動の項目は ToDo・活動の両方から探す）
        $this->assertSame(
            'vtiger_activity.sendnotification' . $customView->getAdvComparator('e', '1', 'C'),
            $customView->getRealValues('vtiger_activity', 'sendnotification', 'e', 'yes', 'C')
        );
        $this->assertSame(
            'vtiger_activity.send_mail' . $customView->getAdvComparator('e', '0', 'C'),
            $customView->getRealValues('vtiger_activity', 'send_mail', 'e', 'no', 'C')
        );
    }

    public function test_取引先のテキストの項目(): void
    {
        $customView = new CustomView('Accounts');

        // 値はそのまま比べる
        $this->assertSame(
            'vtiger_account.accountname' . $customView->getAdvComparator('c', 'abc', 'V'),
            $customView->getRealValues('vtiger_account', 'accountname', 'c', 'abc', 'V')
        );
    }
}
