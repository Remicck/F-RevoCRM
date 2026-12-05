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

namespace Tests\Unit\Pdf;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;
use Smalot\PdfParser\Parser;
use TCPDF;

/**
 * PDF 出力（TCPDF）が使うフォント置き場 libraries/tcpdf/fonts/ の中身を固定する。
 *
 * TCPDF は K_PATH_FONTS（includes/Loader.php で libraries/tcpdf/fonts/ に固定）からしか
 * フォントを探さない。見積・受注・請求書などの PDF（vtlib/Vtiger/PDF、modules/Vtiger/helpers/PDF.php）
 * とレポートの PDF は日本語フォント ume-tgo4（梅ゴシック）を使い、PDF テンプレートの HTML は
 * font-family で TCPDF 標準のフォント（helvetica・times・courier・cid0jp など）を指定できる。
 *
 *   1  includes/Loader.php が K_PATH_FONTS を libraries/tcpdf/fonts/ にしている
 *   2  ume-tgo4 と、TCPDF（composer の tecnickcom/tcpdf）が同梱する全フォントの定義が置き場にある
 *   3  ume-tgo4 で書いた日本語を PDF から読み戻せ、フォントが埋め込まれる
 *   4  PDF テンプレートの HTML で標準フォントを指定しても PDF を作れる
 *
 * K_PATH_FONTS は TCPDF の読み込み時に決まる定数のため、テストごとに別プロセスで動かす。
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class TcpdfFontsTest extends TestCase
{
    private const FONTS_DIR = 'libraries/tcpdf/fonts/';

    private static function root(): string
    {
        return dirname(__DIR__, 3);
    }

    protected function setUp(): void
    {
        if (!defined('K_PATH_FONTS')) {
            define('K_PATH_FONTS', self::root() . '/' . self::FONTS_DIR);
        }
    }

    public function testLoaderPointsFontPathToLibrariesDirectory(): void
    {
        $loader = file_get_contents(self::root() . '/includes/Loader.php');
        self::assertIsString($loader);

        self::assertStringContainsString(
            "define('K_PATH_FONTS', \$root_directory.\"" . self::FONTS_DIR . "\");",
            $loader
        );
    }

    public function testFontDirectoryHasJapaneseFontAndAllTcpdfFonts(): void
    {
        $fontsDir = self::root() . '/' . self::FONTS_DIR;
        foreach (['ume-tgo4.php', 'ume-tgo4.z', 'ume-tgo4.ctg.z'] as $file) {
            self::assertFileExists($fontsDir . $file);
        }

        $tcpdfFonts = glob(self::root() . '/vendor/tecnickcom/tcpdf/fonts/*.php');
        self::assertNotFalse($tcpdfFonts);
        self::assertNotEmpty($tcpdfFonts);
        $missing = [];
        foreach ($tcpdfFonts as $definition) {
            if (!is_file($fontsDir . basename($definition))) {
                $missing[] = basename($definition);
            }
        }
        self::assertSame([], $missing, 'TCPDF のフォント定義が libraries/tcpdf/fonts/ に無い');
    }

    public function testJapaneseTextWithUmeGothicCanBeReadBack(): void
    {
        $pdf = new TCPDF();
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage();
        $pdf->SetFont('ume-tgo4', 'B', 12);
        $pdf->Write(0, '御見積書 株式会社テスト');
        $pdf->SetFont('ume-tgo4', '', 10);
        $pdf->writeHTML('<p>品名：ノートパソコン　数量：３台</p>');

        $output = (string) $pdf->Output('test.pdf', 'S');

        $document = (new Parser())->parseContent($output);
        $text = preg_replace('/\s+/u', '', $document->getText());
        self::assertIsString($text);
        self::assertStringContainsString('御見積書株式会社テスト', $text);
        self::assertStringContainsString('品名：ノートパソコン', $text);

        $fontNames = array_map(static fn ($font): string => (string) $font->getName(), $document->getFonts());
        self::assertNotEmpty(
            array_filter($fontNames, static fn (string $name): bool => stripos($name, 'ume') !== false),
            '梅ゴシックが埋め込まれていない: ' . implode(', ', $fontNames)
        );
    }

    /**
     * @return array<string, array{string}>
     */
    public static function standardFontProvider(): array
    {
        return [
            'helvetica' => ['helvetica'],
            'times' => ['times'],
            'courier' => ['courier'],
            'dejavusans' => ['dejavusans'],
            'freeserif' => ['freeserif'],
            'cid0jp' => ['cid0jp'],
            'kozminproregular' => ['kozminproregular'],
        ];
    }

    #[DataProvider('standardFontProvider')]
    public function testTemplateCanUseStandardFont(string $font): void
    {
        $pdf = new TCPDF();
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage();
        $pdf->SetFont('ume-tgo4', 'B');
        $pdf->writeHTML('<p style="font-family:' . $font . '">Invoice 12345</p>');

        $output = (string) $pdf->Output('test.pdf', 'S');
        self::assertStringStartsWith('%PDF-', $output);

        $text = (new Parser())->parseContent($output)->getText();
        self::assertStringContainsString('Invoice 12345', $text);
    }
}
