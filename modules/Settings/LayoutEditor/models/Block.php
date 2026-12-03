<?php

/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class Settings_LayoutEditor_Block_Model extends Vtiger_Block_Model {

    /**
     * @return bool
     */
    public function isActionsAllowed() {
        if(strtolower($this->module->name) == 'events' && $this->get('label') == 'LBL_INVITE_USER_BLOCK') {
			return false;
		}
		return true;
	}

    /**
	 * Function to check whether adding custom field is allowed or not
	 * @return bool true/false
	 */
	public function isAddCustomFieldEnabled() {
        $actionNotSupportedModules = array_merge(getInventoryModules(), array('Calendar', 'Events', 'Faq', 'HelpDesk'));
		$blocksEliminatedArray = array(	'Calendar'		=> array('LBL_TASK_INFORMATION', 'LBL_DESCRIPTION_INFORMATION'),
										'HelpDesk'		=> array('LBL_TICKET_RESOLUTION', 'LBL_COMMENTS'),
										'Faq'			=> array('LBL_COMMENT_INFORMATION'),
										'Invoice'		=> array('LBL_ITEM_DETAILS'),
										'Quotes'		=> array('LBL_ITEM_DETAILS'),
										'SalesOrder'	=> array('LBL_ITEM_DETAILS'),
										'PurchaseOrder'	=> array('LBL_ITEM_DETAILS'),
										'Events'		=> array('LBL_INVITE_USER_BLOCK'));
        if(in_array($this->module->name, $actionNotSupportedModules)) {
			if(!empty($blocksEliminatedArray[$this->module->name])) {
				if(in_array($this->get('label'), $blocksEliminatedArray[$this->module->name])) {
					return false;
				}
			} else {
				return false;
			}
		}
        return true;
    }

    /**
     * @param list<array{fieldid: int|string, sequence: int|string, block: int|string}> $blockFieldSequence 画面から送られた項目の並び
     * @param Vtiger_Module_Model|false $moduleModel
     * @return void
     */
    public static function updateFieldSequenceNumber($blockFieldSequence, $moduleModel = false) {
        $fieldIdList = array();
        $db = PearDatabase::getInstance();

        $query = 'UPDATE vtiger_field SET ';
        $query .=' sequence= CASE ';
        foreach($blockFieldSequence as $newFieldSequence ) {
			$fieldId = $newFieldSequence['fieldid'];
			$sequence = $newFieldSequence['sequence'];
			$block = $newFieldSequence['block'];
            $fieldIdList[] = $fieldId;

			$query .= ' WHEN fieldid='.$fieldId.' THEN '.$sequence;
        }

		$query .=' END, block=CASE ';

		foreach($blockFieldSequence as $newFieldSequence ) {
			$fieldId = $newFieldSequence['fieldid'];
			$sequence = $newFieldSequence['sequence'];
			$block = $newFieldSequence['block'];
			$query .= ' WHEN fieldid='.$fieldId.' THEN '.$block;
		}
		$query .=' END ';

        $query .= ' WHERE fieldid IN ('.generateQuestionMarks($fieldIdList).')';
        
        $db->pquery($query, array($fieldIdList));
        
        // Clearing cache
        Vtiger_Cache::flushModuleandBlockFieldsCache($moduleModel);
    }

    /**
     * @param int|string $value ブロック ID またはブロックのラベル
     * @param Vtiger_Module|false $moduleInstance ラベルで探すときのモジュール
     * @return Settings_LayoutEditor_Block_Model
     */
    public static function getInstance($value, $moduleInstance = false) {
		$blockInstance = parent::getInstance($value, $moduleInstance);
		$blockModel = self::getInstanceFromBlockObject($blockInstance);
		return $blockModel;
	}

	/**
	 * Function to retrieve block instance from Vtiger_Block object
	 * @param Vtiger_Block $blockObject - vtlib block object
	 * @return Settings_LayoutEditor_Block_Model
	 */
	public static function getInstanceFromBlockObject(Vtiger_Block $blockObject) {
		$objectProperties = get_object_vars($blockObject);
		$blockModel = new self();
		foreach($objectProperties as $properName=>$propertyValue) {
			$blockModel->$properName = $propertyValue;
		}
		return $blockModel;
	}

    /**
	 * Function to retrieve block instances for a module
	 * @param mixed $moduleModel - module instance
	 * @return list<Settings_LayoutEditor_Block_Model> - list of Vtiger_Block_Model
	 */
	public static function getAllForModule($moduleModel) {
		$blockObjects = parent::getAllForModule($moduleModel);
		$blockModelList = array();

		if($blockObjects) {
			foreach($blockObjects as $blockObject) {
				$blockModelList[] = self::getInstanceFromBlockObject($blockObject);
			}
		}
		return $blockModelList;
	}

	/**
	 * @return array<string, Settings_LayoutEditor_Field_Model>
	 */
	public function getLayoutBlockActiveFields() {
		$fields = $this->getFields();
		$activeFields = array();
		foreach($fields as $fieldName => $fieldModel) {
			if ($fieldModel->get('displaytype') != 3 && $fieldModel->getDisplayType() != 6 && $fieldModel->isActiveField() && ($fieldModel->get('uitype') != '83'
					|| ($fieldModel->get('uitype') == '83' && $fieldName == 'taxclass' && in_array($this->module->name, array('Products', 'Services'))))) {
				$activeFields[$fieldName] = $fieldModel;
			}
		}
		return $activeFields;
	}

	/**
	 * @return int
	 */
	public function getCustomFieldsCount() {
		$customFieldsCount = 0;
		$blockFields = $this->getFields();
		foreach ($blockFields as $fieldName => $fieldModel) {
			if ($fieldModel->isCustomField()) {
				$customFieldsCount++;
			}
		}
		return $customFieldsCount;
	}

	/**
	 * @return array<string, Settings_LayoutEditor_Field_Model>
	 */
	public function getFields() {
		if (!$this->fields) {
			$blockFields = parent::getFields();
			$this->fields = array();

			foreach ($blockFields as $fieldName => $fieldModel) {
				$fieldModel = Settings_LayoutEditor_Field_Model::getInstanceFromFieldObject($fieldModel);
				$this->fields[$fieldName] = $fieldModel;
			}
		}
		return $this->fields;
	}
}
