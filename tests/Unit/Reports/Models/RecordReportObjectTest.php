<?php

declare(strict_types=1);

namespace Tests\Unit\Reports\Models;

use Error;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use Reports;
use Reports_Record_Model;
use Vtiger_Report_Model;

require_once dirname(__DIR__, 4) . '/includes/Loader.php';
require_once dirname(__DIR__, 4) . '/includes/runtime/BaseModel.php';
require_once dirname(__DIR__, 4) . '/modules/Vtiger/models/Record.php';
require_once dirname(__DIR__, 4) . '/modules/Reports/models/Record.php';
require_once dirname(__DIR__, 4) . '/modules/Reports/models/Report.php';

/**
 * レポートの Record モデル（Reports_Record_Model）が持つレポート本体（$report）の扱いの特性テスト。
 * 保存の画面は Reports を入れ、それ以外は Vtiger_Report_Model を入れる。
 * isEditable()・getModulesList() は Vtiger_Report_Model にだけあるので、Reports なら呼び出しと同じ Error で止まる。
 * Reports のコンストラクタは DB を使うため通さない。
 */
final class RecordReportObjectTest extends TestCase
{
    private function recordWith(Reports $report): Reports_Record_Model
    {
        $record = new Reports_Record_Model();
        $record->report = $report;
        return $record;
    }

    public function test_Reportsのときは_isEditableが呼び出しと同じErrorで止まる(): void
    {
        $report = (new ReflectionClass(Reports::class))->newInstanceWithoutConstructor();
        $this->expectException(Error::class);
        $this->expectExceptionMessage('Call to undefined method Reports::isEditable()');
        $this->recordWith($report)->isEditable();
    }

    public function test_Reportsのときは_getModulesListが呼び出しと同じErrorで止まる(): void
    {
        $report = (new ReflectionClass(Reports::class))->newInstanceWithoutConstructor();
        $this->expectException(Error::class);
        $this->expectExceptionMessage('Call to undefined method Reports::getModulesList()');
        $this->recordWith($report)->getModulesList();
    }

    public function test_Vtiger_Report_Modelのときは_getModulesListが本体の結果を返す(): void
    {
        $report = new class () extends Vtiger_Report_Model {
            public function __construct()
            {
            }

            /**
             * @return array<string, string>
             */
            public function getModulesList()
            {
                return ['Accounts' => '顧客企業'];
            }
        };
        $this->assertSame(['Accounts' => '顧客企業'], $this->recordWith($report)->getModulesList());
    }

    public function test_Reports本体にはisEditableとgetModulesListが無い(): void
    {
        // 確認: Reports 自体には isEditable() が無い（有ればこのモデルの確認は不要になる）
        $this->assertFalse(method_exists(Reports::class, 'isEditable'));
        $this->assertFalse(method_exists(Reports::class, 'getModulesList'));
    }
}
