<?php

declare(strict_types=1);

namespace Tests\Support;

/**
 * 文言変換ルールのスタブ（tests/Support/LanguageConverterStub.php の Settings_LanguageConverter_Module_Model）が
 * 使うルールと、呼ばれたときの引数の置き場所。
 *
 * スタブは本物と同じクラス名のため PHPStan の解析から外している（phpstan.neon の excludePaths）。
 * テストからはこちらを通して読み書きし、型を検査できるようにする。
 */
final class LanguageConverterRules
{
    /**
     * modulename が 'common' のルールは全モジュール、それ以外はモジュール名が一致したときだけあてる。
     * language は一致するか 'all' のときだけあてる（本物の convertTranslate と同じ）。
     *
     * @var list<array{module: string, language: string, before: string, after: string}>
     */
    public static array $rules = [];

    /** @var list<array{str: mixed, module: mixed, language: string}> */
    public static array $calls = [];

    public static function reset(): void
    {
        self::$rules = [];
        self::$calls = [];
    }

    public static function apply(mixed $str, mixed $moduleName, string $language): string
    {
        self::$calls[] = ['str' => $str, 'module' => $moduleName, 'language' => $language];
        $result = is_scalar($str) ? (string) $str : '';
        foreach (self::$rules as $rule) {
            if ($rule['module'] !== 'common' && $rule['module'] !== $moduleName) {
                continue;
            }
            if ($rule['language'] !== $language && $rule['language'] !== 'all') {
                continue;
            }
            $result = str_replace($rule['before'], $rule['after'], $result);
        }

        return $result;
    }
}
