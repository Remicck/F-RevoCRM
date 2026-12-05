<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

/**
 * Class to handle Caching Mechanism and re-use information.
 */
require_once 'includes/runtime/Cache.php';
/**
 * @phpstan-type FieldInfo array{tabid: int|string, fieldid: int|string, fieldname: string, fieldlabel: string, columnname: string, tablename: string, uitype: int|string, typeofdata: string, presence: int|string}
 */
class VTCacheUtils {

	/** Tab information caching */
	/** @var array<int|string, string> */
	static $_tabidinfo_cache = array();
	/**
	 * @param string $module
	 * @return int|string|false
	 */
	static function lookupTabid($module) {
		$flip_cache = array_flip(self::$_tabidinfo_cache);

		if(isset($flip_cache[$module])) {
			return $flip_cache[$module];
		}
		return false;
	}

	/**
	 * @param int|string $tabid
	 * @return string|false
	 */
	static function lookupModulename($tabid) {
		if(isset(self::$_tabidinfo_cache[$tabid])) {
			return self::$_tabidinfo_cache[$tabid];
		}
		return false;
	}

	/**
	 * @param int|string $tabid
	 * @param string $module
	 * @return void
	 */
	static function updateTabidInfo($tabid, $module) {
		if(!empty($tabid) && !empty($module)) {
			self::$_tabidinfo_cache[$tabid] = $module;
		}
	}

	/** All tab information caching */
	/** @var list<array<int|string, mixed>>|false */
	static $_alltabrows_cache = false;
	/**
	 * @return list<array<int|string, mixed>>|false
	 */
	static function lookupAllTabsInfo() {
		return self::$_alltabrows_cache;
	}
	/**
	 * @return void
	 * @param list<array<int|string, mixed>> $tabrows
	 */
	static function updateAllTabsInfo($tabrows) {
		self::$_alltabrows_cache = $tabrows;
	}

	/** Block information caching */
	/** @var array<int|string, string|null> */
	static $_blocklabel_cache = array();
	/**
	 * @param int|string $id
	 * @param string|null $label
	 * @return void
	 */
	static function updateBlockLabelWithId($label, $id) {
		self::$_blocklabel_cache[$id] = $label;
	}
	/**
	 * @param int|string|null $id null のときは '' のキーとして探す（通常は無く false を返す）
	 * @return string|null|false
	 */
	static function lookupBlockLabelWithId($id) {
		if (isset(self::$_blocklabel_cache[$id])) {
			return self::$_blocklabel_cache[$id];
		}
		return false;
	}

