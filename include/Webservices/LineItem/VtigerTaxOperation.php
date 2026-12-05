<?php
/*+*******************************************************************************
 *  The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *
 *********************************************************************************/

require_once "include/Webservices/VtigerActorOperation.php";
require_once 'include/Webservices/LineItem/VtigerTaxMeta.php';
require_once("include/events/include.inc");
require_once 'modules/com_vtiger_workflow/VTEntityCache.inc';
require_once 'data/CRMEntity.php';
require_once 'include/events/SqlResultIterator.inc';
require_once 'include/Webservices/LineItem/VtigerLineItemMeta.php';
require_once 'include/Webservices/Retrieve.php';
require_once 'include/Webservices/Update.php';
require_once 'include/Webservices/Utils.php';
require_once 'modules/Emails/mail.php';


/**
 * Description of VtigerTaxOperation
 */
class VtigerTaxOperation  extends VtigerActorOperation {

	/**
	 * 値を文字列にする。null は空文字（文字列関数に渡したときと同じ）。
	 * 文字列にできない値（配列など）は TypeError にする
	 * @param mixed $value
	 * @return string
	 */
	private static function toStringValue($value) {
		if ($value !== null && !is_scalar($value)) {
			throw new TypeError('The value must be of type string, '.gettype($value).' given');
		}
		return (string)$value;
	}

	/**
	 * 値を配列のキーにしたときと同じ値にする（null は空文字、bool・float は整数）。
	 * キーにできない値（配列など）は、PHP と同じく TypeError にする
	 * @param mixed $value
	 * @return int|string
	 */
	private static function toArrayKey($value) {
		if (is_int($value) || is_string($value)) {
			return $value;
		}
		if ($value === null) {
			return '';
		}
		if (is_bool($value) || is_float($value)) {
			return (int)$value;
		}
		throw new TypeError('Illegal offset type');
	}

	/**
	 * @param VtigerWebserviceObject $webserviceObject
	 * @param PearDatabase $adb
	 * @param Logger $log
	 */
	public function __construct($webserviceObject, $user, $adb, $log) {
		parent::__construct($webserviceObject,$user,$adb,$log);
		$entityTableName = $this->getActorTables();
		if($entityTableName === null){
			throw new WebServiceException(WebServiceErrorCode::$UNKOWNENTITY,"Entity is not associated with any tables");
		}
		$this->entityTableName = $entityTableName;
		$this->meta = new VtigerTaxMeta($this->entityTableName,$webserviceObject,$adb,$user);
		$this->moduleFields = null;
	}

	/**
	 * @param string $elementType
	 */
	public function create($elementType, $taxElement) {
		$element = $this->restrictFields($taxElement);

		/** @var string $taxElementName */
		$taxElementName = $taxElement['taxname'];
		$taxFormula = $taxElement[$taxElementName.'_formula'];
		if (!$taxFormula) {
			$taxFormula = $taxElement['formula'];
		}
		$element['formula'] = $taxFormula;

		$taxName = $this->getNewTaxName();
		$element['taxname'] = $taxName;
		$element['deleted'] = 0;
		$element = $this->sanitizeElementForInsert($element);
		$createdElement = parent::create($elementType, $element);
		$sql = "alter table vtiger_inventoryproductrel add column $taxName decimal(7,3)";
		$result = $this->pearDB->pquery($sql,array());
		if(!is_object($result)) {
			list($typeId,$id) = vtws_getIdComponents(self::toStringValue($element['id']));
			$this->dropRow($id);
			throw new WebServiceException(WebServiceErrorCode::$DATABASEQUERYERROR,
				"Database error while adding tax column($taxName) for inventory lineitem table");
		}
		return $createdElement;
	}

	public function update($element) {
		$element['taxname'] = $this->getTaxName($element);
		$element = $this->sanitizeElementForInsert($element);

		return parent::update($element);
	}

	/**
	 * @param string $id webservice の ID
	 * @return array<string, string>
	 */
	public function delete($id) {
		$ids = vtws_getIdComponents($id);
		$elemId = $ids[1];

		$result = null;
		$query = 'update '.$this->entityTableName.' set deleted=1 where '.$this->meta->getObectIndexColumn().'=?';
		$transactionSuccessful = vtws_runQueryAsTransaction($query,array($elemId),$result);
		if(!$transactionSuccessful){
			throw new WebServiceException(WebServiceErrorCode::$DATABASEQUERYERROR,
				"Database error while performing required operation");
		}
		return array("status"=>"successful");
	}

	/**
	 * @param string $id
	 * @return void
	 */
	private function dropRow($id) {
		$sql = 'delete from vtiger_inventorytaxinfo where taxid = ?';
		$params = array($id);
		$result = $this->pearDB->pquery($sql, $params);
	}

	/**
	 * @return string|null
	 */
	private function getCurrentTaxName() {
		$sql = 'select taxname from vtiger_inventorytaxinfo order by taxid desc limit 1';
		$params = array();
		$result = $this->pearDB->pquery($sql, $params);
		$it = new SqlResultIterator($this->pearDB, $result);
		$currentTaxName = null;
		foreach ($it as $row) {
			/** @var SqlResultIteratorRow $row */
			$currentTaxName = $row->get('taxname');
		}
		return $currentTaxName;
	}

