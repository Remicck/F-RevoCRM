<?php

declare(strict_types=1);

namespace Tests\Unit\Webservices;

use DataTransform;
use EntityMeta;
use PHPUnit\Framework\TestCase;
use TrackableObject;

/**
 * DataTransform::sanitizeFields() が、配列のほか CRMEntity::$column_fields の TrackableObject も受け取り、
 * 値を書き換えて同じものを返すことの特性テスト（ワークフローの担当者の変更で getData() の値を渡している）。
 * 列の情報は EntityMeta のモックから返すので DB を使わない。
 */
final class DataTransformTrackableObjectTest extends TestCase
{
    private mixed $savedCharset = null;

    protected function setUp(): void
    {
        $root = dirname(__DIR__, 3);
        require_once $root . '/data/CRMEntity.php';
        require_once $root . '/include/Webservices/DataTransform.php';
        $this->savedCharset = $GLOBALS['default_charset'] ?? null;
        $GLOBALS['default_charset'] = 'UTF-8';
    }

    protected function tearDown(): void
    {
        $GLOBALS['default_charset'] = $this->savedCharset;
    }

    private function meta(): EntityMeta
    {
        $meta = $this->createMock(EntityMeta::class);
        $meta->method('getEntityId')->willReturn('11');
        $meta->method('getObectIndexColumn')->willReturn('accountid');

        return $meta;
    }

    public function test_TrackableObjectは値を書き換えて同じものを返す(): void
    {
        $row = new TrackableObject(['accountid' => '5', 'accountname' => 'A &amp; B']);

        $result = DataTransform::sanitizeFields($row, $this->meta());

        $this->assertSame($row, $result);
        $this->assertSame('11x5', $result['id']);
        // ID の列は id にしても残す（id 以外の列名のとき、id があると消すのは元から id があった場合だけ）
        $this->assertSame('5', $result['accountid']);
        $this->assertSame('A & B', $result['accountname']);
    }

    public function test_配列は書き換えた配列を返す(): void
    {
        $row = ['accountid' => '5', 'accountname' => 'A &amp; B', 'record_module' => 'Accounts'];

        $result = DataTransform::sanitizeFields($row, $this->meta());

        $this->assertSame(['accountid' => '5', 'accountname' => 'A & B', 'id' => '11x5'], $result);
    }
}
