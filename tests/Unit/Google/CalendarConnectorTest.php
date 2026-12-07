<?php

declare(strict_types=1);
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

namespace Tests\Unit\Google;

use Google_Calendar_Connector;
use Google_Calendar_Model;
use Google_Utils_Helper;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;
use Tests\Support\GoogleApiHttpMock;
use WSAPP_SyncRecordModel;

/**
 * Google カレンダー同期のコネクタ（modules/Google/connectors/Calendar.php）と
 * Google のイベントを読むモデル（modules/Google/models/Calendar.php）。
 *
 * Google API クライアントライブラリを入れ替えても、Google に送るリクエスト（メソッド・パス・
 * クエリ・JSON 本文・アクセストークン）と、Google の応答から取り出す値が変わらないことを固定する。
 * HTTP は Tests\Support\GoogleApiHttpMock で差し替え、実際の Google には接続しない。
 * DB を使う処理（同期時刻・選んだカレンダー・イベントとカレンダーの対応表）と、PHP 8 では
 * そのままでは読み込めない親クラス（WSAPP_TargetConnector）は tests/Support/GoogleCalendarTestStubs.php の
 * スタブに置き換える。
 *
 * 期待値は同梱していた google-api-php-client 1.1.1 の動作で決め、composer の google/apiclient v2 でも同じ結果になることを確かめた。
 */
#[RunTestsInSeparateProcesses]
final class CalendarConnectorTest extends TestCase
{
    private const API = 'https://www.googleapis.com/calendar/v3';

    private const TEAM_CALENDAR = 'team@group.calendar.google.com';

    private const TOKEN = 'ya29.first-token';

    /** @var \Google_Oauth2_Connector 実際は createOauthConnection() の代わりのオブジェクト */
    private object $oauth;

    /** @var array<string, string> putGoogleEventCalendarMap() に渡されたイベント ID => カレンダー ID */
    private array $savedEventCalendarMap = [];

    protected function setUp(): void
    {
        // vtiger の実行時と同じく、PHP の既定のタイムゾーンは DB と同じ UTC にする
        date_default_timezone_set('UTC');

        $root = dirname(__DIR__, 3);
        require_once $root . '/modules/WSAPP/synclib/models/SyncRecordModel.php';
        require_once $root . '/tests/Support/GoogleCalendarTestStubs.php';
        require_once $root . '/modules/Google/models/Calendar.php';
        // Calendar.php は閉じタグの後に空行があり、読み込むと改行を出力するため捨てる
        ob_start();
        require_once $root . '/modules/Google/connectors/Calendar.php';
        ob_end_clean();

        Google_Utils_Helper::reset();
        $this->savedEventCalendarMap = [];
        $this->oauth = $this->createOauthConnection(self::TOKEN);
    }

    // ---------------------------------------------------------------
    // カレンダーの一覧
    // ---------------------------------------------------------------

    public function test_カレンダーの一覧はnextPageTokenをたどって全ページ取得し_メインのカレンダーはprimaryと呼ぶ(): void
    {
        $connector = $this->createConnector();
        $http = $this->installHttp($connector, [
            [200, [
                'kind' => 'calendar#calendarList',
                'nextPageToken' => 'page-2',
                'items' => [
                    ['id' => 'taro@example.com', 'summary' => '山田 太郎', 'primary' => true],
                    ['id' => self::TEAM_CALENDAR, 'summary' => 'チームの予定'],
                ],
            ]],
            [200, [
                'kind' => 'calendar#calendarList',
                'items' => [
                    ['id' => 'ja.japanese#holiday@group.v.calendar.google.com', 'summary' => '日本の祝日'],
                ],
            ]],
        ]);

        self::assertSame(
            ['primary', self::TEAM_CALENDAR, 'ja.japanese#holiday@group.v.calendar.google.com'],
            $connector->pullCalendars(true)
        );

        $requests = $http->requests();
        self::assertCount(2, $requests);
        foreach ($requests as $request) {
            self::assertSame('GET', $request['method']);
            self::assertSame(self::API . '/users/me/calendarList', $request['url']);
            self::assertSame('Bearer ' . self::TOKEN, $request['authorization']);
            self::assertNull($request['body']);
        }
        self::assertSame([], $requests[0]['query'], '1 ページ目はクエリなし');
        self::assertSame(['pageToken' => 'page-2'], $requests[1]['query'], '2 ページ目は前の応答の nextPageToken を渡す');
    }

