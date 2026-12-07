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
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;

/**
 * 入力の HTML の無害化（include/utils/VtlibUtils.php の vtlib_purify()）の今の出力を固定する。
 *
 * vtlib_purify() は composer の ezyang/htmlpurifier（HTMLPurifier）で HTML を整え、そのあと
 * purifyHtmlEventAttributes() で on～ 属性などを消す。HTMLPurifier を上げても出力が変わらないことを
 * 確かめるための表。期待値は今の出力（直していない）。
 *
 * HTMLPurifier のインスタンスと結果をグローバル・static にためるため、テストごとに別のプロセスで動かす。
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class VtlibPurifyTest extends TestCase
{
    protected function setUp(): void
    {
        $root = dirname(__DIR__, 3);
        require_once $root . '/include/utils/VtlibUtils.php';
        require_once $root . '/include/utils/CommonUtils.php';
    }

    /**
     * @return list<array{string, string}>
     */
    public static function htmlProvider(): array
    {
        return [
            ['plain text', 'plain text'],
            ['a < b & c > d', 'a &lt; b & c &gt; d'],
            ['<b onclick="x()">bold</b>', '<b>bold</b>'],
            ['<script>alert(1)</script>after', 'after'],
            ['<a href="javascript:alert(1)">js</a>', '<a>js</a>'],
            ['<a href="https://example.com/?a=1&b=2" target="_blank">link</a>', '<a href="https://example.com/?a=1&b=2">link</a>'],
            ['<a href="mailto:a@example.com">m</a>', '<a href="mailto:a@example.com">m</a>'],
            ['<img src="data:image/png;base64,iVBORw0KGgo=" alt="x">', ''],
            ['<img src="x" onerror="alert(1)">', '<img src="x" alt="x" />'],
            ['<p style="color:red;position:absolute">styled</p>', '<p style="color:#FF0000;">styled</p>'],
            ['<div id="main" class="c">id</div>', '<div id="main" class="c">id</div>'],
            ['<iframe src="https://example.com"></iframe>', ''],
            ['<table><tr><td>1</td></tr></table>', '<table><tr><td>1</td></tr></table>'],
            ['<p>unclosed', '<p>unclosed</p>'],
            ['日本語<b>太字</b>😀', '日本語<b>太字</b>😀'],
            ['O\'Reilly "quoted"', 'O\'Reilly "quoted"'],
            ['<style>body{color:red}</style>text', 'text'],
            ['<!-- comment -->x', 'x'],
            ['<span style="font-family:\'MS Gothic\'">f</span>', '<span style="font-family:\'MS Gothic\';">f</span>'],
            ['<a href="ftp://example.com/f">ftp</a>', '<a href="ftp://example.com/f">ftp</a>'],
            ['<form action="x"><input name="a"></form>', ''],
            ['<svg onload="alert(1)"></svg>', ''],
            ['&lt;b&gt;escaped&lt;/b&gt;', '&lt;b&gt;escaped&lt;/b&gt;'],
            ['<u>u</u><i>i</i><s>s</s><br>', '<u>u</u><i>i</i><s>s</s><br />'],
        ];
    }

    #[DataProvider('htmlProvider')]
    public function testPurify(string $input, string $expected): void
    {
        self::assertSame($expected, vtlib_purify($input));
    }

    public function testArrayIsPurifiedRecursively(): void
    {
        self::assertSame(
            ['k' => '<b>a</b>', 'n' => ['y']],
            vtlib_purify(['k' => '<b onclick="x">a</b>', 'n' => ['<script>x</script>y']])
        );
    }

    public function testIgnoreSkipsPurifier(): void
    {
        self::assertSame('<script>x</script>', vtlib_purify('<script>x</script>', true));
    }
}
