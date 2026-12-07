<?php
use Cose\Algorithm\Manager;
use Cose\Algorithm\Signature\ECDSA;
use Cose\Algorithm\Signature\RSA;
use Webauthn\PublicKeyCredential;
use Webauthn\PublicKeyCredentialCreationOptions;
use Webauthn\PublicKeyCredentialParameters;
use Webauthn\AuthenticatorSelectionCriteria;
use Webauthn\AuthenticatorAttestationResponseValidator;
use Webauthn\AuthenticatorAttestationResponse;
use Webauthn\AuthenticatorAssertionResponse;
use Webauthn\CeremonyStep\CeremonyStepManagerFactory;
use Webauthn\CredentialRecord;
use Webauthn\Denormalizer\WebauthnSerializerFactory;
use Webauthn\PublicKeyCredentialRequestOptions;
use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7Server\ServerRequestCreator;
use Webauthn\AttestationStatement\AttestationStatementSupportManager;
use Webauthn\AttestationStatement\NoneAttestationStatementSupport;
use Webauthn\AuthenticatorAssertionResponseValidator;
use Webauthn\PublicKeyCredentialUserEntity;
use Webauthn\PublicKeyCredentialRpEntity;
use Webauthn\PublicKeyCredentialDescriptor;

use PragmaRX\Google2FA\Google2FA;

class Users_MultiFactorAuthentication_Helper {
    // ここのCompany name or identifierを変更すると、google authenticatorの登録名が変わります。
    // 変更しない場合は、'F-RevoCRM:「ユーザー名」
    /**
     * @param bool|string|null $totp_secret
     * @param string $username
     * @return string
     */
    public static function getQRcodeUrl($username, $totp_secret) {
        $google2fa = new Google2FA;
        // 秘密鍵を生成できなかった（false・null）ときは、URL に連結したときと同じく空とする
        return $google2fa->getQRCodeUrl(
                'F-RevoCRM', // Company name or identifier
                $username,                   // User's email or username
                is_string($totp_secret) ? $totp_secret : ''
            );
    }

    /**
     * @param string $type 'totp' のときだけ生成する
     * @return string|false|null 生成した秘密鍵。生成に失敗したら false、'totp' 以外は null
     */
    public static function getSecret($type){
        try {
            if( $type == "totp" )
            {
                $google2fa = new Google2FA;
                // google2fa 9 から既定の長さが 32 文字になったため、以前と同じ 16 文字を指定する
                $totp_secret = $google2fa->generateSecretKey(16);
                return $totp_secret;
            } 
        } catch(Exception $e) {
            global $log;
            $errMsg = "User credential error: "
                        .$e->getMessage().":".$e->getTraceAsString();
            $log->error($errMsg);
            return false;
        }
        return null;
    }

    /**
     * @param string|false $totp_secret 登録が無ければ false（Users_Record_Model::getTotpSecret()）
     * @param string $totp_code
     * @return bool|int
     */
    public static function totpVerifyKey($totp_secret, $totp_code)
    {
        $google2fa = new Google2FA;
        try {
            // 登録が無い（false）ときは、文字列にしたときと同じく空の秘密鍵として扱う
            return $google2fa->verifyKey(is_string($totp_secret) ? $totp_secret : '', $totp_code);
        } catch (Exception $e) {
            global $log;
            $errMsg = "TOTP verification error: "
                        .$e->getMessage().":".$e->getTraceAsString();
            $log->error($errMsg);
            return false;
        }
    }

    // セッションチャンレンジが成功するかどうか比較するメソッド
    /**
     * @param mixed $challenge リクエストの challenge（Base64 文字列・カンマ区切りの数値・数値の配列のいずれか。decodeChallenge() で型を確かめる）
     * @return bool
     */
    public static function challengeCompare($challenge) {
        global $log;
        $session_challenge = $_SESSION['challenge'] ?? '';
        $decoded_challenge = self::decodeChallenge($challenge);
        $decoded_session_challenge = self::decodeChallenge($session_challenge);
        if (!$decoded_challenge || !$decoded_session_challenge) {
            $log->error("Challenge decode failed");
            return false;
        }

        // チャレンジトークンの検証
        if ($decoded_challenge !== $decoded_session_challenge) {
            $log->error("Challenge mismatch");
            return false;
        }
        return true;
    }

