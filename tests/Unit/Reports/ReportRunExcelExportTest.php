<?php

declare(strict_types=1);

namespace Tests\Unit\Reports;

use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PHPUnit\Framework\TestCase;
use ReportRun;

require_once dirname(__DIR__, 2) . '/Support/VtigerActionTestSupport.php';
require_once dirname(__DIR__, 3) . '/modules/Reports/ReportRun.php';

/**
 * PHPExcel から phpoffice/phpspreadsheet へ移行した ReportRun::writeReportToExcelFile() を検証する。
 */
final class ReportRunExcelExportTest extends TestCase
{
    private string $tempFile;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tempFile = sys_get_temp_dir() . '/frevocrm_report_test_' . bin2hex(random_bytes(4)) . '.xlsx';
    }

    protected function tearDown(): void
    {
        if (is_file($this->tempFile)) {
            @unlink($this->tempFile);
        }
        parent::tearDown();
    }

    public function testWritesValidXlsxWithHeadersTypedCellsStylesAndTotals(): void
    {
        $reportRun = new class () extends ReportRun {
            public function __construct()
            {
                $this->primarymodule = 'Accounts';
            }

            /** @return array<string, mixed>|list<array<string, string>> */
            public function GenerateReport(
                mixed $outputformat,
                mixed $filterlist,
                mixed $directOutput = false,
                mixed $sharedReport = false,
                mixed $printReport = false,
                mixed $exportType = ''
            ): array {
                if ($outputformat === 'PDF') {
                    return [
                        'data' => [
                            [
                                '顧客名' => ['value' => '株式会社テスト', 'type' => 'string'],
                                '金額' => ['value' => '12500', 'type' => 'currency'],
                                'ACTION' => ['value' => 'ignore', 'type' => 'string'],
                            ],
                            [
                                '顧客名' => ['value' => '00123', 'type' => 'string'],
                                '金額' => ['value' => '3000.5', 'type' => 'double'],
                                'ACTION' => ['value' => 'ignore', 'type' => 'string'],
                            ],
                        ],
                    ];
                }

                return [
                    [
                        'Accounts_Amount_SUM' => '15500.5',
                        'sumcount' => '2',
                    ],
                ];
            }
        };

        $GLOBALS['currentModule'] = 'Reports';
        $GLOBALS['current_language'] = 'ja_jp';

        $reportRun->writeReportToExcelFile($this->tempFile);

        $this->assertFileExists($this->tempFile);

        $spreadsheet = IOFactory::load($this->tempFile);
        $sheet = $spreadsheet->getActiveSheet();

        // ヘッダ行と背景色スタイル (E1E0F7)
        $this->assertSame('顧客名', $sheet->getCell('A1')->getValue());
        $this->assertSame('金額', $sheet->getCell('B1')->getValue());
        $this->assertNull($sheet->getCell('C1')->getValue()); // ACTION 列はスキップされる
        $this->assertSame(Fill::FILL_SOLID, $sheet->getStyle('A1')->getFill()->getFillType());
        $this->assertSame('E1E0F7', strtoupper($sheet->getStyle('A1')->getFill()->getStartColor()->getRGB()));

        // データ行（先頭ゼロの文字列型保持 & 数値型保持）
        $this->assertSame('株式会社テスト', $sheet->getCell('A2')->getValue());
        $this->assertSame(DataType::TYPE_NUMERIC, $sheet->getCell('B2')->getDataType());
        $this->assertEquals(12500, $sheet->getCell('B2')->getValue());

        $this->assertSame(DataType::TYPE_STRING, $sheet->getCell('A3')->getDataType());
        $this->assertSame('00123', $sheet->getCell('A3')->getValue());
        $this->assertEquals(3000.5, $sheet->getCell('B3')->getValue());

        // サマリ合計行 (row 5: ヘッダ, row 6: 値)
        $this->assertSame(Fill::FILL_SOLID, $sheet->getStyle('A5')->getFill()->getFillType());
        $this->assertEquals(15500.5, $sheet->getCell('A6')->getValue());
    }
}
