<?php

declare(strict_types=1);

namespace Tests\Unit\Include\ListView;

use ListViewSession;
use PHPUnit\Framework\TestCase;
use UnexpectedValueException;

/**
 * 一覧で開いているリスト（ListViewSession::getCurrentView）の特性テスト。
 * セッション（$_SESSION['lvs'][モジュール名]['viewname']）だけを読むので DB を使わない。
 */
final class ListViewSessionCurrentViewTest extends TestCase
{
    /** @var array<mixed>|null */
    private ?array $savedSession = null;

    protected function setUp(): void
    {
        $root = dirname(__DIR__, 4);
        require_once $root . '/include/ListView/ListViewSession.php';
        $this->savedSession = $_SESSION ?? null;
        $_SESSION = [];
    }

    protected function tearDown(): void
    {
        if ($this->savedSession === null) {
            unset($_SESSION);
        } else {
            $_SESSION = $this->savedSession;
        }
    }

    public function test_保存したリストのIDを返す(): void
    {
        ListViewSession::setCurrentView('Accounts', 4);
        $this->assertSame(4, ListViewSession::getCurrentView('Accounts'));

        // CustomView::getViewId() は DB の値（文字列）を入れる
        $_SESSION['lvs'] = ['Leads' => ['viewname' => '12']];
        $this->assertSame('12', ListViewSession::getCurrentView('Leads'));
    }

    public function test_保存していない・空のときはnull(): void
    {
        $this->assertNull(ListViewSession::getCurrentView('Accounts'));

        $_SESSION['lvs'] = ['Accounts' => ['viewname' => ''], 'Contacts' => ['viewname' => 0]];
        $this->assertNull(ListViewSession::getCurrentView('Accounts'));

        $this->assertNull(ListViewSession::getCurrentView('Contacts'));
    }

    public function test_IDでない値が入っていたら止める(): void
    {
        $_SESSION['lvs'] = ['Accounts' => ['viewname' => ['4']]];

        $this->expectException(UnexpectedValueException::class);
        ListViewSession::getCurrentView('Accounts');
    }
}
