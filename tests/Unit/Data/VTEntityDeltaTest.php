<?php

declare(strict_types=1);
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

namespace Tests\Unit\Data;

use Exception;
use PHPUnit\Framework\TestCase;
use VTEntityData;
use VTEntityDelta;

require_once dirname(__DIR__, 3) . '/include/events/VTEventHandler.inc';
require_once dirname(__DIR__, 3) . '/data/VTEntityDelta.php';

/**
 * 保存イベントの差分（VTEntityDelta）のうち、DB を使わない部分の動作を固定する。
 */
final class VTEntityDeltaTest extends TestCase
{
    /** @var mixed */
    private $savedAppStrings;

    protected function setUp(): void
    {
        $this->savedAppStrings = $GLOBALS['app_strings'] ?? null;
        $GLOBALS['app_strings'] = ['LBL_RECORD_NOT_FOUND' => 'Record not found'];
    }

    protected function tearDown(): void
    {
        $GLOBALS['app_strings'] = $this->savedAppStrings;
    }

    /**
     * 保存後のイベントで ID が無いときは、レコードの読み込み（retrieve_entity_info）と同じ
     * 「レコードが見つからない」例外（コード -1）で止まる。
     */
    public function test保存後のイベントでIDが無ければレコードが見つからない例外になる(): void
    {
        $entityData = new class () extends VTEntityData {
            public function getId()
            {
                return null;
            }

            public function getModuleName()
            {
                return 'Accounts';
            }
        };

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Record not found');
        $this->expectExceptionCode(-1);
        (new VTEntityDelta())->handleEvent('vtiger.entity.aftersave', $entityData);
    }

    /**
     * ワークフローの「項目の更新」タスクが、保存したレコードを新しいデータとして記録する（setNewEntity）。
     * そのモジュールの保存後のデータがまだ無い（更新履歴を取らないモジュールを定期実行のワークフローで更新したなど）ときは、
     * 新しいデータと、元のデータ（ID."_org"）の両方として記録する。
     */
    public function test新しいデータの記録でモジュールのデータがまだ無ければ元のデータとしても記録する(): void
    {
        $delta = new VTEntityDelta();
        $entityData = new VTEntityData();

        $delta->setNewEntity('TestModuleWithoutNewEntity', 10, $entityData);

        $this->assertSame($entityData, $delta->getNewEntity('TestModuleWithoutNewEntity', 10));
        $this->assertSame($entityData, $delta->getNewEntity('TestModuleWithoutNewEntity', '10_org'));
    }

    /**
     * モジュールのデータがあり、そのレコードのデータがまだ無いときも、元のデータとして記録する。
     */
    public function test新しいデータの記録でレコードのデータがまだ無ければ元のデータとしても記録する(): void
    {
        $delta = new VTEntityDelta();
        $this->seedNewEntity('TestModuleWithNewEntity', 1, new VTEntityData());

        $entityData = new VTEntityData();
        $delta->setNewEntity('TestModuleWithNewEntity', 20, $entityData);

        $this->assertSame($entityData, $delta->getNewEntity('TestModuleWithNewEntity', 20));
        $this->assertSame($entityData, $delta->getNewEntity('TestModuleWithNewEntity', '20_org'));
    }

    /**
     * そのレコードのデータが既にあるときは、新しいデータだけを置き換え、元のデータは変えない。
     */
    public function test新しいデータの記録でレコードのデータが既にあれば元のデータは変えない(): void
    {
        $delta = new VTEntityDelta();
        $original = new VTEntityData();
        $this->seedNewEntity('TestModuleWithRecord', 30, $original);
        $this->seedNewEntity('TestModuleWithRecord', '30_org', $original);

        $updated = new VTEntityData();
        $delta->setNewEntity('TestModuleWithRecord', 30, $updated);

        $this->assertSame($updated, $delta->getNewEntity('TestModuleWithRecord', 30));
        $this->assertSame($original, $delta->getNewEntity('TestModuleWithRecord', '30_org'));
    }

    private function seedNewEntity(string $moduleName, int|string $recordId, VTEntityData $entityData): void
    {
        $property = new \ReflectionProperty(VTEntityDelta::class, 'newEntity');
        /** @var array<string, array<int|string, VTEntityData>> $newEntity */
        $newEntity = $property->getValue();
        $newEntity[$moduleName][$recordId] = $entityData;
        $property->setValue(null, $newEntity);
    }
}