    public function test_カレンダーの一覧を詳細で取得すると_ID_名前_メインかどうかを返す(): void
    {
        $connector = $this->createConnector();
        $this->installHttp($connector, [
            [200, [
                'items' => [
                    ['id' => 'taro@example.com', 'summary' => '山田 太郎', 'primary' => true],
                    ['id' => self::TEAM_CALENDAR, 'summary' => 'チームの予定'],
                ],
            ]],
        ]);

        self::assertSame(
            [
                ['id' => 'taro@example.com', 'summary' => '山田 太郎', 'primary' => true],
                ['id' => self::TEAM_CALENDAR, 'summary' => 'チームの予定', 'primary' => null],
            ],
            $connector->pullCalendars()
        );
    }

    // ---------------------------------------------------------------
    // Google から取り込む（getCalendar）
    // ---------------------------------------------------------------

    public function test_イベントの取得は選んだカレンダーに対し_更新順_繰り返しを展開_前回の同期時刻以降で問い合わせる(): void
    {
        Google_Utils_Helper::$syncTime = '2026-11-30 15:00:00';
        Google_Utils_Helper::$selectedCalendar = self::TEAM_CALENDAR;
        $connector = $this->createConnector();
        $http = $this->installHttp($connector, [
            $this->calendarListResponse(),
            [200, ['kind' => 'calendar#events', 'items' => []]],
        ]);

        self::assertSame([], $connector->getCalendar(null, $this->createUser()));

        $requests = $http->requests();
        self::assertCount(2, $requests);
        self::assertSame('GET', $requests[1]['method']);
        self::assertSame(self::API . '/calendars/team%40group.calendar.google.com/events', $requests[1]['url']);
        self::assertSame(
            [
                'maxResults' => '100',
                'orderBy' => 'updated',
                'singleEvents' => 'true',
                'updatedMin' => '2026-11-30T15:00:00Z',
            ],
            $this->sorted($requests[1]['query'])
        );
        self::assertSame('Bearer ' . self::TOKEN, $requests[1]['authorization']);
        self::assertFalse($connector->moreRecordsExits());
        self::assertSame([['Calendar', false]], Google_Utils_Helper::$updatedSyncTimes, '取得したイベントが無ければ同期時刻は進めない');
        self::assertSame([], $this->savedEventCalendarMap);
    }

    public function test_選んだカレンダーが一覧に無ければprimaryから取得し_初回は同期時刻を付けない(): void
    {
        Google_Utils_Helper::$selectedCalendar = 'deleted@group.calendar.google.com';
        $connector = $this->createConnector();
        $http = $this->installHttp($connector, [
            $this->calendarListResponse(),
            [200, ['items' => []]],
        ]);

        $connector->getCalendar(null, $this->createUser());

        $requests = $http->requests();
        self::assertSame(self::API . '/calendars/primary/events', $requests[1]['url']);
        self::assertSame(
            ['maxResults' => '100', 'orderBy' => 'updated', 'singleEvents' => 'true'],
            $this->sorted($requests[1]['query'])
        );
    }

