<?php
/*+*******************************************************************************
 *  The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *
 *********************************************************************************/
require_once 'include/Webservices/VtigerActorOperation.php';

/**
 * Description of VtigerProductTaxesOperation
 */
class VtigerProductTaxesOperation extends VtigerActorOperation {
	/**
	 * @param string $elementType
	 */
	public function create($elementType, $element) {
		$db = PearDatabase::getInstance();
		$sql = 'SELECT * FROM vtiger_producttaxrel WHERE productid =? AND taxid=?';
		$productWsId = $element['productid'];
		$taxWsId = $element['taxid'];
		if (($productWsId !== null && !is_scalar($productWsId)) || ($taxWsId !== null && !is_scalar($taxWsId))) {
			// 文字列にできない値は explode() と同じく TypeError にする
			throw new TypeError('explode(): Argument #2 ($string) must be of type string');
		}
		// explode() と同じく文字列にする（null は空文字）
		list($typeId, $productId) = vtws_getIdComponents((string)$productWsId);
		list($typeId, $taxId) = vtws_getIdComponents((string)$taxWsId);
		$params = array($productId, $taxId);
		$result = $db->pquery($sql,$params);
		$rowCount = $db->num_rows($result);
		if($rowCount > 0) {
			$id = $db->query_result($result,0, $this->meta->getObectIndexColumn());
			$meta = $this->getMeta();
			$element['id'] = vtws_getId($meta->getEntityId(), $id);
			return $this->update($element);
		}else{
			unset($element['id']);
			return parent::create($elementType, $element);
		}
	}
}
?>