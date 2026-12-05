<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

require_once "include/Webservices/VtigerActorOperation.php";
require_once "include/Webservices/LineItem/VtigerInventoryOperation.php";
require_once("include/events/include.inc");
require_once 'modules/com_vtiger_workflow/VTEntityCache.inc';
require_once 'data/CRMEntity.php';
require_once 'include/events/SqlResultIterator.inc';
require_once 'include/Webservices/LineItem/VtigerLineItemMeta.php';
require_once 'include/Webservices/Retrieve.php';
require_once 'include/Webservices/Update.php';
require_once 'include/Webservices/Utils.php';
require_once 'modules/Emails/mail.php';
require_once 'include/utils/InventoryUtils.php';

/**
 * Description of VtigerLineItemOperation
 */
class VtigerLineItemOperation extends VtigerActorOperation {
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var array<string, array{label: string, percentage: mixed}> */
	public $providedTaxList;

	/** @var array<int|string, mixed> */
	private static $lineItemCache = array();
	/** @var mixed */
	private $taxType = null;
	/** @var string */
	private $Individual = 'Individual';
	/** @var string|null */
	private $newId = null;
	/** @var array<string, array{label?: mixed, percentage: mixed}> */
	private $taxList = null;
	/** @var array<string, array{percentage: null}>|null */
	private $inActiveTaxList = null;
	/** @var array<int|string, string|false> */
	private static $parentCache = array();

	/**
	 * @param VtigerWebserviceObject $webserviceObject
	 * @param Users|Users_Record_Model $user
	 * @param PearDatabase $adb
	 * @param Logger $log
	 */
	public function __construct($webserviceObject,$user,$adb,$log) {
		$this->user = $user;
		$this->log = $log;
		$this->webserviceObject = $webserviceObject;
		$this->pearDB = $adb;
		$entityTableName = $this->getActorTables();
		if($entityTableName === null){
			throw new WebServiceException(WebServiceErrorCode::$UNKOWNENTITY, 'Entity is not associated with any tables');
		}
		$this->entityTableName = $entityTableName;
		$this->meta = new VtigerLineItemMeta($this->entityTableName,$webserviceObject,$adb,$user);
		$this->moduleFields = null;
		$this->taxList = array();
		$this->inActiveTaxList = array();
	}

	/**
	 * @param string $elementType
	 * @param array<string, mixed> $element
	 * @return int
	 */
	protected function getNextId($elementType, $element) {
		$sql = 'SELECT MAX('.$this->meta->getIdColumn().') as maxvalue_lineitem_id FROM '.$this->entityTableName;
		$result = $this->pearDB->pquery($sql,array());
		$numOfRows = $this->pearDB->num_rows($result);

		$row = null;
		for ($i=0; $i<$numOfRows; $i++) {
			$row = $this->pearDB->query_result($result, $i, 'maxvalue_lineitem_id');
		}

		$id = (int)$row + 1;
		return $id;
	}

	/**
	 * 要素の webservice ID（"<モジュールの番号>x<レコードの番号>" の文字列）を取り出す
	 * 明細の商品が削除済みのときなどは null のため、元の処理と同じく空文字として扱う
	 * @param array<string, mixed> $element
	 * @param string $key
	 * @return string
	 */
	private function getElementWsId($element, $key) {
		$id = $element[$key];
		if ($id !== null && !is_scalar($id)) {
			// 文字列にできない値は explode() と同じく TypeError にする
			throw new TypeError('explode(): Argument #2 ($string) must be of type string');
		}
		// explode() などに渡したときと同じく文字列にする（null は空文字）
		return (string)$id;
	}

	/**
	 * 計算に使う値を数値にする（算術演算と同じ変換をし、数値にできない値は算術演算と同じく TypeError）
	 * @param mixed $value
	 * @return int|float
	 */
	private static function toNumber($value) {
		if (is_int($value) || is_float($value)) {
			return $value;
		}
		if (is_numeric($value)) {
			return $value + 0;
		}
		if (is_string($value) && preg_match('/^\s*[+-]?(\d+(\.\d*)?|\.\d+)/', $value)) {
			// 先頭だけが数値の文字列は、算術演算と同じく先頭の数値を使う
			return (float)$value;
		}
		if ($value === null || is_bool($value)) {
			return (int)$value;
		}
		throw new TypeError('Unsupported operand types');
	}

