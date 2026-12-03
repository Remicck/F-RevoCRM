<?php

/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class Settings_MailConverter_RuleField_Model extends Vtiger_Field_Model {
    
	/**
	 * @return string
	 */
	public function getFieldDataType() {
        /** @var string $dataType Settings_MailConverter_Module_Model::getSetupRuleFields() で設定した値 */
        $dataType = $this->get('datatype');
        return $dataType;
    }
	
	/**
	 * @return array<string, string>
	 */
	public function getPickListValues() {
        $fieldName = $this->getName();
        $pickListValues = array();
        if($fieldName == 'subject') {
            $optionList = array('Contains', 'Not Contains', 'Equals', 'Not Equals', 'Has Ticket Number', 'Begins With', 'Ends With', 'Regex');
            foreach($optionList as $option) {
                $pickListValues[$option] = vtranslate($option, 'Settings::MailConverter');
            }
        }else if ($fieldName == 'body') {
            $optionList = array('Contains', 'Not Contains', 'Equals', 'Not Equals', 'Begins With', 'Ends With');
            foreach($optionList as $option) {
				$pickListValues[$option] = vtranslate($option, 'Settings::MailConverter');
			}
		} else if ($fieldName == 'action') {
			$optionList = array('CREATE_HelpDesk_FROM', 'UPDATE_HelpDesk_SUBJECT', 'CREATE_Leads_SUBJECT', 'CREATE_Contacts_SUBJECT', 'CREATE_Accounts_SUBJECT', 'LINK_Contacts_FROM', 'LINK_Contacts_TO', 'LINK_Leads_FROM', 'LINK_Leads_TO', 'LINK_Accounts_FROM', 'LINK_Accounts_TO');
            $optionListCustom= Settings_MailConverter_RuleRecord_Model::getCustomActions();
            $optionList=array_merge($optionList,$optionListCustom);
            foreach ($optionList as $option) {
				$pickListValues[$option] = vtranslate($option, 'Settings::MailConverter');
            }
		}
        return $pickListValues;
    }
	
	/**
	 * @return array<string, string>
	 */
	public function getRadioOptions() {
        $fieldName = $this->getName();
        // ラジオボタンの項目（matchusing）以外では呼ばれない
        $options = array();
        if($fieldName == 'matchusing') {
            $options['AND'] = vtranslate('LBL_ALL_CONDITIONS','Settings::MailConverter');
            $options['OR'] = vtranslate('LBL_ANY_CONDITIONS','Settings::MailConverter');
        }
        return $options;
    }
}	
?>
