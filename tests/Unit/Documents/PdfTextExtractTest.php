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

namespace Tests\Unit\Documents;

use Documents_TextExtractor;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;
use TCPDF;

/**
 * ドキュメントの全文検索用の PDF の文字の取り出し（Documents_TextExtractor::extract() と
 * composer の smalot/pdfparser）の今の結果を固定する。
 *
 * TCPDF（composer の tecnickcom/tcpdf）で PDF を作り、取り出した文字を比べる。
 * どちらかのパッケージを上げたときに結果が変わらないことを確かめるための表。期待値は今の結果
 * （cid0jp のように文字化けするものも、直していない今の結果のまま）。
 *
 * TCPDF のフォント置き場（K_PATH_FONTS）は読み込み時に決まる定数のため、テストごとに別のプロセスで動かす。
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class PdfTextExtractTest extends TestCase
{
    protected function setUp(): void
    {
        require_once dirname(__DIR__, 3) . '/modules/Documents/utils/TextExtractor.php';
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function pdfProvider(): array
    {
        // 制御文字を含むため、バイト列（16 進）で書く
        $cid0jp = (string) hex2bin('c5a0c38b6c4266c3b800205408c5a008002000c2a500310030002c003000300030');

        return [
            'latin' => ['latin', 'Hello World Second line with spaces Powered by TCPDF (www.tcpdf.org)'],
            'pages' => ['pages', 'Page one Page two Powered by TCPDF (www.tcpdf.org)'],
            'japanese' => ['japanese', '御見積書 株式会社テスト 品名：ノートパソコン 数量：３台 Powered by TCPDF (www.tcpdf.org)'],
            'cid0jp（文字化けする）' => ['cid0jp', $cid0jp . ' Powered by TCPDF (www.tcpdf.org)'],
            'html' => ['html', 'Title A1 B1 A2 B2 Tail & end Powered by TCPDF (www.tcpdf.org)'],
            'empty' => ['empty', 'Powered by TCPDF (www.tcpdf.org)'],
        ];
    }

    private static function draw(TCPDF $pdf, string $case): void
    {
        switch ($case) {
            case 'latin':
                $pdf->AddPage();
                $pdf->SetFont('helvetica', '', 12);
                $pdf->Write(0, "Hello World\nSecond line  with  spaces");
                break;
            case 'pages':
                $pdf->SetFont('times', '', 12);
                $pdf->AddPage();
                $pdf->Write(0, 'Page one');
                $pdf->AddPage();
                $pdf->Write(0, 'Page two');
                break;
            case 'japanese':
                $pdf->AddPage();
                $pdf->SetFont('ume-tgo4', '', 12);
                $pdf->Write(0, "御見積書 株式会社テスト\n品名：ノートパソコン　数量：３台");
                break;
            case 'cid0jp':
                $pdf->AddPage();
                $pdf->SetFont('cid0jp', '', 12);
                $pdf->Write(0, '請求書 合計 ¥10,000');
                break;
            case 'html':
                $pdf->AddPage();
                $pdf->SetFont('dejavusans', '', 10);
                $pdf->writeHTML('<h1>Title</h1><table border="1"><tr><td>A1</td><td>B1</td></tr><tr><td>A2</td><td>B2</td></tr></table><p>Tail &amp; end</p>');
                break;
            default:
                $pdf->AddPage();
        }
    }

    #[DataProvider('pdfProvider')]
    public function testExtract(string $case, string $expected): void
    {
        $pdf = new TCPDF();
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        self::draw($pdf, $case);
        $file = tempnam(sys_get_temp_dir(), 'frtest_pdf');
        self::assertIsString($file);
        try {
            file_put_contents($file, (string) $pdf->Output('test.pdf', 'S'));
            self::assertSame($expected, Documents_TextExtractor::extract($file, 'application/pdf', 'test.pdf'));
            // MIME タイプが無くても拡張子で PDF と判断する
            self::assertSame($expected, Documents_TextExtractor::extract($file, '', 'TEST.PDF'));
        } finally {
            unlink($file);
        }
    }

    public function testBrokenPdfReturnsNull(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'frtest_pdf');
        self::assertIsString($file);
        try {
            file_put_contents($file, "%PDF-1.4\nbroken");
            self::assertNull(Documents_TextExtractor::extract($file, 'application/pdf', 'broken.pdf'));
        } finally {
            unlink($file);
        }
    }
}
