<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Inventory_GetTaxes_Action extends Vtiger_Action_Controller {

	/**
	 * @return array<int, array<string, mixed>>
	 */
	public function requiresPermission(\Vtiger_Request $request) {
		$permissions = parent::requiresPermission($request);
		$permissions[] = array('module_parameter' => 'sourceModule', 'action' => 'DetailView');
		return $permissions;
	}

	/**
	 * 税ラベルを表示用に翻訳する。
	 *
	 * vtiger_inventorytaxinfo.taxlabel には翻訳キー ('LBL_CONSUMPTION_TAX') が
	 * 格納されるため (setup/scripts/17_Update_Inventory.php)、品目の税モーダルへ
	 * 渡す前に現在の言語へ変換する。管理画面から追加した任意の税名は翻訳キーを
	 * 持たないためそのまま返る。
	 *
	 * @param array<int|string, array<int|string, mixed>> $taxes       Products_Record_Model::getTaxes() 由来の税情報
	 * @param string $moduleName 翻訳を引くモジュール名
	 * @return array<int|string, array<int|string, mixed>> taxlabel を翻訳した税情報 (他の属性は変更しない)
	 */
	public static function translateTaxLabels(array $taxes, string $moduleName) {
		foreach ($taxes as $key => $taxInfo) {
			if (!empty($taxInfo['taxlabel'])) {
				$taxes[$key]['taxlabel'] = Vtiger_Language_Handler::getTranslatedString($taxInfo['taxlabel'], $moduleName);
			}
		}
		return $taxes;
	}

	/**
	 * @return void
	 */
	function process(Vtiger_Request $request) {
		$decimalPlace = getCurrencyDecimalPlaces();
		$currencyId = $request->get('currency_id');
		$currencies = Inventory_Module_Model::getAllCurrencies();
		$conversionRate = $conversionRateForPurchaseCost = 1;

		$idList = $request->get('idlist');
		if (!$idList) {
			$recordId = $request->get('record');
			$idList = array($recordId);
		}
		// 税ラベルの翻訳は表示元モジュール (見積・受注など) の言語で引く
		$sourceModule = $request->get('sourceModule') ? $request->get('sourceModule') : $request->getModule();

		$response = new Vtiger_Response();
		$namesList = $purchaseCostsList = $taxesList = $listPricesList = $listPriceValuesList = $reducedtaxrateList = array();
		$descriptionsList = $quantitiesList = $imageSourcesList = $productIdsList = $baseCurrencyIdsList = array();

		foreach($idList as $id) {
			/** @var Products_Record_Model $recordModel */
			$recordModel = Vtiger_Record_Model::getInstanceById($id);
			$taxes = $recordModel->getTaxes();
			foreach ($taxes as $key => $taxInfo) {
				$taxInfo['compoundOn'] = json_encode($taxInfo['compoundOn']);
				$taxes[$key] = $taxInfo;
			}

			$taxesList[$id]				= self::translateTaxLabels($taxes, $sourceModule);
			$namesList[$id]				= decode_html($recordModel->getName());
			$quantitiesList[$id]		= $recordModel->get('qtyinstock');
			/** @var string $description */
			$description = $recordModel->get('description');
			$descriptionsList[$id]		= decode_html($description);
			$listPriceValuesList[$id]	= $recordModel->getListPriceValues($recordModel->getId());
			$reducedtaxrateList[$id] = $recordModel->get('reducedtaxrate');

			$priceDetails = $recordModel->getPriceDetails();
			foreach ($priceDetails as $currencyDetails) {
				if ($currencyId == $currencyDetails['curid']) {
					$conversionRate = $currencyDetails['conversionrate'];
				}
			}
			/** @var float|int|string|null $unitPrice */
			$unitPrice = $recordModel->get('unit_price');
			$listPricesList[$id] = (float)$unitPrice * (float)$conversionRate;

			foreach ($currencies as $currencyInfo) {
				if ($currencyId == $currencyInfo['curid']) {
					$conversionRateForPurchaseCost = $currencyInfo['conversionrate'];
					break;
				}
			}
			/** @var float|int|string|null $purchaseCost */
			$purchaseCost = $recordModel->get('purchase_cost');
			$purchaseCostsList[$id] = round((float)$purchaseCost * (float)$conversionRateForPurchaseCost, $decimalPlace);
			$baseCurrencyIdsList[$id] = getProductBaseCurrency($id, $recordModel->getModuleName());

			if ($recordModel->getModuleName() == 'Products') {
				$productIdsList[] = $id;
			}
		}

		if ($productIdsList) {
			$imageDetailsList = Products_Record_Model::getProductsImageDetails($productIdsList);
			foreach ($imageDetailsList as $productId => $imageDetails) {
				$imageSourcesList[$productId] = $imageDetails[0]['path'].'_'.$imageDetails[0]['orgname'];
			}
		}

		$info = null;
		foreach($idList as $id) {
			$recordModel = Vtiger_Record_Model::getInstanceById($id);
			$resultData = array(
								'id'					=> $id,
								'name'					=> $namesList[$id],
								'taxes'					=> $taxesList[$id],
								'listprice'				=> $listPricesList[$id],
								'listpricevalues'		=> $listPriceValuesList[$id],
								'purchaseCost'			=> $purchaseCostsList[$id],
								'description'			=> $descriptionsList[$id],
								'baseCurrencyId'		=> $baseCurrencyIdsList[$id],
								'quantityInStock'		=> $quantitiesList[$id],
								'imageSource'			=> $imageSourcesList[$id],
					);
			if($recordModel->getModuleName() == 'Products'){
				$resultData['usageunit'] = vtranslate($recordModel->get('usageunit'), $recordModel->getModuleName());
			}else if($recordModel->getModuleName() == 'Services'){
				$resultData['usageunit'] = vtranslate($recordModel->get('service_usageunit'), $recordModel->getModuleName());
			}
			if($recordModel->getModuleName() == 'Products'){
				$resultData['reducedtaxrate'] = vtranslate($recordModel->get('reducedtaxrate'), $recordModel->getModuleName());
			}else if($recordModel->getModuleName() == 'Services'){
				$resultData['reducedtaxrate'] = vtranslate($recordModel->get('service_reducedtaxrate'), $recordModel->getModuleName());
			}

			$info[] = array($id => $resultData);
		}
		$response->setResult($info);
		$response->emit();
	}
}
