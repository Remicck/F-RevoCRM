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

namespace Tests\Unit\Vtiger;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 3) . '/libraries/freetag/freetag.class.php';

/**
 * タグ機能（libraries/freetag）のうち、DB を使わない部分の今の動作を固定する。
 *
 * タグの付与（Vtiger_Tag_Model::tagObject → freetag::tag_object）は、入力文字列を
 * _parse_tags() でタグに分け、normalize_tag() で正規化してから保存する。
 * タグクラウドの入力欄（Vtiger_ShowTagCloud_View）は _MAX_TAG_LENGTH を最大文字数にする。
 * _parse_tags() が呼ぶ get_magic_quotes_gpc()（PHP 8 で削除）は include/utils/VtlibUtils.php の代わりの
 * 関数（常に false）を使う。tests/bootstrap.php が読み込む。
 *
 *   1  空白で区切る。ダブルクォートで囲んだ部分は空白を含めて 1 つのタグ
 *   2  正規化はしない（_normalize_tags = 0）。大文字・記号・日本語はそのまま
 *   3  既定値: 接頭辞 vtiger_、最大 30 文字、同じタグを別のユーザーが同じレコードに付けられる
 */
final class FreetagParseTest extends TestCase
{
    /**
     * @return array<string, array{string, list<string>}>
     */
    public static function parseProvider(): array
    {
        return [
            '空文字' => ['', []],
            '空白区切り' => ['営業  重要 VIP', ['営業', '重要', 'VIP']],
            '前後の空白' => ['  a b  ', ['a', 'b']],
            'クォートで囲むと 1 つ' => ['"大口 顧客" 新規', ['大口 顧客', '新規']],
            'クォートの前後' => ['a "b c" d', ['a', 'b c', 'd']],
            '閉じていないクォート' => ['a "b c', ['a', 'b c']],
            'タブと改行も区切り' => ["a\tb\nc", ['a', 'b', 'c']],
        ];
    }

    /**
     * @param list<string> $expected
     */
    #[DataProvider('parseProvider')]
    public function testParsesTagString(string $input, array $expected): void
    {
        self::assertSame($expected, (new \freetag())->_parse_tags($input));
    }

    public function testDoesNotNormalizeTags(): void
    {
        $freetag = new \freetag();

        self::assertSame('Ab-C 日本語!', $freetag->normalize_tag('Ab-C 日本語!'));
    }

    public function testDefaults(): void
    {
        $freetag = new \freetag();

        self::assertSame('vtiger_', $freetag->_table_prefix);
        self::assertSame(30, $freetag->_MAX_TAG_LENGTH);
        self::assertSame(0, $freetag->_block_multiuser_tag_on_object);
        self::assertSame(0, $freetag->_normalize_tags);
    }
}
