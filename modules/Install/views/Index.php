<?php
/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

class Install_Index_view extends Vtiger_View_Controller {

	/** @var bool */
	protected $debug = false;
	/** @var Vtiger_Viewer|null */
	protected $viewer = null;

	/**
	 * @return bool
	 */
	function loginRequired() {
		return false;
	}

	public function __construct() {
		$this->exposeMethod('Step1');
		$this->exposeMethod('Step2');
		$this->exposeMethod('Step3');
		$this->exposeMethod('Step4');
		$this->exposeMethod('Step5');
		$this->exposeMethod('Step6');
		$this->exposeMethod('Step7');
	}

	// Release tarball does not ship tabdata.php / parent_tabdata.php; git clone does. Create empties so writable checks and later includes succeed.
	/**
	 * @return void
	 */
	protected function ensureRequiredFiles() {
		foreach (array('tabdata.php', 'parent_tabdata.php') as $file) {
			if (!file_exists($file)) {
				@touch($file);
			}
		}
	}

	/**
	 * @return void
	 */
	protected function applyInstallFriendlyEnv() {
		// config.inc.php - will not be ready to control this yet.
		$_e_strict = (PHP_VERSION_ID < 80400) ? E_STRICT : 0;
		error_reporting(E_WARNING & ~E_NOTICE & ~E_DEPRECATED & ~$_e_strict);
		set_time_limit(0); // override limits on execution time to allow install to finish
	}

	/**
	 * @param bool $display
	 * @return void
	 */
	public function preProcess(Vtiger_Request $request, $display = true) {
		$this->applyInstallFriendlyEnv();
		$this->ensureRequiredFiles();

		date_default_timezone_set('Asia/Tokyo'); // to overcome the pre configuration settings

		parent::preProcess($request);
		$viewer = $this->getViewer($request);
		$moduleName = $request->getModule();
		// インストーラの入力値はセッションの配列に貯める
		if (!isset($_SESSION['config_file_info']) || !is_array($_SESSION['config_file_info'])) {
			$_SESSION['config_file_info'] = array();
		}
		/** @var array<string, mixed> $configFileInfo */
		$configFileInfo = &$_SESSION['config_file_info'];
		if ($chosenLanguage = $request->get('lang')) {
			$configFileInfo['default_language'] = $chosenLanguage;
		} elseif (empty($configFileInfo['default_language'])) {
			$configFileInfo['default_language'] = 'ja_jp';
		}
		vglobal('default_language', $configFileInfo['default_language']);
		
		$select2Locale = is_string($configFileInfo['default_language']) ? explode('_',$configFileInfo['default_language'])[0] : 'en';
		$viewer->assign('SELECT2_LOCALE', $select2Locale);
		
		define('INSTALLATION_MODE', true);
		define('INSTALLATION_MODE_DEBUG', $this->debug);
		$viewer->view('InstallPreProcess.tpl', $moduleName);
	}

	/**
	 * @return mixed Step* の戻り値（Step7 は Vtiger_Response|null、ほかは null）
	 */
	public function process(Vtiger_Request $request) {
		global $default_charset;$default_charset='UTF-8';
		$mode = $request->getMode();
		if(!empty($mode) && $this->isMethodExposed($mode)) {
			return $this->$mode($request);
		}
		$this->Step1($request);
	}

	/**
	 * @return void
	 */
	public function postProcess(Vtiger_Request $request) {
		$viewer = $this->getViewer($request);
		$moduleName = $request->getModule();
		$viewer->view('InstallPostProcess.tpl', $moduleName);
	}

	/**
	 * @return void
	 */
	public function Step1(Vtiger_Request $request) {
		$viewer = $this->getViewer($request);
		$moduleName = $request->getModule();
		$viewer->assign('CURRENT_LANGUAGE', vglobal('default_language'));
		$viewer->assign('LANGUAGE_STRINGS', $this->getJSLanguageStrings($request));
		$viewer->assign('LANGUAGES', Install_Utils_Model::getLanguageList());
		$viewer->view('Step1.tpl', $moduleName);
	}

