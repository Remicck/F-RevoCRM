<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/
require_once 'modules/WSAPP/synclib/connectors/BaseConnector.php';

abstract class WSAPP_TargetConnector extends WSAPP_BaseConnector{

	// 同期先（Google など）のコネクタは、子クラス（Google_Contacts_Connector / Google_Calendar_Connector）が
	// 以下をすべて上書きする。同期コントローラはユーザーも渡すため、引数にユーザーを含めて宣言する。
	// transformToTargetRecord / transformToSourceRecord には以前ここに既定の実装があったが、
	// WSAPP_SyncRecordModel に無いメソッド（getOtherAppId など）を呼んでいて動かず、
	// 子クラスがすべて上書きしていて使われていなかったため、抽象メソッドにした。
	// pull / push は親（WSAPP_BaseConnector）が実装を持つため抽象にできない（PHP の制約）。

	/**
	 * @param WSAPP_SyncStateModel $syncStateModel
	 * @param Users_Record_Model|false $user
	 * @return array<WSAPP_SyncRecordModel>
	 */
	public function pull(WSAPP_SyncStateModel $syncStateModel, $user = false) {
		return array();
	}

	/**
	 * @param array<WSAPP_SyncRecordModel> $recordList
	 * @param Users_Record_Model|false $user
	 * @return array<WSAPP_SyncRecordModel>
	 */
	public function push($recordList, $user) {
		return array();
	}

	/**
	 * @param array<WSAPP_SyncRecordModel> $sourceRecords
	 * @param Users_Record_Model|false $user
	 * @return list<WSAPP_SyncRecordModel>
	 */
	abstract public function transformToTargetRecord($sourceRecords, $user = false);

	/**
	 * @param array<WSAPP_SyncRecordModel> $targetRecords
	 * @param Users_Record_Model|false $user
	 * @return list<WSAPP_SyncRecordModel>
	 */
	abstract public function transformToSourceRecord($targetRecords, $user = false);

	/**
	 * @return bool
	 */
	abstract public function moreRecordsExits();
}
?>
