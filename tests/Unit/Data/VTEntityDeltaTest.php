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
        $entityData = new class extends VTEntityData {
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
}
