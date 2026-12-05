<?php

declare(strict_types=1);

namespace Tests\Unit\Webservices;

use ADOFieldObject;
use PearDatabase;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;
use VTWS_PreserveGlobal;
use WebServiceException;
use WebserviceField;

/**
 * Webservices の共通処理（include/Webservices/Utils.php・WebserviceField.php・PreserveGlobal.php）のうち
 * DB を使わないものの特性テスト。bootstrap が include/utils/utils.php 経由で読み込み済み。
 */
final class WebservicesUtilsTest extends TestCase
{
    private mixed $savedFieldTypeMapping = null;

    private mixed $savedTableMeta = null;

    protected function setUp(): void
    {
        $mapping = new ReflectionProperty(WebserviceField::class, 'fieldTypeMapping');
        $this->savedFieldTypeMapping = $mapping->getValue();
        // uitype ごとのデータ型は vtiger_ws_fieldtype から読むため、テストの間だけ表を差し替える
        $mapping->setValue(null, [
            '10' => ['fieldtypeid' => '1', 'uitype' => '10', 'fieldtype' => 'reference'],
            '53' => ['fieldtypeid' => '2', 'uitype' => '53', 'fieldtype' => 'owner'],
        ]);
        // 既定値・NULL 可否はテーブルの列の情報（MetaColumns）から読むため、空の情報を入れて DB を使わないようにする
        $tableMeta = new ReflectionProperty(WebserviceField::class, 'tableMeta');
        $this->savedTableMeta = $tableMeta->getValue();
        $tableMeta->setValue(null, ['vtiger_account' => []]);
    }

    protected function tearDown(): void
    {
        (new ReflectionProperty(WebserviceField::class, 'tableMeta'))->setValue(null, $this->savedTableMeta);
        (new ReflectionProperty(WebserviceField::class, 'fieldTypeMapping'))->setValue(null, $this->savedFieldTypeMapping);
    }

    public function test_IDの組み立てと分解(): void
    {
        $this->assertSame('11x123', vtws_getId(11, 123));
        $this->assertSame('11x', vtws_getId('11', null));
        $this->assertSame(['11', '123'], vtws_getIdComponents('11x123'));
        // x が無ければ 1 要素、null は空文字の 1 要素
        $this->assertSame(['123'], vtws_getIdComponents('123'));
        $this->assertSame([''], vtws_getIdComponents(null));
    }

    public function test_パラメータを取り出してエスケープする(): void
    {
        $this->assertSame("O\\'Reilly", vtws_getParameter(['name' => "O'Reilly"], 'name'));
        // 配列は要素ごとにエスケープする
        $this->assertSame(["a\\'b", 'c'], vtws_getParameter(['list' => ["a'b", 'c']], 'list'));
        // 空の値（'' や '0'）は既定値にする
        $this->assertSame('def', vtws_getParameter(['name' => ''], 'name', 'def'));
        $this->assertSame('def', vtws_getParameter(['name' => '0'], 'name', 'def'));
    }

    /**
     * @param array<string, string|null> $overrides
     */
    private static function field(array $overrides = []): WebserviceField
    {
        $row = $overrides + [
            'uitype' => '1',
            'block' => '1',
            'tablename' => 'vtiger_account',
            'columnname' => 'accountname',
            'fieldname' => 'accountname',
            'fieldlabel' => 'Account Name',
            'displaytype' => '1',
            'masseditable' => '1',
            'presence' => '2',
            'isunique' => '0',
            'typeofdata' => 'V~M',
            'tabid' => '6',
            'fieldid' => '1',
        ];

        return WebserviceField::fromArray(PearDatabase::getInstance(), $row);
    }

    public function test_項目の定義を行から読む(): void
    {
        $field = self::field();

        $this->assertSame('accountname', $field->getFieldName());
        $this->assertSame('vtiger_account', $field->getTableName());
        $this->assertSame('Account Name', $field->getFieldLabelKey());
        $this->assertTrue($field->isMandatory());
        $this->assertTrue($field->getMassEditable());
        $this->assertFalse($field->isUnique());
        $this->assertSame('V', $field->getFieldType());
        // readonly の列が無ければ読み取り専用でない。defaultvalue の列が無ければ既定値なし
        $this->assertFalse($field->isReadOnly());
        $this->assertTrue(self::field(['readonly' => '1'])->isReadOnly());
        $this->assertFalse($field->hasDefault());
    }

    public function test_必須の判定(): void
    {
        $this->assertFalse(self::field(['typeofdata' => 'V~O'])->isMandatory());
        // uitype 4（自動採番）は typeofdata が M でも必須にしない
        $this->assertFalse(self::field(['uitype' => '4', 'typeofdata' => 'V~M'])->isMandatory());
    }

    public function test_既定値の列があれば既定値ありになる(): void
    {
        $field = self::field(['defaultvalue' => 'abc']);

        $this->assertTrue($field->hasDefault());
        $this->assertSame('abc', $field->getDefault());
    }

