<?php

/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

namespace Tests\Unit\Settings\Vtiger;

use PHPUnit\Framework\TestCase;

$root = dirname(__DIR__, 4);

require_once $root . '/includes/runtime/BaseModel.php';
require_once $root . '/modules/Settings/Vtiger/models/Module.php';
require_once $root . '/modules/Settings/Vtiger/models/CompanyDetails.php';

/**
 * Settings_Vtiger_Module_Model::getListFields() の列の作り方を固定する。
 * $listFields は「列名 => ラベル」だが、Settings_Vtiger_CompanyDetails_Model は列名の一覧（数値のキー）を持つ。
 */
class ModuleListFieldsTest extends TestCase
{
    public function testListFieldsKeyedByColumnName(): void
    {
        $module = new \Settings_Vtiger_Module_Model();
        $fields = $module->getListFields();

        $this->assertSame(['name', 'description'], array_keys($fields));
        $this->assertSame('name', $fields['name']->get('name'));
        $this->assertSame('Name', $fields['name']->get('label'));
        $this->assertSame('Description', $fields['description']->get('label'));
    }

    public function testCompanyDetailsListFieldsUseNumericKeys(): void
    {
        $module = new \Settings_Vtiger_CompanyDetails_Model();
        $fields = $module->getListFields();

        // 列名の一覧なので、キーは 0 で、ラベルに列名が入る（以前からの動作）
        $this->assertSame([0], array_keys($fields));
        $this->assertSame(0, $fields[0]->get('name'));
        $this->assertSame('organizationname', $fields[0]->get('label'));
    }

    public function testListFieldsAreCachedAfterFirstCall(): void
    {
        $module = new \Settings_Vtiger_Module_Model();
        $first = $module->getListFields();
        $module->setListFields(['other' => 'Other']);

        // 一度作った列は作り直さない
        $this->assertSame($first, $module->getListFields());
    }
}
