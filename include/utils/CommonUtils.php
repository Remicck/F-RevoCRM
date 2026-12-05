<?php
/*********************************************************************************
 * The contents of this file are subject to the SugarCRM Public License Version 1.1.2
 * ("License"); You may not use this file except in compliance with the
 * License. You may obtain a copy of the License at http://www.sugarcrm.com/SPL
 * Software distributed under the License is distributed on an  "AS IS"  basis,
 * WITHOUT WARRANTY OF ANY KIND, either express or implied. See the License for
 * the specific language governing rights and limitations under the License.
 * The Original Code is:  SugarCRM Open Source
 * The Initial Developer of the Original Code is SugarCRM, Inc.
 * Portions created by SugarCRM are Copyright (C) SugarCRM, Inc.;
 * All Rights Reserved.
 * Contributor(s): ______________________________________.
 ********************************************************************************/
/*********************************************************************************
 * $Header$
 * Description:  Includes generic helper functions used throughout the application.
 * Portions created by SugarCRM are Copyright (C) SugarCRM, Inc.
 * All Rights Reserved.
 * Contributor(s): ______________________________________..
 * ****************************************************************************** */

require_once('include/utils/utils.php'); //new
require_once('include/utils/RecurringType.php');
require_once('include/utils/EmailTemplate.php');
require_once 'include/QueryGenerator/QueryGenerator.php';
require_once 'include/QueryGenerator/EnhancedQueryGenerator.php';
require_once 'include/ListView/ListViewController.php';
require_once 'includes/runtime/Cache.php';

/**
 * @param Users|Users_Record_Model $user
 * @return bool
 */
function is_admin($user) {
	return Vtiger_Functions::userIsAdministrator($user);
}

/**
 * @return string
 */
function parse_calendardate() {
	return Vtiger_Functions::currentUserJSDateFormat();
}

/**
 * @param bool $encode
 * @template T
 * @param T $string
 * @return (T is string ? string|null : T)
 */
function from_html($string, $encode = true) {
	return Vtiger_Functions::fromHTML($string, $encode);
}

/**
 * @template T
 * @param T $string
 * @return (T is string ? string : T)
 */
function fck_from_html($string) {
	return Vtiger_Functions::fromHTML_FCK($string);
}

/**
 * @param bool $encode
 * @param string $string
 * @return string
 */
function popup_from_html($string, $encode = true) {
	return Vtiger_Functions::fromHTML_Popup($string, $encode);
}

/**
 * @param int|string|null $id null や存在しないユーザー ID は null を返す
 * @return numeric-string|null
 */
function fetchCurrency($id) {
	return Vtiger_Functions::userCurrencyId($id);
}

/**
 * @param int|string $currencyid
 * @param bool $show_symbol
 * @return string|null
 */
function getCurrencyName($currencyid, $show_symbol = true) {
	return Vtiger_Functions::getCurrencyName($currencyid, $show_symbol);
}

/**
 * @param string|null $module null や存在しないモジュール名は null を返す
 * @return numeric-string|null
 */
function getTabid($module) {
	return Vtiger_Functions::getModuleId($module);
	}

/**
 * @param bool $onlyactive
 * @param int|string|null $tabid 空のときは $fieldname を項目 ID として探す。見つからなければ false
 * @param string|null $fieldname
 * @return int|string|false
 */
function getFieldid($tabid, $fieldname, $onlyactive = true) {
	return Vtiger_Functions::getModuleFieldId($tabid, $fieldname, $onlyactive);
}

/**
 * @param string $module
 * @return numeric-string|null
 */
function getTabOwnedBy($module) {
	return Vtiger_Functions::getModuleOwner($module);
}

/**
 * @param int|float|string|null $crmid null や存在しない ID は null を返す（ワークフローの式の値など、整数の float も crmid として探す）
 * @return string|null
 */
function getSalesEntityType($crmid) {
	return Vtiger_Functions::getCRMRecordType($crmid);
}

