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

class WSAPP_SyncRecordModel extends WSAPP_BaseModel{

	const WSAPP_CREATE_MODE = 'create';
	const WSAPP_UPDATE_MODE = 'update';
	const WSAPP_DELETE_MODE = 'delete';
	const WSAPP_SAVE_MODE = 'save';
	//SPecifies the module with which the model belong to
	/** @var string|null */
	protected $type;

	/** @var string|null */
	protected $mode;

	/**
	 * @return int|string|null レコードの ID（vtiger は webservice 形式、Google は Google の ID。無いときは null）
	 */
	public function getId(){
		/** @var int|string|null $id */
		$id = $this->get('id');
		return $id;
	}
	
	/**
	 * @param mixed $id
	 * @return $this
	 */
	public function setId($id){
		return $this->set('id',$id);
	}
	
	/**
	 * @param mixed $modifiedTime
	 * @return $this
	 */
	public function setModifiedTime($modifiedTime){
		return $this->set('modifiedtime',$modifiedTime);
	}

	/**
	 * @return mixed
	 */
	public function getModifiedTime(){
		return $this->get('modifiedtime');
	}

	/**
	 * @param string|null $type
	 * @return $this
	 */
	public function setType($type){
		$this->type = $type;
		return $this;
	}

	/**
	 * @return string|null
	 */
	public function getType(){
		return $this->type;
	}

	/**
	 * @param string|null $mode
	 * @return $this
	 */
	public function setMode($mode){
		$this->mode = $mode;
		return $this;
	}

	/**
	 * @return string|null
	 */
	public function getMode(){
		return $this->mode;
	}

	/**
	 * @return bool
	 */
	public function isDeleteMode(){
		return ($this->mode == self::WSAPP_DELETE_MODE) ? true :false;
	}

	/**
	 * @return bool
	 */
	public function isCreateMode(){
		return ($this->mode == self::WSAPP_CREATE_MODE) ? true : false;
	}

	/**
	 * @return mixed
	 */
	public function getSyncIdentificationKey(){
		return $this->get('_syncidentificationkey');
	}

	/**
	 * @param mixed $key
	 * @return $this
	 */
	public function setSyncIdentificationKey($key){
		return $this->set('_syncidentificationkey',$key);
	}

	/**
	 * @param array<string, mixed> $recordValues
	 * @return WSAPP_SyncRecordModel
	 */
	public static function getInstanceFromValues($recordValues){
		$model = new WSAPP_SyncRecordModel($recordValues);
		return $model;
	}

}
?>
