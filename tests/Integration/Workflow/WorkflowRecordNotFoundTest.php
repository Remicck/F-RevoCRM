<?php

declare(strict_types=1);

namespace Tests\Integration\Workflow;

use AppException;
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
 * 無い ID では、警告を出しながら空のモデルを返さず、レコードが無いという例外にする。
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
            require_once $root . '/includes/exceptions/AppException.php';
            self::$initialized = true;
        }
    }

    private function recordNotFoundMessage(): string
    {
        // 言語ファイルの最初の読み込みで、本体の DB 処理が通知（Only variables should be assigned by reference）を出す
        [$message] = $this->captureWarnings(static fn () => vtranslate('LBL_RECORD_NOT_FOUND', 'Vtiger'));

        return (string) $message;
    }

    private function missingId(string $table, string $column): int
    {
        $db = PearDatabase::getInstance();
        $result = $db->pquery("SELECT MAX($column) AS max_id FROM $table", []);

        return (int) $db->query_result($result, 0, 'max_id') + 1000;
    }

    public function test_無いワークフローのIDではレコードが無いという例外にする(): void
    {
        $missingId = $this->missingId('com_vtiger_workflows', 'workflow_id');

        $this->expectException(AppException::class);
        $this->expectExceptionMessage($this->recordNotFoundMessage());
        Settings_Workflows_Record_Model::getInstance($missingId);
    }

    public function test_無いタスクのIDではレコードが無いという例外にする(): void
    {
        $missingId = $this->missingId('com_vtiger_workflowtasks', 'task_id');

        $this->expectException(AppException::class);
        $this->expectExceptionMessage($this->recordNotFoundMessage());
        // 画面と同じく、タスクの ID だけを渡す（任意の第 2 引数が無い警告は、例外の前に出る）
        $this->captureWarnings(static fn () => Settings_Workflows_TaskRecord_Model::getInstance($missingId));
    }

    public function test_あるワークフローのIDではそのワークフローのモデルを返す(): void
    {
        $db = PearDatabase::getInstance();
        $result = $db->pquery('SELECT workflow_id, module_name FROM com_vtiger_workflows ORDER BY workflow_id LIMIT 1', []);
        $workflowId = (int) $db->query_result($result, 0, 'workflow_id');

        // ワークフローの設定ファイル（modules/com_vtiger_workflow/config.inc）が無い警告は、今のまま出る
        [$model] = $this->captureWarnings(static fn () => Settings_Workflows_Record_Model::getInstance($workflowId));

        $this->assertSame($workflowId, (int) $model->getId());
        $this->assertSame($db->query_result($result, 0, 'module_name'), $model->get('module_name'));
    }
}
