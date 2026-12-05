<?php

namespace Tests\Support;

/**
 * 本体のコードが出す PHP の警告・通知を集めて返すヘルパ。
 *
 * phpunit.xml は failOnWarning を有効にしているため、vtiger 由来のコードが
 * 「Undefined array key」などの警告を出すとテストが失敗扱いになる。
 * 今の動作をそのまま固定する特性テストでは、警告が出ること自体も含めて
 * 固定したいので、呼び出しの間だけ独自のエラーハンドラに差し替えて集める。
 *
 * 非推奨の通知（E_DEPRECATED）は PHP のバージョンで出る・出ないが変わる（開発コンテナは 8.5、CI は 8.3）ため、
 * 集めずに捨てる。
 */
trait CapturesPhpWarnings
{
    /**
     * @template T
     * @param callable(): T $callback
     * @return array{0: T, 1: list<string>} 戻り値と、出た警告のメッセージ一覧
     */
    private function captureWarnings(callable $callback): array
    {
        $messages = [];
        set_error_handler(static function (int $errno, string $errstr) use (&$messages): bool {
            if ($errno !== E_DEPRECATED && $errno !== E_USER_DEPRECATED) {
                $messages[] = $errstr;
            }

            return true;
        });
        try {
            $result = $callback();
        } finally {
            restore_error_handler();
        }

        return [$result, $messages];
    }
}
