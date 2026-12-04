<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Products_Relation_Model extends Vtiger_Relation_Model {
	
	/**
	 * Function returns the Query for the relationhips
	 * @param Vtiger_Record_Model $recordModel
	 * @param mixed $actions
	 * @return string
	 */
	public function getQuery($recordModel, $actions=false){
		$parentModuleModel = $this->getParentModuleModel();
		$relatedModuleModel = $this->getRelationModuleModel();
		$relatedModuleName = $relatedModuleModel->get('name');
		$parentModuleName = $parentModuleModel->get('name');
		/** @var string $functionName vtiger_relatedlists.name（関連を取得する関数名） */
		$functionName = $this->get('name');
		$focus = CRMEntity::getInstance($parentModuleName);
		$focus->id = $recordModel->getId();
		if(method_exists($parentModuleModel, $functionName)) {
			$query = $parentModuleModel->$functionName($recordModel, $relatedModuleModel);
		} else {
            //For get_dependent_list fourth parameter should be relation id. So we are replacing actions by relation id if it is not given
            if(!$actions && $functionName == "get_dependents_list") {
                $actions = $this->getId();
            }
			$result = $focus->$functionName($recordModel->getId(), $parentModuleModel->getId(),
											$relatedModuleModel->getId(), $actions);
			$query = $result['query'];
		}

		//modify query if any module has summary fields, those fields we are displayed in related list of that module
		$relatedListFields = $relatedModuleModel->getConfigureRelatedListFields();
		if(php7_count($relatedListFields) > 0 ) {
			$currentUser = Users_Record_Model::getCurrentUserModel();
			$queryGenerator = new QueryGenerator($relatedModuleName, $currentUser);
			$queryGenerator->setFields($relatedListFields);
			$selectColumnSql = $queryGenerator->getSelectClauseColumnSQL();
			/** @var list<string> $newQuery 固定の正規表現で分割するため false にならない */
			$newQuery = preg_split('/FROM/i', $query);
			$selectColumnSql = 'SELECT DISTINCT vtiger_crmentity.crmid, '.$selectColumnSql;
			$query = $selectColumnSql.' FROM '.$newQuery[1];
		}
		if($functionName == 'get_product_pricebooks'){
			/** @var list<string> $newQuery 固定の正規表現で分割するため false にならない */
			$newQuery = preg_split('/FROM/i', $query);
			$selectColumnSql = $newQuery[0].' ,vtiger_pricebookproductrel.listprice, vtiger_pricebook.currency_id, vtiger_products.unit_price';
			$query = $selectColumnSql.' FROM '.$newQuery[1];
		}
		if($functionName == 'get_service_pricebooks'){
			/** @var list<string> $newQuery 固定の正規表現で分割するため false にならない */
			$newQuery = preg_split('/FROM/i', $query);
			$selectColumnSql = $newQuery[0].' ,vtiger_pricebookproductrel.listprice, vtiger_pricebook.currency_id, vtiger_service.unit_price';
			$query = $selectColumnSql.' FROM '.$newQuery[1];
		}
		return $query;
	}
	
	/**
	 * Function that deletes PriceBooks related records information
	 * @param int $sourceRecordId - Product/Service Id
	 * @param int $relatedRecordId - Related Record Id
	 * @return void
	 */
	public function deleteRelation($sourceRecordId, $relatedRecordId) {
		$sourceModuleName = $this->getParentModuleModel()->get('name');
		$relatedModuleName = $this->getRelationModuleModel()->get('name');
		if(($sourceModuleName == 'Products' || $sourceModuleName == 'Services') && $relatedModuleName == 'PriceBooks') {
			//Description: deleteListPrice function is deleting the relation between Pricebook and Product/Service 
			/** @var PriceBooks_Record_Model $priceBookModel */
			$priceBookModel = Vtiger_Record_Model::getInstanceById($relatedRecordId, $relatedModuleName);
			$priceBookModel->deleteListPrice($sourceRecordId);
			$relatedModuleFocus = CRMEntity::getInstance($relatedModuleName);
			$relatedModuleFocus->trackUnLinkedInfo($sourceModuleName, $sourceRecordId, $relatedModuleName, $relatedRecordId);
		} else if($sourceModuleName == $relatedModuleName && $this->get('source')!='custom'){
			$this->deleteProductToProductRelation($sourceRecordId, $relatedRecordId);
		} else {
			parent::deleteRelation($sourceRecordId, $relatedRecordId);
		}
	}
	
	/**
	 * Function to delete the product to product relation(product bundles)
	 * @param mixed $sourceRecordId
	 * @param mixed $relatedRecordId true / false
	 * @return bool|null 削除したら true（ID が空なら null）
	 */
	public function deleteProductToProductRelation($sourceRecordId, $relatedRecordId) {
		$db = PearDatabase::getInstance();
		if(!empty($sourceRecordId) && !empty($relatedRecordId)){
			$db->pquery('DELETE FROM vtiger_seproductsrel 
						 WHERE (crmid = ? AND productid = ?) 
							OR (crmid = ? AND productid = ?)', 
						 array($relatedRecordId, $sourceRecordId, $sourceRecordId, $relatedRecordId));
			return true;
		}
		return null;
	}
    
    /**
     * Function which will specify whether the relation is deletable
     * @return bool
     */
    public function isDeletable() {
        $relatedModuleModel = $this->getRelationModuleModel();
        $relatedModuleName = $relatedModuleModel->get('name');
        $inventoryModulesList = array('Invoice','Quotes','PurchaseOrder','SalesOrder');
        
        //Inventoty relationship cannot be deleted from the related list
        if(in_array($relatedModuleName, $inventoryModulesList)){
            return false;
        }
        return parent::isDeletable();
    }
	
	
	/**
	 * @return bool|null
	 * @param int|string $subProductId
	 */
	public function isSubProduct($subProductId){
		if(!empty($subProductId)){
			$db = PearDatabase::getInstance();
			$result = $db->pquery('SELECT crmid FROM vtiger_seproductsrel WHERE crmid = ?', array($subProductId));
			if($db->num_rows($result) > 0){
				return true;
			}
		}
		return null;
	}
	
	/**
	 * Function to add Products/Services-PriceBooks Relation
	 * @param int|string $sourceRecordId
	 * @param int|string $destinationRecordId
	 * @param float|int|string|null $listPrice
	 * @return void
	 */
	public function addListPrice($sourceRecordId, $destinationRecordId, $listPrice) {
		$sourceModuleName = $this->getParentModuleModel()->get('name');
		$relatedModuleName = $this->getRelationModuleModel()->get('name');
		$relationModuleModel = Vtiger_Record_Model::getInstanceById($destinationRecordId, $relatedModuleName);
		
		/** @var Products_Record_Model $productModel */
		$productModel = Vtiger_Record_Model::getInstanceById($sourceRecordId, $sourceModuleName);
		/** @var string|null $priceBookCurrencyId 価格表の currency_id 項目 */
		$priceBookCurrencyId = $relationModuleModel->get('currency_id');
		$productModel->updateListPrice($destinationRecordId, $listPrice, $priceBookCurrencyId);
	}

	/**
	 * @param int|string $recordId
	 * @return void
	 * @param int|string $value
	 */
	public function updateShowBundlesOption($recordId, $value) {
		$sourceModuleName = $this->getParentModuleModel()->get('name');

		/** @var Products_Record_Model $productRecordModel */
		$productRecordModel = Vtiger_Record_Model::getInstanceById($recordId, $sourceModuleName);
		$productRecordModel->updateShowBundlesOption($value);
	}

	/**
	 * Function to update Product bundles relation
	 * @param int $sourceRecordId
	 * @param int $destinationRecordId
	 * @param int $quantity
	 * @return void
	 */
	public function updateQuantity($sourceRecordId, $destinationRecordId, $quantity) {
		$sourceModuleName = $this->getParentModuleModel()->get('name');
		$relatedModuleName = $this->getRelationModuleModel()->get('name');
		$relationModuleModel = Vtiger_Record_Model::getInstanceById($destinationRecordId, $relatedModuleName);

		/** @var Products_Record_Model $productModel */
		$productModel = Vtiger_Record_Model::getInstanceById($sourceRecordId, $sourceModuleName);
		$productModel->updateSubProductQuantity($destinationRecordId, $quantity);
	}
}