	/** Field information caching */
	/** @var array<int|string, array<string, FieldInfo>> */
	static $_fieldinfo_cache = array();
	/**
	 * @param int|string $tabid
	 * @param string $fieldname
	 * @param int|string $fieldid
	 * @param string $fieldlabel
	 * @param string $columnname
	 * @param string $tablename
	 * @return void
	 * @param int|string $uitype
	 * @param string $typeofdata
	 * @param int|string $presence
	 */
	static function updateFieldInfo($tabid, $fieldname, $fieldid, $fieldlabel,
		$columnname, $tablename, $uitype, $typeofdata, $presence) {

		self::$_fieldinfo_cache[$tabid][$fieldname] = array(
			'tabid'     => $tabid,
			'fieldid'   => $fieldid,
			'fieldname' => $fieldname,
			'fieldlabel'=> $fieldlabel,
			'columnname'=> $columnname,
			'tablename' => $tablename,
			'uitype'    => $uitype,
			'typeofdata'=> $typeofdata,
			'presence'  => $presence,
		);
        Vtiger_Cache::set('fieldInfo', $tabid, self::$_fieldinfo_cache[$tabid]);
	}
	/**
	 * @param int|string $tabid
	 * @param string $fieldname
	 * @return FieldInfo|false
	 */
	static function lookupFieldInfo($tabid, $fieldname) {
        $fieldInfo = Vtiger_Cache::get('fieldInfo', $tabid);
        if($fieldInfo && isset($fieldInfo[$fieldname])){
            return $fieldInfo[$fieldname];
        }else if(isset(self::$_fieldinfo_cache[$tabid]) && isset(self::$_fieldinfo_cache[$tabid][$fieldname])) {
			return self::$_fieldinfo_cache[$tabid][$fieldname];
		}

        $field = Vtiger_Cache::get('field-'.$tabid,$fieldname);
        if($field){
            $cacheField = array(
                'tabid' => $tabid,
                'fieldid' => $field->getId(),
                'fieldname' => $field->getName(),
                'fieldlabel' => $field->get('label'),
                'columnname' => $field->get('column'),
                'tablename' => $field->get('table'),
                'uitype' => $field->get('uitype'),
                'typeofdata' => $field->get('typeofdata'),
                'presence' => $field->get('presence'),
            );
            return $cacheField;
        }
		return false;
	}
    /** @var array<int|string, array<string, list<FieldInfo>>> */
    static $lookupModuleFieldInfo = array();
	/**
	 * @param list<string> $presencein
	 * @param string $module
	 * @return list<FieldInfo>|false
	 */
	static function lookupFieldInfo_Module($module, $presencein = array('0', '2')) {
		$tabid = getTabid($module);
        if(isset(self::$lookupModuleFieldInfo[$tabid][implode('-',$presencein)])){
            return self::$lookupModuleFieldInfo[$tabid][implode('-',$presencein)];
        }
		$modulefields = false;
		$fldcache = null;
		$fieldInfo = Vtiger_Cache::get('fieldInfo', $tabid);
        if($fieldInfo){
            $fldcache =$fieldInfo;
        }else if(isset(self::$_fieldinfo_cache[$tabid])) {
            $fldcache = self::$_fieldinfo_cache[$tabid];
        }

        if($fldcache){
            $modulefields = array();

			foreach($fldcache as $fieldname=>$fieldinfo) {
				if(in_array($fieldinfo['presence'], $presencein)) {
					$modulefields[] = $fieldinfo;
				}
			}
		}

        // If modulefields are already loaded then no need of this again
        if(!$modulefields){
            $fieldInfo = Vtiger_Cache::get('ModuleFields',$tabid);
            if($fieldInfo){
                foreach($fieldInfo as $block => $blockFields){
                    foreach ($blockFields as $field){
                    if(in_array($field->get('presence'), $presencein)) {
                         $cacheField = array(
                                'tabid' => $tabid,
                                'fieldid' => $field->getId(),
                                'fieldname' => $field->getName(),
                                'fieldlabel' => $field->get('label'),
                                'columnname' => $field->get('column'),
                                'tablename' => $field->get('table'),
                                'uitype' => $field->get('uitype'),
                                'typeofdata' => $field->get('typeofdata'),
                                'presence' => $field->get('presence'),
                            );
                         // false のまま要素を足すと配列になる（同じ結果になるよう先に配列にする）
                         if($modulefields === false) {
                             $modulefields = array();
                         }
                         $modulefields[] = $cacheField;
                     }
                    }
                }
            }
        }
        if($modulefields){
            self::$lookupModuleFieldInfo[$tabid][implode('-',$presencein)] = $modulefields;
        }
		return $modulefields;
	}

	/**
	 * @param int|string $tabid
	 * @param string $columnname
	 * @return FieldInfo|false
	 */
	static function lookupFieldInfoByColumn($tabid, $columnname) {

        if(isset(self::$_fieldinfo_cache[$tabid])) {
			foreach(self::$_fieldinfo_cache[$tabid] as $fieldname=>$fieldinfo) {
				if($fieldinfo['columnname'] == $columnname) {
					return $fieldinfo;
				}
			}
		}

        $fieldInfo = Vtiger_Cache::get('ModuleFields',$tabid);
        if($fieldInfo){
            foreach($fieldInfo as $block => $blockFields){
                foreach ($blockFields as $field){
                 if($field->get('column') == $columnname) {
                     $cacheField = array(
                            'tabid' => $tabid,
                            'fieldid' => $field->getId(),
                            'fieldname' => $field->getName(),
                            'fieldlabel' => $field->get('label'),
                            'columnname' => $field->get('column'),
                            'tablename' => $field->get('table'),
                            'uitype' => $field->get('uitype'),
                            'typeofdata' => $field->get('typeofdata'),
                            'presence' => $field->get('presence'),
                        );
                        return $cacheField;
                 }
                }
            }
        }
		return false;
	}

