<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

use Webauthn\PublicKeyCredentialSource;
use Webauthn\Denormalizer\WebauthnSerializerFactory;
use Webauthn\AttestationStatement\AttestationStatementSupportManager;
use Webauthn\AttestationStatement\NoneAttestationStatementSupport;

/**
 * getInstanceFromUserObject() が Users のプロパティ（get_object_vars の結果）をすべてこのモデルに
 * 動的プロパティとして写すため、Users と同じ名前のプロパティを持つ（getInstanceById などで作ったときは無い）。
 * 呼び出し側は Users と同じように ->id などを読んでいるので、型を書いておく。
 *
 * @property int|string|null $id
 * @property string $is_admin 'on' / 'off'
 * @property array<string, mixed> $column_fields
 * @property string $user_name
 * @property string $first_name
 * @property string $last_name
 * @property string $email1
 * @property string $language
 * @property string $time_zone
 * @property string|null $phone_crm_extension PBXManager の内線番号（getInstanceFromUserObject() で写したときだけある）
 * @property string $date_format
 * @property string|null $theme テーマ名
 * @property string $roleid
 * @property int|string $currency_id
 * @property string $currency_symbol_placement '$1.0' または '1.0$'
 * @property string $currency_grouping_separator
 * @property string $currency_decimal_separator
 * @property string $currency_grouping_pattern '123,456,789' など
 * @property int|string $no_of_currency_decimals 通貨の小数の桁数
 *
 * 動的プロパティを前提にしていることを明示する（PHP 8.2 以降の非推奨警告も出なくなる。PHPStan はこれが無いと @property を読まない）
 */
#[\AllowDynamicProperties]
class Users_Record_Model extends Vtiger_Record_Model {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var mixed 左のパネルを隠すか（画面から送られた showPanel の値） */
	public $leftpanelhide;
	
	/**
	 * Checks if the key is in property or data.
	 * @param string $key
	 * @return bool
	 */
	public function has($key) {
		return property_exists($this, $key) || parent::has($key);
	}

	/**
	 * Gets the value of the key . First it will check whether specified key is a property if not it
	 *  will get from normal data attribure from base class
	 * @param string $key - property or key name
	 * @return mixed
	 */
	public function get($key) {
		if(property_exists($this, $key)) {
			return $this->$key;
		}
		return parent::get($key);
	}
    
    /**
     * Sets the value of the key . First it will check whether specified key is a property if not it
     * will set from normal set from base class
     * @param string $key - property or key name
     * @param mixed $value
     * @return $this
     */
    public function set($key, $value) {
        if(property_exists($this, $key)) {
            $this->$key = $value;
        }
        parent::set($key, $value);
        return $this;
    }

	/**
	 * Function to get the Detail View url for the record
	 * @return string - Record Detail View Url
	 */
	public function getDetailViewUrl() {
		$module = $this->getModule();
		return 'index.php?module='.$this->getModuleName().'&parent=Settings&view='.$module->getDetailViewName().'&record='.$this->getId();
	}
	
	/**
	 * Function to get the Detail View url for the Preferences page
	 * @return string - Record Detail View Url
	 */
	public function getPreferenceDetailViewUrl() {
		$module = $this->getModule();
		return 'index.php?module='.$this->getModuleName().'&view=PreferenceDetail&parent=Settings&record='.$this->getId();
	}
	
	/**
	 * @return string
	 */
	public function getCalendarSettingsDetailViewUrl(){
		return 'index.php?module=' .$this->getModuleName() . '&parent=Settings&view=Calendar&record='.$this->getId();
	}
	
	/**
	 * @return string
	 */
	public function getCalendarSettingsEditViewUrl(){
		return 'index.php?module='.$this->getModuleName() . '&parent=Settings&view=Calendar&mode=Edit&record='.$this->getId();
	}
    
    /**
     * @return string
     */
    public function getMyTagSettingsListUrl() {
        return 'index.php?module=Tags&parent=Settings&view=List&record='.$this->getId();
    }
	/**
	 * Function to get the url for the Profile page
	 * @return string - Profile Url
	 */
	public function getProfileUrl() {
		$module = $this->getModule();
		return 'index.php?module=Users&view=ChangePassword&mode=Profile';
	}
	
	/**
	 * Function to get the Edit View url for the record
	 * @return string - Record Edit View Url
	 */
	public function getEditViewUrl() {
		$module = $this->getModule();
		return 'index.php?module='.$this->getModuleName().'&parent=Settings&view='.$module->getEditViewName().'&record='.$this->getId();
	}

	/**
	 * Function to get the Edit View url for the Preferences page
	 * @return string - Record Detail View Url
	 */
	public function getPreferenceEditViewUrl() {
		$module = $this->getModule();
		return 'index.php?module='.$this->getModuleName().'&view=PreferenceEdit&parent=Settings&record='.$this->getId();
	}

	/**
	 * Function to get the Delete Action url for the record
	 * @return string - Record Delete Action Url
	 */
	public function getDeleteUrl() {
		$module = $this->getModule();
		return 'index.php?module='.$this->getModuleName().'&parent=Settings&view='.$module->getDeleteActionName().'User&record='.$this->getId();
	}

	/**
	 * @return string
	 */
	public function getChangeUsernameUrl(){
		return 'index.php?module='.$this->getModuleName().'&view=EditAjax&mode=changeUsername&record='.$this->getId();
	}

	/**
	 * @return string
	 */
	public function getChangePwdUrl(){
		return 'index.php?module='.$this->getModuleName().'&view=EditAjax&mode=changePassword&recordId='.$this->getId();
	}

	/**
	 * Function to check whether the user is an Admin user
	 * @return bool true/false
	 */
	public function isAdminUser() {
		$adminStatus = $this->get('is_admin');
		if ($adminStatus == 'on') {
			return true;
		}
		return false;
	}

	/**
	 * Function to get the module name
	 * @return string Module Name
	 */
	public function getModuleName() {
		$module = $this->getModule();
		if($module) {
			return parent::getModuleName();
		}
		//get from the class propety module_name
		return $this->get('module_name');
	}

	/**
	 * Function to save the current Record Model
	 * @return void
	 */
	public function save() {
        $newUser = false;
        $userId = $this->getId();
        
        if(empty($userId)) {
            $newUser = true;
        }
		parent::save();
		$this->saveTagCloud();
        $this->addDashboardTabs();
	}
    
