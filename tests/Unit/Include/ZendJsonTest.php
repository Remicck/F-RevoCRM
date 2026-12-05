<?php

declare(strict_types=1);

namespace Tests\Unit\Include;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use stdClass;
use Zend_Json;
use Zend_Json_Decoder;
use Zend_Json_Encoder;
use Zend_Json_Exception;

require_once dirname(__DIR__, 3) . '/include/Zend/Json.php';
require_once dirname(__DIR__, 3) . '/include/Zend/Json/Encoder.php';
require_once dirname(__DIR__, 3) . '/include/Zend/Json/Decoder.php';

/**
 * JSON の変換（include/Zend/Json.php）の特性テスト。
 *
 * Zend_Json は既定で PHP の json_encode / json_decode を使い、$useBuiltinEncoderDecoder を真にすると
 * 同梱の PHP 実装（Zend_Json_Encoder / Zend_Json_Decoder。以下「組み込み」）を使う。
 */
final class ZendJsonTest extends TestCase
{
    private bool $savedBuiltin = false;

    protected function setUp(): void
    {
        $this->savedBuiltin = Zend_Json::$useBuiltinEncoderDecoder;
    }

    protected function tearDown(): void
    {
        Zend_Json::$useBuiltinEncoderDecoder = $this->savedBuiltin;
    }

    public function test_既定はPHPのjson関数で変換する(): void
    {
        Zend_Json::$useBuiltinEncoderDecoder = false;

        $this->assertSame('{"a":1,"b":[true,null]}', Zend_Json::encode(['a' => 1, 'b' => [true, null]]));
        $this->assertSame(['a' => 1], Zend_Json::decode('{"a":1}'));
        $decoded = Zend_Json::decode('{"a":1}', Zend_Json::TYPE_OBJECT);
        $this->assertInstanceOf(stdClass::class, $decoded);
        // 日本語は \u でエスケープする
        $this->assertSame('{"name":"\\u9867\\u5ba2"}', Zend_Json::encode(['name' => '顧客']));
    }

    public function test_エラーの文言に日本語があるときだけエスケープせず整形して出す(): void
    {
        Zend_Json::$useBuiltinEncoderDecoder = false;

        $this->assertSame(
            "{\n    \"error\": {\n        \"message\": \"保存できません\"\n    }\n}",
            Zend_Json::encode(['error' => ['message' => '保存できません']])
        );
        // error を持たない配列でも警告を出さない（直す前は括弧の位置の誤りで、毎回 Undefined array key "error" が出ていた）
        $this->assertSame('{"result":"\\u4fdd\\u5b58"}', Zend_Json::encode(['result' => '保存']));
        // 英語のみの文言はふつうに変換する
        $this->assertSame('{"error":{"message":"failed"}}', Zend_Json::encode(['error' => ['message' => 'failed']]));
    }

    /**
     * @return array<string, array{mixed, string}>
     */
    public static function builtinEncodeProvider(): array
    {
        return [
            '整数' => [12, '12'],
            '小数' => [1.5, '1.5'],
            '真偽' => [true, 'true'],
            'null' => [null, 'null'],
            // 今の動作: PHP の json_encode と違い、/ はエスケープしない
            '文字列のエスケープ' => ["a\"b\\c/\n\t", '"a\\"b\\\\c/\\n\\t"'],
            '連番の配列' => [[1, 2, 3], '[1,2,3]'],
            '空の配列' => [[], '[]'],
            // 連番でない配列はオブジェクトにする
            'キーのある配列' => [['a' => 1, 'b' => 'x'], '{"a":1,"b":"x"}'],
            '飛び番の配列' => [[1 => 'x', 3 => 'y'], '{"1":"x","3":"y"}'],
        ];
    }

    #[DataProvider('builtinEncodeProvider')]
    public function test_組み込みの変換で値をJSONにする(mixed $value, string $expected): void
    {
        $this->assertSame($expected, Zend_Json_Encoder::encode($value));
    }

