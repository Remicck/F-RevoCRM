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

namespace Tests\Integration\Reports;

use ReportRun;
use SimpleXMLElement;
use Tests\Support\ReportsTestCase;
use ZipArchive;

require_once dirname(__DIR__, 2) . '/Support/ReportsTestCase.php';

/**
 * レポートの Excel エクスポート — ReportRun::writeReportToExcelFile()
 *
 * 画面からの Excel エクスポートと定期レポート（cron）の添付ファイルが使う。
 * Excel を書き出すライブラリを入れ替えても、利用者に見える内容（シート数・各セルの位置・値・
 * 文字列か数値か・ヘッダの塗りつぶし色）が変わらないことを固定する。
 *
 * レポートの集計（GenerateReport()）は差し替え、決まったデータを渡す。
 * 出力した xlsx はライブラリを使わず ZipArchive と SimpleXML で読む。
 */
final class ExcelExportTest extends ReportsTestCase
{
    private const MAIN_NS = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';

    /** ヘッダ行・合計のヘッダ行の塗りつぶし色 */
    private const HEADER_FILL = 'E1E0F7';

    private string $fileName = '';

    /** @var array<string, mixed> 退避した $GLOBALS */
    private array $savedGlobals = [];

    protected function setUp(): void
    {
        parent::setUp();
        foreach (['currentModule', 'current_language'] as $name) {
            $this->savedGlobals[$name] = $GLOBALS[$name] ?? null;
        }
        $GLOBALS['currentModule'] = 'Reports';
        $GLOBALS['current_language'] = 'ja_jp';
        $this->fileName = (string) tempnam(sys_get_temp_dir(), 'frevo_xlsx_');
    }

    protected function tearDown(): void
    {
        if ($this->fileName !== '' && is_file($this->fileName)) {
            unlink($this->fileName);
        }
        foreach ($this->savedGlobals as $name => $value) {
            $GLOBALS[$name] = $value;
        }
        parent::tearDown();
    }

    public function test_シートは1枚で_ヘッダ行_明細行_合計の位置が変わらない(): void
    {
        $sheet = $this->export();

        self::assertSame(1, $sheet['sheetCount'], 'シートは1枚');
        self::assertSame(
            ['A1', 'B1', 'C1', 'D1', 'E1', 'F1', 'G1',
                'A2', 'B2', 'C2', 'D2', 'E2', 'F2', 'G2',
                'A3', 'B3', 'C3', 'D3', 'E3', 'G3',
                'A5', 'B5', 'C5', 'D5', 'E5', 'F5', 'G5', 'H5', 'I5',
                'A6', 'B6', 'C6', 'E6',
                'A7', 'B7', 'C7', 'D7', 'E7'],
            array_keys($sheet['cells']),
            '値のあるセルの位置（1行目がヘッダ、2行目から明細、空行を1行挟んで合計）'
        );
    }

    public function test_ヘッダ行は文字列で_塗りつぶし色が付き_操作列は出力しない(): void
    {
        $cells = $this->export()['cells'];

        $expected = [
            'A1' => '案件名',
            'B1' => '金額',
            'C1' => '確度',
            'D1' => '案件番号',
            'E1' => '数量',
            'F1' => '<備考> & メモ',
            'G1' => '複数行',
        ];
        foreach ($expected as $ref => $value) {
            self::assertSame(['type' => 'string', 'value' => $value, 'fill' => self::HEADER_FILL], $cells[$ref] ?? null, $ref);
        }
        foreach ($cells as $cell) {
            self::assertNotSame('ACTION', $cell['value'], '操作列（ACTION）は出力しない');
            self::assertNotSame('-', $cell['value'], '操作列の値は出力しない');
        }
    }

    public function test_明細行は数値型の項目だけ数値で_それ以外は文字列のまま出力する(): void
    {
        $cells = $this->export()['cells'];

        $expected = [
            'A2' => ['type' => 'string', 'value' => '株式会社テスト & 商事', 'fill' => null],
            'B2' => ['type' => 'number', 'value' => 1234.5, 'fill' => null],
            'C2' => ['type' => 'number', 'value' => 12.5, 'fill' => null],
            'D2' => ['type' => 'string', 'value' => '00123', 'fill' => null],
            'E2' => ['type' => 'number', 'value' => 7.0, 'fill' => null],
            'F2' => ['type' => 'string', 'value' => 'メモ1', 'fill' => null],
            'G2' => ['type' => 'string', 'value' => "1行目\n2行目", 'fill' => null],
            'A3' => ['type' => 'string', 'value' => '日本語の案件（全角・半角ｶﾅ・𠮷）', 'fill' => null],
            'B3' => ['type' => 'number', 'value' => 0.0, 'fill' => null],
            'C3' => ['type' => 'number', 'value' => 0.0, 'fill' => null],
            'D3' => ['type' => 'string', 'value' => '0001', 'fill' => null],
            'E3' => ['type' => 'number', 'value' => -3.0, 'fill' => null],
            'G3' => ['type' => 'string', 'value' => '12345', 'fill' => null],
        ];
        foreach ($expected as $ref => $cell) {
            self::assertSame($cell, $cells[$ref] ?? null, $ref);
        }
        self::assertArrayNotHasKey('F3', $cells, '空文字は空のセルになる');
    }

