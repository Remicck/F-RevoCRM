<?php

declare(strict_types=1);

namespace Tests\Unit\Settings\CronTasks;

use PHPUnit\Framework\TestCase;
use Settings_CronTasks_UpdateSequence_Action;
use Vtiger_Request;

$root = dirname(__DIR__, 4);

require_once $root . '/tests/Support/VtigerActionTestSupport.php';
require_once $root . '/includes/http/Response.php';
require_once $root . '/modules/Settings/Vtiger/models/Module.php';
require_once $root . '/modules/Settings/CronTasks/models/Module.php';
require_once $root . '/modules/Settings/Vtiger/actions/Index.php';
require_once $root . '/modules/Settings/CronTasks/actions/UpdateSequence.php';

/**
 * スケジューラの並べ替えの保存（Settings_CronTasks_UpdateSequence_Action）のテスト。
 * 並び順（sequencesList）が無いときだけを見る（並び順があると DB を更新する）。
 */
final class UpdateSequenceActionTest extends TestCase
{
    public function test_並び順が無いとき(): void
    {
        $values = ['module' => 'CronTasks', 'parent' => 'Settings', 'action' => 'UpdateSequence'];
        $request = new Vtiger_Request($values, $values);

        // 今の動作: エラーの応答を作る setError() を引数なしで呼び、ArgumentCountError で止まる
        $this->expectException(\ArgumentCountError::class);
        (new Settings_CronTasks_UpdateSequence_Action())->process($request);
    }
}
