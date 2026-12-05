<?php

declare(strict_types=1);

namespace Tests\Unit\Import\Models;

use Import_Reference_Model;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 4) . '/modules/Import/models/Reference.php';

/**
 * 参照項目のインポートの書式の解釈（Import_Reference_Model::parse()）のうち、
 * 値が空・null のときの動作を固定する。
 * 価格表のインポート（PriceBooks::isProductsExistInDB）は行の値（null がありうる）をそのまま渡す。
 */
final class ReferenceParseTest extends TestCase
{
    public function testNullは空文字と同じく空の結果になる(): void
    {
        $empty = ['module' => null, 'columns' => [], 'label' => null];

        $this->assertSame($empty, Import_Reference_Model::parse(null));
        $this->assertSame($empty, Import_Reference_Model::parse(''));
    }

    public function testモジュールとラベルを分ける(): void
    {
        $this->assertSame(
            ['module' => 'Products', 'columns' => [], 'label' => 'Widget'],
            Import_Reference_Model::parse('Products::::Widget'),
        );
    }
}
