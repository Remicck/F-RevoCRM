<?php

declare(strict_types=1);

namespace Tests\Unit\Calendar;

use iCal;
use iCalendar;
use iCalendar_alarm;
use iCalendar_event;
use iCalendar_timezone;
use iCalendar_todo;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 3) . '/modules/Calendar/iCal/SabreICalAdapter.php';

/**
 * Bennu RFC2445 から Composer 管理の sabre/vobject へ移行した iCalendar アダプタを検証する。
 */
final class ICalSabreVObjectTest extends TestCase
{
    public function testExportAndImportRoundTripForEventAndTodo(): void
    {
        $cal = new iCalendar();

        $tz = new iCalendar_timezone();
        $tz->add_property('TZID', 'Tokyo');
        $tz->add_property('TZOFFSETTO', '+0900');
        $cal->add_component($tz);

        $event = new iCalendar_event();
        $event->assign_values([
            'id' => 'evt-100',
            'subject' => '顧客打ち合わせ',
            'description' => '議事録を確認する',
            'location' => '東京オフィス',
            'eventstatus' => 'Planned',
            'visibility' => 'Public',
            'priority' => '1',
            'date_start' => '2026-12-25',
            'time_start' => '09:30:00',
            'due_date' => '2026-12-25',
            'time_end' => '10:30:00',
        ]);

        $alarm = new iCalendar_alarm();
        $alarm->assign_values(['reminder_time' => 15]);
        $event->add_component($alarm);
        $cal->add_component($event);

        $todo = new iCalendar_todo();
        $todo->assign_values([
            'subject' => '見積書提出',
            'description' => 'A社向け',
            'status' => 'Not Started',
            'priority' => '2',
            'date_start' => '2026-12-26',
            'time_start' => '10:00:00',
            'due_date' => '2026-12-27',
        ]);
        $cal->add_component($todo);

        $ics = $cal->serialize();
        $this->assertStringContainsString('BEGIN:VCALENDAR', $ics);
        $this->assertStringContainsString('BEGIN:VEVENT', $ics);
        $this->assertStringContainsString('BEGIN:VTODO', $ics);
        $this->assertStringContainsString('顧客打ち合わせ', $ics);
        $this->assertStringContainsString('見積書提出', $ics);

        // 生成した ICS を iCal パーサで再読込できること
        $parser = new iCal();
        $activities = $parser->parseString($ics);
        $this->assertCount(2, $activities);
        $this->assertSame('VEVENT', $activities[0]['TYPE']);
        $this->assertSame('顧客打ち合わせ', $activities[0]['SUMMARY']);
        $this->assertSame('VTODO', $activities[1]['TYPE']);
        $this->assertSame('見積書提出', $activities[1]['SUMMARY']);
    }
}
