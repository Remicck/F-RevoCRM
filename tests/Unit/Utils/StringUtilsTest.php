<?php

declare(strict_types=1);

namespace Tests\Unit\Utils;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Vtiger_Functions;

/**
 * 共通関数（include/utils/utils.php・CommonUtils.php・VtlibUtils.php と、その実体の Vtiger_Functions）の
 * 文字列処理の特性テスト。期待値は今の動作を実際に動かして取ったもの。
 * bootstrap が include/utils/utils.php を読み込み済み。
 */
final class StringUtilsTest extends TestCase
{
    public function test_to_html_はHTMLの特殊文字を実体参照にする(): void
    {
        $this->assertSame('&lt;a href=&quot;x&quot;&gt;&amp;&#039;&quot;&lt;/a&gt;', to_html('<a href="x">&\'"</a>'));
        // 今の動作: すでに実体参照になっている値も、もう一度変換する（二重になる）
        $this->assertSame('a&amp;amp;b', to_html('a&amp;b'));
        $this->assertSame('', to_html(''));
        // 改行・マルチバイト文字はそのまま
        $this->assertSame("a\nb", to_html("a\nb"));
        $this->assertSame('日本', to_html('日本'));
    }

    public function test_decode_html_は実体参照を戻す(): void
    {
        // &nbsp; は U+00A0（ノーブレークスペース）にする
        $this->assertSame("<b>&\"'\u{00A0}", decode_html('&lt;b&gt;&amp;&quot;&#039;&nbsp;'));
        // 1 段だけ戻す
        $this->assertSame('&lt;', decode_html('&amp;lt;'));
    }

    public function test_数値文字参照をUTF8に戻す(): void
    {
        $this->assertSame('日本', html_to_utf8('&#26085;&#26412;'));
    }

    public function test_from_html_はscriptタグを含むときだけ記号を実体参照にする(): void
    {
        $this->assertSame('&lt;script&gt;x&lt;/script&gt;', from_html('<script>x</script>'));
        // script を含まなければ何もしない（名前に反して実体参照を戻すことはしない）
        $this->assertSame('<b>"x"</b>', from_html('<b>"x"</b>'));
        $this->assertSame('&lt;b&gt;', from_html('&lt;b&gt;'));
        // 文字列以外はそのまま返す
        $this->assertSame(5, Vtiger_Functions::fromHTML(5));
    }

    public function test_FCK用とポップアップ用の変換(): void
    {
        // script タグを含むと 'script' の文字を消す
        $this->assertSame('<></>', Vtiger_Functions::fromHTML_FCK('<script></script>'));
        $this->assertSame('&lt;b&gt;', Vtiger_Functions::fromHTML_FCK('&lt;b&gt;'));
        // ポップアップ用は引用符の実体参照を戻してからエスケープする
        $this->assertSame('a\\\'b\\"c', Vtiger_Functions::fromHTML_Popup('a&#039;b&quot;c'));
        $this->assertSame("a'b", Vtiger_Functions::fromHTML_Popup("a'b", false));
    }

    public function test_br2nl_は改行を文字のバックスラッシュ表記にし引用符を空白にする(): void
    {
        // 名前に反して <br> は改行にしない。CRLF を「\r\n」の 4 文字にし、引用符を空白にする
        $this->assertSame('a<br>b\\r\\nc d e', br2nl("a<br>b\r\nc'd\"e"));
    }

    public function test_HTMLのタグを無効にする(): void
    {
        $this->assertSame('&lt;b&gt;a&lt;/b&gt;&quot;\'', vt_suppressHTMLTags('<b>a</b>"\''));
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function decimalProvider(): array
    {
        return [
            '末尾の 0 を削る' => ['1.2300', '1.23'],
            '整数はそのまま' => ['10', '10'],
            '小数がすべて 0 なら小数点も削る' => ['1.0', '1'],
            '0.000' => ['0.000', '0'],
            '数字でない値はそのまま' => ['abc', 'abc'],
        ];
    }

    #[DataProvider('decimalProvider')]
    public function test_小数の末尾の0を削る(string $value, string $expected): void
    {
        $this->assertSame($expected, decimalFormat($value));
    }

    public function test_プレースホルダを並べる(): void
    {
        $this->assertSame('?,?,?', generateQuestionMarks([1, 2, 3]));
        $this->assertSame('', generateQuestionMarks([]));
        // 配列でなければ 1 個
        $this->assertSame('?', generateQuestionMarks('a'));
    }

    public function test_引用符をエスケープする(): void
    {
        $this->assertSame("O\\'Reilly", escape_single_quotes("O'Reilly"));
        $this->assertSame('abc', escape_single_quotes('abc'));
    }

    public function test_モジュール名を単数形にする(): void
    {
        $this->assertSame('Account', vtlib_tosingular('Accounts'));
        // 今の動作: 末尾の s を機械的に 1 文字削るだけ
        $this->assertSame('Addres', vtlib_tosingular('Address'));
    }

    public function test_要素数を数える(): void
    {
        $this->assertSame(2, php7_count([1, 2]));
        // 配列でないものは 0（count() のように TypeError にしない）
        $this->assertSame(0, php7_count(null));
        $this->assertSame(0, php7_count('ab'));
    }

    public function test_ui_typeの種類を判定する(): void
    {
        $this->assertTrue(is_uitype(15, '_picklist_'));
        $this->assertFalse(is_uitype(1, '_picklist_'));
    }

    public function test_HTMLを安全な形に整える(): void
    {
        $this->assertSame('<b>hi</b>', vtlib_purify('<script>alert(1)</script><b onclick="x">hi</b>'));
        $this->assertSame('<a>x</a>', vtlib_purify('<a href="javascript:alert(1)">x</a>'));
        // 色の名前は16進に正規化される
        $this->assertSame('<p style="color:#FF0000;">x</p>', vtlib_purify('<p style="color:red">x</p>'));
        // 実体参照の &amp; は戻し、<br> は <br /> にする
        $this->assertSame('日本 & <br />', vtlib_purify('日本 &amp; <br>'));
        // 配列は要素ごとに整える
        $this->assertSame(['a' => '<i>x</i>'], vtlib_purify(['a' => '<i>x</i>']));
        $this->assertSame('', vtlib_purify(null));
        $this->assertSame('5', vtlib_purify(5));
    }

    public function test_SQLに入れる名前の検証(): void
    {
        $this->assertSame('abc_1', vtlib_purifyForSql('abc_1'));
        $this->assertFalse(vtlib_purifyForSql('a;b'));
        $this->assertFalse(vtlib_purifyForSql('a b', true));
    }

    public function test_JSONに変換する(): void
    {
        // HTML の記号は \u エスケープし、マルチバイト文字はそのまま
        $this->assertSame('{"a":"\\u003Cb\\u003E\\u0027\\u0022\\u0026日本"}', Vtiger_Functions::jsonEncode(['a' => '<b>\'"&日本']));
    }
}
