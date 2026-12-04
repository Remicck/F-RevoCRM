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

use RuntimeException;

/**
 * Google API クライアント（Google_Client）の HTTP 通信を差し替え、実際の Google に接続せずに
 * 決めた応答を返す。送ったリクエストは版によらない形（メソッド・URL・クエリ・JSON 本文・
 * Authorization ヘッダ）で記録する。
 *
 * 同梱の google-api-php-client 1.1.1 では Google_IO_Abstract を差し替える。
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
     * ライブラリを読み込む。1.1.1 は composer の autoload に無いため、コネクタと同じファイルを読む。
     */
    public static function loadLibrary(): void
    {
        $root = dirname(__DIR__, 2);
        require_once $root . '/libraries/google-api-php-client/src/Google/Client.php';
        require_once $root . '/libraries/google-api-php-client/src/Google/Service/Calendar.php';
    }

    /**
     * @param list<array{int, array<mixed>|null}> $responses 返す応答を順に並べたもの。本文が null なら空の本文を返す
     */
    public static function install(\Google_Client $client, array $responses): self
    {
        $mock = new self($responses);
        // 1.1.1 は既定でファイルに応答をキャッシュする。テストの結果がキャッシュに左右されないよう外す。
        $client->setCache(new \Google_Cache_Null($client));
        $client->setIo(new class ($client, $mock) extends \Google_IO_Abstract {
            public function __construct(\Google_Client $client, private GoogleApiHttpMock $mock)
            {
                parent::__construct($client);
            }

            /**
             * 1.1.1 の PHPDoc は Google_Http_Request を返すと書くが、実際の実装（Google_IO_Curl など）は
             * 本文・ヘッダ・ステータスの配列を返し、Google_IO_Abstract::makeRequest() もそれを読む。
             *
             * @return array{string, array<string, string>, int}
             */
            public function executeRequest(\Google_Http_Request $request): array // @phpstan-ignore method.childReturnType
            {
                /** @var mixed $authorization PHPDoc は array|bool だが、実際はヘッダの文字列か false */
                $authorization = $request->getRequestHeader('authorization');
                [$status, $body] = $this->mock->handle(
                    (string) $request->getRequestMethod(),
                    (string) $request->getUrl(),
                    (string) $request->getPostBody(),
                    is_string($authorization) ? $authorization : ''
                );
                return [$body, ['content-type' => 'application/json; charset=UTF-8'], $status];
            }

            /**
             * @param mixed $options
             */
            public function setOptions($options): void
            {
            }

            /**
             * @param mixed $timeout
             */
            public function setTimeout($timeout): void
            {
            }

            public function getTimeout(): int // @phpstan-ignore method.childReturnType (1.1.1 の PHPDoc の型が誤り)
            {
                return 0;
            }

            protected function needsQuirk(): bool
            {
                return false;
            }
        });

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
