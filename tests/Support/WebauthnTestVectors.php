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

use RuntimeException;

/**
 * パスキー（WebAuthn）のテスト用に、ブラウザが送ってくる登録応答・認証応答を組み立てる。
 *
 * 認証器の代わりに、固定の EC P-256 鍵で attestation: none の登録応答と、署名付きの認証応答を作る。
 * WebAuthn のライブラリには頼らず、仕様どおりのバイト列（authenticatorData・CBOR・clientDataJSON）を
 * ここで直接組み立てる。ライブラリの版を上げても、同じ入力で同じ結果になることを確かめるため。
 *
 * 送ってくる形は public/layouts/v7/resources/MultiFactorAuthentication.js に合わせる。
 * - 登録: id は base64url、rawId・clientDataJSON・attestationObject は通常の base64（btoa）
 * - 認証: PublicKeyCredential を JSON.stringify した形（toJSON。値はすべて base64url）
 */
final class WebauthnTestVectors
{
    /** テスト用の認証器の秘密鍵（EC P-256）。テスト専用で、どこにも使っていない。 */
    public const PRIVATE_KEY = <<<'PEM'
        -----BEGIN PRIVATE KEY-----
        MIGHAgEAMBMGByqGSM49AgEGCCqGSM49AwEHBG0wawIBAQQghmyjMz94DAD4orEV
        u87mcRtSJNDiGAMjcSF49OQSTYOhRANCAASQMKYrD71+yrM8VRMc4icNntSJr/I5
        Goy7bozfExL7nusqH7zropgwlnc39CHJSj7Xh+TdI4cWyrR5mLkCCZYQ
        -----END PRIVATE KEY-----
        PEM;

    /** 資格情報 ID（認証器が決める値。テストでは固定する） */
    public const CREDENTIAL_ID = "\x01\x02\x03\x04\x05\x06\x07\x08\x09\x0a\x0b\x0c\x0d\x0e\x0f\x10";

    public const FLAG_UP = 0x01;

    public const FLAG_UV = 0x04;

    public const FLAG_AT = 0x40;

    /** 固定の 32 バイトのチャレンジ */
    public static function challenge(): string
    {
        return implode('', array_map('chr', range(101, 132)));
    }

    /** ChallengePasskeyAjax がセッションに入れる形（通常の base64） */
    public static function sessionChallenge(string $challenge): string
    {
        return base64_encode($challenge);
    }

    /**
     * jQuery が Uint8Array を送ると PHP では数値の配列になる（登録時）
     *
     * @return list<string>
     */
    public static function challengeAsArray(string $challenge): array
    {
        return array_map(static fn (int $byte): string => (string) $byte, array_values(self::bytes($challenge)));
    }

    /** input の value に Uint8Array を入れるとカンマ区切りの数値になる（ログイン時） */
    public static function challengeAsCommaString(string $challenge): string
    {
        return implode(',', self::bytes($challenge));
    }

