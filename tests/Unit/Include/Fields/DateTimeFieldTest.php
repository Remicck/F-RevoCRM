<?php

declare(strict_types=1);

namespace Tests\Unit\Include\Fields;

use DateTime;
use DateTimeZone;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 4) . '/include/fields/DateTimeField.php';

/**
 * 新規の活動では日付と時刻が空のまま連結されて ' ' が渡る。
 * PHP 8.5.14 の DateTime は空白だけの文字列を例外にするため、現在時刻として扱うことを確認する。
 */
final class DateTimeFieldTest extends TestCase
{
    public function testWhitespaceOnlyValueIsTreatedAsNow(): void
    {
        $before = new DateTime('now', new DateTimeZone('UTC'));
        $converted = \DateTimeField::convertTimeZone(' ', 'UTC', 'Asia/Tokyo');

        self::assertEqualsWithDelta($before->getTimestamp(), $converted->getTimestamp(), 5);
        self::assertSame('Asia/Tokyo', $converted->getTimezone()->getName());
    }

    public function testDateTimeValueIsConverted(): void
    {
        $converted = \DateTimeField::convertTimeZone('2026-01-01 00:00:00', 'UTC', 'Asia/Tokyo');

        self::assertSame('2026-01-01 09:00:00', $converted->format('Y-m-d H:i:s'));
    }
}