/**
 * @param int|string $account_id
 * @return string|null
 */
function getAccountName($account_id) {
	return Vtiger_Functions::getCRMRecordLabel($account_id);
}

/**
 * @param int|string $product_id
 * @return string|null
 */
function getProductName($product_id) {
	return Vtiger_Functions::getCRMRecordLabel($product_id);
}

/**
 * @param int|string $potential_id
 * @return string|null
 */
function getPotentialName($potential_id) {
	return Vtiger_Functions::getCRMRecordLabel($potential_id);
}

/**
 * @param int|string $contact_id
 * @return string|null
 */
function getContactName($contact_id) {
	return Vtiger_Functions::getCRMRecordLabel($contact_id);
}

/**
 * @param int $row_count
 * @param string $module
 * @param ADORecordSet|false $result
 * @return string
 */
function getFullNameFromQResult($result, $row_count, $module) {
	return Vtiger_Deprecated::getFullNameFromQResult($result, $row_count, $module);
}

/**
 * @param string $module
 * @param array<string, mixed>|TrackableObject $fieldValues 項目名 => 値（VTEntityData::getData() の TrackableObject も来る。添字で読むだけなので ArrayAccess で同じに動く）
 * @return string
 */
function getFullNameFromArray($module, $fieldValues) {
	return Vtiger_Deprecated::getFullNameFromArray($module, $fieldValues);
}

/**
 * @param int|string $campaign_id
 * @return string|null
 */
function getCampaignName($campaign_id) {
	return Vtiger_Functions::getCRMRecordLabel($campaign_id);
}

/**
 * @param int|string $vendor_id
 * @return string|null
 */
function getVendorName($vendor_id) {
	return Vtiger_Functions::getCRMRecordLabel($vendor_id);
}

/**
 * @param int|string $quote_id
 * @return string|null
 */
function getQuoteName($quote_id) {
	return Vtiger_Functions::getCRMRecordLabel($quote_id);
}

/**
 * @param int|string $pricebookid
 * @return string|null
 */
function getPriceBookName($pricebookid) {
	return Vtiger_Functions::getCRMRecordLabel($pricebookid);
}

/**
 * @param int|string $so_id
 * @return string|null
 */
function getSoName($so_id) {
	return Vtiger_Functions::getCRMRecordLabel($so_id);
}

/**
 * @param int|string $groupid
 * @return array{0?: string, 1?: int|string}
 */
function getGroupName($groupid) {
	return Vtiger_Functions::getGroupName($groupid);
}

/**
 * @param int|string $userid
 * @return string|null
 */
function getUserName($userid) {
	return Vtiger_Functions::getUserName($userid);
}

/**
 * @param int|string|null $userid DB の列の値（null もありうる）も渡される
 * @return string
 */
function getUserFullName($userid) {
	return Vtiger_Functions::getUserRecordLabel($userid);
}

/**
 * @param int|string $parent_id
 * @return string|null
 */
function getParentName($parent_id) {
	return Vtiger_Functions::getCRMRecordLabel($parent_id);
	}

/**
 * @param string $cur_date_val
 * @return string
 */
function getValidDisplayDate($cur_date_val) {
	return Vtiger_Functions::currentUserDisplayDate($cur_date_val);
}

/**
 * @return string
 */
function getNewDisplayDate() {
	return Vtiger_Functions::currentUserDisplayDateNew();
}

/** This function returns the conversion rate and vtiger_currency symbol
 * in array format for a given id.
 * param $id - vtiger_currency id.
 * @param int|string|null $id DB の列の値（null もありうる）も渡される
 * @return array{rate: numeric-string|int, symbol: string} 通貨が無いときは rate 0・symbol ''（DB の値は文字列）
 */
function getCurrencySymbolandCRate($id) {
	return Vtiger_Functions::getCurrencySymbolandRate($id);
}

