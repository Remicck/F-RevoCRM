<?php

declare(strict_types=1);

namespace Tests\Unit\Includes\Http;

use PHPUnit\Framework\TestCase;
use Vtiger_Session;

require_once dirname(__DIR__, 4) . '/includes/http/Session.php';

/**
 * PEAR HTTP_Session / HTTP_Session2 から PHP ネイティブセッションへ移行した Vtiger_Session を検証する。
 */
final class VtigerSessionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $_SESSION = [];
    }

    protected function tearDown(): void
    {
        $_SESSION = [];
        parent::tearDown();
    }

    public function testGetSetHasAndDestroy(): void
    {
        $this->assertFalse(Vtiger_Session::has('foo'));
        $this->assertSame('default', Vtiger_Session::get('foo', 'default'));

        Vtiger_Session::set('foo', 'bar');
        $this->assertTrue(Vtiger_Session::has('foo'));
        $this->assertSame('bar', Vtiger_Session::get('foo'));

        // null 代入でキー削除
        Vtiger_Session::set('foo', null);
        $this->assertFalse(Vtiger_Session::has('foo'));

        Vtiger_Session::set('auth', 1);
        Vtiger_Session::destroy();
        $this->assertFalse(Vtiger_Session::has('auth'));
    }

    public function testExpireAndIdleChecks(): void
    {
        $this->assertFalse(Vtiger_Session::isExpired());
        $this->assertFalse(Vtiger_Session::isIdle());

        Vtiger_Session::setExpire(3600);
        Vtiger_Session::setIdle(1800);
        $this->assertFalse(Vtiger_Session::isExpired());
        $this->assertFalse(Vtiger_Session::isIdle());

        // 過去の開始時刻をシミュレート
        $_SESSION['__Vtiger_Session_Expire_TS'] = time() - 4000;
        $_SESSION['__Vtiger_Session_Idle_TS'] = time() - 2000;
        $this->assertTrue(Vtiger_Session::isExpired());
        $this->assertTrue(Vtiger_Session::isIdle());
    }
}
