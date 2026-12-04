<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

/**
 * A wrapper around CRMEntity instances
 */
class VTEntityData{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var int|string|null */
	public $entityId;
	/** @var array<string, mixed> リード変換で作られたレコードの ID（モジュール名 => ID） */
	public $entityIds;
	/** @var CRMEntity */
	public $focus;
	/** @var string|null */
	public $moduleName;
	/** @var string|null 変更前のチケットのステータス（ServiceContractsHandler が設定） */
	public $oldStatus;
	/** @var string|null 変更前のサービス契約の追跡単位（ServiceContractsHandler が設定） */
	public $oldTrackingUnit;
	/** @var mixed リード変換の要素（$element['transferRelatedRecordsTo']）をそのまま入れる */
	public $transferRelatedRecordsTo;

	/** @var bool */
	public $isNew = false;

	/**
	 * Get an entity data object.
	 *
	 * @param PearDatabase $adb Pear database instance.
	 * @param int|string $entityId The id of the entity to load.
	 * @param string $moduleName - module name of the record.
	 * Returns: The new entity data object.
	 * @return VTEntityData
	 */
	static function fromEntityId($adb, $entityId, $moduleName=''){
		$obj = new VTEntityData();
		$obj->entityId = $entityId;
		if(empty($moduleName)) {
			$result = $adb->pquery("select setype from vtiger_crmentity where crmid=?", array($entityId));
			$setype =  $adb->query_result($result,0,"setype");

			if($setype == 'Calendar') {
				$setype = vtws_getCalendarEntityType($entityId);
			}
			$obj->moduleName = $setype;
		} else {
			$setype = $moduleName;
			$obj->moduleName = $setype;
		}

		require_once('data/CRMEntity.php');
		// レコードが無い（null）ときは、'' と同じくモジュールのファイルが見つからずに止まる
		$focus = CRMEntity::getInstance((string) $setype);

		$focus->retrieve_entity_info($entityId, (string) $setype);
		$focus->id = $entityId;
		$obj->isNew = false;
		$obj->focus = $focus;
		return $obj;
	}

	/**
	 * Get an entity data object.
	 * @param PearDatabase $adb Pear database instance.
	 * @param string $userId The id of the entity to load.
	 * Returns: The new entity data object.
	 * @return VTEntityData
	 */
	static function fromUserId($adb,$userId){
		$obj = new VTEntityData();
		$obj->entityId = $userId;

		$obj->moduleName = 'Users';

		require_once('data/CRMEntity.php');
		$focus = CRMEntity::getInstance($obj->moduleName);

		$focus->retrieve_entity_info($userId, $obj->moduleName);
		$focus->id = $userId;
		$obj->isNew = false;
		$obj->focus = $focus;
		return $obj;
	}


	/**
	 * Get an entity data object from a crmentity object
	 *
	 * @param CRMEntity $crmEntity The CRMEntity instance.
	 * Returns: The new entity data object.
	 * @return VTEntityData
	 */
	static function fromCRMEntity($crmEntity){
		$obj = new VTEntityData();
		$obj->focus = $crmEntity;
		$obj->isNew = !(isset($crmEntity->id) && $crmEntity->id != null);

		// added to compute label needed in event handlers
		//TODO : need to make sure entity fields are cached
		$entityFields = Vtiger_Functions::getEntityModuleInfo($crmEntity->moduleName);
		if (!empty($entityFields['fieldname'])) {
			$entityFieldNames = explode(',', $entityFields['fieldname']);
			$label = '';
			foreach ($entityFieldNames as $fieldName) {
				$label .= self::toLabelPart($crmEntity->column_fields[$fieldName]).' ';
			}
			$obj->focus->column_fields['label'] = trim($label);
		}
	return $obj;
	}

