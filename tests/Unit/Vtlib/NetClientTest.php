<?php

declare(strict_types=1);

namespace Tests\Unit\Vtlib;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Vtiger_Net_Client;

require_once dirname(__DIR__, 3) . '/vtlib/Vtiger/Net/Client.php';

/**
 * PEAR HTTP_Request から guzzlehttp/guzzle へ移行した Vtiger_Net_Client を検証する。
 */
final class NetClientTest extends TestCase
{
    public function testDoGetAndDoPostFormAndRawBody(): void
    {
        /** @var list<array{request: Request, response: Response}> $history */
        $history = [];
        $mock = new MockHandler([
            new Response(200, [], 'get-ok'),
            new Response(200, [], 'post-form-ok'),
            new Response(201, [], '{"status":"created"}'),
        ]);
        $stack = HandlerStack::create($mock);
        $stack->push(Middleware::history($history));
        $guzzle = new Client(['handler' => $stack]);

        $client = new Vtiger_Net_Client('https://example.test/api', $guzzle);
        $client->setHeaders(['X-Custom' => 'value1']);

        $this->assertSame('get-ok', $client->doGet(['q' => 'crm'], 5));
        $this->assertFalse($client->wasError());

        $this->assertSame('post-form-ok', $client->doPost(['a' => '1', 'b' => '2'], 5));
        $this->assertFalse($client->wasError());

        $this->assertSame('{"status":"created"}', $client->doPost('{"raw":true}', 5));
        $this->assertFalse($client->wasError());

        $this->assertIsArray($history);
        $this->assertCount(3, $history);
        $this->assertSame('GET', $history[0]['request']->getMethod());
        $this->assertSame('q=crm', $history[0]['request']->getUri()->getQuery());
        $this->assertSame('value1', $history[0]['request']->getHeaderLine('X-Custom'));

        $this->assertSame('POST', $history[1]['request']->getMethod());
        $this->assertSame('a=1&b=2', (string) $history[1]['request']->getBody());

        $this->assertSame('POST', $history[2]['request']->getMethod());
        $this->assertSame('{"raw":true}', (string) $history[2]['request']->getBody());
    }

    public function testTransportExceptionSetsWasErrorAndReturnsFalse(): void
    {
        $mock = new MockHandler([
            new ConnectException('Connection timed out', new Request('GET', 'https://example.test/fail')),
        ]);
        $guzzle = new Client(['handler' => HandlerStack::create($mock)]);

        $client = new Vtiger_Net_Client('https://example.test/fail', $guzzle);
        $this->assertFalse($client->doGet());
        $this->assertTrue($client->wasError());
    }
}
