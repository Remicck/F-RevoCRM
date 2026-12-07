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

namespace Tests\Unit\Users\Models;

use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Tests\Support\PasskeyTestCase;
use Tests\Support\WebauthnTestVectors;
use Users_PublicKeyCredentialSourceRepository_Model;
use Webauthn\PublicKeyCredentialUserEntity;

require_once dirname(__DIR__, 4) . '/tests/Support/PasskeyTestCase.php';

/**
 * 保存済みのパスキーの資格情報を読む Users_PublicKeyCredentialSourceRepository_Model。
 *
 * 読み出す対象のユーザーはセッション（registration_userid、なければ multi_factor_auth_userid）で決まり、
 * vtiger_user_credentials.passkey_credential の JSON から PublicKeyCredentialSource を作る。
 * 期待値は web-auth/webauthn-lib 3.3.12 の動作で決めた。
 */
#[RunTestsInSeparateProcesses]
final class PublicKeyCredentialSourceRepositoryTest extends PasskeyTestCase
{
    private const OTHER_ID = "\x22\x22\x22\x22\x22\x22\x22\x22\x22\x22\x22\x22\x22\x22\x22\x22";

    public function test_資格情報IDで保存済みの資格情報を読み出す(): void
    {
        $_SESSION['multi_factor_auth_userid'] = self::USER_ID;
        $this->db->addPasskeyRow(self::USER_ID, self::legacyJson(42));

        $source = (new Users_PublicKeyCredentialSourceRepository_Model())->findOneByCredentialId(WebauthnTestVectors::CREDENTIAL_ID);

        self::assertNotNull($source);
        self::assertSame([
            'publicKeyCredentialId' => WebauthnTestVectors::CREDENTIAL_ID,
            'credentialPublicKey' => WebauthnTestVectors::cosePublicKey(),
            'userHandle' => '1',
            'counter' => 42,
            'type' => 'public-key',
            'attestationType' => 'none',
            'aaguid' => '00000000-0000-0000-0000-000000000000',
        ], self::sourceFields($source));
    }

    public function test_MySQLのJSON型から読み出した形でも読める(): void
    {
        $_SESSION['multi_factor_auth_userid'] = self::USER_ID;
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_MYSQL_JSON);

        $source = (new Users_PublicKeyCredentialSourceRepository_Model())->findOneByCredentialId(WebauthnTestVectors::CREDENTIAL_ID);

        self::assertNotNull($source);
        self::assertSame(WebauthnTestVectors::cosePublicKey(), self::sourceFields($source)['credentialPublicKey']);
    }

    public function test_登録されていない資格情報IDはnull(): void
    {
        $_SESSION['multi_factor_auth_userid'] = self::USER_ID;
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_LEGACY_JSON);

        self::assertNull((new Users_PublicKeyCredentialSourceRepository_Model())->findOneByCredentialId(self::OTHER_ID));
    }

    public function test_セッションにユーザーが無ければ何も読まない(): void
    {
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_LEGACY_JSON);
        $repository = new Users_PublicKeyCredentialSourceRepository_Model();

        self::assertNull($repository->findOneByCredentialId(WebauthnTestVectors::CREDENTIAL_ID));
        self::assertSame([], $repository->findAllForUserEntity(self::userEntity('1')));
    }

    public function test_登録中のユーザーをログイン中のユーザーより先に見る(): void
    {
        $_SESSION['registration_userid'] = 2;
        $_SESSION['multi_factor_auth_userid'] = self::USER_ID;
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_LEGACY_JSON);

        self::assertNull((new Users_PublicKeyCredentialSourceRepository_Model())->findOneByCredentialId(WebauthnTestVectors::CREDENTIAL_ID));
    }

    public function test_ユーザーの資格情報の一覧はuserHandleが一致するものだけ(): void
    {
        $_SESSION['multi_factor_auth_userid'] = self::USER_ID;
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_LEGACY_JSON);
        $other = json_decode(self::legacyJson(3), true);
        self::assertIsArray($other);
        $other['publicKeyCredentialId'] = WebauthnTestVectors::base64url(self::OTHER_ID);
        $this->db->addPasskeyRow(self::USER_ID, (string) json_encode($other));
        $this->db->addPasskeyRow(self::USER_ID, self::legacyJson(0, '2'));

        $sources = (new Users_PublicKeyCredentialSourceRepository_Model())->findAllForUserEntity(self::userEntity('1'));

        self::assertSame(
            [[WebauthnTestVectors::CREDENTIAL_ID, 0], [self::OTHER_ID, 3]],
            array_map(static function (object $source): array {
                $fields = self::sourceFields($source);

                return [$fields['publicKeyCredentialId'], $fields['counter']];
            }, $sources)
        );
    }

    public function test_読めないJSONは飛ばしてエラーを記録する(): void
    {
        $_SESSION['multi_factor_auth_userid'] = self::USER_ID;
        $this->db->addPasskeyRow(self::USER_ID, 'not json');
        $this->db->addPasskeyRow(self::USER_ID, '{"publicKeyCredentialId":"AQIDBAUGBwgJCgsMDQ4PEA"}');
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_LEGACY_JSON);

        $sources = (new Users_PublicKeyCredentialSourceRepository_Model())->findAllForUserEntity(self::userEntity('1'));

        self::assertCount(1, $sources);
        self::assertCount(2, $this->logger->errors);
        self::assertStringStartsWith('Invalid JSON data in credential: ', $this->logger->errors[0]);
        self::assertStringStartsWith('Error creating credential source: ', $this->logger->errors[1]);
    }

    public function test_保存は何もしない(): void
    {
        $_SESSION['multi_factor_auth_userid'] = self::USER_ID;
        $this->db->addPasskeyRow(self::USER_ID, self::STORED_LEGACY_JSON);
        $repository = new Users_PublicKeyCredentialSourceRepository_Model();
        $source = $repository->findOneByCredentialId(WebauthnTestVectors::CREDENTIAL_ID);
        self::assertNotNull($source);

        $repository->saveCredentialSource($source);

        self::assertCount(1, $this->db->credentials);
        self::assertSame(self::STORED_LEGACY_JSON, $this->db->credentials[0]['passkey_credential']);
    }

    private static function userEntity(string $id): PublicKeyCredentialUserEntity
    {
        return new PublicKeyCredentialUserEntity(self::USER_NAME, $id, self::USER_NAME);
    }
}
