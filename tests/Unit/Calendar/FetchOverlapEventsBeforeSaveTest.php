<?php

declare(strict_types=1);

namespace Tests\Unit\Calendar;

use Calendar_FetchOverlapEventsBeforeSave_Action;
use DateTimeField;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;
use ReflectionProperty;
use Tests\Support\CapturesPhpWarnings;
use Users;
use Vtiger_Request;

require_once dirname(__DIR__, 3) . '/tests/Support/VtigerActionTestSupport.php';
require_once dirname(__DIR__, 3) . '/modules/Vtiger/actions/BasicAjax.php';
require_once dirname(__DIR__, 3) . '/include/utils/RecurringType.php';
require_once dirname(__DIR__, 3) . '/modules/Calendar/actions/FetchOverlapEventsBeforeSave.php';

/**
 * 活動の保存前の重複確認（Calendar_FetchOverlapEventsBeforeSave_Action）が、
 * 入力中の繰り返し設定から各回の開始日を組み立てる処理のテスト。
 * DB は使わない（「以降の活動を含む」の編集以外は DB を見ない）。
 * ユーザーと DB のタイムゾーンはどちらも UTC に固定する。
 */
final class FetchOverlapEventsBeforeSaveTest extends TestCase
{
    use CapturesPhpWarnings;

    private ?string $savedDbTimeZone = null;

    private mixed $savedCurrentUser = null;

    protected function setUp(): void
    {
        $property = new ReflectionProperty(DateTimeField::class, 'databaseTimeZone');
        $saved = $property->getValue();
        $this->savedDbTimeZone = is_string($saved) ? $saved : null;
        $property->setValue(null, 'UTC');

        $this->savedCurrentUser = $GLOBALS['current_user'] ?? null;
        $user = (new ReflectionClass(Users::class))->newInstanceWithoutConstructor();
        $user->{'date_format'} = 'yyyy-mm-dd';
        $user->time_zone = 'UTC';
        $GLOBALS['current_user'] = $user;
    }

    protected function tearDown(): void
    {
        (new ReflectionProperty(DateTimeField::class, 'databaseTimeZone'))->setValue(null, $this->savedDbTimeZone);
        $GLOBALS['current_user'] = $this->savedCurrentUser;
    }

    /**
     * @param array<string, mixed> $values
     * @return list<string>
     */
    private static function recurringDates(array $values): array
    {
        $action = new Calendar_FetchOverlapEventsBeforeSave_Action();
        $method = new ReflectionMethod($action, 'getRecurringTypeFromRequest');
        $result = $method->invoke($action, new Vtiger_Request($values, $values));
        self::assertIsArray($result);
        /** @var list<string> $result */
        return $result;
    }

    public function test_毎月の日付指定は入力した日で繰り返す(): void
    {
        [$dates] = $this->captureWarnings(static fn (): array => self::recurringDates([
            'recurringtype' => 'Monthly',
            'repeat_frequency' => '1',
            'calendar_repeat_limit_date' => '2026-04-30',
            'date_start' => '2026-01-05',
            'time_start' => '10:00',
            'due_date' => '2026-01-05',
            'time_end' => '11:00',
            'repeatMonth' => 'date',
            'repeatMonth_date' => '15',
        ]));

        // 開始日の後は、入力した日（15 日）ごとに繰り返す（保存時に作る各回と同じ）
        $this->assertSame(['2026-01-05', '2026-01-15', '2026-02-15', '2026-03-15', '2026-04-15'], $dates);
    }

    public function test_毎週の曜日指定(): void
    {
        // 2026-01-05 は月曜日。水曜日と金曜日を指定する
        [$dates, $warnings] = $this->captureWarnings(static fn (): array => self::recurringDates([
            'recurringtype' => 'Weekly',
            'repeat_frequency' => '1',
            'calendar_repeat_limit_date' => '2026-01-18',
            'date_start' => '2026-01-05',
            'time_start' => '10:00',
            'due_date' => '2026-01-05',
            'time_end' => '11:00',
            'recurring_weekdays' => ['wed_flag', 'fri_flag'],
        ]));

        // 今の動作: 指定した曜日が使われず、開始日と同じ曜日（月曜日）で繰り返す。
        // 曜日の項目（sun_flag など）を用意していないため、未定義の警告も出る
        $this->assertSame(['2026-01-05', '2026-01-12'], $dates);
        $this->assertContains('Undefined array key "sun_flag"', $warnings);
    }
}
