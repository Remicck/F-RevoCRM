<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
require_once 'data/VTEntityDelta.php';
require_once 'includes/runtime/Cache.php';

class VTWorkflowEntity{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var array<string, mixed>|null vtws_retrieve() が返すレコードの値（取得に失敗したときは null） */
	public $data;
	/** @var string Webservice ID（<モジュールの ws ID>x<レコード ID>） */
	public $id;
	/** @var string|null */
	public $moduleName;
	/** @var Users|Users_Record_Model */
	public $user;

	/**
	 * @param Users|Users_Record_Model $user
	 * @param string $id Webservice ID（<モジュールの ws ID>x<レコード ID>）
	 */
	function __construct($user, $id){
		try {
				$this->moduleName = null;
				$this->id = $id;
				$this->user = $user;
				$data = vtws_retrieve($id, $user);
				$idComponents = vtws_getIdComponents($id);
				//To support workflow filter condition on filename for documents workflow
				global $adb;
				$webserviceObject = VtigerWebserviceObject::fromName($adb,'Documents');
				$documentsWsId = $webserviceObject->getEntityId();
				if($idComponents[0] == $documentsWsId) {
					/*
					 getFieldColumnMapping() API in VtigerCRMObjectMeta skips filename in fieldcolumnmap
					 due to which filter condition on filename fails. For this reason adding filename into entitycache
					 explicitly
					 */
					$recordId = $idComponents[1];
					$query = 'SELECT filename FROM vtiger_notes WHERE notesid = ?';
					$db = PearDatabase::getInstance();
					$result = $db->pquery($query,array($recordId));
					if($db->num_rows($result) > 0){
						$filename = $db->query_result($result,0,'filename');
						$data['filename'] = $filename;
					}
				}
				foreach($data as $key => $value){
					if(is_string($value)){
						$data[$key] = html_entity_decode($value, ENT_QUOTES, 'utf-8');
					}
				}
				$this->data = $data;
				VTEntityCache::setCachedEntity($id, $this);
		}catch(Exception $ex) {
		}
	}
	/**
	 * Get the data from the entity object as an array.
	 *
	 * Returns: An array representation of the module data.
	 * @return array<string, mixed>|null
	 */
	function getData(){
		return $this->data;
	}

	/**
	 * Get the entity id.
	 *
	 * Returns: The entity id.
	 * @return string Webservice ID
	 */
	function getId(){
		return $this->data['id'];
	}

	/**
	 * レコードの値の id（Webservice ID）を、explode() に渡したときと同じ変換で文字列にする。
	 * レコードを取得できなかったとき（data が null）は空文字。文字列にできない値は explode() と同じく TypeError で止める
	 * @return string
	 */
	private function getWebserviceIdString() {
		$wsId = $this->data['id'] ?? null;
		if ($wsId !== null && !is_scalar($wsId)) {
			throw new TypeError('The webservice id must be of type string, '.gettype($wsId).' given');
		}
		return (string) $wsId;
	}

	/**
	 * Get the name of the module represented by the entity data object.
	 *
	 * Returns: The module name.
	 * @return string
	 */
	function getModuleName(){
		$cache = Vtiger_Cache::getInstance();

		if($this->moduleName==null){
			global $adb;
			$wsId = $this->getWebserviceIdString();
			$parts = explode('x', $wsId);
			if($cache->getModuleName($parts[0])){
				$this->moduleName=$cache->getModuleName($parts[0]);
			} else {
			$result = $adb->pquery('select name from vtiger_ws_entity where id=?',
						 array($parts[0]));
			$rowData = $adb->raw_query_result_rowdata($result, 0);
			$this->moduleName = $rowData['name'];
				$cache->setModuleName($parts[0],  $this->moduleName);
			}
		}
		return $this->moduleName;
	}

	/**
	 * @param string $fieldName
	 * @return mixed
	 */
	function get($fieldName){
		if ($this->data === null) {
			// レコードを取得できなかったときは値も無い（以前も null から読んで null になっていた）
			return null;
		}
		return $this->data[$fieldName];
	}

	/**
	 * @param string $fieldName
	 * @param mixed $value
	 * @return void
	 */
	function set($fieldName, $value){

		$this->data[$fieldName] = $value;
	}

	/**
	 * @return void
	 */
	function save(){
		vtws_update($this->data,$this->user);
	}

	/**
	 * @return bool
	 */
	function isNew() {
		$wsId = $this->getWebserviceIdString();
		$parts = explode('x', $wsId);
		$recordId = $parts[1];
		$entityDelta = new VTEntityDelta();
		$oldEntity = $entityDelta->getOldEntity($this->moduleName, $recordId);
		if($oldEntity == null) {
			return true;
		} else {
			return false;
		}
	}

}

class VTEntityCache{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var array<string, VTWorkflowEntity> Webservice ID => エンティティ */
	public $cache;
	/** @var Users|Users_Record_Model */
	public $user;

	/**
	 * @param Users|Users_Record_Model $user
	 */
	function __construct($user){
		$this->user = $user;
		$this->cache = array();
	}

	/** @var array<string, VTWorkflowEntity> */
	static $_vtWorflow_entity_cache = array();
	/**
	 * @param string $id Webservice ID
	 * @return VTWorkflowEntity
	 */
	function forId($id){
		if($this->cache[$id]==null){
			$entity = VTEntityCache::getCachedEntity($id);
			if(!$entity) {
				$data  = new VTWorkflowEntity($this->user, $id);
				$this->cache[$id] = $data;
			} else {
				return $entity;
			}
		}
		return $this->cache[$id];
	}

	/**
	 * @param string $id Webservice ID
	 * @return VTWorkflowEntity|null キャッシュに無いときは null（未定義キーの読み出し）
	 */
	public static function getCachedEntity($id) {
		return self::$_vtWorflow_entity_cache[$id];
	}

	/**
	 * @param string $id Webservice ID
	 * @param VTWorkflowEntity $entity
	 * @return void
	 */
	public static function setCachedEntity($id, $entity) {
		self::$_vtWorflow_entity_cache[$id] = $entity;
	}

	/**
	 * @param int|string $id
	 * @return void
	 */
	public static function unsetCachedEntity($id) {
		unset(self::$_vtWorflow_entity_cache[$id]);
	}
}
?>