	/**
	 * @return void
	 */
	public function Step2(Vtiger_Request $request) {
		$viewer = $this->getViewer($request);
		$moduleName = $request->getModule();
		$viewer->assign('LANGUAGE_STRINGS', $this->getJSLanguageStrings($request));
		$viewer->view('Step2.tpl', $moduleName);
	}

	/**
	 * @return void
	 */
	public function Step3(Vtiger_Request $request) {
		$viewer = $this->getViewer($request);
		$moduleName = $request->getModule();
		$viewer->assign('FAILED_FILE_PERMISSIONS', Install_Utils_Model::getFailedPermissionsFiles());
		$viewer->assign('PHP_INI_CURRENT_SETTINGS', Install_Utils_Model::getCurrentDirectiveValue());
		$viewer->assign('PHP_INI_RECOMMENDED_SETTINGS', Install_Utils_Model::getRecommendedDirectives());
		$viewer->assign('SYSTEM_PREINSTALL_PARAMS', Install_Utils_Model::getSystemPreInstallParameters());
		$viewer->assign('LANGUAGE_STRINGS', $this->getJSLanguageStrings($request));
		$viewer->view('Step3.tpl', $moduleName);
	}

	/**
	 * @return void
	 */
	public function Step4(Vtiger_Request $request) {
		$viewer = $this->getViewer($request);
		$moduleName = $request->getModule();
		$viewer->assign('CURRENCIES', Install_Utils_Model::getCurrencyList());

		require_once 'modules/Users/UserTimeZonesArray.php';
		$timeZone = new UserTimeZones();
		$viewer->assign('TIMEZONES', $timeZone->userTimeZones());

		$defaultParameters = Install_Utils_Model::getDefaultPreInstallParameters();
		$viewer->assign('DB_HOSTNAME', $defaultParameters['db_hostname']);
		$viewer->assign('DB_USERNAME', $defaultParameters['db_username']);
		$viewer->assign('DB_PASSWORD', $defaultParameters['db_password']);
		$viewer->assign('DB_NAME', $defaultParameters['db_name']);
		$viewer->assign('DB_ROOT_USER', $defaultParameters['db_root_user']);
		$viewer->assign('DB_ROOT_PASSWORD', $defaultParameters['db_root_password']);
		$viewer->assign('IS_CREATE_NEW_DB', $defaultParameters['is_create_new_db']);
		$viewer->assign('ADMIN_NAME', $defaultParameters['admin_name']);
		$viewer->assign('ADMIN_LASTNAME', $defaultParameters['admin_lastname']);
		$viewer->assign('ADMIN_PASSWORD', $defaultParameters['admin_password']);
		$viewer->assign('ADMIN_EMAIL', $defaultParameters['admin_email']);
                
		$runtime_configs = Vtiger_Runtime_Configs::getInstance();
		$password_regex = $runtime_configs->getValidationRegex('password_regex');
		$viewer->assign('PWD_REGEX', $password_regex);

		$viewer->assign('LANGUAGE_STRINGS', $this->getJSLanguageStrings($request));
		$viewer->view('Step4.tpl', $moduleName);
	}