    public function test_取得したイベントは更新か削除かを付けて返し_最後の更新時刻の1秒後を次の同期時刻にする(): void
    {
        Google_Utils_Helper::$selectedCalendar = self::TEAM_CALENDAR;
        $connector = $this->createConnector();
        $http = $this->installHttp($connector, [
            $this->calendarListResponse(),
            [200, [
                'kind' => 'calendar#events',
                'nextPageToken' => 'next-events',
                'items' => [
                    $this->timedEvent('event-1', '2026-12-01T03:04:05.000Z'),
                    ['id' => 'event-2', 'status' => 'cancelled', 'updated' => '2026-12-02T10:20:30.123Z'],
                ],
            ]],
        ]);

        $records = $connector->getCalendar(null, $this->createUser());

        self::assertSame(['event-1', 'event-2'], array_keys($records));
        self::assertSame('update', $records['event-1']->getMode());
        self::assertSame('delete', $records['event-2']->getMode());
        self::assertSame('Events', $records['event-1']->getType());
        self::assertSame('event-1', $records['event-1']->getId());
        self::assertSame('2026-12-01 03:04:05', $records['event-1']->getModifiedTime());
        self::assertTrue($connector->moreRecordsExits(), 'nextPageToken があれば続きがある');
        self::assertSame([['Calendar', '2026-12-02 10:20:31']], Google_Utils_Helper::$updatedSyncTimes);
        self::assertSame(['event-1' => self::TEAM_CALENDAR, 'event-2' => self::TEAM_CALENDAR], $this->savedEventCalendarMap);
        self::assertCount(2, $http->requests(), '続きのページはこの呼び出しでは取らない');
    }

    public function test_Googleが410を返したら削除済みを含めない条件で取り直す(): void
    {
        Google_Utils_Helper::$syncTime = '2026-11-30 15:00:00';
        $connector = $this->createConnector();
        $http = $this->installHttp($connector, [
            $this->calendarListResponse(),
            [410, ['error' => [
                'code' => 410,
                'message' => 'Sync token is no longer valid, a full sync is required.',
                'errors' => [['domain' => 'global', 'reason' => 'fullSyncRequired', 'message' => 'Sync token is no longer valid, a full sync is required.']],
            ]]],
            [200, ['items' => [$this->timedEvent('event-1', '2026-12-01T03:04:05.000Z')]]],
        ]);

        $records = $connector->getCalendar(null, $this->createUser());

        self::assertSame(['event-1'], array_keys($records));
        $requests = $http->requests();
        self::assertCount(3, $requests);
        self::assertSame($requests[1]['url'], $requests[2]['url']);
        self::assertSame(
            ['maxResults' => '100', 'orderBy' => 'updated', 'showDeleted' => 'false', 'singleEvents' => 'true', 'updatedMin' => '2026-11-30T15:00:00Z'],
            $this->sorted($requests[2]['query'])
        );
        self::assertSame(0, $http->remaining());
    }

    public function test_アクセストークンが切れていれば更新し_新しいトークンで問い合わせる(): void
    {
        $this->setTokenExpired(true);
        $connector = $this->createConnector();
        $http = $this->installHttp($connector, [
            $this->calendarListResponse(),
            [200, ['items' => []]],
        ]);

        $connector->getCalendar(null, $this->createUser());

        foreach ($http->requests() as $request) {
            self::assertSame('Bearer ya29.refreshed-token', $request['authorization']);
        }
    }

    public function test_取り込み中に例外が起きたらpullは空の配列を返す(): void
    {
        $connector = $this->createConnector();
        $this->installHttp($connector, [
            [500, ['error' => ['code' => 500, 'message' => 'Backend Error']]],
        ]);

        self::assertSame([], $connector->pull(null, $this->createUser()));
    }

    // ---------------------------------------------------------------
    // Google のイベントから vtiger の値を取り出す（Google_Calendar_Model）
    // ---------------------------------------------------------------

    public function test_時刻付きのイベントは開始と終了をUTCの日付と時刻にする(): void
    {
        $event = $this->fetchEvent([
            'id' => 'event-1',
            'summary' => '打ち合わせ',
            'description' => "議題\n- 見積",
            'location' => '東京都千代田区',
            'updated' => '2026-12-01T03:04:05.000Z',
            'start' => ['dateTime' => '2026-12-10T08:30:00+09:00', 'timeZone' => 'Asia/Tokyo'],
            'end' => ['dateTime' => '2026-12-10T10:00:00+09:00', 'timeZone' => 'Asia/Tokyo'],
        ]);
        $user = $this->createUser();

        self::assertSame('2026-12-09', $event->getStartDate($user), '日本時間の朝は UTC では前日');
        self::assertSame('23:30:00', $event->getStartTimeUTC($user));
        self::assertSame('2026-12-10', $event->getEndDate($user));
        self::assertSame('01:00:00', $event->getEndTimeUTC($user));
        self::assertSame('打ち合わせ', $event->getSubject());
        self::assertSame('打ち合わせ', $event->getTitle());
        self::assertSame("議題\n- 見積", $event->getDescription());
        self::assertSame('東京都千代田区', $event->getWhere());
        self::assertSame('event-1', $event->getId());
        self::assertSame('2026-12-01 03:04:05', $event->getModifiedTime());
    }

