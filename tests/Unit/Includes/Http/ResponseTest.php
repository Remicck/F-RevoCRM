<?php

declare(strict_types=1);

namespace Tests\Unit\Includes\Http;

use PHPUnit\Framework\TestCase;
use Vtiger_Response;

require_once dirname(__DIR__, 4) . '/include/Zend/Json.php';
require_once dirname(__DIR__, 4) . '/includes/http/Response.php';

/**
 * 応答（includes/http/Response.php の Vtiger_Response）の特性テスト。
 * 結果・エラーの包み方と、出力の種類ごとの本文。ヘッダは CLI では送られないため本文だけを見る。
 */
final class ResponseTest extends TestCase
{
    private mixed $savedCspDomains = null;

    protected function setUp(): void
    {
        $this->savedCspDomains = $GLOBALS['csp_allowed_domains'] ?? null;
        $GLOBALS['csp_allowed_domains'] = null;
    }

    protected function tearDown(): void
    {
        $GLOBALS['csp_allowed_domains'] = $this->savedCspDomains;
    }

    private static function emitted(Vtiger_Response $response): string
    {
        ob_start();
        try {
            $response->emit();
        } finally {
            $output = ob_get_clean();
        }

        return is_string($output) ? $output : '';
    }

    public function test_結果はsuccessとresultで包む(): void
    {
        $response = new Vtiger_Response();
        $this->assertTrue($response->isJSON());
        $this->assertFalse($response->hasError());

        $response->setResult(['id' => 1]);
        $response->updateResult('name', 'x');
        $this->assertSame(['id' => 1, 'name' => 'x'], $response->getResult());
        $this->assertSame('{"success":true,"result":{"id":1,"name":"x"}}', self::emitted($response));
    }

    public function test_エラーはsuccessを偽にしてerrorで包む(): void
    {
        $response = new Vtiger_Response();
        $response->setResult(['ignored' => true]);
        // 文言を省くとコードを文言にも使う
        $response->setError('E001');

        $this->assertTrue($response->hasError());
        $this->assertSame(['code' => 'E001', 'message' => 'E001', 'title' => null], $response->getError());
        $this->assertSame(
            '{"success":false,"error":{"code":"E001","message":"E001","title":null}}',
            self::emitted($response)
        );
    }

    public function test_JSONPは関数名で包む(): void
    {
        $response = new Vtiger_Response();
        $response->setEmitJSONP('cb');
        $response->setResult(1);

        $this->assertFalse($response->isJSON());
        $this->assertSame('cb({"success":true,"result":1})', self::emitted($response));
    }

    public function test_そのままのJSONは包まない(): void
    {
        $response = new Vtiger_Response();
        $response->setEmitType(Vtiger_Response::EMIT_PURE_JSON);
        $response->setResult(['a' => 1]);
        $this->assertSame('{"a":1}', self::emitted($response));

        $response->setError(404, 'not found');
        $this->assertSame('{"error":{"code":404,"message":"not found","title":null}}', self::emitted($response));
    }

    public function test_テキストは文字列の結果をそのまま出し_それ以外は包む(): void
    {
        $response = new Vtiger_Response();
        $response->setEmitType(Vtiger_Response::$EMIT_JSONTEXT);
        $response->setResult('plain');
        $this->assertSame('plain', self::emitted($response));

        $response->setResult(['a' => 1]);
        $this->assertSame('{"success":true,"result":{"a":1}}', self::emitted($response));

        // 結果が無ければエラーを見る。エラーは setError で配列になるため包んで出す
        $empty = new Vtiger_Response();
        $empty->setEmitType(Vtiger_Response::$EMIT_JSONTEXT);
        $empty->setError('E', 'msg');
        $this->assertSame('{"success":false,"error":{"code":"E","message":"msg","title":null}}', self::emitted($empty));
    }

    public function test_HTMLと生の出力は結果をそのまま出す(): void
    {
        $response = new Vtiger_Response();
        $response->setEmitType(Vtiger_Response::$EMIT_HTML);
        $response->setResult('<p>x</p>');
        $this->assertSame('<p>x</p>', self::emitted($response));

        // 結果もエラーも無いときは、エラー（null）を var_export した文字列を出す
        $raw = new Vtiger_Response();
        $raw->setEmitType(Vtiger_Response::$EMIT_RAW);
        $this->assertSame('NULL', self::emitted($raw));

        $raw->setError('E', 'msg');
        $this->assertSame(var_export(['code' => 'E', 'message' => 'msg', 'title' => null], true), self::emitted($raw));
    }

    public function test_CSPヘッダは許可したドメインを足す(): void
    {
        $base = "Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval';"
            . " style-src 'self' 'unsafe-inline'; img-src 'self' data: blob:; font-src 'self'; connect-src 'self';"
            . " frame-src 'self'; frame-ancestors 'self'; form-action 'self'; base-uri 'self'";
        $this->assertSame($base, Vtiger_Response::buildCSPHeader());

        $GLOBALS['csp_allowed_domains'] = [
            'img-src' => ['https://img.example.com'],
            'frame-src' => ['https://a.example.com', 'https://b.example.com'],
            // 決まった指令以外は無視する
            'object-src' => ['https://ignored.example.com'],
        ];
        $header = Vtiger_Response::buildCSPHeader();
        $this->assertStringContainsString("img-src 'self' data: blob: https://img.example.com;", $header);
        $this->assertStringContainsString("frame-src 'self' https://a.example.com https://b.example.com;", $header);
        $this->assertStringNotContainsString('ignored', $header);
    }
}
