<?php

declare(strict_types=1);

namespace Tests\Integration\Calendar;

use DateTimeField;
use Tests\Support\DocumentsTestCase;
use Vtiger_Record_Model;
use Vtiger_RecordStructure_Model;

/**
 * 活動・ToDo の新規作成画面に出す項目の値 — getEditViewDisplayValue()
 *
 * 新規作成（日付・時刻が空）でも、編集画面の各項目の表示値を作れることを固定する。
 * 画面（EditView.tpl）は項目ごとに getEditViewDisplayValue() を呼ぶので、同じ順で呼ぶ。
 */
final class EditViewTest extends DocumentsTestCase
{
    /**
     * @return array<string, mixed>
     */
    private function editViewValues(string $moduleName): array
    {
        $recordModel = Vtiger_Record_Model::getCleanInstance($moduleName);
        $structure = Vtiger_RecordStructure_Model::getInstanceFromRecordModel($recordModel, Vtiger_RecordStructure_Model::RECORD_STRUCTURE_MODE_EDIT);
        $values = [];
        foreach ($structure->getStructure() as $fields) {
            foreach ($fields as $fieldName => $fieldModel) {
                $values[(string) $fieldName] = $fieldModel->getEditViewDisplayValue($fieldModel->get('fieldvalue'));
            }
        }

        return $values;
    }

    /**
     * 新規作成では date_start の値が「空の日付 + ' ' + 空の時刻」の ' ' になり、
     * テンプレート（Calendar/uitypes/DateTime.tpl）がそれを DateTimeField::convertToUserTimeZone() に渡す。
     * PHP 8.5.13 からは new DateTime(' ') が例外になるため、空白だけの値を現在時刻として扱えることを固定する
     */
    public function testConvertsBlankDateTimeOfNewRecordToCurrentTime(): void
    {
        $recordModel = \Vtiger_Record_Model::getCleanInstance('Events');
        $structure = Vtiger_RecordStructure_Model::getInstanceFromRecordModel($recordModel, Vtiger_RecordStructure_Model::RECORD_STRUCTURE_MODE_EDIT);
        $dateStart = null;
        foreach ($structure->getStructure() as $fields) {
            if (isset($fields['date_start'])) {
                $dateStart = $fields['date_start']->get('fieldvalue');
            }
        }
        self::assertIsString($dateStart);
        self::assertSame('', trim($dateStart));

        $before = time();
        $converted = DateTimeField::convertToUserTimeZone($dateStart);

        self::assertGreaterThanOrEqual($before - 1, $converted->getTimestamp());
        self::assertLessThanOrEqual(time() + 1, $converted->getTimestamp());
    }

    public function testBuildsValuesForNewTask(): void
    {
        $values = $this->editViewValues('Calendar');

        self::assertArrayHasKey('subject', $values);
        self::assertArrayHasKey('date_start', $values);
    }

    public function testBuildsValuesForNewEvent(): void
    {
        $values = $this->editViewValues('Events');

        self::assertArrayHasKey('subject', $values);
        self::assertArrayHasKey('due_date', $values);
    }
}
