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

namespace Tests\Unit\Include\Database;

use ADODB_mysqli;
use DateTime;
use PearDatabase;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use SimpleXMLElement;
use stdClass;
use TypeError;

// PearDatabase・ADOdb は tests/bootstrap.php が読み込む

/**
 * PearDatabase::quote() と formatDate() が ADOdb（ADODB_mysqli::qStr()・DBTimeStamp()）に渡す前に行う値の確認。
 * DB には接続しない（未接続の ADODB_mysqli を使う。qStr() は接続が無いと replaceQuote で引用符を置き換える）。
 */
class PearDatabaseQuoteFormatDateTest extends TestCase
{
    private function newDatabase(): PearDatabase
    {
        $db = (new ReflectionClass(PearDatabase::class))->newInstanceWithoutConstructor();
        $connection = ADONewConnection('mysqli');
        $this->assertInstanceOf(ADODB_mysqli::class, $connection);
        $db->database = $connection;
        return $db;
    }

    public function test_quoteはスカラーを引用符で囲む(): void
    {
        $db = $this->newDatabase();

        $this->assertSame("'abc'", $db->quote('abc'));
        $this->assertSame("'12'", $db->quote(12));
        $this->assertSame("'1.5'", $db->quote(1.5));
    }

    public function test_quoteはnullをNULLにする(): void
    {
        $this->assertSame('NULL', $this->newDatabase()->quote(null));
    }

    public function test_quoteは文字列にできるオブジェクトを文字列にする(): void
    {
        $this->assertSame("'xml'", $this->newDatabase()->quote(new SimpleXMLElement('<v>xml</v>')));
    }

    public function test_quoteは配列をmysqli_real_escape_stringと同じTypeErrorにする(): void
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage('mysqli_real_escape_string(): Argument #2 ($string) must be of type string, array given');

        $this->newDatabase()->quote(['a']);
    }

    public function test_quoteは文字列にできないオブジェクトをTypeErrorにする(): void
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage('must be of type string, stdClass given');

        $this->newDatabase()->quote(new stdClass());
    }

    public function test_formatDateは空の値をnullにする(): void
    {
        $db = $this->newDatabase();

        $this->assertSame('null', $db->formatDate(null));
        $this->assertSame('null', $db->formatDate(''));
        $this->assertSame('null', $db->formatDate([]));
    }

    public function test_formatDateはDateTimeを書式化する(): void
    {
        $db = $this->newDatabase();
        $date = new DateTime('2024-01-02 03:04:05');

        $this->assertSame("'2024-01-02 03:04:05'", $db->formatDate($date));
        $this->assertSame('2024-01-02 03:04:05', $db->formatDate($date, true));
    }

    public function test_formatDateは空でない配列をabsと同じTypeErrorにする(): void
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage('abs(): Argument #1 ($num) must be of type int|float, array given');

        $this->newDatabase()->formatDate(['2024-01-02']);
    }
}