    /**
     * MetaColumns() が返す列の情報を作る（not_null などは ADODB_mysqli::MetaColumns() と同じく動的に足す）。
     *
     * @param array<string, bool|string> $properties
     */
    private static function column(string $name, array $properties): ADOFieldObject
    {
        // MetaColumns() と同じく宣言の無いプロパティを足すため、動的プロパティを許す子クラスで作る
        $column = new #[\AllowDynamicProperties] class () extends ADOFieldObject {
        };
        $column->name = $name;
        foreach ($properties as $property => $value) {
            $column->{$property} = $value;
        }

        return $column;
    }

    /**
     * @param array<string, bool|string> $properties
     */
    private static function useColumn(array $properties): void
    {
        (new ReflectionProperty(WebserviceField::class, 'tableMeta'))->setValue(null, [
            'vtiger_account' => ['accountname' => self::column('accountname', $properties)],
        ]);
    }

    public function test_列の既定値があれば列の情報から既定値を読む(): void
    {
        self::useColumn(['not_null' => true, 'binary' => false, 'has_default' => true, 'default_value' => 'xyz']);
        $field = self::field();

        $this->assertTrue($field->hasDefault());
        $this->assertSame('xyz', $field->getDefault());
        $this->assertFalse($field->isNullable());
    }

    public function test_列の既定値が無ければ既定値なし(): void
    {
        self::useColumn(['not_null' => false, 'binary' => false, 'has_default' => false]);
        $field = self::field();

        $this->assertFalse($field->hasDefault());
        $this->assertTrue($field->isNullable());
    }

    public function test_バイナリの列はhas_defaultが無く既定値なしとして扱う(): void
    {
        // ADODB_mysqli::MetaColumns() はバイナリの列に has_default を足さない
        self::useColumn(['not_null' => false, 'binary' => true]);
        $field = self::field();

        $this->assertFalse($field->hasDefault());
        $this->assertTrue($field->isNullable());
    }

    public function test_データ型はuitypeの表を優先しなければtypeofdataから決める(): void
    {
        $this->assertSame('reference', self::field(['uitype' => '10', 'typeofdata' => 'I~O'])->getFieldDataType());
        $this->assertSame('owner', self::field(['uitype' => '53', 'typeofdata' => 'V~M'])->getFieldDataType());

        $expected = [
            'E~O' => 'email',
            'N~O' => 'double',
            'NN~O' => 'double',
            'P~O' => 'password',
            'I~O' => 'integer',
            'V~O' => 'string',
            'X~O' => 'string',
        ];
        foreach ($expected as $typeOfData => $dataType) {
            $this->assertSame($dataType, self::field(['uitype' => '1', 'typeofdata' => $typeOfData])->getFieldDataType(), $typeOfData);
        }
    }

    public function test_項目IDで項目を探す(): void
    {
        $first = self::field(['fieldid' => '1']);
        $second = self::field(['fieldid' => '2', 'fieldname' => 'phone']);

        $this->assertSame($second, vtws_getFieldfromFieldId(2, [$first, $second]));
        $this->assertNull(vtws_getFieldfromFieldId(3, [$first, $second]));
    }

    public function test_グローバル変数を退避して戻す(): void
    {
        $GLOBALS['vtwsTestGlobal'] = 'original';
        try {
            $this->assertSame('changed', VTWS_PreserveGlobal::preserveGlobal('vtwsTestGlobal', 'changed'));
            $this->assertSame('changed', $GLOBALS['vtwsTestGlobal']);
            VTWS_PreserveGlobal::preserveGlobal('vtwsTestGlobal', 'changed again');

            VTWS_PreserveGlobal::restore('vtwsTestGlobal');
            $this->assertSame('changed', $GLOBALS['vtwsTestGlobal']);
            VTWS_PreserveGlobal::restore('vtwsTestGlobal');
            $this->assertSame('original', $GLOBALS['vtwsTestGlobal']);
            // 退避が空なら何もしない
            VTWS_PreserveGlobal::restore('vtwsTestGlobal');
            $this->assertSame('original', $GLOBALS['vtwsTestGlobal']);
        } finally {
            unset($GLOBALS['vtwsTestGlobal']);
        }
    }

    public function test_空の現在のユーザーは退避しない(): void
    {
        $saved = $GLOBALS['current_user'] ?? null;
        $GLOBALS['current_user'] = null;
        try {
            VTWS_PreserveGlobal::preserveGlobal('current_user', 'user');
            // null を退避していないため、戻しても 'user' のまま
            VTWS_PreserveGlobal::restore('current_user');
            $this->assertSame('user', $GLOBALS['current_user']);
        } finally {
            $GLOBALS['current_user'] = $saved;
        }
    }

    public function test_Webservicesの例外はコードとメッセージを持つ(): void
    {
        $exception = new WebServiceException('ACCESS_DENIED', 'Permission to perform the operation is denied');

        $this->assertInstanceOf(\Exception::class, $exception);
        $this->assertSame('ACCESS_DENIED', $exception->code);
        $this->assertSame('Permission to perform the operation is denied', $exception->getMessage());
    }
}
