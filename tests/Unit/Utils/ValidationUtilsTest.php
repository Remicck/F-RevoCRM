<?php

declare(strict_types=1);

namespace Tests\Unit\Utils;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Support\CapturesPhpWarnings;
use Vtiger_Functions;

/**
 * 入力値の検証に使う共通関数の特性テスト。
 * include/utils/utils.php の validate* と、Vtiger_Functions のリクエスト・日付・メールの検証。
 */
final class ValidationUtilsTest extends TestCase
{
    use CapturesPhpWarnings;

    public function test_英数字の入力(): void
    {
        $this->assertTrue(validateAlphaNumericInput('abc_123'));
        // 空白とハイフンも許す
        $this->assertTrue(validateAlphaNumericInput('ab c-d'));
        $this->assertFalse(validateAlphaNumericInput('日本'));
        $this->assertFalse(validateAlphaNumericInput('a;b'));
    }

    public function test_サーバー名(): void
    {
        $this->assertTrue(validateServerName('mail.example.com'));
        $this->assertTrue(validateServerName('ssl://smtp.example.com:465'));
        $this->assertFalse(validateServerName('a b'));
    }

    /**
     * @return array<string, array{string, bool}>
     */
    public static function emailIdProvider(): array
    {
        return [
            '普通のアドレス' => ['a@example.com', true],
            'ドットとハイフン' => ['taro.yamada-1@mail.example.co.jp', true],
            '@ が無い' => ['bad', false],
            // 今の動作: + を含むアドレス（RFC では有効）を受け付けない
            '+ を含む' => ['a.b+c@example.co.jp', false],
        ];
    }

    #[DataProvider('emailIdProvider')]
    public function test_メールアドレス(string $value, bool $expected): void
    {
        $this->assertSame($expected, validateEmailId($value));
    }

    /**
     * @return array<string, array{string, string, bool}>
     */
    public static function requestParameterProvider(): array
    {
        return [
            'ID は数字と x' => ['id', '12x34', true],
            'ID に記号' => ['id', '12;', false],
            'メールはカンマ区切りで複数' => ['email', 'a@example.com,b@example.com', true],
            'メールに不正なものが混ざる' => ['email', 'a@example.com,bad', false],
            'ID の一覧' => ['idlist', '[1,2,3]', true],
            'ID の一覧に英字' => ['idlist', '[1,a]', false],
            '検索語' => ['keyword', 'yamada', true],
            '検索語に %' => ['keyword', '50%', false],
            '検索語に NULL（大文字小文字を区別しない）' => ['keyword', 'null value', false],
            '知らない種類は通す' => ['unknown', 'anything', true],
        ];
    }

    #[DataProvider('requestParameterProvider')]
    public function test_リクエストのパラメータの種類ごとの検証(string $type, string $value, bool $expected): void
    {
        $this->assertSame($expected, Vtiger_Functions::validateRequestParameter($type, $value));
    }

    public function test_リクエスト全体の検証(): void
    {
        Vtiger_Functions::validateRequestParameters(['record' => '12', 'search_value' => 'abc', 'other' => '!!']);

        // 不正な値があると 400 を設定して例外にする（CLI ではヘッダを送れない警告が出ることがある）
        [$message] = $this->captureWarnings(static function (): string {
            try {
                Vtiger_Functions::validateRequestParameters(['record' => '1 OR 1']);
            } catch (\Exception $e) {
                return $e->getMessage();
            }

            return '';
        });
        $this->assertSame('Bad Request', $message);
    }

    /**
     * @return array<string, array{string, bool}>
     */
    public static function dateValueProvider(): array
    {
        return [
            '年-月-日' => ['2026-03-04', true],
            'スラッシュ' => ['04/03/2026', true],
            'ドット' => ['04.03.2026', true],
            '前後の空白' => [' 2026-03-04 ', true],
            '4 桁の年が無い' => ['04-03-26', false],
            '日付でない' => ['abc', false],
            '月が 13' => ['2026-13-45', false],
            // 今の動作: strtotime() が繰り上げて読むため、存在しない日も日付とみなす
            '2 月 30 日' => ['2026-02-30', true],
        ];
    }

    #[DataProvider('dateValueProvider')]
    public function test_日付の値か(string $value, bool $expected): void
    {
        $this->assertSame($expected, Vtiger_Functions::isDateValue($value));
    }

    public function test_名前とメールアドレスの取り出しは常に失敗する(): void
    {
        // 今の動作（実バグ）: 正規表現の文字クラス [\w-+] が PCRE2 では範囲の指定として不正になり、
        // preg_match() がコンパイルに失敗して警告を出す。どんな入力でも false を返す。
        [$result, $warnings] = $this->captureWarnings(
            static fn (): mixed => Vtiger_Functions::extractNameEmail('Taro Yamada<taro@example.com>')
        );

        $this->assertFalse($result);
        $this->assertCount(1, $warnings);
        $this->assertStringContainsString('Compilation failed', $warnings[0]);
    }

    public function test_アップロードするファイル名を整える(): void
    {
        // 空白は _ にし、禁止の拡張子を含むと末尾に file と .txt を足す
        $this->assertSame('a_b.phpfile.txt', sanitizeUploadFileName('a b.php', ['php', 'exe']));
        // 拡張子の比較は大文字小文字を区別しない
        $this->assertSame('my_file_(1).PHPfile.txt', sanitizeUploadFileName('my file (1).PHP', ['php']));
        // 途中の部分も対象になる
        $this->assertSame('a.tar.gzfile.txt', sanitizeUploadFileName('a.tar.gz', ['gz']));
        $this->assertSame('x.txt', sanitizeUploadFileName('x.txt', ['php']));
        // 末尾の記号は削る
        $this->assertSame('x.txt', sanitizeUploadFileName('x.txt?*', []));
    }
}
