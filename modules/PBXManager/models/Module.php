<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class PBXManager_Module_Model extends Vtiger_Module_Model {

	/**
	 * Function to check whether the module is an entity type module or not
	 * @return bool true/false
	 */
	public function isQuickCreateSupported() {
		//PBXManager module is not enabled for quick create
		return false;
	}

	/**
	 * Overided to make editview=false for this module
	 * @param string $actionName
	 * @return bool
	 */
	public function isPermitted($actionName) {
		if($actionName == 'EditView')
			return false;
		else
			return ($this->isActive() && Users_Privileges_Model::isPermitted($this->getName(), $actionName));
	}

	/**
	 * @return array<int, array<string, string>>
	 */
	public function getModuleBasicLinks() {
		$basicLinks = parent::getModuleBasicLinks();
		foreach ($basicLinks as $key => $basicLink) {
			if (in_array($basicLink['linklabel'], array('LBL_ADD_RECORD', 'LBL_IMPORT'))) {
				unset($basicLinks[$key]);
			}
		}
		return $basicLinks;
	}

	/**
	 * Function to get Settings links
	 * @return list<array{linktype: string, linklabel: string, linkurl: string, linkicon: string}>
	 */
	public function getSettingLinks(){
		if(!$this->isEntityModule()) {
			return array();
		}

		$settingsLinks = array();
		$currentUser = Users_Record_Model::getCurrentUserModel();
		if($currentUser->isAdminUser()) {
			vimport('~~modules/com_vtiger_workflow/VTWorkflowUtils.php');

			$layoutEditorImagePath = Vtiger_Theme::getImagePath('LayoutEditor.gif');
			$editWorkflowsImagePath = Vtiger_Theme::getImagePath('EditWorkflows.png');

			if(VTWorkflowUtils::checkModuleWorkflow($this->getName())) {
				$settingsLinks[] = array(
						'linktype' => 'LISTVIEWSETTING',
						'linklabel' => 'LBL_EDIT_WORKFLOWS',
						'linkurl' => 'index.php?parent=Settings&module=Workflows&view=List&sourceModule='.$this->getName(),
						'linkicon' => $editWorkflowsImagePath
				);
			}

			$settingsLinks[] = array(
						'linktype' => 'LISTVIEWSETTINGS',
						'linklabel'=> 'LBL_SERVER_CONFIGURATION',
						'linkurl' => 'index.php?parent=Settings&module=PBXManager&view=Index',
						'linkicon'=> ''
			);
		}
		return $settingsLinks;
	}

	/**
	 * Funxtion to identify if the module supports quick search or not
	 * @return bool
	 */
	public function isQuickSearchEnabled() {
		return false;
	}

	/**
	 * @return bool
	 */
	public function isListViewNameFieldNavigationEnabled() {
		return false;
	}

	/**
	 * Function to get supported utility actions for a module
	 * @return list<string>
	 */
	function getUtilityActionsNames() {
		return array('Import', 'Export', 'Merge');
	}

	/**
	 * @return bool
	 */
	public function isWorkflowSupported() {
		return false;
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