    /**
     * @param mixed $challenge リクエストの challenge（decodeChallenge() で型を確かめる）
     * @param array<string, mixed> $credential ブラウザから受け取った認証情報（JSON にして読み込む）
     * @param int|string $userid
     * @param string $username
     * @return bool|null 検証に失敗したら false。成功したら null（呼び出し元は === false だけを見る）
     */
    public static function passkeyLoginVerifyKey($challenge, $credential, $userid, $username) {
        global $log, $adb;
        $sessionChallengeResult = self::challengeCompare($challenge);
        $userRecordModel = Users_Record_Model::getInstanceById($userid, 'Users');
        if( !$sessionChallengeResult ) {
            global $log;
            $log->error("Session challenge mismatch");
            return false;
        }

        try {
            $attestationStatementSupportManager = AttestationStatementSupportManager::create([
                new NoneAttestationStatementSupport(),
            ]);
            $publicKeyCredential = self::loadPublicKeyCredential($credential, $attestationStatementSupportManager);

            $authenticatorAssertionResponse = $publicKeyCredential->response;
            if (!$authenticatorAssertionResponse instanceof AuthenticatorAssertionResponse) {
                $log->error("Invalid credential response type");
                return false;
            }

            $publicKeyCredentialSourceRepository = new Users_PublicKeyCredentialSourceRepository_Model();
            $userEntity = PublicKeyCredentialUserEntity::create(
                (string) $username,
                (string) $userid,
                (string) $username
            );

            // ユーザーの資格情報を allowCredentials にする
            $allowCredentialDescriptors = self::credentialDescriptors(
                $publicKeyCredentialSourceRepository->findAllForUserEntity($userEntity)
            );

            $authenticatorAssertionResponseValidator = AuthenticatorAssertionResponseValidator::create(
                self::createCeremonyStepManagerFactory($attestationStatementSupportManager)->requestCeremony()
            );

            // rpId は渡さず、リクエストの Host で決める。
            // 3.3.12 では rpId に SERVER_NAME を渡していたが、userVerification に null を渡すと rpId も null になり、
            // リクエストの Host が使われていた。同じ動作にするため
            $publicKeyCredentialRequestOptions = PublicKeyCredentialRequestOptions::create(
                (string) self::decodeChallenge($challenge),
                null,
                $allowCredentialDescriptors,
                null,
                60000
            );

            $publicKeyCredentialSource = $publicKeyCredentialSourceRepository->findOneByCredentialId($publicKeyCredential->rawId);
            if ($publicKeyCredentialSource === null) {
                $log->error("User credential error: The credential ID is invalid.");
                return false;
            }

            $authenticatorAssertionResponseValidator->check(
                $publicKeyCredentialSource,
                $authenticatorAssertionResponse,
                $publicKeyCredentialRequestOptions,
                self::requestHost(),
                null
            );
        } catch (Throwable $e) {
            $errMsg = "User credential error: "
                        .$e->getMessage().":".$e->getTraceAsString();
            $log->error($errMsg);
            return false; // 検証失敗
        }
        return null;
    }

