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

namespace Tests\Integration\Modules\Users;

use PearDatabase;
use PHPUnit\Framework\TestCase;
use Tests\Support\WebauthnTestVectors;
use Users_MultiFactorAuthentication_Helper;
use Users_PublicKeyCredentialSourceRepository_Model;
use Users_Record_Model;
use Webauthn\CredentialRecord;

/**
 * パスキーの資格情報を vtiger_user_credentials（passkey_credential は MySQL の JSON 型）に保存し、
 * 読み出してログインに使えること。
 *
 * MySQL の JSON 型はキーの並びと空白を整えて返すため、保存した文字列そのままでは戻ってこない。
 * 本物の DB を通しても、登録した資格情報でログインできることを確かめる。
 * 期待値は web-auth/webauthn-lib 3.3.12 の動作で決めた。
 */
final class PasskeyCredentialStorageTest extends TestCase
{
    private const USER_ID = 1;

    private const DEVICE_PREFIX = 'PASSKEYTEST_';

    /** 3.3.12 の PublicKeyCredentialSource を json_encode した形（今のユーザーの DB に入っている形式） */
    private const STORED_LEGACY_JSON = '{"publicKeyCredentialId":"AQIDBAUGBwgJCgsMDQ4PEA","type":"public-key","transports":[],'
        . '"attestationType":"none","trustPath":{"type":"Webauthn\\\\TrustPath\\\\EmptyTrustPath"},'
        . '"aaguid":"00000000-0000-0000-0000-000000000000",'
        . '"credentialPublicKey":"pQECAyYgASFYIJAwpisPvX7KszxVExziJw2e1Imv8jkajLtujN8TEvueIlgg6yofvOuimDCWdzf0IclKPteH5N0jhxbKtHmYuQIJlhA",'
        . '"userHandle":"MQ","counter":0,"otherUI":null}';

    private PearDatabase $db;

    /** @var array<string, mixed> */
    private array $savedSession = [];

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        try {
            $db = PearDatabase::getInstance();
            $result = $db->pquery('SELECT DATABASE() AS dbname', []);
            $connected = ($result !== false && $db->num_rows($result) === 1)
                ? (string) $db->query_result($result, 0, 'dbname')
                : '';
        } catch (\Throwable $e) {
            $connected = '';
        }
        if ($connected === '') {
            self::markTestSkipped('テスト用DBに接続できないため飛ばします（tests/README.md のテスト用DBを参照）');
        }

        // tests/bootstrap.php が外したオートロードを戻す（DocumentsTestCase と同じ）
        if (class_exists('Vtiger_Loader', false)) {
            spl_autoload_register(['Vtiger_Loader', 'autoLoad']);
        }
        $root = dirname(__DIR__, 4);
        vimport('includes.runtime.Globals');
        vimport('includes.runtime.LanguageHandler');
        vimport('includes.runtime.BaseModel');
        vimport('includes.runtime.Controller');
        vimport('includes.http.Request');
        vimport('includes.http.Response');
        require_once $root . '/modules/Users/Users.php';
        require_once $root . '/modules/Users/models/Record.php';
        require_once $root . '/modules/Users/models/PublicKeyCredentialSourceRepository.php';
        require_once $root . '/modules/Users/helpers/MultiFactorAuthentication.php';

        // 最初の Users_Record_Model::getInstanceById() は VTCacheUtils::lookupFieldInfo_Module() で
        // 未定義の変数の警告を出す（項目情報のキャッシュが空のとき。パスキーとは関係のない既存の動作）。
        // 警告で失敗にならないよう、ここで一度読んでキャッシュを作っておく
        set_error_handler(static fn (): bool => true, E_WARNING);
        try {
            Users_Record_Model::getInstanceById(self::USER_ID, 'Users');
        } finally {
            restore_error_handler();
        }
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->db = PearDatabase::getInstance();
        $this->savedSession = $_SESSION ?? [];
        $this->cleanCredentials();

