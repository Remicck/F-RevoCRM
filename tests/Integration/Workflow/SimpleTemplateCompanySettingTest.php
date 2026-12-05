<?php

declare(strict_types=1);

namespace Tests\Integration\Workflow;

use PearDatabase;
use PHPUnit\Framework\TestCase;
use VTSimpleTemplate;

/**
 * ワークフローのテンプレート（VTSimpleTemplate）の会社の情報の差し込み
 * $(general : (__VtigerCompany__) <列名>) のテスト。
 *
 * 会社の情報（vtiger_organizationdetails）をテスト用 DB から読むため Integration に置く。
 */
final class SimpleTemplateCompanySettingTest extends TestCase
{
    private static bool $initialized = false;

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        try {
            $db = PearDatabase::getInstance();
            $result = $db->pquery('SELECT COUNT(*) AS cnt FROM vtiger_organizationdetails', []);
            $count = ($result !== false && $db->num_rows($result) === 1) ? (int) $db->query_result($result, 0, 'cnt') : 0;
        } catch (\Throwable $e) {
            $count = 0;
        }
        if ($count !== 1) {
            self::markTestSkipped('テスト用DBに接続できないか会社の情報が 1 行でないため飛ばします（tests/README.md のテスト用DBを参照）');
        }

        if (!self::$initialized) {
            // tests/bootstrap.php が外した Vtiger_Loader のオートロードを戻す
            if (class_exists('Vtiger_Loader', false)) {
                spl_autoload_register(['Vtiger_Loader', 'autoLoad']);
            }
            vimport('includes.runtime.Globals');
            vimport('includes.runtime.BaseModel');
            require_once dirname(__DIR__, 3) . '/modules/com_vtiger_workflow/VTSimpleTemplate.inc';
            self::$initialized = true;
        }
    }

    public function test_会社の情報(): void
    {
        $template = new VTSimpleTemplate('');

        // 今の動作: 存在しない Settings_Vtiger_CompanyDetails_Model::getSetting() を呼んで Error になる
        $this->expectException(\Error::class);
        $this->expectExceptionMessage('getSetting()');
        $template->getCompanySetting('organizationname');
    }
}