    /**
     * Funtion to add default Dashboard Tab in Vtiger7 Home Page
     * @return void
     */
    function addDashboardTabs(){
        $db = PearDatabase::getInstance();
        $tabs = array("1"=>array('name'=>"My Dashboard",'app'=>'','module' =>''));
        $isDefault = 1;
        foreach($tabs as $seq => $tabName){
            $appName = $tabName['app'];
            $moduleName = $tabName['module'];
            $tabName = $tabName['name'];
           
            $db->pquery("INSERT INTO vtiger_dashboard_tabs(tabname,userid,isdefault,sequence,appname,modulename) VALUES(?,?,?,?,?,?) ON DUPLICATE KEY UPDATE tabname=?,userid=?,appname=?,modulename=?",
                    array($tabName, $this->getId(),$isDefault,$seq,$appName,$moduleName,$tabName, $this->getId(),$appName, $moduleName));
        }
    }

	/**
	 * Function to get all the Home Page components list
	 * @return array<string, string> List of the Home Page components
	 */
	public function getHomePageComponents() {
		/** @var Users $entity */
		$entity = $this->getEntity();
		$homePageComponents = $entity->getHomeStuffOrder($this->getId());
		return $homePageComponents;
	}

	/** @var array<int|string, Users_Record_Model> ユーザー ID => Users_Record_Model */
	public static $currentUserModels = array();
	/**
	 * Static Function to get the instance of the User Record model for the current user
	 * @return Users_Record_Model instance
	 */
	public static function getCurrentUserModel() {
		//TODO : Remove the global dependency
		/** @var Users|null $currentUser */
		$currentUser = vglobal('current_user');
		if(!empty($currentUser)) {
			
			// Optimization to avoid object creation every-time
			// Caching is per-id as current_user can get swapped at runtime (ex. workflow)
			$currentUserModel = NULL;
			if (isset(self::$currentUserModels[$currentUser->id])) {
				$currentUserModel = self::$currentUserModels[$currentUser->id];
				if ($currentUser->column_fields['modifiedtime'] != $currentUserModel->get('modifiedtime')) {
					$currentUserModel = NULL;
		}
			}
			if (!$currentUserModel) {
				$currentUserModel = self::getInstanceFromUserObject($currentUser);
				self::$currentUserModels[$currentUser->id] = $currentUserModel;
			}
			return $currentUserModel;
		}
		return new self();
	}

	/**
	 * Static Function to get the instance of the User Record model from the given Users object
	 * @param Users $userObject
	 * @return Users_Record_Model instance
	 */
	public static function getInstanceFromUserObject($userObject) {
		$objectProperties = get_object_vars($userObject);
		$userModel = new self();
		foreach($objectProperties as $properName=>$propertyValue){
			$userModel->$properName = $propertyValue;
		}
		/** @var array<string, mixed> $userColumnFields Users の column_fields は常に配列（retrieve_entity_info() も配列に入れる） */
		$userColumnFields = $userObject->column_fields;
		// setData()・setModule()・setEntity() は自身を返す
		$userModel->setData($userColumnFields);
		$userModel->setModule('Users');
		$userModel->setEntity($userObject);
		return $userModel;
	}

	/**
	 * Static Function to get the instance of all the User Record models
	 * @param bool $onlyActive
	 * @param bool $excludeDefaultAdmin
	 * @return array<int|string, Users_Record_Model> - List of Users_Record_Model instances
	 */
	public static function getAll($onlyActive=true, $excludeDefaultAdmin = true) {
		$db = PearDatabase::getInstance();

		$sql = 'SELECT id FROM vtiger_users';
		$params = array();
		if($onlyActive) {
			$sql .= ' WHERE status = ?';
			$params[] = 'Active';
		}
		$result = $db->pquery($sql, $params);

		$noOfUsers = $db->num_rows($result);
		$users = array();
		if($noOfUsers > 0) {
			$focus = new Users();
			for($i=0; $i<$noOfUsers; ++$i) {
				/** @var string $userId id 列は NOT NULL */
				$userId = $db->query_result($result, $i, 'id');
				$focus->id = $userId;
				$focus->retrieve_entity_info($userId, 'Users');

				$userModel = self::getInstanceFromUserObject($focus);
				$users[$userModel->getId()] = $userModel;
			}
		}
		return $users;
	}

	/**
	 * Function returns the Subordinate users
	 * @return array<int|string, mixed> ユーザー ID => ラベル
	 */
	function getSubordinateUsers() {
		/** @var Users_Privileges_Model|null $privilegesModel */
		$privilegesModel = $this->get('privileges');

		if(empty($privilegesModel)) {
			$privilegesModel = Users_Privileges_Model::getInstanceById($this->getId());
			$this->set('privileges', $privilegesModel);
		}

		$subordinateUsers = array();
		/** @var array<string, array<int, int>>|null $subordinateRoleUsers user_privileges_*.php の $subordinate_roles_users（ロール ID => ユーザー ID の一覧） */
		$subordinateRoleUsers = $privilegesModel->get('subordinate_roles_users');
		if($subordinateRoleUsers) {
			foreach($subordinateRoleUsers as $role=>$users) {
				foreach($users as $user) {
					$subordinateUsers[$user] = $privilegesModel->get('userlabel');
				}
			}
		}
		return $subordinateUsers;
	}

	/**
	 * Function returns the Users Parent Role
	 * @return string
	 */
	function getParentRoleSequence() {
		/** @var Users_Privileges_Model|null $privilegesModel */
		$privilegesModel = $this->get('privileges');

		if(empty($privilegesModel)) {
			$privilegesModel = Users_Privileges_Model::getInstanceById($this->getId());
			$this->set('privileges', $privilegesModel);
		}

		/** @var string $parentRoleSequence user_privileges_*.php の $current_user_parent_role_seq（H1::H2 など） */
		$parentRoleSequence = $privilegesModel->get('parent_role_seq');
		return $parentRoleSequence;
	}

	/**
	 * Function returns the Users Current Role
	 * @return string
	 */
	function getRole() {
		/** @var Users_Privileges_Model|null $privilegesModel */
		$privilegesModel = $this->get('privileges');

		if(empty($privilegesModel)) {
			$privilegesModel = Users_Privileges_Model::getInstanceById($this->getId());
			$this->set('privileges', $privilegesModel);
		}

		/** @var string $roleId */
		$roleId = $privilegesModel->get('roleid');
		return $roleId;
	}
    
    /**
     * Function returns User Current Role Name
     * @return string
     */
    function getUserRoleName(){
        global $adb;
        $roleName = null;
        $roleId = $this->get('roleid');
        $query = "SELECT rolename from vtiger_role WHERE roleid = ?";
        $result = $adb->pquery($query, array($roleId));
        if($result){
            $roleName = $adb->query_result($result, 0,'rolename');
        }
        return $roleName;
    }
    