    public static function base64url(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /** COSE 形式の公開鍵（EC2 / ES256） */
    public static function cosePublicKey(): string
    {
        $key = openssl_pkey_get_private(self::PRIVATE_KEY);
        if ($key === false) {
            throw new RuntimeException('テスト用の鍵を読めません');
        }
        $details = openssl_pkey_get_details($key);
        if ($details === false || !isset($details['ec']) || !is_array($details['ec'])) {
            throw new RuntimeException('テスト用の鍵の公開鍵を取り出せません');
        }
        $x = $details['ec']['x'] ?? '';
        $y = $details['ec']['y'] ?? '';
        if (!is_string($x) || !is_string($y)) {
            throw new RuntimeException('テスト用の鍵の座標を取り出せません');
        }

        return self::cborMap([
            [1, 2],             // kty: EC2
            [3, -7],            // alg: ES256
            [-1, 1],            // crv: P-256
            [-2, self::cborBytes(str_pad($x, 32, "\0", STR_PAD_LEFT))],
            [-3, self::cborBytes(str_pad($y, 32, "\0", STR_PAD_LEFT))],
        ]);
    }

    /**
     * 登録応答（navigator.credentials.create() の結果を JS が組み立て直したもの）
     *
     * @param array{
     *     challenge?: string,
     *     origin?: string,
     *     rpId?: string,
     *     flags?: int,
     *     signCount?: int,
     *     type?: string,
     *     credentialId?: string,
     *     fmt?: string,
     * } $options
     * @return array{id: string, type: string, rawId: string, response: array{clientDataJSON: string, attestationObject: string}, clientExtensionResults: array<string, mixed>}
     */
    public static function registrationCredential(array $options = []): array
    {
        $credentialId = $options['credentialId'] ?? self::CREDENTIAL_ID;
        $clientDataJson = self::clientDataJson(
            $options['type'] ?? 'webauthn.create',
            $options['challenge'] ?? self::challenge(),
            $options['origin'] ?? 'https://crm.example.com'
        );
        $authData = hash('sha256', $options['rpId'] ?? 'crm.example.com', true)
            . chr($options['flags'] ?? (self::FLAG_UP | self::FLAG_AT))
            . pack('N', $options['signCount'] ?? 0)
            . str_repeat("\0", 16) // AAGUID（attestation: none なので 0）
            . pack('n', strlen($credentialId))
            . $credentialId
            . self::cosePublicKey();
        $attestationObject = self::cborMap([
            ['fmt', self::cborText($options['fmt'] ?? 'none')],
            ['attStmt', self::cborMap([])],
            ['authData', self::cborBytes($authData)],
        ]);

        return [
            'id' => self::base64url($credentialId),
            'type' => 'public-key',
            'rawId' => base64_encode($credentialId),
            'response' => [
                'clientDataJSON' => base64_encode($clientDataJson),
                'attestationObject' => base64_encode($attestationObject),
            ],
            'clientExtensionResults' => [],
        ];
    }

    /**
     * 認証応答（navigator.credentials.get() の結果を JSON.stringify したもの）
     *
     * @param array{
     *     challenge?: string,
     *     origin?: string,
     *     rpId?: string,
     *     flags?: int,
     *     signCount?: int,
     *     type?: string,
     *     credentialId?: string,
     *     userHandle?: string|null,
     *     tamperSignature?: bool,
     * } $options
     * @return array{id: string, rawId: string, type: string, authenticatorAttachment: string, response: array<string, string|null>, clientExtensionResults: array<string, mixed>}
     */
    public static function assertionCredential(array $options = []): array
    {
        $credentialId = $options['credentialId'] ?? self::CREDENTIAL_ID;
        $clientDataJson = self::clientDataJson(
            $options['type'] ?? 'webauthn.get',
            $options['challenge'] ?? self::challenge(),
            $options['origin'] ?? 'https://crm.example.com'
        );
        $authData = hash('sha256', $options['rpId'] ?? 'crm.example.com', true)
            . chr($options['flags'] ?? (self::FLAG_UP | self::FLAG_UV))
            . pack('N', $options['signCount'] ?? 0);
        $signature = '';
        if (!openssl_sign($authData . hash('sha256', $clientDataJson, true), $signature, self::PRIVATE_KEY, OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('テスト用の署名を作れません');
        }
        if ($options['tamperSignature'] ?? false) {
            // 署名した後の authenticatorData を書き換える（カウンターの最後のバイト）
            $authData[strlen($authData) - 1] = chr(ord($authData[strlen($authData) - 1]) ^ 0x01);
        }

        $response = [
            'clientDataJSON' => self::base64url($clientDataJson),
            'authenticatorData' => self::base64url($authData),
            'signature' => self::base64url($signature),
        ];
        $userHandle = array_key_exists('userHandle', $options) ? $options['userHandle'] : '1';
        if ($userHandle !== null) {
            $response['userHandle'] = self::base64url($userHandle);
        }

        return [
            'id' => self::base64url($credentialId),
            'rawId' => self::base64url($credentialId),
            'type' => 'public-key',
            'authenticatorAttachment' => 'platform',
            'response' => $response,
            'clientExtensionResults' => [],
        ];
    }

    private static function clientDataJson(string $type, string $challenge, string $origin): string
    {
        return (string) json_encode([
            'type' => $type,
            'challenge' => self::base64url($challenge),
            'origin' => $origin,
            'crossOrigin' => false,
        ], JSON_UNESCAPED_SLASHES);
    }

    /**
     * @return array<int, int>
     */
    private static function bytes(string $data): array
    {
        $unpacked = unpack('C*', $data);

        return $unpacked === false ? [] : $unpacked;
    }

    // ---- CBOR（必要な型だけ） -----------------------------------------------

    private static function cborHead(int $major, int $length): string
    {
        $major <<= 5;
        if ($length < 24) {
            return chr($major | $length);
        }
        if ($length < 0x100) {
            return chr($major | 24) . chr($length);
        }
        if ($length < 0x10000) {
            return chr($major | 25) . pack('n', $length);
        }

        return chr($major | 26) . pack('N', $length);
    }

    private static function cborInt(int $value): string
    {
        return $value >= 0 ? self::cborHead(0, $value) : self::cborHead(1, -1 - $value);
    }

    private static function cborBytes(string $value): string
    {
        return self::cborHead(2, strlen($value)) . $value;
    }

    private static function cborText(string $value): string
    {
        return self::cborHead(3, strlen($value)) . $value;
    }

    /**
     * @param list<array{0: int|string, 1: int|string}> $pairs キーと値。値が文字列なら CBOR に変換済みのもの
     */
    private static function cborMap(array $pairs): string
    {
        $encoded = self::cborHead(5, count($pairs));
        foreach ($pairs as [$key, $value]) {
            $encoded .= is_int($key) ? self::cborInt($key) : self::cborText($key);
            $encoded .= is_int($value) ? self::cborInt($value) : $value;
        }

        return $encoded;
    }
}
