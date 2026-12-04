<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class PriceBooks_Relation_Model extends Vtiger_Relation_Model{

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
		/** @var string $functionName vtiger_relatedlists.name（関連を取得する関数名） */
		$functionName = $this->get('name');
		$focus = CRMEntity::getInstance($parentModuleName);
		$focus->id = $recordModel->getId();
		if(method_exists($parentModuleModel, $functionName)) {
			$query = $parentModuleModel->$functionName($recordModel, $relatedModuleModel);
		} else {
			$result = $focus->$functionName($recordModel->getId(), $parentModuleModel->getId(),
											$relatedModuleModel->getId(), $actions);
			$query = $result['query'];
		}

		//modify query if any module has summary fields, those fields we are displayed in related list of that module
		$selectColumnSql = '';
		$relatedListFields = $relatedModuleModel->getConfigureRelatedListFields();
		if(php7_count($relatedListFields) > 0) {
			$currentUser = Users_Record_Model::getCurrentUserModel();
			$queryGenerator = new QueryGenerator($relatedModuleName, $currentUser);
			$queryGenerator->setFields($relatedListFields);
			$selectColumnSql = $queryGenerator->getSelectClauseColumnSQL();
			/** @var list<string> $newQuery 固定の正規表現で分割するため false にならない */
			$newQuery = preg_split('/FROM/i', $query);
			$selectColumnSql = 'SELECT DISTINCT vtiger_crmentity.crmid,'.$selectColumnSql;
		}
		if(($functionName == 'get_pricebook_products') || ($functionName ==  'get_pricebook_services')){
			$selectColumnSql = $selectColumnSql.', vtiger_pricebookproductrel.listprice';
		}
		if(!empty($selectColumnSql)) {
			$query = $selectColumnSql.' FROM '.$newQuery[1];
		}

		if($relatedModuleName == 'Calendar') {
			$nonAdminQuery = Users_Privileges_Model::getNonAdminAccessControlQuery($relatedModuleName);

			if (trim($nonAdminQuery)) {
				$query = appendFromClauseToQuery($query, $nonAdminQuery);

				/** @var Activity $moduleFocus */
				$moduleFocus = CRMEntity::getInstance('Calendar');
				$condition = $moduleFocus->buildWhereClauseConditionForCalendar();
				if($condition) {
					$query .= ' AND '.$condition;
				}
			}
		}
		return $query;
	}

	/**
	 * Function to add PriceBook-Products/Services Relation
	 * @param int|string $sourceRecordId
	 * @param int|string $destinationRecordId
	 * @param float|int|string|null $listPrice
	 * @return void
	 */
	public function addListPrice($sourceRecordId, $destinationRecordId, $listPrice) {
		$sourceModuleName = $this->getParentModuleModel()->get('name');

		/** @var PriceBooks_Record_Model $priceBookModel */
		$priceBookModel = Vtiger_Record_Model::getInstanceById($sourceRecordId, $sourceModuleName);
		$priceBookModel->updateListPrice($destinationRecordId, $listPrice);
	}

	/**
	 * Function that deletes PriceBooks related records information
	 * @param int $sourceRecordId - PriceBook Id
	 * @param int $relatedRecordId - Related Record Id
	 * @return void
	 */
	public function deleteRelation($sourceRecordId, $relatedRecordId){
		$sourceModuleName = $this->getParentModuleModel()->get('name');
		$destinationModuleName = $this->getRelationModuleModel()->get('name');
		if($sourceModuleName == 'PriceBooks' && ($destinationModuleName == 'Products' || $destinationModuleName == 'Services')) {
			/** @var PriceBooks_Record_Model $priceBookModel */
			$priceBookModel = Vtiger_Record_Model::getInstanceById($sourceRecordId, $sourceModuleName);
			$priceBookModel->deleteListPrice($relatedRecordId);
		} else {
			parent::deleteRelation($sourceRecordId, $relatedRecordId);
		}
	}
}