	/**
	 * Function returns List of Accessible Users for a Module
	 * @param string $module
	 * @return array<int|string, string> ユーザー ID => 名前
	 */
	public function getAccessibleUsersForModule($module) {
		$currentUser = Users_Record_Model::getCurrentUserModel();
		$curentUserPrivileges = Users_Privileges_Model::getCurrentUserPrivilegesModel();

		if($currentUser->isAdminUser() || $curentUserPrivileges->hasGlobalWritePermission()) {
			$users = $this->getAccessibleUsers("",$module);
		} else {
			$sharingAccessModel = Settings_SharingAccess_Module_Model::getInstance($module);
			if($sharingAccessModel && $sharingAccessModel->isPrivate()) {
				$users = $this->getAccessibleUsers('private',$module);
			} else {
				$users = $this->getAccessibleUsers("",$module);
			}
		}
		return $users;
	}

	/**
	 * Function returns List of Accessible Users for a Module
	 * @param string $module
	 * @return array<int|string, string> グループ ID => 名前
	 */
	public function getAccessibleGroupForModule($module) {
		$currentUser = Users_Record_Model::getCurrentUserModel();
		$curentUserPrivileges = Users_Privileges_Model::getCurrentUserPrivilegesModel();

		if($currentUser->isAdminUser() || $curentUserPrivileges->hasGlobalWritePermission()) {
			$groups = $this->getAccessibleGroups("",$module);
		} else {
			$sharingAccessModel = Settings_SharingAccess_Module_Model::getInstance($module);
			if($sharingAccessModel && $sharingAccessModel->isPrivate()) {
				$groups = $this->getAccessibleGroups('private',$module);
			} else {
				$groups = $this->getAccessibleGroups("",$module);
			}
		}
		return $groups;
	}

	/**
	 * Function to get Images Data
	 * @return list<array<string, mixed>> list of Image names and paths（id / orgname / path / name / url）
	 */
	public function getImageDetails() {
        global $site_URL;
		$db = PearDatabase::getInstance();

		$imageDetails = array();
		$recordId = $this->getId();

		if ($recordId) {
                        // Not a good approach to get all the fields if not required(May lead to Performance issue)
			$query = "SELECT vtiger_attachments.attachmentsid, vtiger_attachments.path, vtiger_attachments.name FROM vtiger_attachments
                                  LEFT JOIN vtiger_salesmanattachmentsrel ON vtiger_salesmanattachmentsrel.attachmentsid = vtiger_attachments.attachmentsid
                                  WHERE vtiger_salesmanattachmentsrel.smid=?";

			$result = $db->pquery($query, array($recordId));

			$imageId = $db->query_result($result, 0, 'attachmentsid');
			$imagePath = $db->query_result($result, 0, 'path');
			$imageName = $db->query_result($result, 0, 'name');
            $url = \Vtiger_Functions::getFilePublicURL($imageId, $imageName);

			//decode_html - added to handle UTF-8 characters in file names
			$imageOriginalName = urlencode(decode_html($imageName));
            if($url) {
                $url = $site_URL.$url;
            }

			$imageDetails[] = array(
					'id' => $imageId,
					'orgname' => $imageOriginalName,
					'path' => $imagePath.$imageId,
					'name' => $imageName,
                    'url'  => $url
			);
		}
		return $imageDetails;
	}


    /**
	 * Function to get all the accessible users
	 * @param string $private
	 * @param string|false $module false（既定値）のときは get_user_array() がリクエストのモジュール名を使う
	 * @return array<int|string, string> ユーザー ID => 名前
	 */
	public function getAccessibleUsers($private="",$module = false) {
		$currentUserRoleModel = $this->getRoleModel();
		/** @var string|null $allowAssignedRecordsTo vtiger_role.allowassignedrecordsto（'1' '2' '3'） */
		$allowAssignedRecordsTo = $currentUserRoleModel->get('allowassignedrecordsto');
		$accessibleUser = Vtiger_Cache::get('vtiger-'.$this->getRole().'-'.$allowAssignedRecordsTo, 'accessibleusers');
        if(empty($accessibleUser)) {
			if($allowAssignedRecordsTo === '1' || $private == 'Public') {
				$accessibleUser = get_user_array(false, "ACTIVE", "", $private,$module);
			} else if($allowAssignedRecordsTo === '2'){
				$accessibleUser = $this->getSameLevelUsersWithSubordinates();
			} else if($allowAssignedRecordsTo === '3') {
				$accessibleUser = $this->getRoleBasedSubordinateUsers();
			}
			Vtiger_Cache::set('vtiger-'.$this->getRole().'-'.$allowAssignedRecordsTo, 'accessibleusers',$accessibleUser);
		}
		return $accessibleUser;
	}

	/**
	 * ユーザーのロールのモデルを返す
	 * @return Settings_Roles_Record_Model
	 */
	private function getRoleModel() {
		$roleModel = Settings_Roles_Record_Model::getInstanceById($this->getRole());
		if ($roleModel === null) {
			// ユーザーには必ずロールがある。見つからないときは、元の処理（null に対するメソッド呼び出し）と同じく Error にする
			throw new Error('Role not found: '.$this->getRole());
		}
		return $roleModel;
	}

	/**
	 * Function to get same level and subordinates Users
	 * @return array<int|string, mixed> Users
	 */
	public function getSameLevelUsersWithSubordinates(){
		$currentUserRoleModel = $this->getRoleModel();
		$sameLevelRoles = $currentUserRoleModel->getSameLevelRoles();
		$sameLevelUsers = $this->getAllUsersOnRoles($sameLevelRoles);
		$subordinateUsers = $this->getRoleBasedSubordinateUsers();
		foreach ($subordinateUsers as $userId => $userName) {
			$sameLevelUsers[$userId] = $userName;
		}
		return $sameLevelUsers;
	}
	
	/**
	 * Function to get subordinates Users
	 * @return array<int|string, mixed> Users
	 */
	public function getRoleBasedSubordinateUsers(){
		$currentUserRoleModel = $this->getRoleModel();
		$childernRoles = $currentUserRoleModel->getAllChildren();
		$users = $this->getAllUsersOnRoles($childernRoles);
        $currentUserDetail = array($this->getId() => $this->get('userlabel'));
        $users = $currentUserDetail + $users;
        return $users;
	}