	/**
	 * 親（在庫系のレコード）の税の種類（individual / group）
	 * @param array<string, mixed> $parent
	 * @return string
	 */
	private static function getParentTaxType($parent) {
		$taxType = $parent['hdnTaxType'];
		if ($taxType !== null && !is_scalar($taxType)) {
			// 文字列にできない値は strcasecmp() と同じく TypeError にする
			throw new TypeError('strcasecmp(): Argument #1 ($string1) must be of type string');
		}
		// strcasecmp() に渡していた値と同じ文字列にする（null は空文字）
		return (string)$taxType;
	}

	/**
	 * 数値の項目の値を (float) と同じ変換で float にする
	 * @param mixed $value
	 * @return float
	 */
	private static function toFloat($value) {
		if (is_scalar($value) || $value === null) {
			return (float)$value;
		}
		// 配列・オブジェクトは (float) と同じく、空の配列は 0、それ以外は 1 になる
		return (float)(bool)$value;
	}

	/**
	 * @param array<string, mixed> $lineItem
	 * @param array<string, mixed> $parent
	 * @return void
	 */
	public function recreate($lineItem,$parent){
		$components = vtws_getIdComponents($this->getElementWsId($lineItem, 'id'));
		$this->newId = $components[1];
		$elementType = 'LineItem';
		$this->initTax($lineItem, $parent);
		$this->_create($elementType, $lineItem);
	}

	/**
	 * Function gives all the line items related to inventory records
	 * @param int|string|list<int|string> $parentId - record id or array of the inventory record id's
	 * @return list<array<string, mixed>> - list of line items
	 * @throws WebServiceException - Database error
	 */
	public function getAllLineItemForParent($parentId){
		$result = null;

		if (!is_array($parentId)) {
			$parentId = array($parentId);
		}

		$query = "SELECT vtiger_crmentity.label AS productname,vtiger_crmentity.setype AS entitytype,vtiger_crmentity.deleted AS deleted, {$this->entityTableName}.*
						FROM {$this->entityTableName}
						LEFT JOIN vtiger_crmentity ON vtiger_crmentity.crmid=vtiger_inventoryproductrel.productid
						WHERE id IN (". generateQuestionMarks($parentId) .")";

		$transactionSuccessful = vtws_runQueryAsTransaction($query,array($parentId),$result);
		if(!$transactionSuccessful){
			throw new WebServiceException(WebServiceErrorCode::$DATABASEQUERYERROR, 'Database error while performing required operation');
		}
		$lineItemList = array();
		if($result){
			$rowCount = $this->pearDB->num_rows($result);
			for ($i = 0 ; $i < $rowCount ; ++$i) {
				$rowElement = $this->pearDB->query_result_rowdata($result,$i);
				if ($rowElement === false) {
					// 件数の範囲内の行は必ず取得できる
					continue;
				}
				$element = $rowElement;
				$element['parent_id'] = $parentId;
				$productName = $element['productname'];
				$entityType = $element['entitytype'];
				$id = vtws_getId($this->meta->getEntityId(), $rowElement['lineitem_id']);
				$element = DataTransform::filterAndSanitize($element,$this->meta);
				$element['product_name'] = $productName;
				$element['entity_type'] = $entityType;
				$element['id'] = $id;
				$element['deleted'] = $rowElement['deleted'];
				$lineItemList[] = $element;
			}
		}
		return $lineItemList;
	}

	/**
	 * @param string $elementType
	 * @param array<string, mixed> $element
	 * @return array<string, mixed>
	 */
	public function _create($elementType, $element){
		$createdElement = parent::create($elementType, $element);
		$productId = vtws_getIdComponents($this->getElementWsId($element, 'productid'));
		$productId = $productId[1];

		$parentWsId = $this->getElementWsId($element, 'parent_id');
		$parentTypeHandler = vtws_getModuleHandlerFromId($parentWsId, $this->user);
		$parentTypeMeta = $parentTypeHandler->getMeta();
		$parentType = $parentTypeMeta->getEntityName();
		$parent = $this->getParentById($parentWsId);
		if($parentType != 'PurchaseOrder') {
			$quantity = $element['quantity'];
			if ($quantity !== null && !is_int($quantity) && !is_float($quantity) && !is_string($quantity)) {
				// 数量にできない値は、updateStk() の中の getInventoryNumericValue() と同じ TypeError で止める
				throw new TypeError('The inventory value must be numeric, '.gettype($quantity).' given');
			}
			//update the stock with existing details
			updateStk($productId,$quantity,'',array(),$parentType);
		}

		$this->initTax($element, $parent);
		$this->updateTaxes($createdElement);
		$createdElement['incrementondel'] = '1';
		if(strcasecmp(self::getParentTaxType($parent), $this->Individual) ===0){
			$createdElement = $this->appendTaxInfo($createdElement);
		}
		return $createdElement;
	}

