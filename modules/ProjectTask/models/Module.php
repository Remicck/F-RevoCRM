<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ************************************************************************************/

class ProjectTask_Module_Model extends Vtiger_Module_Model {

	/**
	 * @param array<string, mixed> $linkParams
	 * @return array<string, list<Vtiger_Link_Model>> List of Vtiger_Link_Model instances
	 */
	public function getSideBarLinks($linkParams) {
		$linkTypes = array('SIDEBARLINK', 'SIDEBARWIDGET');
		$links = parent::getSideBarLinks($linkParams);
		unset($links['SIDEBARLINK']);

		$quickLinks = array(
			array(
				'linktype' => 'SIDEBARLINK',
				'linklabel' => 'LBL_PROJECTS_LIST',
				'linkurl' => $this->getProjectsListUrl(),
				'linkicon' => '',
			),
			array(
				'linktype' => 'SIDEBARLINK',
				'linklabel' => 'LBL_TASKS_LIST',
				'linkurl' => $this->getListViewUrl(),
				'linkicon' => '',
			),
            array(
				'linktype' => 'SIDEBARLINK',
				'linklabel' => 'LBL_MILESTONES_LIST',
				'linkurl' => $this->getMilestonesListUrl(),
				'linkicon' => '',
			),
		);
		foreach($quickLinks as $quickLink) {
			$links['SIDEBARLINK'][] = Vtiger_Link_Model::getInstanceFromValues($quickLink);
		}

		return $links;
	}

	/**
	 * @return string
	 */
	public function getProjectsListUrl() {
		$taskModel = Vtiger_Module_Model::getInstance('Project');
		return $taskModel->getListViewUrl();
	}
	
    /**
     * @return string
     */
    public function getMilestonesListUrl() {
    $milestoneModel = Vtiger_Module_Model::getInstance('ProjectMilestone');
    return $milestoneModel->getListViewUrl();
}
	/**
	 * Function to check whether the module is summary view supported
	 * @return bool - true/false
	 */
	public function isSummaryViewSupported() {
		return false;
	}
	
	/**
	 * Function to get list of field for related list
	 * @return array<string, mixed> empty array
	 */
	public function getConfigureRelatedListFields(){
		/** @var array<string, mixed> $relatedListFields */
		$relatedListFields = parent::getConfigureRelatedListFields();
		if (!$relatedListFields) {
			//If there is no summary view fieldsenabled, 
			//default related list field values should show in related list
			$relatedListDefaultFields = $this->getRelatedListFields();
			foreach($relatedListDefaultFields as $fieldName) {
				$fieldModel = Vtiger_Field_Model::getInstance($fieldName, $this);
				if($fieldModel && $fieldModel->isViewableInDetailView()) {
					$relatedListFields[$fieldName] = $fieldName;
				}
			}
		}
		//ProjectTask Progress and Status should show in Projects summary view
		if(empty($relatedListFields['projecttaskstatus'])) {
			$fieldModel = Vtiger_Field_Model::getInstance('projecttaskstatus', $this);
			if($fieldModel && $fieldModel->isViewableInDetailView()) {
				$relatedListFields['projecttaskstatus'] = 'projecttaskstatus';
			}
		}
		if(empty($relatedListFields['projecttaskprogress'])) {
			$fieldModel = Vtiger_Field_Model::getInstance('projecttaskprogress', $this);
			if($fieldModel && $fieldModel->isViewableInDetailView()) {
				$relatedListFields['projecttaskprogress'] = 'projecttaskprogress';
			}
		}

		return $relatedListFields;
	}

	/*
	 * Function to get supported utility actions for a module
	 */
	/**
	 * @return list<string>
	 */
	function getUtilityActionsNames() {
		return array('Import', 'Export', 'DuplicatesHandling');
	}
}