	/** Entityname information */
	/** @var array<string, array<string, mixed>> */
	static $_module_entityname_cache = array();
	/**
	 * @param string $module
	 * @return void
	 * @param array<string, mixed> $data
	 */
	static function updateEntityNameInfo($module, $data) {
		self::$_module_entityname_cache[$module] = $data;
        Vtiger_Cache::set('EntityInfo', $module, self::$_module_entityname_cache[$module]);
	}
	/**
	 * @param string $module
	 * @return array<string, mixed>|false
	 */
	static function lookupEntityNameInfo($module) {
        $entityNames = Vtiger_Cache::get('EntityInfo', $module);
        if($entityNames){
            return $entityNames;
        }else if (isset(self::$_module_entityname_cache[$module])) {
			return self::$_module_entityname_cache[$module];
		}
		return false;
	}

	/** Module active column fields caching */
	/** @var array<string, array<string, mixed>> */
	static $_module_columnfields_cache = array();
	/**
	 * @param string $module
	 * @return void
	 * @param array<string, mixed> $column_fields
	 */
	static function updateModuleColumnFields($module, $column_fields) {
		self::$_module_columnfields_cache[$module] = $column_fields;
	}
	/**
	 * @param string $module
	 * @return array<string, mixed>|false
	 */
	static function lookupModuleColumnFields($module) {
		if(isset(self::$_module_columnfields_cache[$module])) {
			return self::$_module_columnfields_cache[$module];
		}
		return false;
	}

	/** User currency id caching */
	/** @var array<int|string, array{currencyid: int|string}> */
	static $_usercurrencyid_cache = array();
	/**
	 * @param int|string $userid
	 * @return array{currencyid: int|string}|false
	 */
	static function lookupUserCurrenyId($userid) {
		global $current_user;
		if(isset($current_user) && $current_user->id == $userid) {
			return array(
				'currencyid' => $current_user->column_fields['currency_id']
			);
		}

		if(isset(self::$_usercurrencyid_cache[$userid])) {
			return self::$_usercurrencyid_cache[$userid];
		}

		return false;
	}
	/**
	 * @param int|string $userid
	 * @return void
	 * @param int|string $currencyid
	 */
	static function updateUserCurrencyId($userid, $currencyid) {
		self::$_usercurrencyid_cache[$userid] = array(
			'currencyid' => $currencyid
		);
	}

	/** Currency information caching */
	/** @var array<int|string, array{currencyid: int|string, name: string, code: string, symbol: string, rate: float|string}> */
	static $_currencyinfo_cache = array();
	/**
	 * @param int|string $currencyid
	 * @return array{currencyid: int|string, name: string, code: string, symbol: string, rate: float|string}|false
	 */
	static function lookupCurrencyInfo($currencyid) {
		if(isset(self::$_currencyinfo_cache[$currencyid])) {
			return self::$_currencyinfo_cache[$currencyid];
		}
		return false;
	}
	/**
	 * @param string $name
	 * @return void
	 * @param int|string $currencyid
	 * @param string $code
	 * @param string $symbol
	 * @param float|string $rate
	 */
	static function updateCurrencyInfo($currencyid, $name, $code, $symbol, $rate) {
		self::$_currencyinfo_cache[$currencyid] = array(
			'currencyid' => $currencyid,
			'name'       => $name,
			'code'       => $code,
			'symbol'     => $symbol,
			'rate'       => $rate
		);
	}