	/**
	 * @param array<string, mixed> $element
	 * @return array<string, mixed>
	 */
	private function appendTaxInfo($element) {
		$meta = $this->getMeta();
		$moduleFields = $meta->getModuleFields();
		foreach ($moduleFields as $fieldName=>$field) {
			if(preg_match('/tax\d+/', $fieldName) != 0){
				if(isset($this->taxList[$fieldName])){
					$element[$fieldName] = $this->taxList[$fieldName]['percentage'];
				}else{
					$element[$fieldName] = '0.000';
				}
			}
		}
		return $element;
	}

	/**
	 * @param array<string, mixed> $element
	 * @param array<string, mixed> $parent
	 * @return array<string, mixed>
	 */
	private function resetTaxInfo($element, $parent) {
		$productTaxInfo = array();
		if(empty($this->taxType)){
			list($typeId,$recordId) = vtws_getIdComponents($this->getElementWsId($element, 'productid'));
			$productTaxInfo = $this->getProductTaxList($recordId);
		}
		if(php7_count($productTaxInfo) == 0 && strcasecmp(self::getParentTaxType($parent), $this->Individual) !==0) {
			$meta = $this->getMeta();
			$moduleFields = $meta->getModuleFields();
			foreach ($moduleFields as $fieldName=>$field) {
				if(preg_match('/tax\d+/', $fieldName) != 0){
					$element[$fieldName] = '0.000';
				}
			}
		}
		return $element;
	}

	/**
	 * @param array<string, mixed> $createdElement
	 * @return void
	 */
	private function updateTaxes($createdElement){
		if (php7_count($this->taxList) > 0 || (is_array($this->inActiveTaxList) && php7_count($this->inActiveTaxList) > 0)) {
			$taxList = $this->taxList;
			if (is_array($this->inActiveTaxList) && php7_count($this->inActiveTaxList) > 0) {
				$taxList = array_merge($taxList, $this->inActiveTaxList);
			}
			$id = vtws_getIdComponents($this->getElementWsId($createdElement, 'id'));
			$id = $id[1];
			$sql = 'UPDATE vtiger_inventoryproductrel set ';
			$sql .= implode('=?,',array_keys($taxList));
			$sql .= '=? WHERE lineitem_id = ?';
			$params = array();
			foreach ($taxList as $taxInfo) {
				$params[] = $taxInfo['percentage'];
			}
			$params[] = $id;
			$result = null;
			$transactionSuccessful = vtws_runQueryAsTransaction($sql,$params,$result);
			if(!$transactionSuccessful){
				throw new WebServiceException(WebServiceErrorCode::$DATABASEQUERYERROR, 'Database error while performing required operation');
			}
		}
	}

	/**
	 * @param array<string, mixed> $element
	 * @param array<string, mixed> $parent
	 * @return void
	 */
	private function initTax($element, $parent) {
		$this->taxList = array();
		$this->inActiveTaxList = array();
		$allTaxes = getAllTaxes();
		if (!empty($element['parent_id'])) {
			$this->taxType = $parent['hdnTaxType'];
		}
		$productId = vtws_getIdComponents($this->getElementWsId($element, 'productid'));
		$productId = $productId[1];
		if (strcasecmp(self::getParentTaxType($parent), $this->Individual) === 0) {
			$found = false;
			$meta = $this->getMeta();
			$moduleFields = $meta->getModuleFields();
			$productTaxList = $this->getProductTaxList($productId);
			if (php7_count($productTaxList) > 0) {
				$this->providedTaxList = array();
				foreach ($moduleFields as $fieldName => $field) {
					if (preg_match('/tax\d+/', $fieldName) != 0) {
						if (isset($element[$fieldName])) {
							$found = true;
							if (isset($productTaxList[$fieldName])) {
								$this->providedTaxList[$fieldName] = array(
									'label' => $field->getFieldLabelKey(),
									'percentage' => $element[$fieldName]
								);
							}
						}
					}
				}

				if ($found) {
					$this->taxList = $this->providedTaxList;
				}
			}
		} else {
			$meta = $this->getMeta();
			$moduleFields = $meta->getModuleFields();
			$found = false;
			foreach ($moduleFields as $fieldName => $field) {
				if (preg_match('/tax\d+/', $fieldName) != 0) {
					$found = true;
					if (isset($element[$fieldName])) {
						$this->taxList[$fieldName] = array(
							'label' => $field->getFieldLabelKey(),
							'percentage' => $element[$fieldName]
						);
					}
				}
			}
			if(!$found) {
				foreach ($allTaxes as $taxInfo) {
					if ($taxInfo['deleted'] == '0') {
						$this->taxList[$taxInfo['taxname']] = array(
							'label' => $field->getFieldLabelKey(),
							'percentage' => $taxInfo['percentage']
						);
					}
				}
			}
		}
		foreach ($allTaxes as $taxInfo) {
			if ($taxInfo['deleted'] == '1' && !array_key_exists((string)$taxInfo['taxname'], $this->taxList)) {
				$this->inActiveTaxList[$taxInfo['taxname']] = array('percentage' => NULL);
			}
		}
	}

