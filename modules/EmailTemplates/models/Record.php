<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class EmailTemplates_Record_Model extends Vtiger_Record_Model {
	
	/**
	 * Function to get the id of the record
	 * @return int|string|null - Record Id
	 */
	public function getId() {
		/** @var int|string|null $templateId */
		$templateId = $this->get('templateid');
		return $templateId;
	}
	
	/**
	 * Function to set the id of the record
	 * @param mixed $value - id value
	 * @return object - current instance
	 */
	public function setId($value) {
		return $this->set('templateid',$value);
	}
	
	/**
	 * Function to delete the email template
	 * @return void
	 */
	public function delete(){
		$this->getModule()->deleteRecord($this);
	}
	
	/**
	 * Function to delete all the email templates
	 * @return void
	 */
	public function deleteAllRecords(){
		/** @var EmailTemplates_Module_Model $moduleModel */
		$moduleModel = $this->getModule();
		$moduleModel->deleteAllRecords();
	}
	
	/**
	 * Function to get template fields
	 * To get the fields from module, which has the email field
	 * @return array<string, list<array{string, string}>> template fields
	 */
	public function getEmailTemplateFields(){
		/** @var EmailTemplates_Module_Model $moduleModel */
		$moduleModel = $this->getModule();
		return $moduleModel->getAllModuleEmailTemplateFields();
	}
	
	/**
	 * Function to get the Email Template Record
	 * @param mixed $record
	 * @return mixed
	 */
	
	public function getTemplateData($record){
		return $this->getModule()->getTemplateData($record);
	}
	
	/**
	 * Function to get the Detail View url for the record
	 * @return string - Record Detail View Url
	 */
	public function getDetailViewUrl() {
		$module = $this->getModule();
		return 'index.php?module='.$this->getModuleName().'&view='.$module->getDetailViewName().'&record='.$this->getId();
	}
    
    /**
     * @return string
     */
    public function getName(){
        /** @var string $subject */
        $subject = $this->get('subject');
        return $subject;
    }
	
	/**
	 * @return bool
	 */
	public function isSystemTemplate() {
		if($this->get('systemtemplate') == '1') {
			return true;
		}
		return false;
    }
	
	/**
	 * Function to get the instance of Custom View module, given custom view id
	 * @param int|string|null $templateId
	 * @param string|null $module
	 * @return EmailTemplates_Record_Model
	 * @throws Exception 見つからないとき
	 */
	public static function getInstanceById($templateId, $module=null) {
		$db = PearDatabase::getInstance();
		$sql = 'SELECT * FROM vtiger_emailtemplates WHERE templateid = ?';
		$params = array($templateId);
		$result = $db->pquery($sql, $params);
		if($db->num_rows($result) > 0) {
			/** @var array<int|string, string|null> $row 行は num_rows の範囲内 */
			$row = $db->query_result_rowdata($result, 0);
			$recordModel = new self();
			$recordModel->setData($row)->setModule('EmailTemplates');
			return $recordModel;
		}
		throw new Exception(vtranslate('LBL_RECORD_DELETE', 'Vtiger'), 1);
	}
    
    /**
     * @param string $moduleName
     * @return array<int|string, EmailTemplates_Record_Model> テンプレート ID => レコード
     */
    public static function getAllForEmailTask($moduleName) {
        $db = PearDatabase::getInstance();
		$sql = 'SELECT templateid, templatename, body, deleted FROM vtiger_emailtemplates WHERE module = ? ORDER BY templateid DESC';
		$params = array($moduleName);
		$result = $db->pquery($sql, $params);
        $numRows = $db->num_rows($result);
        $recordModels = array();
		if($numRows > 0) {
            for($i=0;$i<$numRows;$i++) {
                /** @var array<int|string, string|null> $row 行は num_rows の範囲内 */
                $row = $db->query_result_rowdata($result, $i);
                $recordModel = new self();
                $recordModel->setData($row)->setModule('EmailTemplates');
                $recordModels[$row['templateid']] = $recordModel;
            }
		}
        return $recordModels;
    }
	
	/**
	 * @param string $subject
	 * @return EmailTemplates_Record_Model|null
	 */
	public static function getSystemTemplateBySubject($subject) {
        $db = PearDatabase::getInstance();
		$sql = 'SELECT * FROM vtiger_emailtemplates WHERE subject = ? AND systemtemplate = ?';
		$params = array($subject,1);
		$result = $db->pquery($sql, $params);
        $numRows = $db->num_rows($result);
		if($numRows > 0) {
			/** @var array<int|string, string|null> $row 行は num_rows の範囲内 */
			$row = $db->query_result_rowdata($result, 0);
			$recordModel = new self();
			$recordModel->setData($row)->setModule('EmailTemplates');
			return $recordModel;
		}
		return null;
    }

	/**
	 * @return bool
	 */
	public function isDeleted() {
		if ($this->get('deleted') == '1') {
			return true;
		} else {
			return false;
		}
	}

	/**
	 * @param string $imageName
	 * @return void
	 */
	public function updateImageName($imageName) {
		$db = PearDatabase::getInstance();
		if (!empty($imageName)) {
			$db->pquery('UPDATE vtiger_emailtemplates SET templatepath=? WHERE templateid=?', array($imageName . ".png", $this->getId()));
		}
	}

}
