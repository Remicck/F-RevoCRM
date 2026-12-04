<?php
/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

vimport('~~/modules/WSAPP/synclib/connectors/TargetConnector.php');
require_once 'vtlib/Vtiger/Net/Client.php';

/**
 * @phpstan-import-type GoogleContactEntry from Google_Contacts_Model
 */
Class Google_Contacts_Connector extends WSAPP_TargetConnector {

	/** @var Google_Oauth2_Connector|null|bool 認可できなかったときは null */
	protected $apiConnection;
	/** @var numeric-string|null Google が返した件数 */
	protected $totalRecords;
	/** @var int|null */
	protected $createdRecords;
	/** @var int */
	protected $maxResults = 100;

	const CONTACTS_URI = 'https://www.google.com/m8/feeds/contacts/default/full';

	const CONTACTS_GROUP_URI = 'https://www.google.com/m8/feeds/groups/default/full';

	const CONTACTS_BATCH_URI = 'https://www.google.com/m8/feeds/contacts/default/full/batch';

	const USER_PROFILE_INFO = 'https://www.googleapis.com/oauth2/v1/userinfo';

	/** @var array<string, string> 接頭辞 => XML 名前空間 */
	protected $NS = array(
		'gd' => 'http://schemas.google.com/g/2005',
		'gContact' => 'http://schemas.google.com/contact/2008',
		'batch' => 'http://schemas.google.com/gdata/batch'
	);

	/** @var string */
	protected $apiVersion = '3.0';

	/** @var array{title: string, entry?: list<string|array{id: string, title: string}>}|null */
	private $groups = null;

	/** @var string|null */
	private $selectedGroup = null;

	/** @var array<string, array{google_field_name: string|null, google_field_type: string|null, google_custom_label: string|null}>|null */
	private $fieldMapping = null;

	/** @var positive-int */
	private $maxBatchSize = 100;

	/** @var array<string, array{name: string, types?: list<string>}> vtiger の項目 => Google の項目 */
	protected $fields = array(
		'salutationtype' => array(
				'name' => 'gd:namePrefix'
			),
		'firstname' => array(
				'name' => 'gd:givenName'
			),
		'lastname' => array(
				'name' => 'gd:familyName'
			),
		'title' => array(
				'name' => 'gd:orgTitle'
			),
		'organizationname' => array(
				'name' => 'gd:orgName'
			),
		'birthday' => array(
				'name' => 'gContact:birthday'
			),  
		'email' => array(
			'name' => 'gd:email',
			'types' => array('home','work','custom')
			),
		'phone' => array(
			'name' => 'gd:phoneNumber',
			'types' => array('mobile','home','work','main','work_fax','home_fax','pager','custom')
			),
		'address' => array(
			'name' => 'gd:structuredPostalAddress',
			'types' => array('home','work','custom')
		),
		'date' => array(
			'name' => 'gContact:event',
			'types' => array('anniversary','custom')
		),
		'description' => array(
			'name' => 'content'
		),
		'custom' => array(
			'name' => 'gContact:userDefinedField'
		),
		'url' => array(
			'name' => 'gContact:website',
			'types' => array('profile','blog','home-page','work','custom')
		)
	);

	/**
	 * @param Google_Oauth2_Connector|null|bool $oauth2Connection
	 */
	public function __construct($oauth2Connection) {
		$this->apiConnection = $oauth2Connection;
	}

	/**
	 * 認可済みの接続。認可できなかったとき（null・FALSE を渡されたとき）に API を呼ぶと、
	 * 元々 null などのメソッド呼び出しで Error になっていた。同じ Error の種類で止める。
	 * @return Google_Oauth2_Connector
	 */
	private function getApiConnection() {
		if(!$this->apiConnection instanceof Google_Oauth2_Connector) {
			throw new Error('Google OAuth2 connection is not available');
		}
		return $this->apiConnection;
	}

	/**
	 * 期限切れならアクセストークンを更新してから、Authorization ヘッダーの値を返す
	 * （トークンが無いときは元の処理と同じく空文字を連結した値）
	 * @return string
	 */
	private function getAuthorizationHeader() {
		$apiConnection = $this->getApiConnection();
		if($apiConnection->isTokenExpired()) $apiConnection->refreshToken();
		return ($apiConnection->token['access_token']['token_type'] ?? '') . ' ' . 
			   ($apiConnection->token['access_token']['access_token'] ?? '');
	}

	/**
	 * Google へ送る vtiger のレコード（WSAPP_VtigerConnector が取得した webservice 形式）の項目の値
	 * @param WSAPP_SyncRecordModel $entity
	 * @param string $fieldName
	 * @return string|null
	 */
	private function getEntityFieldValue($entity, $fieldName) {
		// webservice 形式の項目の値は文字列（項目が無いときは null）
		/** @var string|null $value */
		$value = $entity->get($fieldName);
		return $value;
	}

	/**
	 * Get the name of the Google Connector
	 * @return string
	 */
	public function getName() {
		return 'GoogleContacts';
	}

	/**
	 * Function to get Fields
	 * @return array<string, array{name: string, types?: list<string>}>
	 */
	public function getFields() {
		return $this->fields;
	}

	/**
	 * Function to get the mapped value
	 * @template T
	 * @param array<int|string, T> $valueSet
	 * @param array{google_field_name: string|null, google_field_type: string|null, google_custom_label: string|null} $mapping
	 * @return T|null
	 */
	public function getMappedValue($valueSet,$mapping) {
		$key = $mapping['google_field_type'];
		if($key == 'custom')
			$key = $mapping['google_custom_label'];
		return $valueSet[decode_html((string) $key)];
	}

	/**
	 * Function to get field value of google field
	 * @param array{google_field_name: string|null, google_field_type: string|null, google_custom_label: string|null} $googleFieldDetails
	 * @param Google_Contacts_Model $googleRecord
	 * @param Users_Record_Model $user
	 * @return mixed
	 */
	public function getGoogleFieldValue($googleFieldDetails, $googleRecord, $user) {
		$googleFieldValue = '';
		switch ($googleFieldDetails['google_field_name']) {
			case 'gd:namePrefix' : 
				$googleFieldValue = $googleRecord->getNamePrefix();
				break;
			case 'gd:givenName' : 
				$googleFieldValue = $googleRecord->getFirstName();
				break;
			case 'gd:familyName' : 
				$googleFieldValue = $googleRecord->getLastName();
				break;
			case 'gd:orgTitle' : 
				$googleFieldValue = $googleRecord->getTitle();
				break;
			case 'gd:orgName' : 
				$googleFieldValue = $googleRecord->getAccountName($user->id);
				break;
			case 'gContact:birthday' : 
				$googleFieldValue = $googleRecord->getBirthday();
				break;
			case 'gd:email' : 
				$emails = $googleRecord->getEmails();
				$googleFieldValue = $this->getMappedValue($emails, $googleFieldDetails);
				break;
			case 'gd:phoneNumber' : 
				$phones = $googleRecord->getPhones();
				$googleFieldValue = $this->getMappedValue($phones, $googleFieldDetails);
				break;
			case 'gd:structuredPostalAddress' : 
				$addresses = $googleRecord->getAddresses();
				$googleFieldValue = $this->getMappedValue($addresses, $googleFieldDetails);
				break;
			case 'content' : 
				$googleFieldValue = $googleRecord->getDescription();
				break;
			case 'gContact:userDefinedField' : 
				$userDefinedFields = $googleRecord->getUserDefineFieldsValues();
				$googleFieldValue = $this->getMappedValue($userDefinedFields, $googleFieldDetails);
				break;
			case 'gContact:website' : 
				$websites = $googleRecord->getUrlFields();
				$googleFieldValue = $this->getMappedValue($websites, $googleFieldDetails);
				break;
		}
		return $googleFieldValue;
	}

	/**
	 * Tarsform Google Records to Vtiger Records
	 * @param array<Google_Contacts_Model> $targetRecords 
	 * @param Users_Record_Model|false $user
	 * @return list<WSAPP_SyncRecordModel> tranformed Google Records
	 */
	public function transformToSourceRecord($targetRecords, $user = false) {
		$entity = array();
		$contacts = array();

		if(!isset($this->fieldMapping)) {
			$this->fieldMapping = Google_Utils_Helper::getFieldMappingForUser($user);
		}

		foreach ($targetRecords as $googleRecord) {
			if ($googleRecord->getMode() != WSAPP_SyncRecordModel::WSAPP_DELETE_MODE) {
				if(!$user) $user = Users_Record_Model::getCurrentUserModel();

				$entity = Vtiger_Functions::getMandatoryReferenceFields('Contacts');
				$entity['assigned_user_id'] = vtws_getWebserviceEntityId('Users', $user->id);

				foreach($this->fieldMapping as $vtFieldName => $googleFieldDetails) {
					$googleFieldValue = $this->getGoogleFieldValue($googleFieldDetails, $googleRecord, $user);
					if($vtFieldName == 'mailingaddress') {
						// 住所（Google_Contacts_Model::getAddresses() の 1 件。その種別の住所が無いときは null）
						/** @var array{street: string|null, pobox: string|null, postcode: string|null, city: string|null, region: string|null, country: string|null, formattedAddress: string|null}|null $address */
						$address = $googleFieldValue;
						$entity['mailingstreet'] = $address['street'] ?? null;
						$entity['mailingpobox'] = $address['pobox'] ?? null;
						$entity['mailingcity'] = $address['city'] ?? null;
						$entity['mailingstate'] = $address['region'] ?? null;
						$entity['mailingzip'] = $address['postcode'] ?? null;
						$entity['mailingcountry'] = $address['country'] ?? null;
						if(empty($entity['mailingstreet'])) {
							$entity['mailingstreet'] = $address['formattedAddress'] ?? null;
						}
					} else if($vtFieldName == 'otheraddress') {
						/** @var array{street: string|null, pobox: string|null, postcode: string|null, city: string|null, region: string|null, country: string|null, formattedAddress: string|null}|null $address */
						$address = $googleFieldValue;
						$entity['otherstreet'] = $address['street'] ?? null;
						$entity['otherpobox'] = $address['pobox'] ?? null;
						$entity['othercity'] = $address['city'] ?? null;
						$entity['otherstate'] = $address['region'] ?? null;
						$entity['otherzip'] = $address['postcode'] ?? null;
						$entity['othercountry'] = $address['country'] ?? null;
						if(empty($entity['otherstreet'])) {
							$entity['otherstreet'] = $address['formattedAddress'] ?? null;
						}
					} else {
						$entity[$vtFieldName] = $googleFieldValue;
					}
				}

				if (empty($entity['lastname'])) {
					if (!empty($entity['firstname'])) {
						$entity['lastname'] = $entity['firstname'];
					} else if(empty($entity['firstname']) && !empty($entity['email'])) {
						$entity['lastname'] = $entity['email'];
					} else if( !empty($entity['mobile']) || !empty($entity['mailingstreet'])) {
						$entity['lastname'] = 'Google Contact';
					} else {
						continue;
					}
			   }
			}
			$contact = $this->getSynchronizeController()->getSourceRecordModel($entity);

			$contact = $this->performBasicTransformations($googleRecord, $contact);
			$contact = $this->performBasicTransformationsToSourceRecords($contact, $googleRecord);
			$contacts[] = $contact;
		}
		return $contacts;
	}

	/**
	 * Pull the contacts from google
	 * @param WSAPP_SyncStateModel $SyncState
	 * @param Users_Record_Model|false $user
	 * @return array<string, Google_Contacts_Model> google Records
	 */
	public function pull($SyncState, $user = false) {
		return $this->getContacts($SyncState, $user);
	}

	/**
	 * Helper to send http request using NetClient
	 * @param string $url
	 * @param array<string, string> $headers
	 * @param array<string, mixed>|string $params クエリ、または送信する本文（XML）
	 * @param string $method
	 * @return string|false|null 応答の本文（失敗したときは false）
	 */
	protected function fireRequest($url,$headers,$params=array(),$method='POST') {
		$httpClient = new Vtiger_Net_Client($url);
		if(count($headers)) $httpClient->setHeaders($headers);
		$response = null;
		switch ($method) {
			case 'POST': 
				$response = $httpClient->doPost($params);
				break;
			case 'GET': 
				$response = $httpClient->doGet($params);
				break;
		}
		return $response;
	}

	/**
	 * @param array<string, mixed> $query
	 * @return string|false|null 応答の本文（JSON）
	 */
	function fetchContactsFeed($query) {
		$query['alt'] = 'json';
		$headers = array(
			'GData-Version' => $this->apiVersion,
			'Authorization' => $this->getAuthorizationHeader(),
		);
		$response = $this->fireRequest(self::CONTACTS_URI, $headers, $query, 'GET');
		return $response;
	}

	/**
	 * @param array<string, mixed> $query
	 * @return array{'openSearch$totalResults': array{'$t': numeric-string}, entry?: list<GoogleContactEntry>}
	 */
	function getContactListFeed($query) {
		$feed = $this->fetchContactsFeed($query);
		// 連絡先の一覧（GData の JSON。連絡先が無いときは entry が無い）
		/** @var array{feed: array{'openSearch$totalResults': array{'$t': numeric-string}, entry?: list<GoogleContactEntry>}} $decoded_feed */
		$decoded_feed = json_decode((string) $feed,true);
		return $decoded_feed['feed'];
	}

	/**
	 * @param string $date
	 * @return string
	 */
	function googleFormat($date) {
		return str_replace(' ', 'T', $date);
	}

	/**
	 * Pull the contacts from google
	 * @param WSAPP_SyncStateModel $SyncState
	 * @param Users_Record_Model|false $user
	 * @return array<string, Google_Contacts_Model> google Records
	 */
	public function getContacts($SyncState, $user = false) {
		if(!$user) $user = Users_Record_Model::getCurrentUserModel();
		$query = array(
			'max-results' => $this->maxResults,
			'start-index' => 1,
			'orderby' => 'lastmodified',
			'sortorder' => 'ascending',
		);
		if(!isset($this->selectedGroup))
			$this->selectedGroup = Google_Utils_Helper::getSelectedContactGroupForUser($user);

		if($this->selectedGroup != '' && $this->selectedGroup != 'all') {
			if($this->selectedGroup == 'none') return array();
			if(!isset($this->groups)) {
				$this->groups = $this->pullGroups(TRUE);
			}
			// グループが 1 つも無いと entry が無い（元は in_array(null) で TypeError になっていた）
			if(in_array($this->selectedGroup, $this->groups['entry'] ?? array()))
				$query['group'] = $this->selectedGroup;
			else
				return array();
		}

		if (Google_Utils_Helper::getSyncTime('Contacts', $user)) {
			$query['updated-min'] = $this->googleFormat(Google_Utils_Helper::getSyncTime('Contacts', $user));
			$query['showdeleted'] = 'true';
		}

		$feed = $this->getContactListFeed($query);

		$this->totalRecords = $feed['openSearch$totalResults']['$t'];
		$contactRecords = array();
		// 更新された連絡先が無いと entry が無い（元は count(null) で TypeError になっていた）
		$feedEntries = $feed['entry'] ?? array();
		if (count($feedEntries) > 0) {
			$lastEntry = end($feedEntries);
			$maxModifiedTime = date('Y-m-d H:i:s', strtotime(Google_Contacts_Model::vtigerFormat($lastEntry['updated']['$t'])) + 1);
			if ($this->totalRecords > $this->maxResults) {
				if (!Google_Utils_Helper::getSyncTime('Contacts', $user)) {
					$query['updated-min'] = $this->googleFormat(date('Y-m-d H:i:s', (int) strtotime(Google_Contacts_Model::vtigerFormat($lastEntry['updated']['$t']))));
					$query['start-index'] = $this->maxResults;
				}
				if($this->selectedGroup != '' && $this->selectedGroup != 'all') {
					$query['group'] = $this->selectedGroup;
				}
				$query['max-results'] = (5000);
				$query['updated-max'] = $this->googleFormat($maxModifiedTime);
				$extendedFeed = $this->getContactListFeed($query);
				if(isset($extendedFeed['entry'])) {
					$contactRecords = array_merge($feedEntries, $extendedFeed['entry']);
				} else {
					$contactRecords = $feedEntries;
				}
			} else {
				$contactRecords = $feedEntries;
			}
		}

		$googleRecords = array();
		foreach ($contactRecords as $i => $contact) {
			$recordModel = Google_Contacts_Model::getInstanceFromValues(array('entity' => $contact));
			$deleted = false;
			if(array_key_exists('gd$deleted', $contact)) {
				$deleted = true;
			}
			if (!$deleted) {
				$recordModel->setType($this->getSynchronizeController()->getSourceType())->setMode(WSAPP_SyncRecordModel::WSAPP_UPDATE_MODE);
			} else {
				$recordModel->setType($this->getSynchronizeController()->getSourceType())->setMode(WSAPP_SyncRecordModel::WSAPP_DELETE_MODE);
			}
			$googleRecords[$contact['id']['$t']] = $recordModel;
		}
		$this->createdRecords = count($googleRecords);
		if (isset($maxModifiedTime)) {
			Google_Utils_Helper::updateSyncTime('Contacts', $maxModifiedTime, $user);
		} else {
			Google_Utils_Helper::updateSyncTime('Contacts', false, $user);
		}
		return $googleRecords;
	}

	/**
	 * Function to send a batch request
	 * @param string $batchFeed <Xml> $batchFeed
	 * @return string|false|null 応答の本文（Atom の XML）
	 */
	protected function sendBatchRequest($batchFeed) {
		$headers = array(
			'GData-Version' => $this->apiVersion,
			'Authorization' => $this->getAuthorizationHeader(),
			'If-Match' => '*',
			'Content-Type' => 'application/atom+xml',
		);
		$response = $this->fireRequest(self::CONTACTS_BATCH_URI, $headers, $batchFeed);
		return $response;
	}

	/**
	 * @param string|null $str
	 * @return string
	 */
	public function mbEncode($str) {
		global $default_charset;
		$convmap = array(0x080, 0xFFFF, 0, 0xFFFF);
		return mb_encode_numericentity(htmlspecialchars((string) $str), $convmap, $default_charset);
	}

	/**
	 * Function to add detail to entry element
	 * @param SimpleXMLElement $entry
	 * @param WSAPP_SyncRecordModel $entity
	 * @param Users_Record_Model $user
	 * @return void
	 */
	protected function addEntityDetailsToAtomEntry(&$entry,$entity,$user) {
		$gdNS = $this->NS['gd'];
		$gdName = $entry->addChild("name",'',$gdNS);
		if($entity->get('salutationtype')) $gdName->addChild("namePrefix", Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, 'salutationtype')),$gdNS);
		if($entity->get('firstname')) $gdName->addChild("givenName",  Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, 'firstname')),$gdNS);
		if($entity->get('lastname')) $gdName->addChild("familyName", Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, 'lastname')),$gdNS);        
		$gdRel = $gdNS . '#';

		if($entity->get('account_id') || $entity->get('title')) {
			$gdOrganization = $entry->addChild("organization",null,$gdNS);
			$gdOrganization->addAttribute("rel","http://schemas.google.com/g/2005#other");
			if($entity->get('account_id')) $gdOrganization->addChild("orgName",  Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, 'account_id')),$gdNS);
			if($entity->get('title')) $gdOrganization->addChild("orgTitle", Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, 'title')),$gdNS);
		}

		if(!isset($this->fieldMapping)) {
			$this->fieldMapping = Google_Utils_Helper::getFieldMappingForUser($user);
		}

		foreach($this->fieldMapping as $vtFieldName => $googleFieldDetails) {
			if(in_array($googleFieldDetails['google_field_name'],array('gd:givenName','gd:familyName','gd:orgTitle','gd:orgName','gd:namePrefix')))
				continue;

			switch ($googleFieldDetails['google_field_name']) {  
				case 'gd:email' : 
					if($entity->get($vtFieldName)) {
						$gdEmail = $entry->addChild("email",'',$gdNS);
						if($googleFieldDetails['google_field_type'] == 'custom')
							$gdEmail->addAttribute("label",$this->mbEncode(decode_html((string) $googleFieldDetails['google_custom_label'])));
						else
							$gdEmail->addAttribute("rel",$gdRel . $googleFieldDetails['google_field_type']);
						$gdEmail->addAttribute("address", Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, $vtFieldName)));
						if($vtFieldName == 'email')
							$gdEmail->addAttribute("primary",'true');
					}
					break;
				case 'gContact:birthday' : 
					if($entity->get('birthday')) {
						$gContactNS = $this->NS['gContact'];
						$gContactBirthday = $entry->addChild("birthday",'',$gContactNS);
						$gContactBirthday->addAttribute("when",(string) $this->getEntityFieldValue($entity, 'birthday'));
					}
					break;
				case 'gd:phoneNumber' :
					if($entity->get($vtFieldName)) {
						$gdPhoneMobile = $entry->addChild("phoneNumber",Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, $vtFieldName)),$gdNS);
						if($googleFieldDetails['google_field_type'] == 'custom')
							$gdPhoneMobile->addAttribute("label",$this->mbEncode(decode_html((string) $googleFieldDetails['google_custom_label'])));
						else
							$gdPhoneMobile->addAttribute("rel",$gdRel . $googleFieldDetails['google_field_type']);
					}
					break;
				case 'gd:structuredPostalAddress' : 
					if($vtFieldName == 'mailingaddress') {
						if($entity->get('mailingstreet') || $entity->get('mailingpobox') || $entity->get('mailingzip') ||
								$entity->get('mailingcity') || $entity->get('mailingstate') || $entity->get('mailingcountry')) {
							$gdAddressHome = $entry->addChild("structuredPostalAddress",null,$gdNS);
							if($googleFieldDetails['google_field_type'] == 'custom')
								$gdAddressHome->addAttribute("label",$this->mbEncode(decode_html((string) $googleFieldDetails['google_custom_label'])));
							else
								$gdAddressHome->addAttribute("rel",$gdRel . $googleFieldDetails['google_field_type']);
							if($entity->get('mailingstreet')) $gdAddressHome->addChild("street", Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, 'mailingstreet')),$gdNS);
							if($entity->get('mailingpobox')) $gdAddressHome->addChild("pobox",  Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, 'mailingpobox')),$gdNS);
							if($entity->get('mailingzip')) $gdAddressHome->addChild("postcode",  Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, 'mailingzip')),$gdNS);
							if($entity->get('mailingcity')) $gdAddressHome->addChild("city",  Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, 'mailingcity')),$gdNS);
							if($entity->get('mailingstate')) $gdAddressHome->addChild("region", Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, 'mailingstate')),$gdNS);
							if($entity->get('mailingcountry')) $gdAddressHome->addChild("country", Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, 'mailingcountry')),$gdNS);
						}
					} else {
						if($entity->get('otherstreet') || $entity->get('otherpobox') || $entity->get('otherzip') ||
								$entity->get('othercity') || $entity->get('otherstate') || $entity->get('othercountry')) {
							$gdAddressWork = $entry->addChild("structuredPostalAddress",null,$gdNS);
							if($googleFieldDetails['google_field_type'] == 'custom')
								$gdAddressWork->addAttribute("label",$this->mbEncode(decode_html((string) $googleFieldDetails['google_custom_label'])));
							else
								$gdAddressWork->addAttribute("rel",$gdRel . $googleFieldDetails['google_field_type']);
							if($entity->get('otherstreet')) $gdAddressWork->addChild("street", Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, 'otherstreet')),$gdNS);
							if($entity->get('otherpobox')) $gdAddressWork->addChild("pobox", Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, 'otherpobox')),$gdNS);
							if($entity->get('otherzip')) $gdAddressWork->addChild("postcode", Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, 'otherzip')),$gdNS);
							if($entity->get('othercity')) $gdAddressWork->addChild("city", Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, 'othercity')),$gdNS);
							if($entity->get('otherstate')) $gdAddressWork->addChild("region", Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, 'otherstate')),$gdNS);
							if($entity->get('othercountry')) $gdAddressWork->addChild("country", Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, 'othercountry')),$gdNS);
						}
					}
					break;
				case 'content' : 
					if($entity->get($vtFieldName)) $entry->addChild('content', Google_Utils_Helper::toGoogleXml($this->getEntityFieldValue($entity, $vtFieldName)));
					break;
				case 'gContact:userDefinedField' : 
					if($entity->get($vtFieldName) && $googleFieldDetails['google_custom_label']) {
						$userDefinedField = $entry->addChild('userDefinedField','',$this->NS['gContact']);
						$userDefinedField->addAttribute('key', $this->mbEncode(decode_html((string) $googleFieldDetails['google_custom_label'])));
						$userDefinedField->addAttribute('value', Google_Utils_Helper::toGoogleXml($this->mbEncode($this->getEntityFieldValue($entity, $vtFieldName))));
					}
					break;
				case 'gContact:website' : 
					if($entity->get($vtFieldName)) {
						$websiteField = $entry->addChild('website','',$this->NS['gContact']);
						if($googleFieldDetails['google_field_type'] == 'custom')
							$websiteField->addAttribute('label',$this->mbEncode(decode_html((string) $googleFieldDetails['google_custom_label'])));
						else
							$websiteField->addAttribute('rel',(string) $googleFieldDetails['google_field_type']);
						$websiteField->addAttribute('href', Google_Utils_Helper::toGoogleXml($this->mbEncode($this->getEntityFieldValue($entity, $vtFieldName))));
					}
					break;
			}
		}

	}

	/**
	 * Function to add update entry to the atomfeed
	 * @param SimpleXMLElement $feed
	 * @param WSAPP_SyncRecordModel $entity
	 * @param Users_Record_Model|false $user
	 * @param array<string, string> $contactsGroupMap Google の連絡先 ID => グループ ID
	 * @return void
	 */
	protected function addUpdateContactEntry(&$feed,$entity,$user,$contactsGroupMap=array()) {
		$batchNS = $this->NS['batch'];
		$baseEntryId = $entryId = (string) $this->getEntityFieldValue($entity, '_id');
		$entryId = str_replace('/base/','/full/',$entryId);
		//fix for issue https://code.google.com/p/gdata-issues/issues/detail?id=2129
		$entry = $feed->addChild('entry');
		$entry->addChild('id','update',$batchNS);
		$batchOperation = $entry->addChild('operation','',$batchNS);
		$batchOperation->addAttribute('type','update');
		$category = $entry->addChild("category");
		$category->addAttribute("scheme","http://schemas.google.com/g/2005#kind");
		$category->addAttribute("term","http://schemas.google.com/g/2008#contact");
		$entry->addChild('id',$entryId);

		if(!$user) $user = Users_Record_Model::getCurrentUserModel ();

		if(!isset($this->selectedGroup))
			$this->selectedGroup = Google_Utils_Helper::getSelectedContactGroupForUser($user);

		if(array_key_exists($baseEntryId, $contactsGroupMap)) {
			$groupMemberShip = $entry->addChild('groupMembershipInfo','',$this->NS['gContact']);
			$groupMemberShip->addAttribute('href',$contactsGroupMap[$baseEntryId]);
		} elseif($this->selectedGroup != '' && $this->selectedGroup != 'all') {
			$groupMemberShip = $entry->addChild('groupMembershipInfo','',$this->NS['gContact']);
			$groupMemberShip->addAttribute('href',$this->selectedGroup);
		}

		$this->addEntityDetailsToAtomEntry($entry, $entity, $user);
	}

	/**
	 * Function to add delete contact entry to atom feed
	 * @param SimpleXMLElement $feed
	 * @param WSAPP_SyncRecordModel $entity
	 * @return void
	 */
	protected function addDeleteContactEntry(&$feed,$entity) {  
		$batchNS = $this->NS['batch'];
		$entryId = (string) $this->getEntityFieldValue($entity, '_id');
		$entryId = str_replace('/base/','/full/',$entryId);
		//fix for issue https://code.google.com/p/gdata-issues/issues/detail?id=2129
		$entry = $feed->addChild('entry');
		$entry->addChild('id','delete',$batchNS);
		$batchOperation = $entry->addChild('operation','',$batchNS);
		$batchOperation->addAttribute('type','delete');
		$entry->addChild('id',$entryId);
	}

	/**
	 * Function to add create entry to the atomfeed
	 * @param SimpleXMLElement $feed
	 * @param WSAPP_SyncRecordModel $entity
	 * @param Users_Record_Model|false $user
	 * @return void
	 */
	protected function addCreateContactEntry(&$feed,$entity,$user) {
		$entry = $feed->addChild("entry");
		$batchNS = $this->NS['batch'];
		$entry->addChild("id","create",$batchNS);
		$batchOperation = $entry->addChild("operation",'',$batchNS);
		$batchOperation->addAttribute("type","insert");
		$category = $entry->addChild("category");
		$category->addAttribute("scheme","http://schemas.google.com/g/2005#kind");
		$category->addAttribute("term","http://schemas.google.com/g/2008#contact");

		if(!$user) $user = Users_Record_Model::getCurrentUserModel ();

		if(!isset($this->selectedGroup))
			$this->selectedGroup = Google_Utils_Helper::getSelectedContactGroupForUser($user);

		if($this->selectedGroup != '' && $this->selectedGroup != 'all') {
			$groupMemberShip = $entry->addChild('groupMembershipInfo','',$this->NS['gContact']);
			$groupMemberShip->addAttribute('href',$this->selectedGroup);
		}

		$this->addEntityDetailsToAtomEntry($entry, $entity, $user);
	}

	/**
	 * Function to add Retreive entry to atomfeed
	 * @param SimpleXMLElement $feed
	 * @param WSAPP_SyncRecordModel $entity
	 * @param Users_Record_Model $user
	 * @return void
	 */
	protected function addRetrieveContactEntry(&$feed, $entity, $user) {
		$entryId = (string) $this->getEntityFieldValue($entity, '_id');
		$entryId = str_replace('/base/','/full/',$entryId);
		$entry = $feed->addChild("entry");
		$batchNS = $this->NS['batch'];
		$entry->addChild("id","retrieve",$batchNS);
		$batchOperation = $entry->addChild("operation",'',$batchNS);
		$batchOperation->addAttribute("type","query");
		$entry->addChild('id',$entryId);
	}

	/**
	 * Function to get GoogleContacts-ContactsGroup map for the supplied records
	 * @global  $default_charset
	 * @param list<Google_Contacts_Model> $records
	 * @param Users_Record_Model $user
	 * @return array<string, string> Google の連絡先 ID => グループ ID
	 */
	protected function googleContactsGroupMap($records,$user) {
		global $default_charset;
		$contactsGroupMap = array();

		$atom = new SimpleXMLElement("<?xml version='1.0' encoding='UTF-8'?>
		<feed xmlns='http://www.w3.org/2005/Atom' xmlns:gContact='http://schemas.google.com/contact/2008'
			  xmlns:gd='http://schemas.google.com/g/2005' xmlns:batch='http://schemas.google.com/gdata/batch' />");

		foreach($records as $record) {
			// transformToTargetRecord() で入れた、送る元の vtiger のレコード
			/** @var WSAPP_SyncRecordModel $entity */
			$entity = $record->get('entity');
			$this->addRetrieveContactEntry($atom, $entity, $user);
		}

		$payLoad = html_entity_decode((string) $atom->asXML(), ENT_QUOTES, $default_charset);
		$response = $this->sendBatchRequest($payLoad);
		if($response) {
			$responseXml = simplexml_load_string($response);
			if ($responseXml === false) {
				// Google の応答が XML でないときは、元もここで同じ Error になっていた
				throw new Error('Call to a member function registerXPathNamespace() on false');
			}
			$responseXml->registerXPathNamespace('gd', $this->NS['gd']);
			$responseXml->registerXPathNamespace('gContact', $this->NS['gContact']);
			$responseXml->registerXPathNamespace('batch', $this->NS['batch']);

			foreach($responseXml->entry as $entry) {
				$entryXML = $entry->asXML();
				$p = xml_parser_create();
				xml_parse_into_struct($p, (string) $entryXML, $xmlList, $index);
				xml_parser_free($p);

				if(count($xmlList)) {
					foreach($xmlList as $tagDetails) {

						if($tagDetails['tag'] == 'ID') {
							$googleContactId = $tagDetails['value'];
						}

						if($tagDetails['tag'] == 'GCONTACT:GROUPMEMBERSHIPINFO') {
							$attribs = $tagDetails['attributes'];
							$googleContactGroupId = $attribs['HREF'];
						}

						if(isset($googleContactId) && isset($googleContactGroupId)) {
							$contactsGroupMap[$googleContactId] = $googleContactGroupId;
							unset($googleContactId);unset($googleContactGroupId);
						}

					}
				}
			}
		}
		return $contactsGroupMap;
	}

	/**
	 * Function to push records in a batch
	 * https://developers.google.com/google-apps/contacts/v3/index#batch_operations
	 * @global <String> $default_charset
	 * @param list<Google_Contacts_Model> $records
	 * @param Users_Record_Model $user
	 * @return list<Google_Contacts_Model> - pushedRecords
	 */
	protected function pushChunk($records,$user) {
		global $default_charset;
		$atom = new SimpleXMLElement("<?xml version='1.0' encoding='UTF-8'?>
		<feed xmlns='http://www.w3.org/2005/Atom' xmlns:gContact='http://schemas.google.com/contact/2008'
			  xmlns:gd='http://schemas.google.com/g/2005' xmlns:batch='http://schemas.google.com/gdata/batch' />");

		$contactsGroupMap = array();
		if($records[0]->getMode() == WSAPP_SyncRecordModel::WSAPP_UPDATE_MODE) {
			$contactsGroupMap = $this->googleContactsGroupMap($records,$user);
		}
		foreach ($records as $record) {
			// transformToTargetRecord() で入れた、送る元の vtiger のレコード
			/** @var WSAPP_SyncRecordModel $entity */
			$entity = $record->get('entity');
			try {
				if ($record->getMode() == WSAPP_SyncRecordModel::WSAPP_UPDATE_MODE) {
					$this->addUpdateContactEntry($atom,$entity,$user, $contactsGroupMap);
				} else if ($record->getMode() == WSAPP_SyncRecordModel::WSAPP_DELETE_MODE) {
					$this->addDeleteContactEntry($atom,$entity);
				} else {
					$this->addCreateContactEntry($atom,$entity,$user);
				}
			} catch (Exception $e) {
				continue;
			}
		}
		$payLoad = html_entity_decode((string) $atom->asXML(), ENT_QUOTES, $default_charset);
		$response = $this->sendBatchRequest($payLoad);
		$responseXml = simplexml_load_string((string) $response);
		if($responseXml) {
			$responseXml->registerXPathNamespace('gd', $this->NS['gd']);
			$responseXml->registerXPathNamespace('gContact', $this->NS['gContact']);
			$responseXml->registerXPathNamespace('batch', $this->NS['batch']);
			foreach ($records as $index => $record) {
				$newEntity = array();
				$entry = $responseXml->entry[$index];
				$newEntityId = (string)$entry->id;
				$newEntity['id']['$t'] = str_replace('/full/', '/base/', $newEntityId);
				$newEntity['updated']['$t'] = (string)$entry->updated[0];
				$record->set('entity', $newEntity);
			}
		}
		return $records;
	}

	/**
	 * Function to push records in batch of maxBatchSize
	 * @param non-empty-list<Google_Contacts_Model> $records Google_Contacts_Model> $records
	 * @param Users_Record_Model $user
	 * @return list<Google_Contacts_Model> - pushed records
	 */
	protected function batchPush($records,$user) {
		$chunks = array_chunk($records, $this->maxBatchSize);
		$mergedRecords = array();
		foreach($chunks as $chunk) {
			$pushedRecords = $this->pushChunk($chunk, $user);
			$mergedRecords = array_merge($mergedRecords,$pushedRecords);
		}
		return $mergedRecords;
	}

	/**
	 * Push the vtiger records to google
	 * @param list<Google_Contacts_Model> $records vtiger records to be pushed to google（transformToTargetRecord() の結果）
	 * @param Users_Record_Model|false $user
	 * @return list<Google_Contacts_Model> pushed records
	 */
	public function push($records, $user = false) {
		if(!$user) $user = Users_Record_Model::getCurrentUserModel();

		if(!isset($this->selectedGroup))
			$this->selectedGroup = Google_Utils_Helper::getSelectedContactGroupForUser($user);

		if($this->selectedGroup != '' && $this->selectedGroup != 'all') {
			if($this->selectedGroup == 'none') return array();
			if(!isset($this->groups)) {
				$this->groups = $this->pullGroups(TRUE);
			}
			// グループが 1 つも無いと entry が無い（元は in_array(null) で TypeError になっていた）
			if(!in_array($this->selectedGroup, $this->groups['entry'] ?? array()))
				return array();
		}

		$updateRecords = $deleteRecords = $addRecords = array();
		$updatedRecords = $deletedRecords = $addedRecords = array();
		foreach($records as $record) {
			if ($record->getMode() == WSAPP_SyncRecordModel::WSAPP_UPDATE_MODE) {
				$updateRecords[] = $record;
			} else if ($record->getMode() == WSAPP_SyncRecordModel::WSAPP_DELETE_MODE) {
				$deleteRecords[] = $record;
			} else {
				$addRecords[] = $record;
			}
		}

		if(count($deleteRecords)) {
			$deletedRecords = $this->batchPush($deleteRecords, $user);
		}

		if(count($updateRecords)) {
			$updatedRecords = $this->batchPush($updateRecords, $user);
		}

		if(count($addRecords)) {
			$addedRecords = $this->batchPush($addRecords, $user);
		}

		$i = $j = $k = 0;
		foreach($records as $record) {
			if ($record->getMode() == WSAPP_SyncRecordModel::WSAPP_UPDATE_MODE) {
				$uprecord = $updatedRecords[$i++];
				$newEntity = $uprecord->get('entity');
				$record->set('entity',$newEntity);
			} else if ($record->getMode() == WSAPP_SyncRecordModel::WSAPP_DELETE_MODE) {
				$delrecord = $deletedRecords[$j++];
				$newEntity = $delrecord->get('entity');
				$record->set('entity',$newEntity);
			} else {
				$adrecord = $addedRecords[$k++];
				$newEntity = $adrecord->get('entity');
				$record->set('entity',$newEntity);
			}
		}
		return $records;
	}

	/**
	 * Tarsform  Vtiger Records to Google Records
	 * @param list<WSAPP_SyncRecordModel> $vtContacts 
	 * @param Users_Record_Model|false $user 使わない（親 WSAPP_TargetConnector と引数を揃えるため）
	 * @return list<WSAPP_SyncRecordModel> tranformed vtiger Records
	 */
	public function transformToTargetRecord($vtContacts, $user = false) {
		$records = array();
		foreach ($vtContacts as $vtContact) {
			$recordModel = Google_Contacts_Model::getInstanceFromValues(array('entity' => $vtContact));
			$recordModel->setType($this->getSynchronizeController()->getSourceType())->setMode($vtContact->getMode())->setSyncIdentificationKey($vtContact->get('_syncidentificationkey'));
			$recordModel = $this->performBasicTransformations($vtContact, $recordModel);
			$recordModel = $this->performBasicTransformationsToTargetRecords($recordModel, $vtContact);
			$records[] = $recordModel;
		}
		return $records;
	}

	/**
	 * returns if more records exits or not
	 * @return bool true or false
	 */
	public function moreRecordsExits() {
		return ($this->totalRecords - $this->createdRecords > 0) ? true : false;
	}

	/**
	 * Function to pull contact groups for user
	 * @param bool $onlyIds true のときは entry にグループの ID だけを入れる
	 * @return array{title: string, entry?: list<string|array{id: string, title: string}>}
	 */
	public function pullGroups($onlyIds = FALSE) {
		//max-results: If you want to receive all of the groups, rather than only the default maximum.
		$query = array(
			'alt' => 'json',
			'max-results' => 1000,
		);
		$headers = array(
			'GData-Version' => $this->apiVersion,
			'Authorization' => $this->getAuthorizationHeader()
		);
		$response = $this->fireRequest(self::CONTACTS_GROUP_URI, $headers,$query,'GET');
		// グループの一覧（GData の JSON。グループが無いときは entry が無い）
		/** @var array{feed: array{title: array{'$t': string}, entry?: list<array{id: array{'$t': string}, title: array{'$t': string}}>}} $decoded_resp */
		$decoded_resp = json_decode((string) $response,true);
		$feed = $decoded_resp['feed'];
		$entries = $feed['entry'] ?? null;
		$groups = array(
			'title' => $feed['title']['$t']
		);
		if(is_array($entries)) {
			foreach($entries as $entry) {
				$group = array(
					'id' => $entry['id']['$t'],
					'title' => $entry['title']['$t']
				);
				if($onlyIds) $group = $group['id'];
				$groups['entry'][] = $group;
			}
		}
		return $groups;
	}    

	/**
	 * Function to get user profile info
	 * @return string|false|null 応答の本文（JSON）
	 */
	public function getUserProfileInfo() {
		$headers = array(
			'GData-Version' => $this->apiVersion,
			'Authorization' => $this->getAuthorizationHeader(),
			'If-Match' => '*',
			'Content-Type' => 'application/json',
		);
		$response = $this->fireRequest(self::USER_PROFILE_INFO, $headers, array(), 'GET');
		return $response;
	}
}
