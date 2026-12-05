<?php

declare(strict_types=1);

namespace Tests\Unit\Include\Utils;

use PHPUnit\Framework\TestCase;
use stdClass;
use Stringable;
use TypeError;

/**
 * vtlib_purify()（include/utils/VtlibUtils.php）が文字列でない値を受けたときの変換の特性テスト。
 * 結果のキャッシュの鍵（hash()）と、&amp; を & に戻す処理（str_replace()）は、組み込み関数と同じく
 * 数値・真偽値・null・__toString() を持つオブジェクトを文字列にし、それ以外のオブジェクトは TypeError にする。
 * bootstrap が include/utils/utils.php（vtlib_purify() を含む）を読み込み済み。
 */
final class VtlibPurifyValueConversionTest extends TestCase
{
    public function test_浄化しないとき数値と真偽値の真は文字列になる(): void
    {
        $this->assertSame('123457', vtlib_purify(123457, true));
        $this->assertSame('1.25', vtlib_purify(1.25, true));
        $this->assertSame('1', vtlib_purify(true, true));
    }

    public function test_浄化しないとき文字列の実体参照のampだけを戻す(): void
    {
        $this->assertSame('x&y <b onclick="z">', vtlib_purify('x&amp;y <b onclick="z">', true));
    }

    public function test_toStringを持つオブジェクトは文字列として扱う(): void
    {
        $value = new class () implements Stringable {
            public function __toString(): string
            {
                return 'p&amp;q-stringable-test';
            }
        };
        $this->assertSame('p&q-stringable-test', vtlib_purify($value, true));
    }

    public function test_文字列にできないオブジェクトはhashと同じTypeErrorになる(): void
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage('hash(): Argument #2 ($data) must be of type string, stdClass given');
        vtlib_purify(new stdClass(), true);
    }

    public function test_浄化するときも文字列にできないオブジェクトはTypeErrorになる(): void
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage('hash(): Argument #2 ($data) must be of type string, stdClass given');
        vtlib_purify(new stdClass());
    }
}
