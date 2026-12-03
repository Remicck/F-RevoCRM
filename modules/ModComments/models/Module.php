<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class ModComments_Module_Model extends Vtiger_Module_Model{

	/**
	 * Function to get the Quick Links for the module
	 * @param array<string, mixed> $linkParams
	 * @return array<string, list<Vtiger_Link_Model>> List of Vtiger_Link_Model instances
	 */
	public function getSideBarLinks($linkParams) {
		$links = parent::getSideBarLinks($linkParams);
		unset($links['SIDEBARLINK']);
		return $links;
	}

	/**
	 * Function to get the create url with parent id set
	 * @param Vtiger_Record_Model $parentRecord	- parent record for which comment need to be added
	 * @return string Url
	 */
	public function getCreateRecordUrlWithParent($parentRecord) {
		$createRecordUrl = $this->getCreateRecordUrl();
		$createRecordUrlWithParent = $createRecordUrl.'&parent_id='.$parentRecord->getId();
		return $createRecordUrlWithParent;
	}

	/**
	 * Function to get Settings links
	 * @return list<array{linktype: string, linklabel: string, linkurl: string, linkicon: string}>
	 */
	public function getSettingLinks(){
		vimport('~~modules/com_vtiger_workflow/VTWorkflowUtils.php');

		$editWorkflowsImagePath = Vtiger_Theme::getImagePath('EditWorkflows.png');
		$settingsLinks = array();


		if(VTWorkflowUtils::checkModuleWorkflow($this->getName())) {
			$settingsLinks[] = array(
					'linktype' => 'LISTVIEWSETTING',
					'linklabel' => 'LBL_EDIT_WORKFLOWS',
					'linkurl' => 'index.php?parent=Settings&module=Workflows&view=List&sourceModule='.$this->getName(),
					'linkicon' => $editWorkflowsImagePath
			);
		}
		return $settingsLinks;
	}

	/**
	 * Function to get supported utility actions for a module
	 * @return list<string>
	 */
	function getUtilityActionsNames() {
		return array();
	}

	/**
	 * @param Users_Record_Model $currentUserModel
	 * @param Vtiger_Request $request
	 * @return array{rollupid?: mixed, rollup_status?: mixed} 保存した設定（新規のときは DB から読み直した値）
	 */
	static function storeRollupSettingsForUser($currentUserModel, $request) {
		$db = PearDatabase::getInstance();
		$userid = $currentUserModel->id;
		$tabid = getTabid($request->get('parent'));
		$rollupid = $request->get('rollupid');
		$rollupStatus = $request->get('rollup_status');
		$rollupSettings = array('rollupid' => $rollupid, 'rollup_status' => $rollupStatus);

		if (!$rollupid) {
			$params = array($userid, $tabid, $rollupStatus);
			$query = "INSERT INTO vtiger_rollupcomments_settings(userid, tabid, rollup_status)"
					. " VALUES(" . generateQuestionMarks($params) . ")";
			$db->pquery($query, $params);
			return ModComments_Module_Model::getRollupSettingsForUser($currentUserModel, $request->get('parent'));
		} else {
			$params = array($rollupStatus, $userid, $tabid);
			$query = "UPDATE vtiger_rollupcomments_settings set rollup_status=?"
					. " WHERE userid=? AND tabid=?";
			$db->pquery($query, $params);
		}

		return $rollupSettings;
	}

	/**
	 * @param Users_Record_Model $currentUserModel
	 * @param string $modulename
	 * @return array{rollup_status?: string|null, rollupid?: string|null}
	 */
	static function getRollupSettingsForUser($currentUserModel, $modulename) {
		$db = PearDatabase::getInstance();
		$userid = $currentUserModel->id;
		$tabid = getTabid($modulename);

		$query = 'SELECT rollupid, rollup_status FROM vtiger_rollupcomments_settings WHERE userid=? AND tabid=?';
		$result = $db->pquery($query, array($userid, $tabid));
		$count = $db->num_rows($result);
		$rollupSettings = array();

		if ($count) {
			$rollupSettings['rollup_status'] = $db->query_result($result, 0, 'rollup_status');
			$rollupSettings['rollupid'] = $db->query_result($result, 0, 'rollupid');
			return $rollupSettings;
		}
		return $rollupSettings;
	}

	/**
	 * @return bool
	 */
	function isStarredEnabled() {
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