	/**
	 * Function to get the users based on Roles
	 * @param array<int|string, Settings_Roles_Record_Model> $roles
	 * @return array<int|string, string|null> ユーザー ID => ラベル
	 */
	public function getAllUsersOnRoles($roles) {
		$db = PearDatabase::getInstance();
		$roleIds = array();
		foreach ($roles as $key => $role) {
			$roleIds[] = $role->getId();
		}
        
        if(empty($roleIds)) {
            return array();
        }
        
		$sql = 'SELECT userid FROM vtiger_user2role WHERE roleid IN ('.  generateQuestionMarks($roleIds).')';
		$result = $db->pquery($sql, $roleIds);
		$noOfUsers = $db->num_rows($result);
		$userIds = array();
		$subUsers = array();
		if($noOfUsers > 0) {
			for($i=0; $i<$noOfUsers; ++$i) {
				$userIds[] = $db->query_result($result, $i, 'userid');
			}
			$query = 'SELECT id, userlabel FROM vtiger_users WHERE status = ? AND id IN ('.  generateQuestionMarks($userIds).')';
			$result = $db->pquery($query, array('ACTIVE', $userIds));
			$noOfUsers = $db->num_rows($result);
			for($j=0; $j<$noOfUsers; ++$j) {
				$userId = $db->query_result($result, $j,'id');
				$subUsers[$userId] = $db->query_result($result, $j, 'userlabel');
			}
		}
		return $subUsers;
	}
	
	/**
	 * Function to get all the accessible groups
	 * @param string $private
	 * @param string|false $module false（既定値）のときは get_group_array() がリクエストのモジュール名を使う
	 * @return array<int|string, string> グループ ID => 名前
	 */
	public function getAccessibleGroups($private="",$module = false) {
        global $default_charset;
		//TODO:Remove dependence on $_REQUEST for the module name in the below API
        $accessibleGroups = Vtiger_Cache::get('vtiger-'.$private, 'accessiblegroups');
        if(!$accessibleGroups){
            $accessibleGroups = get_group_array(false, "ACTIVE", "", $private,$module);
            Vtiger_Cache::set('vtiger-'.$private, 'accessiblegroups',$accessibleGroups);
        }
        if (!empty($accessibleGroups)) {
            foreach ($accessibleGroups as $groupId => $groupName) {
                $accessibleGroups[$groupId] = html_entity_decode($groupName, ENT_QUOTES, $default_charset);
            }
        }

        return $accessibleGroups;
	}

	/**
	 * Function to get privillage model
	 * @return Users_Privileges_Model $privillage model
	 */
	public function getPrivileges() {
		/** @var Users_Privileges_Model|null $privilegesModel */
		$privilegesModel = $this->get('privileges');

		if (empty($privilegesModel)) {
			$privilegesModel = Users_Privileges_Model::getInstanceById($this->getId());
			$this->set('privileges', $privilegesModel);
		}

		return $privilegesModel;
	}

	/**
	 * Function to get user default activity view
	 * @return string
	 */
	public function getActivityView() {
		/** @var string $activityView ユーザーの項目 activity_view（'Today' 'This Week' など） */
		$activityView = $this->get('activity_view');
		return $activityView;
	}

	/**
	 * Function to delete corresponding image
	 * @param mixed $imageId
	 * @return bool
	 */
	public function deleteImage($imageId) {
		$db = PearDatabase::getInstance();

		$checkResult = $db->pquery('SELECT smid FROM vtiger_salesmanattachmentsrel WHERE attachmentsid = ?', array($imageId));
		$smId = $db->query_result($checkResult, 0, 'smid');

		if ($this->getId() === $smId) {
			$db->pquery('DELETE FROM vtiger_attachments WHERE attachmentsid = ?', array($imageId));
			$db->pquery('DELETE FROM vtiger_salesmanattachmentsrel WHERE attachmentsid = ?', array($imageId));
            $db->pquery('DELETE FROM vtiger_crmentity WHERE crmid = ?',array($imageId));
			return true;
		}
		return false;
	}


	/**
	 * Function to get the Day Starts picklist values
	 * @param array<string, array<string, Vtiger_Field_Model>> $stucturedValues ブロック名 => 項目名 => 項目
	 * @return array<string, array<int|string, array<string, array<int|string, string>>>>
	 */
	public static function getDayStartsPicklistValues($stucturedValues){
		$fieldModel = $stucturedValues['LBL_CALENDAR_SETTINGS'];
		$hour_format = $fieldModel['hour_format']->getPicklistValues();
		$start_hour = $fieldModel['start_hour']->getPicklistValues();

		$defaultValues = array('00:00'=>'12:00 AM','01:00'=>'01:00 AM','02:00'=>'02:00 AM','03:00'=>'03:00 AM','04:00'=>'04:00 AM','05:00'=>'05:00 AM',
					'06:00'=>'06:00 AM','07:00'=>'07:00 AM','08:00'=>'08:00 AM','09:00'=>'09:00 AM','10:00'=>'10:00 AM','11:00'=>'11:00 AM','12:00'=>'12:00 PM',
					'13:00'=>'01:00 PM','14:00'=>'02:00 PM','15:00'=>'03:00 PM','16:00'=>'04:00 PM','17:00'=>'05:00 PM','18:00'=>'06:00 PM','19:00'=>'07:00 PM',
					'20:00'=>'08:00 PM','21:00'=>'09:00 PM','22:00'=>'10:00 PM','23:00'=>'11:00 PM');

		$picklistDependencyData = array();
		foreach ($hour_format as $value) {
			if($value == 24){
				$picklistDependencyData['hour_format'][$value]['start_hour'] = $start_hour;
			}else{
				$picklistDependencyData['hour_format'][$value]['start_hour'] = $defaultValues;
			}
		}
		if(empty($picklistDependencyData['hour_format']['__DEFAULT__']['start_hour'])) {
			$picklistDependencyData['hour_format']['__DEFAULT__']['start_hour'] = $defaultValues;
		}
		return $picklistDependencyData;
	}

	/**
	 * Function returns if tag cloud is enabled or not
	 * @return bool
	 */
	function getTagCloudStatus() {
		$db = PearDatabase::getInstance();
		$query = "SELECT visible FROM vtiger_homestuff WHERE userid=? AND stufftype='Tag Cloud'";
		$visibilityResult = $db->pquery($query, array($this->getId()));
		$visibility = $db->query_result($visibilityResult, 0, 'visible');
		if($visibility == 0) {
			return true;
		} 
		return false; 
	}

