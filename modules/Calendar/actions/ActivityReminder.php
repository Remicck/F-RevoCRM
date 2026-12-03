<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Calendar_ActivityReminder_Action extends Vtiger_Action_Controller{

	function __construct() {
		$this->exposeMethod('getReminders');
		$this->exposeMethod('postpone');
	}

	/**
	 * @return array<int, array<string, string>> 確認する権限（module_parameter・action・record_parameter）
	 */
	public function requiresPermission(Vtiger_Request $request){
		$permissions = parent::requiresPermission($request);

        if (vtlib_isModuleActive($request->getModule())) {
            $mode = $request->getMode();
            if (!empty($mode)) {
                switch ($mode) {
                    case 'getReminders':
                        $permissions[] = ['module_parameter' => 'module', 'action' => 'DetailView'];
                        break;

                    case 'postpone':
                        $permissions[] = ['module_parameter' => 'module', 'action' => 'EditView', 'record_parameter' => 'record'];
                        break;

                    default:
                        break;
                }
            }
        }

        return $permissions;
	}

	/**
	 * @return void
	 */
	public function process(Vtiger_Request $request) {
		$mode = $request->getMode();
		if(!empty($mode) && $this->isMethodExposed($mode)) {
			$this->invokeExposedMethod($mode, $request);
			return;
		}

	}

	/**
	 * @return void
	 */
	function getReminders(Vtiger_Request $request) {
		$recordModels = Calendar_Module_Model::getCalendarReminder();
		// リマインダーが無いときは、元も未定義の変数（null）を結果にしていた
		$records = null;
		foreach($recordModels as $record) {
			$records[] = $record->getDisplayableValues();
			$record->updateReminderStatus();
		}

		$response = new Vtiger_Response();
		$response->setResult($records);
		$response->emit();
	}

	/**
	 * @return void
	 */
	function postpone(Vtiger_Request $request) {
			$recordId = $request->get('record');
			$module = $request->getModule();
			/** @var Calendar_Record_Model $recordModel */
			$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $module);
			$recordModel->updateReminderStatus(0);
		}
	}
