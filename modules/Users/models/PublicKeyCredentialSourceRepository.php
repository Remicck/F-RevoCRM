<?php
/**
 * EGroupware WebAuthn
 *
 * @link https://www.egroupware.org
 * @author Ralf Becker <rb-At-egroupware.org>
 * @license http://opensource.org/licenses/gpl-license.php GPL - GNU General Public License
 */

use ParagonIE\ConstantTime\Base64UrlSafe;
use Webauthn\AttestationStatement\AttestationStatementSupportManager;
use Webauthn\CredentialRecord;
use Webauthn\Denormalizer\WebauthnSerializerFactory;
use Webauthn\PublicKeyCredentialUserEntity;
use Webauthn\TrustPath\CertificateTrustPath;
use Webauthn\TrustPath\EmptyTrustPath;

/**
 * 保存済みのパスキーの資格情報（vtiger_user_credentials.passkey_credential の JSON）を読み書きする。
 *
 * JSON の形は web-auth/webauthn-lib 3.3.12 の PublicKeyCredentialSource::jsonSerialize() と同じにしている。
 * 既に保存されている資格情報と同じ形で保存し、ライブラリを戻しても読めるようにするため。
 */
class Users_PublicKeyCredentialSourceRepository_Model
{
    public function __construct()
    {
    }

    public function findOneByCredentialId(string $publicKeyCredentialId): ?CredentialRecord
    {
        $encodedId = $this->cleanBase64Padding($publicKeyCredentialId);
        foreach ($this->read() as $data) {
            $data = html_entity_decode($data, ENT_QUOTES, 'UTF-8');
            $decodedData = json_decode($data, true);
            if (is_array($decodedData) && ($decodedData['publicKeyCredentialId'] ?? null) === $encodedId) {
                return self::fromArray($decodedData);
            }
        }
        return null;
    }

    /**
     * @return CredentialRecord[]
     */
    public function findAllForUserEntity(PublicKeyCredentialUserEntity $publicKeyCredentialUserEntity): array
    {
        $sources = [];
        foreach ($this->read() as $data) {
            // データが空でないかチェック
            if (empty($data)) {
                continue;
            }

            $data = html_entity_decode($data, ENT_QUOTES, 'UTF-8');

            // JSONデコード
            $decodedData = json_decode($data, true);

            // デコード結果が配列かどうかチェック
            if (!is_array($decodedData)) {
                global $log;
                $log->error("Invalid JSON data in credential: " . $data);
                continue;
            }

            try {
                $source = self::fromArray($decodedData);
                if ($source->userHandle === $publicKeyCredentialUserEntity->id) {
                    $sources[] = $source;
                }
            } catch (Throwable $e) {
                global $log;
                $log->error("Error creating credential source: " . $e->getMessage());
                continue;
            }
        }
        return $sources;
    }

    // 未使用
    public function saveCredentialSource(CredentialRecord $credentialRecord): void
    {
    }

    /**
     * 資格情報を保存する JSON にする（3.3.12 の PublicKeyCredentialSource::jsonSerialize() と同じ形）
     */
    public static function toJson(CredentialRecord $credentialRecord): string
    {
        $trustPath = $credentialRecord->trustPath;
        $data = [
            'publicKeyCredentialId' => Base64UrlSafe::encodeUnpadded($credentialRecord->publicKeyCredentialId),
            'type' => $credentialRecord->type,
            'transports' => $credentialRecord->transports,
            'attestationType' => $credentialRecord->attestationType,
            'trustPath' => $trustPath instanceof CertificateTrustPath
                ? ['type' => CertificateTrustPath::class, 'x5c' => $trustPath->certificates]
                : ['type' => EmptyTrustPath::class],
            'aaguid' => $credentialRecord->aaguid->toRfc4122(),
            'credentialPublicKey' => Base64UrlSafe::encodeUnpadded($credentialRecord->credentialPublicKey),
            'userHandle' => Base64UrlSafe::encodeUnpadded($credentialRecord->userHandle),
            'counter' => $credentialRecord->counter,
            'otherUI' => $credentialRecord->otherUI,
        ];

        return json_encode($data, JSON_THROW_ON_ERROR);
    }

    /**
     * 保存した JSON を読み込む。3.3.12 の形（trustPath に type を持つ形）も新しい形も読める
     *
     * @param array<mixed> $data
     */
    private static function fromArray(array $data): CredentialRecord
    {
        $serializer = (new WebauthnSerializerFactory(AttestationStatementSupportManager::create()))->create();

        return $serializer->deserialize(json_encode($data, JSON_THROW_ON_ERROR), CredentialRecord::class, 'json');
    }

    /**
     * @return list<string>
     */
    private function read(): array
    {
        if (isset($_SESSION['registration_userid'])) {
            $userid = $_SESSION['registration_userid'];
        } elseif (isset($_SESSION['multi_factor_auth_userid'])) {
            $userid = $_SESSION['multi_factor_auth_userid'];
        } else {
            return array();
        }

        if (!is_int($userid) && !is_string($userid)) {
            return array();
        }
        $currentUserModel = Users_Record_Model::getInstanceById($userid, 'Users');
        if (!$currentUserModel instanceof Users_Record_Model) {
            return array();
        }
        $userCredentials = $currentUserModel->getUserCredential();
        $userCredentialList = array();
        foreach ($userCredentials as $credential) {
            if (!isset($credential['passkey_credential'])) {
                continue;
            }
            $userCredentialList[] = $credential['passkey_credential'];
        }

        return $userCredentialList;
    }

    private function cleanBase64Padding(string $credential): string
    {
        $cleanCredential = $credential;
        $cleanCredential = base64_encode($cleanCredential);
        $cleanCredential = str_replace(['+', '/'], ['-', '_'], $cleanCredential);
        $cleanCredential = rtrim($cleanCredential, '=');

        return $cleanCredential;
    }
}
