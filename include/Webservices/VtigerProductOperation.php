<?php
/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

require_once 'include/Webservices/VtigerModuleOperation.php';
require_once 'include/Webservices/Utils.php';

class VtigerProductOperation extends VtigerModuleOperation {

	/** @var int|string|null */
	private static $currencyWsId = null;

	/**
	 * 金額の値を確かめる（数値・文字列・null）。それ以外は金額として扱えないため TypeError にする
	 * @param mixed $value
	 * @return int|float|string|null
	 */
	private static function toCurrencyValue($value) {
		if ($value !== null && !is_int($value) && !is_float($value) && !is_string($value)) {
			throw new TypeError('The currency value must be of type string, '.gettype($value).' given');
		}
		return $value;
	}

	/**
	 * @param string $elementType
	 */
	public function create($elementType, $element) {
		$element = $this->sanitizeTaxes($element);
		$element = $this->sanitizeCurrency($element, 'Create');
		$element = parent::create($elementType, $element);
		/** @var string $createdId */
		$createdId = $element['id'];
		$currencyTaxElement = $this->retrieveTaxesAndCurrency($createdId, $elementType);
		return array_merge($element, $currencyTaxElement);
	}

	public function update($element) {
		$element = $this->sanitizeTaxes($element);
		$element = $this->sanitizeCurrency($element);
		$element = parent::update($element);
		/** @var string $updatedId */
		$updatedId = $element['id'];
		$entityName = $this->meta->getObjectEntityName($updatedId);
		$currencyTaxElement = $this->retrieveTaxesAndCurrency($updatedId, $entityName);
		return array_merge($element, $currencyTaxElement);
	}

	public function revise($element) {
		$element = $this->sanitizeTaxes($element);
		$element = $this->sanitizeCurrency($element);
		$element = parent::revise($element);
		/** @var string $revisedId */
		$revisedId = $element['id'];
		$entityName = $this->meta->getObjectEntityName($revisedId);
		$currencyTaxElement = $this->retrieveTaxesAndCurrency($revisedId, $entityName);
		return array_merge($element, $currencyTaxElement);
	}

	/**
	 * @param string $wsId
	 * @param bool $allowDeleted
	 * @return array<string, mixed>
	 */
	public function retrieve($wsId, $allowDeleted = false) {
		$element = parent::retrieve($wsId);
		/** @var string $retrievedId */
		$retrievedId = $element['id'];
		$entityName = $this->meta->getObjectEntityName($retrievedId);
		$currencyTaxElement = $this->retrieveTaxesAndCurrency($wsId, $entityName);
		return array_merge($element, $currencyTaxElement);
	}

	/**
	 * @param string $elementType
	 */
	public function describe($elementType) {
		$describe = parent::describe($elementType);
		$taxes = array();
		$taxes = getAllTaxes('available');
		foreach ($taxes as $index => $taxInfo) {
			$taxField = array();
			$taxField['name'] = $taxInfo['taxname'];
			$taxField['label'] = $taxInfo['taxlabel'];
			$taxField['type'] = array('name' => 'double');
			$taxField['nullable'] = '1';
			$taxField['editable'] = '1';
			$taxField['mandatory'] = '';
			$taxField['default'] = $taxInfo['percentage'];
			$describe['fields'][] = $taxField;
		}
		$currency = array();
		/** @var array<int, array{curid: string|null, currencylabel: string|null, currencycode: string|null}> $currencyDetails getPriceDetailsForProduct() の結果（使う項目のみ。通貨の行の値） */
		$currencyDetails = getPriceDetailsForProduct('', '', 'available', $elementType);

		foreach ($currencyDetails as $currencyDetail) {
			$currencyId = $currencyDetail['curid'];
			$currency['name'] = "currency$currencyId";
			$currency['label'] = $currencyDetail['currencylabel']." ".$currencyDetail['currencycode'];
			$currency['type'] = array('name' => 'double');
			$currency['nullable'] = '1';
			$currency['editable'] = '1';
			$currency['mandatory'] = '';
			$currency['default'] = '';
			$describe['fields'][] = $currency;
		}
		return $describe;
	}

	/**
	 * @param array<string, mixed> $element
	 * @return array<string, mixed>
	 */
	protected function sanitizeTaxes($element) {
		$taxes = getAllTaxes('available');

		foreach ($taxes as $taxInfo) {
			$taxName = $taxInfo['taxname'];
			unset($_REQUEST[$taxName.'_check']);
			unset($_REQUEST[$taxName]);

			// null の税名は array_key_exists() と同じく空文字として扱う
			if (array_key_exists((string)$taxName, $element) && $element[$taxName] !== '') {
				$_REQUEST[$taxName.'_check'] = 1;
				$_REQUEST[$taxName] = $element[$taxName];
			}
		}
		return $element;
	}