	/**
	 * @param string $parentId
	 * @return void
	 */
	public function cleanLineItemList($parentId){
		$components = vtws_getIdComponents($parentId);
		$pId = $components[1];

		$parentTypeHandler = vtws_getModuleHandlerFromId($parentId, $this->user);
		$parentTypeMeta = $parentTypeHandler->getMeta();
		$parentType = $parentTypeMeta->getEntityName();

		$parentObject = CRMEntity::getInstance($parentType);
		$parentObject->id = $pId;
		$lineItemList = $this->getAllLineItemForParent($pId);
		deleteInventoryProductDetails($parentObject);
		$this->resetInventoryStockById($parentId);
	}

	/**
	 * @param string $elementType
	 * @param list<array<string, mixed>> $lineItemList
	 * @param array<string, mixed> $parent
	 * @return void
	 */
	public function setLineItems($elementType, $lineItemList, $parent){
		$currentValue = vglobal('updateInventoryProductRel_deduct_stock');
		vglobal('updateInventoryProductRel_deduct_stock', false);
		$sequenceNo = 1;
		foreach ($lineItemList as $lineItem) {
		$lineItem['parent_id'] = $parent['id'];
			$lineItem['sequence_no'] = $sequenceNo++;
			$this->initTax($lineItem, $parent);
			$id = vtws_getIdComponents($this->getElementWsId($lineItem, 'parent_id'));
			$this->newId = $id[1];
			$this->create($elementType, $lineItem);
		}
		$element['parent_id'] = $parent['id'];
		vglobal('updateInventoryProductRel_deduct_stock', true);
		$this->updateInventoryStock($element,$parent);
		vglobal('updateInventoryProductRel_deduct_stock', $currentValue);
	}

	/**
	 * @param string $elementType
	 * @param array<string, mixed> $element
	 * @return array<string, mixed>
	 */
	public function create($elementType, $element) {
		$parentWsId = $this->getElementWsId($element, 'parent_id');
		$parentId = vtws_getIdComponents($parentWsId);
		$parentId = $parentId[1];

		$parent = $this->getParentById($parentWsId);
		if (!isset($element['listprice']) && $element['listprice'] == '') {
			$productId = vtws_getIdComponents($this->getElementWsId($element, 'productid'));
			$productId = $productId[1];
			$element['listprice'] = $this->getProductPrice($productId);
		}
		$element = $this->calculateNetprice($element); 
		$id = vtws_getIdComponents($parentWsId);
		$this->newId = $id[1];
		$createdLineItem = $this->_create($elementType, $element);
		$updatedLineItemList = $createdLineItem;
		$updatedLineItemList['parent_id'] = $element['parent_id'];
		$this->setCache($parentId, $updatedLineItemList);
		return $createdLineItem;
	}
	
	/**
	 * @param array<string, mixed> $element
	 * @return array<string, mixed>
	 */
	public function calculateNetprice($element) {
		global $current_user;
		$productId = $this->getElementWsId($element, 'parent_id');
		$parent = $this->getParentById($productId);
		$listPrice = $element['listprice'];
		$quantity = $element['quantity'];
		$discount_amount = $element['discount_amount'];
		$discount_percent = $element['discount_percent'];
		$productTotal = self::toFloat($listPrice) * self::toFloat($quantity);
		$total_after_discount = $productTotal;

		if (!empty($discount_amount)) {
			$total_after_discount -= self::toNumber($discount_amount);
		}
		if (!empty($discount_percent)) {
			$percentage_discount = ((double)$productTotal * self::toFloat($discount_percent)) / 100;
			$total_after_discount -= $percentage_discount;
		}

		$this->initTax($element, $parent);
		$tax_net = null;
		if (strcasecmp(self::getParentTaxType($parent), $this->Individual) === 0) {
			$tax_net = 0;
			foreach ($this->taxList as $taxname => $taxArray) {
				$taxValue = $taxArray['percentage'];
				$tax_net += (self::toNumber($taxValue) * $total_after_discount) / 100;
			}
		}

		$net_price = number_format(($total_after_discount + $tax_net), getCurrencyDecimalPlaces($current_user), '.', '');
		$element['netprice'] = $net_price;
		return $element;
	}

