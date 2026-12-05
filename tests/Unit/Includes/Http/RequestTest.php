<?php

declare(strict_types=1);

namespace Tests\Unit\Includes\Http;

use PHPUnit\Framework\TestCase;
use Vtiger_Request;

require_once dirname(__DIR__, 4) . '/include/Zend/Json.php';
require_once dirname(__DIR__, 4) . '/includes/http/Request.php';

/**
 * リクエスト（includes/http/Request.php の Vtiger_Request）の特性テスト。
 * 値の取り出し（既定値・JSON の解釈・無害化）と、モジュール名・戻り先 URL の組み立て。
 */
final class RequestTest extends TestCase
{
    /** @var array<string, mixed> */
    private array $savedRequest = [];

    protected function setUp(): void
    {
        $this->savedRequest = $_REQUEST;
    }

    protected function tearDown(): void
    {
        $_REQUEST = $this->savedRequest;
    }

    public function test_値と既定値(): void
    {
        $request = new Vtiger_Request(['a' => 'x', 'empty' => '']);

        $this->assertSame('x', $request->get('a'));
        $this->assertSame('', $request->get('missing'));
        $this->assertSame('def', $request->get('missing', 'def'));
        // has は isset で見るため、空文字でもキーがあれば真
        $this->assertTrue($request->has('empty'));
        $this->assertFalse($request->has('missing'));
        $this->assertTrue($request->isEmpty('empty'));
        $this->assertFalse($request->isEmpty('a'));

        // setDefault は値が空文字のときに使う
        $request->setDefault('empty', 'fallback');
        $this->assertSame('fallback', $request->get('empty'));
    }

    public function test_ArrayAccessで読み書きする(): void
    {
        $request = new Vtiger_Request([]);
        $request['a'] = 'x';

        $this->assertTrue(isset($request['a']));
        $this->assertSame('x', $request['a']);
        // 今の動作: unset は無視する
        unset($request['a']);
        $this->assertSame('x', $request['a']);
    }

    public function test_角括弧か波括弧で始まる文字列はJSONとして読む(): void
    {
        $request = new Vtiger_Request([
            'list' => '[1,2]',
            'map' => '{"k":"v"}',
            'broken' => '[not json',
        ]);

        // 今の動作: 読んだ後に無害化（vtlib_purify）を通すため、数値も文字列になる
        $this->assertSame(['1', '2'], $request->get('list'));
        $this->assertSame(['k' => 'v'], $request->get('map'));
        // JSON として読めなければ文字列のまま
        $this->assertSame('[not json', $request->get('broken'));
    }

    public function test_値は無害化して返し_getAllRawはそのまま返す(): void
    {
        $request = new Vtiger_Request(['html' => '<b>x</b><script>alert(1)</script>']);

        $this->assertSame('<b>x</b>', $request->get('html'));
        $this->assertSame(['html' => '<b>x</b>'], $request->getAll());
        $this->assertSame(['html' => '<b>x</b><script>alert(1)</script>'], $request->getAllRaw());
    }

    public function test_getRawは生の値を優先する(): void
    {
        $request = new Vtiger_Request(['a' => 'clean'], ['a' => 'raw']);

        $this->assertSame('raw', $request->getRaw('a'));
        $this->assertSame('', $request->getRaw('missing'));
        $this->assertSame('d', $request->getRaw('missing', 'd'));
    }

    public function test_真偽はtrueの文字列だけを真とする(): void
    {
        $request = new Vtiger_Request(['t' => 'TRUE', 'one' => '1', 'f' => 'false']);

        $this->assertTrue($request->getBoolean('t'));
        $this->assertFalse($request->getBoolean('one'));
        $this->assertFalse($request->getBoolean('f'));
        $this->assertTrue($request->getBoolean('missing', 'true'));
    }

    public function test_モジュール名は親を付けて返せる(): void
    {
        $request = new Vtiger_Request(['module' => 'Users', 'parent' => 'Settings', 'mode' => 'edit']);

        $this->assertSame('Users', $request->getModule());
        $this->assertSame('Settings:Users', $request->getModule(false));
        $this->assertSame('edit', $request->getMode());
        $this->assertSame('Accounts', (new Vtiger_Request(['module' => 'Accounts']))->getModule(false));
    }

    public function test_操作とセッションは先頭に下線の付いたキーを優先する(): void
    {
        $this->assertSame('a', (new Vtiger_Request(['_operation' => 'a', 'operation' => 'b']))->getOperation());
        $this->assertSame('b', (new Vtiger_Request(['operation' => 'b']))->getOperation());
        $this->assertSame('s', (new Vtiger_Request(['session' => 's']))->getSession());
    }

    public function test_setGlobalはREQUESTにも入れる(): void
    {
        $request = new Vtiger_Request([]);
        $request->setGlobal('k', 'v');

        $this->assertSame('v', $request->get('k'));
        $this->assertSame('v', $_REQUEST['k']);
    }

    public function test_戻り先URLはreturnで始まる値から作る(): void
    {
        $request = new Vtiger_Request([
            'returnmodule' => 'Accounts',
            'returnview' => 'List',
            'returnpage' => '/',
            'returnsearch_params' => '""',
            'returnrecord' => '',
            'module' => 'Contacts',
        ]);

        // 空・'/'・空の検索条件（""）は外す
        $this->assertSame('module=Accounts&view=List', $request->getReturnURL());
    }

    public function test_IDの形でない値は受け付けない(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Bad Request');
        new Vtiger_Request(['record' => '1 OR 1=1']);
    }
}
