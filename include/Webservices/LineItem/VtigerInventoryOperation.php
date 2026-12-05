<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

require_once 'include/Webservices/VtigerModuleOperation.php';
require_once 'include/Webservices/Utils.php';

/**
 * Description of VtigerInventoryOperation
 */
class VtigerInventoryOperation extends VtigerModuleOperation {
	/** @var bool|null */
	public static $CREATE_OPERATI0N;

	/**
	 * 要素の webservice ID（"<モジュールの番号>x<レコードの番号>" の文字列）を取り出す
	 * 明細の商品が削除済みのときなどは null のため、元の処理と同じく空文字として扱う
	 * @param array<string, mixed> $element
	 * @param string $key
	 * @return string
	 */
	private static function getElementWsId($element, $key) {
		$id = $element[$key];
		if ($id !== null && !is_scalar($id)) {
			// 文字列にできない値は explode() と同じく TypeError にする
			throw new TypeError('explode(): Argument #2 ($string) must be of type string');
		}
		// explode() などに渡したときと同じく文字列にする（null は空文字）
		return (string)$id;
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
	 * 配列の入れ子の位置に値を書き込んだ配列を返す（$a[k1][k2] = v と同じ結果）
	 * 未設定（null）・false の位置は、PHP が書き込み時に行うのと同じく空の配列として扱う
	 * それ以外の配列でない値は、書き込み時の PHP と同じく Error にする
	 * @param mixed $target
	 * @param non-empty-list<int|string> $path
	 * @param mixed $value
	 * @return array<mixed>
	 */
	private static function withNestedValue($target, array $path, $value) {
		if ($target === null || $target === false) {
			$target = array();
		}
		if (!is_array($target)) {
			throw new Error('Cannot use a scalar value as an array');
		}
		$key = array_shift($path);
		if ($path === array()) {
			$target[$key] = $value;
			return $target;
		}
		$target[$key] = self::withNestedValue($target[$key] ?? null, $path, $value);
		return $target;
	}

	/**
	 * 配列の入れ子の位置の値を消した結果を返す（unset($a[k1][k2]) と同じ結果）
	 * 途中が未設定（null）・false のときは、unset() と同じく何もしない
	 * 文字列などの配列でない値は、unset() と同じく Error にする
	 * @param mixed $target
	 * @param non-empty-list<int|string> $path
	 * @return mixed
	 */
	private static function withoutNestedValue($target, array $path) {
		if ($target === null || $target === false) {
			return $target;
		}
		if (is_string($target)) {
			throw new Error('Cannot unset string offsets');
		}
		if (!is_array($target)) {
			throw new Error('Cannot unset offset in a non-array variable');
		}
		$key = array_shift($path);
		if ($path === array()) {
			unset($target[$key]);
			return $target;
		}
		if (!array_key_exists($key, $target)) {
			return $target;
		}
		$target[$key] = self::withoutNestedValue($target[$key], $path);
		return $target;
	}

	/**
	 * $_REQUEST['charges'] の入れ子の位置の値を消す（unset($_REQUEST['charges'][k1][k2]) と同じ結果）
	 * @param non-empty-list<int|string> $path
	 * @return void
	 */
	private static function unsetRequestCharge(array $path) {
		if (!array_key_exists('charges', $_REQUEST)) {
			return;
		}
		$_REQUEST['charges'] = self::withoutNestedValue($_REQUEST['charges'], $path);
	}

	/**
	 * $_REQUEST['charges'] の入れ子の位置に値を書き込む（$_REQUEST['charges'][k1][k2] = v と同じ結果）
	 * @param non-empty-list<int|string> $path
	 * @param mixed $value
	 * @return void
	 */
	private static function setRequestCharge(array $path, $value) {
		$_REQUEST['charges'] = self::withNestedValue($_REQUEST['charges'] ?? null, $path, $value);
	}

	/**
	 * @param string $elementType
	 * @param array<string, mixed> $element
	 * @return array<string, mixed>
	 */
	public function create($elementType, $element) {
		self::$CREATE_OPERATI0N = true;
		$element = $this->sanitizeInventoryForInsert($element);
		$element = $this->sanitizeShippingTaxes($element);
		/** @var list<array<string, mixed>> $lineItems */
		$lineItems = $element['LineItems'];
		if (!empty($lineItems)) {
			/** @var PearDatabase $adb */
			$adb = vglobal('adb');
			$eventManager = new VTEventsManager($adb);
			$sanitizedData = DataTransform::sanitizeForInsert($element,$this->meta);
			$this->triggerBeforeSaveEvents($sanitizedData, $eventManager);

			$currentBulkSaveMode = vglobal('VTIGER_BULK_SAVE_MODE');
			if ($currentBulkSaveMode === NULL) {
				$currentBulkSaveMode = false;
			}
			vglobal('VTIGER_BULK_SAVE_MODE', true);
			global $currentModule;
			$currentModule = $elementType;

			$element = parent::create($elementType, $element);
			$focus = CRMEntity::getInstance($elementType);
			$focus->updateMissingSeqNumber($elementType);

			vglobal('VTIGER_BULK_SAVE_MODE', $currentBulkSaveMode);

			/** @var VtigerLineItemOperation $handler */
			$handler = vtws_getModuleHandlerFromName('LineItem', $this->user);
			$handler->setLineItems('LineItem', $lineItems, $element);
			$parentWsId = self::getElementWsId($element, 'id');
			$parent = $handler->getParentById($parentWsId);
			$handler->updateParent($lineItems, $parent);
			$updatedParent = $handler->getParentById($parentWsId);
			//since subtotal and grand total is updated in the update parent api
			$parent['hdnSubTotal'] = $updatedParent['hdnSubTotal'];
			$parent['hdnGrandTotal'] = $updatedParent['hdnGrandTotal'];
			$parent['pre_tax_total'] = $updatedParent['pre_tax_total'];
			$components = vtws_getIdComponents($parentWsId);
			$parentId = $components[1];
			$parent['LineItems'] = $handler->getAllLineItemForParent($parentId);

			$currentValue = vglobal('updateInventoryProductRel_deduct_stock');
			vglobal('updateInventoryProductRel_deduct_stock', false);

			$parent['new'] = true;
			$this->triggerAfterSaveEvents($parent, $eventManager);

			vglobal('updateInventoryProductRel_deduct_stock', $currentValue);

		} else {
			throw new WebServiceException(WebServiceErrorCode::$MANDFIELDSMISSING, "Mandatory Fields Missing..");
		}
		return array_merge($element,$parent);
	}

	/**
	 * @param array<string, mixed> $element
	 * @return array<string, mixed>
	 */
	public function update($element) {
		$element = $this->sanitizeInventoryForInsert($element);
		$element = $this->sanitizeShippingTaxes($element);
		/** @var list<array<string, mixed>> $lineItemList */
		$lineItemList = $element['LineItems'];
		/** @var VtigerLineItemOperation $handler */
		$handler = vtws_getModuleHandlerFromName('LineItem', $this->user);
		if (!empty($lineItemList)) {
			/** @var PearDatabase $adb */
			$adb = vglobal('adb');
			$eventManager = new VTEventsManager($adb);
			$sanitizedData = DataTransform::sanitizeForInsert($element,$this->meta);
			$sanitizedData['id'] = $element['id'];
			$this->triggerBeforeSaveEvents($sanitizedData, $eventManager);
			unset($sanitizedData['id']);

			$currentBulkSaveMode = vglobal('VTIGER_BULK_SAVE_MODE');
			if ($currentBulkSaveMode === NULL) {
				$currentBulkSaveMode = false;
			}
			vglobal('VTIGER_BULK_SAVE_MODE', true);
			global $currentModule;
			$currentModule = getTabname($this->tabId);

			$updatedElement = parent::update($element);
			vglobal('VTIGER_BULK_SAVE_MODE', $currentBulkSaveMode);

			$handler->setLineItems('LineItem', $lineItemList, $updatedElement);
			$parentWsId = self::getElementWsId($element, 'id');
			$parent = $handler->getParentById($parentWsId);
			$handler->updateParent($lineItemList, $parent);
			$updatedParent = $handler->getParentById($parentWsId);
			//since subtotal and grand total is updated in the update parent api
			$parent['hdnSubTotal'] = $updatedParent['hdnSubTotal'];
			$parent['hdnGrandTotal'] = $updatedParent['hdnGrandTotal'];
			$parent['pre_tax_total'] = $updatedParent['pre_tax_total'];
			$updatedElement = array_merge($updatedElement,$parent);

			$currentValue = vglobal('updateInventoryProductRel_deduct_stock');
			vglobal('updateInventoryProductRel_deduct_stock', false);
			$original_update_product_array = vglobal('updateInventoryProductRel_update_product_array');

			$updateInventoryProductRel_update_product_array = array();
			$this->triggerAfterSaveEvents($updatedElement, $eventManager);

			vglobal('updateInventoryProductRel_update_product_array',$original_update_product_array);
			vglobal('updateInventoryProductRel_deduct_stock', $currentValue);

		} else {
			$updatedElement = $this->revise($element);
		}
		return $updatedElement;
	}

	/**
	 * @param array<string, mixed> $element
	 * @return array<string, mixed>
	 */
	public function revise($element) {
		$element = $this->sanitizeInventoryForInsert($element);
		$element = $this->sanitizeShippingTaxes($element);
		/** @var VtigerLineItemOperation $handler */
		$handler = vtws_getModuleHandlerFromName('LineItem', $this->user);
		$components = vtws_getIdComponents(self::getElementWsId($element, 'id'));
		$parentId = $components[1];

		if (!empty($element['LineItems'])) {
			/** @var list<array<string, mixed>> $lineItemList */
			$lineItemList = $element['LineItems'];
			unset($element['LineItems']);

			/** @var PearDatabase $adb */
			$adb = vglobal('adb');
			$eventManager = new VTEventsManager($adb);
			$sanitizedData = DataTransform::sanitizeForInsert($element,$this->meta);
			$sanitizedData['id'] = $element['id'];
			$this->triggerBeforeSaveEvents($sanitizedData, $eventManager);
			unset($sanitizedData['id']);
			$currentBulkSaveMode = vglobal('VTIGER_BULK_SAVE_MODE');
			if ($currentBulkSaveMode === NULL) {
				$currentBulkSaveMode = false;
			}
			vglobal('VTIGER_BULK_SAVE_MODE', true);

			$updatedElement = parent::revise($element);
			vglobal('VTIGER_BULK_SAVE_MODE', $currentBulkSaveMode);

			$handler->setLineItems('LineItem', $lineItemList, $updatedElement);
			$parentWsId = self::getElementWsId($element, 'id');
			$parent = $handler->getParentById($parentWsId);
			$handler->updateParent($lineItemList, $parent);
			$updatedParent = $handler->getParentById($parentWsId);
			//since subtotal and grand total is updated in the update parent api
			$parent['hdnSubTotal'] = $updatedParent['hdnSubTotal'];
			$parent['hdnGrandTotal'] = $updatedParent['hdnGrandTotal'];
			$parent['pre_tax_total'] = $updatedParent['pre_tax_total'];
			$parent['LineItems'] = $handler->getAllLineItemForParent($parentId);

			$updatedElement = array_merge($updatedElement,$parent);
			$currentValue = vglobal('updateInventoryProductRel_deduct_stock');
			vglobal('updateInventoryProductRel_deduct_stock', false);
			$original_update_product_array = vglobal('updateInventoryProductRel_update_product_array');

			$updateInventoryProductRel_update_product_array = array();
			$this->triggerAfterSaveEvents($updatedElement, $eventManager);

			vglobal('updateInventoryProductRel_update_product_array',$original_update_product_array);
			vglobal('updateInventoryProductRel_deduct_stock', $currentValue);
		} else {
			$prevAction = $_REQUEST['action'];
			// This is added as we are passing data in user format, so in the crmentity insertIntoEntity API
			// should convert to database format, we have added a check based on the action name there. But
			// while saving Invoice and Purchase Order we are also depending on the same action file names to
			// not to update stock if its an ajax save. In this case also we do not want line items to change.
			$_REQUEST['action'] = 'FROM_WS';

			$parent = parent::revise($element);
			$_REQUEST['action'] = $prevAction;
			$parent['LineItems'] = $handler->getAllLineItemForParent($parentId);
		}
		return array_merge($element,$parent);
	}

	/**
	 * @param string $id
	 * @return array<string, mixed>
	 */
	public function retrieve($id) {
		$element = parent::retrieve($id);
		$chargesElement = $this->getChargesElement($element['id']);
		$element = array_merge($element, $chargesElement);

		$skipLineItemFields = getLineItemFields();
		foreach ($skipLineItemFields as $key => $field) {
			if (array_key_exists($field, $element)) {
				unset($element[$field]);
			}
		}
		/** @var VtigerLineItemOperation $handler */
		$handler = vtws_getModuleHandlerFromName('LineItem', $this->user);
		$idComponents = vtws_getIdComponents($id);
		$lineItems = $handler->getAllLineItemForParent($idComponents[1]);
		$element['LineItems'] = $lineItems;
		$recordCompoundTaxesElement = $this->getCompoundTaxesElement($element, $lineItems);
		$element = array_merge($element, $recordCompoundTaxesElement);
		$element['productid'] = $lineItems[0]['productid'];
		$element['LineItems_FinalDetails'] = $this->getLineItemFinalDetails($idComponents[1]);
		return $element;
	}

		/**
		 * @param string $record
		 * @return array<mixed>
		 */
		public function getLineItemFinalDetails($record) {
			$finalDetails = array();
			/** @var Inventory_Record_Model $recordModel */
			$recordModel = Inventory_Record_Model::getInstanceById($record);
			// getInstanceById() は常にオブジェクトを返す
			$finalDetails = $recordModel->getProducts();
			return $finalDetails;
	}

	/**
	 * @param string $id
	 * @return array<string, string>
	 */
	public function delete($id) {
		$components = vtws_getIdComponents($id);
		$parentId = $components[1];
		/** @var VtigerLineItemOperation $handler */
		$handler = vtws_getModuleHandlerFromName('LineItem', $this->user);
		$handler->cleanLineItemList($id);
		$result = parent::delete($id);
		return $result;
	}

	/**
	 * function to display discounts,taxes and adjustments
	 * @param array<string, mixed> $element
	 * @return array<string, mixed>
	 */
	protected function sanitizeInventoryForInsert($element) {

		if (!$element['hdnTaxType']) {
			$element['hdnTaxType'] = Inventory_TaxRecord_Model::getSelectedDefaultTaxMode();
		}

		if (!empty($element['hdnTaxType'])) {
			$_REQUEST['taxtype'] = $element['hdnTaxType'];
		}
		if (!empty($element['hdnSubTotal'])) {
			$_REQUEST['subtotal'] = $element['hdnSubTotal'];
		}

		if (self::toFloat($element['hdnDiscountAmount']) && $element['hdnDiscountAmount'] !== '') {
			$_REQUEST['discount_type_final'] = 'amount';
			$_REQUEST['discount_amount_final'] = $element['hdnDiscountAmount'];
		} elseif (self::toFloat($element['hdnDiscountPercent']) && $element['hdnDiscountPercent'] !== '') {
			$_REQUEST['discount_type_final'] = 'percentage';
			$_REQUEST['discount_percentage_final'] = $element['hdnDiscountPercent'];
		} else {
			$_REQUEST['discount_type_final'] = '';
			$_REQUEST['discount_percentage_final'] = '';
		}

		if (self::toFloat($element['txtAdjustment'])) {
			$_REQUEST['adjustmentType'] = (self::toFloat($element['txtAdjustment']) < 0) ? '-' : '+';
			$_REQUEST['adjustment'] = abs(self::toNumber($element['txtAdjustment']));
		} else {
			$_REQUEST['adjustmentType'] = '';
			$_REQUEST['adjustment'] = '';
		}
		if (!empty($element['hdnGrandTotal'])) {
			$_REQUEST['total'] = $element['hdnGrandTotal'];
		}

		if (isset($element['region_id'])) {
			$_REQUEST['region_id'] = $element['region_id'];
		}
		if (empty($element['conversion_rate']) && !$_REQUEST['conversion_rate']) {
			$element['conversion_rate'] = 1;
			$_REQUEST['conversion_rate'] = 1;
		}

		$lineItems = $element['LineItems'];
		$totalNoOfProducts = php7_count($lineItems);
		$_REQUEST['totalProductCount'] = $totalNoOfProducts;
		$_REQUEST['REQUEST_FROM_WS'] = true;

		$i = 1;
		if (!is_array($lineItems)) {
			$lineItems = array();
		}
		foreach ($lineItems as $lineItem) {
			if (!is_array($lineItem)) {
				// 明細は項目名をキーにした配列。それ以外は明細として扱えないため処理しない
				throw new TypeError('Each line item must be of type array, '.gettype($lineItem).' given');
			}
			$productIdValue = $lineItem['productid'];
			if ($productIdValue !== null && !is_scalar($productIdValue)) {
				// 文字列にできない値は explode() と同じく TypeError にする
				throw new TypeError('explode(): Argument #2 ($string) must be of type string');
			}
			// explode() と同じく文字列にする（null は空文字）
			$productIdComponents = vtws_getIdComponents((string)$productIdValue);
			$productId = $productIdComponents[1];

			$_REQUEST['hdnProductId'.$i] = $productId;
			$_REQUEST['qty'.$i] = $lineItem['quantity'];
			$i++;
		}
		return $element;
	}

	/**
	 * @param array<string, mixed> $element
	 * @return array<string, mixed>
	 */
	public function sanitizeShippingTaxes($element){
		$subTotal = self::toFloat($element['hdnSubTotal']);
		$overallDiscountAmount = $element['hdnDiscountAmount'];
		if ($element['hdnDiscountPercent']) {
			$overallDiscountAmount = ($subTotal * self::toFloat($element['hdnDiscountPercent'])) / 100;
		}
		$itemsTotalAfterOverAllDiscount = $subTotal - self::toNumber($overallDiscountAmount);

		$shippingTaxes = array();
		$allShippingTaxes = getAllTaxes('available', 'sh');
		foreach ($allShippingTaxes as $shTaxInfo) {
			$shippingTaxes[$shTaxInfo['taxid']] = $shTaxInfo;
		}

		$totalSHAmount = 0;
		$totalSHTaxesAmount = 0;
		/** @var array<int|string, array{name: string, format: string|null, value: string|null, taxes: array<int|string>|null}> $allCharges getAllCharges() の戻り値（taxes は税 ID の一覧の JSON を戻したもの） */
		$allCharges = getAllCharges();
		foreach ($allCharges as $chargeId => $chargeInfo) {
			$chargeName = html_entity_decode(strtolower(str_replace(' ', '_', $chargeInfo['name'])));

			if (array_key_exists($chargeName, $element)) {
				$chargeValue	= $element[$chargeName];
				if (!is_scalar($chargeValue) && $chargeValue !== null) {
					// 文字列として扱えない値は strpos() と同じく TypeError にする
					throw new TypeError('strpos(): Argument #1 ($haystack) must be of type string');
				}
				// strpos() と str_replace() が行うのと同じく文字列にする
				$chargeValue	= (string)$chargeValue;
				$pos			= strpos($chargeValue, '%');
				$chargeValue	= str_replace('%', '', $chargeValue);

				if ($pos !== FALSE) {
					self::setRequestCharge(array($chargeId, 'percent'), $chargeValue);
					$chargeValue = ((float)$itemsTotalAfterOverAllDiscount * (float)$chargeValue) / 100;
				}
				$totalSHAmount = $totalSHAmount + self::toNumber($chargeValue);
				$totalSHTaxesAmount = $totalSHTaxesAmount + self::toNumber($chargeValue);
				self::setRequestCharge(array($chargeId, 'value'), $chargeValue);
			}

			// taxes が null のときは繰り返さない（foreach に null を渡したときと同じ）
			foreach ((array)$chargeInfo['taxes'] as $taxId) {
				$taxKey = $chargeName."_shtax$taxId";
				if (array_key_exists($taxKey, $element) && !empty($shippingTaxes[$taxId])) {
					self::setRequestCharge(array($chargeId, 'taxes', $taxId), $element[$taxKey]);
				}
			}
		}

		if ($totalSHAmount) {
			$_REQUEST['shipping_handling_charge'] = $element['hdnS_H_Amount'] = $totalSHAmount;
			$_REQUEST['s_h_percent'] = $totalSHTaxesAmount;
		} else {
			self::setRequestCharge(array(1, 'value'), $element['hdnS_H_Amount']);
			$_REQUEST['shipping_handling_charge'] = $element['hdnS_H_Amount'];
			foreach ($shippingTaxes as $shTaxId => $shTaxInfo) {
				self::unsetRequestCharge(array(1, 'taxes', $shTaxId));
				if(isset($element['hdnS_H_Percent']) && $element['hdnS_H_Percent'] != 0 && $element['hdnS_H_Amount'] != 0) {
					self::setRequestCharge(array(1, 'taxes', $shTaxId), $element['hdnS_H_Percent']);
                    $_REQUEST['s_h_percent'] = (self::toNumber($element['hdnS_H_Percent'])/self::toNumber($element['hdnS_H_Amount']))*100;
                    $_REQUEST['charges'][$firstActiveCharge]['taxes'][$shTaxId] = $_REQUEST['s_h_percent'];
					$element['hdnS_H_Percent'] = $_REQUEST['s_h_percent'];
					break;
				} else {
					$shTaxValue = 0;
					if(isset($element[$shTaxInfo['taxname'] . '_sh_percent'])) {
						$shTaxValue = $element[$shTaxInfo['taxname'] . '_sh_percent'];
					}
					self::setRequestCharge(array(1, 'taxes', $shTaxId), $shTaxValue);
				}
			}
		}

		return $element;
	}
	/* NOTE: Special case to pull the default setting of TermsAndCondition */

	/**
	 * @param string $elementType
	 * @return array{label: mixed, name: string, createable: bool, updateable: bool, deleteable: bool, retrieveable: bool, fields: list<array<string, mixed>>, idPrefix: int|string, isEntity: bool, allowDuplicates: bool|null, labelFields: string}
	 */
	public function describe($elementType) {
		$describe = parent::describe($elementType);
		$tandc = getTermsAndConditions($elementType);
		foreach ($describe['fields'] as $key => $list){
			if($list["name"] == 'terms_conditions'){
				$describe['fields'][$key]['default'] = $tandc;
			}
		}

		$shippingTaxes = array();
		$allShippingTaxes = getAllTaxes('available', 'sh');
		foreach ($allShippingTaxes as $shTaxInfo) {
			$shippingTaxes[$shTaxInfo['taxid']] = $shTaxInfo;
		}

		/** @var array<int|string, array{name: string, format: string|null, value: string|null, taxes: array<int|string>|null}> $allCharges getAllCharges() の戻り値（taxes は税 ID の一覧の JSON を戻したもの） */
		$allCharges = getAllCharges();
		foreach ($allCharges as $chargeId => $chargeInfo) {
			$chargeField = array();
			$chargeField['name']		= html_entity_decode(strtolower(str_replace(' ', '_', $chargeInfo['name'])));
			$chargeField['label']		= $chargeInfo['name'];
			$chargeField['type']		= array('name' => 'double');
			$chargeField['mandatory']	= false;
			$chargeField['nullable']	= true;
			$chargeField['editable']	= true;
			$chargeField['default']		= ($chargeInfo['format'] === 'Percent') ? $chargeInfo['value'].'%' : $chargeInfo['value'];

			$describe['fields'][] = $chargeField;

			// taxes が null のときは繰り返さない（foreach に null を渡したときと同じ）
			foreach ((array)$chargeInfo['taxes'] as $shTaxId) {
				$shTaxField = array();
				// 無効になった税の ID のときは、元のコードと同じく null として扱う
				$shTaxField['name']		= $chargeField['name'].'_'.($shippingTaxes[$shTaxId]['taxname'] ?? null);
				$shTaxField['label']	= $chargeInfo['name'].' '.($shippingTaxes[$shTaxId]['taxlabel'] ?? null);
				$shTaxField['default']	= $shippingTaxes[$shTaxId]['percentage'] ?? null;
				$shTaxField['type']		= array('name' => 'double');
				$shTaxField['nullable']	= true;
				$shTaxField['editable']	= true;
				$shTaxField['mandatory']= false;

				$describe['fields'][]	= $shTaxField;
			}

		}

		return $describe;
	}

	/**
	 * Function to trigger the events which are before save
	 * @param array<string, mixed> $element
	 * @param VTEventsManager|null $eventManager
	 * @return void
	 */
	public function triggerBeforeSaveEvents($element, $eventManager) {
		global $VTIGER_BULK_SAVE_MODE;
		if ($eventManager) {
			$eventManager->initTriggerCache();
			$focusObj = $this->constructFocusObject($element);
			$entityData = VTEntityData::fromCRMEntity($focusObj);

			if (!$VTIGER_BULK_SAVE_MODE) {
				$eventManager->triggerEvent("vtiger.entity.beforesave.modifiable", $entityData);
				$eventManager->triggerEvent("vtiger.entity.beforesave", $entityData);
				$eventManager->triggerEvent("vtiger.entity.beforesave.final", $entityData);
			}
		}
	}

	/**
	 * Function to trigger the events which are after save
	 * @param array<string, mixed> $element
	 * @param VTEventsManager|null $eventManager
	 * @return void
	 */
	public function triggerAfterSaveEvents($element, $eventManager) {
		global $VTIGER_BULK_SAVE_MODE;
		if ($eventManager) {
			$focusObj = $this->constructFocusObject($element);
			if (isset($element['new']) && $element['new'] == true) {
				$focusObj->newDelta = true;
			}
			$entityData = VTEntityData::fromCRMEntity($focusObj);
			if (!$VTIGER_BULK_SAVE_MODE) {

				$eventManager->triggerEvent("vtiger.entity.aftersave", $entityData);
				$eventManager->triggerEvent("vtiger.entity.aftersave.final", $entityData);
			}
		}
	}

	/**
	 * Function to construct focus object
	 * @param array<string, mixed> $element
	 * @return CRMEntity
	 */
	public function constructFocusObject($element) {

		$focus = CRMEntity::getInstance($this->getMeta()->getTabName());
		$fields = $focus->column_fields;

		foreach($fields as $fieldName => $fieldValue) {
			$fieldValue = $element[$fieldName];
			if(is_array($fieldValue)) {
				$focus->column_fields[$fieldName] = $fieldValue;
			} else if(is_scalar($fieldValue)) {
				// 要素の値は JSON から戻した値なので、配列・null 以外はスカラー
				$focus->column_fields[$fieldName] = decode_html((string)$fieldValue);
			}
		}
		$ids = vtws_getIdComponents(self::getElementWsId($element, 'id'));
		$focus->id = $ids[1];

		return $focus;
	}

	/**
	 * @param mixed $elementId
	 * @return array<string, mixed>
	 */
	public function getChargesElement($elementId) {
		$chargesElement = array();
		// ID は文字列（数値などのときは ID の形でないため取得しない）
		if ($elementId && is_string($elementId)) {
			$ids = vtws_getIdComponents($elementId);
			$id = $ids[1];
			$result = $this->pearDB->pquery('SELECT * FROM vtiger_inventorychargesrel WHERE recordid = ?', array($id));
			$rowData = $this->pearDB->fetch_array($result);

			if (is_array($rowData) && $rowData['charges']) {
				/** @var array<int|string, array{name: string, format: string|null, value: string|null, taxes: array<int|string>|null}> $allCharges getAllCharges() の戻り値（taxes は税 ID の一覧の JSON を戻したもの） */
				$allCharges = getAllCharges();
				$shippingTaxes = array();
				$allShippingTaxes = getAllTaxes('all', 'sh');
				foreach ($allShippingTaxes as $shTaxInfo) {
					$shippingTaxes[$shTaxInfo['taxid']] = $shTaxInfo;
				}

				/** @var array<int|string, array<string, mixed>> $charges vtiger_inventorychargesrel.charges に保存した JSON */
				$charges = Zend_Json::decode(html_entity_decode($rowData['charges']));
				foreach ($charges as $chargeId => $chargeInfo) {
					$chargeName = html_entity_decode(strtolower(str_replace(' ', '_', $allCharges[$chargeId]['name'])));

					$chargeValue = $chargeInfo['value'];
					if (array_key_exists('percent', $chargeInfo)) {
						$chargePercent = $chargeInfo['percent'];
						if ($chargePercent !== null && !is_scalar($chargePercent)) {
							// 保存した JSON の割合は数値か文字列。それ以外は文字列にできないため処理しない
							throw new TypeError('The charge percent must be of type string, '.gettype($chargePercent).' given');
						}
						$chargeValue = $chargePercent.'%';
					}
					$chargesElement[$chargeName] = $chargeValue;

					// 配列でないときは foreach が繰り返さないため処理しない
					if ($chargeInfo['taxes'] && is_array($chargeInfo['taxes'])) {
						foreach ($chargeInfo['taxes'] as $taxId => $taxPercent) {
							if ($shippingTaxes[$taxId]) {
								$chargesElement[$chargeName.'_shtax'.$taxId] = $taxPercent;
							}
						}
					}
				}
			}
		}
		return $chargesElement;
	}

	/**
	 * @param array<string, mixed> $element
	 * @param list<array<string, mixed>> $lineItems
	 * @return array<string, mixed>
	 */
	public function getCompoundTaxesElement($element, $lineItems) {
		$idComponents = vtws_getIdComponents(self::getElementWsId($element, 'id'));
		$recordId = $idComponents[1];
		$compoundTaxesElement = array();
		$recordTaxesCompoundInfo = array();

		// モジュール名が取れないとき（null）は空文字と同じく対象外になる
		/** @var array<int|string, array<int|string>> $compoundInfo compound_taxes_info 列の JSON（税 ID => 元になる税 ID の一覧） */
		$compoundInfo = getCompoundTaxesInfoForInventoryRecord($recordId, (string)getSalesEntityType($recordId));
		foreach ($compoundInfo as $taxId => $comInfo) {
			foreach ($comInfo as $cTaxId) {
				$recordTaxesCompoundInfo["tax$taxId"][] = "tax$cTaxId";
			}
		}

		if ($recordTaxesCompoundInfo) {
			if ($element['hdnTaxType'] === 'group') {
				$compoundTaxesElement['compoundTaxInfo'] = $recordTaxesCompoundInfo;
			} else {
				foreach ($lineItems as $key => $lineItem) {
					$lineItems[$key]['compoundTaxInfo'] = $recordTaxesCompoundInfo;
				}
			}
		}
		$compoundTaxesElement['LineItems'] = $lineItems;
		return $compoundTaxesElement;
	}

}

?>