    public function test_終日のイベントは日付の0時を利用者のタイムゾーンからUTCに直す(): void
    {
        $event = $this->fetchEvent([
            'id' => 'event-allday',
            'summary' => '社内イベント',
            'start' => ['date' => '2026-12-10'],
            'end' => ['date' => '2026-12-11'],
        ]);
        $user = $this->createUser();

        self::assertSame('2026-12-09', $event->getStartDate($user));
        self::assertSame('15:00:00', $event->getStartTimeUTC($user));
        self::assertSame('2026-12-10', $event->getEndDate($user));
        self::assertSame('15:00:00', $event->getEndTimeUTC($user));
    }

    public function test_参加者はメールアドレスの一覧にし_件名が無ければnullを返す(): void
    {
        $event = $this->fetchEvent([
            'id' => 'event-3',
            'start' => ['dateTime' => '2026-12-10T01:00:00Z'],
            'end' => ['dateTime' => '2026-12-10T02:00:00Z'],
            'attendees' => [
                ['email' => 'taro@example.com', 'responseStatus' => 'accepted', 'organizer' => true],
                ['email' => 'hanako@example.co.jp', 'displayName' => '佐藤 花子'],
            ],
        ]);

        self::assertSame(['taro@example.com', 'hanako@example.co.jp'], $event->getAttendees());
        self::assertNull($event->getTitle());
        self::assertNull($event->getSubject());
        self::assertNull($event->getDescription());
        self::assertNull($event->getWhere());
    }

    public function test_公開範囲はGoogleの指定を優先し_既定なら利用者のカレンダー共有設定で決める(): void
    {
        $user = $this->createUser();
        $privateUser = $this->createUser('private');
        $times = [
            'start' => ['dateTime' => '2026-12-10T01:00:00Z'],
            'end' => ['dateTime' => '2026-12-10T02:00:00Z'],
        ];

        self::assertSame('Private', $this->fetchEvent(['id' => 'a', 'visibility' => 'private'] + $times)->getVisibility($user));
        self::assertSame('Public', $this->fetchEvent(['id' => 'b', 'visibility' => 'public'] + $times)->getVisibility($privateUser));
        self::assertSame('Public', $this->fetchEvent(['id' => 'c', 'visibility' => 'default'] + $times)->getVisibility($user));
        self::assertSame('Private', $this->fetchEvent(['id' => 'd', 'visibility' => 'default'] + $times)->getVisibility($privateUser));
    }

    // ---------------------------------------------------------------
    // vtiger から Google へ送る（transformToTargetRecord / push）
    // ---------------------------------------------------------------