    /**
     * @param mixed $challenge リクエストの challenge（decodeChallenge() で型を確かめる）
     * @param array<string, mixed> $credential ブラウザから受け取った認証情報（JSON にして読み込む）
     * @param int|string $userid
     * @param string $username
     * @return PublicKeyCredentialSource|false 検証に失敗したら false
     */
    public static function passkeyRegisterVerifyKey($challenge,$credential,$userid,$username) {
        global $log;
        $sessionChallengeResult = self::challengeCompare($challenge);

        if( !$sessionChallengeResult ) {
            global $log;
            $log->error("Session challenge mismatch");
            return false;
        }

        try {
            // The manager will receive data to load and select the appropriate
            $attestationStatementSupportManager = AttestationStatementSupportManager::create([
                new NoneAttestationStatementSupport(),
            ]);
            $publicKeyCredential = self::loadPublicKeyCredential($credential, $attestationStatementSupportManager);

            $authenticatorAttestationResponse = $publicKeyCredential->response;
            if (!$authenticatorAttestationResponse instanceof AuthenticatorAttestationResponse) {
                $log->error("Invalid credential response type");
                return false;
            }

            $publicKeyCredentialSourceRepository = new Users_PublicKeyCredentialSourceRepository_Model();
            $userEntity = PublicKeyCredentialUserEntity::create(
                (string) $username,
                (string) $userid,
                (string) $username
            );

            $serverName = $_SERVER['SERVER_NAME'] ?? null;
            $relyingrpEntityParty = PublicKeyCredentialRpEntity::create(
                'F-RevoCRM', // The application name
                is_string($serverName) ? $serverName : null
            );
            $pubKeyCredParams =
            [
                PublicKeyCredentialParameters::create("public-key", -7), // ES256
                PublicKeyCredentialParameters::create("public-key", -8), // EdDSA
                PublicKeyCredentialParameters::create("public-key", -257), // RS256
            ];
            $excludeCredentialDescriptors = self::credentialDescriptors(
                $publicKeyCredentialSourceRepository->findAllForUserEntity($userEntity)
            );
            // 3.3.12 のときは引数の位置がずれていて（2 番目に USER_VERIFICATION_REQUIREMENT_REQUIRED、
            // 3 番目に RESIDENT_KEY_REQUIREMENT_DISCOURAGED を渡していた）、requireResidentKey が true、
            // userVerification が discouraged になっていた。登録の検証が同じ結果になるよう、その値をそのまま指定する
            // （userVerification が required でないため、ユーザー検証のフラグが無い応答も通る）
            $authenticatorSelection = AuthenticatorSelectionCriteria::create(
                AuthenticatorSelectionCriteria::AUTHENTICATOR_ATTACHMENT_PLATFORM,
                AuthenticatorSelectionCriteria::USER_VERIFICATION_REQUIREMENT_DISCOURAGED,
                AuthenticatorSelectionCriteria::RESIDENT_KEY_REQUIREMENT_REQUIRED
            );

            $publicKeyCredentialCreationOptions = PublicKeyCredentialCreationOptions::create(
                $relyingrpEntityParty,
                $userEntity,
                // challengeCompare() で復号できることを確かめ済み（false にはならない）
                (string) self::decodeChallenge($challenge),
                $pubKeyCredParams,
                $authenticatorSelection,
                PublicKeyCredentialCreationOptions::ATTESTATION_CONVEYANCE_PREFERENCE_NONE,
                $excludeCredentialDescriptors,
                60000
            );

            $authenticatorAttestationResponseValidator = AuthenticatorAttestationResponseValidator::create(
                self::createCeremonyStepManagerFactory($attestationStatementSupportManager)->creationCeremony()
            );

            $publicKeyCredentialSource = $authenticatorAttestationResponseValidator->check(
                $authenticatorAttestationResponse,
                $publicKeyCredentialCreationOptions,
                self::requestHost()
            );

            // 登録済みの資格情報 ID は登録しない（3.3.12 では検証の中で確かめていた）
            if ($publicKeyCredentialSourceRepository->findOneByCredentialId($publicKeyCredentialSource->publicKeyCredentialId) !== null) {
                $log->error("User credential error: The credential ID already exists.");
                return false;
            }

            return $publicKeyCredentialSource; // 検証成功
        } catch (Throwable $e) {
            global $log;
            $errMsg = "User credential error: "
                        .$e->getMessage().":".$e->getTraceAsString();
            $log->error($errMsg);
            return false; // 検証失敗
        }
    }

    /**
     * ブラウザから受け取った資格情報（配列）を読み込む
     *
     * 登録の画面は rawId・clientDataJSON・attestationObject を通常の base64（btoa）で送ってくる。
     * 新しいライブラリは clientDataJSON などを base64url（パディングなし）でしか受け付けないため、
     * 3.3.12 と同じく両方を受け付けるよう、base64url にそろえてから読み込む。
     *
     * @param mixed $credential
     */
    private static function loadPublicKeyCredential($credential, AttestationStatementSupportManager $attestationStatementSupportManager): PublicKeyCredential
    {
        if (!is_array($credential)) {
            throw new InvalidArgumentException('Invalid credential');
        }
        $normalized = $credential;
        foreach (['id', 'rawId'] as $key) {
            if (isset($credential[$key]) && is_string($credential[$key])) {
                $normalized[$key] = self::toBase64Url($credential[$key]);
            }
        }
        if (isset($credential['response']) && is_array($credential['response'])) {
            $response = $credential['response'];
            foreach (['clientDataJSON', 'attestationObject', 'authenticatorData', 'signature', 'userHandle'] as $key) {
                if (isset($response[$key]) && is_string($response[$key])) {
                    $response[$key] = self::toBase64Url($response[$key]);
                }
            }
            $normalized['response'] = $response;
        }

        $serializer = (new WebauthnSerializerFactory($attestationStatementSupportManager))->create();

        return $serializer->deserialize(
            json_encode($normalized, JSON_THROW_ON_ERROR),
            PublicKeyCredential::class,
            'json'
        );
    }

    private static function toBase64Url(string $value): string
    {
        return rtrim(strtr($value, '+/', '-_'), '=');
    }

