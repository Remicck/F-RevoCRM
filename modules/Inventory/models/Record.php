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
 * Inventory Record Model Class
 */
class Inventory_Record_Model extends Vtiger_Record_Model {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var array<int|string, array<string, mixed>>|null getCharges() で読み込んだ諸費用（諸費用 ID => value・percent・taxes） */
	public $chargesAndItsTaxes;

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
	 * @return array<string, string|null>
	 */
	function getCurrencyInfo() {
		$moduleName = $this->getModuleName();
		$currencyInfo = getInventoryCurrencyInfo($moduleName, $this->getId());
		return $currencyInfo;
	}

	/**
	 * @return array<int|string, array<int|string, mixed>> 税 ID => 税の情報
	 */
	function getProductTaxes() {
		/** @var array<int|string, array<string, mixed>>|null $taxDetails この関数で前回求めた値 */
		$taxDetails = $this->get('taxDetails');
		if ($taxDetails) {
			return $taxDetails;
		}

		$record = $this->getId();
		if ($record) {
			$relatedProducts = getAssociatedProducts($this->getModuleName(), $this->getEntity());
			/** @var array<string, mixed> $finalDetails getAssociatedProducts() が 1 行目に必ず入れる合計欄の値 */
			$finalDetails = $relatedProducts[1]['final_details'];
			/** @var array<int|string, array<string, mixed>> $taxDetails getAssociatedProducts() が final_details に入れた税 */
			$taxDetails = $finalDetails['taxes'];
		} else {
			$taxDetailsFromDB = getAllTaxes('available', '', $this->getEntity()->mode, $this->getId());
			$taxDetails = array();
			foreach ($taxDetailsFromDB as $key => $taxInfo) {
				$taxId = $taxInfo['taxid'];
				$compoundOn = Zend_Json::decode(html_entity_decode((string)$taxInfo['compoundon']));
				$taxInfo['regions'] = Zend_Json::decode(html_entity_decode((string)$taxInfo['regions']));
				$taxInfo['compoundon'] = $compoundOn;
				$taxDetails[$taxId] = $taxInfo;
			}
		}

		foreach ($taxDetails as $key => $taxInfo) {
			if ($taxInfo['method'] === 'Deducted') {
				unset($taxDetails[$key]);
			}
		}

		$this->set('taxDetails', $taxDetails);
		return $taxDetails;
	}

	/**
	 * @return array<int|string, array<string, mixed>>
	 */
	function getShippingTaxes() {
		/** @var array<int|string, array<string, mixed>>|null $shippingTaxDetails この関数で前回求めた値 */
		$shippingTaxDetails = $this->get('shippingTaxDetails');
		if ($shippingTaxDetails) {
			return $shippingTaxDetails;
		}

		$record = $this->getId();
		if ($record) {
			$relatedProducts = getAssociatedProducts($this->getModuleName(), $this->getEntity());
			/** @var array<string, mixed> $finalDetails getAssociatedProducts() が 1 行目に必ず入れる合計欄の値 */
			$finalDetails = $relatedProducts[1]['final_details'];
			/** @var array<int|string, array<string, mixed>> $shippingTaxDetails getAssociatedProducts() が final_details に入れた諸費用の税 */
			$shippingTaxDetails = $finalDetails['sh_taxes'];
		} else {
			$shippingTaxDetails = getAllTaxes('available', 'sh', 'edit', $this->getId());
		}

		$this->set('shippingTaxDetails', $shippingTaxDetails);
		return $shippingTaxDetails;
	}