    public function test_組み込みの変換は日本語をそのまま出す(): void
    {
        // 今の動作: PHP の json_encode と違い、マルチバイト文字を \u でエスケープしない
        $this->assertSame('"顧客"', Zend_Json_Encoder::encode('顧客'));
    }

    public function test_組み込みの変換でオブジェクトは公開プロパティを出す(): void
    {
        $object = new stdClass();
        $object->a = 1;
        $object->b = [2];

        $this->assertSame('{"a":1,"b":[2]}', Zend_Json_Encoder::encode($object));
    }

    public function test_組み込みの変換で循環を見つけると例外(): void
    {
        $object = new stdClass();
        $object->self = $object;

        $this->expectException(Zend_Json_Exception::class);
        Zend_Json_Encoder::encode($object, true);
    }

    /**
     * @return array<string, array{string, mixed}>
     */
    public static function builtinDecodeProvider(): array
    {
        return [
            '整数' => ['12', 12],
            '負の小数' => ['-1.5', -1.5],
            // 今の動作: 指数表記でも整数で表せる値は整数にする（PHP の json_decode は小数にする）
            '指数' => ['1e2', 100],
            '真' => ['true', true],
            '偽' => ['false', false],
            'null' => ['null', null],
            '文字列のエスケープ' => ['"a\\"b\\\\c\\/\\n\\t"', "a\"b\\c/\n\t"],
            'Unicode のエスケープ' => ['"\\u9867\\u5ba2"', '顧客'],
            '配列' => ['[1, "a", [true]]', [1, 'a', [true]]],
            'オブジェクト' => ['{"a": {"b": null}, "c": []}', ['a' => ['b' => null], 'c' => []]],
            '空白を挟む' => [" \n\t{ \"a\" : 1 } ", ['a' => 1]],
        ];
    }

    #[DataProvider('builtinDecodeProvider')]
    public function test_組み込みの変換でJSONを値にする(string $json, mixed $expected): void
    {
        $this->assertSame($expected, Zend_Json_Decoder::decode($json));
    }

    public function test_組み込みの変換でも整数の範囲を超える数は小数になる(): void
    {
        $this->assertSame([1.2345678901234567E+19], Zend_Json_Decoder::decode('[12345678901234567890]'));
    }

    public function test_組み込みの変換でオブジェクトとして読む(): void
    {
        $decoded = Zend_Json_Decoder::decode('{"a": 1}', Zend_Json::TYPE_OBJECT);
        $this->assertInstanceOf(stdClass::class, $decoded);
        $this->assertSame(1, $decoded->a);
    }

    public function test_組み込みの変換で壊れたJSONは例外(): void
    {
        $this->expectException(Zend_Json_Exception::class);
        $this->expectExceptionMessage('Missing ":" in object encoding');
        Zend_Json_Decoder::decode('{"a" 1}');
    }

    public function test_今の動作_組み込みの変換は値の抜けや閉じ忘れを例外にしない(): void
    {
        // 今の動作: 値の無いキーは null、閉じていない配列はそこまでの値で読む（PHP の json_decode は null を返す）
        $this->assertSame(['a' => null], Zend_Json_Decoder::decode('{"a": }'));
        $this->assertSame([1], Zend_Json_Decoder::decode('[1,'));
    }

    public function test_切り替えると組み込みの変換を使う(): void
    {
        Zend_Json::$useBuiltinEncoderDecoder = true;

        $this->assertSame('"顧客"', Zend_Json::encode('顧客'));
        $this->assertSame(['a' => [1, 2]], Zend_Json::decode('{"a":[1,2]}'));
    }

    public function test_Unicodeの文字列を戻す(): void
    {
        $this->assertSame('顧客 A', Zend_Json_Decoder::decodeUnicodeString('\\u9867\\u5ba2 A'));
    }
}