	/**
	 * @param array<string, mixed> $element
	 * @param string|bool $mode
	 * @return array<string, mixed>
	 */
	protected function sanitizeCurrency($element, $mode = false) {
		$currencies = getAllCurrencies('available');
		$activeCurrencies = array();
		foreach ($currencies as $currencyInfo) {
			$curId = $currencyInfo['curid'];
			$activeCurrencies[] = $curId;
			$currencyName = "currency$curId";
			unset($_REQUEST[$currencyName]);
			unset($_REQUEST["cur_$curId"."_check"]);
			$currencyValue = $element[$currencyName] ?? null;
			if (is_numeric($currencyValue)) {
				$_REQUEST["cur_$curId"."_check"] = 1;
				$_REQUEST["curname$curId"] = CurrencyField::convertToUserFormat($currencyValue, null, true);
			}
		}
		unset($_REQUEST['base_currency']);

		if (!empty($element['currency_id'])) {
			$currencyIdValue = $element['currency_id'];
			if (!is_scalar($currencyIdValue)) {
				// 文字列にできない値は explode() と同じく TypeError にする
				throw new TypeError('explode(): Argument #2 ($string) must be of type string');
			}
			// インポートからは数値の ID が来るため、explode() と同じく文字列にする
			$ids = vtws_getIdComponents((string)$currencyIdValue);
			//Import will be sending currency id not in webservice format .	
			//So we are taking 0th index as value
			if (php7_count($ids) == 1) {
				$curId = $ids[0];
			} else {
				$curId = $ids[1];
			}
			if ($curId && is_numeric($curId) && in_array($curId, $activeCurrencies)) {
				$_REQUEST['base_currency'] = "curname$curId";
				$_REQUEST["cur_$curId"."_check"] = 1;
				$_REQUEST["curname$curId"] = CurrencyField::convertToUserFormat(self::toCurrencyValue($element['unit_price']), null, true);
			} else {
				throw new WebServiceException(WebServiceErrorCode::$INACTIVECURRENCY, "Provided Curreny is Inactive");
			}
		} else if ($mode == 'Create') {
			$curidArray = Vtiger_Util_Helper::getBaseCurrency();
			$curid = $curidArray['id'];
			$_REQUEST['base_currency'] = "curname$curid";
			$_REQUEST["cur_$curid"."_check"] = 1;
			$_REQUEST["curname$curid"] = CurrencyField::convertToUserFormat(self::toCurrencyValue($element['unit_price']), null, true);
		}
		$_REQUEST['unit_price'] = $element['unit_price'];
		return $element;
	}

	/**
	 * @param string $wsId
	 * @param string|null $entityName レコードが見つからないときは null
	 * @return array<string, mixed>
	 */
	Public function retrieveTaxesAndCurrency($wsId, $entityName) {
		$db = PearDatabase::getInstance();
		$newElement = array();
		if (!self::$currencyWsId) {
			$currencyObject = VtigerWebserviceObject::fromName($db, "Currency");
			self::$currencyWsId = $currencyObject->getEntityId();
		}
		$ids = vtws_getIdComponents($wsId);
		$productId = $ids[1];

		$taxDetails = getTaxDetailsForProduct($productId);
		if ($taxDetails) {
			foreach ($taxDetails as $tax) {
				$taxName = $tax['taxname'];
				$taxPercent = $tax['percentage'];
				$newElement[$taxName] = $taxPercent;
			}
		}

		/** @var array<int, array{curid: string|null, curvalue: string|int|float|null, is_basecurrency: bool}> $priceDetails getPriceDetailsForProduct() の結果（使う項目のみ。商品 ID があるときは通貨ごとにすべての項目がある） */
		$priceDetails = getPriceDetailsForProduct($productId, '', '', $entityName);
		foreach ($priceDetails as $priceDetail) {
			$currencyId = $priceDetail['curid'];
			$newElement["currency$currencyId"] = CurrencyField::convertToDBFormat($priceDetail['curvalue']);
			if ($priceDetail['is_basecurrency']) {
				$newElement['currency_id'] = vtws_getId(self::$currencyWsId, $currencyId);
			}
		}

		return $newElement;
	}

}
