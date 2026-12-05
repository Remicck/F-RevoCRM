<?php

declare(strict_types=1);

namespace Tests\Unit\Include\Utils;

use FR_BusinessDay;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 4) . '/include/utils/BusinessDay.php';

/**
 * 営業日の判定（include/utils/BusinessDay.php）で、未入力とみなす日付の特性テスト。
 * 未入力の日付は DB（週休の設定・休祝日マスタ）を見ずに false を返す。
 */
final class BusinessDayEmptyDateTest extends TestCase
{
    /**
     * @return array<string, array{string|null}>
     */
    public static function emptyDates(): array
    {
        return [
            'null' => [null],
            '空文字' => [''],
            '空白だけ' => ['  '],
            'ゼロ日付' => ['0000-00-00'],
            '前後に空白のあるゼロ日時' => [' 0000-00-00 00:00:00 '],
        ];
    }

    #[DataProvider('emptyDates')]
    public function test_未入力の日付は週休でも休日でもない(?string $date): void
    {
        $this->assertFalse(FR_BusinessDay::isWeeklyHoliday((string) $date));
        $this->assertFalse(FR_BusinessDay::isHoliday($date));
    }
}
