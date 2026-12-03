<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Settings_Vtiger_TermsAndConditions_Model extends Vtiger_Base_Model{
    
    const tableName = 'vtiger_inventory_tandc';
    
    /**
     * @return string|null
     */
    public function getText(){
        /** @var string|null $text vtiger_inventory_tandc.tandc */
        $text = $this->get('tandc');
        return $text;
    }
    
    /**
     * @param mixed $text 画面で入力した文章
     * @return Vtiger_Base_Model
     */
    public function setText($text){
        return $this->set('tandc',$text);
    }
    
    /**
     * @return string|null モジュール名
     */
    public function getType() {
		/** @var string|null $type */
		$type = $this->get('type');
		return $type;
    }

	/**
	 * @param string $type
	 * @return Vtiger_Base_Model
	 */
	public function setType($type) {
        return $this->set('type', $type);
    }

    /**
     * @return void
     */
    public function save() {
        $db = PearDatabase::getInstance();
		$type = $this->getType();

        $query = 'SELECT 1 FROM '.self::tableName.' WHERE type = ?';
        $result = $db->pquery($query,array($type));
        if($db->num_rows($result) > 0) {
            $query = 'UPDATE '.self::tableName.' SET tandc = ? WHERE type = ?';
			$params = array($this->getText(), $type);
        } else {
            $query = 'INSERT INTO '.self::tableName.' (id,type,tandc) VALUES(?,?,?)';
            $params = array($db->getUniqueID(self::tableName), $type, $this->getText());
        }
        $result = $db->pquery($query, $params);
    }
    
    /**
     * @param string $moduleName
     * @return Settings_Vtiger_TermsAndConditions_Model
     */
    public static function getInstance($moduleName) {
        $db = PearDatabase::getInstance();

        $query = 'SELECT tandc FROM '.self::tableName.' WHERE type = ?';
        $result = $db->pquery($query, array($moduleName));
        $instance = new self();
        if($db->num_rows($result) > 0) {
            $text = $db->query_result($result,0,'tandc');
            $instance->setText($text);
			$instance->setType($moduleName);
        }
        return $instance;
    }
}