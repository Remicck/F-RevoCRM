<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class SMSNotifier_Module_Model extends Vtiger_Module_Model {

	/**
	 * Function to check whether the module is an entity type module or not
	 * @return bool true/false
	 */
	public function isQuickCreateSupported() {
		//SMSNotifier module is not enabled for quick create
		return false;
	}

	/**
	 * Function to check whether the module is summary view supported
	 * @return bool - true/false
	 */
	public function isSummaryViewSupported() {
		return false;
	}

	/**
	 * Function to get the module is permitted to specific action
	 * @param string $actionName
	 * @return bool
	 */
	public function isPermitted($actionName) {
		if ($actionName === 'EditView' || $actionName === 'CreateView') {
			return false;
		}
		return Users_Privileges_Model::isPermitted($this->getName(), $actionName);
	}


	/**
	 * Function to get Settings links
	 * @return list<array{linktype: string, linklabel: string, linkurl: string, linkicon: string}>
	 */
	public function getSettingLinks(){
		vimport('~~modules/com_vtiger_workflow/VTWorkflowUtils.php');

		$editWorkflowsImagePath = Vtiger_Theme::getImagePath('EditWorkflows.png');
		$settingsLinks = array();
		$currentUserModel = Users_Record_Model::getCurrentUserModel();
		if($currentUserModel->isAdminUser()) {
			if(VTWorkflowUtils::checkModuleWorkflow($this->getName())) {
				$settingsLinks[] = array(
					'linktype' => 'LISTVIEWSETTING',
					'linklabel' => 'LBL_EDIT_WORKFLOWS',
					'linkurl' => 'index.php?parent=Settings&module=Workflows&view=List&sourceModule='.$this->getName(),
					'linkicon' => $editWorkflowsImagePath
				);
			}

			$settingsLinks[] =  array(
					'linktype' => 'LISTVIEWSETTING',
					'linklabel' => vtranslate('LBL_SERVER_CONFIG', $this->getName()),
					'linkurl' => 'index.php?module=SMSNotifier&parent=Settings&view=List',
					'linkicon' => ''
			);
		}
		return $settingsLinks;
	}

	/**
	 * Function to check if duplicate option is allowed in DetailView
	 * @param string $action, $recordId 
	 * @param int|string $recordId
	 * @return bool 
	 */
	public function isDuplicateOptionAllowed($action, $recordId) { 
		return false; 
	} 

	/**
	* Function is used to give links in the All menu bar
	* @return void
	*/
	public function getQuickMenuModels() {
		return;
	}  

	/**
	 * Function to get supported utility actions for a module
	 * @return list<string>
	 */
	function getUtilityActionsNames() {
		return array();
	}

	/**
	 * @return list<array<string, string>>
	 */
	public function getModuleBasicLinks(){
		return array();
	}

	/**
	 * @return bool
	 */
	function isStarredEnabled(){
		return false;
	}

	/**
	 * @return bool
	 */
	function isTagsEnabled() {
		return false;
	}
} 
?>
