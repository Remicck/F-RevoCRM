<?php
/**
 * 電子帳簿保存法対応: 過去バージョンファイルのダウンロード
 *
 * vtiger_notes_file_versions テーブルの attachmentsid を使って
 * 指定バージョンのファイルをダウンロードする。
 */
require_once 'modules/Documents/utils/FolderPermission.php';

class Documents_DownloadVersion_Action extends Vtiger_Action_Controller {

    /**
     * @return array<int, array<string, string>> 確認する権限（module_parameter・action・record_parameter）
     */
    public function requiresPermission(\Vtiger_Request $request) {
        $permissions = parent::requiresPermission($request);
        $permissions[] = array('module_parameter' => 'module', 'action' => 'DetailView', 'record_parameter' => 'record');
        return $permissions;
    }

    public function checkPermission(Vtiger_Request $request) {
        parent::checkPermission($request);
        // フォルダ権限（標準の権限判定はフォルダを見ない）
        Documents_FolderPermission::checkRequestAccess($request);
        return true;
    }

    /**
     * @return void
     */
    public function process(Vtiger_Request $request) {
        $recordId = (int) $request->get('record');
        $versionNumber = (int) $request->get('version');

        if (empty($recordId) || empty($versionNumber)) {
            throw new Exception('record and version are required');
        }

        $db = PearDatabase::getInstance();

        // file_versions テーブルから対象バージョンの attachmentsid を取得
        $result = $db->pquery(
            "SELECT fv.attachmentsid, fv.notesid
            FROM vtiger_notes_file_versions fv
            WHERE fv.notesid = ? AND fv.version_number = ?",
            array($recordId, $versionNumber)
        );

        if ($result === false || $db->num_rows($result) === 0) {
            throw new Exception('Version not found');
        }

        $attachmentsId = (int) $db->query_result($result, 0, 'attachmentsid');
        if ($attachmentsId <= 0) {
            throw new Exception('Attachment not found for this version');
        }

        // vtiger_attachments からファイル情報を取得
        $attResult = $db->pquery(
            "SELECT * FROM vtiger_attachments WHERE attachmentsid = ?",
            array($attachmentsId)
        );

        if ($attResult === false || $db->num_rows($attResult) === 0) {
            throw new Exception('Attachment record not found');
        }

        /** @var array<int|string, string|null> $fileDetails 行は num_rows の範囲内 */
        $fileDetails = $db->query_result_rowdata($attResult, 0);
        $filePath = $fileDetails['path'];
        /** @var string|null $defaultCharset config.inc.php の $default_charset */
        $defaultCharset = vglobal('default_charset');
        $fileName = html_entity_decode(decode_html($fileDetails['name']), ENT_QUOTES, $defaultCharset);
        $storedName = $fileDetails['storedname'];
        $fileType = $fileDetails['type'];

        if (!empty($storedName)) {
            $savedFile = $attachmentsId . '_' . $storedName;
        } else {
            $savedFile = $attachmentsId . '_' . $fileDetails['name'];
        }

        $fullPath = $filePath . $savedFile;
        if (!file_exists($fullPath)) {
            throw new Exception('File not found on disk');
        }

        // 監査ログ記録
        require_once 'modules/Documents/utils/AuditLogger.php';
        Documents_AuditLogger::logDownload($recordId);

        // ファイル送出（大容量でも memory_limit を超えないようストリーミングで出力する）
        Documents_Record_Model::streamFile($fullPath, $fileName, $fileType);
    }
}
