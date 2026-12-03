<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class EmailTemplates_Block_Model extends Vtiger_Block_Model {

	/**
	 * @return array<string, EmailTemplates_Field_Model> 項目名 => 項目
	 */
	public function getFields() {
		if (empty($this->fields)) {
			$moduleFields = EmailTemplates_Field_Model::getAllForModule($this->module);
			$this->fields = array();
			$fieldsList = $moduleFields[$this->id];
			// if block does not contains any fields 
			// 値はいつも配列なので、配列でないのは項目が無いブロックだけ
			if (!isset($moduleFields[$this->id])) {
				$moduleFields[$this->id] = array();
			}

			foreach ($moduleFields[$this->id] as $field) {
				$this->fields[$field->get('name')] = $field;
			}
		}
		return $this->fields;
	}

}