    public function test_新規の活動は選んだカレンダーにイベントとして登録する(): void
    {
        Google_Utils_Helper::$selectedCalendar = self::TEAM_CALENDAR;
        $connector = $this->createConnector();
        $http = $this->installHttp($connector, [
            $this->calendarListResponse(),
            [200, $this->timedEvent('created-1', '2026-12-04T00:00:00.000Z')],
        ]);
        $user = $this->createUser();

        $records = $connector->transformToTargetRecord([$this->vtigerEvent('create', [
            'subject' => '商談（𠮷野家）',
            'location' => '大阪市北区',
            'description' => "1行目\n2行目",
            'visibility' => 'Public',
            'date_start' => '2026-12-10',
            'time_start' => '01:00:00',
            'due_date' => '2026-12-10',
            'time_end' => '02:30:00',
        ])], $user);
        self::assertSame('create', $this->recordAt($records, 0)->getMode());
        self::assertSame('sync-key-1', $this->recordAt($records, 0)->getSyncIdentificationKey());
        self::assertSame(0, count($http->requests()), '新規の変換では Google に問い合わせない');

        $pushed = $connector->push($records, $user);

        $requests = $http->requests();
        self::assertCount(2, $requests);
        self::assertSame('POST', $requests[1]['method']);
        self::assertSame(self::API . '/calendars/team%40group.calendar.google.com/events', $requests[1]['url']);
        self::assertSame([], $requests[1]['query']);
        self::assertSame('Bearer ' . self::TOKEN, $requests[1]['authorization']);
        self::assertSame(
            [
                'description' => "1行目\n2行目",
                'end' => ['dateTime' => '2026-12-10T02:30:00Z'],
                'location' => '大阪市北区',
                'start' => ['dateTime' => '2026-12-10T01:00:00Z'],
                'summary' => '商談（𠮷野家）',
                'visibility' => 'public',
            ],
            $this->sorted($requests[1]['body'])
        );
        self::assertSame('created-1', $this->entityId($this->recordAt($pushed, 0)), '登録後は Google が採番したイベントに置き換える');
        self::assertSame(['created-1' => self::TEAM_CALENDAR], $this->savedEventCalendarMap);
    }

    public function test_終了時刻が空なら0時として送る(): void
    {
        $connector = $this->createConnector();
        $http = $this->installHttp($connector, [
            $this->calendarListResponse(),
            [200, $this->timedEvent('created-2', '2026-12-04T00:00:00.000Z')],
        ]);
        $user = $this->createUser();

        $records = $connector->transformToTargetRecord([$this->vtigerEvent('create', [
            'subject' => '終日の作業',
            'visibility' => 'Private',
            'date_start' => '2026-12-10',
            'time_start' => '00:00:00',
            'due_date' => '2026-12-11',
            'time_end' => '',
        ])], $user);
        $connector->push($records, $user);

        $request = $http->requests()[1];
        self::assertSame(self::API . '/calendars/primary/events', $request['url']);
        self::assertSame(
            [
                'description' => '',
                'end' => ['dateTime' => '2026-12-11T00:00:00Z'],
                'location' => '',
                'start' => ['dateTime' => '2026-12-10T00:00:00Z'],
                'summary' => '終日の作業',
                'visibility' => 'private',
            ],
            $this->sorted($request['body'])
        );
    }

    public function test_更新する活動はGoogleのイベントを取得して項目を上書きし_元のカレンダーに送る(): void
    {
        $connector = $this->createConnector(['google-event-9' => self::TEAM_CALENDAR]);
        $existing = [
            'kind' => 'calendar#event',
            'etag' => '"3100000000000000"',
            'id' => 'google-event-9',
            'status' => 'confirmed',
            'summary' => '変更前の件名',
            'location' => '変更前の場所',
            'updated' => '2026-12-01T03:04:05.000Z',
            'start' => ['dateTime' => '2026-12-09T10:00:00+09:00', 'timeZone' => 'Asia/Tokyo'],
            'end' => ['dateTime' => '2026-12-09T11:00:00+09:00', 'timeZone' => 'Asia/Tokyo'],
            'attendees' => [['email' => 'taro@example.com', 'responseStatus' => 'accepted']],
            'reminders' => ['useDefault' => true],
        ];
        $http = $this->installHttp($connector, [
            [200, $existing],
            $this->calendarListResponse(),
            [200, ['updated' => '2026-12-04T00:00:00.000Z'] + $existing],
        ]);
        $user = $this->createUser();

        $records = $connector->transformToTargetRecord([$this->vtigerEvent('update', [
            '_id' => 'google-event-9',
            'subject' => '変更後の件名',
            'location' => '',
            'description' => '説明を追加',
            'visibility' => 'Private',
            'date_start' => '2026-12-10',
            'time_start' => '05:00:00',
            'due_date' => '2026-12-10',
            'time_end' => '06:00:00',
        ])], $user);

        $requests = $http->requests();
        self::assertCount(1, $requests);
        self::assertSame('GET', $requests[0]['method']);
        self::assertSame(self::API . '/calendars/team%40group.calendar.google.com/events/google-event-9', $requests[0]['url']);
        self::assertSame([], $requests[0]['query']);

        $connector->push($records, $user);

        $requests = $http->requests();
        self::assertCount(3, $requests);
        self::assertSame('PUT', $requests[2]['method']);
        self::assertSame(self::API . '/calendars/team%40group.calendar.google.com/events/google-event-9', $requests[2]['url']);
        self::assertSame([], $requests[2]['query']);
        self::assertSame(
            [
                'attendees' => [['email' => 'taro@example.com', 'responseStatus' => 'accepted']],
                'description' => '説明を追加',
                'end' => ['dateTime' => '2026-12-10T06:00:00Z'],
                'etag' => '"3100000000000000"',
                'id' => 'google-event-9',
                'kind' => 'calendar#event',
                'location' => '',
                'reminders' => ['useDefault' => true],
                'start' => ['dateTime' => '2026-12-10T05:00:00Z'],
                'status' => 'confirmed',
                'summary' => '変更後の件名',
                'updated' => '2026-12-01T03:04:05.000Z',
                'visibility' => 'private',
            ],
            $this->sorted($requests[2]['body'])
        );
        self::assertSame([], $this->savedEventCalendarMap, '更新では対応表を書き換えない');
        // 開始・終了は作り直すため、Google 側にあった timeZone は送らない
    }

