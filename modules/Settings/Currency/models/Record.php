<?php

/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class Settings_Currency_Record_Model extends Settings_Vtiger_Record_Model{
    
    /**
     * @return int|string|null vtiger_currency_info.id（新規作成前は null）
     */
    public function getId() {
        /** @var int|string|null $id */
        $id = $this->get('id');
        return $id;
    }

    /**
     * @return string|null
     */
    public function getName() {
        /** @var string|null $name vtiger_currency_info.currency_name */
        $name = $this->get('currency_name');
        return $name;
    }

    /**
     * @return bool
     */
    public function isDisabledRestricted() {
        $db = PearDatabase::getInstance();
        /** @var bool|null $disabledRestircted このメソッドが前回の判定結果を設定している */
        $disabledRestircted = $this->get('_disable_restricted');
        if(!empty($disabledRestircted)) {
            return $disabledRestircted;
        }
        $query = 'SELECT 1 FROM vtiger_users WHERE currency_id = ?';
        $params = array($this->getId());
        $result = $db->pquery($query,$params);
        
        $disabledRestircted = ($db->num_rows($result) > 0 ) ? true : false;
        $this->set('_disable_restricted',$disabledRestircted);
        return $disabledRestircted;
    }
    
    /**
     * @return bool
     */
    public function isBaseCurrency() {
        return ($this->get('defaultid') != '-11') ? false : true;
    }

	/**
	 * @return list<Vtiger_Link_Model>
	 */
	public function getRecordLinks() {
		if($this->isBaseCurrency()){
			//NO Edit and delete link for base currency 
			return array(); 
		} 
        $editLink = array(
            'linkurl' => "javascript:Settings_Currency_Js.triggerEdit(event, '".$this->getId()."')",
            'linklabel' => 'LBL_EDIT',
            'linkicon' => 'icon-pencil'
        );
        $editLinkInstance = Vtiger_Link_Model::getInstanceFromValues($editLink);
        
        $deleteLink = array(
            'linkurl' => "javascript:Settings_Currency_Js.triggerDelete(event,'".$this->getId()."')",
            'linklabel' => 'LBL_DELETE',
            'linkicon' => 'icon-trash'
        );
        $deleteLinkInstance = Vtiger_Link_Model::getInstanceFromValues($deleteLink);
        return array($editLinkInstance,$deleteLinkInstance);
    }
    
    /**
     * @return int|string|null
     */
    public function getDeleteStatus() {
        if($this->has('deleted')) {
            /** @var int|string|null $deleted vtiger_currency_info.deleted（SaveAjax は 0 を設定する） */
            $deleted = $this->get('deleted');
            return $deleted;
        }
        //by default non deleted
        return 0;
    }
    
    /**
     * @return int|string|false 保存したレコードの ID
     */
    public function save() {
        $db = PearDatabase::getInstance();
        $id = $this->getId();
        $tableName = Settings_Currency_Module_Model::tableName;
        if(!empty($id)) {
            $query = 'UPDATE '.$tableName.' SET currency_name=?, currency_code=?, 
                currency_status=?,currency_symbol=?,conversion_rate=?, deleted=? WHERE id=?' ;
            $params = array(
                $this->get('currency_name'), $this->get('currency_code'),
                $this->get('currency_status'), $this->get('currency_symbol'),
                $this->get('conversion_rate'),$this->getDeleteStatus(), $id
            );
        }else {
            $id = $db->getUniqueID($tableName);
            $query = 'INSERT INTO '. $tableName .' VALUES(?,?,?,?,?,?,?,?)';
            $params = array(
                $id , $this->get('currency_name'), $this->get('currency_code'),
                $this->get('currency_symbol'), $this->get('conversion_rate'), 
                $this->get('currency_status'),0, 0
            );
        }
        $db->pquery($query,$params);
        return $id;
    }

    /**
     * 引数（func_get_args() で受け取る）: ID または通貨名
     *
     * @return Settings_Currency_Record_Model|null 見つからなければ null
     */
    public static function getInstance() {
        list($id) = func_get_args();
        $instance = null;
        $db = PearDatabase::getInstance();
        if(Vtiger_Utils::isNumber($id)){
            $query = 'SELECT * FROM ' . Settings_Currency_Module_Model::tableName . ' WHERE id=?';
        }else{
            $query = 'SELECT * FROM ' . Settings_Currency_Module_Model::tableName . ' WHERE currency_name=?';
        }
        
        $params = array($id);
        $result = $db->pquery($query,$params);
        if($db->num_rows($result) > 0) {
            $instance = new self();
            /** @var array<int|string, string|null> $row num_rows > 0 なので行は必ずある */
            $row = $db->query_result_rowdata($result,0);
            $instance->setData($row);
        }
        return $instance;
    }
    
    /**
     * @param int|string|array<int|string, int|string>|null $includedIds
     * @return array<int|string, Settings_Currency_Record_Model> currencyid => 通貨
     */
    public static function getAllNonMapped($includedIds = array()) {
        $db = PearDatabase::getInstance();
        if(!is_array($includedIds)) {
			if(!empty($includedIds)){
				$includedIds = array($includedIds);
			}else{
				$includedIds = array();
			}
        }
		
        $query = 'SELECT vtiger_currencies.* FROM vtiger_currencies 
                    LEFT JOIN vtiger_currency_info ON vtiger_currency_info.currency_name = vtiger_currencies.currency_name
                    WHERE vtiger_currency_info.currency_name IS NULL or vtiger_currency_info.deleted=1';
        $params = array();
        if(!empty($includedIds)) {
            $params = $includedIds;
            $query .= ' OR vtiger_currency_info.id IN('.generateQuestionMarks($includedIds).')';
        }
		$query .= ' ORDER BY vtiger_currencies.currency_name';

        $result = $db->pquery($query,$params);
        $currencyModelList = array();
        $num_rows = $db->num_rows($result);
        
        for($i=0; $i<$num_rows; $i++) {
            /** @var array<int|string, string|null> $row $i < num_rows なので行は必ずある */
            $row = $db->query_result_rowdata($result,$i);
            $modelInstance = new self();
            $modelInstance->setData($row);
            $currencyModelList[$row['currencyid']] = $modelInstance;
        }
        return $currencyModelList;
    }
    
    /**
     * @param int|string|array<int|string, int|string>|null $excludedIds
     * @return array<int|string, Settings_Currency_Record_Model> id => 通貨
     */
    public static function getAll($excludedIds = array()) {
        $db = PearDatabase::getInstance();
        
        if(!is_array($excludedIds)) {
            $excludedIds = array($excludedIds); 
        }
        
        $query = 'SELECT * FROM '.Settings_Currency_Module_Model::tableName.' WHERE deleted=0 AND currency_status="Active"';
        $params = array();
        if(!empty($excludedIds)) {
            $params = $excludedIds;
            $query .= ' AND id NOT IN ('.generateQuestionMarks($excludedIds).')';
        }
        $result = $db->pquery($query, $params);
        $num_rows = $db->num_rows($result);
        $instanceList = array();
        
        for($i=0; $i<$num_rows; $i++) {
            /** @var array<int|string, string|null> $row $i < num_rows なので行は必ずある */
            $row = $db->query_result_rowdata($result,$i);
            $instanceList[$row['id']] = new Settings_Currency_Record_Model($row); 
        }
        return $instanceList;
    }
    
}