	/**
	 * Function get tax name
	 * @param array<string, mixed> $element
	 * @return string|null taxName
	 */
	private function getTaxName($element) {
		if ($element['taxlabel']) {
			$sql = 'SELECT taxname FROM vtiger_inventorytaxinfo WHERE taxlabel = ?';
			$params = array($element['taxlabel']);
			$result = $this->pearDB->pquery($sql, $params);
			$it = new SqlResultIterator($this->pearDB, $result);
			$taxName = NULL;
			foreach ($it as $row) {
				/** @var SqlResultIteratorRow $row */
				$taxName = $row->get('taxname');
			}
			return $taxName;
		}
		return $this->getCurrentTaxName();
	}

	/**
	 * @return string
	 */
	private function getNewTaxName() {
		$currentTaxName = $this->getCurrentTaxName();

		if(empty($currentTaxName)) {
			return 'tax1';
		}

		$matches = null;
		if ( preg_match('/tax(\d+)/', $currentTaxName, $matches) === 1 ) {
			$taxNumber = (int) $matches[1];
			$taxNumber++;
			return 'tax'.$taxNumber;
		}
		return 'tax1';
	}

	/**
	 * @param string $id webservice の ID
	 */
	public function retrieve($id) {
		$element = parent::retrieve($id);

		//Constructing regions as element fields
		/** @var list<array{list: list<int|string>, value: mixed}>|null $regions */
		$regions = Zend_Json::decode(html_entity_decode(self::toStringValue($element['regions'])));
		if ($regions) {
			$allRegions = getAllRegions();
			foreach ($allRegions as $regionId => $regionInfo) {
				$regionInfo['name'] = strtolower(str_replace(' ', '_', self::toStringValue($regionInfo['name'])));
				$allRegions[$regionId] = $regionInfo;
			}

			foreach ($regions as $regionInfo) {
				foreach ($regionInfo['list'] as $regionId) {
					$element[$allRegions[$regionId]['name']] = $regionInfo['value'];
				}
			}
		}
		unset($element['regions']);

		//Constructing compound info as element field
		/** @var list<int|string>|null $compoundOn */
		$compoundOn	= Zend_Json::decode(html_entity_decode(self::toStringValue($element['compoundon'])));
		if ($compoundOn) {
			$allTaxes = array();
			$allItemTaxes = getAllTaxes();
			foreach ($allItemTaxes as $taxInfo) {
				$allTaxes[$taxInfo['taxid']] = $taxInfo;
			}

			$compoundInfo = '';
			foreach ($compoundOn as $taxId) {
				// 無効になった税の ID のときは、元のコードと同じく null（空文字）として扱う
				$compoundInfo = "$compoundInfo+".($allTaxes[$taxId]['taxname'] ?? null);
			}
			$element[self::toStringValue($element['taxname']).'_formula'] = ltrim($compoundInfo, '+');
		}
		unset($element['compoundon']);

		return $element;
	}

	/**
	 * Function to sanitize element for insert
	 * @param array<string, mixed> $element
	 * @return array<string, mixed>
	 */
	private function sanitizeElementForInsert($element) {
		$compoundOn = $regions = array();
		$type = 'Fixed';
		$method = 'Simple';

		$taxFormula = $element[self::toStringValue($element['taxname']).'_formula'];
		if (!$taxFormula) {
			$taxFormula = $element['formula'];
		}

		if ($taxFormula) {
			$taxFormulaElements = explode('+', self::toStringValue($taxFormula));
			$sql = 'SELECT taxid, method FROM vtiger_inventorytaxinfo WHERE taxname IN ('.generateQuestionMarks($taxFormulaElements).')';
			$params = $taxFormulaElements;
			$result = $this->pearDB->pquery($sql, $params);
			$it = new SqlResultIterator($this->pearDB, $result);
			foreach ($it as $row) {
				/** @var SqlResultIteratorRow $row */
				if ($row->get('method') === 'Simple') {
					$compoundOn[] = $row->get('taxid');
				}
			}
		}
		if ($compoundOn) {
			$method = 'Compound';
		}

		$regionsList = array();
		$allRegions = getAllRegions();
		foreach ($allRegions as $regionId => $regionInfo) {
			$regionName = strtolower(str_replace(' ', '_', self::toStringValue($regionInfo['name'])));
			if (array_key_exists($regionName, $element)) {
				$regionValue = $element[$regionName];
				$regionsList[self::toArrayKey($regionValue)][] = $regionId;
			}
		}

		foreach ($regionsList as $regionValue => $regions) {
			$regions[] = array('list' => $regions, 'value' => $regionValue);
		}
		if ($regions) {
			$type = 'Variable';
		}

		if ($element['method'] === 'Deducted' && !$compoundOn && !$regions) {
			$method = 'Deducted';
		}

		$element['type'] = $type;
		$element['method'] = $method;
		$element['regions'] = Zend_Json::encode($regions);
		$element['compoundon'] = Zend_Json::encode($compoundOn);

		return $element;
	}

}
?>