    public function test_削除する活動は元のカレンダーからイベントを削除する(): void
    {
        $connector = $this->createConnector(['google-event-9' => self::TEAM_CALENDAR]);
        $http = $this->installHttp($connector, [
            $this->calendarListResponse(),
            [204, null],
        ]);
        $user = $this->createUser();

        $records = $connector->transformToTargetRecord([$this->vtigerEvent('delete', ['_id' => 'google-event-9'])], $user);
        $pushed = $connector->push($records, $user);

        $requests = $http->requests();
        self::assertCount(2, $requests);
        self::assertSame('DELETE', $requests[1]['method']);
        self::assertSame(self::API . '/calendars/team%40group.calendar.google.com/events/google-event-9', $requests[1]['url']);
        self::assertSame([], $requests[1]['query']);
        self::assertNull($requests[1]['body']);
        self::assertSame('google-event-9', $this->entityId($this->recordAt($pushed, 0)));
    }

    public function test_Googleがエラーを返した活動は飛ばし_残りを送る(): void
    {
        $connector = $this->createConnector();
        $http = $this->installHttp($connector, [
            $this->calendarListResponse(),
            [403, ['error' => ['code' => 403, 'message' => 'Rate Limit Exceeded']]],
            [200, $this->timedEvent('created-ok', '2026-12-04T00:00:00.000Z')],
        ]);
        $user = $this->createUser();
        $values = [
            'visibility' => 'Public',
            'date_start' => '2026-12-10',
            'time_start' => '01:00:00',
            'due_date' => '2026-12-10',
            'time_end' => '02:00:00',
        ];

        $records = $connector->transformToTargetRecord([
            $this->vtigerEvent('create', ['subject' => '失敗する'] + $values),
            $this->vtigerEvent('create', ['subject' => '成功する'] + $values),
        ], $user);
        $pushed = $connector->push($records, $user);

        self::assertCount(3, $http->requests());
        self::assertNull($this->entityId($this->recordAt($pushed, 0)), '失敗した活動は変換したイベントのまま（ID なし）');
        self::assertSame('created-ok', $this->entityId($this->recordAt($pushed, 1)));
        self::assertSame(['created-ok' => 'primary'], $this->savedEventCalendarMap);
    }

    public function test_カレンダーの一覧を取れなければ何も送らずにそのまま返す(): void
    {
        $connector = $this->createConnector();
        $http = $this->installHttp($connector, [
            [401, ['error' => ['code' => 401, 'message' => 'Invalid Credentials']]],
        ]);
        $user = $this->createUser();

        $records = $connector->transformToTargetRecord([$this->vtigerEvent('create', ['subject' => '送らない'])], $user);

        self::assertSame($records, $connector->push($records, $user));
        self::assertCount(1, $http->requests());
    }

    // ---------------------------------------------------------------
    // ヘルパ
    // ---------------------------------------------------------------

