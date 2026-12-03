<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Settings_LoginHistory_Record_Model extends Settings_Vtiger_Record_Model {
	
	/**
	 * Function to get the Id
	 * @return int|string|null vtiger_loginhistory.login_id
	 */
	public function getId() {
		/** @var int|string|null $id */
		$id = $this->get('login_id');
		return $id;
	}

	/**
	 * Function to get the Profile Name
	 * @return string|null
	 */
	public function getName() {
		/** @var string|null $name vtiger_loginhistory.user_name */
		$name = $this->get('user_name');
		return $name;
	}
	
	/**
	 * @return array<string, string> ユーザー名 => 表示名
	 */
	public function getAccessibleUsers(){
		$adb = PearDatabase::getInstance();
		$usersListArray = array();
		
		$query = 'SELECT user_name, last_name, first_name FROM vtiger_users';
		$result = $adb->pquery($query, array());
		while($row = $adb->fetchByAssoc($result)) {
			/** @var array{user_name: string, last_name: string|null, first_name: string|null} $row vtiger_users の行 */
			$usersListArray[$row['user_name']] = getFullNameFromArray('Users', $row);
		}
		return $usersListArray;
	}
	
	/**
	 * Function to retieve display value for a field
	 * @param string $fieldName - field name for which values need to get
	 * @param int|string|bool $recordId
	 * @return string|null
	 */
	public function getDisplayValue($fieldName, $recordId = false) {
		/** @var string|null $fieldValue vtiger_loginhistory の列の値 */
		$fieldValue = $this->get($fieldName);

		if ($fieldName == 'login_time') {
			if ($fieldValue != '0000-00-00 00:00:00') {
				$fieldValue = Vtiger_Datetime_UIType::getDateTimeValue($fieldValue);
			} else {
				$fieldValue = '---';
			}
		} else if ($fieldName == 'logout_time') {
			if ($fieldValue != '0000-00-00 00:00:00' && $this->get('status') === 'Signed off') {
				$fieldValue = Vtiger_Datetime_UIType::getDateTimeValue($fieldValue);
			} else {
				$fieldValue = '---';
			}
		}
		return $fieldValue;
	}
}
