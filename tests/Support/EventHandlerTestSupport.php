<?php

declare(strict_types=1);

namespace Tests\Support;

use ReflectionProperty;
use VTEventTrigger;

/**
 * 結合テストで、テスト用 DB に登録されたイベントハンドラのうち、今のコードにファイルが無いものを使わないようにする。
 *
 * ローカルのテスト用 DB は開発 DB から作ることが多く、別のブランチで登録したハンドラ
 * （例: modules/Documents/handlers/FileFieldHandler.php）の行が vtiger_eventhandlers に残ることがある。
 * そのままレコードを保存すると VTEventTrigger がファイルを require できずに落ち、
 * テストしたい処理と関係なく失敗する（CI のテスト用 DB には無いため、ローカルだけで起きる）。
 *
 * DB は書き換えず、VTEventTrigger のプロセス内のキャッシュに「ファイルのあるハンドラだけ」を入れる。
 * キャッシュは全イベント分を入れた状態（CACHE_LOOKUP_TYPE_ALL）になるため、
 * 以後のハンドラの登録・解除を反映したいときは VTEventTrigger::clearCache() してから呼び直す。
 */
final class EventHandlerTestSupport
{
    /**
     * ファイルの無いハンドラを除いた一覧をキャッシュに入れ、除いたハンドラのクラス名を返す
     *
     * @return list<string>
     */
    public static function ignoreHandlersWithoutFile(): array
    {
        $root = dirname(__DIR__, 2);
        require_once $root . '/include/events/include.inc';

        VTEventTrigger::clearCache();
        VTEventTrigger::initCache();

        $property = new ReflectionProperty(VTEventTrigger::class, 'cache');
        $cache = $property->getValue();
        if (!is_array($cache)) {
            return [];
        }

        $ignored = [];
        $filtered = [];
        foreach ($cache as $eventName => $eventInfos) {
            if (!is_array($eventInfos)) {
                $filtered[$eventName] = $eventInfos;
                continue;
            }
            $kept = [];
            foreach ($eventInfos as $eventInfo) {
                $path = is_array($eventInfo) ? ($eventInfo['handler_path'] ?? null) : null;
                if (is_string($path) && $path !== '' && !is_file($root . '/' . $path)) {
                    $class = $eventInfo['handler_class'] ?? '';
                    $ignored[] = is_string($class) ? $class : '';
                    continue;
                }
                $kept[] = $eventInfo;
            }
            $filtered[$eventName] = $kept;
        }
        $property->setValue(null, $filtered);

        return array_values(array_unique($ignored));
    }
}
