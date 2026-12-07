<?php

declare(strict_types=1);

namespace Tests\Integration\Mobile;

use CRMEntity;
use Mobile_API_Request;
use Mobile_WS_FetchRecordsWithGrouping;
use PearDatabase;
use PHPUnit\Framework\TestCase;
use Tests\Support\CapturesPhpWarnings;
use Users;

/**
 * モバイルの API の fetchRecordsWithGrouping で、通知（alertid）を指定したときのテスト。
 *
 * 通知の一覧（vtiger_mobile_alerts）を DB から読むため Integration に置く。
 */
final class FetchRecordsWithGroupingAlertTest extends TestCase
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
            require_once $root . '/modules/Mobile/api/Request.php';
            require_once $root . '/modules/Mobile/api/Response.php';
            require_once $root . '/modules/Mobile/api/ws/Controller.php';
            require_once $root . '/modules/Mobile/api/ws/FetchRecordsWithGrouping.php';
            self::$initialized = true;
        }
    }

    private function api(): Mobile_WS_FetchRecordsWithGrouping
    {
        $user = CRMEntity::getInstance('Users');
        $this->assertInstanceOf(Users::class, $user);
        $user->id = self::ADMIN_USER_ID;
        $user->retrieve_entity_info(self::ADMIN_USER_ID, 'Users');
        $GLOBALS['current_user'] = $user;

        $api = new Mobile_WS_FetchRecordsWithGrouping();
        $api->initActiveUser($user);

        return $api;
    }

    public function test_無い通知のIDでは通知が無いというエラーを設定した後にErrorで止まる(): void
    {
        $api = $this->api();
        $request = new Mobile_API_Request(['module' => 'Accounts', 'alertid' => '999999']);

        $this->expectException(\Error::class);
        $this->expectExceptionMessage('Call to a member function setUser() on false');
        $this->captureWarnings(static fn () => $api->process($request));
    }
}