    /**
     * @param CredentialRecord[] $credentialRecords
     * @return PublicKeyCredentialDescriptor[]
     */
    private static function credentialDescriptors(array $credentialRecords): array
    {
        $descriptors = [];
        foreach ($credentialRecords as $credentialRecord) {
            $descriptors[] = PublicKeyCredentialDescriptor::create(
                'public-key',
                $credentialRecord->publicKeyCredentialId
            );
        }

        return $descriptors;
    }

    /**
     * 検証の手順。3.3.12 のときと同じく、attestation は none だけ、署名は ES256・RS256、
     * http を許すのは localhost だけにする
     */
    private static function createCeremonyStepManagerFactory(AttestationStatementSupportManager $attestationStatementSupportManager): CeremonyStepManagerFactory
    {
        $factory = new CeremonyStepManagerFactory();
        $factory->setAttestationStatementSupportManager($attestationStatementSupportManager);
        $factory->setAlgorithmManager(Manager::create()->add(ECDSA\ES256::create(), RSA\RS256::create()));
        $factory->setSecuredRelyingPartyId(['localhost']);

        return $factory;
    }

    /**
     * リクエストのホスト名（3.3.12 のときに検証へ渡していた ServerRequest と同じく、Host ヘッダから決める）
     */
    private static function requestHost(): string
    {
        $psr17Factory = new Psr17Factory();
        $creator = new ServerRequestCreator(
            $psr17Factory, // ServerRequestFactory
            $psr17Factory, // UriFactory
            $psr17Factory, // UploadedFileFactory
            $psr17Factory  // StreamFactory
        );

        return $creator->fromGlobals()->getUri()->getHost();
    }

    /**
     * @param mixed $challenge Base64 文字列・カンマ区切りの数値・数値の配列のいずれか（型はこの中で確かめる）
     * @return string|false
     */
    private static function decodeChallenge($challenge) {
        try {
            if (empty($challenge)) {
                return false;
            }

            if (is_string($challenge)) {
                // カンマ区切りの数値文字列の場合
                if (strpos($challenge, ',') !== false) {
                    $numbers = explode(',', $challenge);
                    $binaryData = '';
                    foreach ($numbers as $num) {
                        $binaryData .= chr(intval(trim($num)));
                    }
                    return $binaryData;
                } else {
                    // Base64文字列の場合
                    return base64_decode($challenge);
                }
            } elseif (is_array($challenge)) {
                // 配列の場合（数値の配列）
                $binaryData = '';
                foreach ($challenge as $num) {
                    /** @var int|string $num リクエストの challenge の各要素（数値） */
                    $binaryData .= chr(intval($num));
                }
                return $binaryData;
            } else {
                // その他の型の場合
                global $log;
                $log->error("Invalid challenge type: " . gettype($challenge));
                return false;
            }
        } catch (Exception $e) {
            global $log;
            $log->error("Challenge decode error: " . $e->getMessage());
            return false;
        }
    }

    // $type: totp or passkey
    /**
     * @param int|string $userid
     * @param string $username
     * @param string $type 'totp' または 'passkey'
     * @return void
     */
    public static function LoginProcess($userid, $username, $type){
        unset($_SESSION['force_2fa_registration']);
        unset($_SESSION['registration_userid']);

        session_regenerate_id(true); // to overcome session id reuse.

        Vtiger_Session::set('AUTHUSERID', $userid);

        // For Backward compatability
        // TODO Remove when switch-to-old look is not needed
        $_SESSION['authenticated_user_id'] = $userid;
        $_SESSION['app_unique_key'] = vglobal('application_unique_key');
        $_SESSION['authenticated_user_language'] = vglobal('default_language');

        //Enabled session variable for KCFINDER 
        // 拡張子の一覧を先に作る（順序を入れ替えただけで、作る値は同じ）
        /** @var list<string> $uploadBadExt config.inc.php の $upload_badext */
        $uploadBadExt = vglobal('upload_badext');
        $deniedExts = implode(" ", $uploadBadExt);
        $_SESSION['KCFINDER'] = array(); 
        $_SESSION['KCFINDER']['disabled'] = false; 
        $_SESSION['KCFINDER']['uploadURL'] = "test/upload"; 
        $_SESSION['KCFINDER']['uploadDir'] = "../test/upload";
        $_SESSION['KCFINDER']['deniedExts'] = $deniedExts;
        // End

        //Track the login History
        $loginType = $type == 'totp' ? 'mfa_totp' : 'mfa_passkey';
        $moduleModel = Users_Module_Model::getInstance('Users');
        $moduleModel->saveLoginHistory($username, false, $loginType);
        //End
                    
        header ('Location: index.php?module=Users&parent=Settings&view=SystemSetup');
        exit();
    }
}
