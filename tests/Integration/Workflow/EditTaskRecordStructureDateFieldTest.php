<?php

declare(strict_types=1);

namespace Tests\Integration\Workflow;

use CRMEntity;
use PearDatabase;
use PHPUnit\Framework\TestCase;
use Settings_Workflows_EditTaskRecordStructure_Model;
use Settings_Workflows_Record_Model;
use Settings_Workflows_RecordStructure_Model;
use Settings_Workflows_TaskRecord_Model;

/**
 * ワークフローのタスク（メールなど）の編集画面で差し込む項目の一覧
 * （Settings_Workflows_EditTaskRecordStructure_Model::getStructure()）の日付項目の名前のテスト。
 *
 * 活動（Events）の開始日・終了日、ToDo（Calendar）の開始日は時刻と合わせて利用者の形式で差し込むため、
 * 項目名に利用者のタイムゾーンを添える（それ以外の日付項目は日付の形式を添える）。
 *
 * モジュールの項目を DB から読むため Integration に置く。
 */
final class EditTaskRecordStructureDateFieldTest extends TestCase
{
    private const ADMIN_USER_ID = 1;

    private const USER_TIMEZONE_SUFFIX = ' ($(general : (__VtigerMeta__) usertimezone))';

    private const DATE_FORMAT_SUFFIX = ' ($_DATE_FORMAT_)';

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
            require_once $root . '/modules/com_vtiger_workflow/VTTaskManager.inc';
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
    }

    /**
     * @return array<string, string> 項目のキー => 差し込む名前（workflow_columnname）
     */
    private function columnNamesOfEmailTask(string $moduleName): array
    {
        $workflowModel = Settings_Workflows_Record_Model::getCleanInstance($moduleName);
        $taskModel = Settings_Workflows_TaskRecord_Model::getCleanInstance($workflowModel, 'VTEmailTask');
        $structure = Settings_Workflows_RecordStructure_Model::getInstanceForWorkFlowModule(
            $workflowModel,
            Settings_Workflows_RecordStructure_Model::RECORD_STRUCTURE_MODE_EDITTASK
        );
        $this->assertInstanceOf(Settings_Workflows_EditTaskRecordStructure_Model::class, $structure);
        $structure->setTaskRecordModel($taskModel);

        $names = [];
        foreach ($structure->getStructure() as $fields) {
            foreach ($fields as $key => $field) {
                $names[(string) $key] = (string) $field->get('workflow_columnname');
            }
        }
        return $names;
    }

    public function test_活動の開始日と終了日は利用者のタイムゾーンを添える(): void
    {
        $names = $this->columnNamesOfEmailTask('Events');

        // 活動の開始日・終了日は Calendar_Field_Model が日時（datetime）として扱う
        $this->assertContains('date_start' . self::USER_TIMEZONE_SUFFIX, $names);
        $this->assertContains('due_date' . self::USER_TIMEZONE_SUFFIX, $names);
    }

    public function test_ToDoの開始日と期日は利用者のタイムゾーンを添える(): void
    {
        $names = $this->columnNamesOfEmailTask('Calendar');

        $this->assertContains('date_start' . self::USER_TIMEZONE_SUFFIX, $names);
        $this->assertContains('due_date' . self::USER_TIMEZONE_SUFFIX, $names);
    }

    public function test_活動以外の日付項目は日付の形式を添える(): void
    {
        $names = $this->columnNamesOfEmailTask('Potentials');

        $this->assertContains('closingdate' . self::DATE_FORMAT_SUFFIX, $names);
    }

    public function test_参照先の日付項目は日付の形式を添える(): void
    {
        $names = $this->columnNamesOfEmailTask('Events');

        $this->assertSame(
            '(parent_id : (Potentials) closingdate)' . self::DATE_FORMAT_SUFFIX,
            $names['(parent_id : (Potentials) closingdate)'] ?? null
        );
    }
}