/** This function returns the terms and condition from the database.
 * Takes no param and the return type is text.
 * @param string $moduleName
 * @return string|null
 */
function getTermsAndConditions($moduleName) {
	return Vtiger_Functions::getInventoryTermsAndCondition($moduleName);
}

/** This function returns a string with removed new line character, single quote, and back slash double quoute.
 * param $str - string to be converted.
 * @param string $str
 * @return string|null
 */
function br2nl($str) {
	return Vtiger_Functions::br2nl($str);
}

/**
 * This function is used to get the blockid of the customblock for a given module.
 * Takes the input parameter as $tabid - module tabid and $label - custom label
 * This returns string type value
 * @param string $label
 * @param int|string $tabid
 * @return string|null
 */
function getBlockId($tabid, $label) {
	return Vtiger_Deprecated::getBlockId($tabid, $label);
}

/**
 * This function is used to get the Parent Tab name for a given module.
 * Takes the input parameter as $module - module name
 * This returns value string type
 * @param string $module
 * @return string
 */
function getParentTabFromModule($module) {
	return Vtiger_Deprecated::getParentTabFromModule($module);
}

/**
 * This function is used to get the Parent Tab name for a given module.
 * Takes no parameter but gets the vtiger_parenttab value from form request
 * This returns value string type
 * @return string
 */
function getParentTab() {
	return Vtiger_Deprecated::getParentTab();
}

/**
 * This function is used to set the Object values from the REQUEST values.
 * @param  CRMEntity $focus reference $focus - reference of the object
 * @return null
 */
function setObjectValuesFromRequest($focus) {
	return Vtiger_Deprecated::copyValuesFromRequest($focus);
}

/**
 * @return null
 */
function create_tab_data_file() {
	return Vtiger_Deprecated::createModuleMetaFile();
}

/**
 * Function to write the vtiger_parenttabid and name to a flat file parent_tabdata.txt so that the data
 * is obtained from the file instead of repeated queries
 * returns null
 * @return null
 */
function create_parenttab_data_file() {
	return Vtiger_Deprecated::createModuleGroupMetaFile();
}

/**
 * @param bool $compute
 * @param string|null $module null（や空文字）のときは、$compute なら null を返す（Vtiger_Functions::computeCRMRecordLabels() が何も返さない）
 * @param array<int|string|null>|int|string|null $ids_list
 * @return ($compute is false ? array<int|string, string|null> : ($module is null ? null : array<int|string, string|null>))
 */
function getEntityName($module, $ids_list, $compute=true) {
	if ($compute) {
		return Vtiger_Functions::computeCRMRecordLabels($module, $ids_list);
	} else {
		return Vtiger_Functions::getCRMRecordLabels($module, $ids_list);
	}
}

/**
 * 	This function is used to decide the File Storage Path in where we will upload the file in the server.
 * 	return string $filepath  - filepath inwhere the file should be stored in the server will be return
 * @return string
 */
function decideFilePath() {
	return Vtiger_Functions::initStorageFileDirectory();
}

/**
 * 	This function is used to check whether the attached file is a image file or not
 * 	@param array<string, mixed> $file_details
 * 	return string $save_image - true or false. if the image can be uploaded then true will return otherwise false.
 * @return bool
 */
function validateImageFile($file_details) {
	return Vtiger_Functions::validateImage($file_details);
}

/**
 * 	This function is used to get the Email Template Details like subject and content for particular template.
 * 	@param int|string $templateid
 * 	return array $returndata - Returns Subject, Body of Template of the the particular email template.
 * @return array{0: int|string, 1: string|null, 2: string|null}
 */
function getTemplateDetails($templateid) {
	return Vtiger_Deprecated::getTemplateDetails($templateid);
}

/**
 * 	This function is used to merge the Template Details with the email description
 *  @param string|null $description null は空文字と同じに扱われる
 *  @param string $parent_type null は EmailTemplate の処理で WebServiceException になるため受け付けない
 * 	return string $description - Returns description, merged with the input template.
 * @param int|string|null $id null のときは該当レコードなしとして扱われる
 * @param bool $removeTags
 * @return string
 */
