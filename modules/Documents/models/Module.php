<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Documents_Module_Model extends Vtiger_Module_Model {

	/**
	 * 実際にアップロード可能な最大サイズ（バイト）を返す
	 *
	 * vtiger の $upload_maxsize と PHP の upload_max_filesize / post_max_size の
	 * 最も小さい値が実効上限になる。
	 *
	 * @return int
	 */
	public static function getEffectiveMaxUploadSizeInBytes() {
		$limits = array();

		/** @var int|string|null $uploadMaxsize config.inc.php の値 */
		$uploadMaxsize = vglobal('upload_maxsize');
		$vtigerLimit = (int) $uploadMaxsize;
		if ($vtigerLimit > 0) {
			$limits[] = $vtigerLimit;
		}
		foreach (array('upload_max_filesize', 'post_max_size') as $iniKey) {
			// 設定が無いとき（false）は空文字として扱われていた
			$iniLimit = self::parseIniSize((string) ini_get($iniKey));
			if ($iniLimit > 0) {
				$limits[] = $iniLimit;
			}
		}

		return empty($limits) ? 0 : min($limits);
	}

	/**
	 * php.ini のサイズ表記（2M / 8K など）をバイトに変換する
	 *
	 * @param string $value
	 * @return int 0 は無制限または解釈不能
	 */
	private static function parseIniSize($value) {
		$value = trim((string) $value);
		if ($value === '' || $value === '-1') {
			return 0;
		}
		$unit = strtolower(substr($value, -1));
		$number = (int) $value;
		switch ($unit) {
			case 'g':
				return $number * 1024 * 1024 * 1024;
			case 'm':
				return $number * 1024 * 1024;
			case 'k':
				return $number * 1024;
			default:
				return $number;
		}
	}

	/** 分割アップロードの既定の上限（2GB） */
	const DEFAULT_CHUNK_UPLOAD_MAXSIZE = 2147483648;

	/** 1リクエストあたりの余裕（他のPOSTフィールドとmultipartのオーバーヘッド分） */
	const CHUNK_SIZE_MARGIN = 262144;

	/** 分割サイズを丸める単位（64KB） */
	const CHUNK_SIZE_UNIT = 65536;

	/** プレビュー可能な既定の上限（20MB） */
	const DEFAULT_PREVIEW_MAXSIZE = 20971520;

	/**
	 * プレビュー可能な最大ファイルサイズ（バイト）を返す
	 *
	 * 大きなファイルはブラウザ側の解析（pdf.js / Luckysheet）や
	 * サーバー側の変換でメモリ・時間を使い切るため、サイズで制限する。
	 * config.customize.php の $documents_preview_maxsize で変更できる。
	 * 未設定の場合は 20MB。0 以下を設定するとサイズによる制限をしない。
	 *
	 * @return int 0 以下は無制限
	 */
	public static function getPreviewMaxSizeInBytes() {
		/** @var int|string|false|null $configured config.customize.php の値 */
		$configured = vglobal('documents_preview_maxsize');
		if ($configured === null || $configured === '' || $configured === false) {
			return self::DEFAULT_PREVIEW_MAXSIZE;
		}
		return (int) $configured;
	}

	/**
	 * サイズの観点でプレビュー可能かどうかを返す
	 *
	 * @param int $fileSize バイト
	 * @return bool
	 */
	public static function isPreviewableSize($fileSize) {
		$limit = self::getPreviewMaxSizeInBytes();
		if ($limit <= 0) {
			return true;// 無制限
		}
		return (int) $fileSize <= $limit;
	}

	/**
	 * 最大アップロードサイズを表示用の文字列にする（例: 2 MB）
	 *
	 * @param int|null $bytes 省略時は1リクエストの実効上限
	 * @return string
	 */
	public static function getEffectiveMaxUploadSizeLabel($bytes = null) {
		if ($bytes === null) {
			$bytes = self::getEffectiveMaxUploadSizeInBytes();
		}
		if ($bytes <= 0) {
			return '';
		}
		if ($bytes >= 1024 * 1024 * 1024) {
			return round($bytes / (1024 * 1024 * 1024), 1) . ' GB';
		}
		if ($bytes >= 1024 * 1024) {
			return round($bytes / (1024 * 1024), 1) . ' MB';
		}
		return round($bytes / 1024) . ' KB';
	}

	/**
	 * 分割アップロード1回分のサイズ（バイト）を返す
	 *
	 * PHP の upload_max_filesize / post_max_size を超えないよう、
	 * 実効上限から余裕を引いた値を使う。
	 *
	 * @return int
	 */
	public static function getChunkSizeInBytes() {
		// 上限の取得を差し替えられるよう遅延静的束縛にする（テストで各設定値を確認するため）
		$limit = static::getEffectiveMaxUploadSizeInBytes();
		if ($limit <= 0) {
			// 上限なしの場合は 8MB 単位で送る
			return 8 * 1024 * 1024;
		}

		$chunkSize = $limit - self::CHUNK_SIZE_MARGIN;
		if ($chunkSize < self::CHUNK_SIZE_UNIT) {
			// マージンを引くと小さすぎる設定では上限の8割を使う
			// （multipart のオーバーヘッドがあるため、上限と同じ値にはしない）
			$chunkSize = (int) floor($limit * 0.8);
		}

		// 64KB 単位に切り下げる
		$rounded = (int) (floor($chunkSize / self::CHUNK_SIZE_UNIT) * self::CHUNK_SIZE_UNIT);
		if ($rounded > 0) {
			return $rounded;
		}
		// 上限が 64KB 未満の極端な設定。1リクエストの上限は必ず下回るようにする
		return max(1, (int) floor($limit * 0.8));
	}

	/**
	 * 分割アップロードで受け付ける1ファイルの最大サイズ（バイト）を返す
	 *
	 * config.customize.php の $documents_upload_maxsize で変更できる。
	 * 未設定の場合は 2GB。
	 *
	 * @return int
	 */
	public static function getChunkUploadMaxSizeInBytes() {
		/** @var int|string|false|null $configured config.customize.php の値 */
		$configured = vglobal('documents_upload_maxsize');
		if (!empty($configured) && (int) $configured > 0) {
			return (int) $configured;
		}
		return self::DEFAULT_CHUNK_UPLOAD_MAXSIZE;
	}

	/**
	 * 完全削除させないレコードIDを返す
	 *
	 * 電帳法対象（書類区分あり）のドキュメントは保存義務があるため、
	 * ごみ箱からの完全削除も許可しない。
	 * ごみ箱（RecycleBin）から呼ばれる。
	 *
	 * @param array<int|string, int|string> $recordIds
	 * @return list<int> 削除を許可しないレコードID
	 */
	public static function getNonDeletableRecordIds($recordIds) {
		if (empty($recordIds)) {
			return array();
		}
		$db = PearDatabase::getInstance();
		$result = $db->pquery(
			"SELECT notesid FROM vtiger_notes
			WHERE notesid IN (" . generateQuestionMarks($recordIds) . ")
			AND document_category IS NOT NULL AND document_category != ''",
			$recordIds
		);
		$blocked = array();
		if ($result !== false) {
			$numRows = $db->num_rows($result);
			for ($i = 0; $i < $numRows; $i++) {
				$blocked[] = (int) $db->query_result($result, $i, 'notesid');
			}
		}
		return $blocked;
	}

	/**
	 * Functions tells if the module supports workflow
	 * @return bool
	 */
	public function isWorkflowSupported() {
		return true;
	}

	/**
	 * Function to check whether the module is summary view supported
	 * @return bool - true/false
	 */
	public function isSummaryViewSupported() {
		return false;
	}
	
	/**
	 * @return bool
	 */
	public function isExcelEditAllowed() {
		return false;
	}
	
	/**
	 * Function returns the url which gives Documents that have Internal file upload
	 * @return string
	 */
	public function getInternalDocumentsURL() {
		return 'view=Popup&module=Documents&src_module=Emails&src_field=composeEmail';
	}

	/**
	 * Function returns list of folders
	 * @return list<Documents_Folder_Model> folder list
	 */
	public static function getAllFolders() {
		$db = PearDatabase::getInstance();
		$result = $db->pquery('SELECT * FROM vtiger_attachmentsfolder ORDER BY sequence', array());

		$folderList = array();
		for($i=0; $i<$db->num_rows($result); $i++) {
			/** @var array<int|string, string|null> $row 行は num_rows の範囲内 */
			$row = $db->query_result_rowdata($result, $i);
			$folderList[] = Documents_Folder_Model::getInstanceByArray($row);
		}
		return $folderList;
	}

	/**
	 * Function to get list view query for popup window
	 * @param string $sourceModule Parent module
	 * @param string $field parent fieldname
	 * @param int $record parent id
	 * @param string $listQuery
	 * @return string Listview Query
	 */
	public function getQueryByModuleField($sourceModule, $field, $record, $listQuery) {
		if($sourceModule === 'Emails' && $field === 'composeEmail') {
			$condition = ' (( vtiger_notes.filelocationtype LIKE "%I%")) AND vtiger_notes.filename != "" AND vtiger_notes.filestatus = 1';
		} else {
            		$db = PearDatabase::getInstance();
			$condition = " vtiger_notes.notesid NOT IN (SELECT notesid FROM vtiger_senotesrel WHERE crmid = ?) AND vtiger_notes.filestatus = 1";
            		$condition = $db->convert2Sql($condition, array($record));
		}
		$pos = stripos($listQuery, 'where');
		if($pos) {
			/** @var list<string> $split パターンは固定なので失敗しない */
			$split = preg_split('/where/i', $listQuery);
			$overRideQuery = $split[0] . ' WHERE ' . $split[1] . ' AND ' . $condition;
		} else {
			$overRideQuery = $listQuery. ' WHERE ' . $condition;
		}
		return $overRideQuery;
	}

	/**
	 * Funtion that returns fields that will be showed in the record selection popup
	 * @return list<int|string> of fields>
	 */
	public function getPopupViewFieldsList() { 
		$popupFileds = $this->getSummaryViewFieldsList();
		$reqPopUpFields = array('File Status' => 'filestatus', 
								'File Size' => 'filesize', 
								'File Location Type' => 'filelocationtype'); 
		foreach ($reqPopUpFields as $fieldLabel => $fieldName) {
			$fieldModel = Vtiger_Field_Model::getInstance($fieldName,$this); 
			if ($fieldModel->getPermissions('readonly')) { 
				$popupFileds[$fieldName] = $fieldModel; 
			}
		}
		return array_keys($popupFileds); 
	}

	/**
	 * Function to get the url for add folder from list view of the module
	 * @return string - url
	 */
	public function getAddFolderUrl() {
		return 'index.php?module='.$this->getName().'&view=AddFolder';
	}
	
	/**
	 * Function to get Alphabet Search Field 
	 * @return string
	 */
	public function getAlphabetSearchField(){
		return 'notes_title';
	}
	
	/**
     * Function that returns related list header fields that will be showed in the Related List View
     * @return array<string, string> returns related fields list.
     */
	public function getRelatedListFields() {
		$relatedListFields = parent::getRelatedListFields();
		
		//Adding filestatus, filelocationtype in the related list to be used for file download
		$relatedListFields['filestatus'] = 'filestatus';
		$relatedListFields['filelocationtype'] = 'filelocationtype';
		
		return $relatedListFields;
	}
    
    /**
	* Function is used to give links in the All menu bar
	* @return list<Vtiger_Link_Model>|null 作成権限が無ければ null
	*/
	public function getQuickMenuModels() {
		$basicListViewLinks = array();
		$links = null;
		if($this->isEntityModule()) {
			$moduleName = $this->getName();
            
			$createPermission = Users_Privileges_Model::isPermitted($moduleName, 'CreateView');
            if($createPermission) {
                $basicListViewLinks[] = array(
					'linktype' => 'LISTVIEW',
					'linklabel' => 'LBL_INTERNAL_DOCUMENT_TYPE',
					'linkurl' => 'javascript:Vtiger_Header_Js.getQuickCreateFormForModule("index.php?module=Documents&view=EditAjax&type=I","Documents")',
					'linkicon' => ''
				);
                $basicListViewLinks[] = array(
					'linktype' => 'LISTVIEW',
					'linklabel' => 'LBL_EXTERNAL_DOCUMENT_TYPE',
					'linkurl' => 'javascript:Vtiger_Header_Js.getQuickCreateFormForModule("index.php?module=Documents&view=EditAjax&type=E")',
					'linkicon' => ''
				);
            }
           
		}
		if($basicListViewLinks) {
			foreach($basicListViewLinks as $basicListViewLink) {
				$links[] = Vtiger_Link_Model::getInstanceFromValues($basicListViewLink);
			}
		}
		return $links;
	}
    
    /*
     * Function to get supported utility actions for a module
     */
    /**
     * @return list<string>
     */
    function getUtilityActionsNames() {
        return array('Export');
    }

	/**
	 * @return array<string, string> 列名 => 項目名
	 */
	public function getConfigureRelatedListFields() {
		$showRelatedFieldModel = $this->getHeaderAndSummaryViewFieldsList();
		$relatedListFields = array();
        $defaultFields = array();
		if(php7_count($showRelatedFieldModel) > 0) {
			foreach ($showRelatedFieldModel as $key => $field) {
				$relatedListFields[$field->get('column')] = $field->get('name');
			}
            $defaultFields = array(
                'title' => 'notes_title',
                'filename' => 'filename'
            );
		}

		foreach($defaultFields as $columnName => $fieldName) {
			if(!array_key_exists($columnName, $relatedListFields)) {
				$relatedListFields[$columnName] = $fieldName;
			}
		}
		return $relatedListFields;
	}

	/**
	 * @return bool
	 */
	public function isFieldsDuplicateCheckAllowed() {
		return false;
	}

	/**
	 * エクスポート用のクエリにフォルダ権限の条件を足す
	 *
	 * エクスポートは一覧とは別のクエリを組み立てるため、条件を足さないと
	 * 参照できないフォルダのドキュメントまで書き出せてしまう。
	 * 条件は一覧・詳細と同じ Documents_FolderPermission のものを使う。
	 *
	 * Documents_ExportData_Action からのみ呼ばれる（呼び出しの登録も
	 * そのアクションで行う）。
	 *
	 * @param CRMEntity $focus
	 * @param string $query 組み立て済みのエクスポートクエリ
	 * @return string
	 */
	public function getExportQuery($focus, $query) {
		require_once 'modules/Documents/utils/FolderPermission.php';
		return $query . Documents_FolderPermission::buildAccessibleConditionSql();
	}
}