    /**
     * @param array<string, string> $eventCalendarMap DB の vtiger_google_event_calendar_mapping の代わり
     */
    private function createConnector(array $eventCalendarMap = []): Google_Calendar_Connector
    {
        $save = function (string $eventId, string $calendarId): void {
            $this->savedEventCalendarMap[$eventId] = $calendarId;
        };
        $connector = new class ($this->oauth, $eventCalendarMap, $save) extends Google_Calendar_Connector {
            /** @var array<string, string> */
            private array $eventCalendarMap;

            /** @var \Closure(string, string): void */
            private \Closure $save;

            /**
             * @param \Google_Oauth2_Connector $oauth
             * @param array<string, string> $eventCalendarMap
             * @param \Closure(string, string): void $save
             */
            public function __construct(object $oauth, array $eventCalendarMap, \Closure $save)
            {
                parent::__construct($oauth);
                $this->eventCalendarMap = $eventCalendarMap;
                $this->save = $save;
            }

            public function client(): \Google_Client
            {
                return $this->client;
            }

            /**
             * @param mixed $event_ids
             * @param mixed $calendar_id
             * @param mixed $user
             */
            protected function putGoogleEventCalendarMap($event_ids, $calendar_id, $user): void
            {
                assert(is_array($event_ids) && is_string($calendar_id));
                foreach ($event_ids as $eventId) {
                    assert(is_string($eventId));
                    ($this->save)($eventId, $calendar_id);
                }
            }

            /**
             * @param mixed $user
             * @return array<string, string>
             */
            protected function getGoogleEventCalendarMap($user): array
            {
                return $this->eventCalendarMap;
            }
        };
        // WSAPP_SynchronizeController の代わり（コネクタが読む getSourceType() だけ持つ）
        // @phpstan-ignore argument.type
        $connector->setSynchronizeController(new class () {
            public function getSourceType(): string
            {
                return 'Events';
            }
        });

        return $connector;
    }

    /**
     * @param list<array{int, array<mixed>|null}> $responses
     */
    private function installHttp(Google_Calendar_Connector $connector, array $responses): GoogleApiHttpMock
    {
        assert(method_exists($connector, 'client'));
        $client = $connector->client();
        assert($client instanceof \Google_Client);
        return GoogleApiHttpMock::install($client, $responses);
    }

    /**
     * Google_Oauth2_Connector の代わり。トークンは DB に保存されている形（JSON 文字列）で返す。
     * コネクタは同じ名前のメソッドを呼ぶだけなので、型は Google_Oauth2_Connector として扱う。
     *
     * @return \Google_Oauth2_Connector
     */
    private function createOauthConnection(string $accessToken): object
    {
        // @phpstan-ignore return.type
        return new class ($accessToken) {
            public bool $expired = false;

            public function __construct(private string $accessToken)
            {
            }

            public function getClientId(): string
            {
                return 'client-id.apps.googleusercontent.com';
            }

            public function getClientSecret(): string
            {
                return 'client-secret';
            }

            public function getRedirectUri(): string
            {
                return 'https://crm.example.com/index.php?module=Google&view=List&operation=sync';
            }

            public function getScope(): string
            {
                return 'https://www.google.com/m8/feeds https://www.googleapis.com/auth/calendar';
            }

            public function getAccessType(): string
            {
                return 'offline';
            }

            public function getApprovalPrompt(): string
            {
                return 'force';
            }

            public function getAccessToken(): string
            {
                return (string) json_encode([
                    'access_token' => $this->accessToken,
                    'expires_in' => 3599,
                    'scope' => 'https://www.googleapis.com/auth/calendar',
                    'token_type' => 'Bearer',
                    'created' => time(),
                ]);
            }

            public function isTokenExpired(): bool
            {
                return $this->expired;
            }

            public function refreshToken(): void
            {
                $this->accessToken = 'ya29.refreshed-token';
                $this->expired = false;
            }
        };
    }

    private function setTokenExpired(bool $expired): void
    {
        assert(property_exists($this->oauth, 'expired'));
        $this->oauth->expired = $expired;
    }

