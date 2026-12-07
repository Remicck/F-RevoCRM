<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

vimport('~~/vtlib/Vtiger/Package.php');

class Settings_ExtensionStore_Extension_Model extends Vtiger_Base_Model {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var string|null */
	public $description;

	/** @var string|null */
	protected $EXTENSIONSTORE_LOOKUP_URL = null;
	/** @var string|null */
	protected $siteURL = null;
	/** @var string|null */
	var $fileName;

	public function __construct() {
		parent::__construct();
		$this->EXTENSIONSTORE_LOOKUP_URL = 'https://marketplace.vtiger.com/api';
		global $site_URL;
		if (empty($site_URL)) {
			throw new Exception('Invalid configuration.');
		}
		$this->siteURL = $site_URL;
	}

	/**
	 * @return string|null
	 */
	public function getExtensionsLookUpUrl() {
		return $this->EXTENSIONSTORE_LOOKUP_URL;
	}

	/**
	 * @return string|null
	 */
	public function getExtensionsManagerUrl() {
		return $this->EXTENSIONSTORE_LOOKUP_URL;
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
		/** @var string $name identifier of the listing (API) or vtiger_language.name */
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
	 * @return string|null
	 */
	public function getDescription() {
		return $this->description;
	}

	/**
	 * Function to store the details of tracking
	 * @return bool true/false
	 */
	public function installTrackDetails() {
		return true;
	}

	/**
	 * Function to get package of this instance
	 * @return Vtiger_Package|false package object
	 */
	public function getPackage() {
		$packageModel = new Vtiger_Package();
		$moduleName = $packageModel->getModuleNameFromZip(self::getUploadDirectory().'/'.$this->getFileName());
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

		if ((Vtiger_Version::check($vtigerVersion, '>=') && $vtigerMaxVersion && Vtiger_Version::check($vtigerMaxVersion, '<')) || Vtiger_Version::check($vtigerVersion, '=')) {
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
		if ($moduleModel) {
			return true;
		} else if (self::getLanguageInstance($moduleName)) {
			return true;
		}
		return false;
	}

	/**
	 * @param string $lang
	 * @return false|Settings_ExtensionStore_Extension_Model
	 */
	public static function getLanguageInstance($lang) {
		$sql = 'SELECT id,name,prefix FROM vtiger_language WHERE name = ? OR prefix = ?';
		$db = PearDatabase::getInstance();
		$result = $db->pquery($sql, array($lang, $lang));
		if ($db->num_rows($result) > 0) {
			$instance = new self();
			/** @var array<string, string|null> $row num_rows > 0 なので行は必ずある */
			$row = $db->query_result_rowdata($result, 0);
			$instance->setData($row);
			return $instance;
		} else {
			return false;
		}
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
	 * Function to get instance by using id
	 * @param mixed $extensionId
	 * @param mixed $trial
	 * @param string|false $fileName
	 * @return Settings_ExtensionStore_Extension_Model|array{success: true, result: Settings_ExtensionStore_Extension_Model}|array{success: false, message: mixed}|false $extension Model
	 */
	public function getInstanceById($extensionId, $trial = false, $fileName = false) {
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
			$uploadFile = 'usermodule_'.time().'.zip';
			$uploadFileName = "$uploadDir/$uploadFile";
			checkFileAccess(self::getUploadDirectory());

			$response = $this->download($extensionId, $trial, $uploadFileName);
			if ($response && $response['success']) {
				$extensionModel = new self();
				$extensionModel->setId($extensionId)->setFileName($uploadFile);
				return array('success' => true, 'result' => $extensionModel);
			} else {
				return array('success' => false, 'message' => $response ? $response['message'] : null);
			}
		}
		return false;
	}

	/**
	 * Function to get max created on promotion
	 * @param string $type
	 * @param string $function
	 * @param string $field
	 * @return (array{success: true, response: mixed}|array{success: false, error: string})|null
	 */
	public function getMaxCreatedOn($type, $function, $field) {
		$connector = $this->getConnector();
		if ($connector) {
			$listings = $connector->getMaxCreatedOn($type, $function, $field);
			return $listings;
		}
		return null;
	}

	/**
	 * @return array{success: true, result: mixed}|array{success: false, error: string}|array{}
	 */
	public function getNews() {
		$news = array();
		$connector = $this->getConnector();
		if ($connector) {
			$news = $connector->getNews();
		}
		return $news;
	}

	/**
	 * Function to get all availible extensions
	 * @param int|string|null $id
	 * @param string $type
	 * @return array<string, Settings_ExtensionStore_Extension_Model>|array{success: false, message: mixed} list of extensions
	 */
	public function getListings($id = null, $type = 'Extension') {
		$extensionModelsList = array();
		$connector = $this->getConnector();
		if ($connector) {
			$listings = $connector->getListings($id, $type);

			if ($listings['success']) {
				$listings = $listings['response'];
				if (!is_array($listings))
					$listings = array($listings);
				foreach ($listings as $listing) {
					/** @var array{id: int|string, ...<string, mixed>} $listing listing JSON object of the marketplace API */
					$extensionModelsList[(string) $listing['id']] = $this->getInstanceFromArray($listing);
				}
			} else {
				return array('success' => false, 'message' => $listings['error']);
			}
		}
		return $extensionModelsList;
	}

	/**
	 * Function to get listings of extension id
	 * @param mixed $extensionId
	 * @return array<string, Settings_ExtensionStore_Extension_Model>|array{success: false, message: mixed}|null
	 */
	public function getExtensionListings($extensionId) {
		$extensionModelsList = array();
		$connector = $this->getConnector();
		if ($connector) {
			$listings = $connector->getListings($extensionId);
			if ($listings['success']) {
				/** @var array{id: int|string, ...<string, mixed>} $listing listing JSON object of the marketplace API */
				$listing = $listings['response'];
				$extensionModelsList[(string) $listing['id']] = $this->getInstanceFromArray($listing);
				return $extensionModelsList;
			} else {
				return array('success' => false, 'message' => $listings['error']);
			}
		}
		return null;
	}

	/**
	 * Function to download the file of this instance
	 * @param mixed $extensionId
	 * @param mixed $trial
	 * @param string $targetFileName
	 * @return array{success: true}|array{success: false, message: mixed}|false
	 */
	public function download($extensionId, $trial, $targetFileName) {
		$extensions = $this->getExtensionListings($extensionId);
		$extension = (is_array($extensions) && (is_int($extensionId) || is_string($extensionId))) ? ($extensions[$extensionId] ?? null) : null;
		if (!$extension instanceof Settings_ExtensionStore_Extension_Model) {
			throw new Exception('Extension not found');
		}
		/** @var string|null $downloadURL getInstanceFromArray() sets it only as URL string */
		$downloadURL = $extension->get('downloadURL');

		if ($trial) {
			$downloadURL = $downloadURL.'&mode=Trial';
		}
		if ($downloadURL) {
			$connector = $this->getConnector();
			if ($connector) {
				$response = $connector->download($downloadURL);
				if ($response['success']) {
					file_put_contents($targetFileName, $response['response']);
					return array('success' => true);
				} else {
					return array('success' => false, 'message' => $response['error']);
				}
			}
		}
		return false;
	}

	/**
	 * Function to get extensions based on search
	 * @param mixed $searchTerm search term
	 * @param mixed $searchType
	 * @return array<string, Settings_ExtensionStore_Extension_Model>|array{success: false, message: mixed} list of extensions
	 */
	public function findListings($searchTerm, $searchType) {
		$extensionModelsList = array();
		$connector = $this->getConnector();
		if ($connector) {
			$listings = $connector->findListings($searchTerm, $searchType);

			if ($listings['success']) {
				$listings = $listings['response'];
				if (!is_array($listings))
					$listings = array($listings);
				foreach ($listings as $listing) {
					/** @var array{id: int|string, ...<string, mixed>} $listing listing JSON object of the marketplace API */
					$extensionModelsList[(string) $listing['id']] = $this->getInstanceFromArray($listing);
				}
			} else {
				return array('success' => false, 'message' => $listings['error']);
			}
		}
		return $extensionModelsList;
	}

	/**
	 * @return string|null
	 */
	public function getExtensionTable() {
		$connector = $this->getConnector();
		if ($connector) {
			$tableName = $connector->getExtensionTable();
		} else {
			$tableName = null;
		}
		return $tableName;
	}

	/**
	 * Function to get registration status of user
	 * @return bool
	 */
	public function checkRegistration() {
		$tableName = $this->getExtensionTable();
		$db = PearDatabase::getInstance();
		$result = $db->pquery('SELECT 1 FROM '.$tableName, array());
		if ($db->num_rows($result)) {
			return true;
		}
		return false;
	}

	/**
	 * @return string|null
	 */
	public function getSessionIdentifier() {
		$connector = $this->getConnector();
		if ($connector) {
			return $connector->getSessionIdentifier();
		}
		return null;
	}

	/**
	 * Function to get password status of extension store
	 * @return bool
	 */
	public function passwordStatus() {
		$tableName = $this->getExtensionTable();
		$db = PearDatabase::getInstance();
		$result = $db->pquery('SELECT password FROM '.$tableName, array());
		if ($db->query_result($result, 0, 'password')) {
			return true;
		}
		return false;
	}

	/**
	 * Function to registered user name for market place
	 * @return string|false
	 */
	public function getRegisteredUser() {
		$tableName = $this->getExtensionTable();
		$db = PearDatabase::getInstance();
		$result = $db->pquery('SELECT username FROM '.$tableName, array());
		$userName = $db->query_result($result, 0, 'username');
		if ($userName !== null && strlen($userName)) {
			return $userName;
		}
		return false;
	}

	/**
	 * Function to register user for extension store
	 * @param array<string, mixed> $options
	 * @return (array{success: true, result: mixed}|array{success: false, error: string})|null
	 */
	public function signup($options) {
		$connector = $this->getConnector();
		if ($connector) {
			$response = $connector->signUp($options['emailAddress'], $options['password'], $options['confirmPassword'], $options['firstName'], $options['lastName'], $options['companyName']);
			return $response;
		}
		return null;
	}

	/**
	 * Function to Logout from extension store
	 * @return void
	 */
	public function logoutMarketPlace(Vtiger_Request $request) {
		$sql = 'DELETE FROM vtiger_extnstore_users';
		$db = PearDatabase::getInstance();
		$db->pquery($sql, array());
	}

	/**
	 * Function to login user to extension store
	 * @param array<string, mixed> $options
	 * @return (array{success: true, result: mixed}|array{success: false, error: string})|null
	 */
	public function login($options) {
		$connector = $this->getConnector();
		if ($connector) {
			$response = $connector->login($options['emailAddress'], $options['password'], $options['savePassword']);
			return $response;
		}
		return null;
	}

	/**
	 * Funstion to get customer reviews based on extension id
	 * @param mixed $extensionId
	 * @return mixed
	 */
	public function getCustomerReviews($extensionId) {
		$connector = $this->getConnector();
		if ($connector) {
			$response = $connector->getCustomerReviews($extensionId);
			return $response;
		}
		return null;
	}

	/**
	 * Function to post customer reviews
	 * @param mixed $listing
	 * @param mixed $comment
	 * @param mixed $rating
	 * @return (array{success: true, result: mixed}|array{success: false, error: string})|null
	 */
	public function postReview($listing, $comment, $rating) {
		$connector = $this->getConnector();
		if ($connector) {
			$response = $connector->postReview($listing, $comment, $rating);
			return $response;
		}
		return null;
	}

	/**
	 * Function to get screen shots of given extension
	 * @param mixed $extensionId
	 * @return array<string, Settings_ExtensionStore_Extension_Model>|null
	 */
	public function getScreenShots($extensionId) {
		$screenShotListings = array();
		$connector = $this->getConnector();
		if ($connector) {
			/** @var array<int|string, array{id: int|string, ...<string, mixed>}> $listings screenshot JSON objects of the marketplace API */
			$listings = $connector->getScreenShots($extensionId);
			foreach ($listings as $listing) {
				$screenShotListings[(string) $listing['id']] = $this->getInstanceFromScreenShotArray($listing);
			}
			return $screenShotListings;
		}
		return null;
	}

	/**
	 * Function to verify extension purchase
	 * @param string $listingName
	 * @return bool|null
	 */
	public function verifyPurchase($listingName) {
		$connector = $this->getConnector();
		if ($connector) {
			$response = $connector->verifyPurchase($listingName);
			if ($response == 1) {
				return true;
			}
			return false;
		}
		return null;
	}

	/**
	 * Function to get listing author information
	 * @param mixed $extensionId
	 * @return mixed
	 */
	public function getListingAuthor($extensionId) {
		$connector = $this->getConnector();
		if ($connector) {
			$authorInfo = $connector->getListingAuthor($extensionId);
			return $authorInfo;
		}
		return null;
	}

	/**
	 * Function to get customer profile details
	 * @return mixed
	 */
	public function getProfile() {
		$connector = $this->getConnector();
		if ($connector) {
			$customerInfo = $connector->getProfile();
			return $customerInfo;
		}
		return null;
	}

	/**
	 * Function to get instance by using XML node
	 * @param array<string, mixed> $listing listing JSON object of the marketplace API
	 * @return Settings_ExtensionStore_Extension_Model $extensionModel
	 */
	public function getInstanceFromArray($listing) {
		$extensionModel = new self();

		foreach ($listing as $key => $value) {
			switch ($key) {
				case 'name'			:	$key = 'label';				break;
				case 'identifier'	:	$key = 'name';				break;
				case 'version'		:	$key = 'pkgVersion';		break;
				case 'minrange'		:	$key = 'vtigerVersion';		break;
				case 'maxrange'		:	$key = 'vtigerMaxVersion';	break;
				case 'CustomerId'	:	$key = 'publisher';			break;
				case 'approvedon'	:	$key = 'pubDate';			break;
				case 'price'		:	if (!$value) {
											$value = 'Free';
										}
										break;
				case 'ListingFileId':	if ($value) {
											/** @var int|string $value file id of the listing (API) */
											$key = 'downloadURL';
											$value = $this->getExtensionsLookUpUrl().'/customer/listingfiles?id='.$value;
										}
										break;
				case 'thumbnail'	:	if ($value) {
											/** @var string $value image file name (API) */
											$key = 'thumbnailURL';
											$value = str_replace('api', "_listingimages/$value", (string) $this->getExtensionsLookUpUrl());
										}
										break;
				case 'banner'		:	if ($value) {
											/** @var string $value image file name (API) */
											$key = 'bannerURL';
											$value = str_replace('api', "_listingimages/$value", (string) $this->getExtensionsLookUpUrl());
										}
										break;
				case 'description'	:	if ($value) {
											/** @var string $value description of the listing (Markdown, API) */
											$markDownInstance = new Michelf\Markdown();
											$value = $markDownInstance->transform($value);
										}
			}
			$extensionModel->set($key, $value);
		}

		$label = $extensionModel->get('label');
		if (!$label) {
			$extensionModel->set('label', $extensionModel->getName());
		}

		$moduleModel = self::getModuleFromExtnName($extensionModel->getName());
		if ($moduleModel && $moduleModel->get('extnType') == 'language') {
			$trial = $extensionModel->get('trial');
			$moduleModel->set('trial', $trial);
		}
		$extensionModel->set('moduleModel', $moduleModel);
		return $extensionModel;
	}

	/**
	 * @param string $extnName
	 * @return Vtiger_Module_Model|false
	 */
	public static function getModuleFromExtnName($extnName) {
		$moduleModel = Vtiger_Module_Model::getInstance($extnName);
		if ($moduleModel) {
			$moduleModel->set('extnType', 'module');
		}
		if (!$moduleModel) {
			if (self::getLanguageInstance($extnName)) {
				$moduleModel = new Vtiger_Module_Model();
				$moduleModel->set('name', $extnName);
				$moduleModel->set('isentitytype', false);
				$moduleModel->set('extnType', 'language');
			}
		}
		return $moduleModel;
	}

	/**
	 * Function to get instance by using XML node
	 * @param array<string, mixed> $listing screenshot JSON object of the marketplace API
	 * @return Settings_ExtensionStore_Extension_Model $extensionModel
	 */
	public function getInstanceFromScreenShotArray($listing) {
		$extensionModel = new self();

		foreach ($listing as $key => $value) {
			switch ($key) {
				case 'location':
					if ($value) {
						/** @var string $value image file name (API) */
						$key = 'screenShotURL';
						$value = str_replace('api', "_listingimages/$value", (string) $this->getExtensionsLookUpUrl());
					}
					break;
			}
			$extensionModel->set($key, $value);
		}
		return $extensionModel;
	}

	/**
	 * @param int|string $customerId
	 * @return (array{success: true, result: mixed}|array{success: false, error: string})|null
	 */
	public function getCustomerDetails($customerId) {
		$connector = $this->getConnector();
		if ($connector) {
			$customerInfo = $connector->getCustomerDetails($customerId);
			return $customerInfo;
		}
		return null;
	}

	/**
	 * Function to insert card details of registered user
	 * @param mixed $number
	 * @param mixed $expmonth
	 * @param mixed $expyear
	 * @param mixed $cvc
	 * @return (array{success: true, result: mixed}|array{success: false, error: string})|null
	 */
	public function createCard($number, $expmonth, $expyear, $cvc) {
		$connector = $this->getConnector();
		if ($connector) {
			$response = $connector->createCard($number, $expmonth, $expyear, $cvc);
			return $response;
		}
		return null;
	}

	/**
	 * Function to update card details of registered user
	 * @param mixed $number
	 * @param mixed $expmonth
	 * @param mixed $expyear
	 * @param mixed $cvc
	 * @param mixed $customerId
	 * @return (array{success: true, result: mixed}|array{success: false, error: string})|null
	 */
	public function updateCard($number, $expmonth, $expyear, $cvc, $customerId) {
		$connector = $this->getConnector();
		if ($connector) {
			$response = $connector->updateCard($number, $expmonth, $expyear, $cvc, $customerId);
			return $response;
		}
		return null;
	}

	/**
	 * Function to get card details of customer
	 * @param mixed $cardId
	 * @return mixed
	 */
	public function getCardDetails($cardId) {
		$connector = $this->getConnector();
		if ($connector) {
			$response = $connector->getCardDetails($cardId);
			return $response;
		}
		return null;
	}

	/**
	 * @return Settings_ExtensionStore_Extension_Model
	 */
	public static function getInstance() {
		return new self();
	}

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
	 * @param int|string $extensionId
	 * @param string $extensionName
	 * @return string
	 */
	public function getLocationUrl($extensionId, $extensionName) {
		global $current_user;

		if (is_admin($current_user)) {
			return 'index.php?module=ExtensionStore&parent=Settings&view=ExtensionStore&mode=detail&extensionId='.$extensionId.'&extensionName='.$extensionName;
		} else {
			return 'https://marketplace.vtiger.com/app/listings?id='.$extensionId;
		}
	}

	/**
	 * @param array<string, mixed> $options
	 * @return array{success: true, result: mixed}|array{success: false, error: string}
	 */
	public function forgotPassword($options) {
		$emailAddress = $options['emailAddress'];
		if (filter_var($emailAddress, FILTER_VALIDATE_EMAIL)) {
			$connector = $this->getConnector();
			if ($connector) {
				$response = $connector->forgotPassword($emailAddress);
				return $response;
			}
		}
		return array('success' => false, 'error' => 'Invalid EmailAddress!');
	}

	 /**
	  * @return Settings_ExtensionStore_ExtnStore_Connector|null
	  */
	 public function getConnector() {
		$connector = null;
		$url = $this->getExtensionsLookUpUrl();
		if ($url) {
			$connector = Settings_ExtensionStore_ExtnStore_Connector::getInstance($url);
		}
		return $connector;
	}

}
