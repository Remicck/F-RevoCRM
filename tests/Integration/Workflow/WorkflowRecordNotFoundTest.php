<?php

declare(strict_types=1);

namespace Tests\Integration\Workflow;

use PearDatabase;
use PHPUnit\Framework\TestCase;
use Settings_Workflows_Record_Model;
use Settings_Workflows_TaskRecord_Model;
use Tests\Support\CapturesPhpWarnings;

/**
 * 無いワークフロー・タスクの ID でモデルを作るとき
 * （Settings_Workflows_Record_Model::getInstance() / Settings_Workflows_TaskRecord_Model::getInstance()）のテスト。
 *
 * 画面（ワークフローの編集・タスクの編集・削除など）は、要求の record の ID をそのまま渡す。
 * ワークフロー・タスクの表を読むため Integration に置く。
 */
final class WorkflowRecordNotFoundTest extends TestCase
{
    use CapturesPhpWarnings;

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

    private function missingId(string $table, string $column): int
    {
        $db = PearDatabase::getInstance();
        $result = $db->pquery("SELECT MAX($column) AS max_id FROM $table", []);

        return (int) $db->query_result($result, 0, 'max_id') + 1000;
    }

    public function test_無いワークフローのIDでは警告を出しながら空のモデルを返す(): void
    {
        $missingId = $this->missingId('com_vtiger_workflows', 'workflow_id');

        [$model, $warnings] = $this->captureWarnings(
            static fn () => Settings_Workflows_Record_Model::getInstance($missingId)
        );

        $this->assertInstanceOf(Settings_Workflows_Record_Model::class, $model);
        $this->assertNull($model->getId());
        $this->assertNull($model->get('module_name'));
        $this->assertNotEmpty($warnings);
        $this->assertStringContainsString('on null', implode("\n", $warnings));
    }

    public function test_無いタスクのIDでは警告を出しながら空のモデルを返す(): void
    {
        $missingId = $this->missingId('com_vtiger_workflowtasks', 'task_id');

        [$model, $warnings] = $this->captureWarnings(
            static fn () => Settings_Workflows_TaskRecord_Model::getInstance($missingId)
        );

        $this->assertInstanceOf(Settings_Workflows_TaskRecord_Model::class, $model);
        $this->assertNull($model->getId());
        $this->assertFalse($model->getTaskObject());
        $this->assertNotEmpty($warnings);
        $this->assertStringContainsString('on false', implode("\n", $warnings));
    }
}