	/**
	 * @return array<int, array<string, mixed>> 行番号（1 始まり）=> 明細行。1 行目の final_details に合計欄の値が入る
	 */
	function getProducts() {
		$numOfCurrencyDecimalPlaces = getCurrencyDecimalPlaces();
		$relatedProducts = getAssociatedProducts($this->getModuleName(), $this->getEntity());
		$productsCount = php7_count($relatedProducts);
		/** @var array{taxtype: string|null, hdnSubTotal: string, shipping_handling_charge: string, discountTotal_final: string, tax_totalamount: int|string, discount_amount_final: float|int|string, ...<string, mixed>} $finalDetails getAssociatedProducts() が 1 行目の final_details に入れた合計欄の値（最後に戻す） */
		$finalDetails = $relatedProducts[1]['final_details'];

		//Updating Tax details
		$taxtype = $finalDetails['taxtype'];
		$productIdsList = array();
		for ($i=1;$i<=$productsCount; $i++) {
			$product = $relatedProducts[$i];
			/** @var string|null $productId 明細の製品・サービスの ID（vtiger_inventoryproductrel.productid。明細が無いときは無い） */
			$productId = $product['hdnProductId'.$i];
			/** @var numeric-string|null $totalAfterDiscount getAssociatedProducts() が number_format() で入れた値（明細が無いときは無い） */
			$totalAfterDiscount = $product['totalAfterDiscount'.$i];

			if ($taxtype == 'individual') {
				$taxDetails = getTaxDetailsForProduct($productId, 'all');
				$taxCount = php7_count($taxDetails);
				$taxTotal = '0';

				// 明細の税は書き換えてから最後に明細へ戻す（税の無い製品では taxes が無い）
				/** @var list<array{percentage: numeric-string|int|null, taxid: string|null, compoundon: mixed, ...<string, mixed>}> $productLineTaxes getAssociatedProducts() が入れた明細の税（税率は DB の数値の列の値） */
				$productLineTaxes = $product['taxes'] ?? array();
				$lineTaxes = $productLineTaxes;
				for($j=0; $j<$taxCount; $j++) {
					$taxValue = $productLineTaxes[$j]['percentage'];

					$taxAmount = $totalAfterDiscount * $taxValue / 100;
					$taxTotal = $taxTotal + $taxAmount;

					$lineTaxes[$j]['amount'] = $taxAmount;
				}

				/** @var array<int|string, array{percentage: numeric-string|int|null, taxid: string|null, compoundon: mixed, amount: float|int, key: int, ...<string, mixed>}> $productTaxes 税 ID（数字の文字列は int のキーになる）=> 明細の税 */
				$productTaxes = array();
				if ($lineTaxes) {
					/** @var array{percentage: numeric-string|int|null, taxid: string|null, compoundon: mixed, amount: float|int, ...<string, mixed>} $taxInfo getTaxDetailsForProduct() は明細を作ったときと同じ税を返すので、どの税にも上で税額が入る */
					foreach ($lineTaxes as $key => $taxInfo) {
						$taxInfo['key'] = $key;
						$productTaxes[$taxInfo['taxid']] = $taxInfo;
					}
				}

				$taxTotal = 0.00;
				foreach ($productTaxes as $taxId => $taxInfo) {
					$taxAmount = $taxInfo['amount'];
					if ($taxInfo['compoundon']) {
						$amount = $totalAfterDiscount;
						$compoundOn = $taxInfo['compoundon'];
						if (is_array($compoundOn)) {
							foreach ($compoundOn as $compTaxId) {
								// 税 ID の一覧（JSON）の要素は税 ID。それ以外は配列のキーにできないので止まる
								if (!is_int($compTaxId) && !is_string($compTaxId)) {
									throw new TypeError('Illegal offset type');
								}
								$amount = $amount + $productTaxes[$compTaxId]['amount'];
							}
						}
						$taxAmount = $amount * $taxInfo['percentage'] / 100;
					}
					$taxTotal = $taxTotal + $taxAmount;

					$lineTaxes[$taxInfo['key']]['amount'] = $taxAmount;
					$relatedProducts[$i]['taxTotal'.$i]	= number_format($taxTotal, $numOfCurrencyDecimalPlaces, '.', '');
				}
				if ($taxCount > 0 || $productTaxes) {
					$relatedProducts[$i]['taxes'] = $lineTaxes;
				}
				$netPrice = $totalAfterDiscount + $taxTotal;
				$relatedProducts[$i]['netPrice'.$i] = number_format($netPrice, $numOfCurrencyDecimalPlaces, '.', '');
			}

			// 種類が入っているのは明細がある行だけなので、そのとき製品 ID（NOT NULL の列）は必ずある
			if ($productId !== null && $relatedProducts[$i]['entityType'.$i] == 'Products') {
				$productIdsList[] = $productId;
			}
		}

		//Updating Pre tax total
		$preTaxTotal = (float)$finalDetails['hdnSubTotal']
						+ (float)$finalDetails['shipping_handling_charge']
						- (float)$finalDetails['discountTotal_final'];

		$finalDetails['preTaxTotal'] = number_format($preTaxTotal, $numOfCurrencyDecimalPlaces,'.','');
		
		//Updating Total After Discount
		$totalAfterDiscount = (float)$finalDetails['hdnSubTotal'] - (float)$finalDetails['discountTotal_final'];
		// 消費税が個別のときには、追加で消費税を引く
		if($taxtype == 'individual'){
			$totalAfterDiscount -=  (float)$finalDetails['tax_totalamount'];
		}
		$finalDetails['totalAfterDiscount'] = number_format($totalAfterDiscount, $numOfCurrencyDecimalPlaces,'.','');
		$finalDetails['discount_amount_final'] = number_format((float)$finalDetails['discount_amount_final'], $numOfCurrencyDecimalPlaces,'.','');

		//charge value setting to related products array
		$selectedChargesAndItsTaxes = $this->getCharges();
		if (!$selectedChargesAndItsTaxes) {
			$selectedChargesAndItsTaxes = array();
		}
		$finalDetails['chargesAndItsTaxes'] = $selectedChargesAndItsTaxes;

		$allChargeTaxes = array();
		foreach ($selectedChargesAndItsTaxes as $chargeId => $chargeInfo) {
			if (is_array($chargeInfo['taxes'])) {
				$allChargeTaxes = array_merge($allChargeTaxes, array_keys($chargeInfo['taxes']));
			} else {
				$selectedChargesAndItsTaxes[$chargeId]['taxes'] = array();
			}
		}

		/** @var array<int|string, array<string, string|null>> $shippingTaxes 税 ID（数字の文字列は int のキーになる）=> 税の情報 */
		$shippingTaxes = array();
		$allShippingTaxes = getAllTaxes('all', 'sh');
		foreach ($allShippingTaxes as $shTaxInfo) {
			$shippingTaxes[$shTaxInfo['taxid']] = $shTaxInfo;
		}

		$totalAmount = 0.00;
		foreach ($selectedChargesAndItsTaxes as $chargeId => $chargeInfo) {
			// 上で配列でない taxes は空の配列にしてある
			$chargeTaxes = $chargeInfo['taxes'];
			if (!is_array($chargeTaxes)) {
				continue;
			}
			foreach ($chargeTaxes as $taxId => $taxPercent) {
				// 保存した JSON の値は型を確かめてから使う（スカラー・null は計算で数値に変える場合と同じ値にし、配列などは TypeError で止める）
				$amount = $calculatedOn = (is_scalar($chargeInfo['value']) || $chargeInfo['value'] === null ? (float)$chargeInfo['value'] : throw new TypeError('Unsupported operand types'));

				if ($shippingTaxes[$taxId]['method'] === 'Compound') {
					$compoundTaxes = Zend_Json::decode(html_entity_decode((string)$shippingTaxes[$taxId]['compoundon']));
					if (is_array($compoundTaxes)) {
						foreach ($compoundTaxes as $comTaxId) {
							// 税 ID の一覧（JSON）の要素は税 ID。それ以外は配列のキーにできないので止まる
							if (!is_int($comTaxId) && !is_string($comTaxId)) {
								throw new TypeError('Illegal offset type');
							}
							if ($shippingTaxes[$comTaxId]) {
								$compoundTaxPercent = $chargeTaxes[$comTaxId];
								$calculatedOn += ($amount * ((is_scalar($compoundTaxPercent) || $compoundTaxPercent === null ? (float)$compoundTaxPercent : throw new TypeError('Unsupported operand types')))) / 100;
							}
						}
					}
				}
				$totalAmount += ($calculatedOn * ((is_scalar($taxPercent) || $taxPercent === null ? (float)$taxPercent : throw new TypeError('Unsupported operand types')))) / 100;
			}
		}
		$finalDetails['shtax_totalamount'] = number_format($totalAmount, $numOfCurrencyDecimalPlaces, '.', '');

		//deduct tax values setting to related products
		$totalAfterDiscount = (float) $finalDetails['totalAfterDiscount'];
		$deductedTaxesTotalAmount = 0.00;

		$deductTaxes = $this->getDeductTaxes();
		foreach ($deductTaxes as $taxId => $taxInfo) {
			$taxAmount = ($totalAfterDiscount * (float)$taxInfo['percentage']) / 100;
			$deductTaxes[$taxId]['amount'] = number_format($taxAmount, $numOfCurrencyDecimalPlaces,'.','');
			if ($taxInfo['selected']) {
				$deductedTaxesTotalAmount = $deductedTaxesTotalAmount + $taxAmount;
			}
		}

		$finalDetails['deductTaxes'] = $deductTaxes;
		$finalDetails['deductTaxesTotalAmount'] = number_format($deductedTaxesTotalAmount, $numOfCurrencyDecimalPlaces,'.','');

		$relatedProducts[1]['final_details'] = $finalDetails;

		if ($productIdsList) {
			$imageDetailsList = Products_Record_Model::getProductsImageDetails($productIdsList);

			for ($i=1; $i<=$productsCount; $i++) {
				$product = $relatedProducts[$i];
				/** @var string|null $productId 明細の製品・サービスの ID（明細が無いときは無い） */
				$productId = $product['hdnProductId'.$i];
				$imageDetails = $imageDetailsList[$productId];
				if ($imageDetails) {
					$relatedProducts[$i]['productImage'.$i] = $imageDetails[0]['path'].'_'.$imageDetails[0]['orgname'];
				}
			}
		}

		return $relatedProducts;
	}

