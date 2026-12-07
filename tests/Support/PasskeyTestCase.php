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

namespace Tests\Support;

use PasskeyTestDatabase;
use PasskeyTestLogger;
use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * パスキー（WebAuthn）のテストの共通部分。
 *
 * 本物の Users_MultiFactorAuthentication_Helper・Users_PublicKeyCredentialSourceRepository_Model・
 * Users_Record_Model を読み込み、DB（$adb）と継承元（Vtiger_Record_Model）だけを
 * tests/Support/PasskeyTestStubs.php のスタブにする。継承元を差し替えるため、テストはプロセスを分けて実行する。
 */
abstract class PasskeyTestCase extends TestCase
{
    protected const USER_ID = 1;

    protected const USER_NAME = 'admin';

    protected const SERVER_NAME = 'crm.example.com';

    /**
     * 3.3.12 の PublicKeyCredentialSource::jsonSerialize() を json_encode した形。
     * 今のユーザーの DB（vtiger_user_credentials.passkey_credential）に入っている形式。
     */
    protected const STORED_LEGACY_JSON = '{"publicKeyCredentialId":"AQIDBAUGBwgJCgsMDQ4PEA","type":"public-key","transports":[],'
        . '"attestationType":"none","trustPath":{"type":"Webauthn\\\\TrustPath\\\\EmptyTrustPath"},'
        . '"aaguid":"00000000-0000-0000-0000-000000000000",'
        . '"credentialPublicKey":"pQECAyYgASFYIJAwpisPvX7KszxVExziJw2e1Imv8jkajLtujN8TEvueIlgg6yofvOuimDCWdzf0IclKPteH5N0jhxbKtHmYuQIJlhA",'
        . '"userHandle":"MQ","counter":0,"otherUI":null}';

    /**
     * 同じ資格情報を MySQL の JSON 型の列から読み出した形（キーの並びと空白を MySQL が整える）。
     */
    protected const STORED_MYSQL_JSON = '{"type": "public-key", "aaguid": "00000000-0000-0000-0000-000000000000", "counter": 0, '
        . '"otherUI": null, "trustPath": {"type": "Webauthn\\\\TrustPath\\\\EmptyTrustPath"}, "transports": [], "userHandle": "MQ", '
        . '"attestationType": "none", '
        . '"credentialPublicKey": "pQECAyYgASFYIJAwpisPvX7KszxVExziJw2e1Imv8jkajLtujN8TEvueIlgg6yofvOuimDCWdzf0IclKPteH5N0jhxbKtHmYuQIJlhA", '
        . '"publicKeyCredentialId": "AQIDBAUGBwgJCgsMDQ4PEA"}';

    protected PasskeyTestDatabase $db;

    protected PasskeyTestLogger $logger;

    protected function setUp(): void
    {
        parent::setUp();
        $root = dirname(__DIR__, 2);
        require_once $root . '/tests/Support/PasskeyTestStubs.php';
        require_once $root . '/modules/Users/models/Record.php';
        require_once $root . '/modules/Users/models/PublicKeyCredentialSourceRepository.php';
        require_once $root . '/modules/Users/helpers/MultiFactorAuthentication.php';

        $this->db = new PasskeyTestDatabase();
        $this->logger = new PasskeyTestLogger();
        $GLOBALS['adb'] = $this->db;
        $GLOBALS['log'] = $this->logger;

        $_SERVER['SERVER_NAME'] = self::SERVER_NAME;
        $_SERVER['HTTP_HOST'] = self::SERVER_NAME;
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SESSION = [
            'challenge' => WebauthnTestVectors::sessionChallenge(WebauthnTestVectors::challenge()),
        ];
    }

    /**
     * 保存した JSON の資格情報のうち、ログインの判定に使う値を取り出す。
     * ライブラリの版によって値の取り出し方（getter かプロパティか）が違うため、ここで吸収する。
     *
     * @return array{publicKeyCredentialId: string, credentialPublicKey: string, userHandle: string, counter: int, type: string, attestationType: string, aaguid: string}
     */
    protected static function sourceFields(object $source): array
    {
        $read = static function (string $name) use ($source): mixed {
            $getter = 'get' . ucfirst($name);
            if (method_exists($source, $getter)) {
                return $source->{$getter}();
            }
            if (property_exists($source, $name)) {
                return $source->{$name};
            }
            throw new RuntimeException($name . ' を取り出せません');
        };
        $string = static function (mixed $value): string {
            if (is_string($value)) {
                return $value;
            }
            if (is_object($value) && method_exists($value, 'toRfc4122')) {
                $value = $value->toRfc4122();
            } elseif (is_object($value) && method_exists($value, 'toString')) {
                $value = $value->toString();
            }

            return is_string($value) ? $value : '';
        };
        $counter = $read('counter');

        return [
            'publicKeyCredentialId' => $string($read('publicKeyCredentialId')),
            'credentialPublicKey' => $string($read('credentialPublicKey')),
            'userHandle' => $string($read('userHandle')),
            'counter' => is_int($counter) ? $counter : -1,
            'type' => $string($read('type')),
            'attestationType' => $string($read('attestationType')),
            'aaguid' => $string($read('aaguid')),
        ];
    }

    /**
     * 3.3.12 の保存形式の JSON で、counter と userHandle を変えたもの
     */
    protected static function legacyJson(int $counter = 0, string $userHandle = '1'): string
    {
        /** @var array<string, mixed> $data */
        $data = json_decode(self::STORED_LEGACY_JSON, true);
        $data['counter'] = $counter;
        $data['userHandle'] = WebauthnTestVectors::base64url($userHandle);

        return (string) json_encode($data);
    }
}