    public function test_合計は空行を挟んで出力し_数値に見える値だけ数値になる(): void
    {
        $cells = $this->export()['cells'];

        $header = [
            'A5' => 'Field Names',
            'B5' => 'SUM',
            'C5' => 'AVG',
            'D5' => 'MIN',
            'E5' => 'MAX',
            'F5' => 'sumcount',
            'G5' => 'avgcount',
            'H5' => 'mincount',
            'I5' => 'maxcount',
        ];
        foreach ($header as $ref => $value) {
            self::assertSame(['type' => 'string', 'value' => $value, 'fill' => self::HEADER_FILL], $cells[$ref] ?? null, $ref);
        }

        $expected = [
            'A6' => ['type' => 'string', 'value' => '金額', 'fill' => null],
            'B6' => ['type' => 'number', 'value' => 1234.5, 'fill' => null],
            'C6' => ['type' => 'number', 'value' => 617.25, 'fill' => null],
            'E6' => ['type' => 'number', 'value' => 1234.5, 'fill' => null],
            'A7' => ['type' => 'string', 'value' => '数量', 'fill' => null],
            'B7' => ['type' => 'number', 'value' => 4.0, 'fill' => null],
            'C7' => ['type' => 'number', 'value' => 2.0, 'fill' => null],
            'D7' => ['type' => 'number', 'value' => -3.0, 'fill' => null],
            'E7' => ['type' => 'number', 'value' => 7.0, 'fill' => null],
        ];
        foreach ($expected as $ref => $cell) {
            self::assertSame($cell, $cells[$ref] ?? null, $ref);
        }
        self::assertArrayNotHasKey('D6', $cells, '空の集計値は空のセルになる');
    }

    /**
     * 決まったデータで writeReportToExcelFile() を実行し、出力した xlsx を読む
     *
     * @return array{sheetCount: int, cells: array<string, array{type: string, value: string|float, fill: string|null}>}
     */
    private function export(): array
    {
        $reportRun = $this->stubReportRun();

        // writeReportToExcelFile() は書き出しの前に ob_clean() を呼ぶため、専用のバッファを用意する
        ob_start();
        try {
            $reportRun->writeReportToExcelFile($this->fileName);
        } finally {
            ob_end_clean();
        }

        return $this->readXlsx($this->fileName);
    }

    private function stubReportRun(): ReportRun
    {
        return new class () extends ReportRun {
            /** DB のレポート定義は読まない */
            public function __construct()
            {
                $this->primarymodule = 'Potentials';
            }

            /**
             * @param string $outputformat
             * @param mixed $filtersql
             * @param bool $directOutput
             * @param int|false $startLimit
             * @param int|false $endLimit
             * @param string|false $operation
             * @return array<int|string, mixed>
             */
            public function GenerateReport($outputformat, $filtersql, $directOutput = false, $startLimit = false, $endLimit = false, $operation = false)
            {
                if ($outputformat === 'XLS') {
                    $counts = ['sumcount' => 1, 'avgcount' => 1, 'mincount' => 1, 'maxcount' => 1];

                    return [
                        ['Field Names' => '金額', 'Potentials_Amount_SUM' => '1234.50', 'Potentials_Amount_AVG' => '617.25', 'Potentials_Amount_MIN' => '', 'Potentials_Amount_MAX' => '1234.50'] + $counts,
                        ['Field Names' => '数量', 'Potentials_Qty_SUM' => '4', 'Potentials_Qty_AVG' => '2', 'Potentials_Qty_MIN' => '-3', 'Potentials_Qty_MAX' => '7'] + $counts,
                    ];
                }

                return ['data' => [
                    [
                        '案件名' => ['value' => '株式会社テスト &amp; 商事', 'type' => 'string'],
                        '金額' => ['value' => '1234.50', 'type' => 'currency'],
                        '確度' => ['value' => '12.5', 'type' => 'percentage'],
                        '案件番号' => ['value' => '00123', 'type' => 'string'],
                        'ACTION' => ['value' => '-', 'type' => ''],
                        '数量' => ['value' => '7', 'type' => 'integer'],
                        '&lt;備考&gt; &amp; メモ' => 'メモ1',
                        '複数行' => ['value' => "1行目\r\n2行目", 'type' => 'text'],
                    ],
                    [
                        '案件名' => ['value' => '日本語の案件（全角・半角ｶﾅ・𠮷）', 'type' => 'string'],
                        '金額' => ['value' => '', 'type' => 'currency'],
                        '確度' => ['value' => '0', 'type' => 'percentage'],
                        '案件番号' => ['value' => '0001', 'type' => 'string'],
                        'ACTION' => ['value' => '-', 'type' => ''],
                        '数量' => ['value' => '-3', 'type' => 'integer'],
                        '&lt;備考&gt; &amp; メモ' => '',
                        '複数行' => ['value' => '12345', 'type' => 'text'],
                    ],
                ]];
            }
        };
    }

