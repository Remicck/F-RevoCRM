<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

include_once 'includes/Loader.php';
include_once 'includes/runtime/Viewer.php';

class Mobile_HTML_Viewer extends Vtiger_Viewer{

	/** @var array<string, mixed> */
	private $parameters = array();
	/** @var Vtiger_Viewer|null */
	private $_smarty = null;
	
	// 親（Vtiger_Viewer::assign）と引数をそろえないと PHP 8 ではシグネチャ不一致の致命的エラーになる。
	// $nocache はここでは使わない。
	/**
	 * アプリ内の呼び出しは常に文字列のキーを渡す
	 * @param string $key
	 * @param mixed $value
	 * @param bool $nocache
	 */
	function assign($key, $value = null, $nocache = false) {
		$this->parameters[$key] = $value;
		return $this;
	}

	/**
	 * @return Vtiger_Viewer
	 */
	function viewController() {
		if(!$this->_smarty) {
			$this->_smarty = Vtiger_Viewer::getInstance();
		}
		foreach($this->parameters as $k => $v) {
			$this->_smarty->assign($k, $v);
		}

		$this->_smarty->assign("IS_SAFARI", Mobile::isSafari());
		/** @var string $layout Mobile.Config.php の Default.Layout */
		$layout = Mobile::config('Default.Layout');
		$this->_smarty->assign("TEMPLATE_WEBPATH", "layouts/".Vtiger_Viewer::getLayoutName()."/modules/Mobile/".$layout);
		
		return $this->_smarty;
	}

	/**
	 * @param string $module
	 * @param string $view
	 * @return string
	 */
	function process($module, $view) {
		$smarty = $this->viewController();
	
		$templateBasePath = $this->_getBaseTemplatePath();
		$templatePath = $templateBasePath. "/{$module}/{$view}.tpl";
        if (!$smarty->templateExists($templatePath)) {
			$templatePath = $templateBasePath . "/Vtiger/{$view}.tpl";
			if (!$smarty->templateExists($templatePath)) {
				$templatePath = null;
			}
		}
		
		// adding view specific js files and controller
		$scripts = array();
		$controller = null;
		$moduleSpecificTemplatePath = $templateBasePath. "/.{$module}/js/{$view}.js";
		if(file_exists($moduleSpecificTemplatePath)) {
			$scripts[] = "/.{$module}/js/{$view}.js";
			$controller = $module.$view.'Controller';
		}
		$baseTemplatePath = $templateBasePath. "/Vtiger/js/{$view}.js";
		if(file_exists($baseTemplatePath)) {
			$scripts[] = "/Vtiger/js/{$view}.js";
			$controller = 'Vtiger'.$view.'Controller';
		}
		
		$smarty->assign('_scripts', $scripts);
		$smarty->assign('_controller', $controller);
		
		if (!$templatePath) {
			throw new Exception("$module/$view not found.");
		}
		return $smarty->fetch($templatePath);
	}
	
	/**
	 * @return string
	 */
	function _getBaseTemplatePath() {
		$smarty = $this->viewController();
		/** @var string $templateDir getTemplateDir() に番号を渡すとそのディレクトリ（文字列）を返す */
		$templateDir = $smarty->getTemplateDir(0);
		/** @var string $layout Mobile.Config.php の Default.Layout */
		$layout = Mobile::config('Default.Layout');
		return $templateDir . DIRECTORY_SEPARATOR . "modules/Mobile/". $layout;
	}

}

/**
 * @param string $module
 * @param string $template
 * @return string
 */
function mobile_templatepath($template, $module) {
    $smarty = Vtiger_Viewer::getInstance();
    /** @var string $templateDir getTemplateDir() に番号を渡すとそのディレクトリ（文字列）を返す */
    $templateDir = $smarty->getTemplateDir(0);
    /** @var string $layout Mobile.Config.php の Default.Layout */
    $layout = Mobile::config('Default.Layout');
    $templateBasePath = $templateDir . DIRECTORY_SEPARATOR . "modules/Mobile/". $layout;
    $templatePath = $templateBasePath. "/{$module}/{$template}";
    if (!$smarty->templateExists($templatePath)) {
        $templatePath = $templateBasePath . "/Vtiger/{$template}";
    }
    if (!$templatePath) {
        throw new Exception("$module/$template not found.");
    }
    return $smarty->fetch($templatePath);
}
