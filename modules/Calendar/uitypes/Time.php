<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Calendar_Time_UIType extends Vtiger_Time_UIType {


	/**
	 * @param string|null $value
	 * @return string
	 */
	public function getEditViewDisplayValue($value) {
		if(!empty($value)) {
			return parent::getEditViewDisplayValue($value);
		}

		$specialTimeFields = array('time_start', 'time_end');

		/** @var Vtiger_Field_Model $fieldModel UIType の項目 */
		$fieldModel = $this->get('field');
		$fieldInstance = $fieldModel->getWebserviceFieldObject();
		$fieldName = $fieldInstance->getFieldName();

		if(!in_array($fieldName, $specialTimeFields)){
			return parent::getEditViewDisplayValue($value);
		}else{
			return $this->getDisplayTimeDifferenceValue($fieldName, $value);
		}
		
	}

	/**
	 * Function to get the calendar event call duration value in hour format
	 * @param string $fieldName
	 * @param string|null $value 日時（Y-m-d H:i:s）。空なら現在時刻
	 * @return string - getTimeValue 
	 */
	public function getDisplayTimeDifferenceValue($fieldName, $value){
		$userModel = Users_Privileges_Model::getCurrentUserModel();
		// null は元も空文字として扱われていた（現在時刻）
		$date = new DateTime((string) $value);
		
		//No need to set the time zone as DateTimeField::getDisplayTime API is already doing this
		/*if(empty($value)) {
			$timeZone = $userModel->get('time_zone');
			$targetTimeZone = new DateTimeZone($timeZone);
			$date->setTimezone($targetTimeZone);
		}*/
		
		if ($fieldName == 'time_end' && empty($value)) {
			if ($userModel->get('defaultactivitytype') == 'Call') {
				/** @var string $defaultCallDuration 所要時間（分） */
				$defaultCallDuration = $userModel->get('callduration');
			} else {
				/** @var string $defaultCallDuration 所要時間（分） */
				$defaultCallDuration = $userModel->get('othereventduration');
			}
			$date->modify("+{$defaultCallDuration} minutes");
		}

		$dateTimeField = new DateTimeField($date->format('Y-m-d H:i:s'));
		$value = $dateTimeField->getDisplayTime();
		return $value;
	}

}