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

namespace Tests\Unit\Csrf;

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;

/**
 * 画面の送信に付けるトークン（csrf-magic）の動作を固定する。
 *
 * includes/main/WebUI.php・modules/Users/views/Login.php・public/forgotPassword.php が読み込む。
 * 読み込むと設定を置き、config.security.php の csrf_startup() で上書きし、出力のハンドラ
 * （csrf_ob_handler）を登録し、POST ならその場で検証する。
 *
 *   1  設定（有効期限は config.security.php の 259200 秒、項目名 __vtrftk など）とハンドラの登録
 *   2  トークンの形: 'sid:' . sha1(秘密の値 . セッション ID . 時刻) . ',' . 時刻
 *   3  秘密の値はリポジトリ直下の config.csrf-secret.php から読む
 *   4  検証: GET は常に通す。POST は __vtrftk のトークンを確かめる（改ざん・別セッション・期限切れは通さない）
 *   5  出力の書き換え: method=post のフォームに hidden を足し、ページ全体の HTML なら
 *      </head> にフレームから出す処理・トークンの変数・csrf-magic.js、</body> に CsrfMagic.end() を足す
 *      （</body> が無いページには足さない。元のライブラリの誤りだが今の動作として固定する）
 *   6  部分的な HTML（<html が無い）ではフォームだけ、AJAX（X-Requested-With）ではスクリプトを足さない
 *
 * 読み込むとグローバルの設定・関数・出力のバッファが残るため、テストごとに別のプロセスで動かす。
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class CsrfMagicTest extends TestCase
{
    private const LIBRARY = '/include/csrf-magic/csrf-magic.php';

    private const SESSION_ID = 'frtestsessionid';

    private const SECRET = 'frtest-secret';

    private const EXPIRES = 259200;

    private static function root(): string
    {
        return dirname(__DIR__, 3);
    }

    /**
     * ライブラリを GET のリクエストとして読み込む。
     *
     * @param array<string, string> $server 足す $_SERVER の値
     * @param bool $keepHandler 登録された出力のハンドラを残すか（残す場合は呼び出し側で閉じる）
     */
    private function load(array $server = [], bool $keepHandler = false): void
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        unset($_SERVER['HTTP_X_REQUESTED_WITH'], $_SERVER['HTTP_X_PJAX']);
        foreach ($server as $key => $value) {
            $_SERVER[$key] = $value;
        }
        $_POST = [];
        $_COOKIE = [];
        if (!function_exists('csrf_startup')) {
            require_once self::root() . '/config.security.php';
        }
        session_id(self::SESSION_ID);

        $level = ob_get_level();
        require_once self::root() . self::LIBRARY;
        self::assertSame($level + 1, ob_get_level(), '読み込むと出力のバッファが 1 段増える');
        if (!$keepHandler) {
            ob_end_clean();
        }
        $this->setSecret(self::SECRET);
    }

    private function setSecret(string $secret): void
    {
        $csrf = $GLOBALS['csrf'];
        self::assertIsArray($csrf);
        $csrf['secret'] = $secret;
        $GLOBALS['csrf'] = $csrf;
    }

    private function conf(string $key): mixed
    {
        $csrf = $GLOBALS['csrf'];
        self::assertIsArray($csrf);

        return $csrf[$key];
    }

    private static function tokenFor(string $sessionId, int $time): string
    {
        return 'sid:' . sha1(self::SECRET . $sessionId . $time) . ',' . $time;
    }

    private function check(): bool
    {
        return csrf_check(false);
    }

    /**
     * @param array<string, mixed> $post
     */
    private function checkPost(array $post): bool
    {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_POST = $post;

        return csrf_check(false);
    }

    /**
     * ハンドラを残したまま読み込み、HTML を出力してハンドラを通した結果を返す。
     *
     * @param array<string, string> $server
     */
    private function render(string $html, array $server = []): string
    {
        ob_start();
        $this->load($server, true);
        echo $html;
        ob_end_flush();
        $out = ob_get_clean();
        self::assertIsString($out);

        return $out;
    }

    /**
     * 出力に埋め込まれたトークンを取り出し、今のセッションの正しいトークンであることを確かめる。
     */
    private function extractToken(string $out): string
    {
        if (preg_match("/name='__vtrftk' value=\"(sid:[0-9a-f]{40},(\\d+))\"/", $out, $m) !== 1) {
            self::fail('トークンが埋め込まれていない: ' . $out);
        }
        $time = (int) $m[2];
        self::assertEqualsWithDelta(time(), $time, 5);
        self::assertSame(self::tokenFor(self::SESSION_ID, $time), $m[1]);

        return $m[1];
    }

    public function testLoadingSetsConfigurationAndRegistersOutputHandler(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        unset($_SERVER['HTTP_X_REQUESTED_WITH'], $_SERVER['HTTP_X_PJAX']);
        if (!function_exists('csrf_startup')) {
            require_once self::root() . '/config.security.php';
        }
        session_id(self::SESSION_ID);
        $level = ob_get_level();
        require_once self::root() . self::LIBRARY;
        $handlers = ob_list_handlers();
        ob_end_clean();

        self::assertSame($level, ob_get_level());
        self::assertSame('csrf_ob_handler', end($handlers));
        self::assertSame(self::EXPIRES, $this->conf('expires'));
        self::assertSame('__vtrftk', $this->conf('input-name'));
        self::assertSame('__vtrfck', $this->conf('cookie'));
        self::assertSame('vtResponseForIllegalAccess', $this->conf('callback'));
        self::assertSame('libraries/csrf-magic/csrf-magic.js', $this->conf('rewrite-js'));
        self::assertTrue($this->conf('frame-breaker'));
        self::assertTrue($this->conf('rewrite'));
        self::assertTrue($this->conf('xhtml'));
        self::assertTrue($this->conf('auto-session'));
        self::assertFalse($this->conf('defer'));
        self::assertFalse($this->conf('key'));
        self::assertFalse($this->conf('user'));
        self::assertSame('1.0.4', $this->conf('version'));
        $js = $this->conf('rewrite-js');
        self::assertIsString($js);
        self::assertFileExists(self::root() . '/public/' . $js, 'ブラウザが読む csrf-magic.js');
    }

    public function testAjaxRequestDisablesScriptInjection(): void
    {
        $this->load(['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest']);

        self::assertFalse($this->conf('frame-breaker'));
        self::assertNull($this->conf('rewrite-js'));
        self::assertSame(self::EXPIRES, $this->conf('expires'));
    }

    public function testPjaxRequestDisablesScriptInjection(): void
    {
        $this->load(['HTTP_X_PJAX' => 'true']);

        self::assertFalse($this->conf('frame-breaker'));
        self::assertNull($this->conf('rewrite-js'));
    }

    public function testTokenIsSessionHashWithTime(): void
    {
        $this->load();

        $before = time();
        $token = csrf_get_tokens();
        $after = time();

        self::assertMatchesRegularExpression('/^sid:[0-9a-f]{40},\d+$/', $token);
        $time = (int) substr($token, strrpos($token, ',') + 1);
        self::assertGreaterThanOrEqual($before, $time);
        self::assertLessThanOrEqual($after, $time);
        self::assertSame(self::tokenFor(self::SESSION_ID, $time), $token);
        self::assertSame(sha1(self::SECRET . 'abc' . 1700000000) . ',1700000000', csrf_hash('abc', 1700000000));
    }

    public function testSecretIsReadFromRootSecretFile(): void
    {
        $this->load();
        $this->setSecret('');

        $secret = '';
        include self::root() . '/config.csrf-secret.php';
        self::assertNotSame('', $secret);
        self::assertSame($secret, csrf_get_secret());
    }

    public function testGetRequestAlwaysPasses(): void
    {
        $this->load();

        self::assertTrue($this->check());
    }

    public function testPostWithValidTokenPasses(): void
    {
        $this->load();
        $token = csrf_get_tokens();

        self::assertTrue($this->checkPost(['__vtrftk' => $token, 'record' => '1']));
    }

    public function testPostWithAnyValidTokenOfSeveralPasses(): void
    {
        $this->load();
        $token = csrf_get_tokens();

        self::assertTrue($this->checkPost(['__vtrftk' => 'sid:bad,1;' . $token]));
    }

    public function testPostWithoutTokenFails(): void
    {
        $this->load();

        self::assertFalse($this->checkPost(['record' => '1']));
    }

    public function testPostWithTamperedTokenFails(): void
    {
        $this->load();
        $time = time();
        $hash = sha1(self::SECRET . self::SESSION_ID . $time);
        $tampered = 'sid:' . strrev($hash) . ',' . $time;

        self::assertFalse($this->checkPost(['__vtrftk' => $tampered]));
    }

    public function testPostWithTokenOfOtherSessionFails(): void
    {
        $this->load();

        self::assertFalse($this->checkPost(['__vtrftk' => self::tokenFor('othersession', time())]));
    }

    public function testPostWithTokenOfOtherSecretFails(): void
    {
        $this->load();
        $token = csrf_get_tokens();
        $this->setSecret('other-secret');

        self::assertFalse($this->checkPost(['__vtrftk' => $token]));
    }

    public function testExpiry(): void
    {
        $this->load();
        $now = time();

        // 期限ちょうど（259200 秒前）は通り、それより古いものは通さない
        self::assertTrue($this->checkPost(['__vtrftk' => self::tokenFor(self::SESSION_ID, $now - self::EXPIRES + 2)]));
        self::assertFalse($this->checkPost(['__vtrftk' => self::tokenFor(self::SESSION_ID, $now - self::EXPIRES - 2)]));
    }

    public function testMalformedTokensFail(): void
    {
        $this->load();
        $time = time();
        $hash = sha1(self::SECRET . self::SESSION_ID . $time);

        self::assertFalse($this->checkPost(['__vtrftk' => '']));
        self::assertFalse($this->checkPost(['__vtrftk' => $hash]), '種類が無い');
        self::assertFalse($this->checkPost(['__vtrftk' => 'sid:' . $hash]), '時刻が無い');
        self::assertFalse($this->checkPost(['__vtrftk' => 'unknown:' . $hash . ',' . $time]), '知らない種類');
        self::assertFalse($this->checkPost(['__vtrftk' => 'key:' . $hash . ',' . $time]), 'key は設定していない');
        self::assertFalse($this->checkPost(['__vtrftk' => 'user:' . $hash . ',' . $time]), 'user は設定していない');
    }

    public function testCallbackForFailedCheckPrintsInvalidRequest(): void
    {
        $this->load();

        $this->expectOutputString('Invalid request');
        vtResponseForIllegalAccess();
    }

    public function testFullPageGetsFormTokenAndScripts(): void
    {
        $html = "<html><head><title>t</title></head><body>"
            . "<form method=\"post\" action=\"index.php\"><input name=\"a\"></form>"
            . "<form method='POST'></form>"
            . "<form action=\"x\" method=\"get\"></form>"
            . "</body></html>";

        $out = $this->render($html);
        $token = $this->extractToken($out);

        $input = "<input type='hidden' name='__vtrftk' value=\"{$token}\" />";
        $expected = "<html><head><title>t</title>"
            . '<script type="text/javascript">if (top != self) {top.location.href = self.location.href;}</script>'
            . '<script type="text/javascript">var csrfMagicToken = "' . $token . '";var csrfMagicName = "__vtrftk";</script>'
            . '<script src="libraries/csrf-magic/csrf-magic.js" type="text/javascript"></script>'
            . '</head><body>'
            . "<form method=\"post\" action=\"index.php\">{$input}<input name=\"a\"></form>"
            . "<form method='POST'>{$input}</form>"
            . "<form action=\"x\" method=\"get\"></form>"
            . '<script type="text/javascript">CsrfMagic.end();</script></body></html>';
        self::assertSame($expected, $out);
    }

    /**
     * </body> が無いページには CsrfMagic.end() を足さない。
     *
     * 元のライブラリは「</body> が無ければ末尾に足す」つもりで preg_replace() の第 4 引数に $count を
     * 渡しているが、第 4 引数は置換の上限（$limit）で、置換した数は返らない。$count は 1 のままなので
     * 末尾に足す処理は動かない。今の動作として固定する。
     */
    public function testFullPageWithoutBodyDoesNotGetEndScript(): void
    {
        $out = $this->render('<html><head></head><p>x</p>');
        $token = $this->extractTokenFromScript($out);

        $expected = '<html><head>'
            . '<script type="text/javascript">if (top != self) {top.location.href = self.location.href;}</script>'
            . '<script type="text/javascript">var csrfMagicToken = "' . $token . '";var csrfMagicName = "__vtrftk";</script>'
            . '<script src="libraries/csrf-magic/csrf-magic.js" type="text/javascript"></script>'
            . '</head><p>x</p>';
        self::assertSame($expected, $out);
    }

    public function testPartialHtmlGetsOnlyFormToken(): void
    {
        $html = '<div><form name="f" method="post"></form></div></head></body>';

        $out = $this->render($html);
        $token = $this->extractToken($out);

        self::assertSame(
            "<div><form name=\"f\" method=\"post\"><input type='hidden' name='__vtrftk' value=\"{$token}\" /></form></div></head></body>",
            $out
        );
    }

    public function testAjaxFullPageGetsOnlyFormToken(): void
    {
        $html = '<html><head></head><body><form method="post"></form></body></html>';

        $out = $this->render($html, ['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest']);
        $token = $this->extractToken($out);

        self::assertSame(
            "<html><head></head><body><form method=\"post\"><input type='hidden' name='__vtrftk' value=\"{$token}\" /></form></body></html>",
            $out
        );
    }

    public function testJsonIsLeftAsIs(): void
    {
        $json = '{"success":true,"result":{"html":"<form method=\"get\"></form>"}}';

        self::assertSame($json, $this->render($json));
    }

    public function testEntryPointsLoadLibraryFromInclude(): void
    {
        foreach (['includes/main/WebUI.php', 'modules/Users/views/Login.php', 'public/forgotPassword.php'] as $path) {
            $source = file_get_contents(self::root() . '/' . $path);
            self::assertIsString($source);
            self::assertStringContainsString("require_once 'include/csrf-magic/csrf-magic.php';", $source, $path);
            self::assertStringNotContainsString('libraries/csrf-magic/csrf-magic.php', $source, $path);
        }
        self::assertDirectoryDoesNotExist(self::root() . '/libraries/csrf-magic');
    }

    private function extractTokenFromScript(string $out): string
    {
        if (preg_match('/csrfMagicToken = "(sid:[0-9a-f]{40},(\d+))"/', $out, $m) !== 1) {
            self::fail('トークンの変数が埋め込まれていない: ' . $out);
        }
        self::assertSame(self::tokenFor(self::SESSION_ID, (int) $m[2]), $m[1]);

        return $m[1];
    }
}
