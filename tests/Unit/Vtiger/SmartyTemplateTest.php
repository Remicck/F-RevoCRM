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
use Vtiger_Viewer;

/**
 * 画面のテンプレート（composer の smarty/smarty と includes/runtime/Viewer.php の Vtiger_Viewer）の
 * 今の動作を固定する。Smarty を上げても動作が変わらないことを確かめるためのテスト。
 *
 *   1  layouts/v7 の全テンプレート（.tpl）が、Vtiger_Viewer の設定でコンパイルできる
 *   2  テンプレートでよく使う書き方（変数・修飾子・foreach・if・assign・function・include・
 *      登録したクラスの static メソッド・PHP の関数を修飾子として使うもの など）の出力
 *
 * コンパイルしたテンプレートは一時ディレクトリに書き、終わったら消す。
 * アプリのクラスを読み込むため、テストごとに別のプロセスで動かす。
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class SmartyTemplateTest extends TestCase
{
    private string $compileDir = '';

    protected function setUp(): void
    {
        $root = dirname(__DIR__, 3);
        require_once $root . '/includes/main/WebUI.php';
        $this->compileDir = sys_get_temp_dir() . '/frtest_smarty_' . getmypid() . '_' . bin2hex(random_bytes(4));
    }

    protected function tearDown(): void
    {
        if ($this->compileDir !== '' && is_dir($this->compileDir)) {
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($this->compileDir, \FilesystemIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($files as $file) {
                if ($file instanceof \SplFileInfo) {
                    $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
                }
            }
            rmdir($this->compileDir);
        }
    }

    private function viewer(): Vtiger_Viewer
    {
        $viewer = new Vtiger_Viewer();
        $viewer->setCompileDir($this->compileDir);

        return $viewer;
    }

    public function testAllLayoutTemplatesCompile(): void
    {
        $viewer = $this->viewer();
        $base = dirname(__DIR__, 3) . '/layouts/v7/';
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($base, \FilesystemIterator::SKIP_DOTS));
        $compiled = 0;
        $failed = [];
        foreach ($files as $file) {
            if (!$file instanceof \SplFileInfo || $file->getExtension() !== 'tpl') {
                continue;
            }
            $name = substr($file->getPathname(), strlen($base));
            try {
                $viewer->createTemplate($name)->compileTemplateSource();
                $compiled++;
            } catch (\Throwable $e) {
                $failed[$name] = get_class($e) . ': ' . $e->getMessage();
            }
        }

        self::assertSame([], $failed);
        self::assertGreaterThanOrEqual(700, $compiled);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function templateProvider(): array
    {
        return [
            'var' => ['{$A}|{$B.k}|{$C->p}', 'a|bk|prop'],
            'escape' => ['{$H|escape}|{$H|escape:"html"}|{$H|escape:"url"}|{$H|escape:"quotes"}|{$H|escape:"javascript"}', '&lt;a href=&quot;x&quot;&gt;O&#039;R &amp; &quot;q&quot;&lt;/a&gt;|&lt;a href=&quot;x&quot;&gt;O&#039;R &amp; &quot;q&quot;&lt;/a&gt;|%3Ca%20href%3D%22x%22%3EO%27R%20%26%20%22q%22%3C%2Fa%3E|<a href="x">O\\\'R & "q"</a>|<a href=\\"x\\">O\\\'R & \\"q\\"<\\/a>'],
            'default' => ['{$MISSING|default:"none"}|{$EMPTY|default:"e"}', 'none|e'],
            'foreach' => ['{foreach item=V key=K from=$ARR name=loop}{$K}={$V}{if $smarty.foreach.loop.last}.{else},{/if}{/foreach}', '0=a,1=b,2=c.'],
            'foreach2' => ['{foreach from=$ARR item=V}{$V@index}:{$V@iteration}:{$V@first}:{$V@last},{/foreach}', '0:1:1:,1:2::,2:3::1,'],
            'foreachempty' => ['{foreach from=$EMPTYARR item=V}{$V}{foreachelse}none{/foreach}', 'none'],
            'if' => ['{if $N gt 2 and $N lt 5}mid{elseif $N eq 5}five{else}other{/if}|{if !empty($ARR)}has{/if}|{if $A neq "x"}ne{/if}', 'mid|has|ne'],
            'assign' => ['{assign var=X value=$N+1}{$X}|{assign var="Y" value="lit"}{$Y}|{$Z = $N*2}{$Z}', '4|lit|6'],
            'modifiers' => ['{$ARR|@count}|{$S|upper}|{$S|lower}|{$S|truncate:5}|{$S|cat:"!"}|{$S|replace:"b":"X"}|{$S|strlen}|{$S|substr:1:2}|{$S|vtlib_purify}', '3|ABCDEFGH|abcdefgh|ab...|abcdefgh!|aXcdefgh|8|bc|abcdefgh'],
            'php7' => ['{php7_count($ARR)}|{"a,b"|explode:","|@count}|{implode("-",$ARR)}|{$ARR|json_encode}', '3|1|a-b-c|["a","b","c"]'],
            'static' => ['{Vtiger_Util_Helper::toSafeHTML("<b>")}|{Vtiger_Functions::jsonEncode($ARR)}', '&lt;b&gt;|["a","b","c"]'],
            'literal' => ['{literal}{not a tag}{/literal}|<script>var a = {ldelim}x:1{rdelim};</script>', '{not a tag}|<script>var a = {x:1};</script>'],
            'strip' => ["{strip}\n  <a>\n   b\n  </a>\n{/strip}", '<a>b</a>'],
            'function' => ['{function name=f p=1}[{$p}]{/function}{call name=f}{call name=f p=2}', '[1][2]'],
            'capture' => ['{capture name=c}cap{/capture}{$smarty.capture.c}', 'cap'],
            'math' => ['{$N+1}|{$N*1.5}|{$N%3}|{($N+1)/2}', '4|4.5|0|2'],
            'string' => ['{"a{$N}b"}|{\'a{$N}b\'}|{"`$A`x"}', 'a3b|a{$N}b|ax'],
            'array' => ['{$ARR[0]}|{$ARR.1}|{$B["k"]}|{$B[$KEY]}', 'a|b|bk|bk'],
            'nested' => ['{foreach from=$NESTED item=ROW}{foreach from=$ROW key=K item=V}{$K}{$V}{/foreach};{/foreach}', 'x1;y2;'],
            'date' => ['{"2026-01-02"|date_format:"%Y/%m/%d"}', '2026/01/02'],
            'section' => ['{section name=i loop=$ARR}{$ARR[i]}{/section}', 'abc'],
            'include' => ['{include file="string:inc"}|{include file="string:[{$A}]"}', 'inc|[a]'],
            'nofilter' => ['{$H nofilter}', '<a href="x">O\'R & "q"</a>'],
            'isset' => ['{if isset($A)}a{/if}{if isset($MISSING)}m{/if}', 'a'],
            'in_array' => ['{if in_array("b",$ARR)}yes{/if}', 'yes'],
            'ternary' => ['{($N > 1) ? "big" : "small"}', 'big'],
        ];
    }

    #[DataProvider('templateProvider')]
    public function testRender(string $template, string $expected): void
    {
        $viewer = $this->viewer();
        $object = new \stdClass();
        $object->p = 'prop';
        $viewer->assign([
            'A' => 'a',
            'B' => ['k' => 'bk'],
            'C' => $object,
            'H' => '<a href="x">O\'R & "q"</a>',
            'EMPTY' => '',
            'ARR' => ['a', 'b', 'c'],
            'EMPTYARR' => [],
            'N' => 3,
            'S' => 'abcdefgh',
            'KEY' => 'k',
            'NESTED' => [['x' => 1], ['y' => 2]],
        ]);

        $level = error_reporting(error_reporting() & ~E_DEPRECATED & ~E_USER_DEPRECATED);
        try {
            $output = $viewer->fetch('string:' . $template);
        } finally {
            error_reporting($level);
        }

        self::assertSame($expected, $output);
    }
}
