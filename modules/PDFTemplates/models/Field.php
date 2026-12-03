<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class PDFTemplates_Field_Model extends Vtiger_Field_Model {

	/** @var array<int|string, list<PDFTemplates_Field_Model>>|false ブロック ID => 項目（未作成のときは false） */
	public static $allFields = false;

	/**
	 * @return bool
	 */
	public function isViewable(){
		return true;
	}

	/**
	 * @param Vtiger_Module_Model $moduleModel
	 * @return array<int|string, list<PDFTemplates_Field_Model>> ブロック ID => 項目
	 */
	public static function getAllForModule($moduleModel){
		if(empty(self::$allFields)) {
			$fieldsList = array();
			$firstBlockFields = array('templatename'=>'LBL_TEMPLATE_NAME','description'=>'LBL_DESCRIPTION');
			$secondBlockFields = array('subject'=>'LBL_SUBJECT');
			$blocks = $moduleModel->getBlocks();

			foreach ($firstBlockFields as $fieldName=>$fieldLabel) {
				$fieldModel = new PDFTemplates_Field_Model();
				$blockModel = $blocks['SINGLE_PDFTemplates'];
				$fieldModel->set('name',$fieldName)->set('label',$fieldLabel)->set('block',$blockModel);
				/** @var int $blockId PDFTemplates_Module_Model::getBlocks() で 1 からの連番を設定している */
				$blockId = $blockModel->get('id');
				$fieldsList[$blockId][] = $fieldModel;

			}

			foreach($secondBlockFields as $fieldName=>$fieldLabel){
				$fieldModel = new PDFTemplates_Field_Model();
				$blockModel = $blocks['LBL_PDF_TEMPLATE'];
				$fieldModel->set('name',$fieldName)->set('label',$fieldLabel)->set('block',$blockModel);
				/** @var int $blockId PDFTemplates_Module_Model::getBlocks() で 1 からの連番を設定している */
				$blockId = $blockModel->get('id');
				$fieldsList[$blockId][] = $fieldModel;
			}
			self::$allFields = $fieldsList;
		}
		return self::$allFields;
	}

	/**
	 * Function to check if the field is named field of the module
	 * @return bool - True/False
	 */
	public function isNameField() {
		return false;
	}
    
    /**
     * @return mixed Vtiger_Field_Model::getPicklistValues() の戻り値
     */
    public function getEditablePicklistValues() {
    	return $this->getPicklistValues();
    }

}