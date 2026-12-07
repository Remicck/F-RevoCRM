<?php

declare(strict_types=1);

namespace Tests\Integration\Calendar;

use Events_Save_Action;
use PearDatabase;
use Tests\Support\DocumentsTestCase;
use Vtiger_Request;

/**
 * 活動（Events）を画面と同じリクエストで保存する — Events_Save_Action::saveRecord()
 *
 * 繰り返しの指定があると、保存後に Calendar_RepeatEvents が終了日までの回を作る。
 * 画面の保存と同じ値（日付・時刻・繰り返しの指定）を渡して、保存と回の作成が通ることを固定する。
 */
final class EventSaveTest extends DocumentsTestCase
{
    /** @var list<int> */
    private array $createdIds = [];

    protected function tearDown(): void
    {
        $db = PearDatabase::getInstance();
        $result = $db->pquery('SELECT activityid FROM vtiger_activity WHERE subject LIKE ?', [self::PREFIX . 'event%']);
        $ids = $this->createdIds;
        if ($result !== false) {
            while ($row = $db->fetch_array($result)) {
                $ids[] = (int) $row['activityid'];
            }
        }
        foreach (array_unique($ids) as $id) {
            foreach ([
                'vtiger_activity' => 'activityid',
                'vtiger_activitycf' => 'activityid',
                'vtiger_activity_reminder' => 'activity_id',
                'vtiger_activity_recurring_info' => 'activityid',
                'vtiger_recurringevents' => 'activityid',
                'vtiger_seactivityrel' => 'activityid',
                'vtiger_cntactivityrel' => 'activityid',
                'vtiger_invitees' => 'activityid',
                'vtiger_crmentity' => 'crmid',
            ] as $table => $column) {
                $db->pquery("DELETE FROM {$table} WHERE {$column} = ?", [$id]);
            }
        }
        $this->createdIds = [];
        parent::tearDown();
    }

    /**
     * @param array<string, mixed> $values
     */
    private function saveEvent(array $values): int
    {
        $root = dirname(__DIR__, 3);
        require_once $root . '/modules/Events/actions/Save.php';

        $base = [
            'module' => 'Events',
            'action' => 'Save',
            'record' => '',
            'defaultCallDuration' => '30',
            'defaultOtherEventDuration' => '30',
            'assigned_user_id' => '1',
            'date_start' => '2035-01-10',
            'time_start' => '10:00',
            'due_date' => '2035-01-10',
            'time_end' => '10:30',
            'eventstatus' => 'Planned',
            'sendnotification' => '0',
            'activitytype' => 'Call',
            'location' => '',
            'taskpriority' => '',
            'visibility' => 'Public',
            'set_reminder' => '0',
            'remdays' => '0',
            'remhrs' => '0',
            'remmin' => '1',
            'recurringcheck' => '',
            'repeat_frequency' => '1',
            'recurringtype' => 'Daily',
            'calendar_repeat_limit_date' => '',
            'repeatMonth' => 'date',
            'repeatMonth_date' => '2',
            'parent_id' => '',
            'description' => '',
            'recurringEditMode' => '',
            'inviteesid' => '',
            'contactidlist' => '',
        ];
        $params = array_merge($base, $values);
        $_REQUEST = $params;
        $request = new Vtiger_Request($params, $params);
        $recordModel = (new Events_Save_Action())->saveRecord($request);
        $id = (int) $recordModel->getId();
        $this->createdIds[] = $id;

        return $id;
    }

    /**
     * @return list<string>
     */
    private function seriesDates(string $subject): array
    {
        $db = PearDatabase::getInstance();
        $result = $db->pquery(
            'SELECT a.date_start FROM vtiger_activity a INNER JOIN vtiger_crmentity c ON c.crmid = a.activityid AND c.deleted = 0 WHERE a.subject = ? ORDER BY a.date_start',
            [$subject]
        );
        $dates = [];
        while ($result !== false && ($row = $db->fetch_array($result))) {
            $dates[] = (string) $row['date_start'];
        }

        return $dates;
    }

    public function testSavesSingleEvent(): void
    {
        $subject = self::PREFIX . 'event_single';
        $id = $this->saveEvent(['subject' => $subject]);

        self::assertGreaterThan(0, $id);
        self::assertSame(['2035-01-10'], $this->seriesDates($subject));
    }

    public function testSavesDailyRepeatUntilEndDate(): void
    {
        $subject = self::PREFIX . 'event_repeat';
        $this->saveEvent([
            'subject' => $subject,
            'recurringcheck' => 'on',
            'calendar_repeat_limit_date' => '2035-01-13',
        ]);

        self::assertSame(['2035-01-10', '2035-01-11', '2035-01-12', '2035-01-13'], $this->seriesDates($subject));
    }
}
