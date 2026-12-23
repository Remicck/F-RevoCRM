<?php

declare(strict_types=1);

namespace Tests\Unit\Vtlib;

use PHPUnit\Framework\TestCase;
use Vtiger_PDF_TCPDF;

require_once dirname(__DIR__, 3) . '/vtlib/Vtiger/PDF/TCPDF.php';

/**
 * Composer 管理の tecnickcom/tcpdf 標準フォントと、
 * assets/fonts/tcpdf/ に配置されたカスタム日本語フォント (ume-tgo4) の併用を検証する。
 */
final class PdfTcpdfCustomFontTest extends TestCase
{
    public function testCustomJapaneseFontAndStandardFontGenerateValidPdf(): void
    {
        $pdf = new Vtiger_PDF_TCPDF();
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage();

        // カスタム日本語フォント (通常・太字)
        $pdf->SetFont('ume-tgo4', '', 10);
        $pdf->Write(0, '日本語テスト通常');
        $pdf->SetFont('ume-tgo4', 'B', 12);
        $pdf->Write(0, '日本語テスト太字');

        // Composer 管理の TCPDF 標準フォント
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Write(0, 'Standard Helvetica');

        $binary = $pdf->Output('test.pdf', 'S');

        $this->assertIsString($binary);
        $this->assertStringStartsWith('%PDF-', $binary);
        $this->assertGreaterThan(1000, strlen($binary));
    }
}
