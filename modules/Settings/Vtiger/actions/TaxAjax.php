<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ********************************************************************************** */

class Settings_Vtiger_TaxAjax_Action extends Settings_Vtiger_Basic_Action {

	function __construct() {
		parent::__construct();
		$this->exposeMethod('checkDuplicateTaxName');
		$this->exposeMethod('checkDuplicateInventoryCharge');
		$this->exposeMethod('checkDuplicateTaxRegion');
		$this->exposeMethod('saveTax');
		$this->exposeMethod('updateTaxStatus');
		$this->exposeMethod('saveTaxRegion');
		$this->exposeMethod('deleteTaxRegion');
		$this->exposeMethod('saveCharge');
		$this->exposeMethod('deleteCharge');
	}

	/**
	 * @return void
	 */
	public function process(Vtiger_Request $request) {
		$mode = $request->getMode();
		if (!empty($mode)) {
			echo $this->invokeExposedMethod($mode, $request);
			return;
		}
		$this->saveTax($request);
	}

	/**
	 * @return void
	 */
	public function saveTax(Vtiger_Request $request) {
		$taxId = $request->get('taxid');
		$type = $request->get('type');
		if (empty($taxId)) {
			$taxRecordModel = new Inventory_TaxRecord_Model();
		} else {
			$taxRecordModel = Inventory_TaxRecord_Model::getInstanceById($taxId, $type);
		}

		$fields = array('taxlabel'=> '', 'percentage' => 0, 'deleted' => 0, 'method' => '', 'compoundon' => array(), 'regions' => array(), 'taxType' => '');
		foreach($fields as $fieldName => $defaultValue) {

			if($request->has($fieldName)) {
				$fieldValue = $request->get($fieldName);
				if ($fieldName == 'compoundon' && !is_array($fieldValue)) {
					$fieldValue = array($fieldValue);
				}

				if ($fieldName == 'regions') {
					foreach ($fieldValue as $key => $regionsInfo) {
						if (!is_array($regionsInfo['list'])) {
							$regionsInfo['list'] = array($regionsInfo['list']);
						}
						$fieldValue[$key] = $regionsInfo;
					}
				}

			} else {
				$fieldValue = $defaultValue;
			}
			$taxRecordModel->set($fieldName, $fieldValue);

		}
		$taxRecordModel->setType($type);
		$taxRecordModel->set('type', $taxRecordModel->get('taxType'));

		$taxMethod = $request->get('method');
		if ($taxMethod && in_array($taxMethod, array('Simple', 'Deducted'))) {
			$taxRecordModel->set('compoundon', array());
			if ($taxMethod === 'Deducted') {
				$taxRecordModel->set('regions', array());
				$taxRecordModel->set('type', 'Fixed');
			}
		}

		$taxType = $request->get('taxType');
		if ($taxType && $taxType === 'Fixed') {
			$taxRecordModel->set('regions', array());
		} else {
			if($request->has('defaultPercentage')) {
				$taxRecordModel->set('percentage', $request->get('defaultPercentage'));
			}
		}

		/** @var string $taxLabel 画面で入力した税の名前 */
		$taxLabel = $taxRecordModel->get('taxlabel');
		$taxRecordModel->set('taxlabel', html_entity_decode($taxLabel));
		$response = new Vtiger_Response();
		try {
			$currentUser = Users_Record_Model::getCurrentUserModel();
			$taxId = $taxRecordModel->save();

			// 採番に失敗した（false）ときは、該当なしの '' で引く（どちらも行が無く、空のモデルになる）
			$recordModel = Inventory_TaxRecord_Model::getInstanceById($taxId === false ? '' : $taxId, $type);
			$response->setResult(array_merge($recordModel->getData(), array('taxlabel'=> decode_html($recordModel->getName())), array('_editurl' => $recordModel->getEditTaxUrl(), 'type' => $recordModel->getType(), 'row_type' => $currentUser->get('rowheight'))));

		} catch (Exception $e) {
			$response->setError($e->getCode(), $e->getMessage());
		}
		$response->emit();
	}

