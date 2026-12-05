<?php

declare(strict_types=1);
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

namespace Tests\Unit\com_vtiger_workflow\tasks;

use PHPUnit\Framework\TestCase;
use ReflectionClass;
use VTSendNotificationTask;
use VTWorkflowEntity;

/**
 * 通知タスクの内容（VTSendNotificationTask::getContents）。
 *
 * 内容が組み立て済みのとき（キューから読んだとき）は DB を使わずに返すので、その場合の値の形を固定する。
 */
final class VTSendNotificationTaskContentsTest extends TestCase
{
    private static function newTask(): VTSendNotificationTask
    {
        $root = dirname(__DIR__, 4);
        require_once $root . '/modules/com_vtiger_workflow/VTTaskManager.inc';
        require_once $root . '/modules/com_vtiger_workflow/tasks/VTSendNotificationTask.inc';

        return new VTSendNotificationTask();
    }

    private static function anyEntity(): VTWorkflowEntity
    {
        // 内容が組み立て済みのときは entity を使わないので、コンストラクタ（DB を読む）を通さずに作る
        return (new ReflectionClass(VTWorkflowEntity::class))->newInstanceWithoutConstructor();
    }

    public function testJsonStringContentsAreReturnedAsIs(): void
    {
        $task = self::newTask();
        $json = '{"toEmail":"a@example.com","subject":"件名"}';
        $task->setContents($json);

        $this->assertSame($json, $task->getContents(self::anyEntity()));
    }
}