	/**
	 * Function to set record module field values
	 * @param Vtiger_Record_Model $parentRecordModel parent record model
	 * @return $this
	 */
	function setRecordFieldValues($parentRecordModel) {
		$currentUser = Users_Record_Model::getCurrentUserModel();
		$currentUserId = $currentUser->getId();
		if ($currentUserId === null) {
			// ログイン中のユーザーには必ず id がある（無いときは以前も権限ファイルの読み込みで止まっていた）
			throw new Exception('Current user not found');
		}

		$fieldsList = array_keys($this->getModule()->getFields());
		$parentFieldsList = array_keys($parentRecordModel->getModule()->getFields());

		$commonFields = array_intersect($fieldsList, $parentFieldsList);
		foreach ($commonFields as $fieldName) {
			if (getFieldVisibilityPermission($parentRecordModel->getModuleName(), $currentUserId, $fieldName) == 0) {
				$this->set($fieldName, $parentRecordModel->get($fieldName));
			}
		}
		if($this->getModuleName() == 'PurchaseOrder' && getFieldVisibilityPermission($parentRecordModel->getModuleName(), $currentUserId, 'account_id') == 0) {
			$this->set('accountid',$parentRecordModel->get('account_id'));
		}
		return $this;
	}

	/**
	 * Function to get inventoy terms and conditions
	 * @return string|null
	 */
	function getInventoryTermsAndConditions() {
		return getTermsAndConditions($this->getModuleName());
	}

	/**
	 * Function to set data of parent record model to this record
	 * @param Accounts_Record_Model|Contacts_Record_Model|Potentials_Record_Model|Vendors_Record_Model $parentRecordModel getInventoryMappingFields() を持つモジュールのレコード
	 * @return Inventory_Record_Model
	 */
	public function setParentRecordData(Vtiger_Record_Model $parentRecordModel) {
		$userModel = Users_Privileges_Model::getCurrentUserPrivilegesModel();
		$moduleName = $parentRecordModel->getModuleName();

		$data = array();
		$fieldMappingList = $parentRecordModel->getInventoryMappingFields();

		foreach ($fieldMappingList as $fieldMapping) {
			$parentField = $fieldMapping['parentField'];
			$inventoryField = $fieldMapping['inventoryField'];
			$fieldModel = Vtiger_Field_Model::getInstance($parentField, Vtiger_Module_Model::getInstance($moduleName));
			if ($fieldModel && $fieldModel->getPermissions()) {
				$data[$inventoryField] = $parentRecordModel->get($parentField);
			} else {
				$data[$inventoryField] = $fieldMapping['defaultValue'];
			}
		}
		return $this->setData($data);
	}

	/**
	 * Function to get related line items of parent record
	 * @param Vtiger_Record_Model $parentRecordModel
	 * @return array<int, array<string, mixed>>
	 */
	public function getParentRecordRelatedLineItems($parentRecordModel) {
		$userCurrencyInfo = Vtiger_Util_Helper::getUserCurrencyInfo();
		$currentUserModel = Users_Record_Model::getCurrentUserModel();
		/** @var string $currencyId ユーザー設定の通貨 ID（vtiger_users.currency_id） */
		$currencyId = $currentUserModel->get('currency_id');
		/** @var string|null $userCurrencyDecimals ユーザー設定の通貨の小数点以下の桁数（vtiger_users.no_of_currency_decimals） */
		$userCurrencyDecimals = $currentUserModel->get('no_of_currency_decimals');
		$numOfCurrencyDecimals = (int)$userCurrencyDecimals;

		$moduleName = $this->getModuleName();
		$productDetails = getAssociatedProducts($parentRecordModel->getModuleName(), $parentRecordModel->getEntity(), $parentRecordModel->getId(), $this->getModuleName());

		$productIdsList = array();
		foreach ($productDetails as $key => $lineItemDetail) {
			/** @var string|null $productId 明細の製品・サービスの ID（vtiger_inventoryproductrel.productid。明細が無いときは無い） */
			$productId	= $lineItemDetail['hdnProductId'.$key];
			/** @var string|null $entityType 明細の種類（Products / Services。明細が無いときは無い） */
			$entityType = $lineItemDetail['entityType'.$key];
			$productIdsList[$entityType][] = $productId;
		}

		//Getting list price value of each product in user currency
		$convertedPriceDetails = array();
		foreach ($productIdsList as $entityType => $productIds) {
			$convertedPriceDetails[$entityType] = getPricesForProducts($currencyId, $productIds, $entityType);
		}

		//Getting image details of each product
		$imageDetailsList = array();
		if (!empty($productIdsList['Products'])) {
			$imageDetailsList = Products_Record_Model::getProductsImageDetails($productIdsList['Products']);
		}

		foreach ($productDetails as $key => $lineItemDetail) {
			/** @var string|null $productId 明細の製品・サービスの ID（vtiger_inventoryproductrel.productid。明細が無いときは無い） */
			$productId = $lineItemDetail['hdnProductId'.$key];
			/** @var string|null $entityType 明細の種類（Products / Services。明細が無いときは無い） */
			$entityType = $lineItemDetail['entityType'.$key];

			//updating list price details
			$productDetails[$key]['listPrice'.$key] = number_format((float)$convertedPriceDetails[$entityType][$productId], $numOfCurrencyDecimals, '.', '');

			//updating cost price details
			/** @var numeric-string|null $linePurchaseCost getAssociatedProducts() が number_format() で入れた値（仕入れ値が無いときは無い） */
			$linePurchaseCost = $lineItemDetail['purchaseCost'.$key];
			$purchaseCost = (float)$userCurrencyInfo['conversion_rate'] * (float)$linePurchaseCost;
			$productDetails[$key]['purchaseCost'.$key] = number_format($purchaseCost, $numOfCurrencyDecimals, '.', '');

			if($moduleName === 'PurchaseOrder') {
				$productDetails[$key]['listPrice'.$key] = number_format((float)$purchaseCost, $numOfCurrencyDecimals,'.','');
			}

			//Image detail
			if ($imageDetailsList[$productId]) {
				$imageDetails = $imageDetailsList[$productId];
				$productDetails[$key]['productImage'.$key] = $imageDetails[0]['path'].'_'.$imageDetails[0]['orgname'];
			}
		}
		return $productDetails;
	}