	/**
	 * @return void
	 */
	public function updateTaxStatus(Vtiger_Request $request) {
		$taxId = $request->get('taxid');
		$type = $request->get('type');

		$taxRecordModel = Inventory_TaxRecord_Model::getInstanceById($taxId, $type);
		$taxRecordModel->set('deleted', $request->get('deleted'));
		$response = new Vtiger_Response();
		try {
			$currentUser = Users_Record_Model::getCurrentUserModel();
			$taxId = $taxRecordModel->updateTaxStatus();

			// ID が無い（null）ときは、該当なしの '' で引く（どちらも行が無く、空のモデルになる）
			$recordModel = Inventory_TaxRecord_Model::getInstanceById($taxId ?? '', $type);
			$response->setResult(array_merge($recordModel->getData(), array('_editurl' => $recordModel->getEditTaxUrl(), 'type' => $recordModel->getType(), 'row_type' => $currentUser->get('rowheight'))));
		} catch (Exception $e) {
			$response->setError($e->getCode(), $e->getMessage());
		}
		$response->emit();
	}

	/**
	 * @return void
	 */
	public function saveTaxRegion(Vtiger_Request $request) {
		$taxRegionId = $request->get('taxRegionId');
		$taxRegionModel = Inventory_TaxRegion_Model::getRegionModel($taxRegionId);
		if ($taxRegionModel === null) {
			// 見つからないときは、以前も下のメソッド呼び出しの Error で止まっていた
			throw new Error('Call to a member function set() on null');
		}
		$taxRegionModel->set('name', html_entity_decode($request->get('name')));

		$response = new Vtiger_Response();
		try {
			$currentUser = Users_Record_Model::getCurrentUserModel();
			$taxRegionId = $taxRegionModel->save();

			// getRegionModel() は null と false を同じく扱う（新しい空のモデルを返す）
			$taxRegionModel = Inventory_TaxRegion_Model::getRegionModel($taxRegionId ?? false);
			if ($taxRegionModel === null) {
				// 見つからないときは、以前も下のメソッド呼び出しの Error で止まっていた
				throw new Error('Call to a member function getName() on null');
			}
			$response->setResult(array_merge(array('regionid' => $taxRegionId, 'name' => decode_html($taxRegionModel->getName())),
					array('_editurl' => $taxRegionModel->getEditRegionUrl(), '_deleteurl' => $taxRegionModel->getDeleteRegionUrl(), 'row_type' => $currentUser->get('rowheight'))));

		} catch (Exception $e) {
			$response->setError($e->getCode(), $e->getMessage());
		}
		$response->emit();
	}

	/**
	 * @return void
	 */
	public function deleteTaxRegion(Vtiger_Request $request) {
		$taxRegionId = $request->get('taxRegionId');
		$response = new Vtiger_Response();
		if ($taxRegionId) {
			try {
				Inventory_TaxRegion_Model::deleteRegions(array($taxRegionId));
				$response->setResult(array());
			} catch (Exception $e) {
				$response->setError($e->getCode(), $e->getMessage());
			}
		} else {
			// 元は引数なしで呼んでいて、PHP 8 では ArgumentCountError になっていた
			$response->setError('taxRegionId is required');
		}
		$response->emit();
	}