	/**
	 * @return void
	 */
	public function Step5(Vtiger_Request $request) {
		set_time_limit(0); // Override default limit to let install complete.
		$viewer = $this->getViewer($request);
		$moduleName = $request->getModule();
		$requestData = $request->getAll();
		// インストーラの入力値はセッションの配列に貯める
		if (!isset($_SESSION['config_file_info']) || !is_array($_SESSION['config_file_info'])) {
			$_SESSION['config_file_info'] = array();
		}
		/** @var array<string, mixed> $configFileInfo */
		$configFileInfo = &$_SESSION['config_file_info'];

		foreach($requestData as $name => $value) {
			$configFileInfo[$name] = $value;
		}

		$rootUser = '';
		$rootPassword = '';

		$createDataBase = false;
		$createDB = $request->get('create_db');
		if($createDB == 'on') {
			$rootUser = $request->get('db_username');
			$rootPassword = $request->get('db_password');
			$createDataBase = true;
		}
		$authKey = $configFileInfo['authentication_key'] = md5(microtime());

		//PHP 5.5+ mysqli is favourable.
		$dbConnection = Install_Utils_Model::checkDbConnection(function_exists('mysqli_connect')?'mysqli':'mysql', $request->get('db_hostname'),
			$request->get('db_username'), $request->get('db_password'), $request->get('db_name'),
			$createDataBase, true, $rootUser, $rootPassword);

		/** @var string $httpHost */
		$httpHost = $_SERVER["HTTP_HOST"];
		/** @var string $serverName */
		$serverName = $_SERVER['SERVER_NAME'];
		/** @var string $serverPort */
		$serverPort = $_SERVER['SERVER_PORT'];
		/** @var string $requestUri */
		$requestUri = $_SERVER["REQUEST_URI"];
		$webRoot = ($httpHost) ? $httpHost:$serverName.':'.$serverPort;
		$webRoot .= $requestUri;

		$webRoot = str_replace( "index.php", "", $webRoot);
		$webRoot = (isset($_SERVER['HTTPS']) && !empty($_SERVER['HTTPS']) ? "https://":"http://").$webRoot;

		$configFileInfo['site_URL'] = $webRoot;
		$viewer->assign('SITE_URL', $webRoot);

		$configFileInfo['root_directory'] = getcwd().'/';

		$currencies = Install_Utils_Model::getCurrencyList();
		$currencyName = $request->get('currency_name');
		if(isset($currencyName)) {
			$configFileInfo['currency_code'] = $currencies[$currencyName][0];
			$configFileInfo['currency_symbol'] = $currencies[$currencyName][1];
		}
		$viewer->assign('DB_CONNECTION_INFO', $dbConnection);
		$viewer->assign('INFORMATION', $requestData);
		$viewer->assign('AUTH_KEY', $authKey);
		$viewer->assign('LANGUAGE_STRINGS', $this->getJSLanguageStrings($request));
		$viewer->view('Step5.tpl', $moduleName);
	}

	/**
	 * @return void
	 */
	public function Step6(Vtiger_Request $request) {
		// インストーラの入力値はセッションの配列に貯める
		if (!isset($_SESSION['config_file_info']) || !is_array($_SESSION['config_file_info'])) {
			$_SESSION['config_file_info'] = array();
		}
		/** @var array<string, mixed> $configFileInfo */
		$configFileInfo = &$_SESSION['config_file_info'];
		$moduleName = $request->getModule();
		$viewer = $this->getViewer($request);

		$viewer->assign('AUTH_KEY', $configFileInfo['authentication_key']);
		$viewer->assign('LANGUAGE_STRINGS', $this->getJSLanguageStrings($request));
		$viewer->view('Step6.tpl', $moduleName);
	}

	/**
	 * @return Vtiger_Response|null
	 */
	public function Step7(Vtiger_Request $request) {
		// インストーラの入力値はセッションの配列に貯める
		if (!isset($_SESSION['config_file_info']) || !is_array($_SESSION['config_file_info'])) {
			$_SESSION['config_file_info'] = array();
		}
		/** @var array<string, mixed> $configFileInfo */
		$configFileInfo = &$_SESSION['config_file_info'];
		$moduleName = $request->getModule();
		$webuiInstance = new Vtiger_WebUI();
		$isInstalled = $webuiInstance->isInstalled();
		if(!$isInstalled){
			if($configFileInfo['authentication_key'] != $request->get('auth_key')) {
				die(vtranslate('ERR_NOT_AUTHORIZED_TO_PERFORM_THE_OPERATION', $moduleName));
			}

			try {
				$this->sendSurvery();
			} catch(Exception $e) {
				// 握りつぶす
			}

			// Create configuration file
			/** @var array<string, string> $configParams インストーラの各ステップで $_SESSION に貯めたフォームの値 */
			$configParams = $_SESSION['config_file_info'];
			$configFile = new Install_ConfigFileUtils_Model($configParams);
			$configFile->createConfigFile();

			global $adb;
			$adb->resetSettings($configParams['db_type'], $configParams['db_hostname'], $configParams['db_name'], $configParams['db_username'], $configParams['db_password']);
			$adb->query('SET NAMES utf8mb4 COLLATE utf8mb4_general_ci');

			// Initialize and set up tables
			Install_InitSchema_Model::initialize();

			// Install all the available modules
//			Install_Utils_Model::installModules();
			Install_Utils_Model::initSchemas();

			Install_InitSchema_Model::upgrade();

			Install_Utils_Model::registerUser($request->get("myname"), $request->get("myemail"), $request->get("industry"));

			$viewer = $this->getViewer($request);
			$viewer->assign('PASSWORD', $configFileInfo['password']);
			$viewer->assign('APPUNIQUEKEY', $this->retrieveConfiguredAppUniqueKey());
			$viewer->assign('CURRENT_VERSION', $_SESSION['vtiger_version']);
			$viewer->assign('INDUSTRY', $request->get('industry'));

			// Custom Setup
			include_once('setup/Setup.php');

			$viewer->assign('LANGUAGE_STRINGS', $this->getJSLanguageStrings($request));
			$viewer->view('Step7.tpl', $moduleName);
			return null;
		}else{
			$response = new Vtiger_Response();
			$response->setResult(vtranslate('THIS_INSTANCE_IS_ALREADY_INSTALLED', $moduleName));
			return $response;
		}
	}

