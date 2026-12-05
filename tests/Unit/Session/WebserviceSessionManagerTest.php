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
use SessionManager;
use WebServiceException;

/**
 * Web サービスのセッション（include/Webservices/SessionManager.php）の動作を固定する。
 *
 * public/webservice.php は sessionName（ログインで返したセッション ID）を受け取り、
 * SessionManager::startSession() で同じセッションを続ける。extendsession は画面のセッションを
 * Web サービスに引き継ぐ（adoptSession）。
 *
 *   1  ID なしで始めると新しいセッション（__SessionExists = "true"）
 *   2  ログインで返した ID で、次のリクエストが同じセッションを続ける
 *   3  知らない ID・Web サービスで始めていないセッションの ID は INVALID_SESSIONID（セッションは破棄）
 *   4  adoptSession では画面のセッションを引き継ぐ
 *   5  Cookie を使わない設定にする（session.use_cookies = 0）
 *   6  有効期限・アイドル: コンストラクタの setExpire()・setIdle() は、セッションを始める前に呼ぶと
 *      session_start() で消える（webservice.php の順序では効かない）。始めた後に作ると
 *      「今の時刻 + 秒数」を秒数として入れる。今の動作として固定する
 *   7  期限切れは SESSION_EXPIRED、アイドルは SESSION_LEFT_IDLE（セッションは破棄）
 *   8  セッションを始めた後に作ると、useCookies(false) の ini_set() が警告を出す（今の動作）
 *
 * セッションは本物（files ハンドラ）を一時ディレクトリに作って使う。テストごとに別のプロセスで動かす。
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class WebserviceSessionManagerTest extends TestCase
{
    private string $savePath = '';

    protected function setUp(): void
    {
        $root = dirname(__DIR__, 3);
        require_once $root . '/include/Webservices/WebServiceError.php';
        require_once $root . '/include/Webservices/SessionManager.php';

        $dir = sys_get_temp_dir() . '/frtest-wssession-' . bin2hex(random_bytes(6));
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
        $_SESSION = [];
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

    private function endRequest(): void
    {
        session_write_close();
        $_SESSION = [];
    }

    private function sessionFile(string $sessionId): string
    {
        return $this->savePath . '/sess_' . $sessionId;
    }

    /**
     * セッションを始めた後に SessionManager を作る。コンストラクタの useCookies(false) が
     * ini_set() の警告（セッション中は変えられない）を出すことも今の動作として確かめる。
     */
    private function newManagerAfterStart(): SessionManager
    {
        $warnings = [];
        set_error_handler(static function (int $errno, string $errstr) use (&$warnings): bool {
            $warnings[] = $errstr;

            return true;
        }, E_WARNING);
        try {
            $manager = new SessionManager();
        } finally {
            restore_error_handler();
        }
        self::assertCount(1, $warnings);
        self::assertStringContainsString('Session ini settings cannot be changed when a session is active', $warnings[0]);

        return $manager;
    }

    private function expectWebServiceError(string $code, callable $fn): void
    {
        try {
            $fn();
        } catch (WebServiceException $e) {
            self::assertSame($code, $e->code);

            return;
        }
        self::fail('WebServiceException ' . $code . ' が投げられなかった');
    }

    public function testConstructorDisablesCookies(): void
    {
        new SessionManager();

        self::assertSame('0', ini_get('session.use_cookies'));
    }

    public function testStartWithoutIdCreatesNewSession(): void
    {
        $manager = new SessionManager();

        $sid = $manager->startSession(null);

        self::assertIsString($sid);
        self::assertMatchesRegularExpression('/^[0-9a-f]{14,21}$/', $sid);
        self::assertSame($sid, $manager->getSessionId());
        self::assertSame('true', $manager->get('__SessionExists'));
        self::assertSame(1, $_SESSION['__HTTP_Session2_Info']);
        self::assertTrue($manager->isValid());
    }

    public function testExpireAndIdleSetBeforeStartAreLost(): void
    {
        // webservice.php は SessionManager を作ってから startSession() する。
        // コンストラクタが入れた有効期限・アイドルの値は session_start() で $_SESSION ごと消える
        $manager = new SessionManager();
        self::assertArrayHasKey('__HTTP_Session2_Expire', $_SESSION);

        $manager->startSession(null);

        self::assertSame(['__HTTP_Session2_Info' => 1, '__SessionExists' => 'true'], $_SESSION);
    }

    public function testNextRequestContinuesWithSessionName(): void
    {
        $manager = new SessionManager();
        $sid = $manager->startSession(null);
        self::assertIsString($sid);
        $manager->set('authenticatedUserId', '1');
        $this->endRequest();

        $next = new SessionManager();
        $resumed = $next->startSession($sid);

        self::assertSame($sid, $resumed);
        self::assertSame('1', $next->get('authenticatedUserId'));
        self::assertSame(2, $_SESSION['__HTTP_Session2_Info']);
    }

    public function testUnknownSessionIdIsInvalid(): void
    {
        $manager = new SessionManager();

        $this->expectWebServiceError('INVALID_SESSIONID', fn () => $manager->startSession('frtestunknown001'));
        self::assertSame(PHP_SESSION_NONE, session_status());
        self::assertFileDoesNotExist($this->sessionFile('frtestunknown001'));
    }

    public function testScreenSessionIdWithoutAdoptIsInvalid(): void
    {
        file_put_contents($this->sessionFile('frtestscreen0001'), '__HTTP_Session2_Info|i:2;authenticated_user_id|s:1:"1";');
        $manager = new SessionManager();

        $this->expectWebServiceError('INVALID_SESSIONID', fn () => $manager->startSession('frtestscreen0001'));
        self::assertFileDoesNotExist($this->sessionFile('frtestscreen0001'), '画面のセッションも破棄される');
    }

    public function testAdoptSessionTakesOverScreenSession(): void
    {
        file_put_contents($this->sessionFile('frtestscreen0002'), '__HTTP_Session2_Info|i:2;authenticated_user_id|s:1:"1";');
        $manager = new SessionManager();

        $sid = $manager->startSession('frtestscreen0002', true);

        self::assertSame('frtestscreen0002', $sid);
        self::assertSame('true', $manager->get('__SessionExists'));
        self::assertSame('1', $_SESSION['authenticated_user_id']);

        // vtws_extendSession() はセッションを始めた後に SessionManager を作る
        $now = time();
        $extended = $this->newManagerAfterStart();
        $extended->set('authenticatedUserId', '1');
        $expireTs = $_SESSION['__HTTP_Session2_Expire_TS'];
        self::assertIsInt($expireTs);
        self::assertEqualsWithDelta($now, $expireTs, 2);
        self::assertSame($expireTs + 86400, $_SESSION['__HTTP_Session2_Expire'], '「今の時刻 + 1 日」を秒数として入れる');
        $idleTs = $_SESSION['__HTTP_Session2_Idle_TS'];
        self::assertIsInt($idleTs);
        self::assertSame($idleTs + 1800, $_SESSION['__HTTP_Session2_Idle']);
        self::assertTrue($extended->isValid());

        session_write_close();
        $contents = file_get_contents($this->sessionFile('frtestscreen0002'));
        self::assertIsString($contents);
        self::assertStringStartsWith('__HTTP_Session2_Info|i:2;authenticated_user_id|s:1:"1";__SessionExists|s:4:"true";__HTTP_Session2_Expire|i:', $contents);
    }

    public function testSecondConstructorAddsIdleTime(): void
    {
        $manager = new SessionManager();
        $sid = $manager->startSession(null);
        self::assertIsString($sid);
        $this->newManagerAfterStart();
        $firstIdle = $_SESSION['__HTTP_Session2_Idle'];
        $firstExpire = $_SESSION['__HTTP_Session2_Expire'];
        self::assertIsInt($firstIdle);
        self::assertIsInt($firstExpire);

        $now = time();
        $this->newManagerAfterStart();

        // setIdle(..., true) は足し、setExpire() は置き換える
        self::assertEqualsWithDelta($firstIdle + $now + 1800, $_SESSION['__HTTP_Session2_Idle'], 2);
        self::assertEqualsWithDelta($now + 86400, $_SESSION['__HTTP_Session2_Expire'], 2);
    }

    public function testExpiredSessionThrows(): void
    {
        file_put_contents(
            $this->sessionFile('frtestexpired002'),
            '__HTTP_Session2_Info|i:2;__SessionExists|s:4:"true";__HTTP_Session2_Expire|i:60;__HTTP_Session2_Expire_TS|i:' . (time() - 60) . ';'
        );
        $manager = new SessionManager();

        $this->expectWebServiceError('SESSION_EXPIRED', fn () => $manager->startSession('frtestexpired002'));
        self::assertFileDoesNotExist($this->sessionFile('frtestexpired002'));
    }

    public function testIdleSessionThrows(): void
    {
        file_put_contents(
            $this->sessionFile('frtestidle000004'),
            '__HTTP_Session2_Info|i:2;__SessionExists|s:4:"true";__HTTP_Session2_Idle|i:60;__HTTP_Session2_Idle_TS|i:' . (time() - 60) . ';'
        );
        $manager = new SessionManager();

        $this->expectWebServiceError('SESSION_LEFT_IDLE', fn () => $manager->startSession('frtestidle000004'));
        self::assertFileDoesNotExist($this->sessionFile('frtestidle000004'));
    }

    public function testDestroy(): void
    {
        $manager = new SessionManager();
        $sid = $manager->startSession(null);
        self::assertIsString($sid);
        $this->endRequest();
        $next = new SessionManager();
        $next->startSession($sid);
        self::assertFileExists($this->sessionFile($sid));

        $next->destroy();

        self::assertSame([], $_SESSION);
        self::assertFileDoesNotExist($this->sessionFile($sid));
    }
}