        $_SERVER['SERVER_NAME'] = 'crm.example.com';
        $_SERVER['HTTP_HOST'] = 'crm.example.com';
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SESSION = ['challenge' => WebauthnTestVectors::sessionChallenge(WebauthnTestVectors::challenge())];
    }

    protected function tearDown(): void
    {
        $this->cleanCredentials();
        $_SESSION = $this->savedSession;
        parent::tearDown();
    }

    public function test_登録した資格情報をDBに保存し_読み出してログインできる(): void
    {
        $source = Users_MultiFactorAuthentication_Helper::passkeyRegisterVerifyKey(
            WebauthnTestVectors::challengeAsArray(WebauthnTestVectors::challenge()),
            WebauthnTestVectors::registrationCredential(),
            self::USER_ID,
            'admin'
        );
        self::assertInstanceOf(CredentialRecord::class, $source);
        $user = Users_Record_Model::getInstanceById(self::USER_ID, 'Users');
        self::assertInstanceOf(Users_Record_Model::class, $user);
        $user->passkeyRegisterUserCredential(self::DEVICE_PREFIX . 'registered', $source);

        $stored = $this->storedCredential(self::DEVICE_PREFIX . 'registered');
        self::assertEquals(json_decode(self::STORED_LEGACY_JSON, true), json_decode($stored, true));

        $_SESSION['multi_factor_auth_userid'] = self::USER_ID;
        $found = (new Users_PublicKeyCredentialSourceRepository_Model())->findOneByCredentialId(WebauthnTestVectors::CREDENTIAL_ID);
        self::assertNotNull($found);

        self::assertNull(Users_MultiFactorAuthentication_Helper::passkeyLoginVerifyKey(
            WebauthnTestVectors::challengeAsCommaString(WebauthnTestVectors::challenge()),
            WebauthnTestVectors::assertionCredential(['signCount' => 1]),
            self::USER_ID,
            'admin'
        ));
    }

    public function test_今の形式で保存済みの資格情報でログインできる(): void
    {
        $this->db->pquery(
            'INSERT INTO `vtiger_user_credentials` (`userid`, `type`, `device_name`, `passkey_credential`) VALUES (?, ?, ?, ?)',
            [self::USER_ID, 'passkey', self::DEVICE_PREFIX . 'legacy', self::STORED_LEGACY_JSON]
        );
        $_SESSION['multi_factor_auth_userid'] = self::USER_ID;

        self::assertNull(Users_MultiFactorAuthentication_Helper::passkeyLoginVerifyKey(
            WebauthnTestVectors::challengeAsCommaString(WebauthnTestVectors::challenge()),
            WebauthnTestVectors::assertionCredential(),
            self::USER_ID,
            'admin'
        ));
        self::assertFalse(Users_MultiFactorAuthentication_Helper::passkeyLoginVerifyKey(
            WebauthnTestVectors::challengeAsCommaString(WebauthnTestVectors::challenge()),
            WebauthnTestVectors::assertionCredential(['tamperSignature' => true]),
            self::USER_ID,
            'admin'
        ));
    }

    private function storedCredential(string $deviceName): string
    {
        $result = $this->db->pquery(
            'SELECT `passkey_credential` FROM `vtiger_user_credentials` WHERE `userid` = ? AND `device_name` = ?',
            [self::USER_ID, $deviceName]
        );
        self::assertSame(1, $this->db->num_rows($result));
        $value = $this->db->query_result_rowdata($result, 0)['passkey_credential'] ?? null;
        self::assertIsString($value);

        return html_entity_decode($value, ENT_QUOTES, 'UTF-8');
    }

    private function cleanCredentials(): void
    {
        $this->db->pquery(
            'DELETE FROM `vtiger_user_credentials` WHERE `device_name` LIKE ?',
            [self::DEVICE_PREFIX . '%']
        );
    }
}
