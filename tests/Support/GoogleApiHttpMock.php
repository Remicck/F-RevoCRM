<?php

/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

namespace Tests\Support;

use Google\Client;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Promise\Create;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use RuntimeException;

/**
 * Google API クライアント（Google_Client）の HTTP 通信を差し替え、実際の Google に接続せずに
 * 決めた応答を返す。送ったリクエストは版によらない形（メソッド・URL・クエリ・JSON 本文・
 * Authorization ヘッダ）で記録する。
 *
 * google/apiclient v2 では、Google\Client::setHttpClient() に Guzzle のハンドラを差し替えたクライアントを渡す。
 */
final class GoogleApiHttpMock
{
    /** @var list<array{int, array<mixed>|null}> まだ返していない応答（HTTP ステータス, JSON 本文） */
    private array $responses;

    /** @var list<array{method: string, url: string, path: string, query: array<mixed>, body: mixed, authorization: string}> */
    private array $requests = [];

    /**
     * @param list<array{int, array<mixed>|null}> $responses 返す応答を順に並べたもの。本文が null なら空の本文を返す
     */
    private function __construct(array $responses)
    {
        $this->responses = $responses;
    }

    /**
     * @param list<array{int, array<mixed>|null}> $responses 返す応答を順に並べたもの。本文が null なら空の本文を返す
     */
    public static function install(Client $client, array $responses): self
    {
        $mock = new self($responses);
        // Guzzle のハンドラ（スタックのいちばん内側）で受ける。ライブラリが積むミドルウェア
        // （アクセストークンの付与など）を通った後の、実際に送られるリクエストを記録できる。
        $handler = static function (RequestInterface $request, array $options) use ($mock): PromiseInterface {
            $request->getBody()->rewind();
            [$status, $body] = $mock->handle(
                $request->getMethod(),
                (string) $request->getUri(),
                $request->getBody()->getContents(),
                $request->getHeaderLine('Authorization')
            );
            /** @var PromiseInterface<ResponseInterface, mixed> $promise */
            $promise = Create::promiseFor(new Response($status, ['Content-Type' => 'application/json; charset=UTF-8'], $body));

            return $promise;
        };
        $client->setHttpClient(new GuzzleClient(['handler' => HandlerStack::create($handler), 'http_errors' => false]));

        return $mock;
    }

    /**
     * リクエストを記録し、次の応答を返す。
     *
     * @return array{int, string} HTTP ステータスと本文
     */
    public function handle(string $method, string $url, string $body, string $authorization): array
    {
        $query = [];
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
        $this->requests[] = [
            'method' => strtoupper($method),
            'url' => strtok($url, '?') ?: $url,
            'path' => (string) parse_url($url, PHP_URL_PATH),
            'query' => $query,
            'body' => $body === '' ? null : json_decode($body, true),
            'authorization' => $authorization,
        ];

        $response = array_shift($this->responses);
        if ($response === null) {
            throw new RuntimeException('想定していないリクエスト: ' . $method . ' ' . $url);
        }
        [$status, $json] = $response;
        return [$status, $json === null ? '' : (string) json_encode($json)];
    }

    /**
     * @return list<array{method: string, url: string, path: string, query: array<mixed>, body: mixed, authorization: string}>
     */
    public function requests(): array
    {
        return $this->requests;
    }

    /** まだ返していない応答の数 */
    public function remaining(): int
    {
        return count($this->responses);
    }
}