	/**
	 * Function to get charges
	 * @return array<int|string, array<string, mixed>> 諸費用 ID => value・percent・taxes
	 */
	public function getCharges() {
		if (!$this->chargesAndItsTaxes) {
			$this->chargesAndItsTaxes = array();
			$recordId = $this->getId();
			if ($recordId) {
				$db = PearDatabase::getInstance();
				$result = $db->pquery('SELECT * FROM vtiger_inventorychargesrel WHERE recordid = ?', array($recordId));
				while ($rowData = $db->fetch_array($result)) {
					/** @var array<int|string, array<string, mixed>> $charges vtiger_inventorychargesrel.charges に保存した JSON */
					$charges = Zend_Json::decode(html_entity_decode((string)$rowData['charges']));
					$this->chargesAndItsTaxes = $charges;
				}
			}
		}
		return $this->chargesAndItsTaxes;
	}

	/**
	 * Function to get deduct taxes
	 * @return array<int|string, array<int|string, string|float|bool|null>> 税 ID => 税の情報（vtiger_inventorytaxinfo の行に、選んだ税は selected・percentage を足したもの）
	 */
	public function getDeductTaxes() {
		/** @var array<int|string, array<int|string, string|float|bool|null>>|null $deductTaxes この関数で前回求めた値 */
		$deductTaxes = $this->get('deductTaxes');
		if ($deductTaxes) {
			return $deductTaxes;
		}

		$deductTaxes = Inventory_TaxRecord_Model::getDeductTaxesList($active = false);
		$record = $this->getId();
		if ($record && $deductTaxes) {
			$db = PearDatabase::getInstance();
			$deductTaxNamesList = array();
			foreach ($deductTaxes as $taxId => $taxInfo) {
				$deductTaxNamesList[] = $taxInfo['taxname'];
			}

			$result = $db->pquery('SELECT '.implode(',', $deductTaxNamesList).' FROM vtiger_inventoryproductrel WHERE id = ?', array($record));
			foreach ($deductTaxes as $taxId => $taxInfo) {
				$percent = $db->query_result($result, 0, $taxInfo['taxname']);
				if ($percent !== NULL && $percent < 0) {
					$deductTaxes[$taxId]['selected']	= true;
					// 列は decimal なので、数値に変えて符号を戻す（-"5.000" と同じ値）
					$deductTaxes[$taxId]['percentage']	= -(float)$percent;
				}
			}
		}

		$this->set('deductTaxes', $deductTaxes);
		return $deductTaxes;
	}

	/**
	 * @return array<int, array<string, mixed>>
	 */
	public function getProductsForPurchaseOrder() {
		$relatedProducts = $this->getProducts();

		$productsCount = php7_count($relatedProducts);
		for ($i = 1; $i <= $productsCount; $i++) {
			$relatedProducts[$i]['discountTotal'.$i] = 0;
			$relatedProducts[$i]['discount_percent'.$i] = 0;
			$relatedProducts[$i]['discount_amount'.$i]=0;
			$relatedProducts[$i]['checked_discount_zero'.$i] = 'checked';
			/** @var numeric-string|null $linePurchaseCost getAssociatedProducts() が number_format() で入れた値（仕入れ値が無いときは無い） */
			$linePurchaseCost = $relatedProducts[$i]['purchaseCost'.$i];
			/** @var numeric-string|null $lineQty getAssociatedProducts() が decimalFormat() で入れた数量（明細が無いときは無い） */
			$lineQty = $relatedProducts[$i]['qty'.$i];
			$relatedProducts[$i]['listPrice'.$i] = $linePurchaseCost / $lineQty;
		}
		/** @var array<string, mixed> $finalDetails getProducts() が 1 行目に必ず入れる合計欄の値 */
		$finalDetails = $relatedProducts[1]['final_details'];
		$finalDetails['discount_percentage_final'] = 0;
		$finalDetails['discount_amount_final'] = 0;
		$finalDetails['discount_type_final'] = 'zero';
		$relatedProducts[1]['final_details'] = $finalDetails;
		return $relatedProducts;
	}

