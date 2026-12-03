<?php
/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */
vimport('~~/modules/WSAPP/synclib/models/SyncRecordModel.php');

/**
 * Google の連絡先（Google Contacts API v3 / GData の JSON を連想配列にしたもの）。
 * 値を持たない項目はキーごと無い。
 * @phpstan-type GoogleContactEntry array{id: array{'$t': string}, updated: array{'$t': string}, 'gd$name'?: array{'gd$namePrefix'?: array{'$t': string}, 'gd$givenName'?: array{'$t': string}, 'gd$familyName'?: array{'$t': string}}, 'gd$email'?: list<array{rel?: string, label?: string, address: string}>, 'gd$phoneNumber'?: list<array{rel?: string, label?: string, '$t': string}>, 'gd$structuredPostalAddress'?: list<array{rel?: string, label?: string, 'gd$street'?: array{'$t': string}, 'gd$pobox'?: array{'$t': string}, 'gd$postcode'?: array{'$t': string}, 'gd$city'?: array{'$t': string}, 'gd$region'?: array{'$t': string}, 'gd$country'?: array{'$t': string}, 'gd$formattedAddress'?: array{'$t': string}}>, 'gContact$userDefinedField'?: list<array{key: string, value: string}>, 'gContact$website'?: list<array{href: string, rel?: string, label?: string}>, 'gContact$birthday'?: array{when: string}, 'gd$organization'?: list<array{'gd$orgName'?: array{'$t': string}, 'gd$orgTitle'?: array{'$t': string}}>, content?: array{'$t': string}, 'gd$deleted'?: mixed}
 */
class Google_Contacts_Model extends WSAPP_SyncRecordModel {
    
    // 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
    /** @var mixed 代入・参照している箇所が無い */
    public $id;

    /**
     * Google から取得した連絡先。
     * Google_Contacts_Connector が取得した連絡先、または送信後に ID と更新日時だけを入れ直したものを持つ
     * @return GoogleContactEntry
     */
    private function getEntity() {
        /** @var GoogleContactEntry $entity */
        $entity = $this->data['entity'];
        return $entity;
    }

    /**
     * return id of Google Record
     * @return string id
     */
    public function getId() {
        return $this->getEntity()['id']['$t'];
    }

    /**
     * return modified time of Google Record
     * @return string modified time 
     */
    public function getModifiedTime() {
        return $this->vtigerFormat($this->getEntity()['updated']['$t']);
    }
    
    /**
     * @return string|null
     */
    function getNamePrefix() {
        $namePrefix = $this->getEntity()['gd$name']['gd$namePrefix']['$t'] ?? null;
        return $namePrefix;
    }

    /**
     * return first name of Google Record
     * @return string|null $first name
     */
    function getFirstName() {
        $fname = $this->getEntity()['gd$name']['gd$givenName']['$t'] ?? null;
        return $fname;
    }

    /**
     * return Lastname of Google Record
     * @return string|null Last name
     */
    function getLastName() {
        $lname = $this->getEntity()['gd$name']['gd$familyName']['$t'] ?? null;
        return $lname;
    }

    /**
     * return Emails of Google Record
     * @return array<string|int, string> emails 種別（home・work、または独自のラベル） => メールアドレス
     */
    function getEmails() {
        $arr = $this->getEntity()['gd$email'] ?? null;
        $emails = array();
        if (is_array($arr)) {
            foreach ($arr as $email) {
                if(isset($email['rel']))
                    $labelEmail = parse_url($email['rel'], PHP_URL_FRAGMENT);
                else
                    $labelEmail = $email['label'] ?? null;
                $emails[$labelEmail] = $email['address'];
            }
        }
        return $emails;
    }

    /**
     * return Phone number of Google Record
     * @return array<string|int, string> phone numbers 種別（mobile・home など、または独自のラベル） => 電話番号
     */
    function getPhones() {
        $arr = $this->getEntity()['gd$phoneNumber'] ?? null;
        $phones = array();
        if(is_array($arr)) {
            foreach ($arr as $phone) {
                $phoneNo = $phone['$t'];
                if(isset($phone['rel']))
                    $labelPhone = parse_url($phone['rel'], PHP_URL_FRAGMENT);
                else
                    $labelPhone = $phone['label'] ?? null;
                $phones[$labelPhone] = $phoneNo;
            }
        }
        return $phones;
    }

    /**
     * return Addresss of Google Record
     * @return array<string|int, array{street: string|null, pobox: string|null, postcode: string|null, city: string|null, region: string|null, country: string|null, formattedAddress: string|null}> Addresses 種別 => 住所
     */
    function getAddresses() {
        $arr = $this->getEntity()['gd$structuredPostalAddress'] ?? null;
        $addresses = array();
        if(is_array($arr)) {
            foreach ($arr as $address) {
                $structuredAddress = array(
                    'street' => $address['gd$street']['$t'] ?? null,
                    'pobox' => $address['gd$pobox']['$t'] ?? null,
                    'postcode' => $address['gd$postcode']['$t'] ?? null,
                    'city' => $address['gd$city']['$t'] ?? null,
                    'region' => $address['gd$region']['$t'] ?? null,
                    'country' => $address['gd$country']['$t'] ?? null,
                    'formattedAddress' => $address['gd$formattedAddress']['$t'] ?? null
                );
                if(isset($address['rel']))
                    $labelAddress = parse_url($address['rel'], PHP_URL_FRAGMENT);
                else
                    $labelAddress = $address['label'] ?? null;
                $addresses[$labelAddress] = $structuredAddress;
            }
        }
        return $addresses;
    }
    