	// Helper function as configuration file is still not loaded.
	/**
	 * @return string
	 */
	protected function retrieveConfiguredAppUniqueKey() {
		include 'config.inc.php';
		/** @var string $application_unique_key config.inc.php で定義される */
		return $application_unique_key;
	}

	/**
	 * @return array<int|string, Vtiger_CssScript_Model>
	 */
	public function getHeaderCss(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$parentCSSScripts = parent::getHeaderCss($request);
		$styleFileNames = array(
			"~/layouts/v7/modules/$moduleName/resources/css/style.css",
		);
		$cssScriptInstances = $this->checkAndConvertCssStyles($styleFileNames);
		$headerCSSScriptInstances = array_merge($parentCSSScripts, $cssScriptInstances);
		return $headerCSSScriptInstances;
	}

	/**
	 * @return array<int|string, Vtiger_JsScript_Model>
	 */
	public function getHeaderScripts(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$parentScripts = parent::getHeaderScripts($request);
		$jsFileNames = array("modules.Vtiger.resources.List",
							 "modules.Vtiger.resources.Popup",
							 "modules.$moduleName.resources.Index");
		$jsScriptInstances = $this->checkAndConvertJsScripts($jsFileNames);
		$headerScriptInstances = array_merge($parentScripts, $jsScriptInstances);
		return $headerScriptInstances;
	}

	/**
	 * @return bool
	 */
	public function validateRequest(Vtiger_Request $request) { 
		return $request->validateWriteAccess(true); 
	}

	/**
	 * @return void
	 */
	private function sendSurvery() {
		$description = '';
		$reg_survey = $_REQUEST['reg_survey'];
		if(is_array($reg_survey)) {
			foreach($reg_survey as $s) {
				if (is_string($s)) {
					$description .= $s;
				}
				$description .= "\n";
			}
		} elseif (is_string($reg_survey)) {
			$description .= $reg_survey;
		}
		$params = array(
			'publicid'=>'fc9989a76a69c08efe8def5f9146ba68',
			'__vtrftk'=>'sid:c85da48991c82d74b3e4eb3f6aaa391ba6975846,1595809667',
			'name'=>'LBL_FR_INSTALLATION_SURVEY',
			'VTIGER_RECAPTCHA_PUBLIC_KEY'=>'RECAPTCHA PUBLIC KEY FOR THIS DOMAIN',
			'company'=>$_REQUEST['company'],
			'lastname'=>$_REQUEST['lastname'],
			'firstname'=>$_REQUEST['firstname'],
			'phone'=>$_REQUEST['phone'],
			'email'=>$_REQUEST['email'],
			'description'=>'LBL_F-RevoCRM_INSTALL_ENQUETE',
		);

		$ch = curl_init("https://tr.thinkingreed.co.jp/crm/modules/Webforms/capture.php");
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
		$response = curl_exec($ch);
		curl_close($ch);
	}
}
