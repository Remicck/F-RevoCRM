<?php

declare(strict_types=1);

namespace Tests\Unit\Workflow;

use PHPUnit\Framework\TestCase;
use VTJsonCondition;

require_once dirname(__DIR__, 3) . '/modules/com_vtiger_workflow/VTJsonCondition.inc';

/**
 * ワークフローの条件の判定（modules/com_vtiger_workflow/VTJsonCondition.inc）のうち、
 * DB を使わない補助の関数の特性テスト。
 * 条件そのものの判定（checkCondition）は項目のメタ情報（vtws）を DB から読むため、ここでは扱わない。
 */
final class JsonConditionHelpersTest extends TestCase
{
    public function test_前方一致(): void
    {
        $condition = new VTJsonCondition();

        $this->assertTrue($condition->startsWith('abc', 'ab'));
        $this->assertFalse($condition->startsWith('abc', 'bc'));
        // 探す文字列の方が長ければ一致しない
        $this->assertFalse($condition->startsWith('a', 'ab'));
        // 空文字はいつも一致する
        $this->assertTrue($condition->startsWith('abc', ''));
        // バイト単位で比べる（マルチバイト文字も先頭のバイト列が同じなら一致）
        $this->assertTrue($condition->startsWith('日本語', '日本'));
    }

    public function test_後方一致(): void
    {
        $condition = new VTJsonCondition();

        $this->assertTrue($condition->endsWith('abc', 'bc'));
        $this->assertFalse($condition->endsWith('abc', 'ab'));
        $this->assertFalse($condition->endsWith('a', 'ab'));
        $this->assertTrue($condition->endsWith('abc', ''));
    }

    public function test_選択肢の値を分ける(): void
    {
        $condition = new VTJsonCondition();

        // 複数選択の区切り ' |##| ' があればそれで分ける
        $this->assertSame(['a', 'b'], $condition->getPicklistArray('a |##| b'));
        // 無ければカンマで分ける
        $this->assertSame(['a', 'b'], $condition->getPicklistArray('a,b'));
        $this->assertSame([''], $condition->getPicklistArray(''));
        // ' |##| ' があるときはカンマで分けない
        $this->assertSame(['a, b', 'c'], $condition->getPicklistArray('a, b |##| c'));
    }
}