    /**
     * Users_Record_Model の代わり。コネクタとモデルが読む項目だけ持つ。
     * コネクタとモデルは同じ名前のメソッドを呼ぶだけなので、型は Users_Record_Model として扱う。
     *
     * @return \Users_Record_Model
     */
    private function createUser(string $calendarSharedType = 'public'): object
    {
        // @phpstan-ignore return.type
        return new class ($calendarSharedType) {
            public int $id = 1;

            public function __construct(private string $calendarSharedType)
            {
            }

            public function getId(): int
            {
                return $this->id;
            }

            public function get(string $key): ?string
            {
                return match ($key) {
                    'time_zone' => 'Asia/Tokyo',
                    'calendarsharedtype' => $this->calendarSharedType,
                    default => null,
                };
            }
        };
    }

    /**
     * Google の応答（JSON）をライブラリに読ませ、取り込みと同じく Google_Calendar_Model にして返す。
     *
     * @param array<string, mixed> $event
     */
    private function fetchEvent(array $event): Google_Calendar_Model
    {
        $connector = $this->createConnector();
        $this->installHttp($connector, [
            $this->calendarListResponse(),
            [200, ['items' => [['updated' => '2026-12-01T03:04:05.000Z'] + $event]]],
        ]);
        $records = $connector->getCalendar(null, $this->createUser());
        self::assertCount(1, $records);
        $record = reset($records);
        self::assertInstanceOf(Google_Calendar_Model::class, $record);
        return $record;
    }

    /**
     * vtiger の活動（同期で Google に送る側のレコード）
     *
     * @param array<string, string> $values
     */
    private function vtigerEvent(string $mode, array $values): WSAPP_SyncRecordModel
    {
        $record = WSAPP_SyncRecordModel::getInstanceFromValues($values + [
            '_id' => '',
            '_modifiedtime' => '2026-12-03 12:00:00',
            '_syncidentificationkey' => 'sync-key-1',
            'subject' => '',
            'location' => '',
            'description' => '',
            'visibility' => '',
            'date_start' => '',
            'time_start' => '',
            'due_date' => '',
            'time_end' => '',
        ]);
        $record->setType('Events')->setMode($mode);
        return $record;
    }

    /**
     * @return array{int, array<string, mixed>}
     */
    private function calendarListResponse(): array
    {
        return [200, [
            'kind' => 'calendar#calendarList',
            'items' => [
                ['id' => 'taro@example.com', 'summary' => '山田 太郎', 'primary' => true],
                ['id' => self::TEAM_CALENDAR, 'summary' => 'チームの予定'],
            ],
        ]];
    }

    /**
     * @return array<string, mixed>
     */
    private function timedEvent(string $id, string $updated): array
    {
        return [
            'kind' => 'calendar#event',
            'id' => $id,
            'status' => 'confirmed',
            'summary' => '予定 ' . $id,
            'updated' => $updated,
            'start' => ['dateTime' => '2026-12-10T10:00:00+09:00'],
            'end' => ['dateTime' => '2026-12-10T11:00:00+09:00'],
        ];
    }

    /**
     * transformToTargetRecord() / push() が返したレコードの配列から 1 件取り出す。
     */
    private function recordAt(mixed $records, int $index): WSAPP_SyncRecordModel
    {
        self::assertIsArray($records);
        $record = $records[$index] ?? null;
        self::assertInstanceOf(WSAPP_SyncRecordModel::class, $record);
        return $record;
    }

    private function entityId(WSAPP_SyncRecordModel $record): ?string
    {
        self::assertInstanceOf(Google_Calendar_Model::class, $record);
        $entity = $record->get('entity');
        assert(is_object($entity) && method_exists($entity, 'getId'));
        $id = $entity->getId();
        assert($id === null || is_string($id));
        return $id;
    }

    /**
     * 連想配列をキーの順に並べる（ライブラリによって JSON のキーの順が違ってもよいように）。
     */
    private function sorted(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        if (!array_is_list($value)) {
            ksort($value);
        }
        return array_map(fn (mixed $item): mixed => $this->sorted($item), $value);
    }
}
