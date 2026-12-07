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

namespace Tests\Unit\Emails;

use InStyle;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;

/**
 * メール本文の CSS のインライン化（libraries/InStyle）の今の出力を固定する。
 *
 * 使っているところ:
 *   - InStyle::convert(): Emails_Mailer_Model::convertCssToInline()（send_mail・メールの送信・
 *     ワークフローのメール送信）
 *   - InStyle::convertStylesToInlineCss(): Users_SaveAjax_Action（ユーザーの署名の保存）
 *
 * 期待値（fixtures/instyle/*）は今の出力そのもの。置き換え（css-to-inline-styles など）を
 * 判断するときに、何が変わるかを比べられるようにするため。
 *
 * 今の出力として固定しておくもの（直すかどうかは別の判断のため、ここでは変えない）:
 *   - CSS はどの要素にもインライン化されない。InStyle が使う include/simplehtmldom の
 *     セレクタの正規表現（[\w-:]）が PHP 7.3 以降の PCRE2 でコンパイルできず、要素を見つけられないため
 *   - convert() は改行をつめた文書を返す（<style> と <script> も残る）
 *   - convertStylesToInlineCss() は <body> の中身だけを <div style=""> で包み、<script> を消す
 *
 * 正規表現のコンパイル失敗などの警告（PHP の E_WARNING）は今の動作の一部なので、@ で抑える。
 *
 * InStyle が呼ぶ decode_html()・php7_count() は tests/bootstrap.php が読む include/utils/utils.php にある。
 * simple_html_dom を読み込むため、別プロセスで動かす。
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class InStyleTest extends TestCase
{
    private const FIXTURES = __DIR__ . '/fixtures/instyle/';

    protected function setUp(): void
    {
        $root = dirname(__DIR__, 3);
        require_once $root . '/include/simplehtmldom/simple_html_dom.php';
        require_once $root . '/libraries/InStyle/InStyle.php';
    }

    private static function fixture(string $name): string
    {
        $contents = file_get_contents(self::FIXTURES . $name);
        self::assertIsString($contents, $name . ' を読めない');

        return $contents;
    }

    public function testConvertReturnsDocumentWithoutInlining(): void
    {
        $output = @(new InStyle())->convert(self::fixture('template.html'));

        self::assertSame(self::fixture('template.convert.html'), $output);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function inlineProvider(): array
    {
        return [
            'メールテンプレート' => ['template.html', 'template.inline.html'],
            '署名' => ['signature.html', 'signature.inline.html'],
            'HTML でない文字列はそのまま' => ['plain.txt', 'plain.inline.txt'],
        ];
    }

    #[DataProvider('inlineProvider')]
    public function testConvertStylesToInlineCss(string $input, string $expected): void
    {
        $output = @(new InStyle())->convertStylesToInlineCss(self::fixture($input));

        self::assertSame(self::fixture($expected), $output);
    }

    public function testRemovesMediaQueriesFromCss(): void
    {
        $instyle = new InStyle();

        self::assertSame('a{x:1}c{z:3}', self::removeMediaQueries($instyle, 'a{x:1}@media print{b{y:2}}c{z:3}'));
        // 閉じ括弧が欠けた @media は末尾まで消す（文字列の末尾を越えて読む警告が出る）
        self::assertSame('a{x:1}', @self::removeMediaQueries($instyle, 'a{x:1}@media screen{d{w:4}'));
        // { の無い @media はそのまま
        self::assertSame('a{x:1}@media', self::removeMediaQueries($instyle, 'a{x:1}@media'));
    }

    private static function removeMediaQueries(InStyle $instyle, string $css): mixed
    {
        // InStyle の PHPDoc が @param type $css（"type" という型名）になっているため
        // @phpstan-ignore argument.type
        return $instyle->findAndRemoveMediaQueries($css);
    }
}
