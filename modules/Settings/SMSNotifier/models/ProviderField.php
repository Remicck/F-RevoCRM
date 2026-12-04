<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Settings_SMSNotifier_ProviderField_Model extends Settings_SMSNotifier_Field_Model {
	
	/**
	 * Function to get all provider field models
	 * @return array<string, array<string, Settings_SMSNotifier_Field_Model>> field models list 
	 */
	public static function getAll() {
		$providers = SMSNotifier_Provider_Model::getAll();
		$providersFieldModelsList = array();
		foreach($providers as $provider){
			if ($provider === false) {
				throw new Error('Invalid SMS provider file name.');
			}
			$fieldsInfo = self::getInstanceByProvider($provider);
			$fieldModelsList = array();
			foreach ($fieldsInfo as $fieldRow) {
				$fieldModelsList[$fieldRow['name']] = self::getInstanceByRow($fieldRow);
			}
			$providersFieldModelsList[$provider->getName()] = $fieldModelsList;
		}
		return $providersFieldModelsList;
	}
	
	/**
	 * Function to get all provider field models
	 * @param SMSNotifier_ISMSProvider_Model $provider provider instance
	 * @return list<array{name: string, label: string, type: string, picklistvalues?: array<int|string, string>, value?: string, helpText?: string}> field Info 
	 */
	public static function getInstanceByProvider($provider) {
		$fieldsInfo = $provider->getRequiredParams();
		// 項目名だけの一覧は項目定義の形にそろえ、項目定義の一覧はそのまま返す（プロバイダごとにどちらか一方の形で返す）
		$newFieldInfo = array();
		foreach($fieldsInfo as $fieldInfo) {
			if (is_array($fieldInfo)) {
				$newFieldInfo[] = $fieldInfo;
			} else {
				array_push($newFieldInfo,array('name' => $fieldInfo, 'label' => ucfirst($fieldInfo), 'type' => 'text'));
			}
		}
		return $newFieldInfo;
	}

	/**
	 * Function returns all the field instance for a provider
	 * @param SMSNotifier_ISMSProvider_Model $provider
	 * @return array<string, Settings_SMSNotifier_Field_Model> of Objects>
	 */
	public static function getFieldInstanceByProvider($provider) {
		$fieldsInfo = self::getInstanceByProvider($provider);
		$fieldModelsList = array();
		foreach ($fieldsInfo as $fieldRow) {
			$fieldModelsList[$fieldRow['name']] = self::getInstanceByRow($fieldRow);
		}
		return $fieldModelsList;
	}
	
	/**
	 * @param string $providerName
	 * @return string
	 */
	public static function getEditFieldTemplateName($providerName) {
		$providerInstance = SMSNotifier_Provider_Model::getInstance($providerName);
		if ($providerInstance === false) {
			throw new TypeError('method_exists(): Argument #1 ($object_or_class) must be of type object|string, bool given');
		}
		if(method_exists($providerInstance,'getProviderEditFieldTemplateName')) {
			return $providerInstance->getProviderEditFieldTemplateName();
		} else{
			return 'ProviderEditFields.tpl';
		}
	}
}