<?php

/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

namespace Tests\Unit\Settings\ExtensionStore;

use Michelf\Markdown;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 4) . '/libraries/PHPMarkdown/Michelf/Markdown.inc.php';

/**
 * 拡張ストアの説明文の表示（Settings_ExtensionStore_Extension_Model）で使う Markdown の変換結果を固定する。
 *
 * 期待値（fixtures/markdown/*.html）は、同梱していた michelf/php-markdown 1.4.1 の出力。
 * ライブラリを入れ替えたときに、出力が変わっていないことを確かめるためのテスト。
 */
class MarkdownTransformTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function fixtureProvider(): array
    {
        $cases = [];
        foreach (glob(__DIR__ . '/fixtures/markdown/*.md') ?: [] as $markdownFile) {
            $cases[basename($markdownFile, '.md')] = [$markdownFile];
        }
        return $cases;
    }

    #[DataProvider('fixtureProvider')]
    public function testTransformMatchesBundledOutput(string $markdownFile): void
    {
        $markdown = file_get_contents($markdownFile);
        $expected = file_get_contents(substr($markdownFile, 0, -3) . '.html');
        $this->assertIsString($markdown);
        $this->assertIsString($expected);

        $this->assertSame($expected, (new Markdown())->transform($markdown));
    }
}
