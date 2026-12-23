<?php

declare(strict_types=1);

namespace Tests\Unit\Include;

use PHPUnit\Framework\TestCase;
use stdClass;
use Zend_Json;

require_once dirname(__DIR__, 3) . '/include/Zend/Json.php';

/**
 * ネイティブ ext-json 互換シム化した Zend_Json の後方互換性と独自仕様を検証する。
 */
final class ZendJsonShimTest extends TestCase
{
    public function testEncodeAndDecodeArrayAndObjectModes(): void
    {
        $encoded = Zend_Json::encode(['foo' => 'bar', 'num' => 42]);
        $this->assertSame('{"foo":"bar","num":42}', $encoded);

        $decodedArray = Zend_Json::decode((string) $encoded, Zend_Json::TYPE_ARRAY);
        $this->assertSame(['foo' => 'bar', 'num' => 42], $decodedArray);

        $decodedObject = Zend_Json::decode((string) $encoded, Zend_Json::TYPE_OBJECT);
        $this->assertInstanceOf(stdClass::class, $decodedObject);
        $this->assertSame('bar', $decodedObject->foo);
    }

    public function testPreservesJapaneseErrorUnescapedPrettyPrint(): void
    {
        $payload = [
            'success' => false,
            'error' => ['message' => '権限がありません'],
        ];
        $encoded = (string) Zend_Json::encode($payload);

        $this->assertStringContainsString('権限がありません', $encoded);
        $this->assertStringContainsString("\n", $encoded);
    }

    public function testCaseInsensitiveStaticCallCompatibility(): void
    {
        /** @phpstan-ignore class.nameCase */
        $this->assertSame('[1,2,3]', \ZEND_JSON::encode([1, 2, 3]));
        $this->assertNull(Zend_Json::decode(''));
        $this->assertNull(Zend_Json::decode(null));
    }
}
