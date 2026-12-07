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

require_once __DIR__ . '/PasskeyTestDoubles.php';
