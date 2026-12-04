<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class Inventory_TaxRecord_Model extends Vtiger_Base_Model {

	const INVENTORY_TAXES_TABLE_NAME = 'vtiger_inventorytaxinfo';
	const CHARGES_TAX_TABLE_NAME = 'vtiger_shippingtaxinfo';
	const PRODUCT_AND_SERVICE_TAX = 0;
	const SHIPPING_AND_HANDLING_TAX = 1;

	/** @var int|string|null 税の種類（PRODUCT_AND_SERVICE_TAX / SHIPPING_AND_HANDLING_TAX。設定画面からはリクエストの文字列 '0' / '1' が入る） */
	private $type;

	/**
	 * @return int|string|null
	 */
	public function getId() {
		/** @var int|string|null $taxId */
		$taxId = $this->get('taxid');
		return $taxId;
	}

	/**
	 * @return string|null
	 */
	public function getName() {
		/** @var string|null $taxLabel */
		$taxLabel = $this->get('taxlabel');
		return $taxLabel;
	}	

	/**
	 * @return int|float|string|null
	 */
	public function getTax() {
		/** @var int|float|string|null $percentage */
		$percentage = $this->get('percentage');
		return $percentage;
	}

	/**
	 * @return string|null
	 */
	public function getTaxType() {
		/** @var string|null $taxType */
		$taxType = $this->get('type');
		return $taxType;
	}

	/**
	 * @return string|null
	 */
	public function getTaxMethod() {
		/** @var string|null $taxMethod */
		$taxMethod = $this->get('method');
		return $taxMethod;
	}

	/**
	 * @return bool
	 */
	public function isDeleted() {
		return $this->get('deleted') == 0 ? false : true;
	}

	/**
	 * @return Vtiger_Base_Model
	 */
	public function markDeleted() {
		return $this->set('deleted','1');
	}

	/**
	 * @return Vtiger_Base_Model
	 */
	public function unMarkDeleted() {
		return $this->set('deleted','0');
	}

	/**
	 * @return $this
	 * @param int|string|null $type
	 */
	public function setType($type) {
		$this->type = $type;
		return $this;
	}

	/**
	 * @return int|string|null
	 */
	public function getType() {
		return $this->type;
	}

	/**
	 * @return bool
	 */
	public function isProductTax() {
		return ($this->getType() == self::PRODUCT_AND_SERVICE_TAX) ? true : false;
	}

	/**
	 * @return bool
	 */
	public function isShippingTax() {
		return ($this->getType() == self::SHIPPING_AND_HANDLING_TAX) ? true : false;
	}

	/**
	 * @return string
	 */
	public function getCreateTaxUrl() {
		return '?module=Vtiger&parent=Settings&view=TaxAjax&mode=editTax';
	}

	/**
	 * @return string
	 */
	public function getEditTaxUrl() {
		return '?module=Vtiger&parent=Settings&view=TaxAjax&mode=editTax&type='.$this->getType().'&taxid='.$this->getId();
	}

	/**
	 * 地域ごとの値（regions 列の JSON を戻した配列。[{list: [地域 ID, ...], value: 値}, ...]）を、地域 ID => 値 の配列にする。
	 * 地域 ID は array_fill_keys() と同じく、整数以外を文字列にする。
	 * 配列でない $regions は空として扱う（foreach で読み飛ばしていたのと同じ）。
	 * $skipInvalidList が true のときは、list が配列でない要素を読み飛ばす（呼び出し元で is_array() を確かめていたのと同じ）。
	 * 文字列の要素は $list['list'] と同じ TypeError、$skipInvalidList が false のときの配列でない list は array_fill_keys() と同じ TypeError で止める
	 * @param mixed $regions
	 * @param bool $skipInvalidList
	 * @return array<int|string, mixed>
	 */
	public static function getValuesByRegionId($regions, $skipInvalidList = true) {
		$valuesByRegionId = array();
		if (!is_array($regions)) {
			return $valuesByRegionId;
		}
		foreach ($regions as $list) {
			if (is_string($list)) {
				throw new TypeError('Cannot access offset of type string on string');
			}
			$regionIds = null;
			$value = null;
			if (is_array($list)) {
				$regionIds = $list['list'] ?? null;
				$value = $list['value'] ?? null;
			}
			if (!is_array($regionIds)) {
				if ($skipInvalidList) {
					continue;
				}
				throw new TypeError('array_fill_keys(): Argument #1 ($keys) must be of type array, '.gettype($regionIds).' given');
			}
			foreach ($regionIds as $regionId) {
				if (!is_int($regionId)) {
					if ($regionId !== null && !is_scalar($regionId)) {
						throw new TypeError('The region id must be of type string, '.gettype($regionId).' given');
					}
					$regionId = (string)$regionId;
				}
				$valuesByRegionId[$regionId] = $value;
			}
		}
		return $valuesByRegionId;
	}

	/**
	 * @return list<array{list: list<int|string>, value: int|float|string}>
	 */
	public function getRegionTaxes() {
		/** @var string|null $regions regions 列の JSON 文字列 */
		$regions = $this->get('regions');
		if ($regions) {
			/** @var list<array{list: list<int|string>, value: int|float|string}> $regionTaxes 地域 ID の一覧 => その地域の税率 */
			$regionTaxes = Zend_Json::decode(html_entity_decode($regions));
			return $regionTaxes;
		}
		return array();
	}

	/**
	 * @return list<int|string>
	 */
	public function getTaxesOnCompound() {
		/** @var string|null $compoundOn compoundon 列の JSON 文字列 */
		$compoundOn = $this->get('compoundon');
		if ($compoundOn) {
			/** @var list<int|string> $compoundTaxIds 複合税の計算対象にする税 ID */
			$compoundTaxIds = Zend_Json::decode(html_entity_decode($compoundOn));
			return $compoundTaxIds;
		}
		return array();
	}

	/**
	 * @return string
	 */
	private function getTableNameFromType() {
		$tablename = self::INVENTORY_TAXES_TABLE_NAME;

		if($this->isShippingTax()) {
			$tablename = self::CHARGES_TAX_TABLE_NAME;
		}
		return $tablename;
	}

	/**
	 * @return int|string|false 税 ID（追加に失敗したら false）
	 */
	public function save() {
		$db = PearDatabase::getInstance();

		$taxId = $this->getId();
		if(!empty($taxId)) {
			$deleted = 0;
			if($this->isDeleted()) {
				$deleted = 1;
			}

			$compoundOn = Zend_Json::encode($this->get('compoundon'));
			$regions = Zend_Json::encode($this->get('regions'));

			$query = 'UPDATE '.$this->getTableNameFromType().' SET taxlabel=?, percentage=?, deleted=?, method=?, type=?, compoundon=?, regions=? WHERE taxid=?';
			$params = array($this->getName(), $this->get('percentage'), $deleted, $this->get('method'), $this->get('type'), $compoundOn, $regions, $taxId);
			$db->pquery($query,$params);
		} else {
			$taxId = $this->addTax();
		}
		return $taxId;
	}

	/**	Function used to add the tax type which will do database alterations
	 * @return int|false 追加した税の ID（getUniqueID が失敗したら false）
	*/
	public function addTax() {
		$adb = PearDatabase::getInstance();

		$tableName = $this->getTableNameFromType();
		$taxid = $adb->getUniqueID($tableName);
		$taxLabel = $this->getName();
		$percentage = $this->get('percentage');

		//if the tax is not available then add this tax.
		//Add this tax as a column in related table
		if($this->isShippingTax()) {
			$taxname = "shtax".$taxid;
			$query = "ALTER TABLE vtiger_inventoryshippingrel ADD COLUMN $taxname decimal(7,3) DEFAULT NULL";
		} else {
			$taxname = "tax".$taxid;
			$query = "ALTER TABLE vtiger_inventoryproductrel ADD COLUMN $taxname decimal(7,3) DEFAULT NULL";
		}
		$res = $adb->pquery($query, array());

		vimport('~~/include/utils/utils.php');

		if ($this->isProductTax()) {
			// TODO Review: if field addition is required in shipping-tax case too.
			// NOTE: shtax1, shtax2, shtax3 that is added as default should also be taken care.

			$inventoryModules = getInventoryModules();
			foreach ($inventoryModules as $moduleName) {
				$moduleInstance = Vtiger_Module::getInstance($moduleName);
				$blockInstance = Vtiger_Block::getInstance('LBL_ITEM_DETAILS',$moduleInstance);
				$field = new Vtiger_Field();

				$field->name = $taxname;
				$field->label = $taxLabel;
				$field->column = $taxname;
				$field->table = 'vtiger_inventoryproductrel';
				$field->uitype = '83';
				$field->typeofdata = 'V~O';
				$field->readonly = '0';
				$field->displaytype = '5';
				$field->masseditable = '0';

				$blockInstance->addField($field);
			}
		}

		//if the tax is added as a column then we should add this tax in the list of taxes
		if($res) {
			$deleted = 0;
			if($this->isDeleted()) {
				$deleted = 1;
			}

			$compoundOn = Zend_Json::encode($this->get('compoundon'));
			$regions = Zend_Json::encode($this->get('regions'));

			$query = 'INSERT INTO '.$tableName.' values(?,?,?,?,?,?,?,?,?)';
			$params = array($taxid, $taxname, $taxLabel, $percentage, $deleted, $this->get('method'), $this->get('type'), $compoundOn, $regions);
			$adb->pquery($query, $params);
			return $taxid;
		}
		throw new Error('Error occurred while adding tax');
	}

	/**
	 * @return int|string|null
	 */
	public function updateTaxStatus() {
		$db = PearDatabase::getInstance();
		$taxId = $this->getId();
		$db->pquery('UPDATE '.$this->getTableNameFromType().' SET deleted=? WHERE taxid=?', array($this->get('deleted'), $taxId));
		return $taxId;
	}

	/**
	 * @return string|null|false
	 */
	public static function getSelectedDefaultTaxMode() {
		$db = PearDatabase::getInstance();
		
		$result = $db->pquery('SELECT defaultvalue FROM vtiger_field WHERE fieldname = ? LIMIT 1', array('hdnTaxType'));
		if ($db->num_rows($result)) {
			return $db->query_result($result, 0, 'defaultvalue');
		}

		return false;
	}

	/**
	 * @return array<int|string, Inventory_TaxRecord_Model>
	 */
	public static function getProductTaxes() {
		vimport('~~/include/utils/InventoryUtils.php');
		$taxes = getAllTaxes();
		$recordList = array();
		foreach($taxes as $taxInfo) {
			$taxRecord = new self();
			$taxRecord->setData($taxInfo)->setType(self::PRODUCT_AND_SERVICE_TAX);
			$recordList[$taxRecord->getId()] = $taxRecord;
		}
		return $recordList;
	}

	/**
	 * @return array<int|string, Inventory_TaxRecord_Model>
	 */
	public static function getChargeTaxes() {
		vimport('~~/include/utils/InventoryUtils.php');
		$taxes = getAllTaxes('all','sh');
		$recordList = array();
		foreach($taxes as $taxInfo) {
			$taxRecord = new self();
			$taxRecord->setData($taxInfo)->setType(self::SHIPPING_AND_HANDLING_TAX);
			$recordList[$taxRecord->getId()] = $taxRecord;
		}
		return $recordList;
	}

	/**
	 * @param int|string $id
	 * @return Inventory_TaxRecord_Model
	 * @param int|string|null $type
	 */
	public static function getInstanceById($id, $type = self::PRODUCT_AND_SERVICE_TAX) {
		$db = PearDatabase::getInstance();
		$tablename = self::INVENTORY_TAXES_TABLE_NAME;

		if($type == self::SHIPPING_AND_HANDLING_TAX) {
			$tablename = self::CHARGES_TAX_TABLE_NAME;
		}

		$query = 'SELECT * FROM '.$tablename.' WHERE taxid=?';
		$result = $db->pquery($query,array($id));
		$taxRecordModel = new self();
		if($db->num_rows($result) > 0) {
			$row = $db->query_result_rowdata($result,0);
			// 行を取得できなかったときは空のモデルを返す
			if ($row === false) {
				return $taxRecordModel;
			}
			$taxRecordModel->setData($row)->setType($type)->set('taxType', $row['type']);
		}
		return $taxRecordModel;
	}

	/**
	 * @param string $label
	 * @return bool
	 * @param int|string|false $excludedId
	 * @param int|string|null $type
	 */
	public static function checkDuplicate($label, $excludedId = false, $type = self::PRODUCT_AND_SERVICE_TAX) {
		$db = PearDatabase::getInstance();
		$tablename = self::INVENTORY_TAXES_TABLE_NAME;
		if($type == self::SHIPPING_AND_HANDLING_TAX) {
			$tablename = self::CHARGES_TAX_TABLE_NAME;
		}

		$query = 'SELECT 1 FROM '.$tablename.' WHERE taxlabel=?';
		$params = array($label);

		if ($excludedId) {
			$query .= ' AND taxid != ?';
			$params[] = $excludedId;
		}
		$result = $db->pquery($query,$params);
		return ($db->num_rows($result) > 0) ? true : false;
	}

	/**
	 * @param int|string|null $taxId
	 * @param int|string|null $type
	 * @return array<int|string, Inventory_TaxRecord_Model>
	 */
	public static function getSimpleTaxesList($taxId, $type = self::PRODUCT_AND_SERVICE_TAX) {
		$db = PearDatabase::getInstance();
		$tableName = self::INVENTORY_TAXES_TABLE_NAME;

		if($type == self::SHIPPING_AND_HANDLING_TAX) {
			$tableName = self::CHARGES_TAX_TABLE_NAME;
		}

		$simpleTaxModelsList = array();
		$query = 'SELECT taxid, taxlabel, percentage FROM '.$tableName.' WHERE method=? AND deleted=?';
		$params = array('Simple', 0);

		if ($taxId) {
			$query .= ' AND taxid != ?';
			$params[] = $taxId;
		}

		$result = $db->pquery($query, $params);
		while($rowData = $db->fetch_array($result)) {
			$taxRecordModel = new self($rowData);
			$taxRecordModel->setType($type);
			$simpleTaxModelsList[$taxRecordModel->getId()] = $taxRecordModel;
		}
		return $simpleTaxModelsList;
	}

	/**
	 * @param int|string|null $type
	 * @param int|string $regionId
	 * @return array<int|string, Inventory_TaxRecord_Model>
	 */
	public static function getInstancesByRegionId($regionId, $type = self::PRODUCT_AND_SERVICE_TAX) {
		$db = PearDatabase::getInstance();
		$tableName = self::INVENTORY_TAXES_TABLE_NAME;
		if($type == self::SHIPPING_AND_HANDLING_TAX) {
			$tableName = self::CHARGES_TAX_TABLE_NAME;
		}

		$recordModelsList = array();
		$result = $db->pquery('SELECT * FROM '.$tableName.' WHERE regions LIKE (?)', array("%\"$regionId\"%"));
		while($rowData = $db->fetch_array($result)) {
			$taxRecordModel = new self($rowData);
			$taxRecordModel->setType($type);
			$recordModelsList[$taxRecordModel->getId()] = $taxRecordModel;
		}
		return $recordModelsList;
	}

	/**
	 * @param bool $active
	 * @return array<int|string, array<int|string, string|null>> 税 ID => vtiger_inventorytaxinfo の行
	 */
	public static function getDeductTaxesList($active = true) {
		$db = PearDatabase::getInstance();
		$tableName = Inventory_TaxRecord_Model::INVENTORY_TAXES_TABLE_NAME;

		$where = '';
		if ($active) {
			$where = ' AND deleted=0';
		}

		$deductTaxesList = array();
		$result = $db->pquery("SELECT * FROM $tableName WHERE method=? $where", array('Deducted'));
		while($rowData = $db->fetch_array($result)) {
			$deductTaxesList[$rowData['taxid']] = $rowData;
		}
		return $deductTaxesList;
	}
}
