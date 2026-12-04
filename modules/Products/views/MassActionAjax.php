<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class Products_MassActionAjax_View extends Vtiger_MassActionAjax_View {

	/**
	 * @return void
	 */
	public function initMassEditViewContents(Vtiger_Request $request) {
		parent::initMassEditViewContents($request);

		$viewer = $this->getViewer($request);
		$moduleName = $request->getModule();
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);

		$fieldInfo = array();
		$fieldList = $moduleModel->getFields();
		foreach ($fieldList as $fieldName => $fieldModel) {
			$fieldInfo[$fieldName] = $fieldModel->getFieldInfo();
		}

		$additionalFieldsList = $moduleModel->getAdditionalImportFields();
		foreach ($additionalFieldsList as $fieldName => $fieldModel) {
			$fieldInfo[$fieldName] = $fieldModel->getFieldInfo();
		}

		/** @var Products_Record_Model $recordModel */
		$recordModel = Vtiger_Record_Model::getCleanInstance($moduleName);
		$taxDetails = $recordModel->getTaxClassDetails();
		foreach ($taxDetails as $taxkey => $taxInfo) {
			$taxInfo['percentage'] = 0;
			$taxRegions = $taxInfo['regions'];
			// regions が配列でないときは、以前も foreach で読み飛ばしていた
			if (is_array($taxRegions)) {
				foreach ($taxRegions as $regionKey => $regionInfo) {
					if (!is_array($regionInfo)) {
						// 地域ごとの税率は配列。null は以前も書き込みで配列になり、文字列などは以前も Error で止まっていた
						if ($regionInfo !== null && $regionInfo !== false) {
							throw new Error('Cannot use a scalar value as an array');
						}
						$regionInfo = array();
					}
					$regionInfo['value'] = 0;
					$taxRegions[$regionKey] = $regionInfo;
				}
				$taxInfo['regions'] = $taxRegions;
			}
			$taxDetails[$taxkey] = $taxInfo;
		}

		$viewer->assign('TAXCLASS_DETAILS', $taxDetails);
		$viewer->assign('MASS_EDIT_FIELD_DETAILS', $fieldInfo);
	}
}
