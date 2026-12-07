<?php

/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

// PHPUnit テスト環境用: パスキー（WebAuthn）の登録・ログインの処理を DB なしで動かすためのスタブ。
//
// 本物の Users_Record_Model（modules/Users/models/Record.php）をそのまま読み込み、
// 継承元の Vtiger_Record_Model と DB（$adb）だけを差し替える。
// 資格情報の保存（passkeyRegisterUserCredential）と読み出し（getUserCredential）は本物の処理が動く。
// 本体の Vtiger_Record_Model と同じプロセスで読み込めないため、テストはプロセスを分けて実行する。

/**
 * 継承元のスタブ。getInstanceById() は DB を読まずに ID だけを持つインスタンスを返す。
 * 子クラス（Users_Record_Model）が引数の型を宣言していないため、ここでも型は PHPDoc で示す。
 */
if (!class_exists('Vtiger_Record_Model', false)) {
    class Vtiger_Record_Model
    {
        /** @var array<string, mixed> */
        protected $valueMap = [];

        final public function __construct()
        {
        }

        /**
         * @param string $key
         * @return mixed
         */
        public function get($key)
        {
            return $this->valueMap[$key] ?? null;
        }

        /**
         * @param string $key
         * @param mixed $value
         * @return $this
         */
        public function set($key, $value)
        {
            $this->valueMap[$key] = $value;

            return $this;
        }

        /**
         * @return mixed
         */
        public function getId()
        {
            return $this->get('id');
        }

        /**
         * @param int|string $recordId
         * @param mixed $module
         * @return static
         */
        public static function getInstanceById($recordId, $module = null)
        {
            $instance = new static();
            $instance->set('id', $recordId);

            return $instance;
        }
    }
}

/**
 * vtiger_user_credentials を配列で持つ PearDatabase。
 *
 * Users_Record_Model が発行する INSERT と SELECT（userid 指定）だけを扱う。
 * 読み出しは本物の PearDatabase::fetch_array() と同じく、値に to_html()（htmlentities）をかけて返す。
 */
class PasskeyTestDatabase extends PearDatabase
{
    /** @var list<array{id: int, userid: int, type: string, device_name: string|null, totp_secret: string|null, passkey_credential: string|null, created_at: string}> */
    public array $credentials = [];

    public function __construct()
    {
    }

    /**
     * 資格情報の行を直接入れる（保存済みのデータを用意するとき）
     */
    public function addPasskeyRow(int $userId, string $passkeyCredential, string $deviceName = 'device'): void
    {
        $this->credentials[] = [
            'id' => count($this->credentials) + 1,
            'userid' => $userId,
            'type' => 'passkey',
            'device_name' => $deviceName,
            'totp_secret' => null,
            'passkey_credential' => $passkeyCredential,
            'created_at' => '2026-01-01 00:00:00',
        ];
    }

    /**
     * @param string $sql
     * @param array<mixed> $params
     * @param bool $dieOnError
     * @param string $msg
     */
    public function pquery($sql, $params = [], $dieOnError = false, $msg = ''): PasskeyTestResult
    {
        if (str_starts_with(ltrim($sql), 'INSERT INTO `vtiger_user_credentials`')) {
            $userId = $params[0] ?? 0;
            $deviceName = $params[2] ?? '';
            $passkey = $params[3] ?? '';
            $this->addPasskeyRow(
                is_numeric($userId) ? (int) $userId : 0,
                is_string($passkey) ? $passkey : '',
                is_string($deviceName) ? $deviceName : ''
            );

            return new PasskeyTestResult([]);
        }
        if (str_contains($sql, 'FROM `vtiger_user_credentials` WHERE `userid` = ?')) {
            $userId = $params[0] ?? 0;
            $userId = is_numeric($userId) ? (int) $userId : 0;

            return new PasskeyTestResult(array_values(array_filter(
                $this->credentials,
                static fn (array $row): bool => $row['userid'] === $userId
            )));
        }
        throw new LogicException('テスト用の DB が扱わないクエリです: ' . $sql);
    }

    /**
     * @param mixed $result
     */
    public function num_rows(&$result): int
    {
        return $result instanceof PasskeyTestResult ? count($result->rows) : 0;
    }

    /**
     * @param mixed $result
     * @return array<string, int|string|null>|null
     */
    public function fetch_array(&$result): ?array
    {
        if (!$result instanceof PasskeyTestResult) {
            return null;
        }
        $row = $result->rows[$result->position] ?? null;
        if ($row === null) {
            return null;
        }
        $result->position++;

        return array_map(
            static fn (int|string|null $value): int|string|null => is_string($value) ? htmlentities($value, ENT_QUOTES, 'UTF-8') : $value,
            $row
        );
    }
}

/**
 * PasskeyTestDatabase::pquery() の結果
 */
class PasskeyTestResult
{
    /**
     * @param list<array<string, int|string|null>> $rows
     */
    public function __construct(
        public array $rows,
        public int $position = 0,
    ) {
    }
}

/**
 * $log の代わり。出したエラーを記録して、テストから失敗の理由を見られるようにする。
 */
class PasskeyTestLogger
{
    /** @var list<string> */
    public array $errors = [];

    public function error(string $message): void
    {
        $this->errors[] = $message;
    }

    public function debug(string $message): void
    {
    }

    public function info(string $message): void
    {
    }

    public function warn(string $message): void
    {
    }
}
