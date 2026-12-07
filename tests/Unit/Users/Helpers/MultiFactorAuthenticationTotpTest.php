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

namespace Tests\Unit\Users\Helpers;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;
use Users_MultiFactorAuthentication_Helper;

/**
 * 2 段階認証のワンタイムパスワード（TOTP）の発行と検証（Users_MultiFactorAuthentication_Helper と
 * composer の pragmarx/google2fa）の今の動作を固定する。google2fa を上げても同じ結果になることを確かめるため。
 *
 *   1  getQRcodeUrl(): 認証アプリに読ませる otpauth:// の URL（発行者は F-RevoCRM）
 *   2  getSecret('totp'): 16 文字の Base32 の秘密鍵。totp 以外は null
 *   3  totpVerifyKey(): 前後 1 つずつ（±30 秒）の時間枠のコードまで通る。秘密鍵が不正なときは
 *      $log にエラーを書いて false
 *
 * コードは RFC 6238（SHA1・6 桁・30 秒）をテストの中で計算して作る（google2fa の実装に頼らない）。
 * $log をグローバルに置くため、テストごとに別のプロセスで動かす。
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class MultiFactorAuthenticationTotpTest extends TestCase
{
    private const SECRET = 'JBSWY3DPEHPK3PXP';

    /** @var list<string> */
    public static array $logged = [];

    protected function setUp(): void
    {
        require_once dirname(__DIR__, 4) . '/modules/Users/helpers/MultiFactorAuthentication.php';
        self::$logged = [];
        $GLOBALS['log'] = new class () {
            public function error(string $message): void
            {
                MultiFactorAuthenticationTotpTest::$logged[] = (string) strtok($message, ':');
            }
        };
    }

    private static function totp(string $secret, int $step): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $bits = '';
        foreach (str_split($secret) as $char) {
            $bits .= str_pad(decbin((int) strpos($alphabet, $char)), 5, '0', STR_PAD_LEFT);
        }
        $key = '';
        foreach (str_split($bits, 8) as $byte) {
            if (strlen($byte) === 8) {
                $key .= chr((int) bindec($byte));
            }
        }
        $hash = hash_hmac('sha1', pack('N*', 0) . pack('N*', $step), $key, true);
        $offset = ord($hash[19]) & 0xf;
        $value = ((ord($hash[$offset]) & 0x7f) << 24) | (ord($hash[$offset + 1]) << 16) | (ord($hash[$offset + 2]) << 8) | ord($hash[$offset + 3]);

        return str_pad((string) ($value % 1000000), 6, '0', STR_PAD_LEFT);
    }

    public function testQrCodeUrl(): void
    {
        self::assertSame(
            'otpauth://totp/F-RevoCRM:admin%40example.com?secret=JBSWY3DPEHPK3PXP&issuer=F-RevoCRM&algorithm=SHA1&digits=6&period=30',
            Users_MultiFactorAuthentication_Helper::getQRcodeUrl('admin@example.com', self::SECRET)
        );
        self::assertSame(
            'otpauth://totp/F-RevoCRM:%E5%B1%B1%E7%94%B0%20%E5%A4%AA%E9%83%8E?secret=JBSWY3DPEHPK3PXP&issuer=F-RevoCRM&algorithm=SHA1&digits=6&period=30',
            Users_MultiFactorAuthentication_Helper::getQRcodeUrl('山田 太郎', self::SECRET)
        );
    }

    public function testSecret(): void
    {
        $secret = Users_MultiFactorAuthentication_Helper::getSecret('totp');
        self::assertIsString($secret);
        self::assertMatchesRegularExpression('/\A[A-Z2-7]{16}\z/', $secret);
        self::assertNotSame($secret, Users_MultiFactorAuthentication_Helper::getSecret('totp'));
        self::assertNull(Users_MultiFactorAuthentication_Helper::getSecret('passkey'));
    }

    /**
     * @return array<string, array{int, bool}>
     */
    public static function windowProvider(): array
    {
        return [
            '90 秒前' => [-3, false],
            '60 秒前' => [-2, false],
            '30 秒前' => [-1, true],
            '今' => [0, true],
            '30 秒後' => [1, true],
            '60 秒後' => [2, false],
            '90 秒後' => [3, false],
        ];
    }

    #[DataProvider('windowProvider')]
    public function testVerifyWindow(int $offset, bool $expected): void
    {
        // 時間枠の境目をまたいだら、もう一度やり直す
        for ($try = 0; $try < 3; $try++) {
            $step = intdiv(time(), 30);
            $result = Users_MultiFactorAuthentication_Helper::totpVerifyKey(self::SECRET, self::totp(self::SECRET, $step + $offset));
            if ($step === intdiv(time(), 30)) {
                self::assertSame($expected, $result);
                self::assertSame([], self::$logged);

                return;
            }
        }
        self::fail('時間枠の境目をまたぎ続けた');
    }

    public function testVerifyRejectsOtherCodes(): void
    {
        self::assertFalse(Users_MultiFactorAuthentication_Helper::totpVerifyKey(self::SECRET, ''));
        // 前後の空白は取り除かない
        $code = self::totp(self::SECRET, intdiv(time(), 30));
        self::assertFalse(Users_MultiFactorAuthentication_Helper::totpVerifyKey(self::SECRET, ' ' . $code));
        self::assertSame([], self::$logged);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidSecretProvider(): array
    {
        return [
            'Base32 でない文字' => ['invalid!'],
            '短すぎる' => ['JBSWY'],
        ];
    }

    #[DataProvider('invalidSecretProvider')]
    public function testInvalidSecretIsLoggedAndFalse(string $secret): void
    {
        self::assertFalse(Users_MultiFactorAuthentication_Helper::totpVerifyKey($secret, '123456'));
        self::assertSame(['TOTP verification error'], self::$logged);
    }
}