	/**
	 * Function to get regions list
	 * @return array<int|string, array<string, mixed>> 地域 ID（0 は既定）=> 税・諸費用の値
	 */
	public function getRegionsList() {
		$recordId = $this->getId();
		$selectedRegionId = $this->get('region_id');

		//Constructing taxes for regions
		$taxesForRegions = array();
		$inventoryTaxes = Inventory_TaxRecord_Model::getProductTaxes();
		foreach ($inventoryTaxes as $taxId => $taxRecordModel) {
			if ($taxRecordModel->getTaxMethod() !== 'Deducted') {
				$taxInfo = array();
				$taxInfo['values']['default'] = $taxRecordModel->getTax();
				foreach (Inventory_TaxRecord_Model::getValuesByRegionId($taxRecordModel->getRegionTaxes()) as $key => $value) {
					$taxInfo['values'][$key] = $value;
				}

				$taxInfo['compoundOn'] = $taxRecordModel->getTaxesOnCompound();
				$taxesForRegions[$taxId] = $taxInfo;
			}
		}

		//Constructing charges for regions
		$chargesForRegions = array();
		$charges = Inventory_Charges_Model::getInventoryCharges();
		foreach ($charges as $chargeId => $chargeModel) {
			$chargeInfo = array();
			$chargeInfo['values']['default'] = $chargeModel->getValue();
			foreach (Inventory_TaxRecord_Model::getValuesByRegionId($chargeModel->getSelectedRegions()) as $key => $value) {
				$chargeInfo['values'][$key] = $value;
			}

			$chargeInfo['isPercent'] = ($chargeModel->get('format') === 'Percent') ? true : false;
			/** @var string|null $chargeTaxesJson 諸費用にかかる税 ID の一覧の JSON（vtiger_inventorycharges.taxes） */
			$chargeTaxesJson = $chargeModel->get('taxes');
			$chargeInfo['taxes'] = Zend_Json::decode(html_entity_decode((string)$chargeTaxesJson));
			$chargesForRegions[$chargeId] = $chargeInfo;
		}

		//Constructing charge taxes for regions
		$chargeTaxesForRegions = array();
		$chargeTaxes = Inventory_TaxRecord_Model::getChargeTaxes();
		foreach ($chargeTaxes as $taxId => $taxRecordModel) {
			$taxInfo = array();
			$taxInfo['values']['default'] = $taxRecordModel->getTax();
			foreach (Inventory_TaxRecord_Model::getValuesByRegionId($taxRecordModel->getRegionTaxes()) as $key => $value) {
				$taxInfo['values'][$key] = $value;
			}

			$taxInfo['compoundOn'] = $taxRecordModel->getTaxesOnCompound();
			$chargeTaxesForRegions[$taxId] = $taxInfo;
		}

		//Constructing Regions Info
		$allRegionsList = array();
		$taxes = $this->getProductTaxes();
		$selectedCharges = $this->getCharges();
		/** @var int|string|null $recordCurrencyId レコードの通貨（currency_id 項目） */
		$recordCurrencyId = $this->get('currency_id');
		$conversionRateInfo = getCurrencySymbolandCRate($recordCurrencyId);
		foreach ($selectedCharges as $chargeId => $chargeInfo) {
			if($conversionRateInfo['rate'] != 0) {
				// 保存した JSON の値（スカラー・null は (float) と同じ値にし、配列などは TypeError で止める）
				$selectedCharges[$chargeId]['value'] = ((is_scalar($chargeInfo['value']) || $chargeInfo['value'] === null ? (float)$chargeInfo['value'] : throw new TypeError('Unsupported operand types'))) / (float)$conversionRateInfo['rate'];
			}
		}

		foreach (Inventory_TaxRegion_Model::getAllTaxRegions() as $regionId => $regionModel) {
			$regionInfo['name'] = $regionModel->getName();

			foreach ($taxesForRegions as $taxId => $taxInfo) {
				$taxValue = $taxInfo['values']['default'];
				if (array_key_exists($regionId, $taxInfo['values'])) {
					$taxValue = $taxInfo['values'][$regionId];
				}

				if ($recordId && $selectedRegionId == $regionId) {
					$taxValue = $taxes[$taxId]['percentage'];
				}
				$regionInfo['taxes'][$taxId]['value'] = $taxValue;

				$compoundOn = $taxInfo['compoundOn'];
				if ($recordId) {
					$compoundOn = array();
					if ($taxes[$taxId]) {
						$compoundOn = $taxes[$taxId]['compoundon'];
					}
				}
				$regionInfo['taxes'][$taxId]['compoundOn'] = $compoundOn;
			}

			foreach ($chargesForRegions as $chargeId => $chargeInfo) {
				$updatedRegionInfo = array();
				$chargeValue = $chargeInfo['values']['default'];
				if (array_key_exists($regionId, $chargeInfo['values'])) {
					$chargeValue = $chargeInfo['values'][$regionId];
				}

				$checked = true;
				$key = ($chargeInfo['isPercent']) ? 'percent' : 'value';
				if ($recordId) {
					if ($selectedRegionId == $regionId) {
						$key = isset($selectedCharges[$chargeId]['percent']) ? 'percent' : 'value';
						$chargeValue = $selectedCharges[$chargeId][$key];
					}

					if (!$selectedCharges[$chargeId]) {
						$checked = false;
					}
				}
				$updatedRegionInfo[$key] = $chargeValue;
				$updatedRegionInfo['checked'] = $checked;

				if (is_array($chargeInfo['taxes'])) {
					foreach ($chargeInfo['taxes'] as $taxId) {
						// 税 ID の一覧（JSON）の要素は税 ID。それ以外は配列のキーにできないので止まる
						if (!is_int($taxId) && !is_string($taxId)) {
							throw new TypeError('Illegal offset type');
						}
						$taxInfo = $chargeTaxesForRegions[$taxId];

						$taxValue = $taxInfo['values']['default'];
						if (array_key_exists($regionId, $taxInfo['values'])) {
							$taxValue = $taxInfo['values'][$regionId];
						}

						$taxChecked = $checked;
						if ($recordId) {
							// 保存した諸費用の税（JSON）は配列のときだけ見る（選ばれていない諸費用では無い）
							$selectedChargeTaxes = $selectedCharges[$chargeId]['taxes'];
							if (is_array($selectedChargeTaxes) && $selectedChargeTaxes[$taxId]) {
								$taxChecked = true;
								if ($selectedRegionId == $regionId) {
									$taxValue = $selectedChargeTaxes[$taxId];
								}
							}
						}
						$updatedRegionInfo['taxes'][$taxId]['value']		= $taxValue;
						$updatedRegionInfo['taxes'][$taxId]['checked']		= $taxChecked;
						$updatedRegionInfo['taxes'][$taxId]['compoundOn']	= $taxInfo['compoundOn'];
					}
					$regionInfo['charges'][$chargeId] = $updatedRegionInfo;
				}
			}

			$allRegionsList[$regionId] = $regionInfo;
		}

		$defaultRegionInfo = array();
		foreach ($taxesForRegions as $taxId => $taxInfo) {
			$taxValue = $taxesForRegions[$taxId]['values']['default'];
			if (!$selectedRegionId) {
				$taxValue = $taxes[$taxId]['percentage'];
			}
			$defaultRegionInfo['taxes'][$taxId]['value'] = $taxValue;

			$compoundOn = $taxInfo['compoundOn'];
			if ($recordId) {
				$compoundOn = array();
				if ($taxes[$taxId]) {
					$compoundOn = $taxes[$taxId]['compoundon'];
				}
			}
			$defaultRegionInfo['taxes'][$taxId]['compoundOn'] = $compoundOn;
		}

		foreach ($chargesForRegions as $chargeId => $chargeInfo) {
			$key = ($chargeInfo['isPercent']) ? 'percent' : 'value';
			$chargeValue = $chargeInfo['values']['default'];

			$checked = true;
			if ($recordId) {
				if (!$selectedRegionId) {
					$key = isset($selectedCharges[$chargeId]['percent']) ? 'percent' : 'value';
					$chargeValue = $selectedCharges[$chargeId][$key];
					if (!$chargeValue) {
						$chargeValue = 0;
					}
				}

				if (!$selectedCharges[$chargeId]) {
					$checked = false;
				}
			}
			$defaultRegionInfo['charges'][$chargeId][$key] = $chargeValue;
			$defaultRegionInfo['charges'][$chargeId]['checked'] = $checked;

			if (is_array($chargeInfo['taxes'])) {
				foreach ($chargeInfo['taxes'] as $taxId) {
					// 税 ID の一覧（JSON）の要素は税 ID。それ以外は配列のキーにできないので止まる
					if (!is_int($taxId) && !is_string($taxId)) {
						throw new TypeError('Illegal offset type');
					}
					$taxInfo = $chargeTaxesForRegions[$taxId];
					$taxValue = $taxInfo['values']['default'];

					$taxChecked = $checked;
					if ($recordId) {
						// 保存した諸費用の税（JSON）は配列のときだけ見る（選ばれていない諸費用では無い）
						$selectedChargeTaxes = $selectedCharges[$chargeId]['taxes'];
						if (is_array($selectedChargeTaxes) && $selectedChargeTaxes[$taxId]) {
							$taxChecked = true;
							if (!$selectedRegionId) {
								$taxValue = $selectedChargeTaxes[$taxId];
							}
						}
					}

					$defaultRegionInfo['charges'][$chargeId]['taxes'][$taxId]['value']		= $taxValue;
					$defaultRegionInfo['charges'][$chargeId]['taxes'][$taxId]['checked']	= $taxChecked;
					$defaultRegionInfo['charges'][$chargeId]['taxes'][$taxId]['compoundOn'] = $taxInfo['compoundOn'];
				}
			}
		}

		$allRegionsList[0] = $defaultRegionInfo;
		return $allRegionsList;
	}