    // ---- xlsx の読み取り（ライブラリに依存しない） -----------------------

    /**
     * 1枚目のシートのセルを「位置 => 型・値・塗りつぶし色」にして返す
     *
     * 文字列が空のセルは、セル自体が無いのと同じ見え方なので含めない。
     *
     * @return array{sheetCount: int, cells: array<string, array{type: string, value: string|float, fill: string|null}>}
     */
    private function readXlsx(string $fileName): array
    {
        $zip = new ZipArchive();
        self::assertTrue($zip->open($fileName) === true, 'xlsx（zip）として開けること');
        try {
            $workbook = $this->readXml($zip, 'xl/workbook.xml');
            $sheet = $this->readXml($zip, 'xl/worksheets/sheet1.xml');
            $styles = $this->readXml($zip, 'xl/styles.xml');
            $sharedStrings = $zip->locateName('xl/sharedStrings.xml') !== false
                ? $this->readSharedStrings($this->readXml($zip, 'xl/sharedStrings.xml'))
                : [];
        } finally {
            $zip->close();
        }

        $fills = $this->readCellFills($styles);

        $cells = [];
        foreach ($this->xpath($sheet, '//m:sheetData/m:row/m:c') as $c) {
            $ref = $this->attr($c, 'r');
            $t = $this->attr($c, 't');
            $children = $c->children(self::MAIN_NS);
            $hasValue = isset($children->v);
            $raw = $hasValue ? (string) $children->v : '';
            if ($t === 's') {
                $cell = ['type' => 'string', 'value' => $sharedStrings[(int) $raw] ?? ''];
            } elseif ($t === 'inlineStr') {
                $cell = ['type' => 'string', 'value' => $this->textOf($children->is)];
            } elseif ($t === 'str') {
                $cell = ['type' => 'string', 'value' => $raw];
            } elseif ($t === '' || $t === 'n') {
                if (!$hasValue) {
                    continue;
                }
                $cell = ['type' => 'number', 'value' => (float) $raw];
            } else {
                $cell = ['type' => $t, 'value' => $raw];
            }
            if ($cell['type'] === 'string' && $cell['value'] === '') {
                continue;
            }
            $cell['fill'] = $fills[(int) $this->attr($c, 's')] ?? null;
            $cells[$ref] = $cell;
        }

        return [
            'sheetCount' => count($this->xpath($workbook, '//m:sheets/m:sheet')),
            'cells' => $cells,
        ];
    }

    private function readXml(ZipArchive $zip, string $name): SimpleXMLElement
    {
        $content = $zip->getFromName($name);
        self::assertIsString($content, $name . ' があること');
        $xml = simplexml_load_string($content);
        self::assertInstanceOf(SimpleXMLElement::class, $xml, $name . ' が XML として読めること');

        return $xml;
    }

    /**
     * @return list<string>
     */
    private function readSharedStrings(SimpleXMLElement $xml): array
    {
        $strings = [];
        foreach ($this->xpath($xml, '/m:sst/m:si') as $si) {
            $strings[] = $this->textOf($si);
        }

        return $strings;
    }

    /**
     * セルの書式番号 => 単色の塗りつぶし色（RGB 6桁）。塗りつぶし無しは null
     *
     * @return list<string|null>
     */
    private function readCellFills(SimpleXMLElement $styles): array
    {
        $fills = [];
        foreach ($this->xpath($styles, '/m:styleSheet/m:fills/m:fill') as $fill) {
            $pattern = $fill->children(self::MAIN_NS)->patternFill;
            $color = null;
            if (isset($pattern) && $this->attr($pattern, 'patternType') === 'solid') {
                $color = strtoupper(substr($this->attr($pattern->children(self::MAIN_NS)->fgColor, 'rgb'), -6));
            }
            $fills[] = $color;
        }

        $cellFills = [];
        foreach ($this->xpath($styles, '/m:styleSheet/m:cellXfs/m:xf') as $xf) {
            $cellFills[] = $fills[(int) $this->attr($xf, 'fillId')] ?? null;
        }

        return $cellFills;
    }

    /** 名前空間の無い属性の値（children() で名前空間を選んだ要素は $el['x'] では読めない） */
    private function attr(?SimpleXMLElement $element, string $name): string
    {
        $attributes = $element?->attributes();

        return $attributes !== null ? (string) $attributes[$name] : '';
    }

    /** 文字列要素（si / is）の文字列。書式付き文字列（r/t）も連結する */
    private function textOf(?SimpleXMLElement $element): string
    {
        if ($element === null) {
            return '';
        }
        $text = '';
        foreach ($this->xpath($element, './m:t | ./m:r/m:t') as $t) {
            $text .= (string) $t;
        }

        return $text;
    }

    /**
     * @return list<SimpleXMLElement>
     */
    private function xpath(SimpleXMLElement $xml, string $path): array
    {
        $xml->registerXPathNamespace('m', self::MAIN_NS);
        $nodes = $xml->xpath($path);

        return is_array($nodes) ? array_values($nodes) : [];
    }
}