function getMergedDescription($description, $id, $parent_type, $removeTags = false) {
	return Vtiger_Functions::getMergedDescription($description, $id, $parent_type, $removeTags);
}

/** 	Function used to retrieve a single field value from database
 * 	@param string $tablename - tablename from which we will retrieve the field value
 * 	@param string $fieldname - fieldname to which we want to get the value from database
 * 	@param string $idname	 - idname which is the name of the entity id in the table like, inoviceid, quoteid, etc.,
 * 	@param int|string|null $id null は「$idname = NULL」で問い合わせることになり、該当が無いので null を返す
 * 	return string $fieldval  - field value of the needed fieldname from database will be returned
 * @return string|null
 */
function getSingleFieldValue($tablename, $fieldname, $idname, $id) {
	return Vtiger_Functions::getSingleFieldValue($tablename, $fieldname, $idname, $id);
}

/** 	Function used to retrieve the announcements from database
 * 	The function accepts no argument and returns the announcements
 * 	return string $announcement  - List of announments for the CRM users
 * @return string
 */
function get_announcements() {
	return Vtiger_Deprecated::getAnnouncements();
}

/**
 *  Function to get recurring info depending on the recurring type
 *  return  $recurObj       - Object of class RecurringType
 * @return RecurringType|null
 */
function getrecurringObjValue() {
	return Vtiger_Functions::getRecurringObjValue();
}

/**
 * @param string|null $str null（DB の NULL 列など）は decode_html() で '' になり、'' を返す
 * @param string|null $module null は LanguageHandler の str_replace() で '' になり、'' と同じく共通の翻訳を探す
 * @param string $language
 * @return string
 */
function getTranslatedString($str, $module = 'Vtiger', $language = '') {
	return Vtiger_Functions::getTranslatedString($str, $module, $language);
}

/**
 * Get translated currency name string.
 * @param String $str - input currency name
 * @return String $str - translated currency name
 */
function getTranslatedCurrencyString($str) {
	return Vtiger_Deprecated::getTranslatedCurrencyString($str);
	}

/**
 * @param int|string|null $ticketid null のときは該当するコメントが無く空文字を返す
 * @return string
 */
function getTicketComments($ticketid) {
	return Vtiger_Functions::getTicketComments($ticketid);
}

/**
 * @return string
 */
function makeRandomPassword() {
	return Vtiger_Functions::generateRandomPassword();
}

/**
 * This function is used to get cvid of default "all" view for any module.
 * @param string $module
 * Returns: a cvid of a module
 * @return int|string
 */
function getCvIdOfAll($module) {
	return Vtiger_Deprecated::getIdOfCustomViewByNameAll($module);
}

/** gives the option  to display  the tagclouds or not for the current user
 * @param int|string $id -- user id:: Type integer
 * * @returns true or false in $tag_cloud_view
 * * Added to provide User based Tagcloud
 *
 * @return string
 */
function getTagCloudView($id = "") {
	return Vtiger_Functions::getTagCloudView($id);
}

/** Stores the option in database to display  the tagclouds or not for the current user
 * @param int|string|null $id -- user id:: Type integer
 * * Added to provide User based Tagcloud
 *
 * @return null
 */
function SaveTagCloudView($id = "") {
	return Vtiger_Deprecated::SaveTagCloudView($id);
}

