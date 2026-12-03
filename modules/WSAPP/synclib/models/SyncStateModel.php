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

class WSAPP_SyncStateModel extends WSAPP_BaseModel{

	// Represents the module which will the synchronize will happen
	protected $type;

	public function getLastSyncTime(){
		return $this->get('lastSyncTime');
	}

	/**
	 * @return $this
	 */
	public function setLastSyncTime($lastSyncTime){
		return $this->set('lastSyncTime',$lastSyncTime);
	}

	/**
	 * @return $this
	 */
	public function setMoreRecords($more){
		return $this->set('more',$more);
	}

	/**
	 * @return bool
	 */
	public function hasMoreRecords(){
		return ($this->get('more')==1) ? true : false;
	}

	public function getSyncTrackerId(){
		return $this->get('synctrackerid');
	}

	/**
	 * @param string $value
	 * @return $this
	 */
	public function setSyncTrackerId($value){
		return $this->set('synctrackerid',$value);
	}

	public function getSyncToken(){
		return $this->get('synctoken');
	}

	/**
	 * @return $this
	 */
	public function setSyncToken($syncToken){
		return $this->set('synctoken',$syncToken);
	}

	/**
	 * @return $this
	 */
	public function setType($type){
		$this->type = $type;
		return $this;
	}

	public function getType(){
		return $this->type;
	}

	/**
	 * @return WSAPP_SyncStateModel
	 */
	public static function getInstanceFromSyncResult($syncResult){
		$model = new self();
		return $model->setLastSyncTime($syncResult['lastModifiedTime'])->setMoreRecords($syncResult['more']);
	}

	/**
	 * @return WSAPP_SyncStateModel
	 */
	public static function getInstanceFromQueryResult($rowData){
		$model = new self();
		return $model->setData($rowData);
	}
	
}

?>