    /**
     * @return array<string, string> 項目名 => 値
     */
    function getUserDefineFieldsValues() {
        $fieldValues = array();
        $userDefinedFields = $this->getEntity()['gContact$userDefinedField'] ?? null;
        if(is_array($userDefinedFields) && count($userDefinedFields)) {
            foreach($userDefinedFields as $userDefinedField) {
                $fieldName = $userDefinedField['key'];
                $fieldValues[$fieldName] = $userDefinedField['value'];
            }
        }
        return $fieldValues;
    }
    
    /**
     * @return array<string, string> 種別（profile・blog など、または独自のラベル） => URL
     */
    function getUrlFields() {
        $websiteFields = $this->getEntity()['gContact$website'] ?? null;
        $urls = array();
        if(is_array($websiteFields)) {
            foreach($websiteFields as $website) {
                $url = $website['href'];
                if(isset($website['rel'])) 
                    $fieldName = $website['rel'];
                else
                    $fieldName = $website['label'] ?? null;
                $urls[$fieldName] = $url;
            }
        }
        return $urls;
    }
    
    /**
     * @return string|null
     */
    function getBirthday() {
        return $this->getEntity()['gContact$birthday']['when'] ?? null;
    }
    
    /**
     * @return string|null
     */
    function getTitle() {
        return $this->getEntity()['gd$organization'][0]['gd$orgTitle']['$t'] ?? null;
    }
    
    /**
     * @param int|string|null $userId
     * @return string|false 取引先名（無いときは false）
     */
    function getAccountName($userId) {
        $description = false;
        $orgName = $this->getEntity()['gd$organization'][0]['gd$orgName']['$t'] ?? null;
        if(empty($orgName)) {
            $contactsModel = Vtiger_Module_Model::getInstance('Contacts');
            $accountFieldInstance = Vtiger_Field_Model::getInstance('account_id', $contactsModel);
            if($accountFieldInstance->isMandatory()) {
                $orgName = '????';
                $description = 'This Organization is created to support Google Contacts Synchronization. Since Organization Name is mandatory !';
            }
        }
        if(!empty($orgName)) {
            $db = PearDatabase::getInstance();
            $result = $db->pquery("SELECT crmid FROM vtiger_crmentity WHERE label = ? AND deleted = ? AND setype = ?", array($orgName, 0, 'Accounts'));
            if($db->num_rows($result) < 1) {
				try {
					$accountModel = Vtiger_Module_Model::getInstance('Accounts');
					$recordModel = Vtiger_Record_Model::getCleanInstance('Accounts');
				
					$fieldInstances = Vtiger_Field_Model::getAllForModule($accountModel);
					foreach($fieldInstances as $blockInstance) {
						foreach($blockInstance as $fieldInstance) {
							$fieldName = $fieldInstance->getName();
							$fieldValue = $recordModel->get($fieldName);
							if(empty($fieldValue)) {
								$defaultValue = $fieldInstance->getDefaultFieldValue();
								if($defaultValue) {
									$recordModel->set($fieldName, decode_html($defaultValue));
								}
								if($fieldInstance->isMandatory() && !$defaultValue) {
									$randomValue = Vtiger_Util_Helper::getDefaultMandatoryValue($fieldInstance->getFieldDataType());
									if($fieldInstance->getFieldDataType() == 'picklist' || $fieldInstance->getFieldDataType() == 'multipicklist') {
										$picklistValues = $fieldInstance->getPicklistValues();
										$randomValue = reset($picklistValues);
									}
									$recordModel->set($fieldName, $randomValue);
								}
							}
						}
					}
					$recordModel->set('mode', '');
					$recordModel->set('accountname', $orgName);
					$recordModel->set('assigned_user_id', $userId);
					$recordModel->set('source', 'GOOGLE');
					if($description) {
						$recordModel->set('description', $description);
					}
					$recordModel->save();
				} catch (Exception $e) {
					//TODO - Review
				}
            }
            return $orgName;
        }
        return false;
    }
    
    /**
     * @return string|null
     */
    function getDescription() {
        return $this->getEntity()['content']['$t'] ?? null;
    }

    /**
     * Returns the Google_Contacts_Model of Google Record
     * @param array<string, mixed> $recordValues
     * @return Google_Contacts_Model
     */
    public static function getInstanceFromValues($recordValues) {
        $model = new Google_Contacts_Model($recordValues);
        return $model;
    }

    /**
     * converts the Google Format date to 
     * @param string $date Google Date
     * @return string Vtiger date Format
     */
    public static function vtigerFormat($date) {
        list($date, $timestring) = explode('T', $date);
        list($time, $tz) = explode('.', $timestring);

        return $date . " " . $time;
    }

}

?>