	/**
	 * 項目の値を、文字列の連結と同じ変換で文字列にする
	 * （スカラー・null は文字列、配列は 'Array'、__toString() の無いオブジェクトは Error）
	 * @param mixed $value
	 * @return string
	 */
	private static function toLabelPart($value) {
		if (is_scalar($value) || $value === null || $value instanceof Stringable) {
			return (string) $value;
		}
		if (is_array($value)) {
			return 'Array';
		}
		throw new Error('Object of class ' . get_debug_type($value) . ' could not be converted to string');
	}

	/**
	 * Get the data from the entity object as an array.
	 *
	 * Returns: An array representation of the module data.
	 * @return TrackableObject|array<string, mixed>
	 */
	function getData(){
		return $this->focus->column_fields;
	}

	/**
	 * Get the entity id.
	 *
	 * Returns: The entity id.
	 * @return int|string|null
	 */
	function getId(){
		return $this->focus->id;
	}

	/**
	 * Get the name of the module represented by the entity data object.
	 *
	 * Returns: The module name.
	 * @return string
	 */
	function getModuleName(){
		$className =  get_class($this->focus);
		$importModuleMapping = Array(
			"ImportLead"=>"Leads",
			"ImportAccount"=>"Accounts",
			"ImportContact"=>"Contacts",
			"ImportOpportunity"=>"Potentials",
			"ImportProduct"=>"Products",
			"ImportTicket"=>"HelpDesk",
			"ImportVendors"=>"Vendors"
		);
		$moduleName = $className;
		if(array_key_exists($className, $importModuleMapping)){
			$moduleName = $importModuleMapping[$className];
		}

		if($className == 'Activity') {
			$id = $this->getId();
			if($id != null || $id != '') {
				$moduleName = vtws_getCalendarEntityType($id);
			}
		}
		return $moduleName;
	}

	/**
	 * @param string $fieldName
	 * @return mixed
	 */
	function get($fieldName){
		return $this->focus->column_fields[$fieldName];
	}

	/**
	 * @param string $fieldName
	 * @param mixed $value
	 * @return void
	 */
	function set($fieldName, $value){
		$data = $this->focus->column_fields[$fieldName] = $value;
	}

	/**
	 * Check whether the object is stored on the database.
	 * 
	 * @return bool True if the object is saved false otherwiser.
	 */
	function isSaved(){
		return isset($this->focus->id);
	}


	/**
	* Check wether the obkect is new.
	* 
	* @return bool True if the object is new, false otherwise.
	*/
	function isNew(){
		return $this->isNew;
	}

	/**
	 * Returns the label of the record
	 * @return mixed column_fields の label（無ければ vtiger_crmentity.label）
	 */
	function getName() {
		if ($this->focus->column_fields['label']) {
			return $this->focus->column_fields['label'];
		}
		$db = PearDatabase::getInstance();
		$result = $db->pquery('SELECT label FROM vtiger_crmentity WHERE crmid = ?', array($this->getId()));
		return $db->query_result($result, 0, 'label');
	}

	/**
	 * @param PearDatabase $db
	 * @param int|string $entityId
	 * @param string $moduleName
	 * @return VTEntityData
	 */
	public static function getInstanceByDeletedEntityId($db, $entityId, $moduleName = '') {
		$obj = new VTEntityData();
		$obj->isNew = false;
		$obj->entityId = $entityId;

		if (!$moduleName) {
			$result = $db->pquery('SELECT setype FROM vtiger_crmentity WHERE crmid=?', array($entityId));
			$moduleName = $db->query_result($result, 0, 'setype');
		}
		if ($moduleName == 'Calendar') {
			$moduleName = vtws_getCalendarEntityType($entityId);
		}
		$obj->moduleName = $moduleName;

		require_once('data/CRMEntity.php');
		// レコードが無い（null）ときは、'' と同じくモジュールのファイルが見つからずに止まる
		$focus = CRMEntity::getInstance((string) $moduleName);
		$focus->retrieve_entity_info($entityId, (string) $moduleName, $allowDeleted = true);
		$focus->id = $entityId;

		$obj->focus = $focus;
		return $obj;
	}
}
?>
