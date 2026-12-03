<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

vimport('~~/vtlib/Vtiger/Net/Client.php');
vimport('~~/vtlib/Vtiger/Package.php');

class Settings_ModuleManager_Extension_Model extends Vtiger_Base_Model {

	/** @var string|false */
	STATIC $EXTENSION_LOOKUP_URL = false;
	/** @var string|false */
	STATIC $EXTENSION_MANAGER_URL= false;

	/** @var string|null */
	var $fileName;

	/**
	 * @param bool $isChild
	 * @return string
	 */
	public static function getUploadDirectory($isChild = false) {
		$uploadDir = 'test/vtlib';
		if ($isChild) {
			$uploadDir = '../'.$uploadDir;
		}
		return $uploadDir;
	}

	/**
	 * @return string|false
	 */
	public static function getExtensionsLookUpUrl() {
		return self::$EXTENSION_LOOKUP_URL;
	}

	/**
	 * @return string|false
	 */
	public static function getExtensionsManagerUrl() {
		return self::$EXTENSION_MANAGER_URL;
	}

	/**
	 * Function to set id for this instance
	 * @param mixed $extensionId
	 * @return $this
	 */
	public function setId($extensionId) {
		$this->set('id', $extensionId);
		return $this;
	}

	/**
	 * Function to set file name for this instance
	 * @param string $fileName
	 * @return $this
	 */
	public function setFileName($fileName) {
		$this->fileName = $fileName;
		return $this;
	}

	/**
	 * Function to get Id of this instance
	 * @return mixed id
	 */
	public function getId() {
		return $this->get('id');
	}

	/**
	 * Function to get name of this instance
	 * @return string module name
	 */
	public function getName() {
		/** @var string $name name of the extension (XML of the extension list) */
		$name = $this->get('name');
		return $name;
	}

	/**
	 * Function to get file name of this instance
	 * @return string|null file name
	 */
	public function getFileName() {
		return $this->fileName;
	}

	/**
	 * Function to get package of this instance
	 * @return Vtiger_Package|false package object
	 */
	public function getPackage() {
		$packageModel = new Vtiger_Package();
		$moduleName = $packageModel->getModuleNameFromZip(self::getUploadDirectory(). '/' .$this->getFileName());
		if ($moduleName) {
			return $packageModel;
		}
		return false;
	}

	/**
	 * Function to check whether it is compatible with vtiger or not
	 * @return bool true/false
	 */
	public function isVtigerCompatible() {
		vimport('~~/vtlib/Vtiger/Version.php');
		$vtigerVersion = $this->get('vtigerVersion');
		$vtigerMaxVersion = $this->get('vtigerMaxVersion');

		if ((Vtiger_Version::check($vtigerVersion, '>=') && $vtigerMaxVersion && Vtiger_Version::check($vtigerMaxVersion, '<'))
				|| Vtiger_Version::check($vtigerVersion, '=')) {
			return true;
		}
		return false;
	}

	/**
	 * Function to check whether the module is already exists or not
	 * @return true|false
	 */
	public function isAlreadyExists() {
		$moduleName = $this->getName();
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
		if($moduleModel) {
			return true;
		}
		return false;
	}