	/**
	 * Function to get charge tax models list
	 * @param int|string $chargeId
	 * @return array<int|string, Inventory_TaxRecord_Model>
	 */
	public function getChargeTaxModelsList($chargeId) {
		if ($chargeId) {
			$chargeTaxModelsList = array();
			$chargesAndItsTaxes = $this->getCharges();
			$chargeInfo = $chargesAndItsTaxes[$chargeId];
			if ($chargeInfo && $chargeInfo['taxes']) {
				$chargeTaxes = $chargeInfo['taxes'];
				if (!is_array($chargeTaxes)) {
					// 保存した JSON の taxes は税 ID => 税率の配列。配列でないときは以前も array_keys() の TypeError で止まっていた
					throw new TypeError('array_keys(): Argument #1 ($array) must be of type array, '.gettype($chargeTaxes).' given');
				}
				$taxes = array_keys($chargeTaxes);
				foreach ($taxes as $taxId) {
					$chargeTaxModelsList[$taxId] = Inventory_TaxRecord_Model::getInstanceById($taxId, Inventory_TaxRecord_Model::SHIPPING_AND_HANDLING_TAX);
				}
			}

			$chargeModel = Inventory_Charges_Model::getChargeModel($chargeId);
			if ($chargeModel === null) {
				// 諸費用が見つからないときは、以前と同じくメソッド呼び出しの Error で止める
				throw new Error('Call to a member function getSelectedTaxes() on null');
			}
			$selectedChargeTaxes = $chargeModel->getSelectedTaxes();
			foreach ($selectedChargeTaxes as $taxId => $taxRecordModel) {
				$chargeTaxModelsList[$taxId] = $taxRecordModel;
			}
			return $chargeTaxModelsList;
		}
		return array();
	}