/**     function used to change the Type of Data for advanced filters in custom view and Reports
 * *     @param string $table_name - tablename value from field table
 * *     @param string $column_nametable_name - columnname value from field table
 * *     @param string $type_of_data - current type of data of the field. It is to return the same TypeofData
 * *            if the  field is not matched with the $new_field_details array.
 * *     return string $type_of_data - If the string matched with the $new_field_details array then the Changed
 * *	       typeofdata will return, else the same typeofdata will return.
 * *
 * *     EXAMPLE: If you have a field entry like this:
 * *
 * * 		fieldlabel         | typeofdata | tablename            | columnname       |
 * *	        -------------------+------------+----------------------+------------------+
 * *		Potential Name     | I~O        | vtiger_quotes        | potentialid      |
 * *
 * *     Then put an entry in $new_field_details  like this:
 * *
 * *				"vtiger_quotes:potentialid"=>"V",
 * *
 * *	Now in customview and report's advance filter this field's criteria will be show like string.
 * *
 * *
 * @param string $column_name
 * @param string $table_name
 * @param string $type_of_data
 * @return string
 */
function ChangeTypeOfData_Filter($table_name, $column_name, $type_of_data) {
	return Vtiger_Functions::transformFieldTypeOfData($table_name, $column_name, $type_of_data);
}

/** Clear the Smarty cache files(in Smarty/smarty_c)
 * * This function will called after migration.
 * *
 * @return void
 * @param string|null $path
 */
function clear_smarty_cache($path = null) {
	Vtiger_Deprecated::clearSmartyCompiledFiles($path);
}

/** Get Smarty compiled file for the specified template filename.
 * * @param $template_file Template filename for which the compiled file has to be returned.
 * * @return Compiled file for the specified template file.
 *
 * @param string $template_file
 * @param string|null $path
 * @return string|null
 */
function get_smarty_compiled_file($template_file, $path = null) {
	return Vtiger_Deprecated::getSmartyCompiledTemplateFile($template_file, $path);
}

/**
 * Function to carry out all the necessary actions after migration
 * @return void
 */
function perform_post_migration_activities() {
	Vtiger_Deprecated::postApplicationMigrationTasks();
}

/** Function to get picklist values for the given field that are accessible for the given role.
 *  @ param $tablename picklist fieldname.
 *  It gets the picklist values for the given fieldname
 *  	$fldVal = Array(0=>value,1=>value1,-------------,n=>valuen)
 * @param string $tablename
 * @param string|null $roleid null のときは該当する行が無く空の一覧を返す
 *  @return list<string>
 */
function getPickListValues($tablename, $roleid) {
	return Vtiger_Functions::getPickListValuesFromTableForRole($tablename, $roleid);
}

/**
 * Function to check the file access is made within web root directory and whether it is not from unsafe directories
 * @return void
 * @param string $filepath
 */
function checkFileAccessForInclusion($filepath) {
	Vtiger_Deprecated::checkFileAccessForInclusion($filepath);
}

/**
 * Function to check the file deletion within the deletable (safe) directories
 * @param string $filepath
 * @return void
 */
function checkFileAccessForDeletion($filepath) {
	Vtiger_Deprecated::checkFileAccessForDeletion($filepath);
}

/**
 * Function to check the file access is made within web root directory.
 * @param string $filepath
 * @return void
 */
function checkFileAccess($filepath) {
	Vtiger_Deprecated::checkFileAccess($filepath);
}

/**
 * function to return whether the file access is made within vtiger root directory
 * and it exists.
 * @global String $root_directory vtiger root directory as given in config.inc.php file.
 * @param String $filepath relative path to the file which need to be verified
 * @return bool true if file is a valid file within vtiger root directory, false otherwise.
 */
function isFileAccessible($filepath) {
	return Vtiger_Deprecated::isFileAccessible($filepath);
}

/** Function to get the ActivityType for the given entity id
 *  @param int|string|null $id null は該当なしとして null を返す
 *  return the activity type for the given id
 * @return string|null
 */
function getActivityType($id) {
	return Vtiger_Functions::getActivityType($id);
}

/**
 * Function to get owner name either user or group
 * @param int|string|null $id null は該当なしとして null を返す
 * @return string|null
 */
function getOwnerName($id) {
	return Vtiger_Functions::getOwnerRecordLabel($id);
}