	/**
	 * Function saves tag cloud
	 * @return void
	 */
	function saveTagCloud() {
		$db = PearDatabase::getInstance();
		$db->pquery("UPDATE vtiger_homestuff SET visible = ? WHERE userid=? AND stufftype='Tag Cloud'",
				array($this->get('tagcloud'), $this->getId()));
	}

	/**
	 * Function to get user groups
	 * @param int|string $userId
	 * @return list<string>|null - groupId's
	 */
	public static function getUserGroups($userId){
        self::getAllUserGroups();
        // グループに属していないユーザーは null
        return self::$allUserGroups[$userId] ?? null;
	}
    
	/** @var array<int|string, list<string>>|null ユーザー ID => グループ ID の一覧 */
    static $allUserGroups;
    /**
	 * Function to get all users groups
	 * @return array<int|string, list<string>>|null - all users groupId's
	 */
    public static function getAllUserGroups() {
        if (empty(self::$allUserGroups)) {
            $db = PearDatabase::getInstance();
            $query = "SELECT * FROM vtiger_users2group";
            $result = $db->pquery($query, array());
            for ($i = 0; $i < $db->num_rows($result); $i++) {
                $userId = $db->query_result($result, $i, 'userid');
                $userGroups = self::$allUserGroups[$userId] ?? array();
                /** @var string $groupId groupid 列は NOT NULL */
                $groupId = $db->query_result($result, $i, 'groupid');
                $userGroups[] = $groupId;
                self::$allUserGroups[$userId] = $userGroups;
            }
        }
		return self::$allUserGroups;
    }

	/**
	 * Function returns the users activity reminder in seconds
	 * @return int|float|string 秒数。設定が無ければ ''
	 */
	function getCurrentUserActivityReminderInSeconds() {
		$activityReminder = isset($this->reminder_interval) ? $this->reminder_interval : 0;
		$activityReminderInSeconds = '';
		if($activityReminder != 'None') {
			preg_match('/([0-9]+)[\s]([a-zA-Z]+)/', $activityReminder, $matches);
			if($matches) {
				$number = $matches[1];
				$string = $matches[2];
				if($string) {
					switch($string) {
						case 'Minute':
						case 'Minutes': $activityReminderInSeconds = $number * 60;			break;
						case 'Hour'   : $activityReminderInSeconds = $number * 60 * 60;		break;
						case 'Day'    : $activityReminderInSeconds = $number * 60 * 60 * 24;break;
						default : $activityReminderInSeconds = '';
					}
				}
			}
		}
		return $activityReminderInSeconds;
	}	
    
    /**
     * Function to get the users count
     * @param bool $onlyActive - If true it returns count of only acive users else only inactive users
     * @return int number of users
     */
    public static function getCount($onlyActive = false) {
        $db = PearDatabase::getInstance();
        $query = 'SELECT 1 FROM vtiger_users ';
        $params = array();
        
        if($onlyActive) {
            $query.= ' WHERE status=? ';
            array_push($params,'active');
        }

        $result = $db->pquery($query,$params);
        
        // 取得に失敗したとき（null）は 0 件とする
        $numOfUsers = (int) $db->num_rows($result);
        return $numOfUsers;
    }
	
	/**
	 * Funtion to get Duplicate Record Url
	 * @return string
	 */
	public function getDuplicateRecordUrl() {
		$module = $this->getModule();
		return 'index.php?module='.$this->getModuleName().'&parent=Settings&view='.$module->getEditViewName().'&record='.$this->getId().'&isDuplicate=true';

	}
	
	/**
	 * Function to get instance of user model by name
	 * @param string $userName
	 * @return Users_Record_Model|false 該当するユーザーがいなければ false
	 */
	public static function getInstanceByName($userName) {
		$db = PearDatabase::getInstance();
		$result = $db->pquery('SELECT id FROM vtiger_users WHERE user_name = ?', array($userName));

		if ($db->num_rows($result)) {
			/** @var Users_Record_Model $userRecordModel */
			$userRecordModel = Users_Record_Model::getInstanceById($db->query_result($result, 0, 'id'), 'Users');
			return $userRecordModel;
		}
		return false;
	}
	
	/**
	 * Function to delete the current Record Model
	 * @return void
	 */
	public function delete() {
		$this->getModule()->deleteRecord($this);
	}
	
	/**
	 * @return bool
	 */
	public function isAccountOwner() {
		$db = PearDatabase::getInstance();
		$query = 'SELECT is_owner FROM vtiger_users WHERE id = ?';
		$isOwnerResult = $db->pquery($query, array($this->getId()));
		$isOwner = $db->query_result($isOwnerResult, 0, 'is_owner');
		if($isOwner == 1) {
			return true;
		} 
		return false;
	}
	
	/**
	 * @return array<int|string, Users_Record_Model> ユーザー ID => Users_Record_Model
	 */
	public static function getActiveAdminUsers() {
		$db = PearDatabase::getInstance();

		$sql = 'SELECT id FROM vtiger_users WHERE status=? AND is_admin=?';
		$result = $db->pquery($sql, array('ACTIVE', 'on'));

		$noOfUsers = $db->num_rows($result);
		$users = array();
		if($noOfUsers > 0) {
			for($i=0; $i<$noOfUsers; ++$i) {
                $focus = new Users();
				/** @var string $userId id 列は NOT NULL */
				$userId = $db->query_result($result, $i, 'id');
				$focus->id = $userId;
				$focus->retrieve_entity_info($userId, 'Users');

				$userModel = self::getInstanceFromUserObject($focus);
				$users[$userModel->getId()] = $userModel;
			}
		}
		return $users;
	}
	
	/**
	 * @param int|string|null $userId ログイン中のユーザーの ID（Users_Record_Model::$id）
	 * @return bool
	 */
	public function isFirstTimeLogin($userId) {
		$db = PearDatabase::getInstance();

		$query = 'SELECT 1 FROM vtiger_crmsetup WHERE userid = ? and setup_status = ?';
		$result = $db->pquery($query, array($userId, 1));
		if($db->num_rows($result) == 0){
			return true;
		}
		return false;
    }
	
