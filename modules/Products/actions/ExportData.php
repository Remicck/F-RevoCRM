<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class Products_ExportData_Action extends Vtiger_ExportData_Action {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var array<int, string>|null getHeaders() で作った見出し（キャッシュ） */
	public $headers;

	/** @var array<int|string, Inventory_TaxRecord_Model> */
	var $allTaxes = array();
	/** @var array<int|string, Inventory_TaxRegion_Model> */
	var $allRegions = array();
	/** @var list<string> 税（地域別を含む）の見出し */
	var $taxHeaders = array();

	/**
	 * @return array<int|string, Inventory_TaxRecord_Model>
	 */
	public function getAllTaxes() {
		if (!$this->allTaxes) {
			$this->allTaxes = Inventory_TaxRecord_Model::getProductTaxes();
		}
		return $this->allTaxes;
	}

	/**
	 * @return array<int|string, Inventory_TaxRegion_Model>
	 */
	public function getAllRegions() {
		if (!$this->allRegions) {
			$this->allRegions = Inventory_TaxRegion_Model::getAllTaxRegions();
		}
		return $this->allRegions;
	}

	/**
	 * @param string|null $format
	 * @return array<int, string>
	 */
	public function getHeaders($format=null) {
		if (!$this->headers) {
			$translatedHeaders = parent::getHeaders($format);
			$taxModels = $this->getAllTaxes();
			foreach ($taxModels as $taxId => $taxModel) {
				$taxName = $taxModel->getName();
				$decodedTaxName = decode_html($taxName);
				$translatedHeaders[] = $decodedTaxName;
				$this->taxHeaders[] = $decodedTaxName;

				$regions = $taxModel->getRegionTaxes();
				foreach ($regions as $regionsTaxInfo) {
					$allRegions = $this->getAllRegions();
					foreach (array_fill_keys($regionsTaxInfo['list'], $regionsTaxInfo['value']) as $regionId => $taxPercentage) {
						if (isset($allRegions[$regionId])) {
							$taxRegionName = $taxName . '-' . $allRegions[$regionId]->getName();
							$taxRegionName = decode_html($taxRegionName);
							$translatedHeaders[] = $taxRegionName;
							$this->taxHeaders[] = $taxRegionName;
						}
					}
				}
			}
			$this->headers = $translatedHeaders;
		}
		return $this->headers;
	}

	/**
	 * @param string|null $format
	 * @param array<string, mixed> $arr エクスポートする 1 行（列名 => 値）
	 * @return array<string, mixed>
	 */
	public function sanitizeValues($arr, $format) {
		/** @var string $recordId エクスポートの行のレコード ID（vtiger_crmentity.crmid） */
		$recordId = $arr['crmid'];
		$arr = parent::sanitizeValues($arr, $format);

		$headers = $this->getHeaders($format);
		$taxModels = $this->getAllTaxes();
		$taxValues = array();

		foreach ($taxModels as $taxId => $taxModel) {
			$taxName = $taxModel->getName();
			/** @var string $taxDbName 税の名前（vtiger_inventorytaxinfo.taxname） */
			$taxDbName = $taxModel->get('taxname');
			$taxPercentageInfo = getProductTaxPercentage($taxDbName, $recordId);
			$taxValues[$taxName] = $taxPercentageInfo['percentage'];

			if ($taxPercentageInfo['regions']) {
				foreach ($taxPercentageInfo['regions'] as $regionsTaxInfo) {
					$allRegions = $this->getAllRegions();
					foreach (array_fill_keys($regionsTaxInfo['list'], $regionsTaxInfo['value']) as $regionId => $taxPercentage) {
						if (isset($allRegions[$regionId])) {
							$regionTaxName = $taxName . '-' . $allRegions[$regionId]->getName();
							$taxValues[$regionTaxName] = $taxPercentage;
						}
					}
				}
			}
		}

		foreach ($this->taxHeaders as $fieldName) {
			$arr[$fieldName] = $taxValues[$fieldName];
		}

		return $arr;
	}

}
