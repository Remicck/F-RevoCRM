<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/
require_once 'modules/WSAPP/synclib/models/BaseModel.php';

class WSAPP_PullResultModel extends WSAPP_BaseModel{

	/**
	 * @param list<WSAPP_SyncRecordModel> $records
	 * @return $this
	 */
	public function setPulledRecords($records){
		return $this->set('pulledrecords',$records);
	}

	/**
	 * @return mixed
	 */
	public function getPulledRecords(){
		return $this->get('pulledrecords');
	}

	/**
	 * @return $this
	 */
	public function setNextSyncState(WSAPP_SyncStateModel $syncStateModel){
		return $this->set('nextsyncstate',$syncStateModel);
	}

	/**
	 * @return mixed
	 */
	public function getNextSyncState(){
		return $this->get('nextsyncstate');
	}

	/**
	 * @return $this
	 */
	public function setPrevSyncState(WSAPP_SyncStateModel $syncStateModel){
		return $this->set('prevsyncstate',$syncStateModel);
	}

	/**
	 * @return mixed
	 */
	public function getPrevSyncState(){
		return $this->get('prevsyncstate');
	}
}

?>
