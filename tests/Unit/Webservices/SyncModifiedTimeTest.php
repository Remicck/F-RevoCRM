<?php

declare(strict_types=1);

namespace Tests\Unit\Webservices;

use PHPUnit\Framework\TestCase;
use TypeError;

/**
 * vtws_sync() の前回の同期の時刻（$modifiedTime）の変換の特性テスト。
 * date() に渡せない値は、DB を読む前に date() と同じ TypeError で止まる。
 */
final class SyncModifiedTimeTest extends TestCase
{
    protected function setUp(): void
    {
        require_once dirname(__DIR__, 3) . '/include/Webservices/GetUpdates.php';
    }

    public function test_数値でない文字列はTypeError(): void
    {
        $this->expectException(TypeError::class);
        vtws_sync('yesterday', 'Accounts', 'user', $this->createStub(\Users::class));
    }

    public function test_整数にできない浮動小数点数はTypeError(): void
    {
        $this->expectException(TypeError::class);
        vtws_sync(1.0e30, 'Accounts', 'user', $this->createStub(\Users::class));
    }

    public function test_NANはTypeError(): void
    {
        $this->expectException(TypeError::class);
        vtws_sync(NAN, 'Accounts', 'user', $this->createStub(\Users::class));
    }
}
