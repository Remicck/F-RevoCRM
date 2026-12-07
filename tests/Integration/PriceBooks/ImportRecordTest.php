<?php

declare(strict_types=1);

namespace Tests\Integration\PriceBooks;

use CRMEntity;
use Import_Data_Action;
use PearDatabase;
use PHPUnit\Framework\TestCase;
use PriceBooks;
use Tests\Support\CapturesPhpWarnings;
use Users;

/**
 * 価格表のインポートで 1 行を取り込む処理（PriceBooks::importRecord()）のテスト。
 *
 * 行の値をインポート用に変換する Import_Data_Action::transformForImport() は、
 * 必須の項目が空・無い選択肢の値のときに null を返す（その行は取り込めない）。
 * そのときは、他のモジュールのインポートと同じく、その行を取り込みの失敗にする。
 * 価格表のモジュール情報を DB から読むため Integration に置く。
 */
final class ImportRecordTest extends TestCase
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
            vimport('includes.runtime.Controller');
            vimport('includes.http.Request');
            require_once $root . '/modules/Users/Users.php';
            require_once $root . '/include/Webservices/Create.php';
            require_once $root . '/modules/PriceBooks/PriceBooks.php';
            self::$initialized = true;
        }
    }

    private function admin(): Users
    {
        $user = CRMEntity::getInstance('Users');
        $this->assertInstanceOf(Users::class, $user);
        $user->id = self::ADMIN_USER_ID;
        $user->retrieve_entity_info(self::ADMIN_USER_ID, 'Users');
        $GLOBALS['current_user'] = $user;

        return $user;
    }

    private function priceBookCount(): int
    {
        $db = PearDatabase::getInstance();
        $result = $db->pquery('SELECT COUNT(*) AS cnt FROM vtiger_pricebook', []);

        return (int) $db->query_result($result, 0, 'cnt');
    }

    /**
     * 行の値を変換できない（transformForImport() が null を返す）インポートの処理
     */
    private function importActionThatCannotTransform(Users $user): Import_Data_Action
    {
        return new class ($user) extends Import_Data_Action {
            public function __construct(Users $user)
            {
                $this->user = $user;
                $this->module = 'PriceBooks';
            }

            public function transformForImport($fieldData, $moduleMeta, $cache, $fillDefault = true, $checkMandatoryFieldValues = true)
            {
                return null;
            }
        };
    }

    public function test_行の値を変換できないときはその行を取り込まずnullを返す(): void
    {
        $user = $this->admin();
        $obj = $this->importActionThatCannotTransform($user);
        $before = $this->priceBookCount();

        [$entityInfo] = $this->captureWarnings(static fn () => (new PriceBooks())->importRecord($obj, ['bookname' => ''], [], null));

        // 呼び出し元（PriceBooks::createRecords()）は null を取り込みの失敗として数える
        $this->assertNull($entityInfo);
        $this->assertSame($before, $this->priceBookCount());
    }
}
