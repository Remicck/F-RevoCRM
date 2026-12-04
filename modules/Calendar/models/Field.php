<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

/**
 * Calendar Field Model Class
 */
class Calendar_Field_Model extends Vtiger_Field_Model {

	/**
	 * Function returns special validator for fields
	 * @return array<int, array<string, mixed>> name => バリデーター名, params => 追加の引数
	 */
	function getValidator() {
		$validator = array();
		$fieldName = $this->getName();

		switch($fieldName) {
			case 'due_date':	$funcName = array('name' => 'greaterThanDependentField',
												'params' => array('date_start'));
								array_push($validator, $funcName);
								break;
                        case 'eventstatus':	$funcName = array('name' => 'futureEventCannotBeHeld',
												'params' => array('date_start'));
								array_push($validator, $funcName);
								break;
			// NOTE: Letting user to add pre or post dated Event.
			/*case 'date_start' : $funcName = array('name'=>'greaterThanToday');
								array_push($validator, $funcName);
								break;*/
			case 'recurringtype':	$funcName = array('name' => 'greaterThanDependentRepeatTillDate',
													'params' => array('date_start'));
									array_push($validator, $funcName);
									break;
			default				:	/** @var array<int, array<string, mixed>> $validator */
									$validator = parent::getValidator();
									break;
		}
		return $validator;
	}

	/**
	 * Function to get the Webservice Field data type
	 * @return string Data type of the field
	*/
	public function getFieldDataType() {
		if($this->getName() == 'date_start' || $this->getName() == 'due_date') {
			return 'datetime';
		} else if($this->get('uitype') == '30') {
			return 'reminder';
		} else if($this->getName() == 'recurringtype') {
			return 'recurrence';
		}
		$webserviceField = $this->getWebserviceFieldObject();
		return $webserviceField->getFieldDataType();
	}

	/**
	 * Customize the display value for detail view.
	 * @param string|null $value
	 * @param int|string|bool $record
	 * @param Vtiger_Record_Model|false $recordInstance
	 * @param bool $removeTags
	 * @return mixed
	 */
	public function getDisplayValue($value, $record = false, $recordInstance = false, $removeTags = false) {
		if ($recordInstance) {
			if ($this->getName() == 'date_start') {
				/** @var string|null $timeStart 開始時刻 */
				$timeStart = $recordInstance->get('time_start');
				$dateTimeValue = $value . ' '. $timeStart;
				$value = $this->getUITypeModel()->getDisplayValue($dateTimeValue);
				list($startDate, $startTime) = explode(' ', $value);

				$currentUser = Users_Record_Model::getCurrentUserModel();
				if($currentUser->get('hour_format') == '12')
					$startTime = Vtiger_Time_UIType::getTimeValueInAMorPM($startTime);

				return $startDate . ' ' . $startTime;
			} else if ($this->getName() == 'due_date') {
				/** @var string|null $timeEnd 終了時刻 */
				$timeEnd = $recordInstance->get('time_end');
				$dateTimeValue = $value . ' '. $timeEnd;
				$value = $this->getUITypeModel()->getDisplayValue($dateTimeValue);
				list($startDate, $startTime) = explode(' ', $value);

				$currentUser = Users_Record_Model::getCurrentUserModel();
				if($currentUser->get('hour_format') == '12')
					$startTime = Vtiger_Time_UIType::getTimeValueInAMorPM($startTime);

				return $startDate . ' ' . $startTime;
			}
		}
		return parent::getDisplayValue($value, $record, $recordInstance, $removeTags);
	}

	/**
	 * Function to get Edit view display value
	 * @param string $value Data base value
	 * @param array<string, Vtiger_Field_Model>|false $blockfields
	 * @return mixed value
	 */
	public function getEditViewDisplayValue($value, $blockfields = FALSE) {
		$fieldName = $this->getName();

		if ($fieldName == 'time_start' || $fieldName == 'time_end') {
			if($blockfields && !empty($value)) {
				$dateField = ($fieldName == 'time_start' ? $blockfields['date_start'] : $blockfields['due_date']);
				$value = $dateField->get('fieldvalue')." ".$value;
			}
			/** @var Calendar_Time_UIType $timeUIType time_start・time_end は時刻の UI タイプ */
			$timeUIType = $this->getUITypeModel();
			return $timeUIType->getDisplayTimeDifferenceValue($fieldName, $value);
		}

		//Set the start date and end date
		if(empty($value)) {
			if ($fieldName === 'date_start') {
				return DateTimeField::convertToUserFormat(date('Y-m-d'));
			} elseif ($fieldName === 'due_date') {
				$currentUser = Users_Record_Model::getCurrentUserModel();
				/** @var string $minutes 所要時間（分） */
				$minutes = $currentUser->get('callduration');
				return DateTimeField::convertToUserFormat(date('Y-m-d', (int) strtotime("+$minutes minutes")));
			}
		}
		return parent::getEditViewDisplayValue($value);
	}
	
	/**
     * Function which will give the picklist values for a recurrence field
     * @return array<string, string>|null -- array of values（選択肢が無ければ null）
     */
    public static function getReccurencePicklistValues() {
		$currentUser = Users_Record_Model::getCurrentUserModel();
		$fieldModel = Vtiger_Field_Model::getInstance('recurringtype', Vtiger_Module_Model::getInstance('Events'));
		if($fieldModel->isRoleBased() && !$currentUser->isAdminUser()) {
			$userModel = Users_Record_Model::getCurrentUserModel();
			$picklistValues = Vtiger_Util_Helper::getRoleBasedPicklistValues('recurringtype', $userModel->get('roleid'));
		}else{
			$picklistValues = Vtiger_Util_Helper::getPickListValues('recurringtype');
		}
		// 選択肢が無いときは、元も未定義の変数（null）を返していた
		$fieldPickListValues = null;
		foreach($picklistValues as $value) {
			$fieldPickListValues[$value] = vtranslate($value,'Events');
		}
		return $fieldPickListValues;
	}
	
	/**
	 * Function to get the advanced filter option names by Field type
	 * @return array<string, list<string>> フィールドの型 => 使える演算子
	 */
	public static function getAdvancedFilterOpsByFieldType() {
		
		/** @var array<string, list<string>> $filterOpsByFieldType */
		$filterOpsByFieldType = parent::getAdvancedFilterOpsByFieldType();
		$filterOpsByFieldType['O'] = array('e','n');
		
		return $filterOpsByFieldType;
	}
	
	/**
     * Function which will check if empty piclist option should be given
     * @return bool
     */
    public function isEmptyPicklistOptionAllowed() {
		if($this->getFieldName() == 'visibility') {
			return false;
		}
        return true;
    }
	
}
