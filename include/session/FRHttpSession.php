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

/**
 * PHP のセッションを扱う静的クラス。
 *
 * 以前は PEAR の HTTP_Session2（libraries/HTTP_Session2）を使っていた。F-RevoCRM が使っていた
 * 操作だけを、同じ動作で持つ。セッションの中身の管理用のキー（__HTTP_Session2_*）と意味は
 * HTTP_Session2 と同じにしてあり、置き換える前に始まったセッション（ログイン中の利用者）を
 * そのまま続けられる。
 *
 * 使うところ: includes/http/Session.php（Vtiger_Session）、include/Webservices/SessionManager.php。
 * 動作は tests/Unit/Session で固定している。
 */
final class FRHttpSession
{
    /** 新しく始めたセッション */
    public const STARTED = 1;

    /** 前のリクエストから続けたセッション */
    public const CONTINUED = 2;

    public const KEY_INFO = '__HTTP_Session2_Info';

    public const KEY_EXPIRE = '__HTTP_Session2_Expire';

    public const KEY_EXPIRE_TS = '__HTTP_Session2_Expire_TS';

    public const KEY_IDLE = '__HTTP_Session2_Idle';

    public const KEY_IDLE_TS = '__HTTP_Session2_Idle_TS';

    private function __construct()
    {
    }

    /**
     * セッションを始める（前のリクエストのセッションがあれば続ける）。
     *
     * リクエストに ID（Cookie、Cookie を使わない設定なら GET・POST の session_name()）が無いときだけ、
     * $id を ID にする。$id も無ければ新しい ID を作る。
     *
     * @param string|null $name セッション名。null なら今の名前のまま
     */
    public static function start(?string $name = null, ?string $id = null): void
    {
        self::name($name);
        if (self::detectID() === null) {
            if ($id !== null && $id !== '' && $id !== '0') {
                self::id($id);
            } else {
                self::id(uniqid(dechex(rand())));
            }
        }
        session_start();
        $_SESSION[self::KEY_INFO] = isset($_SESSION[self::KEY_INFO]) ? self::CONTINUED : self::STARTED;
    }

    /**
     * セッションを書き出して閉じる（このリクエストではもう書き込まない）。
     */
    public static function pause(): void
    {
        session_write_close();
    }

    /**
     * セッションの値を消し、セッションを破棄する。
     */
    public static function destroy(): void
    {
        session_unset();
        session_destroy();
    }

    /**
     * リクエストに含まれるセッション ID。無ければ null。
     */
    public static function detectID(): mixed
    {
        $name = self::name();
        if (self::useCookies()) {
            return $_COOKIE[$name] ?? null;
        }

        return $_GET[$name] ?? $_POST[$name] ?? null;
    }

    /**
     * セッション名を返す。$name を渡すと変え、変える前の名前を返す。
     */
    public static function name(?string $name = null): string|false
    {
        if ($name !== null) {
            return session_name($name);
        }

        return session_name();
    }

    /**
     * セッション ID を返す。$id を渡すと変え、変える前の ID を返す。
     */
    public static function id(?string $id = null): string|false
    {
        if ($id !== null) {
            return session_id($id);
        }

        return session_id();
    }

    /**
     * 有効期限（秒）を入れる。$add なら今の値に足す。期限を数え始める時刻は最初の 1 回だけ入れる。
     */
    public static function setExpire(int $time, bool $add = false): void
    {
        self::setLimit(self::KEY_EXPIRE, self::KEY_EXPIRE_TS, $time, $add);
    }

    /**
     * アイドルの上限（秒）を入れる。$add なら今の値に足す。数え始める時刻は最初の 1 回だけ入れる。
     */
    public static function setIdle(int $time, bool $add = false): void
    {
        self::setLimit(self::KEY_IDLE, self::KEY_IDLE_TS, $time, $add);
    }

    public static function isExpired(): bool
    {
        return self::isOver(self::KEY_EXPIRE, self::KEY_EXPIRE_TS);
    }

    public static function isIdle(): bool
    {
        return self::isOver(self::KEY_IDLE, self::KEY_IDLE_TS);
    }

    /**
     * このリクエストで新しく始めたセッションか。
     */
    public static function isNew(): bool
    {
        return !isset($_SESSION[self::KEY_INFO]) || $_SESSION[self::KEY_INFO] == self::STARTED;
    }

    /**
     * セッション ID を Cookie でやり取りするか。$useCookies を渡すと変え、変える前の設定を返す。
     */
    public static function useCookies(?bool $useCookies = null): bool
    {
        $return = (bool) ini_get('session.use_cookies');
        if ($useCookies !== null) {
            ini_set('session.use_cookies', $useCookies ? '1' : '0');
        }

        return $return;
    }

    /**
     * セッションの値を参照で返す。
     *
     * 値が無く $default が null でなければ、$default を入れてから返す。参照で返すため、
     * 値が無く $default も null なら、キーが null で作られる（HTTP_Session2 と同じ）。
     */
    public static function &get(string $name, mixed $default = null): mixed
    {
        if (!isset($_SESSION[$name]) && isset($default)) {
            $_SESSION[$name] = $default;
        }

        return $_SESSION[$name];
    }

    /**
     * セッションに値を入れ、前の値（無ければ null）を返す。null を入れるとキーを消す。
     */
    public static function set(string $name, mixed $value): mixed
    {
        $return = $_SESSION[$name] ?? null;
        if ($value === null) {
            unset($_SESSION[$name]);
        } else {
            $_SESSION[$name] = $value;
        }

        return $return;
    }

    private static function setLimit(string $key, string $tsKey, int $time, bool $add): void
    {
        $current = $_SESSION[$key] ?? null;
        if ($add && $current !== null) {
            $_SESSION[$key] = self::toInt($current) + $time;
        } else {
            $_SESSION[$key] = $time;
        }
        if (!isset($_SESSION[$tsKey])) {
            $_SESSION[$tsKey] = time();
        }
    }

    private static function isOver(string $key, string $tsKey): bool
    {
        $limit = $_SESSION[$key] ?? null;
        $since = $_SESSION[$tsKey] ?? null;
        if ($limit === null || $since === null || self::toInt($limit) <= 0) {
            return false;
        }

        return self::toInt($since) + self::toInt($limit) <= time();
    }

    private static function toInt(mixed $value): int
    {
        return is_numeric($value) ? (int) $value : 0;
    }
}
