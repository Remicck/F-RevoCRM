<?php

declare(strict_types=1);

namespace Tests\Unit\Calendar;

use Calendar_RepeatEvents;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 3) . '/modules/Calendar/RepeatEvents.php';

/**
 * 繰り返し活動の保存前スナップショット（Calendar_RepeatEvents::captureEntitySnapshot()）の特性テスト。
 * レコード ID が空（新規）のときは DB を見ずに null を返す。
 */
final class RepeatEventsSnapshotTest extends TestCase
{
    public function test_IDが空のときはnullを返す(): void
    {
        $this->assertNull(Calendar_RepeatEvents::captureEntitySnapshot(null));
        $this->assertNull(Calendar_RepeatEvents::captureEntitySnapshot(''));
        $this->assertNull(Calendar_RepeatEvents::captureEntitySnapshot(0));
        $this->assertNull(Calendar_RepeatEvents::captureEntitySnapshot('0'));
    }
}
