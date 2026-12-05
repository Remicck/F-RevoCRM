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

namespace Tests\Unit\Include\Utils;

use PHPUnit\Framework\TestCase;
use VTCacheUtils;

require_once dirname(__DIR__, 4) . '/include/utils/VTCacheUtils.php';

/**
 * レポート情報のユーザー別キャッシュ（VTCacheUtils::updateReport_Info / lookupReport_Info）
 */
class VTCacheUtilsReportInfoTest extends TestCase
{
    protected function setUp(): void
    {
        VTCacheUtils::$_reportmodule_infoperuser_cache = [];
    }

    protected function tearDown(): void
    {
        VTCacheUtils::$_reportmodule_infoperuser_cache = [];
    }

    public function testLookupReturnsFalseWhenNotCached(): void
    {
        $this->assertFalse(VTCacheUtils::lookupReport_Info(1, 10));
    }

    public function testStoredInfoIsReturnedForSameUserAndReport(): void
    {
        VTCacheUtils::updateReport_Info(1, 10, 'Accounts', 'Contacts', 'tabular', 'Report A', 'desc', 2, 1, null);

        $this->assertSame(
            [
                'reportid' => 10,
                'primarymodule' => 'Accounts',
                'secondarymodules' => 'Contacts',
                'reporttype' => 'tabular',
                'reportname' => 'Report A',
                'description' => 'desc',
                'folderid' => 2,
                'owner' => 1,
                'join_column' => null,
            ],
            VTCacheUtils::lookupReport_Info(1, 10)
        );
    }

    public function testInfoIsKeptPerUser(): void
    {
        VTCacheUtils::updateReport_Info(1, 10, 'Accounts', null, 'tabular', 'Report A', null, 2, 1, null);

        $this->assertFalse(VTCacheUtils::lookupReport_Info(5, 10));
        $this->assertFalse(VTCacheUtils::lookupReport_Info(1, 11));
    }

    /**
     * 数値の ID と数字の文字列は同じ配列のキーになる（DB の値は文字列で来る）
     */
    public function testNumericStringIdsMatchIntegerIds(): void
    {
        VTCacheUtils::updateReport_Info('1', '10', 'Accounts', null, 'tabular', 'Report A', null, '2', '1', null);

        $info = VTCacheUtils::lookupReport_Info(1, 10);
        $this->assertIsArray($info);
        $this->assertSame('Report A', $info['reportname']);
    }

    public function testSecondUpdateDoesNotOverwriteCachedInfo(): void
    {
        VTCacheUtils::updateReport_Info(1, 10, 'Accounts', null, 'tabular', 'Report A', null, 2, 1, null);
        VTCacheUtils::updateReport_Info(1, 10, 'Leads', null, 'summary', 'Report B', null, 3, 1, null);

        $info = VTCacheUtils::lookupReport_Info(1, 10);
        $this->assertIsArray($info);
        $this->assertSame('Accounts', $info['primarymodule']);
        $this->assertSame('Report A', $info['reportname']);
    }
}