	/**
	 * @return void
	 */
	public function saveCharge(Vtiger_Request $request) {
		$qualifiedModuleName = $request->getModule(false);
		$chargeId = $request->get('chargeid');
		if (empty($chargeId)) {
			$chargeModel = new Inventory_Charges_Model();
		} else {
			$chargeModel = Inventory_Charges_Model::getChargeModel($chargeId);
			if ($chargeModel === null) {
				// 見つからないときは、以前も下のメソッド呼び出しの Error で止まっていた
				throw new Error('Call to a member function set() on null');
			}
		}

		$fields = array('name'=> '', 'format' => '', 'type' => 'Fixed', 'value' => '', 'istaxable'=> 1, 'regions' => array(), 'taxes' => array());
		foreach($fields as $fieldName => $defaultValue) {

			if($request->has($fieldName)) {
				$fieldValue = $request->get($fieldName);

				if ($fieldName == 'taxes' && !is_array($fieldValue)) {
					$fieldValue = array($fieldValue);
				}

				if ($fieldName == 'regions') {
					foreach ($fieldValue as $key => $regionsInfo) {
						if (!is_array($regionsInfo['list'])) {
							$regionsInfo['list'] = array($regionsInfo['list']);
						}
						$fieldValue[$key] = $regionsInfo;
					}
				}

			} else if($chargeId) {
				$fieldValue = $chargeModel->get($fieldName);
				if (in_array($fieldName, array('compoundon', 'regions'))) {
					/** @var string $jsonValue compoundon・regions は JSON 文字列で保存している */
					$jsonValue = $fieldValue;
					$fieldValue = Zend_Json::decode(html_entity_decode($jsonValue));
				}
			} else {
				$fieldValue = $defaultValue;
			}
			$chargeModel->set($fieldName, $fieldValue);

		}

		$type = $request->get('type');
		if ($type && $type === 'Fixed') {
			$chargeModel->set('regions', array());
		} else {
			$chargeModel->set('value', $request->get('defaultValue'));
		}

		$isTaxable = $request->get('istaxable');
		if (!$isTaxable) {
			$chargeModel->set('taxes', array());
		}

		/** @var string $chargeName 画面で入力した名前 */
		$chargeName = $chargeModel->get('name');
		$chargeModel->set('name', html_entity_decode($chargeName));
		$response = new Vtiger_Response();
		try {
			$currentUser = Users_Record_Model::getCurrentUserModel();
			$chargeId = $chargeModel->save();

			// getChargeModel() は null と false を同じく扱う（新しい空のモデルを返す）
			$recordModel = Inventory_Charges_Model::getChargeModel($chargeId ?? false);
			if ($recordModel === null) {
				// 見つからないときは、以前も下のメソッド呼び出しの Error で止まっていた
				throw new Error('Call to a member function getData() on null');
			}
			$recordData = $recordModel->getData();

			$selectedTaxes = '';
			foreach ($recordModel->getSelectedTaxes() as $taxId => $taxModel) {
				$selectedTaxes .= decode_html($taxModel->getName()).', ';
			}
			$recordData['selectedTaxes']= trim($selectedTaxes, ', ');
			$recordData['name']			= decode_html($recordModel->getName());
			$recordData['value']		= $recordModel->getDisplayValue();
			$recordData['isTaxable']	= $recordModel->isTaxable() ? vtranslate('LBL_YES', $qualifiedModuleName) : vtranslate('LBL_NO', $qualifiedModuleName);
			$recordData['_editurl']		= $recordModel->getEditChargeUrl();
			$recordData['_deleteurl']	= $recordModel->getDeleteChargeUrl();
			$recordData['row_type']		= $currentUser->get('rowheight');
			$response->setResult($recordData);

		} catch (Exception $e) {
			$response->setError($e->getCode(), $e->getMessage());
		}
		$response->emit();
	}

	/**
	 * @return void
	 */
	public function deleteCharge(Vtiger_Request $request) {
		$chargeId = $request->get('chargeId');
		$response = new Vtiger_Response();
		if ($chargeId) {
			try {
				Inventory_Charges_Model::deleteCharges(array($chargeId));
				$response->setResult(array());
			} catch (Exception $e) {
				$response->setError($e->getCode(), $e->getMessage());
			}
		} else {
			// 元は引数なしで呼んでいて、PHP 8 では ArgumentCountError になっていた
			$response->setError('chargeId is required');
		}
		$response->emit();
	}

	/**
	 * @return void
	 */
	public function checkDuplicateTaxName(Vtiger_Request $request) {
		$exists = Inventory_TaxRecord_Model::checkDuplicate(trim($request->get('taxlabel')), $request->get('taxid'), $request->get('type'));
		if (!$exists) {
			$result = array('success' => false);
		} else {
			$result = array('success' => true, 'message' => vtranslate('LBL_TAX_NAME_EXIST', $request->getModule(false)));
		}

		$response = new Vtiger_Response();
		$response->setResult($result);
		$response->emit();
	}

	/**
	 * @return void
	 */
	public function checkDuplicateInventoryCharge(Vtiger_Request $request) {
		$exists = Inventory_Charges_Model::checkDuplicateInventoryCharge(trim($request->get('name')), $request->get('chargeid'));
		if (!$exists) {
			$result = array('success' => false);
		} else {
			$result = array('success' => true, 'message' => vtranslate('LBL_CHARGE_NAME_EXIST', $request->getModule(false)));
		}

		$response = new Vtiger_Response();
		$response->setResult($result);
		$response->emit();
	}

	/**
	 * @return void
	 */
	public function checkDuplicateTaxRegion(Vtiger_Request $request) {
		$exists = Inventory_TaxRegion_Model::checkDuplicateTaxRegion(trim($request->get('taxRegionName')), $request->get('taxRegionId'));
		if (!$exists) {
			$result = array('success' => false);
		} else {
			$result = array('success' => true, 'message' => vtranslate('LBL_TAX_REGION_EXIST', $request->getModule(false)));
		}

		$response = new Vtiger_Response();
		$response->setResult($result);
		$response->emit();
	}

}