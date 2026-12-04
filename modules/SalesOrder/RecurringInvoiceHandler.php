<?php
/*********************************************************************************
  ** The contents of this file are subject to the vtiger CRM Public License Version 1.0
   * ("License"); You may not use this file except in compliance with the License
   * The Original Code is:  vtiger CRM Open Source
   * The Initial Developer of the Original Code is vtiger.
   * Portions created by vtiger are Copyright (C) vtiger.
   * All Rights Reserved.
  *
 ********************************************************************************/

require_once('include/utils/utils.php');

class RecurringInvoiceHandler extends VTEventHandler {
	
	/** @var VTEntityData */
	private $entityData;
	
	/**
	 * @param VTEntityData $entityData
	 * @return void
	 */
	public function handleEvent($handlerType, $entityData) {
		$this->entityData = $entityData;
	
		if ($this->isSalesOrderModule()) {
			$this->handleRecurringInvoiceGeneration();
		}
	}
	
	/**
	 * @return void
	 */
	private function handleRecurringInvoiceGeneration() {
		if ($this->isRecurringInvoiceEnabled()) {
			if (empty($this->getNextInvoiceDate()) || $this->isStartDateAfterNextInvoiceDate()) {
				$this->setNextInvoiceDateEqualsToStartDate();
			}
		} else {
			$this->deleteRecurringInvoiceData();
		}
	}
	
	/**
	 * @return bool
	 */
	private function isStartDateAfterNextInvoiceDate()
	{
		$startPeriod = new DateTime($this->getStartDate());
		// 前回の請求日が無い（null）ときは、DateTime と同じく空文字（現在日時）として扱う
		$nextInvoiceDate = new DateTime((string)$this->getNextInvoiceDate());
		
		return $startPeriod > $nextInvoiceDate;
	}
	
	/**
	 * @return bool
	 */
	private function isSalesOrderModule() {
		return $this->entityData->getModuleName() == 'SalesOrder';
	}
	
	/**
	 * @return string
	 */
	private function getStartDate()
	{
		$data = $this->entityData->getData();
		$startPeriod = $data['start_period'];
		if ($startPeriod !== null && !is_scalar($startPeriod)) {
			// 開始日は日付の文字列。配列などは受け付けない
			throw new TypeError('start_period must be a string, '.gettype($startPeriod).' given');
		}
		// null は文字列関数に渡したときと同じく空文字として扱う
		return DateTimeField::convertToDBFormat((string)$startPeriod);
	}
	
	/**
	 * @return string|null 前回の請求日（Y-m-d）
	 */
	private function getNextInvoiceDate() {
		$data = $this->entityData->getData();
		/** @var string|null $lastRecurringDate 前回の請求日（Y-m-d） */
		$lastRecurringDate = $data['last_recurring_date'];
		return $lastRecurringDate;
	}
	
	/**
	 * @return bool
	 */
	private function isRecurringInvoiceEnabled() {
		$data = $this->entityData->getData();
		return !empty($data['enable_recurring']);
	}
	
	/**
	 * @return void
	 */
	private function setNextInvoiceDateEqualsToStartDate()
	{
		$db = PearDatabase::getInstance();
		$query = "UPDATE vtiger_invoice_recurring_info SET last_recurring_date = start_period WHERE salesorderid = ?";
		$db->pquery($query, [$this->entityData->getId()]);
	}
	
	/**
	 * @return void
	 */
	private function deleteRecurringInvoiceData()
	{
		$db = PearDatabase::getInstance();
		$query = "DELETE FROM vtiger_invoice_recurring_info WHERE salesorderid = ?";
		$db->pquery($query, [$this->entityData->getId()]);	
	}
}
