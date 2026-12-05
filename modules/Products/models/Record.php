<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Products_Record_Model extends Vtiger_Record_Model {

	/**
	 * Function to get Taxes Url
	 * @return string Url
	 */
	function getTaxesURL() {
		return 'index.php?module=Inventory&action=GetTaxes&record='. $this->getId();
	}

	/**
	 * @return string
	 */
	function getPurchaseOrderTaxesURL() {
		return 'index.php?module=PurchaseOrder&action=GetTaxes&record='. $this->getId();
	}
	/**
	 * Function to get available taxes for this record
	 * @return array<int|string, array<int|string, mixed>> 税名 => 税の情報（regions・compoundOn は JSON を配列に戻したもの、regionsList は JSON 文字列）
	 */
	function getTaxes() {
		$db = PearDatabase::getInstance();

		$result = $db->pquery('SELECT vtiger_producttaxrel.*, vtiger_inventorytaxinfo.taxname, vtiger_inventorytaxinfo.taxlabel, vtiger_inventorytaxinfo.compoundon FROM vtiger_producttaxrel
								INNER JOIN vtiger_inventorytaxinfo ON vtiger_inventorytaxinfo.taxid = vtiger_producttaxrel.taxid
								INNER JOIN vtiger_crmentity ON vtiger_producttaxrel.productid = vtiger_crmentity.crmid AND vtiger_crmentity.deleted = 0
								WHERE vtiger_producttaxrel.productid = ? AND vtiger_inventorytaxinfo.deleted = 0', array($this->getId()));
		$taxes = array();
		while ($rowData = $db->fetch_array($result)) {
			$taxName					= $rowData['taxname'];
			$compoundOn					= Zend_Json::decode(html_entity_decode((string)$rowData['compoundon']));
			$rowData['regions']			= Zend_Json::decode(html_entity_decode((string)$rowData['regions']));
			$rowData['compoundOn']		= $compoundOn;
			$taxes[$taxName]			= $rowData;
		}

		$regionsList = array();
		foreach ($taxes as $taxName => $taxInfo) {
			$regionsInfo = array('default' => $taxInfo['taxpercentage']);
			foreach (Inventory_TaxRecord_Model::getValuesByRegionId($taxInfo['regions']) as $key => $value) {
				$regionsInfo[$key] = $value;
			}
			$taxes[$taxName]['regionsList'] = Vtiger_Util_Helper::toSafeHTML(Zend_Json::encode($regionsInfo));
		}
		return $taxes;
	}

	/**
	 * Function to get values of more currencies listprice
	 * @param int|string|null $id null のときは該当する行が無く空の配列を返す
	 * @return array<int|string, string|null> 通貨 ID => 価格
	 */
	static function getListPriceValues($id) {
		$db = PearDatabase::getInstance();
		$listPrice = $db->pquery('SELECT * FROM vtiger_productcurrencyrel WHERE productid	= ?', array($id)); 
		$listpriceValues = array();
		for($i=0; $i<$db->num_rows($listPrice); $i++) {
			$listpriceValues[$db->query_result($listPrice, $i, 'currencyid')] = $db->query_result($listPrice, $i, 'actual_price');
		}
		return $listpriceValues;
	}

	/**
	 * Function to get subproducts for this record
	 * @return array<int|string, Vtiger_Record_Model> 子製品 ID => 子製品（quantityInBundle に数量を入れたもの）
	 * @param bool $active
	 */
	function getSubProducts($active = false) {
		$db = PearDatabase::getInstance();

		$query = 'SELECT vtiger_products.productid, quantity FROM vtiger_products
					INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_products.productid
					LEFT JOIN vtiger_seproductsrel ON vtiger_seproductsrel.crmid = vtiger_products.productid AND vtiger_seproductsrel.setype = ?
					LEFT JOIN vtiger_users ON vtiger_users.id=vtiger_crmentity.smownerid
					LEFT JOIN vtiger_groups ON vtiger_groups.groupid = vtiger_crmentity.smownerid
					WHERE vtiger_crmentity.deleted = 0 AND vtiger_seproductsrel.productid = ?';

		if ($active) {
			$query .= ' AND vtiger_products.discontinued = 1';
		}
		$result = $db->pquery($query, array('Products', $this->getId()));

		$subProductList = array();
		while($rowData = $db->fetch_array($result)) {
			$subProductId = $rowData['productid'];
			$subProductModel = Vtiger_Record_Model::getInstanceById($subProductId, 'Products');
			$subProductList[$subProductId] = $subProductModel->set('quantityInBundle', $rowData['quantity']);
		}

		return $subProductList;
	}

	/**
	 * Function to get Url to Create a new Quote from this record
	 * @return string Url to Create new Quote
	 */
	function getCreateQuoteUrl() {
		$quotesModuleModel = Vtiger_Module_Model::getInstance('Quotes');

		return "index.php?module=".$quotesModuleModel->getName()."&view=".$quotesModuleModel->getEditViewName()."&product_id=".$this->getId().
				"&sourceModule=".$this->getModuleName()."&sourceRecord=".$this->getId()."&relationOperation=true";
	}

	/**
	 * Function to get Url to Create a new Invoice from this record
	 * @return string Url to Create new Invoice
	 */
	function getCreateInvoiceUrl() {
		$invoiceModuleModel = Vtiger_Module_Model::getInstance('Invoice');

		return "index.php?module=".$invoiceModuleModel->getName()."&view=".$invoiceModuleModel->getEditViewName()."&product_id=".$this->getId().
				"&sourceModule=".$this->getModuleName()."&sourceRecord=".$this->getId()."&relationOperation=true";
	}

	/**
	 * Function to get Url to Create a new PurchaseOrder from this record
	 * @return string Url to Create new PurchaseOrder
	 */
	function getCreatePurchaseOrderUrl() {
		$purchaseOrderModuleModel = Vtiger_Module_Model::getInstance('PurchaseOrder');
		/** @var int|string|null $vendorId vendor_id 項目（仕入先のレコード ID） */
		$vendorId = $this->get('vendor_id');

		return "index.php?module=".$purchaseOrderModuleModel->getName()."&view=".$purchaseOrderModuleModel->getEditViewName()."&product_id=".$this->getId().
				"&sourceModule=".$this->getModuleName()."&sourceRecord=".$this->getId()."&relationOperation=true&vendor_id=".$vendorId;
	}

	/**
	 * Function to get Url to Create a new SalesOrder from this record
	 * @return string Url to Create new SalesOrder
	 */
	function getCreateSalesOrderUrl() {
		$salesOrderModuleModel = Vtiger_Module_Model::getInstance('SalesOrder');

		return "index.php?module=".$salesOrderModuleModel->getName()."&view=".$salesOrderModuleModel->getEditViewName()."&product_id=".$this->getId().
				"&sourceModule=".$this->getModuleName()."&sourceRecord=".$this->getId()."&relationOperation=true";
	}

	/**
	 * Function get details of taxes for this record
	 * Function calls from Edit/Create view of Inventory Records
	 * @param Vtiger_Record_Model $focus
	 * @return array<int, array<string, mixed>> List of individual taxes
	 */
	function getDetailsForInventoryModule($focus) {
		$productId = $this->getId();
		$currentUser = Users_Record_Model::getCurrentUserModel();
		$productDetails = getAssociatedProducts($this->getModuleName(), $focus, $productId, $focus->getModuleName());

		//updating list price details
		$currentUserModel = Users_Record_Model::getCurrentUserModel();
		/** @var string|null $userCurrencyDecimals ユーザー設定の通貨の小数点以下の桁数（vtiger_users.no_of_currency_decimals） */
		$userCurrencyDecimals = $currentUserModel->get('no_of_currency_decimals');
		$numOfCurrencyDecimals = (int)$userCurrencyDecimals;
		/** @var string $userCurrencyId ユーザー設定の通貨 ID（vtiger_users.currency_id） */
		$userCurrencyId = $currentUserModel->get('currency_id');
		/** @var Products_Module_Model $moduleModel Products / Services */
		$moduleModel = $this->getModule();
		$convertedPriceDetails = $moduleModel->getPricesForProducts($userCurrencyId, array($productId));
		// 単価の項目を見る権限が無いときは '' が返る（0 として扱う）。小数は切り捨てない
		$productDetails[1]['listPrice1'] = number_format((float)$convertedPriceDetails[$productId], $numOfCurrencyDecimals,'.','');

		//updating total after discount details
		/** @var numeric-string|null $lineDiscountTotal getAssociatedProducts() が number_format() で入れた値（製品が見つからないときは無い） */
		$lineDiscountTotal = $productDetails[1]['discountTotal1'];
		$totalAfterDiscount = (float)$productDetails[1]['listPrice1'] - (float)$lineDiscountTotal;
		$productDetails[1]['totalAfterDiscount1'] = number_format($totalAfterDiscount, $numOfCurrencyDecimals, '.', '');

		//updating cost price details
		$currencyInfo = Vtiger_Util_Helper::getUserCurrencyInfo();
		/** @var numeric-string|null $linePurchaseCost getAssociatedProducts() が number_format() で入れた値（仕入れ値が無いときは無い） */
		$linePurchaseCost = $productDetails[1]['purchaseCost1'];
		$purchaseCost = (float)$currencyInfo['conversion_rate'] * (float)$linePurchaseCost;
		$productDetails[1]['purchaseCost1'] = number_format((float)$purchaseCost, $numOfCurrencyDecimals, '.', '');

		//updating margin details
		$margin = (float)$productDetails[1]['totalAfterDiscount1'] - (float)$productDetails[1]['purchaseCost1'];
		$productDetails[1]['margin1'] = number_format($margin, $numOfCurrencyDecimals, '.', '');

		//Image detail
		if ($this->getModuleName() === 'Products') {
			$imageDetails = $this->getImageDetails();
			if ($imageDetails) {
				$productDetails[1]['productImage1'] = $imageDetails[0]['path'].'_'.$imageDetails[0]['orgname'];
			}
		}

		// 税の無い製品では taxes が無い（件数 0 として扱う）
		/** @var list<array{percentage: numeric-string|int|null, ...<string, mixed>}> $productLineTaxes getAssociatedProducts() が入れた明細の税（税率は DB の数値の列の値） */
		$productLineTaxes = $productDetails[1]['taxes'] ?? array();
		$productTaxes = $productLineTaxes;
		$taxCount = php7_count($productTaxes);
		$taxTotal = 0;

		for($i=0; $i<$taxCount; $i++) {
			$taxValue = $productLineTaxes[$i]['percentage'];

			$taxAmount = $totalAfterDiscount * $taxValue / 100;
			$taxTotal = $taxTotal + $taxAmount;

			$productTaxes[$i]['amount'] = $taxAmount;
			$productDetails[1]['taxTotal1'] = $taxTotal;
		}
		if ($taxCount > 0) {
			$productDetails[1]['taxes'] = $productTaxes;
		}
		$netPrice = $totalAfterDiscount + $taxTotal;
		$productDetails[1]['netPrice1'] = $netPrice;
		/** @var array<string, mixed> $finalDetails getAssociatedProducts() が 1 行目に入れた合計欄の値 */
		$finalDetails = $productDetails[1]['final_details'];
		$finalDetails['hdnSubTotal'] = $netPrice;
		$finalDetails['grandTotal'] = $netPrice;
		$productDetails[1]['final_details'] = $finalDetails;

		for ($i=1; $i<=php7_count($productDetails); $i++) {
			/** @var string $productId getAssociatedProducts() が入れた製品 ID（vtiger_inventoryproductrel.productid） */
			$productId = $productDetails[$i]['hdnProductId'.$i];
			// 第 3 引数は skipActualPrice（モジュール名は getPricesForProducts() が自分で渡す）。
			// 上の 1 行目の価格・明細で製品を選んだとき（Inventory_Record_Model）と同じく、通貨ごとの価格を使う
			$productPrices = $moduleModel->getPricesForProducts($userCurrencyId, array($productId));
			$productDetails[$i]['listPrice'.$i] = number_format((float)$productPrices[$productId], $numOfCurrencyDecimals,'.','');
		}
		
		$moduleName = $focus->getModuleName();
		if($moduleName == 'PurchaseOrder') {
			$productDetails[1]['listPrice1'] = number_format((float)$purchaseCost, $numOfCurrencyDecimals,'.','');
		}
		return $productDetails;
	}

	/**
	 * 地域ごとの税率の要素（{list: [地域 ID, ...], value: 税率}）から、地域 ID の一覧を取り出す。
	 * 地域 ID は array_merge() / array_intersect() と同じく、文字列として比べられる値（スカラー・null）だけを受け付ける。
	 * 要素や list が配列でないときは、以前の $regions['list'] / array_merge() と同じく TypeError で止める
	 * @param mixed $regions
	 * @return array<int|string, int|float|string|bool|null>
	 */
	private static function getRegionIdList($regions) {
		if (is_string($regions)) {
			throw new TypeError('Cannot access offset of type string on string');
		}
		$regionIds = is_array($regions) ? ($regions['list'] ?? null) : null;
		if (!is_array($regionIds)) {
			throw new TypeError('array_merge(): Argument #2 must be of type array, '.gettype($regionIds).' given');
		}
		$regionIdList = array();
		foreach ($regionIds as $key => $regionId) {
			if ($regionId !== null && !is_scalar($regionId)) {
				throw new TypeError('The region id must be of type string, '.gettype($regionId).' given');
			}
			$regionIdList[$key] = $regionId;
		}
		return $regionIdList;
	}

	/**
	 * Function to get Tax Class Details for this record(Product)
	 * @return array<int, array<string, mixed>> List of Taxes
	 */
	public function getTaxClassDetails() {
		/** @var array<int, array<string, mixed>>|null $taxClassDetails この関数で前回求めた値 */
		$taxClassDetails = $this->get('taxClassDetails');
		if (!empty($taxClassDetails)) {
			return $taxClassDetails;
		}

		$record = $this->getId();
		if (empty ($record)) {
			$taxClassDetails = $this->getAllTaxes();
			foreach ($taxClassDetails as $key => $taxInfo) {
				if ($taxInfo['method'] === 'Deducted') {
					unset($taxClassDetails[$key]);
					continue;
				}
				$taxClassDetails[$key]['regions'] = Zend_Json::decode(html_entity_decode((string)$taxInfo['regions']));
				$taxClassDetails[$key]['compoundon'] = Zend_Json::decode(html_entity_decode((string)$taxInfo['compoundon']));
			}
			return $taxClassDetails;
		}

		$productTaxDetails = getTaxDetailsForProduct($record, 'available_associated');
		$taxClassDetails = $productTaxDetails;
		$noOfTaxes = php7_count($taxClassDetails);

		for($i=0; $i<$noOfTaxes; $i++) {
			// 書き換える前の行から読む（この行の taxname・regions はまだ書き換えていない）
			$taxName = $productTaxDetails[$i]['taxname'];
			$taxRegions = $productTaxDetails[$i]['regions'];
			$taxValueDetails = getProductTaxPercentage($taxName, $this->getId());
			$taxClassDetails[$i]['percentage'] = $taxValueDetails['percentage'];
			$taxClassDetails[$i]['check_name'] = $taxName.'_check';
			$taxClassDetails[$i]['check_value'] = 1;
			//if the tax is not associated with the product then we should get the default value and unchecked
			if($taxValueDetails['percentage'] === NULL || $taxValueDetails['percentage'] === '') {
				$taxClassDetails[$i]['check_value'] = 0;
				$taxClassDetails[$i]['percentage'] = getTaxPercentage($taxName);
			}

			$regionDetails = $taxValueDetails['regions'];
			$regionsList = array();

			if (is_array($regionDetails)) {
				foreach ($regionDetails as $regions) {
					$regionsList = array_merge($regionsList, self::getRegionIdList($regions));
				}
			}

			if ($taxRegions) {
				// regions が配列でないときは、以前も foreach で読み飛ばしていた
				foreach (is_array($taxRegions) ? $taxRegions : array() as $regions) {
					$isFound = (php7_count(array_intersect(self::getRegionIdList($regions), $regionsList))) ? true : false;
					if (!$isFound) {
						if (!is_array($regionDetails)) {
							// 製品の地域ごとの税率が無い（null・false）ときは、以前も [] で配列を作っていた。文字列などは以前も Error で止まっていた
							if ($regionDetails !== null && $regionDetails !== false) {
								throw new Error('Cannot use a scalar value as an array');
							}
							$regionDetails = array();
						}
						$regionDetails[] = $regions;
					}
				}
			}
			$taxClassDetails[$i]['regions'] = $regionDetails;
		}

		$this->set('taxClassDetails', $taxClassDetails);
		return $taxClassDetails;
	}

	/**
	 * Function to get all taxes
	 * @return array<int, array<string, string|int|null>> List of taxes（getAllTaxes() の行に check_name・check_value を足したもの）
	 */
	public function getAllTaxes() {
		/** @var array<int, array<string, string|int|null>>|null $allTaxesList この関数で前回求めた値 */
		$allTaxesList = $this->get('alltaxes');
		if (!empty($allTaxesList)) {
			return $allTaxesList;
		}

		$allTaxesList = getAllTaxes('available');
		$noOfTaxes = php7_count($allTaxesList);

		for($i=0; $i<$noOfTaxes; $i++) {
			$allTaxesList[$i]['check_name'] = $allTaxesList[$i]['taxname'].'_check';
			$allTaxesList[$i]['check_value'] = 0;
		}

		$this->set('alltaxes', $allTaxesList);
		return $allTaxesList;
	}

	/**
	 * Function to get price details
	 * @return array<int, array{productid?: int|string, currencylabel: string|null, currencycode: string|null, currencysymbol: string|null, curid: string|null, curname: string, check_value: bool, curvalue: string|int|float|null, conversionrate: float|int, is_basecurrency: bool}> List of prices
	 */
	public function getPriceDetails() {
		/** @var array<int, array{productid?: int|string, currencylabel: string|null, currencycode: string|null, currencysymbol: string|null, curid: string|null, curname: string, check_value: bool, curvalue: string|int|float|null, conversionrate: float|int, is_basecurrency: bool}>|null $priceDetails この関数で前回求めた値 */
		$priceDetails = $this->get('priceDetails');
		if (!empty($priceDetails)) {
			return $priceDetails;
		}
		/** @var float|string|null $unitPrice unit_price 項目 */
		$unitPrice = $this->get('unit_price');
		/** @var array<int, array{productid?: int|string, currencylabel: string|null, currencycode: string|null, currencysymbol: string|null, curid: string|null, curname: string, check_value: bool, curvalue: string|int|float|null, conversionrate: float|int, is_basecurrency: bool}> $priceDetails getPriceDetailsForProduct() が通貨ごとに作る行（換算レートは掛け算で求めた数値） */
		$priceDetails = getPriceDetailsForProduct($this->getId(), $unitPrice, 'available', $this->getModuleName());
		$this->set('priceDetails', $priceDetails);
		return $priceDetails;
	}

	/**
	 * Function to get base currency details
	 * @return array{currencyid: int|string|null, rate: numeric-string|int, symbol: string}
	 */
	public function getBaseCurrencyDetails() {
		/** @var array{currencyid: int|string|null, rate: numeric-string|int, symbol: string}|null $baseCurrencyDetails この関数で前回求めた値 */
		$baseCurrencyDetails = $this->get('baseCurrencyDetails');
		if (!empty($baseCurrencyDetails)) {
			return $baseCurrencyDetails;
		}

		$recordId = $this->getId();
		if (!empty($recordId)) {
			$baseCurrency = getProductBaseCurrency($recordId, $this->getModuleName());
		} else {
			$currentUserModel = Users_Record_Model::getCurrentUserModel();
			$baseCurrency = fetchCurrency($currentUserModel->getId());
		}
		$baseCurrencyDetails = array('currencyid' => $baseCurrency);

		$baseCurrencySymbolDetails = getCurrencySymbolandCRate($baseCurrency);
		$baseCurrencyDetails = array_merge($baseCurrencyDetails, $baseCurrencySymbolDetails);
		$this->set('baseCurrencyDetails', $baseCurrencyDetails);

		return $baseCurrencyDetails;
	}

	/**
	 * Function to get Image Details
	 * @return list<array{id: string|null, orgname: string, path: string, name: string|null, url: string}> Image Details List
	 */
	public function getImageDetails() {
        global $site_URL;
		$db = PearDatabase::getInstance();
		$imageDetails = array();
		$recordId = $this->getId();

		if ($recordId) {
			$imageIdsList = $imagePathList = $imageOriginalNamesList = $imageNamesList = $imageUrlsList = array();
			$sql = "SELECT vtiger_attachments.*, vtiger_crmentity.setype FROM vtiger_attachments
						INNER JOIN vtiger_seattachmentsrel ON vtiger_seattachmentsrel.attachmentsid = vtiger_attachments.attachmentsid
						INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_attachments.attachmentsid
						WHERE vtiger_crmentity.setype = 'Products Image' AND vtiger_seattachmentsrel.crmid = ?";

			$result = $db->pquery($sql, array($recordId));
			$count = $db->num_rows($result);

			for($i=0; $i<$count; $i++) {
                $imageId = $db->query_result($result, $i, 'attachmentsid');
				$imageIdsList[] = $db->query_result($result, $i, 'attachmentsid');
				$imagePathList[] = $db->query_result($result, $i, 'path');
				$imageName = $db->query_result($result, $i, 'name');
                $url = \Vtiger_Functions::getFilePublicURL($imageId, $imageName);

				//decode_html - added to handle UTF-8 characters in file names
				$imageOriginalNamesList[] = urlencode(decode_html($imageName));

				//urlencode - added to handle special characters like #, %, etc.,
				$imageNamesList[] = $imageName;
                $imageUrlsList[] = $url;
			}

			$countOfImages = php7_count($imageOriginalNamesList);
			for($j=0; $j<$countOfImages; $j++) {
				$imageDetails[] = array(
						'id' => $imageIdsList[$j],
						'orgname' => $imageOriginalNamesList[$j],
						'path' => $imagePathList[$j].$imageIdsList[$j],
						'name' => $imageNamesList[$j],
                            'url' => $imageUrlsList[$j]
				);
			}
		}
		return $imageDetails;
	}

	/**
	 * Function to get images lists of given product records
	 * @param list<int|string|null>|false $recordIdsList 製品 ID の一覧（明細から集めたときは、製品の無い明細の null を含むことがある。null はどの行にも当たらない）
	 * @return array<int|string, list<array{id: string|null, orgname: string, path: string, name: string|null}>> List of images of given products
	 */
	public static function getProductsImageDetails($recordIdsList = false) {
		$db = PearDatabase::getInstance();
		$imageDetails = $imageIdsList = $imagePathList = $imageNamesList = $imageOriginalNamesList = array();
		if ($recordIdsList) {
			$sql = "SELECT vtiger_attachments.*, vtiger_crmentity.setype, vtiger_seattachmentsrel.crmid AS productid FROM vtiger_attachments
						INNER JOIN vtiger_seattachmentsrel ON vtiger_seattachmentsrel.attachmentsid = vtiger_attachments.attachmentsid
						INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_attachments.attachmentsid
						WHERE vtiger_crmentity.setype = 'Products Image' AND vtiger_seattachmentsrel.crmid IN (".generateQuestionMarks($recordIdsList).")";

			$result = $db->pquery($sql, $recordIdsList);
			$count = $db->num_rows($result);

			for($i=0; $i<$count; $i++) {
				$productId						= $db->query_result($result, $i, 'productid');
				$imageName						= $db->query_result($result, $i, 'name');

				$productIdsList[$productId]		= $productId;
				$imageIdsList[$productId][]		= $db->query_result($result, $i, 'attachmentsid');
				$imagePathList[$productId][]	= $db->query_result($result, $i, 'path');

				//decode_html - added to handle UTF-8 characters in file names
				$imageOriginalNamesList[$productId][] = decode_html($imageName);

				//urlencode - added to handle special characters like #, %, etc.,
				$imageNamesList[$productId][] = $imageName;
			}

			foreach ($imageOriginalNamesList as $productId => $originalNamesList) {
				$countOfImages = php7_count($originalNamesList);
				for($j=0; $j<$countOfImages; $j++) {
					$imageDetails[$productId][] = array(
													'id'		=> $imageIdsList[$productId][$j],
													'orgname'	=> $imageOriginalNamesList[$productId][$j],
													'path'		=> $imagePathList[$productId][$j].$imageIdsList[$productId][$j],
													'name'		=> $imageNamesList[$productId][$j]
												);
				}
			}
		}
		return $imageDetails;
	}
	
	/**
	 * Static Function to get the list of records matching the search key
	 * @param string $searchKey
	 * @param string|bool $module
	 * @return array<string, array<int|string, Vtiger_Record_Model>> - List of Vtiger_Record_Model or Module Specific Record Model instances
	 */
	public static function getSearchResult($searchKey, $module=false) {
		$db = PearDatabase::getInstance();

		$query = 'SELECT label, crmid, setype, createdtime FROM vtiger_crmentity WHERE label LIKE ? AND vtiger_crmentity.deleted = 0';
		$params = array("%$searchKey%");

		if($module !== false) {
			$query .= ' AND setype = ?';
			if($module == 'Products'){
				$query = 'SELECT vtiger_products.label, vtiger_crmentity.crmid, vtiger_crmentity.setype, vtiger_crmentity.createdtime FROM vtiger_crmentity INNER JOIN vtiger_products ON
							vtiger_products.productid = vtiger_crmentity.crmid WHERE vtiger_products.label LIKE ? AND vtiger_crmentity.deleted = 0
							AND vtiger_products.discontinued = 1 AND setype = ?';
			}else if($module == 'Services'){
				$query = 'SELECT vtiger_service.label, vtiger_crmentity.crmid, vtiger_crmentity.setype, vtiger_crmentity.createdtime FROM vtiger_crmentity INNER JOIN vtiger_service ON
							vtiger_service.serviceid = vtiger_crmentity.crmid WHERE vtiger_service.label LIKE ? AND vtiger_crmentity.deleted = 0
							AND vtiger_service.discontinued = 1 AND setype = ?';
			}
			$params[] = $module;
		}
		//Remove the ordering for now to improve the speed
		//$query .= ' ORDER BY createdtime DESC';

		$result = $db->pquery($query, $params);
		$noOfRows = $db->num_rows($result);

		$moduleModels = $matchingRecords = $leadIdsList = array();
		for($i=0; $i<$noOfRows; ++$i) {
			$row = $db->query_result_rowdata($result, $i);
			// 行を取得できなかったときは処理しない
			if ($row === false) {
				continue;
			}
			if ($row['setype'] === 'Leads') {
				/** @var string $leadId vtiger_crmentity.crmid（主キーなので null にならない） */
				$leadId = $row['crmid'];
				$leadIdsList[] = $leadId;
			}
		}
		$convertedInfo = Leads_Module_Model::getConvertedInfo($leadIdsList);

		for($i=0, $recordsCount = 0; $i<$noOfRows && $recordsCount<100; ++$i) {
			$row = $db->query_result_rowdata($result, $i);
			// 行を取得できなかったときは処理しない
			if ($row === false) {
				continue;
			}
			if ($row['setype'] === 'Leads' && $convertedInfo[$row['crmid']]) {
				continue;
			}
			if(Users_Privileges_Model::isPermitted($row['setype'], 'DetailView', $row['crmid'])) {
				$row['id'] = $row['crmid'];
				/** @var string $moduleName vtiger_crmentity.setype（NOT NULL の列） */
				$moduleName = $row['setype'];
				if(!array_key_exists($moduleName, $moduleModels)) {
					$moduleModels[$moduleName] = Vtiger_Module_Model::getInstance($moduleName);
				}
				$moduleModel = $moduleModels[$moduleName];
				$modelClassName = Vtiger_Loader::getComponentClassName('Model', 'Record', $moduleName);
				/** @var Vtiger_Record_Model $recordInstance */
				$recordInstance = new $modelClassName();
				$matchingRecords[$moduleName][$row['id']] = $recordInstance->setData($row)->setModuleFromInstance($moduleModel);
				$recordsCount++;
			}
		}
		return $matchingRecords;
	}
	
	/**
	 * Function to get acive status of record
	 * @return int|string|null
	 */
	public function getActiveStatusOfRecord(){
		/** @var int|string|null $activeStatus discontinued 列の値 */
		$activeStatus = $this->get('discontinued');
		if($activeStatus){
			return $activeStatus;
		}
		$recordId = $this->getId();
		$db = PearDatabase::getInstance();
		$result = $db->pquery('SELECT discontinued FROM vtiger_products WHERE productid = ?',array($recordId));
		$activeStatus = $db->query_result($result, 'discontinued');
		return $activeStatus;
	}
	
	/**
	 * Function updates ListPrice for Product/Service-PriceBook relation
	 * @param int|string $relatedRecordId - PriceBook Id
	 * @param float|int|string|null $price - listprice
	 * @param int|string|null $currencyId - currencyId
	 * @return void
	 */
	function updateListPrice($relatedRecordId, $price, $currencyId) {
		$db = PearDatabase::getInstance();

		$result = $db->pquery('SELECT * FROM vtiger_pricebookproductrel WHERE pricebookid = ? AND productid = ?',
				array($relatedRecordId, $this->getId()));
		if($db->num_rows($result)) {
			 $db->pquery('UPDATE vtiger_pricebookproductrel SET listprice = ? WHERE pricebookid = ? AND productid = ?',
					 array($price, $relatedRecordId, $this->getId()));
		} else {
			$db->pquery('INSERT INTO vtiger_pricebookproductrel (pricebookid,productid,listprice,usedcurrency) values(?,?,?,?)',
					array($relatedRecordId, $this->getId(), $price, $currencyId));
			$focus = CRMEntity::getInstance($this->getModuleName());
			$focus->trackLinkedInfo($this->getModuleName(), $this->getId(), "PriceBooks", $relatedRecordId);
		}
	}

	/**
	 * Function to get whether product is bundle or not
	 * @return bool True/False
	 */
	public function isBundle() {
		$db = PearDatabase::getInstance();

		$query = 'SELECT 1 FROM vtiger_seproductsrel INNER JOIN vtiger_crmentity 
					ON vtiger_seproductsrel.crmid = vtiger_crmentity.crmid AND vtiger_crmentity.deleted = 0 AND vtiger_seproductsrel.setype=? 
					WHERE vtiger_seproductsrel.productid = ?';
		$result = $db->pquery($query, array($this->getModuleName(), $this->getId()));
		return ($db->num_rows($result) > 0) ? true : false;
	}

	/**
	 * Function to update show bundles option
	 * @param bool|int|string $value 子製品を表示するか（リクエストの value。1 / 0）
	 * @return void
	 */
	public function updateShowBundlesOption($value) {
		$db = PearDatabase::getInstance();

		$query = 'UPDATE vtiger_products SET is_subproducts_viewable = ? WHERE productid = ?';
		$result = $db->pquery($query, array($value, $this->getId()));
	}

	/**
	 * Function to check whether bundle is viewable or not
	 * @return string|false|null is_subproducts_viewable 列の値（'1' / '0'）。レコードが無ければ false
	 */
	public function isBundleViewable() {
		$db = PearDatabase::getInstance();
		$result = $db->pquery('SELECT is_subproducts_viewable FROM vtiger_products WHERE productid = ?', array($this->getId()));

		if ($db->num_rows($result)) {
			return $db->query_result($result, 0, 'is_subproducts_viewable');
		}
		return false;
	}

	/**
	 * Function to update subproduct quantity
	 * @param int|float $subProductId
	 * @param int|float $quantity
	 * @return void
	 */
	public function updateSubProductQuantity($subProductId, $quantity) {
		$db = PearDatabase::getInstance();
		if (!$quantity) {
			$quantity = 1;
		}

		$query = 'UPDATE vtiger_seproductsrel SET quantity = ? WHERE productid = ? AND crmid = ? AND setype = ?';
		$result = $db->pquery($query, array($quantity, $this->getId(), $subProductId, $this->getModuleName()));
	}

	/**
	 * Function to get subproducts costs and total cost in user currency
	 * @return array{subProductsTotalCost: float|int|string|null, subProductsCosts: array<int|string, array<string, mixed>>}
	 */
	public function getSubProductsCostsAndTotalCostInUserCurrency() {
		$subProductsTotalCost = 0;
		$subProductsCostInfo = array();
		if ($this->isBundle()) {
			$currentUserModel = Users_Record_Model::getCurrentUserModel();
			/** @var string $currencyId ユーザー設定の通貨 ID（vtiger_users.currency_id） */
			$currencyId = $currentUserModel->get('currency_id');

			$subProducts = $this->getSubProducts();
			/** @var Products_Module_Model $moduleModel Products / Services */
			$moduleModel = $this->getModule();
			$pricesForProducts = $moduleModel->getPricesForProducts($currencyId, array_keys($subProducts), $skipActualPrice = true);

			foreach ($subProducts as $subProductId => $subProductModel) {
				/** @var string|null $quantityInBundle getSubProducts() で入れた vtiger_seproductsrel.quantity */
				$quantityInBundle = $subProductModel->get('quantityInBundle');
				$subProductCost	= (int)$quantityInBundle * (float)$pricesForProducts[$subProductId];

				/** @var string|null $subProductName vtiger_products.productname / vtiger_service.servicename */
				$subProductName = $subProductModel->get('productname');
				$subProductsCostInfo[$subProductId]['productName']		= decode_html($subProductName);
				$subProductsCostInfo[$subProductId]['quantityInBundle'] = $quantityInBundle;
				$subProductsCostInfo[$subProductId]['actualPrice']		= CurrencyField::convertToUserFormat($pricesForProducts[$subProductId], '', true, true);
				$subProductsCostInfo[$subProductId]['priceInUserFormat']= CurrencyField::convertToUserFormat($subProductCost, '', true, true);
				$subProductsTotalCost += $subProductCost;
			}
		}
		return array('subProductsTotalCost' => CurrencyField::convertToUserFormat((float)$subProductsTotalCost, '', true, true),
					 'subProductsCosts'		=> $subProductsCostInfo);
	}
}
