<?php

/**
 * マイグレーション: remove_mobile_module
 * 生成日時: 20261205160627
 *
 * vtiger の旧スマホアプリ向け API（Mobile モジュール）の登録を外す。
 * modules/Mobile のファイルは削除したため、登録が残っていると Web サービスの mobile.* 操作が
 * 存在しないファイルを読みに行く。
 *
 * 外すもの:
 *   - vtiger_tab の Mobile と、tabid で結びつく行（プロファイルの権限・メニュー・リンク・版情報）
 *   - Web サービスの操作 mobile.*（handler_path が modules/Mobile/ のもの）とその引数
 *   - Mobile 専用のテーブル vtiger_mobile_alerts
 *
 * Vtiger_Module::delete() は使わない。モジュールのファイル（vtlib_handler）が無い前提で動かすため、
 * 同じ行を直接消す。最後にモジュール一覧のキャッシュファイル（tabdata.php・parent_tabdata.php）を
 * 作り直す。
 *
 * 何度実行しても同じ結果になる（既に無いものは飛ばす）。
 */

require_once dirname(__FILE__) . '/../FRMigrationClass.php';

class Migration20261205160627_RemoveMobileModule extends FRMigrationClass
{
    public const MODULE_NAME = 'Mobile';

    public const ALERTS_TABLE = 'vtiger_mobile_alerts';

    /**
     * tabid で Mobile に結びつく行を持つテーブル。vtiger_tab は最後に消す
     *
     * @var list<string>
     */
    public const TABID_TABLES = [
        'vtiger_profile2tab',
        'vtiger_profile2standardpermissions',
        'vtiger_profile2utility',
        'vtiger_parenttabrel',
        'vtiger_app2tab',
        'vtiger_links',
        'vtiger_tab_info',
    ];

    public function process(): void
    {
        $this->removeModuleRegistration();
        $this->removeWebserviceOperations();
        // DROP TABLE は暗黙にコミットするため最後に行う
        $this->dropAlertsTable();

        create_tab_data_file();
        create_parenttab_data_file();

        $this->log('マイグレーション remove_mobile_module が正常に完了しました');
    }

    private function removeModuleRegistration(): void
    {
        $result = $this->db->pquery('SELECT tabid FROM vtiger_tab WHERE name = ?', [self::MODULE_NAME]);
        if ($result === false || $this->db->num_rows($result) === 0) {
            $this->log('Mobile モジュールは登録されていません');

            return;
        }
        $tabId = (int) $this->db->query_result($result, 0, 'tabid');

        foreach (self::TABID_TABLES as $table) {
            if (!$this->checkTableExists($table)) {
                continue;
            }
            $this->db->pquery("DELETE FROM `{$table}` WHERE tabid = ?", [$tabId]);
        }
        $this->db->pquery('DELETE FROM vtiger_tab WHERE tabid = ?', [$tabId]);

        $this->log("Mobile モジュール（tabid {$tabId}）の登録を外しました");
    }

    private function removeWebserviceOperations(): void
    {
        $result = $this->db->pquery(
            'SELECT operationid FROM vtiger_ws_operation WHERE handler_path LIKE ?',
            ['modules/Mobile/%']
        );
        $operationIds = [];
        if ($result !== false) {
            while ($row = $this->db->fetchByAssoc($result)) {
                $operationIds[] = (int) $row['operationid'];
            }
        }
        if ($operationIds === []) {
            $this->log('Mobile の Web サービス操作は登録されていません');

            return;
        }

        $marks = implode(',', array_fill(0, count($operationIds), '?'));
        $this->db->pquery("DELETE FROM vtiger_ws_operation_parameters WHERE operationid IN ({$marks})", $operationIds);
        $this->db->pquery("DELETE FROM vtiger_ws_operation WHERE operationid IN ({$marks})", $operationIds);

        $this->log('Mobile の Web サービス操作を ' . count($operationIds) . ' 件外しました');
    }

    private function dropAlertsTable(): void
    {
        if (!$this->checkTableExists(self::ALERTS_TABLE)) {
            return;
        }
        $this->db->pquery('DROP TABLE `' . self::ALERTS_TABLE . '`', []);

        $this->log(self::ALERTS_TABLE . ' を削除しました');
    }
}