	/**
	 * @param string $id
	 * @return array<string, mixed>
	 */
	public function retrieve($id) {
		$element = parent::retrieve($id);
		$element['id'] = $id;
		$parent = $this->getParentById($this->getElementWsId($element, 'parent_id'));
		return $this->resetTaxInfo($element, $parent);
	}

	/**
	 * @param array<string, mixed> $element
	 * @return array<string, mixed>
	 */
	public function update($element) {
		$parentWsId = $this->getElementWsId($element, 'parent_id');
		$parentId = vtws_getIdComponents($parentWsId);
		$parentId = $parentId[1];
		$parentTypeHandler = vtws_getModuleHandlerFromId($parentWsId, $this->user);
		$parentTypeMeta = $parentTypeHandler->getMeta();
		$parentType = $parentTypeMeta->getEntityName();
		$parentObject = CRMEntity::getInstance($parentType);
		$parentObject->id = $parentId;
		$lineItemList = $this->getAllLineItemForParent($parentId);
		$parent = $this->getParentById($parentWsId);
		$location = $this->getLocationById($lineItemList, $element['id']);
		if($location === false){
			throw new WebServiceException('UNKOWN_CHILD','given line item is not child of parent');
		}
		if(empty($element['listprice'])){
			$productId = vtws_getIdComponents($this->getElementWsId($element, 'productid'));
			$productId = $productId[1];
			$element['listprice'] = $this->getProductPrice($productId);
		}
		$lineItemList[$location] = $element;
		deleteInventoryProductDetails($parentObject);
		$this->resetInventoryStock($element, $parent);
		$updatedLineItemList = array();
		$elementType = 'LineItem';
		$createdElement = null;
		foreach ($lineItemList as $lineItem) {
			$id = vtws_getIdComponents($this->getElementWsId($lineItem, 'id'));
			$this->newId = $id[1];
			$updatedLineItemList[] = $this->_create($elementType, $lineItem);
			if($element == $lineItem){
				$createdElement = $updatedLineItemList[php7_count($updatedLineItemList) - 1];
			}
		}
		$this->setCache($parentId, $updatedLineItemList);
		$this->updateInventoryStock($element,$parent);
		$this->updateParent($element, $parent);
		if ($createdElement === null) {
			// 更新した明細は必ず一覧に含まれる（含まれないときは親の子でないときと同じ扱い）
			throw new WebServiceException('UNKOWN_CHILD','given line item is not child of parent');
		}
		return $createdElement;
	}

	/**
	 * @param string $productId
	 * @return mixed
	 */
	function getProductPrice($productId){
		$db = PearDatabase::getInstance();
		$sql = "select unit_price from vtiger_products where productid=?";
		$params = array($productId);
		$result = null;
		$transactionSuccessful = vtws_runQueryAsTransaction($sql,$params,$result);
		if(!$transactionSuccessful){
			throw new WebServiceException(WebServiceErrorCode::$DATABASEQUERYERROR, 'Database error while performing required operation');
		}
		$price = 0;
		$it = new SqlResultIterator($db, $result);
		foreach ($it as $row) {
			/** @var SqlResultIteratorRow $row */
			$price = $row->get('unit_price');
		}
		return $price;
	}

	/**
	 * @param list<array<string, mixed>> $lineItemList
	 * @param mixed $id
	 * @return int|false
	 */
	private function getLocationById($lineItemList, $id){
		foreach ($lineItemList as $index=>$lineItem) {
			if($lineItem['id'] == $id){
				return $index;
			}
		}
		return false;
	}

	/**
	 * @param string $id
	 * @return array<string, string>
	 */
	public function delete($id){
		$element = vtws_retrieve($id, $this->user);
		$parentWsId = $this->getElementWsId($element, 'parent_id');
		if(empty($parentWsId)){
			// 明細は必ず親を持つ（親が無いときは処理しない）
			throw new WebServiceException(WebServiceErrorCode::$INVALIDID, 'Id specified is incorrect');
		}
		$parent = $this->getParentById($parentWsId);
		$parentId = vtws_getIdComponents($parentWsId);
		$parentId = $parentId[1];
		$lineItemList = $this->getAllLineItemForParent($parentId);
		$this->cleanLineItemList($parentWsId);
		$this->initTax($element, $parent);
		$result = parent::delete($id);
		$updatedList = array();
		$element = null;
		foreach ($lineItemList as $lineItem) {
			if($id != $lineItem['id']){
				$updatedList[] = $lineItem;
			}else{
				$element = $lineItem;
			}
		}
		$this->setLineItems('LineItem', $updatedList, $parent);
		$this->resetCacheForParent($parentId);
		$this->updateParent($element, $parent);
		$this->updateInventoryStock($element, $parent);
		return $result;
	}

