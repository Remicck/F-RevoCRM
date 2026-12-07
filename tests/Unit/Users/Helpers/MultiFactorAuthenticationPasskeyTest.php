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
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Tests\Support\PasskeyTestCase;
use Tests\Support\WebauthnTestVectors;
use Users_MultiFactorAuthentication_Helper;
use Users_Record_Model;
use Webauthn\CredentialRecord;

require_once dirname(__DIR__, 4) . '/tests/Support/PasskeyTestCase.php';

/**
 * パスキー（WebAuthn）の登録とログインの検証（Users_MultiFactorAuthentication_Helper）。
 *
 * - passkeyRegisterVerifyKey(): 登録応答を検証し、保存する資格情報（3.3.12 は PublicKeyCredentialSource、5.x は CredentialRecord）を返す。失敗は false
 * - passkeyLoginVerifyKey(): 認証応答を、保存済みの資格情報で検証する。成功は null（return が無い）、失敗は false
 *   （呼び出し側の MultiFactorAuthLogin は `!== false` で成功と判定している）
 *
 * ブラウザに渡すオプション（rp・user・pubKeyCredParams・authenticatorSelection など）は
 * public/layouts/v7/resources/MultiFactorAuthentication.js が組み立て、サーバーはチャレンジだけを渡す。
 * サーバー側で組み立てるオプションは検証にだけ使われるため、その中身は「どの応答が通るか」で固定する。
 *
 * 期待値は web-auth/webauthn-lib 3.3.12 の動作で決めた。ライブラリを上げても同じ結果になることを確かめるため。
 */
#[RunTestsInSeparateProcesses]
final class MultiFactorAuthenticationPasskeyTest extends PasskeyTestCase
{
    // ---------------------------------------------------------------
    // 登録
    // ---------------------------------------------------------------

    public function test_登録_attestation_noneの応答を検証して資格情報を返す(): void
    {
        $source = $this->register(WebauthnTestVectors::registrationCredential(['signCount' => 0]));

        self::assertInstanceOf(CredentialRecord::class, $source, implode("\n", $this->logger->errors));
        self::assertSame([
            'publicKeyCredentialId' => WebauthnTestVectors::CREDENTIAL_ID,
            'credentialPublicKey' => WebauthnTestVectors::cosePublicKey(),
            'userHandle' => '1',
            'counter' => 0,
            'type' => 'public-key',
            'attestationType' => 'none',
            'aaguid' => '00000000-0000-0000-0000-000000000000',
        ], self::sourceFields($source));
    }

    public function test_登録_認証器のカウンターの値を資格情報に入れる(): void
    {
        $source = $this->register(WebauthnTestVectors::registrationCredential(['signCount' => 7]));

        self::assertInstanceOf(CredentialRecord::class, $source, implode("\n", $this->logger->errors));
        self::assertSame(7, self::sourceFields($source)['counter']);
    }

    public function test_登録_保存するJSONは今の形式(): void
    {
        $source = $this->register(WebauthnTestVectors::registrationCredential());
        self::assertInstanceOf(CredentialRecord::class, $source, implode("\n", $this->logger->errors));

        $user = Users_Record_Model::getInstanceById(self::USER_ID, 'Users');
        self::assertInstanceOf(Users_Record_Model::class, $user);
        $user->passkeyRegisterUserCredential('my device', $source);

        self::assertCount(1, $this->db->credentials);
        $row = $this->db->credentials[0];
        self::assertSame(self::USER_ID, $row['userid']);
        self::assertSame('passkey', $row['type']);
        self::assertSame('my device', $row['device_name']);
        self::assertIsString($row['passkey_credential']);
        self::assertSame(
            json_decode(self::STORED_LEGACY_JSON, true),
            json_decode($row['passkey_credential'], true)
        );
    }

    /**
     * @return array<string, array{0: mixed}>
     */
    public static function registrationChallengeFormats(): array
    {
        return [
            '数値の配列（jQuery が Uint8Array を送った形）' => [WebauthnTestVectors::challengeAsArray(WebauthnTestVectors::challenge())],
            'カンマ区切りの数値' => [WebauthnTestVectors::challengeAsCommaString(WebauthnTestVectors::challenge())],
            'base64' => [base64_encode(WebauthnTestVectors::challenge())],
        ];
    }

    #[DataProvider('registrationChallengeFormats')]
    public function test_登録_チャレンジはどの送り方でも受け付ける(mixed $challenge): void
    {
        $result = Users_MultiFactorAuthentication_Helper::passkeyRegisterVerifyKey(
            $challenge,
            WebauthnTestVectors::registrationCredential(),
            self::USER_ID,
            self::USER_NAME
        );

        self::assertInstanceOf(CredentialRecord::class, $result, implode("\n", $this->logger->errors));
    }

