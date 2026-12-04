<?php

/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */
include_once 'include/Webservices/Revise.php';
include_once 'include/Webservices/Retrieve.php';

class PurchaseOrderHandler extends VTEventHandler {

    /**
     * @param string $eventName
     * @param VTEntityData $entityData
     * @return void
     */
    function handleEvent($eventName, $entityData) {

        $moduleName = $entityData->getModuleName();


        // Validate the event target
        if ($moduleName != 'PurchaseOrder') {
            return;
        }

        //Get Current User Information
        global $current_user, $currentModule;

        /**
         * Adjust the balance amount against total & paid amount
         * NOTE: beforesave the total amount will not be populated in event data.
         */
        if ($eventName == 'vtiger.entity.aftersave') {
            if ($currentModule != 'PurchaseOrder')
                return;
            $recordId = $entityData->getId();
            if ($recordId === null) {
                // 保存後のイベントでは必ず id がある（無いときは以前も vtws_retrieve() で止まっていた）
                throw new Exception('Record id not found');
            }
            $entityDelta = new VTEntityDelta();
            $oldCurrency = $entityDelta->getOldValue($entityData->getModuleName(), $recordId, 'currency_id');
            /** @var string|null $oldConversionRate 保存前の換算レート（vtiger_purchaseorder.conversion_rate） */
            $oldConversionRate = $entityDelta->getOldValue($entityData->getModuleName(), $recordId, 'conversion_rate');
            $newCurrency = $entityDelta->getCurrentValue($entityData->getModuleName(), $recordId, 'currency_id');
            $db = PearDatabase::getInstance();
            $wsid = vtws_getWebserviceEntityId('PurchaseOrder', $entityData->getId());
            $wsrecord = vtws_retrieve($wsid,$current_user);
            // 数値の列の値（文字列）は、計算で数値に変える場合と同じく (float) で数値にする
            /** @var string|float|null $paid 支払額（vtiger_purchaseorder.paid） */
            $paid = $wsrecord['paid'];
            if ($oldCurrency != $newCurrency && $oldCurrency != '') {
                if($oldConversionRate != ''){
                    /** @var string|null $conversionRate 換算レート（vtiger_purchaseorder.conversion_rate） */
                    $conversionRate = $wsrecord['conversion_rate'];
                    $paid = floatval(((float)$paid/(float)$oldConversionRate)) * floatval($conversionRate);
                    $wsrecord['paid'] = $paid;
                } 
            }
            /** @var string|null $grandTotal 合計（vtiger_purchaseorder.total） */
            $grandTotal = $wsrecord['hdnGrandTotal'];
            $wsrecord['balance'] = floatval($grandTotal) - floatval($paid);
            if ($wsrecord['balance'] == 0)
                $wsrecord['postatus'] = 'Received Shipment';
            $query = "UPDATE vtiger_purchaseorder SET balance=?,paid=? WHERE purchaseorderid=?";
            $db->pquery($query, array($wsrecord['balance'], $wsrecord['paid'], $entityData->getId()));
            // TODO Make it available for other event handlers
        }
    }

}

?>