	/*
	 * Function to delete user permanemtly from CRM and
	 * assign all record which are assigned to that user
	 * and not transfered to other user to other user
	 * 
	 * @param User Ids of user to be deleted and user
	 * to whom records should be assigned
	 */
	/**
	 * @param int|string $userId
	 * @param int|string $newOwnerId
	 * @return void
	 */
	public static function deleteUserPermanently($userId, $newOwnerId) {
		$db = PearDatabase::getInstance();

		/** @var Users_Record_Model $userRecord */
		$userRecord = Users_Record_Model::getInstanceById($userId, 'Users');
        $credentials = $userRecord->getUserCredential();

        foreach ($credentials as $credential) {
            $credentialId = $credential['id'];
            $userRecord->deleteMultiFactorAuthentication($credentialId);
        }

		$sql = "UPDATE vtiger_crmentity SET smcreatorid=?,smownerid=?,modifiedtime=? WHERE smcreatorid=? AND setype=?";
		$db->pquery($sql, array($newOwnerId, $newOwnerId, date('Y-m-d H:i:s'), $userId,'ModComments'));

		// Update creator Id in vtiger_crmentity table
		$sql = "UPDATE vtiger_crmentity SET smcreatorid = ? WHERE smcreatorid = ? AND setype <> ?";
		$db->pquery($sql, array($newOwnerId, $userId,'ModComments'));

		//update history details in vtiger_modtracker_basic 
		$sql ="update vtiger_modtracker_basic set whodid=? where whodid=?"; 
		$db->pquery($sql, array($newOwnerId, $userId)); 

		//update comments details in vtiger_modcomments 
		$sql ="update vtiger_modcomments set userid=? where userid=?"; 
		$db->pquery($sql, array($newOwnerId, $userId));

		$sql = "DELETE FROM vtiger_users WHERE id=?";
		$db->pquery($sql, array($userId));
	}

	/**
	 * Function to get the Display Name for the record
	 * @return string - Entity Display Name for the record
	 */
	public function getDisplayName() {
		/** @var string|null $userLabel */
		$userLabel = $this->get('userlabel');

		if (!$userLabel) {
			$userLabel = getFullNameFromArray($this->getModuleName(),$this->getData());
		}
		return $userLabel;
	}

	/**
	 * Function to return user object from preference file.
	 * @param int|string $userId
	 * @return Users_Record_Model
	 */
	public static function getInstanceFromPreferenceFile($userId) {
		$focusObj = new Users();
		$focusObj->retrieveCurrentUserInfoFromFile($userId);
		return self::getInstanceFromUserObject($focusObj);
	}
    
    /**
     * Function returns all the subordinates based on Reports To field
     * @param int|string $forUserId
     * @return array<int, int|string> 部下のユーザー ID
     */
    public function getAllSubordinatesByReportsToField($forUserId) {
        $db = PearDatabase::getInstance();
        $result = $db->pquery('SELECT id, reports_to_id FROM vtiger_users where status = ?', array('Active'));
        $rows = $db->num_rows($result);
        // 有効なユーザーがいなければ未定義のまま foreach して警告になっていたため、空の配列で初期化しておく
        $users = array();
        for($i=0; $i<$rows; $i++) {
            $userId = $db->query_result($result, $i, 'id');
            $reportsToId = $db->query_result($result, $i, 'reports_to_id');
            $users[$userId] = $reportsToId;
        }
        $subUsers = array($forUserId);
        foreach($users as $user => $manager) {
            if(in_array($manager, $subUsers)) {
                $subUsers[] = (int)$user;
            }
        }
        $subUsers = array_diff($subUsers, array($forUserId));
        return $subUsers;
    }
    
     /**
	 * Function returns List of Accessible Users given Group
	 * @param int|string $groupId groupid
	 * @return list<int|string|null> of Users>
	 */
	public function getAccessibleGroupUsers($groupId) {
        vimport('~~/include/utils/GetGroupUsers.php');
        $getGroupUsers = new GetGroupUsers();
        $getGroupUsers->getAllUsersInGroup($groupId);
        return $getGroupUsers->group_users;
	}
    /**
	 * Function returns List of All Group Users
	 * @return array<int|string, list<int|string|null>> of Group and Users>
	 */
    public function getAllAccessibleGroupUsers(){
       $groups = $this->getAccessibleGroups();
        $groupUsers = array();
        foreach ($groups as $groupid => $name) {
            $groupUsers[$groupid] = $this->getAccessibleGroupUsers($groupid);
        }
        return $groupUsers;
    }


	/**
	 * Function to change username 
	 * @param string $newUsername
	 * @param string $newpassword
	 * @param string $oldPassword
	 * @param int|string $forUserId
	 * @return array{success: bool, message: string} $reponse
	 */
	public static function changeUsername($newUsername,$newpassword,$oldPassword,$forUserId) {
		$response = array('success'=> false,'message' => 'error');
		$record = self::getInstanceFromPreferenceFile($forUserId);
		$moduleName = $record->getModuleName();
		
		if(!Users_Privileges_Model::isPermittedToChangeUsername($forUserId)) {
			$response['message'] = vtranslate('LBL_PERMISSION_DENIED', $moduleName);
			return $response;
		}

		if($newUsername !== $record->get('user_name')){
			$status = self::isUserExists($newUsername);
			if($status) {
				$response['message'] = vJSTranslate('JS_USER_EXISTS',  $moduleName);
			}else{
				//save new username and password
				$record->set('mode','edit');
				$record->set('user_name',$newUsername);

				try{
					$record->save();
					/** @var Users $users */
					$users = CRMEntity::getInstance('Users');
					$users->retrieveCurrentUserInfoFromFile($forUserId);
					$changePwdResponse = $users->change_password($oldPassword,$newpassword);
					if($changePwdResponse) {
						$response['success'] = true;
						$response['message'] = vtranslate('LBL_USERNAME_CHANGED',  $moduleName);	
					}else{
						$response['message'] = vtranslate('ERROR_CHANGE_USERNAME',  $moduleName);
					}
				}  catch (Exception $e) {
					$response['success'] = false;
					$response['message'] = vtranslate('ERROR_CHANGE_USERNAME',  $moduleName);
				}
			}
		}else{
			$response['message'] = vJSTranslate('JS_ENTERED_CURRENT_USERNAME_MSG', $moduleName);
		}
		return $response;
	}