	/**
	 * @return array<int, array<string, mixed>>
	 */
	public function convertRequestToProducts(Vtiger_Request $request) {
		$requestData = $request->getAll();
		$noOfDecimalPlaces = getCurrencyDecimalPlaces();
		$totalProductsCount = $requestData['totalProductCount'];

		$productIdsList = array();
		$relatedProducts = array();
		// 明細が 0 件のときは下のループで決まらない（未定義のときと同じ null）
		$taxType = null;
		$totalAfterDiscount = null;
		for ($i=1; $i<=$totalProductsCount; $i++) {
			$productId = $requestData["hdnProductId$i"];
			$productIdsList[] = $productId;
			/** @var Products_Record_Model $itemRecordModel 製品またはサービス（Services_Record_Model は Products_Record_Model の子） */
			$itemRecordModel = Vtiger_Record_Model::getInstanceById($productId);

			$productData = array();
			$productData["hdnProductId$i"]	= $productId;
			$productData["productName$i"]	= $itemRecordModel->getName();
			$productData["comment$i"]		= $requestData["comment$i"];
			$productData["displayname$i"]	= $requestData["displayname$i"];
			$productData["qtyInStock$i"]	= $itemRecordModel->get('qtyinstock');
			$productData["qty$i"]			= $requestData["qty$i"];
			$productData["listPrice$i"]		= number_format($requestData["listPrice$i"], $noOfDecimalPlaces, '.', '');
			$productData["unitPrice$i"]		= number_format($requestData["listPrice$i"], $noOfDecimalPlaces, '.', '');
			$productData["purchaseCost$i"]	= number_format($purchaseCost, $noOfDecimalPlaces, '.', '');
			$productData["productDescription$i"]= $requestData["productDescription$i"];

			$margin = (float)$requestData["margin$i"];
			$productData["margin$i"] = number_format($margin, $noOfDecimalPlaces, '.', '');

			$productTotal = $requestData["qty$i"] * $requestData["listPrice$i"];
			$productData["productTotal$i"]	= number_format($productTotal, $noOfDecimalPlaces, '.', '');

			$subQtysList = array();
			$subProducts = $requestData["subproduct_ids$i"];
			/** @var list<string> $subProducts 固定の区切りで分割するため false にならない */
			$subProducts = split(',', rtrim($subProducts, ','));

			foreach ($subProducts as $subProductInfo) {
				 list($subProductId, $subProductQty) = explode(':', $subProductInfo);
				 if ($subProductId) {
					 $subProductName = getProductName($subProductId);
					 $subQtysList[$subProductId] = array('name' => $subProductName, 'qty' => $subProductQty);
				 }
			}
			$productData["subproduct_ids$i"]= $requestData["subproduct_ids$i"];
			$productData["subprod_qty_list$i"]	= $subQtysList;

			//individual disount calculation
			$discountType = $productData["discount_type$i"] = $requestData["discount_type$i"];
			$productData["discount_percent$i"]	= 0;
			$productData["discount_amount$i"]	= 0;
			$discountTotal = 0;

			if ($discountType === 'percentage') {
				$productData["discount_percent$i"] = $requestData["discount_percentage$i"];
				$productData["checked_discount_percent$i"] = 'checked';
				$discountTotal = $productTotal * $productData["discount_percent$i"] / 100;
			} elseif ($discountType === 'amount') {
				$productData["discount_amount$i"] = $requestData["discount_amount$i"];
				$productData["checked_discount_amount$i"] = 'checked';
				$discountTotal = $productData["discount_amount$i"];
			} else {
				$productData["checked_discount_zero$i"] = 'checked';
			}
			$productData["discountTotal$i"]		= number_format($discountTotal, $noOfDecimalPlaces, '.', '');

			//individual taxes calculation
			$taxType = $requestData['taxtype'];
			$itemTaxDetails = $itemRecordModel->getTaxClassDetails();	
			$regionsList = array();
			foreach ($itemTaxDetails as $taxInfo) {
				/** @var string $taxId 税 ID（vtiger_inventorytaxinfo.taxid） */
				$taxId = $taxInfo['taxid'];
				$regionsInfo = array('default' => $taxInfo['percentage']);
				if ($taxInfo['productregions']) {
					foreach (Inventory_TaxRecord_Model::getValuesByRegionId($taxInfo['productregions']) as $key => $value) {
						$regionsInfo[$key] = $value;
					}
				}
				$regionsList[$taxId] = $regionsInfo;
			}

			$taxTotal = 0;
			$totalAfterDiscount = $productTotal-$discountTotal;
			$netPrice = $totalAfterDiscount;
			$taxDetails = array();

			foreach ($itemTaxDetails as &$taxInfo) {
				/** @var string $taxId 税 ID（vtiger_inventorytaxinfo.taxid） */
				$taxId = $taxInfo['taxid'];
				/** @var string $taxName 税の名前（vtiger_inventorytaxinfo.taxname） */
				$taxName = $taxInfo['taxname'];
				$taxValue = 0;
				$taxAmount = 0;

				$taxValue = $taxInfo['percentage'];
				if ($taxType == 'individual') {
					$selectedRegionId = $requestData['region_id'];
					$taxValue = $requestData[$taxName.'_percentage'.$i];
					if ($selectedRegionId) {
						$regionsList[$taxId][$selectedRegionId] = $taxValue;
					} else {
						$regionsList[$taxId]['default'] = $taxValue;
					}

					$taxAmount = $totalAfterDiscount * $taxValue / 100;
				}

				$taxInfo['amount']		= $taxAmount;
				$taxInfo['percentage']	= $taxValue;
				$taxInfo['regionsList']	= $regionsList[$taxId];
				$taxDetails[$taxId] = $taxInfo;
			}

			$taxTotal = 0;
			foreach ($taxDetails as $taxId => $taxInfo) {
				$taxAmount = $taxInfo['amount'];
				if ($taxInfo['compoundon']) {
					$amount = $totalAfterDiscount;
					// compoundon は税 ID の一覧の JSON を戻したもの。配列でないときは以前も foreach で読み飛ばしていた
					$compoundTaxIds = is_array($taxInfo['compoundon']) ? $taxInfo['compoundon'] : array();
					foreach ($compoundTaxIds as $compTaxId) {
						if (!is_int($compTaxId) && !is_string($compTaxId)) {
							throw new TypeError('Illegal offset type');
						}
						// 明細に無い税 ID のときは、以前も（警告を出して）null を足していた
						$amount = $amount + ($taxDetails[$compTaxId]['amount'] ?? null);
					}
					$taxAmount = $amount * self::toNumber($taxInfo['percentage']) / 100;
				}
				$taxTotal = $taxTotal + $taxAmount;

				$taxDetails[$taxId]['amount'] = $taxAmount;
			}

			$productData["taxTotal$i"]			= number_format($taxTotal, $noOfDecimalPlaces, '.', '');
			$productData["totalAfterDiscount$i"]= number_format($totalAfterDiscount, $noOfDecimalPlaces, '.', '');
			$productData["netPrice$i"]			= number_format($totalAfterDiscount + $taxTotal, $noOfDecimalPlaces, '.', '');

			$productData['taxes'] = $taxDetails;
			$relatedProducts[$i] = $productData;
		}

		//Final details started
		$finalDetails = array();
		$finalDetails['hdnSubTotal'] = number_format($requestData['subtotal'], $noOfDecimalPlaces, '.', '');

		//final discount calculation
		$discountTotalFinal = 0;
		$finalDiscountType = $finalDetails['discount_type_final'] = $requestData['discount_type_final'];
		if ($finalDiscountType === 'percentage') {
			$finalDetails['discount_percentage_final'] = $requestData['discount_percentage_final'];
			$finalDetails['checked_discount_percentage_final'] = 'checked';
			$discountTotalFinal = $finalDetails['discount_percentage_final'];
		} else if ($finalDetails === 'amount') {
			$finalDetails['discount_percentage_final'] = $requestData['discount_amount_final'];
			$finalDetails['checked_discount_amount_final'] = 'checked';
			$discountTotalFinal = $finalDetails['discount_percentage_final'];
		}
		$finalDetails['discountTotal_final'] = number_format($discountTotalFinal, $noOfDecimalPlaces, '.', '');

		//group taxes calculation
		$taxDetails = array();
		$taxTotal = 0;
		$allTaxes = getAllTaxes('available');
		foreach ($allTaxes as $taxInfo) {
			if ($taxInfo['method'] === 'Deducted') {
				continue;
			}

			$taxName = $taxInfo['taxname'];
			if ($taxType == 'group') {
				$taxPercent = $requestData[$taxName.'_group_percentage'];
			} else {
				$taxPercent = $taxInfo['percentage'];
			}
			if ($taxPercent == '' || $taxPercent == 'NULL') {
				$taxPercent = 0;
			}

			$taxInfo['percentage']	= $taxPercent;
			$taxInfo['amount']		= $requestData[$taxName.'_group_amount'];;
			$taxInfo['regions']		= Zend_Json::decode(html_entity_decode($taxInfo['regions']));
			$taxInfo['compoundon']	= Zend_Json::decode(html_entity_decode($taxInfo['compoundon']));
			$taxDetails[$taxInfo['taxid']] = $taxInfo;

			$taxTotal = $taxTotal + $taxInfo['amount'];
		}

		$finalDetails['taxtype']		= $taxType;
		$finalDetails['taxes']			= $taxDetails;
		$finalDetails['tax_totalamount']= number_format($taxTotal, $noOfDecimalPlaces, '.', '');
		$finalDetails['adjustment']		= number_format($requestData['adjustment'], $noOfDecimalPlaces, '.', '');
		$finalDetails['grandTotal']		= number_format($requestData['total'], $noOfDecimalPlaces, '.', '');
		$finalDetails['preTaxTotal']	= number_format($requestData['pre_tax_total'], $noOfDecimalPlaces, '.', '');
		$finalDetails['shipping_handling_charge'] = number_format($requestData['shipping_handling_charge'], $noOfDecimalPlaces, ',', '');
		$finalDetails['adjustment']		= $requestData['adjustmentType'].number_format($requestData['adjustment'], $noOfDecimalPlaces, '.', '');

		//charge value setting to related products array
		$selectedChargesAndItsTaxes = $requestData['charges'];
		foreach ($selectedChargesAndItsTaxes as $chargeId => $chargeInfo) {
			$selectedChargesAndItsTaxes[$chargeId] = Zend_Json::decode(html_entity_decode($chargeInfo));
		}
		$finalDetails['chargesAndItsTaxes'] = $selectedChargesAndItsTaxes;

		$allChargeTaxes = array();
		foreach ($selectedChargesAndItsTaxes as $chargeId => $chargeInfo) {
			if (is_array($chargeInfo['taxes'])) {
				$allChargeTaxes = array_merge($allChargeTaxes, array_keys($chargeInfo['taxes']));
			} else {
				$selectedChargesAndItsTaxes[$chargeId]['taxes'] = array();
			}
		}

		/** @var array<int|string, array<string, string|null>> $shippingTaxes 税 ID（数字の文字列は int のキーになる）=> 税の情報 */
		$shippingTaxes = array();
		$allShippingTaxes = getAllTaxes('all', 'sh');
		foreach ($allShippingTaxes as $shTaxInfo) {
			$shippingTaxes[$shTaxInfo['taxid']] = $shTaxInfo;
		}

		$totalAmount = 0;
		foreach ($selectedChargesAndItsTaxes as $chargeId => $chargeInfo) {
			// 上で配列でない taxes は空の配列にしてある
			$chargeTaxes = $chargeInfo['taxes'];
			if (!is_array($chargeTaxes)) {
				continue;
			}
			foreach ($chargeTaxes as $taxId => $taxPercent) {
				// 送られた値は型を確かめてから使う（スカラー・null は計算で数値に変える場合と同じ値にし、配列などは TypeError で止める）
				$amount = $calculatedOn = (is_scalar($chargeInfo['value']) || $chargeInfo['value'] === null ? (float)$chargeInfo['value'] : throw new TypeError('Unsupported operand types'));

				if ($shippingTaxes[$taxId]['method'] === 'Compound') {
					$compoundTaxes = Zend_Json::decode(html_entity_decode((string)$shippingTaxes[$taxId]['compoundon']));
					if (is_array($compoundTaxes)) {
						foreach ($compoundTaxes as $comTaxId) {
							// 税 ID の一覧（JSON）の要素は税 ID。それ以外は配列のキーにできないので止まる
							if (!is_int($comTaxId) && !is_string($comTaxId)) {
								throw new TypeError('Illegal offset type');
							}
							if ($shippingTaxes[$comTaxId]) {
								$compoundTaxPercent = $chargeTaxes[$comTaxId];
								$calculatedOn += ($amount * ((is_scalar($compoundTaxPercent) || $compoundTaxPercent === null ? (float)$compoundTaxPercent : throw new TypeError('Unsupported operand types')))) / 100;
							}
						}
					}
				}
				$totalAmount += ($calculatedOn * ((is_scalar($taxPercent) || $taxPercent === null ? (float)$taxPercent : throw new TypeError('Unsupported operand types')))) / 100;
			}
		}
		$finalDetails['shtax_totalamount'] = number_format($totalAmount, $noOfDecimalPlaces, '.', '');

		//deduct tax values setting to related products
		$deductedTaxesTotalAmount = 0;
		$deductTaxes = $this->getDeductTaxes();
		foreach ($deductTaxes as $taxId => $taxInfo) {
			$taxAmount = ($totalAfterDiscount * (float) $taxInfo['percentage']) / 100;
			$deductTaxes[$taxId]['amount'] = number_format($taxAmount, $noOfDecimalPlaces, '.', '');
			if ($taxInfo['selected']) {
				$deductedTaxesTotalAmount = $deductedTaxesTotalAmount + $taxAmount;
			}
		}
		$finalDetails['deductTaxes'] = $deductTaxes;
		$finalDetails['deductTaxesTotalAmount'] = number_format($deductedTaxesTotalAmount, $noOfDecimalPlaces, '.', '');

		$imageFieldModel = $this->getModule()->getField('image');
		if ($productIdsList && $imageFieldModel && $imageFieldModel->isViewable()) {
			$imageDetailsList = Products_Record_Model::getProductsImageDetails($productIdsList);

			for ($i = 1; $i <= $totalProductsCount; $i++) {
				$product = $relatedProducts[$i];
				$productId = $product["hdnProductId$i"];
				$imageDetails = $imageDetailsList[$productId];
				if ($imageDetails) {
					$relatedProducts[$i]["productImage$i"] = $imageDetails[0]['path'] . '_' . $imageDetails[0]['orgname'];
				}
			}
		}

		if (!empty($relatedProducts[1])) {
			$relatedProducts[1]['final_details'] = $finalDetails;
		}
		return $relatedProducts;
	}

}