	/** ProfileId information caching */
	/** @var array<int|string, int|string> */
	static $_userprofileid_cache = array();
	/**
	 * @param int|string $userid
	 * @param int|string $profileid
	 * @return void
	 */
	static function updateUserProfileId($userid, $profileid) {
		self::$_userprofileid_cache[$userid] = $profileid;
	}
	/**
	 * @param int|string $userid
	 * @return int|string|false
	 */
	static function lookupUserProfileId($userid) {
		if(isset(self::$_userprofileid_cache[$userid])) {
			return self::$_userprofileid_cache[$userid];
		}
		return false;
	}

	/** Profile2Field information caching */
	/** @var array<string, array<int|string, mixed>> */
	static $_profile2fieldpermissionlist_cache = array();
	/**
	 * @param string $module
	 * @param int|string $profileid
	 * @return mixed
	 */
	static function lookupProfile2FieldPermissionList($module, $profileid) {
		$pro2fld_perm = self::$_profile2fieldpermissionlist_cache;
		if(isset($pro2fld_perm[$module]) && isset($pro2fld_perm[$module][$profileid])) {
			return $pro2fld_perm[$module][$profileid];
		}
		return false;
	}
	/**
	 * @param string $module
	 * @param int|string $profileid
	 * @return void
	 * @param mixed $value
	 */
	static function updateProfile2FieldPermissionList($module, $profileid, $value) {
		self::$_profile2fieldpermissionlist_cache[$module][$profileid] = $value;
	}

	/** Role information */
	/** @var array<string, list<string>> */
	static $_subroles_roleid_cache = array();
	/**
	 * @param string $roleid
	 * @return list<string>|false
	 */
	static function lookupRoleSubordinates($roleid) {
		if(isset(self::$_subroles_roleid_cache[$roleid])) {
			return self::$_subroles_roleid_cache[$roleid];
		}
		return false;
	}
	/**
	 * @param string $roleid
	 * @return void
	 * @param list<string> $roles
	 */
	static function updateRoleSubordinates($roleid, $roles) {
		self::$_subroles_roleid_cache[$roleid] = $roles;
	}
	/**
	 * @param string|bool $roleid
	 * @return void
	 */
	static function clearRoleSubordinates($roleid = false) {
		if($roleid === false) {
			self::$_subroles_roleid_cache = array();
		} else if(isset(self::$_subroles_roleid_cache[$roleid])) {
			unset(self::$_subroles_roleid_cache[$roleid]);
		}
	}
	
	/** Record Owner Id */
	/** @var array<int|string, int|string> */
	static $_record_ownerid_cache = array();
	/**
	 * @param int|string $record
	 * @return int|string|false
	 */
	static function lookupRecordOwner($record) {
		if(isset(self::$_record_ownerid_cache[$record])) {
			return self::$_record_ownerid_cache[$record];
		}
		return false;
	}
	
	/**
	 * @param int|string $record
	 * @param int|string $ownerId
	 * @return void
	 */
	static function updateRecordOwner($record, $ownerId) {
		self::$_record_ownerid_cache[$record] = $ownerId;
	}
	
	
	/** Record Owner Type */
	/** @var array<int|string, mixed> */
	static $_record_ownertype_cache = array();
	/**
	 * @param int|string $ownerId
	 * @return mixed
	 */
	static function lookupOwnerType($ownerId) {
		if(isset(self::$_record_ownertype_cache[$ownerId])) {
			return self::$_record_ownertype_cache[$ownerId];
		}
		return false;
	}
	
	/**
	 * @param int|string $ownerId
	 * @return void
	 * @param mixed $count
	 */
	static function updateOwnerType($ownerId, $count) {
		self::$_record_ownertype_cache[$ownerId] = $count;
	}
	