	/**
	 * @param string $parentId
	 * @return void
	 */
	private function resetCacheForParent($parentId){
		self::$lineItemCache[$parentId] = null;
	}

	/**
	 * @param array<mixed>|null $createdElement 明細の一覧、または 1 件の明細（削除時は null のことがある）
	 * @param array<string, mixed> $parent
	 * @return void
	 */
	public function updateParent($createdElement,$parent){
		$discount = 0;
		$individualPreTaxTotal = null;
		$parentWsId = $this->getElementWsId($parent, 'id');
		$parentId = vtws_getIdComponents($parentWsId);
		$parentId = $parentId[1];
		$lineItemList = $this->getAllLineItemForParent($parentId);
		$parent['hdnSubTotal'] = 0;
		$taxAmount = 0;

		$compoundOn = $allTaxes = array();
		$allItemTaxes = getAllTaxes('available');
		foreach ($allItemTaxes as $taxInfo) {
			$taxCompoundOnInfo = array();
			if ($taxInfo['compoundon']) {
				/** @var array<int|string> $taxCompoundOnInfo 複合税の元になる税の taxid の一覧（JSON） */
				$taxCompoundOnInfo = Zend_Json::decode(html_entity_decode($taxInfo['compoundon']));
			}
			$compoundOn[$taxInfo['taxid']] = $taxCompoundOnInfo;
			$allTaxes[$taxInfo['taxname']] = $taxInfo;
		}

		foreach ($lineItemList as $lineItem) {
			$discount = 0;
			$lineItemTotal = self::toNumber($lineItem['listprice']) * self::toNumber($lineItem['quantity']);
			$lineItem['discount_amount'] = self::toFloat($lineItem['discount_amount']);
			$lineItem['discount_percent'] = self::toFloat($lineItem['discount_percent']);
			if(!empty($lineItem['discount_amount'])){
				$discount = ($lineItem['discount_amount']);
			}elseif(!empty($lineItem['discount_percent'])) {
				$discount = ($lineItem['discount_percent'])/100 * $lineItemTotal;
			}
			$this->initTax($lineItem, $parent);
			$lineItemTotal = $lineItemTotal - $discount;
			$parent['hdnSubTotal'] = ($parent['hdnSubTotal'] ) + $lineItemTotal;
			if(strcasecmp(self::getParentTaxType($parent), $this->Individual) ===0){
				$taxAmountsList = array();
				foreach ($this->taxList as $taxName => $taxInfo) {
					$taxAmountsList[$allTaxes[$taxName]['taxid']] = array('percentage' => $taxInfo['percentage'], 'amount' => ($lineItemTotal * self::toNumber($taxInfo['percentage'])) / 100);
				}

				foreach ($taxAmountsList as $taxId => $taxInfo) {
					if ($compoundOn[$taxId]) {
						$amount = $lineItemTotal;
						foreach ($compoundOn[$taxId] as $comTaxId) {
							// 一覧に無い税は 0 として足す（未定義のときの null と同じ結果）
							$amount += $taxAmountsList[$comTaxId]['amount'] ?? 0;
						}
						$taxAmountsList[$taxId]['amount'] = ($amount * self::toNumber($taxInfo['percentage'])) / 100;
					}

					$parent['hdnSubTotal'] += $taxInfo['amount'];
				}
				$individualPreTaxTotal += $lineItemTotal;
			}
		}

		if(!empty($parent['hdnDiscountAmount']) && self::toFloat($parent['hdnDiscountAmount']) > 0){
			$discount = self::toNumber($parent['hdnDiscountAmount']);
		} elseif(!empty($parent['hdnDiscountPercent'])){
			$discount = (self::toFloat($parent['hdnDiscountPercent'])/100 * (double)$parent['hdnSubTotal']);
		} else {
			$discount = 0;
		}
		$parent['pre_tax_total'] = $total = $parent['hdnSubTotal'] - $discount + self::toNumber($parent['hdnS_H_Amount']);
		if ($parent['hdnTaxType'] === 'individual') {
			$parent['pre_tax_total'] = $individualPreTaxTotal - $discount + self::toNumber($parent['hdnS_H_Amount']);
		}

		$taxTotal = $parent['hdnSubTotal'] - $discount;
		if (strcasecmp(self::getParentTaxType($parent), $this->Individual) !== 0) {
			$newTaxList = array();
			// null のときは繰り返さない（foreach に null を渡したときと同じ）
			foreach ((array)$createdElement as $element) {
				$this->initTax($element, $parent);
				$newTaxList[] = $this->taxList;
			}
			if ($newTaxList) {
				$this->taxList = $newTaxList[0];
			}
			$taxAmountsList = array();
			foreach ($this->taxList as $taxName => $taxInfo) {
				$taxAmountsList[$allTaxes[$taxName]['taxid']] = array('percentage' => $taxInfo['percentage'], 'amount' => ((double)$taxTotal * self::toFloat($taxInfo['percentage'])) / 100);
			}

			foreach ($taxAmountsList as $taxId => $taxInfo) {
				if ($compoundOn[$taxId]) {
					$amount = $taxTotal;
					foreach ($compoundOn[$taxId] as $comTaxId) {
						// 一覧に無い税は 0 として足す（未定義のときの null と同じ結果）
						$amount += $taxAmountsList[$comTaxId]['amount'] ?? 0;
					}
					$taxInfo['amount'] = $taxAmountsList[$taxId]['amount'] = ((double)$amount * self::toFloat($taxInfo['percentage'])) / 100;
				}

				$taxAmount += $taxInfo['amount'];
			}
		}

		//Calculating charge values
		$result = $this->pearDB->pquery('SELECT * FROM vtiger_inventorychargesrel WHERE recordid = ?', array($parentId));
		$rowData = $this->pearDB->fetch_array($result);
		if (is_array($rowData) && $rowData['charges']) {
			$allShippingTaxes = array();
			$shippingTaxes = getAllTaxes('all', 'sh', 'edit', $parentId);
			foreach ($shippingTaxes as $shippingTaxInfo) {
				$compoundOnInfo = array();
				if ($shippingTaxInfo['compoundon']) {
					/** @var array<int|string> $compoundOnInfo 複合税の元になる税の taxid の一覧（JSON） */
					$compoundOnInfo = Zend_Json::decode(html_entity_decode($shippingTaxInfo['compoundon']));
				}

				$shippingTaxId = $shippingTaxInfo['taxid'];
				$shippingTaxInfo['compoundon'] = $compoundOnInfo;
				$allShippingTaxes[$shippingTaxId] = $shippingTaxInfo;
			}

			/** @var array<int|string, array<string, mixed>> $charges vtiger_inventorychargesrel.charges に保存した JSON */
			$charges = Zend_Json::decode(html_entity_decode($rowData['charges']));
			foreach ($charges as $chargeId => $chargeInfo) {
				$chargeTaxes = $chargeInfo['taxes'];
				// 配列でないときは foreach が繰り返さないため処理しない
				if ($chargeTaxes && is_array($chargeTaxes)) {
					foreach ($chargeTaxes as $shTaxId => $shTaxPercentage) {
						$amount = $calculatedOn = self::toNumber($chargeInfo['value']);
						if ($allShippingTaxes[$shTaxId]['method'] === 'Compound') {
							foreach ($allShippingTaxes[$shTaxId]['compoundon'] as $comShTaxId) {
								$calculatedOn += ($amount * self::toNumber($chargeTaxes[$comShTaxId])) / 100;
							}
						}

						$shTaxAmount = ($calculatedOn * self::toNumber($shTaxPercentage)) / 100;
						$taxAmount += $shTaxAmount;
					}
				}
			}
		}
		$parent['hdnGrandTotal'] = $total + $taxAmount + self::toNumber($parent['txtAdjustment']);

		$parentTypeHandler = vtws_getModuleHandlerFromId($parentWsId, $this->user);
		$parentTypeMeta = $parentTypeHandler->getMeta();
		$parentType = $parentTypeMeta->getEntityName();

		$parentInstance = CRMEntity::getInstance($parentType);
		$sql = 'update '.$parentInstance->table_name.' set subtotal=?, total=?, pre_tax_total=? where '.
		$parentInstance->tab_name_index[$parentInstance->table_name].'=?';
		$params = array($parent['hdnSubTotal'],$parent['hdnGrandTotal'],$parent['pre_tax_total'],$parentId);
		$transactionSuccessful = vtws_runQueryAsTransaction($sql,$params,$result);
		$this->setParent($parentWsId, $parent);
		if(!$transactionSuccessful){
			throw new WebServiceException(WebServiceErrorCode::$DATABASEQUERYERROR, 'Database error while performing required operation');
		}
	}