	/**
	 * Function to check whether the module is upgradable or not
	 * @return mixed
	 */
	public function isUpgradable() {
		$moduleName = $this->getName();
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
		if ($moduleModel) {
			if ($moduleModel->get('version') < $this->get('pkgVersion')) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Function to store the details of tracking
	 * @return bool true/false
	 */
	public function installTrackDetails() {
		$currentUserModel = Users_Record_Model::getCurrentUserModel();

		$client = new Vtiger_Net_Client(self::getExtensionsManagerUrl() . '/api.php');
		$client->setHeaders(array('Referer' => vglobal('site_URL')));

		$params['operation'] = 'extensionTrack';
		$params['extensionid'] = $this->getId();
		$params['email'] = $currentUserModel->get('email1');
		$params['lname'] = $currentUserModel->get('last_name');
		$params['fname'] = $currentUserModel->get('first_name');

		$client->doGet($params);
		return true;
	}

	/**
	 * Function to get instance by using XML node
	 * @param SimpleXMLElement $extensionXMLNode DOM> $extensionXMLNode
	 * @return Settings_ModuleManager_Extension_Model $extensionModel
	 */
	public static function getInstanceFromXMLNodeObject($extensionXMLNode) {
		$extensionModel = new self();
		$objectProperties = get_object_vars($extensionXMLNode);

		foreach($objectProperties as $propertyName => $propertyValue) {
			$propertyValue = (string)$propertyValue;
			if ($propertyName === 'description') {
				$propertyValue = nl2br(str_replace(array('<','>'), array('&lt;', '&gt;'), (string) br2nl(trim($propertyValue))));
			}
			$extensionModel->set($propertyName, $propertyValue);
		}

		$label = $extensionModel->get('label');
		if (!$label) {
			$extensionModel->set('label', $extensionModel->getName());
		}
		return $extensionModel;
	}

	/**
	 * Function to get instance by using id
	 * @param int|string $extensionId
	 * @param string|false $fileName
	 * @return Settings_ModuleManager_Extension_Model|false $extension Model
	 */
	public static function getInstanceById($extensionId, $fileName = false) {
		$uploadDir = self::getUploadDirectory();
		if ($fileName) {
			if (is_dir($uploadDir)) {
				$uploadFileName = "$uploadDir/$fileName";
				checkFileAccess(self::getUploadDirectory());

				$extensionModel = new self();
				$extensionModel->setId($extensionId)->setFileName($fileName);
				return $extensionModel;
			}
		} else {
			if (!is_dir($uploadDir)) {
				mkdir($uploadDir);
			}
			$uploadFile = 'usermodule_'. time() . '.zip';
			$uploadFileName = "$uploadDir/$uploadFile";
			checkFileAccess(self::getUploadDirectory());

			$packageAvailable = Settings_ModuleManager_Extension_Model::download($extensionId, $uploadFileName);
			if ($packageAvailable) {
				$extensionModel = new self();
				$extensionModel->setId($extensionId)->setFileName($uploadFile);
				return $extensionModel;
			}
		}
		return false;
	}

	/**
	 * Function to get all availible extensions
	 * @return array<string, Settings_ModuleManager_Extension_Model> list of extensions <Settings_ModuleManager_Extension_Model>
	 */
	public static function getAll() {
		$extensionModelsList = array();
		$extensionLookUpUrl = self::getExtensionsLookUpUrl();
		if ($extensionLookUpUrl) {
			$clientModel = new Vtiger_Net_Client($extensionLookUpUrl);
			$xmlContent = $clientModel->doGet();

			if ($xmlContent && !stripos($xmlContent, "<?xml")) {
				$extensionsXML = simplexml_load_string($xmlContent);
				if ($extensionsXML && $extensionsXML->extension) {
					foreach ($extensionsXML->extension as $extensionXMLNode) {
						$extensionModelsList[(string) ($extensionXMLNode->id)] = self::getInstanceFromXMLNodeObject($extensionXMLNode);
					}
				}
			}
		}
		return $extensionModelsList;
	}

	/**
	 * Function to download the file of this instance
	 * @param int|string $extensionId
	 * @param string $targetFileName
	 * @return bool true/false
	 */
	public static function download($extensionId, $targetFileName) {
		$extensions = self::getAll();
		$extension = $extensions[$extensionId] ?? null;
		if ($extension === null) {
			throw new Exception('Extension not found');
		}
		$downloadURL = $extension->get('downloadURL');

		if ($downloadURL) {
			$clientModel = new Vtiger_Net_Client($downloadURL);
			file_put_contents($targetFileName, $clientModel->doGet());
			return true;
		}
		return false;
	}
}