	/** Related module information for Report */
	/** @var array{module_list: mixed, related_modules: mixed}|false */
	static $_report_listofmodules_cache = false;
	/**
	 * @return array{module_list: mixed, related_modules: mixed}|false
	 */
	static function lookupReport_ListofModuleInfos() {
		return self::$_report_listofmodules_cache;
	}
	/**
	 * @return void
	 * @param mixed $module_list
	 * @param mixed $related_modules
	 */
	static function updateReport_ListofModuleInfos($module_list, $related_modules) {
		if(self::$_report_listofmodules_cache === false) {
			self::$_report_listofmodules_cache = array(
				'module_list' => $module_list,
				'related_modules' => $related_modules
			);
		}
	}

	/** Report module information based on used. */
	/** @var array<int|string, array<int|string, array<string, mixed>>> */
	static $_reportmodule_infoperuser_cache = array();
	/**
	 * @param int|string|null $userid
	 * @param int|string $reportid
	 * @return array<string, mixed>|false
	 */
	static function lookupReport_Info($userid, $reportid) {

		if(isset(self::$_reportmodule_infoperuser_cache[$userid])) {
			if(isset(self::$_reportmodule_infoperuser_cache[$userid][$reportid])) {
				return self::$_reportmodule_infoperuser_cache[$userid][$reportid];
			}
		}
		return false;
	}
	/**
	 * @param int|string|null $userid
	 * @param int|string $reportid
	 * @param string $primarymodule
	 * @param int|string $folderid
	 * @return void
	 * @param string|null $secondarymodules
	 * @param string|null $reporttype
	 * @param string|null $reportname
	 * @param string|null $description
	 * @param int|string|null $owner
	 * @param string|null $joinColumn
	 */
	static function updateReport_Info($userid, $reportid, $primarymodule, $secondarymodules, $reporttype,
	$reportname, $description, $folderid, $owner, $joinColumn) {
		if(!isset(self::$_reportmodule_infoperuser_cache[$userid])) {
			self::$_reportmodule_infoperuser_cache[$userid] = array();
		}
		if(!isset(self::$_reportmodule_infoperuser_cache[$userid][$reportid])) {
			self::$_reportmodule_infoperuser_cache[$userid][$reportid] = array (
				'reportid'        => $reportid,
				'primarymodule'   => $primarymodule,
				'secondarymodules'=> $secondarymodules,
				'reporttype'      => $reporttype,
				'reportname'      => $reportname,
				'description'     => $description,
				'folderid'        => $folderid,
				'owner'           => $owner,
				'join_column'     => $joinColumn
			);
		}
	}

	/** Report module sub-ordinate users information. */
	/** @var array<int|string, list<string|null>> */
	static $_reportmodule_subordinateuserid_cache = array();
	/**
	 * @param int|string $reportid
	 * @return list<string|null>|false
	 */
	static function lookupReport_SubordinateUsers($reportid) {
		if(isset(self::$_reportmodule_subordinateuserid_cache[$reportid])) {
			return self::$_reportmodule_subordinateuserid_cache[$reportid];
		}
		return false;
	}
	/**
	 * @param int|string $reportid
	 * @return void
	 * @param list<string|null> $userids
	 */
	static function updateReport_SubordinateUsers($reportid, $userids) {
		self::$_reportmodule_subordinateuserid_cache[$reportid] = $userids;
	}