/** Function to get owner name either user or group
 * @param array<int|string|null>|int|string|null $idList null（の要素）は一致するユーザー・グループが無く結果に入らない
 * @return array<int|string, string|null>
 */
function getOwnerNameList($idList) {
	return Vtiger_Functions::getOwnerRecordLabels($idList);
}

/**
 * This function is used to get the blockid of the settings block for a given label.
 * @param string $label - settings label
 * @return string type value
 */
function getSettingsBlockId($label) {
	return Vtiger_Deprecated::getSettingsBlockId($label);
}

/**
 * this function returns the entity field name for a given module; for e.g. for Contacts module it return concat(lastname, ' ', firstname)
 * @param string|null $module - the module name（null や vtiger_entityname に無いモジュールは空の配列を返す）
 * @return array{}|array{tablename: string, fieldname: string} テーブル名と、名前項目の列（複数なら concat(...) の SQL 式）
 */
function getEntityField($module) {
	return Vtiger_Functions::getEntityModuleSQLColumnString($module);
}

/**
 * this function returns the entity information for a given module; for e.g. for Contacts module
 * it returns the information of tablename, modulename, fieldsname and id gets from vtiger_entityname
 * @param string|null $module - the module name（null のときは fieldname が null の配列を返す）
 * @return array<string, mixed>
 */
function getEntityFieldNames($module) {
	return Vtiger_Functions::getEntityModuleInfoFieldsFormatted($module);
}

/**
 * this function returns the entity field name for a given module; for e.g. for Contacts module it return concat(lastname, ' ', firstname)
 * @param1 $module - name of the module
 * @param2 $fieldsName - fieldname with respect to module (ex : 'Accounts' - 'accountname', 'Contacts' - 'lastname','firstname')
 * @param3 $fieldValues - array of fieldname and its value
 * @param string $module
 * @return string
 * @param list<string>|string $fieldsName
 * @param array<int|string, mixed> $fieldValues 項目名をキーにした値（query_result_rowdata() の行のように数値のキーを含んでもよい）
 */
function getEntityFieldNameDisplay($module, $fieldsName, $fieldValues) {
	return Vtiger_Deprecated::getCurrentUserEntityFieldNameDisplay($module, $fieldsName, $fieldValues);
}

// vtiger cache utility
require_once('include/utils/VTCacheUtils.php');

// vtlib customization: Extended vtiger CRM utlitiy functions
require_once('include/utils/VtlibUtils.php');

// END

/**
 * @param string $string
 * @return string|null
 */
function vt_suppressHTMLTags($string) {
	return Vtiger_Functions::suppressHTMLTags($string);
}

/**
 * @param array<string, string>|array<int|string, string> $input
 * @param string $module
 * @param string $glue
 * @return string
 */
function getSqlForNameInDisplayFormat($input, $module, $glue = ' ') {
	return Vtiger_Deprecated::getSqlForNameInDisplayFormat($input, $module, $glue);
}

/**
 * @param string $recordId
 * @param string $module
 * @return string|null
 */
function getModuleSequenceNumber($module, $recordId) {
	return Vtiger_Deprecated::getModuleSequenceNumber($module, $recordId);
	}

/**
 * @param int|string $invoiceId
 * @return string|null
 */
function getInvoiceStatus($invoiceId) {
	return Vtiger_Functions::getInvoiceStatus($invoiceId);
}

/**
 * @param string|int|float|null $value Vtiger_Functions::formatDecimal() に渡すだけ（数値・null も文字列として扱われる）
 * @return string
 */
function decimalFormat($value){
	return Vtiger_Functions::formatDecimal($value);
}

/**
 * @param string $module
 * @param int|string $recordId
 * @return null
 */
function updateRecordLabel($module,$recordId){
	return Vtiger_Functions::updateCRMRecordLabel($module, $recordId);
}

/**
 * @return ADORecordSet|false
 */
function get_group_options() {
    return Vtiger_Functions::get_group_options();
}

?>