    public function test_登録_ユーザー検証のフラグが無くても通る(): void
    {
        // AuthenticatorSelectionCriteria に渡す引数の位置がずれていて、
        // userVerification が "discouraged"（required ではない）になっているため
        $source = $this->register(WebauthnTestVectors::registrationCredential([
            'flags' => WebauthnTestVectors::FLAG_UP | WebauthnTestVectors::FLAG_AT,
        ]));

        self::assertInstanceOf(CredentialRecord::class, $source, implode("\n", $this->logger->errors));
    }

    public function test_登録_ユーザー検証のフラグがあっても通る(): void
    {
        $source = $this->register(WebauthnTestVectors::registrationCredential([
            'flags' => WebauthnTestVectors::FLAG_UP | WebauthnTestVectors::FLAG_UV | WebauthnTestVectors::FLAG_AT,
        ]));

        self::assertInstanceOf(CredentialRecord::class, $source, implode("\n", $this->logger->errors));
    }

    public function test_登録_localhostはhttpでも通る(): void
    {
        $_SERVER['SERVER_NAME'] = 'localhost';
        $source = $this->register(WebauthnTestVectors::registrationCredential([
            'origin' => 'http://localhost',
            'rpId' => 'localhost',
        ]));

        self::assertInstanceOf(CredentialRecord::class, $source, implode("\n", $this->logger->errors));
    }

    public function test_登録_rpIdはSERVER_NAMEで決まる(): void
    {
        $_SERVER['HTTP_HOST'] = 'login.example.org';
        $source = $this->register(WebauthnTestVectors::registrationCredential());

        self::assertInstanceOf(CredentialRecord::class, $source, implode("\n", $this->logger->errors));
    }

    public function test_登録_サブドメインのオリジンは通る(): void
    {
        $source = $this->register(WebauthnTestVectors::registrationCredential([
            'origin' => 'https://www.crm.example.com',
        ]));

        self::assertInstanceOf(CredentialRecord::class, $source, implode("\n", $this->logger->errors));
    }

    /**
     * @return array<string, array{0: array<string, mixed>}>
     */
    public static function invalidRegistrations(): array
    {
        return [
            'clientDataJSON のチャレンジが違う' => [['challenge' => str_repeat('x', 32)]],
            'clientDataJSON の type が webauthn.get' => [['type' => 'webauthn.get']],
            'オリジンが別のホスト' => [['origin' => 'https://evil.example.net']],
            'オリジンが https でない' => [['origin' => 'http://crm.example.com']],
            'authenticatorData の rpId が違う' => [['rpId' => 'other.example.com']],
            'ユーザーの存在のフラグが無い' => [['flags' => WebauthnTestVectors::FLAG_UV | WebauthnTestVectors::FLAG_AT]],
            '公開鍵が入っていない' => [['flags' => WebauthnTestVectors::FLAG_UP]],
            'attestation の形式が none 以外' => [['fmt' => 'packed']],
        ];
    }

    /**
     * @param array<string, mixed> $options
     */
    #[DataProvider('invalidRegistrations')]
    public function test_登録_不正な応答はfalse(array $options): void
    {
        /** @phpstan-ignore argument.type (データプロバイダの値は registrationCredential() の引数の形) */
        $credential = WebauthnTestVectors::registrationCredential($options);

        self::assertFalse($this->register($credential));
    }

    public function test_登録_セッションのチャレンジと違えばfalse(): void
    {
        $_SESSION['challenge'] = base64_encode(str_repeat('y', 32));

        self::assertFalse($this->register(WebauthnTestVectors::registrationCredential()));
    }

    public function test_登録_セッションにチャレンジが無ければfalse(): void
    {
        unset($_SESSION['challenge']);

        self::assertFalse($this->register(WebauthnTestVectors::registrationCredential()));
    }

    public function test_登録_idとrawIdが違えばfalse(): void
    {
        $credential = WebauthnTestVectors::registrationCredential();
        $credential['id'] = WebauthnTestVectors::base64url('another-id');

        self::assertFalse($this->register($credential));
    }

    public function test_登録_同じ資格情報IDが登録済みならfalse(): void
    {
        $_SESSION['registration_userid'] = self::USER_ID;
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_LEGACY_JSON);

