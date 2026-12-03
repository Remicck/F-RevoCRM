<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Settings_Vtiger_TaxRecord_Model extends Vtiger_Base_Model{
    
    const PRODUCT_AND_SERVICE_TAX = 0;
    const SHIPPING_AND_HANDLING_TAX = 1;
   
    
    /**
     * @param array<int|string, mixed> $values
     */
    public function __construct($values = array()) {
        parent::__construct($values);
        $this->unMarkDeleted();
    }
    
    
    /** @var int|string|null PRODUCT_AND_SERVICE_TAX か SHIPPING_AND_HANDLING_TAX */
    private $type;
    
   
    /**
     * @return int|string|null
     */
    public function getId() {
        /** @var int|string|null $id */
        $id = $this->get('taxid');
        return $id;
    }
    
    /**
     * @return string|null
     */
    public function getName() {
        /** @var string|null $name */
        $name = $this->get('taxlabel');
        return $name;
    }
    
	/**
	 * @return mixed
	 */
	public function getTax() {
        return $this->get('percentage');
    }
	
    /**
     * @return bool
     */
    public function isDeleted() {
        return $this->get('deleted') == 0 ? false : true;
    }
    
    /**
     * @return Vtiger_Base_Model
     */
    public function markDeleted() {
        return $this->set('deleted','1');
    }
    
    /**
     * @return Vtiger_Base_Model
     */
    public function unMarkDeleted() {
        return $this->set('deleted','0');
    }
    
    /**
     * @param int|string|null $type
     * @return $this
     */
    public function setType($type) {
        $this->type = $type;
        return $this;
    }
    
    /**
     * @return int|string|null
     */
    public function getType() {
        return $this->type;
    }
    
    /**
     * @return bool
     */
    public function isProductTax() {
        return ($this->getType() == self::PRODUCT_AND_SERVICE_TAX) ? true : false;
    }
    
    /**
     * @return bool
     */
    public function isShippingTax() {
        return ($this->getType() == self::SHIPPING_AND_HANDLING_TAX) ? true : false;
    }
    
	/**
	 * @return string
	 */
	public function getCreateTaxUrl() {
		return '?module=Vtiger&parent=Settings&view=TaxAjax';
	}
	
	/**
	 * @return string
	 */
	public function getEditTaxUrl() {
		return '?module=Vtiger&parent=Settings&view=TaxAjax&type='.$this->getType().'&taxid='.$this->getId();
	}
	
    /**
     * @return string
     */
    private function getTableNameFromType(){
        $tablename = 'vtiger_inventorytaxinfo';
        
        if($this->isShippingTax()) {
            $tablename = 'vtiger_shippingtaxinfo';
        }
        return $tablename;
    }
    
    /**
     * @return int|string|false 税の ID
     */
    public function save() {
        $db = PearDatabase::getInstance();
        
        $tablename = $this->getTableNameFromType();
        
        $taxId = $this->getId();
        
        if(!empty($taxId)) {
            $deleted = 0;
            if($this->isDeleted()) {
                $deleted = 1;
            }
            $query = 'UPDATE '.$tablename.' SET taxlabel=?,percentage=?,deleted=? WHERE taxid=?';
            $params = array($this->getName(),$this->get('percentage'),$deleted,$taxId);
            $db->pquery($query,$params);
        }else{
            $taxId = $this->addTax();   
        }
        return $taxId;
    }
    
    /**	Function used to add the tax type which will do database alterations
     *	（税の名前・値・種類は、このモデルに設定した値を使う）
     *      @return int|false 追加した税の ID（採番に失敗したときは false）
     */
    public function addTax() {
        $adb = PearDatabase::getInstance();

        $tableName = $this->getTableNameFromType();
        $taxid = $adb->getUniqueID($tableName);
        $taxLabel = $this->getName();
        $percentage = $this->get('percentage');
        
        //if the tax is not available then add this tax.
        //Add this tax as a column in related table	
        if($this->isShippingTax()) {
            $taxname = "shtax".$taxid;
            $query = "ALTER TABLE vtiger_inventoryshippingrel ADD COLUMN $taxname decimal(7,3) DEFAULT NULL";
        } else {
            $taxname = "tax".$taxid;
            $query = "ALTER TABLE vtiger_inventoryproductrel ADD COLUMN $taxname decimal(7,3) DEFAULT NULL";
        }
        $res = $adb->pquery($query, array());
        
        vimport('~~/include/utils/utils.php');
        
		if ($this->isProductTax()) {
			// TODO Review: if field addition is required in shipping-tax case too.
			// NOTE: shtax1, shtax2, shtax3 that is added as default should also be taken care.
			
			$inventoryModules = getInventoryModules();
			foreach ($inventoryModules as $moduleName) {
				$moduleInstance = Vtiger_Module::getInstance($moduleName);
				$blockInstance = Vtiger_Block::getInstance('LBL_ITEM_DETAILS',$moduleInstance);
				$field = new Vtiger_Field();

				$field->name = $taxname;
				$field->label = $taxLabel;
				$field->column = $taxname;
				$field->table = 'vtiger_inventoryproductrel';
				$field->uitype = '83';
				$field->typeofdata = 'V~O';
				$field->readonly = '0';
				$field->displaytype = '5';
				$field->masseditable = '0';

				$blockInstance->addField($field);
			}
		}

        //if the tax is added as a column then we should add this tax in the list of taxes
        if($res) {
            $query = 'INSERT INTO '.$tableName.' values(?,?,?,?,?)';
            $params = array($taxid, $taxname, $taxLabel, $percentage, 0);
			$adb->pquery($query, $params);
            return $taxid;
        }
        throw new Error('Error occurred while adding tax');
    }
    
    /**
     * @return list<Settings_Vtiger_TaxRecord_Model>
     */
    public static function getProductTaxes() {
        vimport('~~/include/utils/InventoryUtils.php');
        $taxes = getAllTaxes();
        $recordList = array();
        foreach($taxes as $taxInfo) {
            $taxRecord = new self();
            $taxRecord->setData($taxInfo)->setType(self::PRODUCT_AND_SERVICE_TAX);
            $recordList[] = $taxRecord;
        }
        return $recordList;
    }
    
    /**
     * @return list<Settings_Vtiger_TaxRecord_Model>
     */
    public static function getShippingTaxes() {
        vimport('~~/include/utils/InventoryUtils.php');
        $taxes = getAllTaxes('all','sh');
        $recordList = array();
        foreach($taxes as $taxInfo) {
            $taxRecord = new self();
            $taxRecord->setData($taxInfo)->setType(self::SHIPPING_AND_HANDLING_TAX);
            $recordList[] = $taxRecord;
        }
        return $recordList;
    }
    
    /**
     * @param int|string $id
     * @param int|string $type
     * @return Settings_Vtiger_TaxRecord_Model
     */
    public static function getInstanceById($id, $type = self::PRODUCT_AND_SERVICE_TAX) {
        $db = PearDatabase::getInstance();
        $tablename = 'vtiger_inventorytaxinfo';
        
        if($type == self::SHIPPING_AND_HANDLING_TAX) {
            $tablename = 'vtiger_shippingtaxinfo';
        }
        
        $query = 'SELECT * FROM '.$tablename.' WHERE taxid=?';
        $result = $db->pquery($query,array($id));
        $taxRecordModel = new self();
        if($db->num_rows($result) > 0) {
            /** @var array<int|string, string|null> $row num_rows > 0 なので行は必ずある */
            $row = $db->query_result_rowdata($result,0);
            $taxRecordModel->setData($row)->setType($type);
        }
        return $taxRecordModel;
    }
	
	/**
	 * @param string $label
	 * @param list<int|string>|int|string|null $excludedIds
	 * @param int|string $type
	 * @return bool
	 */
	public static function checkDuplicate($label, $excludedIds = array(), $type = self::PRODUCT_AND_SERVICE_TAX) {
		$db = PearDatabase::getInstance();
		
		if(!is_array($excludedIds)) {
			if(!empty($excludedIds)){
				$excludedIds = array($excludedIds);
			}else{
				$excludedIds = array();
			}
		}
		$tablename = 'vtiger_inventorytaxinfo';
        
        if($type == self::SHIPPING_AND_HANDLING_TAX) {
            $tablename = 'vtiger_shippingtaxinfo';
        }
		
		$query = 'SELECT 1 FROM '.$tablename.' WHERE taxlabel = ?';
		$params = array($label);

		if (!empty($excludedIds)) {
			$query .= " AND taxid NOT IN (". generateQuestionMarks($excludedIds). ")";
			$params = array_merge($params, $excludedIds);
		}
        $result = $db->pquery($query,$params);
        return ($db->num_rows($result) > 0) ? true : false;
	}
	
}
