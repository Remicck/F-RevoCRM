<?php

declare(strict_types=1);

namespace Tests\Unit\Includes\Runtime;

use PHPUnit\Framework\TestCase;
use Tests\Support\CapturesPhpWarnings;
use Vtiger_Base_Model;

require_once dirname(__DIR__, 4) . '/includes/runtime/BaseModel.php';

/**
 * 全モデルの基底（includes/runtime/BaseModel.php の Vtiger_Base_Model）の特性テスト。
 * キーと値の保持、has / isEmpty の違い。
 */
final class BaseModelTest extends TestCase
{
    use CapturesPhpWarnings;

    public function test_値を入れて取り出す(): void
    {
        $model = new Vtiger_Base_Model(['a' => 1]);
        $this->assertSame(1, $model->get('a'));
        $this->assertNull($model->get('missing'));

        $this->assertSame($model, $model->set('b', 'x'));
        $this->assertSame(['a' => 1, 'b' => 'x'], $model->getData());

        $model->setData(['c' => 3]);
        $this->assertSame(['c' => 3], $model->getData());
        $this->assertNull($model->get('a'));
    }

    public function test_nullの値はgetではnullでもhasは真(): void
    {
        $model = new Vtiger_Base_Model(['n' => null, 'zero' => '0', 'empty' => '']);

        // get は isset で見るため、null を入れたキーと無いキーは区別できない
        $this->assertNull($model->get('n'));
        // has は array_key_exists で見るため、null でもキーがあれば真
        $this->assertTrue($model->has('n'));
        $this->assertFalse($model->has('missing'));

        // isEmpty は PHP の empty と同じ: '0' や '' も空
        $this->assertTrue($model->isEmpty('n'));
        $this->assertTrue($model->isEmpty('zero'));
        $this->assertTrue($model->isEmpty('empty'));
        $this->assertTrue($model->isEmpty('missing'));
        $this->assertFalse((new Vtiger_Base_Model(['v' => 'x']))->isEmpty('v'));
    }

    public function test_今の動作_getRawは宣言の無いプロパティを読んでnullを返す(): void
    {
        $model = new Vtiger_Base_Model(['a' => 1]);

        // 今の動作（実バグ）: rawData はどこでも宣言・設定されておらず、未定義のプロパティを読む警告を出して null を返す
        [$value, $warnings] = $this->captureWarnings(static fn (): mixed => $model->getRaw('a'));
        // 本体の PHPDoc は戻り値を「Raw」というクラスとしており、assertNull は型の上で常に偽と見なされるため、文字列にして比べる
        $this->assertSame('NULL', var_export($value, true));
        $this->assertSame(['Undefined property: Vtiger_Base_Model::$rawData', 'Trying to access array offset on null'], $warnings);
    }
}
