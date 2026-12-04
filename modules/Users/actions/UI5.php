<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class Users_UI5_Action extends Vtiger_Action_Controller {

    /**
     * @return array<int, array<string, mixed>>
     */
    public function requiresPermission(\Vtiger_Request $request) {
		return array();
	}
    
	/**
	 * @return void
	 */
	function process(Vtiger_Request $request) {
		setcookie('vtigerui', '5', time() + 60 * 60 * 24 * 30, '/');
		// 未設定（null）のときも、以前から explode() の引数の変換で "" になっていた
		/** @var string $HTTP_REFERER */
		$HTTP_REFERER = $_SERVER['HTTP_REFERER'] ?? '';
		$switchURL = explode('?', $HTTP_REFERER);

		$params = array();
		if (isset($switchURL[1])) {
			parse_str($switchURL[1], $params);
		}

		$module = $action = $record = $mode = '';
		// URL の値は文字列だけを使う（module[]= のような配列は使わない）
		if (isset($params['module']) && is_string($params['module'])) {
			$module = $params['module'];
			if ($module == 'Vtiger')
				$module = '';
		}

		if (isset($params['view'])) {
			if ($params['view'] == 'Detail') {
				if ($module == 'Reports') {
					$action = 'SaveAndRun';
				} else if ($module == 'Portal') {
					$action = 'ListView';
				} else {
					$action = 'DetailView';
				}
			} else if ($params['view'] == 'List') {
				$action = 'ListView';
			} else if ($params['view'] == 'Edit') {
				if ($module == 'Calendar' || $module == 'Reports') {
					$action = 'ListView';
				} else if ($module == 'EmailTemplates' || $module == 'PDFTemplates') {
					$action = 'index';
				} else {
					$action = 'EditView';
				}
			} else if ($params['view'] == 'Import') {
				$action = 'Import';
			} else if ($params['view'] == 'PreferenceDetail' || $params['view'] == 'PreferenceEdit') {
				$action = 'DetailView';
			} else {
				$action = 'index';
			}
		}

		if (isset($params['action']) && is_string($params['action'])) {
			$action = $params['action'];
		}

		if (isset($params['record']) && is_string($params['record'])) {
			$record = $params['record'];
		}

		if (isset($params['mode']) && is_string($params['mode'])) {
			$mode = $params['mode'];
		}

		if (isset($params['parent'])) {
			//redirect to settings index page
			$module = 'Settings';
			$action = 'index';
			//empty if any record or mode
			$record = '';
			$mode = '';
		}

		$url = '../index.php?';
		if ($module) {
			$url .= '&module='.$module;
		}
		if ($action) {
			$url .= '&action='.$action;
		}
		if ($record) {
			$url .= '&record='.$record;
		}
		if ($mode) {
			$url .= '&mode='.$mode;
		}

		header('Location: '.$url);
	}

}
