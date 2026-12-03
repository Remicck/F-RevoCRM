<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Documents_Text_UIType extends Vtiger_Text_UIType {

	/**
	 * Function to get the Display Value, for the current field type with given DB Insert Value
	 * @param object $value
	 * @param int|string|bool $record
	 * @param Vtiger_Record_Model|false $recordInstance
	 * @param bool $removeTags
	 * @return object
	 */
	public function getDisplayValue($value, $record=false, $recordInstance=false,$removeTags = false) {
		return $value;
	}
    
}