	/**
	 * @return array<string, array{label?: mixed, percentage: mixed}>
	 */
	public function getCollectiveTaxList(){
		$db = PearDatabase::getInstance();
		$sql = 'select * from vtiger_inventorytaxinfo where deleted=0';
		$params = array();
		$result = null;
		$transactionSuccessful = vtws_runQueryAsTransaction($sql,$params,$result);
		if(!$transactionSuccessful){
			throw new WebServiceException(WebServiceErrorCode::$DATABASEQUERYERROR, 'Database error while performing required operation');
		}
		$it = new SqlResultIterator($db, $result);
		$this->taxList = array();
		foreach ($it as $row) {
			/** @var SqlResultIteratorRow $row */
			$this->taxList[$row->get('taxname')] = array('label'=>$row->get('taxlabel'),
				'percentage'=>$row->get('percentage'));
		}
		return $this->taxList;
	}

	/**
	 * @param string $productId
	 * @return array<string, array{label?: mixed, percentage: mixed}>
	 */
	private function getProductTaxList($productId){
		$db = PearDatabase::getInstance();
		$sql = 'select * from vtiger_producttaxrel inner join vtiger_inventorytaxinfo on
			vtiger_producttaxrel.taxid=vtiger_inventorytaxinfo.taxid and deleted=0
			where productid=?';
		$params = array($productId);
		$result = null;
		$transactionSuccessful = vtws_runQueryAsTransaction($sql,$params,$result);
		if(!$transactionSuccessful){
			throw new WebServiceException(WebServiceErrorCode::$DATABASEQUERYERROR, 'Database error while performing required operation');
		}
		$it = new SqlResultIterator($db, $result);
		$this->taxList = array();
		foreach ($it as $row) {
			/** @var SqlResultIteratorRow $row */
			$this->taxList[$row->get('taxname')] = array('label'=>$row->get('taxlabel'),
				'percentage'=>$row->get('taxpercentage'));
		}
		return $this->taxList;
	}

