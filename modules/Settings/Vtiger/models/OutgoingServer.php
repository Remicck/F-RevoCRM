<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Settings_Vtiger_OutgoingServer_Model extends Settings_Vtiger_Systems_Model {
    
    /** @var bool */
    private $defaultLoaded = false;


    /**
     * @return string
     */
    public function getSubject() {
        return '[F-RevoCRM] Test mail about the mail server configuration.';
    }
    
    /**
     * @return string
     */
    public function getBody() {
        $currentUser = Users_Record_Model::getCurrentUserModel();
        $test_body = vtranslate('LBL_TESTMAIL_SMTP_BODY');
        return $currentUser->get('user_name').$test_body;
    }
    
	/**
	 * @return void
	 */
	public function loadDefaultValues() {
        $defaultOutgoingServerDetails = VtigerConfig::getOD('DEFAULT_OUTGOING_SERVER_DETAILS');
        if (empty($defaultOutgoingServerDetails)) {
            $db = PearDatabase::getInstance();
            $db->pquery('DELETE FROM vtiger_systems WHERE server_type = ?', array('email'));
            return;
        }
        foreach ($defaultOutgoingServerDetails as $key=>$value){
            $this->set($key,$value);
        }

        $this->defaultLoaded = true;
    }
	
	/**
	 * Function to get CompanyDetails Menu item
	 * Returns: menu item Model
	 * @return Settings_Vtiger_MenuItem_Model|false
	 */
	public function getMenuItem() {
		$menuItem = Settings_Vtiger_MenuItem_Model::getInstance('LBL_MAIL_SERVER_SETTINGS');
		return $menuItem;
	}
    
	/**
	 * @return string
	 */
	public function getEditViewUrl() {
		$menuItem = $this->getMenuItem();
		if (!$menuItem) {
			throw new Error('Settings menu item not found: LBL_MAIL_SERVER_SETTINGS');
		}
		/** @var string $blockId */
		$blockId = $menuItem->get('blockid');
		/** @var string $fieldId */
		$fieldId = $menuItem->get('fieldid');
		return '?module=Vtiger&parent=Settings&view=OutgoingServerEdit&block='.$blockId.'&fieldid='.$fieldId;
	}
	
	/**
	 * @return string
	 */
	public function getDetailViewUrl() {
		$menuItem = $this->getMenuItem();
		if (!$menuItem) {
			throw new Error('Settings menu item not found: LBL_MAIL_SERVER_SETTINGS');
		}
		/** @var string $blockId */
		$blockId = $menuItem->get('blockid');
		/** @var string $fieldId */
		$fieldId = $menuItem->get('fieldid');
		return '?module=Vtiger&parent=Settings&view=OutgoingServerDetail&block='.$blockId.'&fieldid='.$fieldId;
	}
	
    /**
     * @return bool
     */
    public function isDefaultSettingLoaded() {
        return $this->defaultLoaded;
    }
    
    /**
     * @param Vtiger_Request $request
     * @return int|string|false
     */
    public function save($request){
        vimport('~~/modules/Emails/mail.php');
        $currentUser = Users_Record_Model::getCurrentUserModel();

        $from_email =  $request->get('from_email_field');
        $to_email = getUserEmailId('id',$currentUser->getId());
        
        $subject = $this->getSubject();
        $description = $this->getBody();
		// This is added so that send_mail API will treat it as user initiated action
        $olderAction = $_REQUEST['action'];
		$_REQUEST['action'] = 'Save';
        // 宛先が無いとき、元は未定義の変数（= null）で下の判定をしていた
        $mail_status = null;
        if($to_email != ''){
            /** @var string $userName */
            $userName = $currentUser->get('user_name');
            $mail_status = send_mail('Users',$to_email,$userName,$from_email,$subject,$description,'','','','','',true);
        }
		$_REQUEST['action'] = $olderAction;
        if($mail_status != 1 && !$this->isDefaultSettingLoaded()) {
            throw new Exception('Error occurred while sending mail');
        } 
        return parent::save($request);
    }
}