    /**
	 * Function to change username only
	 * @param string $newUsername
	 * @param int|string $forUserId
	 * @return array{success: bool, message: string} $reponse
	 */
	public static function changeUsernameOnly($newUsername,$forUserId) {
		$response = array('success'=> false,'message' => 'error');
		$record = self::getInstanceFromPreferenceFile($forUserId);
		$moduleName = $record->getModuleName();
		
		if(!Users_Privileges_Model::isPermittedToChangeUsername($forUserId)) {
			$response['message'] = vtranslate('LBL_PERMISSION_DENIED', $moduleName);
			return $response;
		}

		if($newUsername !== $record->get('user_name')){
			$status = self::isUserExists($newUsername);
			if($status) {
				$response['message'] = vJSTranslate('JS_USER_EXISTS',  $moduleName);
			}else{
				//save new username
				$record->set('mode','edit');
				$record->set('user_name',$newUsername);

				try{
					$record->save();
					/** @var Users $users */
					$users = CRMEntity::getInstance('Users');
					$users->retrieveCurrentUserInfoFromFile($forUserId);
                    $response['success'] = true;
                    $response['message'] = vtranslate('LBL_USERNAME_CHANGED',  $moduleName);	
				}  catch (Exception $e) {
					$response['success'] = false;
					$response['message'] = vtranslate('ERROR_CHANGE_USERNAME',  $moduleName);
				}		
			}
		}else{
			$response['message'] = vJSTranslate('JS_ENTERED_CURRENT_USERNAME_MSG', $moduleName);
		}
		return $response;
	}

	/**
	 * Function to check whether user exists in CRM and in VAS
	 * @param string $userName
	 * @return bool $status
	 */
	public static function isUserExists($userName) {
		$userModuleModel = Users_Module_Model::getCleanInstance('Users');
		$status = false;
		// To check username existence in db
		return $userModuleModel->checkDuplicateUser($userName);
	}

	/**
	 * ユーザーの多要素認証の登録情報を返す
	 *
	 * @return list<array{id: string, userid: int|string|null, type: string, device_name: string, totp_secret: string|null, passkey_credential: string|null, created_at: string}>
	 */
	public function getUserCredential() {
		global $adb;
		$userid = $this->getId();
		$query = "SELECT * FROM `vtiger_user_credentials` WHERE `userid` = ?";
		$result = $adb->pquery($query, array($userid));
		$MultiFactorAuth = array();
		if ($adb->num_rows($result) > 0) {
			while($row = $adb->fetch_array($result))
			{
				$MultiFactorAuth[] = array(
					"id" => $row['id'],
					"userid" => $userid,
					"type" => $row['type'],
					"device_name" => $row['device_name'],
					"totp_secret" => $row['totp_secret'],
					"passkey_credential" => $row['passkey_credential'],
					"created_at" => $row['created_at']
				);
			}
		}
		return $MultiFactorAuth;
	}

	/**
	 * @return string|false 登録が無ければ false
	 */
	public function getTotpSecret()
	{
		global $adb;
		$userid = $this->getId();
		$query = "SELECT `totp_secret` FROM `vtiger_user_credentials` WHERE `userid` = ? AND `type` = 'totp'";
		$result = $adb->pquery($query, array($userid));
		if ($adb->num_rows($result) > 0) {
			$row = $adb->fetch_array($result);
			return $row['totp_secret'];
		}
		return false;
	}

	// ユーザーのロック情報を取得するメソッド
	/**
	 * @return array{}|array{signature_count: string, lock_time: string|null} ロック情報が無ければ空の配列
	 */
	public function getUserLock()
	{
		global $adb;
		$userid = $this->getId();
		$query = "SELECT `signature_count`,`lock_time` FROM `vtiger_user_lock` WHERE `userid` = ?";
		$result = $adb->pquery($query, array($userid));
		$userLockList = array();
		if ($adb->num_rows($result) > 0) {
			$row = $adb->fetch_array($result);
			$userLockList = array(
				'signature_count' => $row['signature_count'],
				'lock_time' => $row['lock_time']
			);
		}
		return $userLockList;
	}

	// 試行回数のカウントアップ
	/**
	 * @deprecated Use countUpLoginAttempt() instead
	 * @return void
	 */
	public function countUpSignatureCount()
	{
		$this->countUpLoginAttempt();
	}

	/**
	 * @return void
	 */
	public function setLockTime()
	{
		global $adb;
		$userid = $this->getId();
		$lockTime = date('Y-m-d H:i:s'); // 現在の日時を取得
		$query = "UPDATE `vtiger_user_lock` SET `lock_time` = ? WHERE `userid` = ?";
		$params = array($lockTime, $userid);
		$adb->pquery($query, $params);
	}

	/**
	 * @deprecated Use resetLoginAttempt() instead
	 * @return void
	 */
	public function resetSignatureCount()
	{
		$this->resetLoginAttempt();
	}

	/**
	 * @return void
	 */
	public function resetLockTime()
	{
		global $adb;
		$query = "UPDATE `vtiger_user_lock` SET `lock_time` = NULL WHERE `userid` = ?";
		$params = array($this->getId());
		$adb->pquery($query, $params);
	}

	/**
	 * 多要素認証の試行回数が制限を超えたかどうかを確認するメソッド
	 *
	 * @deprecated Use isLoginAttemptLocked() instead
	 * @return bool true: 制限を超えた、false: 制限内/ロックしない
	 */
	public function isLoginLockedByMFA()
	{
		return $this->isLoginAttemptLocked();
	}

	/**
	 * ログイン試行回数が制限を超えたかどうかを確認
	 * MFA・通常ログイン両方に対応
	 *
	 * @return bool true: 制限超過、false: 制限内
	 */
	public function isLoginAttemptLocked()
	{
		global $adb;
		$userid = $this->getId();
		$query = "SELECT `signature_count` FROM `vtiger_user_lock` WHERE `userid` = ?";
		$params = array($userid);
		$result = $adb->pquery($query, $params);

		$failureCount = Settings_Parameters_Record_Model::getParameterValue("USER_LOCK_COUNT");
		if (!is_numeric($failureCount) || $failureCount <= 0) {
			return false; // 設定なしの場合はロックしない
		}

		$failureCount = (int)$failureCount;
		$totalCount = 0;
		while ($row = $adb->fetch_array($result)) {
			$totalCount += $row['signature_count'];
		}

		return ($totalCount >= $failureCount);
	}

	/**
	 * ログイン試行回数をカウントアップ
	 * パスワード認証・MFA両方で使用
	 * @return void
	 */
	public function countUpLoginAttempt()
	{
		global $adb;
		$query = "INSERT INTO `vtiger_user_lock` (`userid`, `signature_count`, `lock_time`)
		          VALUES (?, 1, NULL)
		          ON DUPLICATE KEY UPDATE `signature_count` = `signature_count` + 1";
		$params = array($this->getId());
		$adb->pquery($query, $params);
	}

	/**
	 * ログイン試行回数をリセット
	 * ログイン成功時に呼び出し
	 * @return void
	 */
	public function resetLoginAttempt()
	{
		global $adb;
		$query = "UPDATE `vtiger_user_lock` SET `signature_count` = 0 WHERE `userid` = ?";
		$params = array($this->getId());
		$adb->pquery($query, $params);
	}

