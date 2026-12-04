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

class InvoiceHandler extends VTEventHandler {

    /**
     * @param string $eventName
     * @param VTEntityData $entityData
     * @return void
     */
    function handleEvent($eventName, $entityData) {

        $moduleName = $entityData->getModuleName();

        // Validate the event target
        if ($moduleName != 'Invoice') {
            return;
        }

        //Get Current User Information
        global $current_user, $currentModule;

        /**
         * Adjust the balance amount against total & received amount
         * NOTE: beforesave the total amount will not be populated in event data.
         */
        if ($eventName == 'vtiger.entity.aftersave') {
            // Trigger from other module (due to indirect save) need to be ignored - to avoid inconsistency.
            if ($currentModule != 'Invoice')
                return;
            $recordId = $entityData->getId();
            if ($recordId === null) {
                // 保存後のイベントでは必ず id がある（無いときは以前も vtws_retrieve() で止まっていた）
                throw new Exception('Record id not found');
            }
            $entityDelta = new VTEntityDelta();
            $oldCurrency = $entityDelta->getOldValue($entityData->getModuleName(), $recordId, 'currency_id');
            $newCurrency = $entityDelta->getCurrentValue($entityData->getModuleName(), $recordId, 'currency_id');
            /** @var string|null $oldConversionRate 保存前の換算レート（vtiger_invoice.conversion_rate） */
            $oldConversionRate = $entityDelta->getOldValue($entityData->getModuleName(), $recordId, 'conversion_rate');
            $db = PearDatabase::getInstance();
            $wsid = vtws_getWebserviceEntityId('Invoice', $entityData->getId());
            $wsrecord = vtws_retrieve($wsid,$current_user);
            // 数値の列の値（文字列）は、計算で数値に変える場合と同じく (float) で数値にする
            /** @var string|float|null $received 入金額（vtiger_invoice.received） */
            $received = $wsrecord['received'];
            if ($oldCurrency != $newCurrency && $oldCurrency != '') {
              if($oldConversionRate != ''){ 
                /** @var string|null $conversionRate 換算レート（vtiger_invoice.conversion_rate） */
                $conversionRate = $wsrecord['conversion_rate'];
                $received = floatval(((float)$received/(float)$oldConversionRate) * (float)$conversionRate);
                $wsrecord['received'] = $received;
              }  
            }
            /** @var string|null $grandTotal 合計（vtiger_invoice.total） */
            $grandTotal = $wsrecord['hdnGrandTotal'];
            $wsrecord['balance'] = floatval((float)$grandTotal - (float)$received);
            if ($wsrecord['balance'] == 0) {
                $wsrecord['invoicestatus'] = 'Paid';
            }
            $query = "UPDATE vtiger_invoice SET balance=?,received=? WHERE invoiceid=?";
            $db->pquery($query, array($wsrecord['balance'], $wsrecord['received'], $entityData->getId()));
        }
    }

}

?>
