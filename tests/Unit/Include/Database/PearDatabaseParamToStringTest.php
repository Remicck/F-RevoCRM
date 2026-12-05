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

use Error;
use PearDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use stdClass;

// PearDatabase は tests/bootstrap.php が読み込む

/**
 * SQL のパラメータをログ用の文字列にする PearDatabase::paramToString()。
 * implode() に渡したときと同じ文字列になることを確かめる。
 */
class PearDatabaseParamToStringTest extends TestCase
{
    /**
     * @return array<string, array{bool|float|int|string|null}>
     */
    public static function scalarProvider(): array
    {
        return [
            '文字列' => ['abc'],
            '空文字' => [''],
            '整数' => [123],
            '負の整数' => [-5],
            '小数' => [1.5],
            '整数の float' => [2.0],
            'true' => [true],
            'false' => [false],
            'null' => [null],
        ];
    }

    #[DataProvider('scalarProvider')]
    public function test_implodeと同じ文字列になる(bool|float|int|string|null $value): void
    {
        $this->assertSame(implode(',', [$value]), PearDatabase::paramToString($value));
    }

    public function test_文字列にできるオブジェクトは文字列にする(): void
    {
        $value = new \SimpleXMLElement('<v>xml</v>');

        $this->assertSame('xml', PearDatabase::paramToString($value));
    }

    public function test_文字列にできないオブジェクトはimplodeと同じくErrorにする(): void
    {
        $this->expectException(Error::class);
        $this->expectExceptionMessage('Object of class stdClass could not be converted to string');

        PearDatabase::paramToString(new stdClass());
    }

    public function test_パラメータの一覧をimplodeしたときと同じログになる(): void
    {
        $params = ['a', 1, null, 2.5, true];

        $this->assertSame(
            implode(',', $params),
            implode(',', array_map([PearDatabase::class, 'paramToString'], $params))
        );
    }
}