	/**
	 * @param array<string, mixed>|null $element
	 * @param array<string, mixed> $parent
	 * @return void
	 */
	private function updateInventoryStock($element, $parent){
		global $updateInventoryProductRel_update_product_array;
		if(empty($updateInventoryProductRel_update_product_array)){
			$updateInventoryProductRel_update_product_array = array();
		}
		$entityCache = new VTEntityCache($this->user);
		$entityData = $entityCache->forId($element['parent_id']);
		updateInventoryProductRel($entityData);
	}

	/**
	 * @param array<string, mixed> $element
	 * @param array<string, mixed> $parent
	 * @return void
	 */
	private function resetInventoryStock($element,$parent){
		if(!empty($parent['id'])){
			$this->resetInventoryStockById($this->getElementWsId($parent, 'id'));
		}
	}

	/**
	 * @param string $parentId
	 * @return void
	 */
	private function resetInventoryStockById($parentId){
		if(!empty($parentId)){
			$entityCache = new VTEntityCache($this->user);
			$entityData = $entityCache->forId($parentId);
			updateInventoryProductRel($entityData);
		}
	}

	/**
	 * @param string $parentId
	 * @return array<string, mixed>
	 */
	public function getParentById($parentId){
		if (empty(self::$parentCache[$parentId])) {
			self::$parentCache[$parentId] = Vtiger_Functions::jsonEncode(vtws_retrieve($parentId, $this->user));
		}
		/** @var array<string, mixed> $parent */
		$parent = json_decode(self::$parentCache[$parentId], true);
		return $parent;
	}

	/**
	 * @param string $parentId
	 * @param array<string, mixed>|object|string|false $parent
	 * @return void
	 */
	public function setParent($parentId, $parent) {
		if (is_array($parent) || is_object($parent)) {
			$parent = Vtiger_Functions::jsonEncode($parent);
		}
		self::$parentCache[$parentId] = $parent;
	}

	/**
	 * @param string $parentId
	 * @param array<mixed> $updatedList
	 * @return void
	 */
	function setCache($parentId, $updatedList) {
		self::$lineItemCache[$parentId] = $updatedList;
	}

	/**
	 * @param string $elementType
	 * @param array<string, mixed> $element
	 * @return bool
	 */
	public function __create($elementType,$element){
		$element['id'] = $element['parent_id'];
		unset($element['parent_id']);
		$success = parent::__create($elementType, $element);
		return $success;
	}

	/**
	 * @return array<int|string, mixed>|null DB の行（列番号のキーを含むことがある）
	 */
	protected function getElement(){
		if(!empty($this->element['id'])) {
			$this->element['parent_id'] = $this->element['id'];
		}
		return $this->element;
	}

	/**
	 * @param string $elementType
	 */
	public function describe($elementType) {
		$describe = parent::describe($elementType);
		foreach ($describe['fields'] as $key => $list){
			if($list["name"] == 'description'){
				unset($describe['fields'][$key]);
			}
		}
		// unset will retain array index in the result, we should remove
		$describe['fields'] = array_values($describe['fields']);
		return $describe;
	}
}
?>