	/**
	 * ユーザーのロック時間が経過しているかどうかを確認するメソッド
	 * ロック時間が設定されていない場合は、ロックされていないとみなす
	 *
	 * @return bool true: ロック時間が経過している、false: ロックされていない
	 */
	public function isLocked()
	{
		global $adb;
		$userid = $this->getId();
		$lock_time = Settings_Parameters_Record_Model::getParameterValue("USER_LOCK_TIME");
		// 数値に変換できない文字だった場合はロック時間が設定されていないとみなす
		if (!is_numeric($lock_time) || $lock_time <= 0) {
			// ロック時間が設定されていない場合は、ロックされて
			return false; // ロック時間が設定されていない場合は、ロックされていないとみなす
		}
		// 数値に変換
		$lock_time = (int)$lock_time;
		// テーブルのlock_timeと$lock_timeを比較して、現在の日時から$lock_time分経過しているかどうかを確認
		$query = "SELECT `lock_time` FROM `vtiger_user_lock` WHERE `userid` = ? AND `lock_time` IS NOT NULL AND `lock_time` > (NOW() - INTERVAL $lock_time MINUTE)";

		$params = array($userid);
		$result = $adb->pquery($query, $params);

		if ($adb->num_rows($result) > 0) {
			return true;
		}
		return false;
	}

	// ユーザーをロックするメソッド
	/**
	 * @return void
	 */
	public function setUserLock()
	{
		global $adb;
		$userid = $this->getId();
		// lock_timeに現在の日時をDATETIME型で設定し、signature_countを0にリセット
		// ただし、すでにロックされている場合は更新しない
		if ($this->isLoginLockedByMFA()) {
			return; // すでにロックされている場合は何もしない
		}
		// ユーザーがロックされていない場合は、ロック時間を現在の日時に設定し、signature_countを0にリセット
		// ここでロック時間を設定し、signature_countをリセット
		// これにより、ユーザーがロックされている場合は、次回のログイン時にロック時間が更新され、signature_countは0にリセットされます
		$userid = $this->getId();
		$lockTime = date('Y-m-d H:i:s'); // 現在の日時を取得
		$query = "UPDATE `vtiger_user_lock` SET `lock_time` = ?, `signature_count` = 0 WHERE `userid` = ?";
		$params = array($lockTime, $userid);
		$adb->pquery($query, $params);
	}

	/**
	 * 多要素の削除を行うメソッド
	 * @param int|string $id
	 * @return true 呼び出し元（Users_DeleteAjax_Action::deleteUserCredential）が === true で成功を判定するため true を返す
	 */
	public function deleteMultiFactorAuthentication($id) {
		global $adb;
		$sql = "DELETE FROM `vtiger_user_credentials` WHERE `id` = ?";
		$params = array($id);
		
		$adb->pquery($sql, $params);
		return true;
	}
	/**
	 * Passkeyの登録を行うメソッド
	 *
	 * @param string $device_name デバイス名
	 * @param PublicKeyCredentialSource $publicKeyCredentialSource 登録するパブリックキー認証情報
	 * @return bool 成功した場合はtrue、失敗した場合はfalse
	 */
	public function passkeyRegisterUserCredential($device_name, $publicKeyCredentialSource) {
		global $adb;
		$userid = $this->getId();
		
		// データベースに保存
		$sql = "INSERT INTO `vtiger_user_credentials` (`userid`, `type`, `device_name`, `passkey_credential`)
				VALUES (?, ?, ?, ?)";
		$params = array(
			$userid,
			'passkey',
			$device_name,
			json_encode($publicKeyCredentialSource) // パブリックキー認証情報をJSON形式で保存
		);

		$adb->pquery($sql, $params);
		// これまでは何も返していなかった（null）。呼び出し元は === false だけを見ているため true を返しても動作は同じ
		return true;
	}

	/**
	 * @param string $totp_secret
	 * @param string $device_name
	 * @return bool 登録できなければ false
	 */
	public function totpRegisterUserCredential($totp_secret, $device_name)
	{
		global $log, $adb;
		$userid = $this->getId();
		if (empty($totp_secret) || empty($device_name)) {
			global $log;
			$log->error("TOTP secret or device name is empty.");
			return false;
		}
		// すでにTOTPが登録されているか確認
		$existingCredentials = $this->getUserCredential();
		if (!empty($existingCredentials)) {
			foreach ($existingCredentials as $credential) {
				if ($credential['type'] === 'totp') {
					$log->error("TOTP already registered for user ID: $userid");
					return false; // 既にTOTPが登録されている場合はエラー
				}
			}
		}
		$sql = "INSERT INTO `vtiger_user_credentials` (`userid`, `type`, `device_name`, `totp_secret`) VALUES (?, ?, ?, ?)";
		$params = array(
			$userid,
			'totp',
			$device_name,
			$totp_secret 
		);
		$adb->pquery($sql, $params);
		// これまでは何も返していなかった（null）。呼び出し元は === false だけを見ているため true を返しても動作は同じ
		return true;
	}

	/**
	 * @return list<string> passkey_credential（JSON）の一覧
	 */
	public function getPasskeyCredentialById() {
		global $adb;
		$userId = $this->getId();
		$failureCount = Settings_Parameters_Record_Model::getParameterValue("USER_LOCK_COUNT");
		// 数値に変換できない文字だった場合は5回をデフォルト値として使用
		if (!is_numeric($failureCount) || $failureCount <= 0) {
			$failureCount = null; // デフォルト値
		}
		// 数値に変換
		$failureCount = (int)$failureCount;
		$query = "SELECT `passkey_credential` FROM `vtiger_user_credentials` WHERE `userid` = ? AND `type` = 'passkey'";
		$result = $adb->pquery($query, array($userId));
		$passkeyList = array();
		while ($row = $adb->fetch_array($result)) {
			$passkeyList[] = $row['passkey_credential'];
		}
		return $passkeyList;
	}

	/**
	 * @return string
	 */
	public function getSharedCalendarTodoView() {
		global $adb;

		$result = $adb->pquery('SELECT sharedcalendartodoview FROM vtiger_users WHERE id = ?', array($this->getId()));
		$sharedcalendartodoview = $adb->query_result($result, 0, 'sharedcalendartodoview');
		if(empty($sharedcalendartodoview)) {
			$sharedcalendartodoview = 'Hidden';
		}

		return $sharedcalendartodoview;
	}
}