	/** Report module information based on used. */
	/** @var array<int|string, array<int|string, array<string, mixed>>> */
	static $_reportmodule_scheduledinfoperuser_cache = array();
	/**
	 * @param int|string $reportid
	 * @param int|string $userid
	 * @return array<string, mixed>|false
	 */
	static function lookupReport_ScheduledInfo($userid, $reportid) {

		if(isset(self::$_reportmodule_scheduledinfoperuser_cache[$userid])) {
			if(isset(self::$_reportmodule_scheduledinfoperuser_cache[$userid][$reportid])) {
				return self::$_reportmodule_scheduledinfoperuser_cache[$userid][$reportid];
			}
		}
		return false;
	}
	/**
	 * @param int|string $reportid
	 * @param bool $isScheduled
	 * @param int|string $userid
	 * @return void
	 * @param string|null $scheduledFormat
	 * @param mixed $scheduledInterval
	 * @param mixed $scheduledRecipients
	 * @param string|null $scheduledTime
	 */
	static function updateReport_ScheduledInfo($userid, $reportid, $isScheduled, $scheduledFormat, $scheduledInterval, $scheduledRecipients, $scheduledTime) {
		if(!isset(self::$_reportmodule_scheduledinfoperuser_cache[$userid])) {
			self::$_reportmodule_scheduledinfoperuser_cache[$userid] = array();
		}
		if(!isset(self::$_reportmodule_scheduledinfoperuser_cache[$userid][$reportid])) {
			self::$_reportmodule_scheduledinfoperuser_cache[$userid][$reportid] = array (
				'reportid'				=> $reportid,
				'isScheduled'			=> $isScheduled,
				'scheduledFormat'		=> $scheduledFormat,
				'scheduledInterval'		=> $scheduledInterval,
				'scheduledRecipients'	=> $scheduledRecipients,
				'scheduledTime'			=> $scheduledTime,
			);
		}
	}

    /** @var string|null */
    static $_outgoingMailFromEmailAddress;
    /**
     * @param string $email
     * @return void
     */
    public static function setOutgoingMailFromEmailAddress($email) {
        self::$_outgoingMailFromEmailAddress = $email;
    }
    /**
     * @return string|null
     */
    public static function getOutgoingMailFromEmailAddress() {
        return self::$_outgoingMailFromEmailAddress;
    }

    /** @var array<string, string> */
    static $_userSignature = array();
    /**
     * @return void
     * @param string|null $userName null はキー '' として扱われる（send_mail() の送信者名が null のとき）
     * @param string $signature
     */
    public static function setUserSignature($userName, $signature) {
        self::$_userSignature[$userName] = $signature;
    }
    /**
     * @param string|null $userName null はキー '' として扱われる（send_mail() の送信者名が null のとき）
     * @return string
     */
    public static function getUserSignature($userName) {
        return self::$_userSignature[$userName];
    }

    /** @var array<string, string> */
    static $_userFullName = array();
    /**
     * @return void
     * @param string|null $userName null はキー '' として扱われる（send_mail() の送信者名が null のとき）
     * @param string $fullName
     */
    public static function setUserFullName($userName, $fullName) {
        self::$_userFullName[$userName] = $fullName;
    }
    /**
     * @param string|null $userName null はキー '' として扱われる（send_mail() の送信者名が null のとき）
     * @return string
     */
    public static function getUserFullName($userName) {
        return self::$_userFullName[$userName];
    }

	/** @var array<string, array<string, array<string, mixed>>> */
	static $_report_field_bylabel = array();
	/**
	 * @param string $module
	 * @param string $label
	 * @return array<string, mixed>
	 */
	public static function getReportFieldByLabel($module, $label) {
		return self::$_report_field_bylabel[$module][$label];
	}

	/**
	 * @param string $module
	 * @param string $label
	 * @return void
	 * @param array<string, mixed> $fieldInfo
	 */
	public static function setReportFieldByLabel($module, $label, $fieldInfo) {
		self::$_report_field_bylabel[$module][$label] = $fieldInfo;
	}
    
    /** Record group Id */
	/** @var array<int|string, int|string|null> */
	static $_record_groupid_cache = array();
	/**
	 * @param int|string $record
	 * @return int|string|false|null
	 */
	static function lookupRecordGroup($record) {
		if(isset(self::$_record_groupid_cache[$record])) {
			return self::$_record_groupid_cache[$record];
		}
		return false;
	}
	
	/**
	 * @param int|string $record
	 * @param int|string $groupId
	 * @return void
	 */
	static function updateRecordGroup($record, $groupId) {
		self::$_record_groupid_cache[$record] = $groupId;
	}
}

?>