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

namespace Tests\Integration\Webservices;

use PearDatabase;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;
use Users;
use WebServiceException;

/**
 * Web サービスの更新履歴の取得 — include/Webservices/History.php の vtws_history()
 *
 * 固定する内容:
 *   1  module を省略して record だけを渡すと、Web サービス ID の先頭（エンティティ ID）から
 *      モジュール名を推定し、そのモジュールの履歴だけを返す
 *   2  module を指定した場合も同じ結果を返す
 *   3  返す 1 件ごとの形（更新者・レコードの Web サービス ID・日時・状態・変更前後の値）
 *   4  関連付け（LINK）の履歴は、関連先のレコードを values['record'] に入れる
 *   5  mode=Private は自分の変更だけ、mode=All は全員の変更を返す
 *   6  推定できない Web サービス ID（存在しないエンティティ ID）は Module_NOT_TRACKED になる
 *   7  module も record も無いと MANDFIELDSMISSING になる
 *   8  削除済みのレコードの履歴は返さない
 *
 * 検証用に投入したレコード（CRM_ID / LINK_TARGET_ID / DELETED_ID）と履歴（FIRST_HISTORY_ID 以降）
 * だけを操作し、既存データには触らない。
 *
 * History.php は ModTracker の実物を読み込む。Integration の他のテストが ModTracker のスタブを
 * 読み込むため、同じプロセスに同居できない。独立したプロセスで動かし、読み込みも setUp で行う。
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class HistoryTest extends TestCase
{
    /** 既存データと衝突しない ID 帯を使う */
    private const CRM_ID = 992001;

    private const LINK_TARGET_ID = 992002;

    private const DELETED_ID = 992003;

    private const FIXTURE_IDS = [self::CRM_ID, self::LINK_TARGET_ID, self::DELETED_ID];

    private const FIRST_HISTORY_ID = 992101;

    private const ADMIN_ID = 1;

    /** 履歴の更新者に使う、admin 以外のユーザー ID（存在しなくてよい） */
    private const OTHER_USER_ID = 992999;

    private ?PearDatabase $db = null;

    private string $accountsPrefix = '';

    private string $usersPrefix = '';

    protected function setUp(): void
    {
        $root = dirname(__DIR__, 3);
        // 分離した子プロセス側で読み込む。bootstrap は Vtiger_Loader を外しているため登録し直す。
        if (class_exists('Vtiger_Loader', false)) {
            spl_autoload_register(['Vtiger_Loader', 'autoLoad']);
        }
        require_once $root . '/include/utils/utils.php';
        require_once $root . '/include/database/PearDatabase.php';
        vimport('includes.runtime.Globals');
        vimport('includes.runtime.LanguageHandler');
        vimport('includes.runtime.BaseModel');
        require_once $root . '/modules/Users/Users.php';
        require_once $root . '/include/Webservices/Utils.php';
        require_once $root . '/include/Webservices/WebServiceError.php';
        require_once $root . '/include/Webservices/WebServiceErrorCode.php';
        require_once $root . '/modules/ModTracker/ModTracker.php';
        // モジュール名の推定（Mobile_WS_Utils）は Mobile の Web サービスが先に読み込んでいる前提で動いている
        require_once $root . '/modules/Mobile/api/ws/Utils.php';
        require_once $root . '/include/Webservices/History.php';

        try {
            $result = $this->db()->pquery('SELECT 1 AS ok FROM vtiger_modtracker_basic LIMIT 1', []);
        } catch (\Throwable $e) {
            self::markTestSkipped('テスト用DBに接続できないため実行しない: ' . $e->getMessage());
        }
        if ($result === false) {
            self::markTestSkipped('テスト用DBに vtiger_modtracker_basic がないため実行しない');
        }

        $this->accountsPrefix = $this->wsEntityId('Accounts');
        $this->usersPrefix = $this->wsEntityId('Users');

        $this->cleanUp();

        $this->insertCrmEntity(self::CRM_ID, 'Accounts', '検証用の顧客企業', 0);
        $this->insertCrmEntity(self::LINK_TARGET_ID, 'Contacts', '検証用の顧客担当者', 0);
        $this->insertCrmEntity(self::DELETED_ID, 'Accounts', '削除済みの顧客企業', 1);

        // 古い順に投入する（id が大きいほど新しい）
        $this->insertHistory(0, self::CRM_ID, 'Accounts', self::ADMIN_ID, '2026-01-01 10:00:00', 2); // CREATED
        $this->insertHistory(1, self::CRM_ID, 'Accounts', self::ADMIN_ID, '2026-01-01 10:05:00', 0); // UPDATED
        $this->insertDetail(1, 'accountname', '旧社名', '新社名');
        $this->insertHistory(2, self::CRM_ID, 'Accounts', self::OTHER_USER_ID, '2026-01-01 10:10:00', 0); // 他人の UPDATED
        $this->insertDetail(2, 'phone', '03-0000-0000', '03-1111-1111');
        $this->insertHistory(3, self::CRM_ID, 'Accounts', self::ADMIN_ID, '2026-01-01 10:15:00', 4); // LINK
        $this->db()->pquery(
            'INSERT INTO vtiger_modtracker_relations (id, targetmodule, targetid, changedon) VALUES (?, ?, ?, ?)',
            [self::FIRST_HISTORY_ID + 3, 'Contacts', self::LINK_TARGET_ID, '2026-01-01 10:15:00']
        );
        // 同じレコードでも別モジュールとして記録された履歴（モジュールの絞り込みの確認用）
        $this->insertHistory(4, self::CRM_ID, 'Contacts', self::ADMIN_ID, '2026-01-01 10:20:00', 0);
        // 削除済みレコードの履歴
        $this->insertHistory(5, self::DELETED_ID, 'Accounts', self::ADMIN_ID, '2026-01-01 10:25:00', 0);
    }

    protected function tearDown(): void
    {
        if ($this->db !== null) {
            $this->cleanUp();
        }
    }

    public function testDetectsModuleFromWebserviceIdWhenModuleIsOmitted(): void
    {
        $items = vtws_history(['record' => $this->accountsPrefix . 'x' . self::CRM_ID], $this->admin());

        self::assertSame($this->expectedPrivateItems(), $items);
    }

    public function testReturnsSameItemsWhenModuleIsGiven(): void
    {
        $items = vtws_history(
            ['module' => 'Accounts', 'record' => $this->accountsPrefix . 'x' . self::CRM_ID],
            $this->admin()
        );

        self::assertSame($this->expectedPrivateItems(), $items);
    }

    public function testModeAllIncludesChangesByOtherUsers(): void
    {
        $items = vtws_history(
            ['record' => $this->accountsPrefix . 'x' . self::CRM_ID, 'mode' => 'All'],
            $this->admin()
        );

        $ids = array_map(static fn (array $item): mixed => $item['modifiedtime'], $items);
        self::assertSame(
            ['2026-01-01 10:15:00', '2026-01-01 10:10:00', '2026-01-01 10:05:00', '2026-01-01 10:00:00'],
            $ids
        );
        self::assertSame($this->usersPrefix . 'x' . self::OTHER_USER_ID, $items[1]['modifieduser']);
        self::assertSame(
            ['phone' => ['previous' => '03-0000-0000', 'current' => '03-1111-1111']],
            $items[1]['values']
        );
    }

    public function testDoesNotReturnHistoryOfDeletedRecord(): void
    {
        $items = vtws_history(['record' => $this->accountsPrefix . 'x' . self::DELETED_ID], $this->admin());

        self::assertSame([], $items);
    }

    public function testUnknownEntityIdIsNotTracked(): void
    {
        try {
            vtws_history(['record' => '999999x' . self::CRM_ID], $this->admin());
            self::fail('例外が出なかった');
        } catch (WebServiceException $e) {
            self::assertSame('Module_NOT_TRACKED', $e->code);
        }
    }

    public function testMissingModuleAndRecordIsRejected(): void
    {
        try {
            vtws_history([], $this->admin());
            self::fail('例外が出なかった');
        } catch (WebServiceException $e) {
            self::assertSame(\WebServiceErrorCode::$MANDFIELDSMISSING, $e->code);
        }
    }

    /**
     * admin（Private）から見た CRM_ID の履歴。新しい順
     *
     * @return list<array<string, mixed>>
     */
    private function expectedPrivateItems(): array
    {
        $recordId = $this->accountsPrefix . 'x' . self::CRM_ID;
        $adminId = $this->usersPrefix . 'x' . self::ADMIN_ID;

        return [
            [
                'modifieduser' => $adminId,
                'id' => $recordId,
                'modifiedtime' => '2026-01-01 10:15:00',
                'status' => '4',
                'statuslabel' => 'link',
                'values' => [
                    'record' => [
                        'id' => (string) self::LINK_TARGET_ID,
                        'module' => 'Contacts',
                        'label' => '検証用の顧客担当者',
                    ],
                ],
            ],
            [
                'modifieduser' => $adminId,
                'id' => $recordId,
                'modifiedtime' => '2026-01-01 10:05:00',
                'status' => '0',
                'statuslabel' => 'updated',
                'values' => ['accountname' => ['previous' => '旧社名', 'current' => '新社名']],
            ],
            [
                'modifieduser' => $adminId,
                'id' => $recordId,
                'modifiedtime' => '2026-01-01 10:00:00',
                'status' => '2',
                'statuslabel' => 'created',
                'values' => [],
            ],
        ];
    }

    private function admin(): Users
    {
        $user = new Users();
        $user->id = self::ADMIN_ID;

        return $user;
    }

    private function db(): PearDatabase
    {
        $db = $this->db;
        if (!$db instanceof PearDatabase) {
            $db = PearDatabase::getInstance();
            $this->db = $db;
        }

        return $db;
    }

    private function wsEntityId(string $module): string
    {
        $result = $this->db()->pquery('SELECT id FROM vtiger_ws_entity WHERE name = ?', [$module]);
        self::assertNotFalse($result);
        $id = $this->db()->query_result($result, 0, 'id');
        self::assertIsNumeric($id, $module . ' の Web サービスのエンティティ ID が無い');

        return (string) $id;
    }

    private function insertCrmEntity(int $crmId, string $setype, string $label, int $deleted): void
    {
        $this->db()->pquery(
            'INSERT INTO vtiger_crmentity (crmid, smcreatorid, smownerid, setype, createdtime, modifiedtime, deleted, label)'
            . ' VALUES (?, 1, 1, ?, NOW(), NOW(), ?, ?)',
            [$crmId, $setype, $deleted, $label]
        );
    }

    private function insertHistory(int $offset, int $crmId, string $module, int $whoDid, string $changedOn, int $status): void
    {
        $this->db()->pquery(
            'INSERT INTO vtiger_modtracker_basic (id, crmid, module, whodid, changedon, status) VALUES (?, ?, ?, ?, ?, ?)',
            [self::FIRST_HISTORY_ID + $offset, $crmId, $module, $whoDid, $changedOn, $status]
        );
    }

    private function insertDetail(int $offset, string $fieldName, string $previous, string $current): void
    {
        $this->db()->pquery(
            'INSERT INTO vtiger_modtracker_detail (id, fieldname, prevalue, postvalue) VALUES (?, ?, ?, ?)',
            [self::FIRST_HISTORY_ID + $offset, $fieldName, $previous, $current]
        );
    }

    private function cleanUp(): void
    {
        $historyIds = range(self::FIRST_HISTORY_ID, self::FIRST_HISTORY_ID + 9);
        $marks = implode(',', array_fill(0, count($historyIds), '?'));
        $this->db()->pquery("DELETE FROM vtiger_modtracker_detail WHERE id IN ($marks)", $historyIds);
        $this->db()->pquery("DELETE FROM vtiger_modtracker_relations WHERE id IN ($marks)", $historyIds);
        $this->db()->pquery("DELETE FROM vtiger_modtracker_basic WHERE id IN ($marks)", $historyIds);

        $crmMarks = implode(',', array_fill(0, count(self::FIXTURE_IDS), '?'));
        $this->db()->pquery("DELETE FROM vtiger_crmentity WHERE crmid IN ($crmMarks)", self::FIXTURE_IDS);
    }
}