        self::assertFalse($this->register(WebauthnTestVectors::registrationCredential()));
    }

    public function test_登録_別の資格情報が登録済みでも新しいものは登録できる(): void
    {
        $_SESSION['registration_userid'] = self::USER_ID;
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_LEGACY_JSON);

        $source = $this->register(WebauthnTestVectors::registrationCredential(['credentialId' => str_repeat("\x22", 16)]));

        self::assertInstanceOf(CredentialRecord::class, $source, implode("\n", $this->logger->errors));
        self::assertSame(str_repeat("\x22", 16), self::sourceFields($source)['publicKeyCredentialId']);
    }

    public function test_登録_応答の形が壊れていればfalse(): void
    {
        self::assertFalse($this->register(['id' => 'AQ', 'rawId' => 'AQ', 'type' => 'public-key', 'response' => []]));
    }

    // ---------------------------------------------------------------
    // ログイン
    // ---------------------------------------------------------------

    /**
     * @return array<string, array{0: string}>
     */
    public static function storedFormats(): array
    {
        return [
            'json_encode した形' => [self::STORED_LEGACY_JSON],
            'MySQL の JSON 型から読み出した形' => [self::STORED_MYSQL_JSON],
        ];
    }

    #[DataProvider('storedFormats')]
    public function test_ログイン_保存済みの資格情報で検証して成功する(string $stored): void
    {
        $this->db->addPasskeyRow(self::USER_ID, $stored);

        self::assertNull($this->login(WebauthnTestVectors::assertionCredential()), implode("\n", $this->logger->errors));
        self::assertSame([], $this->logger->errors);
    }

    public function test_ログイン_チャレンジはbase64でも受け付ける(): void
    {
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_LEGACY_JSON);
        $_SESSION['multi_factor_auth_userid'] = self::USER_ID;

        $result = Users_MultiFactorAuthentication_Helper::passkeyLoginVerifyKey(
            base64_encode(WebauthnTestVectors::challenge()),
            WebauthnTestVectors::assertionCredential(),
            self::USER_ID,
            self::USER_NAME
        );

        self::assertNull($result, implode("\n", $this->logger->errors));
    }

    public function test_ログイン_登録からログインまで通る(): void
    {
        $_SESSION['registration_userid'] = self::USER_ID;
        $source = $this->register(WebauthnTestVectors::registrationCredential());
        self::assertInstanceOf(CredentialRecord::class, $source, implode("\n", $this->logger->errors));
        $user = Users_Record_Model::getInstanceById(self::USER_ID, 'Users');
        self::assertInstanceOf(Users_Record_Model::class, $user);
        $user->passkeyRegisterUserCredential('my device', $source);
        unset($_SESSION['registration_userid']);

        self::assertNull($this->login(WebauthnTestVectors::assertionCredential(['signCount' => 1])), implode("\n", $this->logger->errors));
    }

    public function test_ログイン_ユーザー検証のフラグが無くても通る(): void
    {
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_LEGACY_JSON);

        $result = $this->login(WebauthnTestVectors::assertionCredential(['flags' => WebauthnTestVectors::FLAG_UP]));

        self::assertNull($result, implode("\n", $this->logger->errors));
    }

    public function test_ログイン_カウンターが保存済みより大きければ通る(): void
    {
        $this->db->addPasskeyRow(self::USER_ID, self::legacyJson(10));

        self::assertNull($this->login(WebauthnTestVectors::assertionCredential(['signCount' => 11])), implode("\n", $this->logger->errors));
    }

    public function test_ログイン_カウンターが保存済みと同じならfalse(): void
    {
        $this->db->addPasskeyRow(self::USER_ID, self::legacyJson(10));

        self::assertFalse($this->login(WebauthnTestVectors::assertionCredential(['signCount' => 10])));
    }

    public function test_ログイン_カウンターが保存済みより小さければfalse(): void
    {
        $this->db->addPasskeyRow(self::USER_ID, self::legacyJson(10));

        self::assertFalse($this->login(WebauthnTestVectors::assertionCredential(['signCount' => 3])));
    }

    public function test_ログイン_成功してもカウンターは保存しない(): void
    {
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_LEGACY_JSON);

        self::assertNull($this->login(WebauthnTestVectors::assertionCredential(['signCount' => 5])), implode("\n", $this->logger->errors));
        self::assertSame(self::STORED_LEGACY_JSON, $this->db->credentials[0]['passkey_credential']);
        // 同じカウンターでもう一度ログインできる（保存済みのカウンターが 0 のまま）
        self::assertNull($this->login(WebauthnTestVectors::assertionCredential(['signCount' => 5])), implode("\n", $this->logger->errors));
    }

    public function test_ログイン_localhostはhttpでも通る(): void
    {
        $_SERVER['SERVER_NAME'] = 'localhost';
        $_SERVER['HTTP_HOST'] = 'localhost';
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_LEGACY_JSON);

        $result = $this->login(WebauthnTestVectors::assertionCredential(['origin' => 'http://localhost', 'rpId' => 'localhost']));

        self::assertNull($result, implode("\n", $this->logger->errors));
    }

    public function test_ログイン_rpIdはSERVER_NAMEではなくリクエストのHostで決まる(): void
    {
        // 3.3.12 の PublicKeyCredentialRequestOptions は userVerification に null を渡すと rpId も null にする。
        // そのため SERVER_NAME を渡していても、rpId はリクエストの Host（HTTP_HOST）になる
        $_SERVER['SERVER_NAME'] = 'crm.example.com';
        $_SERVER['HTTP_HOST'] = 'login.example.org';
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_LEGACY_JSON);

        self::assertNull(
            $this->login(WebauthnTestVectors::assertionCredential(['origin' => 'https://login.example.org', 'rpId' => 'login.example.org'])),
            implode("\n", $this->logger->errors)
        );
        self::assertFalse($this->login(WebauthnTestVectors::assertionCredential()));
    }

    public function test_ログイン_Hostのポート番号はrpIdに含めない(): void
    {
        $_SERVER['HTTP_HOST'] = 'crm.example.com:8443';
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_LEGACY_JSON);

        self::assertNull(
            $this->login(WebauthnTestVectors::assertionCredential(['origin' => 'https://crm.example.com:8443'])),
            implode("\n", $this->logger->errors)
        );
    }

    /**
     * @return array<string, array{0: array<string, mixed>}>
     */
    public static function invalidAssertions(): array
    {
        return [
            '署名の後に authenticatorData を書き換えた' => [['tamperSignature' => true]],
            'clientDataJSON のチャレンジが違う' => [['challenge' => str_repeat('x', 32)]],
            'clientDataJSON の type が webauthn.create' => [['type' => 'webauthn.create']],
            'オリジンが別のホスト' => [['origin' => 'https://evil.example.net']],
            'オリジンが https でない' => [['origin' => 'http://crm.example.com']],
            'authenticatorData の rpId が違う' => [['rpId' => 'other.example.com']],
            'ユーザーの存在のフラグが無い' => [['flags' => WebauthnTestVectors::FLAG_UV]],
            '登録されていない資格情報 ID' => [['credentialId' => str_repeat("\x33", 16)]],
            'userHandle が別のユーザー' => [['userHandle' => '2']],
            'userHandle が無い' => [['userHandle' => null]],
        ];
    }

    /**
     * @param array<string, mixed> $options
     */
    #[DataProvider('invalidAssertions')]
    public function test_ログイン_不正な応答はfalse(array $options): void
    {
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_LEGACY_JSON);
        /** @phpstan-ignore argument.type (データプロバイダの値は assertionCredential() の引数の形) */
        $credential = WebauthnTestVectors::assertionCredential($options);

        self::assertFalse($this->login($credential));
    }

    public function test_ログイン_資格情報が登録されていなければfalse(): void
    {
        self::assertFalse($this->login(WebauthnTestVectors::assertionCredential()));
    }

    public function test_ログイン_ほかのユーザーの資格情報ではfalse(): void
    {
        // ログインしようとしているユーザー（1）とは別のユーザー（2）に登録された資格情報
        $this->db->addPasskeyRow(2, self::legacyJson(0, '2'));

        self::assertFalse($this->login(WebauthnTestVectors::assertionCredential(['userHandle' => '2'])));
    }

    public function test_ログイン_セッションのチャレンジと違えばfalse(): void
    {
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_LEGACY_JSON);
        $_SESSION['challenge'] = base64_encode(str_repeat('y', 32));

        self::assertFalse($this->login(WebauthnTestVectors::assertionCredential()));
    }

    public function test_ログイン_応答の形が壊れていればfalse(): void
    {
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_LEGACY_JSON);

        self::assertFalse($this->login(['id' => 'AQ', 'rawId' => 'AQ', 'type' => 'public-key', 'response' => ['clientDataJSON' => 'e30']]));
    }

    // ---------------------------------------------------------------

    /**
     * 画面と同じく、チャレンジは数値の配列で送る
     *
     * @param array<string, mixed> $credential
     */
    private function register(array $credential): mixed
    {
        return Users_MultiFactorAuthentication_Helper::passkeyRegisterVerifyKey(
            WebauthnTestVectors::challengeAsArray(WebauthnTestVectors::challenge()),
            $credential,
            self::USER_ID,
            self::USER_NAME
        );
    }

    /**
     * 画面と同じく、チャレンジはカンマ区切りの数値で送る。ログイン中のユーザーはセッションで決まる
     *
     * @param array<string, mixed> $credential
     */
    private function login(array $credential): mixed
    {
        $_SESSION['multi_factor_auth_userid'] = self::USER_ID;

        return Users_MultiFactorAuthentication_Helper::passkeyLoginVerifyKey(
            WebauthnTestVectors::challengeAsCommaString(WebauthnTestVectors::challenge()),
            $credential,
            self::USER_ID,
            self::USER_NAME
        );
    }
}
