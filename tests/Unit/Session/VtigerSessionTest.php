<?php

declare(strict_types=1);
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

namespace Tests\Unit\Session;

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;
use Vtiger_Session;

/**
 * 画面のセッション（includes/http/Session.php の Vtiger_Session）の動作を固定する。
 *
 * Vtiger_Session は PEAR の HTTP_Session2 の形でセッションを扱う。セッションの中身には
 * HTTP_Session2 の管理用のキー（__HTTP_Session2_Info・_Idle・_Idle_TS・_Expire・_Expire_TS）が入る。
 * 既にログイン中の利用者のセッションを読めるよう、キーの名前と意味を変えないことをここで固定する。
 *
 *   1  新しいセッションを始める（ID の形、__HTTP_Session2_Info = 1）
 *   2  渡した ID で始める。Cookie に ID があればそちらを使う（渡した ID は使わない）
 *   3  次のリクエストで同じセッションを続ける（値が残り、__HTTP_Session2_Info = 2）
 *   4  HTTP_Session2 が書いたセッションファイルをそのまま読める（ログイン中の利用者がそのまま使える）
 *   5  アイドル・有効期限の切れたセッションでは init() が false を返す
 *   6  get() の既定値、has()、set() で null を渡すと消える、readonly()、destroy()
 *
 * セッションは本物（files ハンドラ）を一時ディレクトリに作って使う。テストごとに別のプロセスで動かす。
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class VtigerSessionTest extends TestCase
{
    private string $savePath = '';

    protected function setUp(): void
    {
        $root = dirname(__DIR__, 3);
        require_once $root . '/includes/http/Session.php';

        $dir = sys_get_temp_dir() . '/frtest-session-' . bin2hex(random_bytes(6));
        self::assertTrue(mkdir($dir, 0700));
        $this->savePath = $dir;
        ini_set('session.save_handler', 'files');
        ini_set('session.save_path', $dir);
        ini_set('session.use_strict_mode', '0');
        ini_set('session.use_cookies', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.serialize_handler', 'php');
        session_name('PHPSESSID');
        $_COOKIE = [];
        $_GET = [];
        $_POST = [];
        $GLOBALS['IS_PRODUCTION'] = false;
    }

    protected function tearDown(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $files = glob($this->savePath . '/*');
        foreach ($files === false ? [] : $files as $file) {
            unlink($file);
        }
        if (is_dir($this->savePath)) {
            rmdir($this->savePath);
        }
    }

    /**
     * リクエストの終わり: セッションを書き出して閉じ、$_SESSION を空にする。
     * 次のリクエストではブラウザが Cookie で ID を送ってくる（PHP は session_id() の値で続ける）。
     */
    private function endRequest(string $sessionId): void
    {
        session_write_close();
        $_SESSION = [];
        $_COOKIE = ['PHPSESSID' => $sessionId];
        session_id($sessionId);
    }

    private function sessionFile(string $sessionId): string
    {
        return $this->savePath . '/sess_' . $sessionId;
    }

    public function testInitStartsNewSession(): void
    {
        $sessionId = Vtiger_Session::init();

        self::assertIsString($sessionId);
        self::assertSame(PHP_SESSION_ACTIVE, session_status());
        self::assertSame(session_id(), $sessionId);
        // uniqid(dechex(rand())) の形（16 進）
        self::assertMatchesRegularExpression('/^[0-9a-f]{14,21}$/', $sessionId);
        self::assertSame(['__HTTP_Session2_Info' => 1], $_SESSION);
    }

    public function testInitUsesGivenSessionId(): void
    {
        $sessionId = Vtiger_Session::init('frtestgivenid0001');

        self::assertSame('frtestgivenid0001', $sessionId);
        self::assertSame('frtestgivenid0001', session_id());
        self::assertSame(1, $_SESSION['__HTTP_Session2_Info']);
    }

    public function testInitIgnoresGivenIdWhenCookieHasId(): void
    {
        // ブラウザが Cookie で ID を送ってきた状態（PHP は Cookie の ID を使う）
        $_COOKIE = ['PHPSESSID' => 'frtestcookieid01'];
        session_id('frtestcookieid01');

        $sessionId = Vtiger_Session::init('frtestgivenid0002');

        self::assertSame('frtestgivenid0002', $sessionId, 'init() は渡した ID をそのまま返す');
        self::assertSame('frtestcookieid01', session_id(), '実際に使うのは Cookie の ID');
    }

    public function testSessionContinuesOnNextRequest(): void
    {
        $sessionId = Vtiger_Session::init();
        self::assertIsString($sessionId);
        Vtiger_Session::set('authenticated_user_id', 1);
        Vtiger_Session::set('app_unique_key', 'frtest-key');
        $this->endRequest($sessionId);

        $resumed = Vtiger_Session::init();

        self::assertSame($sessionId, $resumed);
        self::assertSame(1, Vtiger_Session::get('authenticated_user_id'));
        self::assertSame('frtest-key', Vtiger_Session::get('app_unique_key'));
        self::assertSame(2, $_SESSION['__HTTP_Session2_Info']);

        // 3 回目も 2 のまま
        $this->endRequest($sessionId);
        Vtiger_Session::init();
        self::assertSame(2, $_SESSION['__HTTP_Session2_Info']);
    }

    public function testSessionFileFormat(): void
    {
        $sessionId = Vtiger_Session::init('frtestfileformat1');
        Vtiger_Session::set('authenticated_user_id', 1);
        session_write_close();

        self::assertSame(
            '__HTTP_Session2_Info|i:1;authenticated_user_id|i:1;',
            file_get_contents($this->sessionFile('frtestfileformat1'))
        );
        self::assertSame('frtestfileformat1', $sessionId);
    }

    public function testReadsSessionWrittenByHttpSession2(): void
    {
        // HTTP_Session2 と Web サービスの SessionManager が書いたセッションファイル（ログイン中の利用者）
        $now = time();
        $contents = '__HTTP_Session2_Info|i:2;'
            . '__HTTP_Session2_Expire|i:' . ($now + 86400) . ';__HTTP_Session2_Expire_TS|i:' . $now . ';'
            . '__HTTP_Session2_Idle|i:' . ($now + 1800) . ';__HTTP_Session2_Idle_TS|i:' . $now . ';'
            . 'authenticated_user_id|s:1:"1";app_unique_key|s:10:"frtest-key";'
            . 'authenticatedUserId|s:1:"1";__SessionExists|s:4:"true";';
        file_put_contents($this->sessionFile('frtestloggedin01'), $contents);
        $_COOKIE = ['PHPSESSID' => 'frtestloggedin01'];
        session_id('frtestloggedin01');

        $sessionId = Vtiger_Session::init();

        self::assertSame('frtestloggedin01', $sessionId);
        self::assertSame('1', Vtiger_Session::get('authenticated_user_id'));
        self::assertSame('frtest-key', Vtiger_Session::get('app_unique_key'));
        self::assertSame(2, $_SESSION['__HTTP_Session2_Info']);

        session_write_close();
        self::assertSame($contents, file_get_contents($this->sessionFile('frtestloggedin01')), '読んで書き戻しても中身は変わらない');
    }

    public function testIdleSessionIsRejected(): void
    {
        file_put_contents(
            $this->sessionFile('frtestidle000001'),
            '__HTTP_Session2_Info|i:1;__HTTP_Session2_Idle|i:10;__HTTP_Session2_Idle_TS|i:' . (time() - 10) . ';'
        );
        $_COOKIE = ['PHPSESSID' => 'frtestidle000001'];
        session_id('frtestidle000001');

        self::assertFalse(Vtiger_Session::init());
        self::assertSame(PHP_SESSION_ACTIVE, session_status(), 'セッションは始まったまま（破棄はしない）');
    }

    public function testNotYetIdleSessionIsAccepted(): void
    {
        file_put_contents(
            $this->sessionFile('frtestidle000002'),
            '__HTTP_Session2_Info|i:1;__HTTP_Session2_Idle|i:100;__HTTP_Session2_Idle_TS|i:' . (time() - 10) . ';'
        );
        $_COOKIE = ['PHPSESSID' => 'frtestidle000002'];
        session_id('frtestidle000002');

        self::assertSame('frtestidle000002', Vtiger_Session::init());
    }

    public function testZeroIdleMeansNoLimit(): void
    {
        file_put_contents(
            $this->sessionFile('frtestidle000003'),
            '__HTTP_Session2_Info|i:1;__HTTP_Session2_Idle|i:0;__HTTP_Session2_Idle_TS|i:1;'
            . '__HTTP_Session2_Expire|i:0;__HTTP_Session2_Expire_TS|i:1;'
        );
        $_COOKIE = ['PHPSESSID' => 'frtestidle000003'];
        session_id('frtestidle000003');

        self::assertSame('frtestidle000003', Vtiger_Session::init());
    }

    public function testExpiredSessionIsRejected(): void
    {
        file_put_contents(
            $this->sessionFile('frtestexpired001'),
            '__HTTP_Session2_Info|i:1;__HTTP_Session2_Expire|i:60;__HTTP_Session2_Expire_TS|i:' . (time() - 60) . ';'
        );
        $_COOKIE = ['PHPSESSID' => 'frtestexpired001'];
        session_id('frtestexpired001');

        self::assertFalse(Vtiger_Session::init());
    }

    public function testGetSetHas(): void
    {
        Vtiger_Session::init();

        self::assertFalse(Vtiger_Session::has('frtest'));
        // 既定値 '' は「無ければ入れる」。get() するとセッションに '' が入る
        self::assertSame('', Vtiger_Session::get('frtest'));
        self::assertTrue(Vtiger_Session::has('frtest'));
        self::assertSame('', $_SESSION['frtest']);

        self::assertSame('fallback', Vtiger_Session::get('frtest2', 'fallback'));
        self::assertSame('fallback', $_SESSION['frtest2']);

        Vtiger_Session::set('frtest3', ['a' => 1]);
        self::assertSame(['a' => 1], Vtiger_Session::get('frtest3', 'x'));

        // null を入れるとキーが消える
        Vtiger_Session::set('frtest3', null);
        self::assertArrayNotHasKey('frtest3', $_SESSION);

        // 既定値 null で無いキーを読むと、キーが null で作られる（参照で返すため）
        self::assertNull(Vtiger_Session::get('frtest4', null));
        self::assertArrayHasKey('frtest4', $_SESSION);
        self::assertNull($_SESSION['frtest4']);
        self::assertFalse(Vtiger_Session::has('frtest4'));
    }

    public function testReadonlyWritesAndClosesSession(): void
    {
        $sessionId = Vtiger_Session::init('frtestreadonly01');
        Vtiger_Session::set('frtest', 'v');

        Vtiger_Session::readonly();

        self::assertSame(PHP_SESSION_NONE, session_status());
        self::assertSame('frtestreadonly01', $sessionId);
        self::assertSame('__HTTP_Session2_Info|i:1;frtest|s:1:"v";', file_get_contents($this->sessionFile('frtestreadonly01')));
        // 閉じた後の変更は書き出されない
        $_SESSION['frtest'] = 'changed';
        self::assertSame('__HTTP_Session2_Info|i:1;frtest|s:1:"v";', file_get_contents($this->sessionFile('frtestreadonly01')));
    }

    public function testDestroyRemovesSession(): void
    {
        Vtiger_Session::init('frtestdestroy001');
        Vtiger_Session::set('authenticated_user_id', 1);
        session_write_close();
        session_id('frtestdestroy001');
        Vtiger_Session::init('frtestdestroy001');
        self::assertFileExists($this->sessionFile('frtestdestroy001'));

        Vtiger_Session::destroy();

        self::assertSame([], $_SESSION);
        self::assertSame(PHP_SESSION_NONE, session_status());
        self::assertFileDoesNotExist($this->sessionFile('frtestdestroy001'));
    }

    public function testCookieParameters(): void
    {
        Vtiger_Session::init();

        $params = session_get_cookie_params();
        self::assertSame(0, $params['lifetime']);
        self::assertTrue($params['httponly']);
        self::assertFalse($params['secure']);
        self::assertSame('Lax', $params['samesite']);
    }
}
