<?php
/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */
vimport('~~/modules/Reports/Reports.php');
vimport('~~/modules/Reports/ReportRun.php');
require_once('modules/Reports/ReportUtils.php');
require_once('Report.php');

class Reports_Record_Model extends Vtiger_Record_Model {
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var mixed */
	public $members;
	/** @var Reports 保存の画面（actions/Save.php・ChartSave.php）は Reports を入れる。それ以外は getInstanceById() などで Vtiger_Report_Model を入れる */
	public $report;
	/** @var ReportRun */
	public $reportRun;

	/**
	 * Function to get the id of the Report
	 * @return int|string|null - Report Id（DB から読んだ値は文字列、保存時に採番した値は int、未保存のときは null）
	 */
	public function getId() {
		/** @var int|string|null $reportId */
		$reportId = $this->get('reportid');
		return $reportId;
	}

	/**
	 * Function to set the id of the Report
	 * @param int|string|false|null $value - id value（getUniqueID() の結果は採番できないとき false）
	 * @return $this - current instance
	 */
	public function setId($value) {
		return $this->set('reportid', $value);
	}

	/**
	 * Fuction to get the Name of the Report
	 * @return string|null vtiger_report.reportname（NULL 可の列）か、保存時にリクエストから設定した値
	 */
	function getName() {
		/** @var string|null $reportName */
		$reportName = $this->get('reportname');
		return $reportName;
	}

	/**
	 * Function deletes the Report
	 * @return bool
	 */
	function delete() {
		return $this->getModule()->deleteRecord($this);
	}

	/**
	 * Function to existing shared members of a report
	 * @return mixed
	 */
	public function getMembers() {
		if($this->members == false) {
			$this->members = Settings_Groups_Member_Model::getAllByGroup($this, Settings_Groups_Member_Model::REPORTS_VIEW_MODE);
		}
		return $this->members;
	}
	/**
	 * Function to get the detail view url
	 * @return string
	 */
	function getDetailViewUrl() {
		$module = $this->getModule();
		$reporttype = $this->get('reporttype');
		if ($reporttype == 'chart') {
			$view = 'ChartDetail';
		} else {
			$view = $module->getDetailViewName();
		}
		return 'index.php?module='.$this->getModuleName().'&view='.$view.'&record='.$this->getId();
	}

	/**
	 * Function to get the edit view url
	 * @return string
	 */
	function getEditViewUrl() {
		$module = $this->getModule();
		$reporttype = $this->get('reporttype');
		if($reporttype == 'chart'){
			$view = 'ChartEdit';
		} else {
			$view = $module->getEditViewName();
		}
		return 'index.php?module='.$this->getModuleName().'&view='.$view.'&record='.$this->getId();
	}

	/**
	 * Funtion to get Duplicate Record Url
	 * @return string
	 */
	public function getDuplicateRecordUrl() {
		$module = $this->getModule();
		$reporttype = $this->get('reporttype');
		if ($reporttype == 'chart') {
			$view = 'ChartEdit';
		} else {
			$view = $module->getEditViewName();
		}
		return 'index.php?module='.$this->getModuleName().'&view='.$view.'&record='.$this->getId().'&isDuplicate=true';
	}

	/**
	 * Function returns the url that generates Report in Excel format
	 * @return string
	 */
	function getReportExcelURL() {
		return 'index.php?module='.$this->getModuleName().'&view=ExportReport&mode=GetXLS&record='. $this->getId();
	}

	/**
	 * Function returns the url that generates Report in CSV format
	 * @return string
	 */
	function getReportCSVURL() {
		return 'index.php?module='.$this->getModuleName().'&view=ExportReport&mode=GetCSV&record='. $this->getId();
	}

	/**
	 * Function returns the url that generates Report in printable format
	 * @return string
	 */
	function getReportPrintURL() {
		return 'index.php?module='.$this->getModuleName().'&view=ExportReport&mode=GetPrintReport&record='. $this->getId();
	}

	/**
	 * Function returns the Reports Model instance
	 * @param int|string $recordId
	 * @param string $module
	 * @return Reports_Record_Model
	 */
	public static function getInstanceById($recordId, $module=null) {
		$db = PearDatabase::getInstance();

		$self = new self();
		$reportResult = $db->pquery('SELECT * FROM vtiger_report WHERE reportid = ?', array($recordId));
		if($db->num_rows($reportResult)) {
			/** @var array<int|string, string|null> $values 行があるので false にはならない */
			$values = $db->query_result_rowdata($reportResult, 0);
			$module = Vtiger_Module_Model::getInstance('Reports');
			$self->setData($values)->setId($values['reportid'])->setModuleFromInstance($module);
			$self->initialize();
		}
		return $self;
	}

	/**
	 * Function creates Reports_Record_Model
	 * @param int|string|null $recordId
	 * @return Reports_Record_Model
	 */
	public static function getCleanInstance($recordId = null) {
		if(empty($recordId)) {
			$self = new Reports_Record_Model();
		} else {
			$self = self::getInstanceById($recordId);
		}
		$self->initialize();
		$module = Vtiger_Module_Model::getInstance('Reports');
		$self->setModuleFromInstance($module);
		return $self;
	}

	/**
	 * Function initializes Report
	 * @return void
	 */
	function initialize() {
		$reportId = $this->getId();
		$this->report = Vtiger_Report_Model::getInstance($reportId);
	}


	/**
	 * Function returns Primary Module of the Report
	 * @return string
	 */
	function getPrimaryModule() {
		return $this->report->primodule;
	}

	/**
	 * Function returns Secondary Module of the Report
	 * @return string
	 */
	function getSecondaryModules() {
		return $this->report->secmodule;
	}

	/**
	 * Function returns Join Columns of the Report
	 * @return string|null
	 */
	function getJoinColumn() {
		return $this->report->joinColumn;
	}

	/**
	 * Function sets the Primary Module of the Report
	 * @param string $module
	 * @return void
	 */
	function setPrimaryModule($module) {
		$this->report->primodule = $module;
	}

	/**
	 * Function sets the Secondary Modules for the Report
	 * @param string $modules, modules separated with colon(:)
	 * @return void
	 */
	function setSecondaryModule($modules) {
		$this->report->secmodule = $modules;
	}

	/**
	 * Function sets the Primary and Secondary join column for the Report
	 * @param string $joinColumn, secondary_module_name@join_key separated with comma(,), and join_key is $this->getRelationTables().
	 * @return void
	 */
	function setJoinColumn($joinColumn) {
		$this->report->joinColumn = $joinColumn;
	}

	/**
	 * Function returns Report Type(Summary/Tabular)
	 * @return string
	 */
	function getReportType() {
		/** @var string|null $reportType vtiger_report.reporttype（NULL 可）か、保存時にリクエストから設定した値 */
		$reportType = $this->get('reporttype');
		if(!empty($reportType)) {
			return $reportType;
		}
		return $this->report->reporttype;
	}

	/**
	 * Returns the Reports Owner
	 * @return int|string|null vtiger_report.owner（DB の値は文字列、NULL 可）
	 */
	function getOwner() {
		/** @var int|string|null $owner */
		$owner = $this->get('owner');
		return $owner;
	}

	/**
	 * Function checks if the Report is editable
	 * @return bool|string
	 */
	function isEditable() {
		// isEditable() は Vtiger_Report_Model だけにある（Reports なら元もメソッドの呼び出しで Error になっていた）
		if (!$this->report instanceof Vtiger_Report_Model) {
			throw new Error('Call to undefined method ' . get_class($this->report) . '::isEditable()');
		}
		return ($this->report->isEditable());
	}

	/**
	 * Function returns Report enabled Modules
	 * @return array<string, array<int, string>> 主モジュール => 関連モジュールの一覧
	 */
	function getReportRelatedModules() {
		$report = $this->report;
		return $report->related_modules;
	}

	/**
	 * @return array<string, string>
	 */
	function getModulesList() {
		// getModulesList() は Vtiger_Report_Model だけにある（Reports なら元もメソッドの呼び出しで Error になっていた）
		if (!$this->report instanceof Vtiger_Report_Model) {
			throw new Error('Call to undefined method ' . get_class($this->report) . '::getModulesList()');
		}
		return $this->report->getModulesList();
	}
	/**
	 * Function returns Primary Module Fields
	 * @return array<string, array<string, array<string, string>|null>>
	 */
	function getPrimaryModuleFields() {
		$report = $this->report;
		$primaryModule = $this->getPrimaryModule();
		$report->getPriModuleColumnsList($primaryModule);
		//need to add this vtiger_crmentity:crmid:".$module."_ID:crmid:I
		/** @var array<string, array<string, array<string, string>|null>> $columns getPriModuleColumnsList() が必ず配列を設定する */
		$columns = $report->pri_module_columnslist;
		return $columns;
	}

	/**
	 * Function returns Secondary Module fields
	 * @return array<string, array<string, array<string, string>|null>|null>|null
	 */
	function getSecondaryModuleFields() {
		$report = $this->report;
		$secondaryModule = $this->getSecondaryModules();
		$report->getSecModuleColumnsList($secondaryModule);
		return $report->sec_module_columnslist;
	}

	/**
	 * Function checks whether a non admin user is having permission to access record
	 * and also function returns the list of shared records for a user, it parameter is true
	 * @param string|null $reportType vtiger_report.sharingtype
	 * @return bool
	 */
	function isRecordHasViewAccess($reportType){
		$db = PearDatabase::getInstance();
		/** @var Users $current_user */
		$current_user = vglobal('current_user');
        if(strtolower($current_user->is_admin) == "on") {
            return true;
        }
			$params = array();
			$sql = ' SELECT vtiger_report.reportid,vtiger_report.reportname FROM vtiger_report ';
			require('user_privileges/user_privileges_'.$current_user->id.'.php');
			/** @var string $current_user_parent_role_seq */
			$user_group_query = '';
			require_once('include/utils/GetUserGroups.php');
			$userGroups = new GetUserGroups();
			$userGroups->getAllUserGroups($current_user->id);
			$user_groups = $userGroups->user_groups;
			if(!empty($user_groups) && $reportType == 'Private'){
				$user_group_query = " (shareid IN (".generateQuestionMarks($user_groups).") AND setype='groups') OR";
				array_push($params, $user_groups);
			}

			$non_admin_query = " vtiger_report.reportid IN (SELECT reportid FROM vtiger_reportsharing WHERE $user_group_query (shareid=? AND setype='users'))";
			if($reportType == 'Private'){
				$sql .= " WHERE ( ( (".$non_admin_query.") OR vtiger_report.sharingtype='Public' OR "
						. "vtiger_report.owner = ? OR vtiger_report.owner IN (SELECT vtiger_user2role.userid "
						. "FROM vtiger_user2role INNER JOIN vtiger_users ON vtiger_users.id=vtiger_user2role.userid "
						. "INNER JOIN vtiger_role ON vtiger_role.roleid=vtiger_user2role.roleid "
						. "WHERE vtiger_role.parentrole LIKE '".$current_user_parent_role_seq."::%'))";
				array_push($params, $current_user->id);
				array_push($params, $current_user->id);
			}

			//Report sharing for vtiger7
			$queryObj = new stdClass();
			$queryObj->query = $sql;
			$queryObj->queryParams = $params;
			$queryObj = Reports::getReportSharingQuery($queryObj,$reportType);
			$sql = $queryObj->query. ' AND vtiger_report.reportid = '.$this->getId();
			$params = $queryObj->queryParams;
			$result = $db->pquery($sql,$params);
			return $db->num_rows($result) > 0 ? true:false;
	}


	/**
	 * Function returns Report Selected Fields
	 * @return array<string, mixed>
	 */
	function getSelectedFields() {
		$db = PearDatabase::getInstance();

		$result = $db->pquery("SELECT vtiger_selectcolumn.columnname FROM vtiger_report
					INNER JOIN vtiger_selectquery ON vtiger_selectquery.queryid = vtiger_report.queryid
					INNER JOIN vtiger_selectcolumn ON vtiger_selectcolumn.queryid = vtiger_selectquery.queryid
					WHERE vtiger_report.reportid = ? ORDER BY vtiger_selectcolumn.columnindex", array($this->getId()));

		$selectedColumns = array();
		$primaryModule = $this->report->primodule;
		for($i=0; $i<$db->num_rows($result); $i++) {
			$column = $db->query_result($result, $i, 'columnname');
			list($tableName, $columnName, $moduleFieldLabel, $fieldName, $type) = explode(":", (string) $column);
			$fieldLabel  = explode('_', $moduleFieldLabel);
			$module = $fieldLabel[0];
			$dbFieldLabel = trim(str_replace(array($module, '_'), " ", $moduleFieldLabel));
			$translatedFieldLabel = vtranslate($dbFieldLabel, $module);
			if($module == 'Calendar') {
				if(CheckFieldPermission($fieldName, $module) == 'true' || CheckFieldPermission($fieldName, 'Events') == 'true') {
					$selectedColumns[$module.'_'.$translatedFieldLabel] = $column;
				}
			} else if($primaryModule == 'PriceBooks' && $fieldName == 'listprice' && in_array($module, array('Products', 'Services'))) {
				// to support pricebooks listprice in reports 
				$selectedColumns[$module.'_'.$translatedFieldLabel] = $column;
			} else if(CheckFieldPermission($fieldName, $module) == 'true') {
				// we should affix key with module name to differentiate same labels from diff modules
				$translatedFieldLabel = str_replace('"', "", $translatedFieldLabel);
				$translatedFieldLabel = str_replace("'", "", $translatedFieldLabel);
				$selectedColumns[$module.'_'.$translatedFieldLabel] = $column;
			}
		}
		return $selectedColumns;
	}

	/**
	 * Function returns Report Calculation Fields
	 * @return list<string>
	 */
	function getSelectedCalculationFields() {
		$db = PearDatabase::getInstance();

		$result = $db->pquery('SELECT vtiger_reportsummary.columnname FROM vtiger_reportsummary
					INNER JOIN vtiger_report ON vtiger_report.reportid = vtiger_reportsummary.reportsummaryid
					WHERE vtiger_report.reportid=?', array($this->getId()));

		$columns = array();
		for($i=0; $i<$db->num_rows($result); $i++) {
			/** @var string $column vtiger_reportsummary.columnname は主キーの一部で NULL にならない */
			$column = $db->query_result($result, $i, 'columnname');
			$columns[] = $column;
		}
		return $columns;
	}

	/**
	 * Function returns Report Sort Fields
	 * @return array<string, string|null> 列 => 並び順（vtiger_reportsortcol.sortorder）
	 */
	function getSelectedSortFields() {
		$db = PearDatabase::getInstance();

		//TODO : handle date fields with group criteria
		$result = $db->pquery('SELECT vtiger_reportsortcol.* FROM vtiger_report
					INNER JOIN vtiger_reportsortcol ON vtiger_report.reportid = vtiger_reportsortcol.reportid
					WHERE vtiger_report.reportid = ? ORDER BY vtiger_reportsortcol.sortcolid',array($this->getId()));

		$sortColumns = array();
		for($i=0; $i<$db->num_rows($result); $i++) {
			$column = $db->query_result($result, $i, 'columnname');
			$order = $db->query_result($result, $i, 'sortorder');
			$sortColumns[decode_html($column)] = $order;
		}
		return $sortColumns;
	}

	/**
	 * Function returns Reports Standard Filters
	 * @return array<string, string|null>
	 */
	function getSelectedStandardFilter() {
		$db = PearDatabase::getInstance();

		$result = $db->pquery('SELECT * FROM vtiger_reportdatefilter WHERE datefilterid = ? AND startdate != ? AND enddate != ?',
																		array($this->getId(), '0000-00-00', '0000-00-00'));
		$standardFieldInfo = array();
		if($db->num_rows($result)) {
			$standardFieldInfo['columnname'] = $db->query_result($result, 0, 'datecolumnname');
			$standardFieldInfo['type'] = $db->query_result($result, 0, 'datefilter');
			$standardFieldInfo['startdate'] = $db->query_result($result, 0, 'startdate');
			$standardFieldInfo['enddate'] = $db->query_result($result, 0, 'enddate');

			if ($standardFieldInfo['type'] == "custom" || $standardFieldInfo['type'] == "") {
				if ($standardFieldInfo["startdate"] != "0000-00-00" && $standardFieldInfo["startdate"] != "") {
					$startDateTime = new DateTimeField($standardFieldInfo["startdate"] . ' ' . date('H:i:s'));
					$standardFieldInfo["startdate"] = $startDateTime->getDisplayDate();
				}
				if ($standardFieldInfo["enddate"] != "0000-00-00" && $standardFieldInfo["enddate"] != "") {
					$endDateTime = new DateTimeField($standardFieldInfo["enddate"] . ' ' . date('H:i:s'));
					$standardFieldInfo["enddate"] = $endDateTime->getDisplayDate();
				}
			} else {
				$startDateTime = new DateTimeField($standardFieldInfo["startdate"] . ' ' . date('H:i:s'));
				$standardFieldInfo["startdate"] = $startDateTime->getDisplayDate();
				$endDateTime = new DateTimeField($standardFieldInfo["enddate"] . ' ' . date('H:i:s'));
				$standardFieldInfo["enddate"] = $endDateTime->getDisplayDate();
			}
		}

		return $standardFieldInfo;
	}

	/**
	 * Function returns Reports Advanced Filters
	 * @return array<int, array{columns: array<int, array<string, mixed>>, condition: string}>
	 */
	function getSelectedAdvancedFilter() {
		$report = $this->report;
		$report->getAdvancedFilterList($this->getId());
		/** @var array<int, array{columns: array<int, array<string, mixed>>, condition: string}> $advancedFilter getAdvancedFilterList() は必ず配列を入れる */
		$advancedFilter = $report->advft_criteria;
		return $advancedFilter;
	}

	/**
	 * Function saves a Report
	 * @return void
	 */
	function save() {
		$db = PearDatabase::getInstance();
		$currentUser = Users_Record_Model::getCurrentUserModel();

		$reportId = $this->getId();

		//Newly created records are always as Private, only shared users can see report
		$sharingType = 'Private';
		
		/** @var array<int, string>|string $members リクエストの members（共有先の qualified id。例: All::Users）。送られないときは '' */
		$members = $this->get('members');
		
		if($members && php7_count($members) == 1){
			if($members[0] == 'All::Users'){
				$sharingType = 'Public';
			}
		}

		if(empty($reportId)) {
			$reportId = $db->getUniqueID("vtiger_selectquery");
			$this->setId($reportId);

			$db->pquery('INSERT INTO vtiger_selectquery(queryid, startindex, numofobjects) VALUES(?,?,?)',
					array($reportId, 0, 0));

			$reportParams = array($reportId, $this->get('folderid'), $this->get('reportname'), $this->get('description'),
					$this->get('reporttype'), $reportId, 'CUSTOM', $currentUser->id, $sharingType);
			$db->pquery('INSERT INTO vtiger_report(reportid, folderid, reportname, description,
								reporttype, queryid, state, owner, sharingtype) VALUES(?,?,?,?,?,?,?,?,?)', $reportParams);


			$secondaryModule = $this->getSecondaryModules();
			$db->pquery('INSERT INTO vtiger_reportmodules(reportmodulesid, primarymodule, secondarymodules, join_column) VALUES(?,?,?,?)',
					array($reportId, $this->getPrimaryModule(), $secondaryModule, $this->getJoinColumn()));

			$this->saveSelectedFields();

			$this->saveSortFields();

			$this->saveCalculationFields();

			$this->saveStandardFilter();

			$this->saveAdvancedFilters();

			$this->saveReportType();

			$this->saveSharingInformation();
		} else {

			$reportId = $this->getId();
			$db->pquery('DELETE FROM vtiger_selectcolumn WHERE queryid = ?', array($reportId));
			$this->saveSelectedFields();

			$db->pquery("DELETE FROM vtiger_reportsharing WHERE reportid = ?", array($reportId));
			$this->saveSharingInformation();


			$db->pquery('UPDATE vtiger_reportmodules SET primarymodule = ?,secondarymodules = ?, join_column = ? WHERE reportmodulesid = ?',
					array($this->getPrimaryModule(), $this->getSecondaryModules(), $this->getJoinColumn(), $reportId));

			/** @var string|null $description リクエストの reports_description */
			$description = $this->get('description');
			$db->pquery('UPDATE vtiger_report SET reportname = ?, description = ?, reporttype = ?, folderid = ?,sharingtype = ? WHERE
				reportid = ?', array(decode_html($this->getName()), decode_html($description),
					$this->get('reporttype'), $this->get('folderid'),$sharingType, $reportId));


			$db->pquery('DELETE FROM vtiger_reportsortcol WHERE reportid = ?', array($reportId));
			$db->pquery('DELETE FROM vtiger_reportgroupbycolumn WHERE reportid = ?',array($reportId));
			$this->saveSortFields();

			$db->pquery('DELETE FROM vtiger_reportsummary WHERE reportsummaryid = ?', array($reportId));
			$this->saveCalculationFields();

			$db->pquery('DELETE FROM vtiger_reportdatefilter WHERE datefilterid = ?', array($reportId));
			$this->saveStandardFilter();

			$this->saveReportType();

			$this->saveAdvancedFilters();
		}
	}

	/**
	 * Function saves Reports Sorting Fields
	 * @return void
	 */
	function saveSortFields() {
		$db = PearDatabase::getInstance();

		$sortFields = $this->get('sortFields');

		// Fix: If sortFields is a JSON string, decode it to array
		if (is_string($sortFields) && !empty($sortFields)) {
			$decoded = json_decode($sortFields, true);
			if (is_array($decoded)) {
				$sortFields = $decoded;
			}
		}
		/** @var array<int, array<int, string>>|string $sortFields リクエストの selected_sort_fields（[列, 並び順, 日付のまとめ方] の配列）。送られないときは '' */

		if(!empty($sortFields) && is_array($sortFields)){
			$i = 0;
			foreach($sortFields as $fieldInfo) {
				$db->pquery('INSERT INTO vtiger_reportsortcol(sortcolid, reportid, columnname, sortorder) VALUES (?,?,?,?)',
						array($i, $this->getId(), $fieldInfo[0], $fieldInfo[1]));
				if(IsDateField($fieldInfo[0])) {
					if(empty($fieldInfo[2])){
						$fieldInfo[2] = 'None';
					}
					$db->pquery("INSERT INTO vtiger_reportgroupbycolumn(reportid, sortid, sortcolname, dategroupbycriteria)
						VALUES(?,?,?,?)", array($this->getId(), $i, $fieldInfo[0], $fieldInfo[2]));
				}
				$i++;
			}
		}
	}

	/**
	 * Function saves Reports Calculation Fields information
	 * @return void
	 */
	function saveCalculationFields() {
		$db = PearDatabase::getInstance();

		$calculationFields = $this->get('calculationFields');

		// Fix: If calculationFields is a JSON string, decode it to array
		if (is_string($calculationFields) && !empty($calculationFields)) {
			$decoded = json_decode($calculationFields, true);
			if (is_array($decoded)) {
				$calculationFields = $decoded;
			}
		}
		/** @var array<int, string>|string $calculationFields リクエストの selected_calculation_fields（列の配列）。送られないときは '' */

		for ($i=0; $i<php7_count($calculationFields); $i++) {
			$db->pquery('INSERT INTO vtiger_reportsummary (reportsummaryid, summarytype, columnname) VALUES (?,?,?)',
					array($this->getId(), $i, $calculationFields[$i]));
		}
	}

	/**
	 * Function saves Reports Standard Filter information
	 * @return void
	 */
	function saveStandardFilter() {
		$db = PearDatabase::getInstance();

		/** @var array{field: string, type: string, start: string, end: string}|'' $standardFilter リクエストの standard_fiter（現在の画面は送っておらず ''） */
		$standardFilter = $this->get('standardFilter');
		if(!empty($standardFilter)) {
			$db->pquery('INSERT INTO vtiger_reportdatefilter (datefilterid, datecolumnname, datefilter, startdate, enddate)
							VALUES (?,?,?,?,?)', array($this->getId(), $standardFilter['field'], $standardFilter['type'],
					$standardFilter['start'], $standardFilter['end']));
		}
	}

	/**
	 * Function saves Reports Sharing information
	 * @return void
	 */
	function saveSharingInformation() {
		$db = PearDatabase::getInstance();

		$reportId = $this->getId();
		/** @var array<int, array{id: int|string, type: string}>|null $sharingInfo 設定している箇所は無く、常に null */
		$sharingInfo = $this->get('sharingInfo');
		// null のときは、以前も件数 0 として何もしなかった
		if ($sharingInfo === null) {
			$sharingInfo = array();
		}
		for($i=0; $i<php7_count($sharingInfo); $i++) {
			$db->pquery('INSERT INTO vtiger_reportsharing(reportid, shareid, setype) VALUES (?,?,?)',
					array($reportId, $sharingInfo[$i]['id'], $sharingInfo[$i]['type']));
		}
        
        //On every report save delete information from below tables and insert new to avoid 
        // confusion in updating
        $db->pquery('DELETE FROM vtiger_report_shareusers WHERE reportid=?',array($reportId));
        $db->pquery('DELETE FROM vtiger_report_sharegroups WHERE reportid=?',array($reportId));
        $db->pquery('DELETE FROM vtiger_report_sharerole WHERE reportid=?',array($reportId));
        $db->pquery('DELETE FROM vtiger_report_sharers WHERE reportid=?',array($reportId));
		
		/** @var array<int, string>|string $members リクエストの members（共有先の qualified id。例: Users:1）。送られないときは '' */
		$members = $this->get('members');
		if(!empty($members) && is_array($members)) {
			$noOfMembers = php7_count($members);
			for ($i = 0; $i < $noOfMembers; ++$i) {
				$id = $members[$i];
				$idComponents = Settings_Groups_Member_Model::getIdComponentsFromQualifiedId($id);
				if ($idComponents && php7_count($idComponents) == 2) {
					$memberType = $idComponents[0];
					$memberId = $idComponents[1];

					if ($memberType == Settings_Groups_Member_Model::MEMBER_TYPE_USERS) {
						$db->pquery('INSERT INTO vtiger_report_shareusers(userid, reportid) VALUES (?,?)', array($memberId, $reportId));
					}
					if ($memberType == Settings_Groups_Member_Model::MEMBER_TYPE_GROUPS) {
						$db->pquery('INSERT INTO vtiger_report_sharegroups(groupid, reportid) VALUES (?,?)', array($memberId, $reportId));
					}
					if ($memberType == Settings_Groups_Member_Model::MEMBER_TYPE_ROLES) {
						$db->pquery('INSERT INTO vtiger_report_sharerole(roleid, reportid) VALUES (?,?)', array($memberId, $reportId));
					}
					if ($memberType == Settings_Groups_Member_Model::MEMBER_TYPE_ROLE_AND_SUBORDINATES) {
						$db->pquery('INSERT INTO vtiger_report_sharers(rsid, reportid) VALUES (?,?)', array($memberId, $reportId));
					}
				}
			}
		}
	}

	/**
	 * Functions saves Reports selected fields
	 * @return void
	 */
	function saveSelectedFields() {
		$db = PearDatabase::getInstance();

		$selectedFields = $this->get('selectedFields');

		// Fix: If selectedFields is a JSON string, decode it to array
		if (is_string($selectedFields) && !empty($selectedFields)) {
			$decoded = json_decode($selectedFields, true);
			if (is_array($decoded)) {
				$selectedFields = $decoded;
			}
		}
		/** @var array<int, string>|string $selectedFields リクエストの selected_fields（列の配列）。送られないときは '' */

		if(!empty($selectedFields)){
		   for($i=0 ;$i<php7_count($selectedFields);$i++) {
				if(!empty($selectedFields[$i])) {
					$db->pquery("INSERT INTO vtiger_selectcolumn(queryid, columnindex, columnname) VALUES (?,?,?)",
							array($this->getId(), $i, decode_html($selectedFields[$i])));
				}
			}
		}
	}

	/**
	 * Function saves Reports Filter information
	 * @return void
	 */
	function saveAdvancedFilters() {
		$db = PearDatabase::getInstance();

		$reportId = $this->getId();
		/** @var array<int|string, array{columns: array<int|string, array{columnname: string, comparator: string, value: string|null, column_condition: string}>, condition?: string, conditionexpression?: string}>|string $advancedFilter リクエストの advanced_filter。送られないときは '' */
		$advancedFilter = $this->get('advancedFilter');
		if(!empty($advancedFilter) && is_array($advancedFilter)) {

			$db->pquery('DELETE FROM vtiger_relcriteria WHERE queryid = ?', array($reportId));
			$db->pquery('DELETE FROM vtiger_relcriteria_grouping WHERE queryid = ?', array($reportId));

			// グループ・条件は画面（AdvanceFilter.js の getValues()）が必ずキーを持つ連想配列で送るため、空のときに飛ばす判定は外した
			foreach($advancedFilter as $groupIndex => $groupInfo) {
				$groupColumns = $groupInfo['columns'];
				// 最後のグループには condition が無い（未定義のキーは null として読んでいた）
				$groupCondition = $groupInfo['condition'] ?? null;

				foreach($groupColumns as $columnIndex => $columnCondition) {

					$advFilterColumn = $columnCondition["columnname"];
					$advFilterComparator = $columnCondition["comparator"];
					$advFilterValue = $columnCondition["value"];
					$advFilterColumnCondition = $columnCondition["column_condition"];

					$columnInfo = explode(":",$advFilterColumn);
					$moduleFieldLabel = $columnInfo[2];

					list($module, $fieldLabel) = explode('_', $moduleFieldLabel, 2);
					$fieldInfo = getFieldByReportLabel($module, $fieldLabel);
					$fieldType = null;
					$field = null;
					if(!empty($fieldInfo)) {
						$field = WebserviceField::fromArray($db, $fieldInfo);
						$fieldType = $field->getFieldDataType();
					}

					// $fieldType が入るのは $field を作ったときだけ
					if($fieldType == 'currency' && $field !== null) {
						if($field->getUIType() == '72') {
							// Some of the currency fields like Unit Price, Totoal , Sub-total - doesn't need currency conversion during save
							$advFilterValue = Vtiger_Currency_UIType::convertToDBFormat($advFilterValue, null, true);
						} else {
							$advFilterValue = Vtiger_Currency_UIType::convertToDBFormat($advFilterValue);
						}
					}

					$specialDateConditions = Vtiger_Functions::getSpecialDateTimeCondtions();
					$tempVal = explode(",", (string) $advFilterValue);
					if(($columnInfo[4] == 'D' || ($columnInfo[4] == 'T' && $columnInfo[1] != 'time_start' && $columnInfo[1] != 'time_end') ||
									($columnInfo[4] == 'DT')) && ($advFilterValue != '' ) && !in_array($advFilterComparator, $specialDateConditions)) {
						$val = Array();
						for($i=0; $i<php7_count($tempVal); $i++) {
							if(trim($tempVal[$i]) != '') {
								$date = new DateTimeField(trim($tempVal[$i]));
								if($columnInfo[4] == 'D') {
									$val[$i] = DateTimeField::convertToDBFormat(trim($tempVal[$i]));
								} elseif($columnInfo[4] == 'DT') {
									/**
									 * While generating query to retrieve report, for date time fields we are only taking
									 * date field and appending '00:00:00' for correct results depending on time zone.
									 * If you save the time also here by converting to db format, while showing in edit
									 * view it was changing the date selected.
									 */
									$values = explode(' ', $tempVal[$i]);
									$date = new DateTimeField($values[0]);
									$val[$i] = $date->getDBInsertDateValue();
								} elseif($fieldType == 'time') {
									$val[$i] = Vtiger_Time_UIType::getTimeValueWithSeconds($tempVal[$i]);
								} else {
									$val[$i] = $date->getDBInsertTimeValue();
								}
							}
						}
						$advFilterValue = implode(",", $val);
					}

					$db->pquery('INSERT INTO vtiger_relcriteria (queryid, columnindex, columnname, comparator, value,
						groupid, column_condition) VALUES (?,?,?,?,?,?,?)', array($reportId, $columnIndex, $advFilterColumn,
							$advFilterComparator, $advFilterValue, $groupIndex, $advFilterColumnCondition));

					// Update the condition expression for the group to which the condition column belongs
					$groupConditionExpression = '';
					if(!empty($advancedFilter[$groupIndex]["conditionexpression"])) {
						$groupConditionExpression = $advancedFilter[$groupIndex]["conditionexpression"];
					}
					$groupConditionExpression = $groupConditionExpression .' '. $columnIndex .' '. $advFilterColumnCondition;
					$advancedFilter[$groupIndex]["conditionexpression"] = $groupConditionExpression;
				}

				// 条件の無いグループには conditionexpression が無い（未定義のキーは null として読んでいた）
				$groupConditionExpression = $advancedFilter[$groupIndex]["conditionexpression"] ?? null;
				if(empty($groupConditionExpression)) continue; // Case when the group doesn't have any column criteria

				$db->pquery("INSERT INTO vtiger_relcriteria_grouping(groupid, queryid, group_condition, condition_expression) VALUES (?,?,?,?)",
						array($groupIndex, $reportId, $groupCondition, $groupConditionExpression));
			}
		}
	}

	/**
	 * Function saves Reports Scheduling information
	 * @return void
	 */
	function saveScheduleInformation() {
		$db = PearDatabase::getInstance();

		$selectedRecipients = $this->get('selectedRecipients');
		$scheduledInterval = $this->get('scheduledInterval');
		$scheduledFormat = $this->get('scheduledFormat');

		$db->pquery('INSERT INTO vtiger_scheduled_reports(reportid, recipients, schedule, format, next_trigger_time) VALUES
			(?,?,?,?,?)', array($this->getId(), $selectedRecipients, $scheduledInterval, $scheduledFormat, date("Y-m-d H:i:s")));
	}

	/**
	 * Function deletes report scheduling information
	 * @return void
	 */
	function deleteScheduling() {
		$db = PearDatabase::getInstance();
		$db->pquery('DELETE FROM vtiger_scheduled_reports WHERE reportid = ?', array($this->getId()));
	}

	/**
	 * Function returns sql for the report
	 * @param string|false $advancedFilterSQL
	 * @param string|false $format
	 * @return string
	 */
	function getReportSQL($advancedFilterSQL=false, $format=false) {
		$reportRun = ReportRun::getInstance($this->getId());
		$sql = $reportRun->sGetSQLforReport($this->getId(), $advancedFilterSQL, $format);
		return $sql;
	}

	/**
	 * Function returns sql for count query which don't need any fields
	 * @param string $query (with all columns)
	 * @return string $query (by removing all columns)
	 */
	function generateCountQuery($query){
        /** @var list<string> $from 正規表現は固定で、preg_split() は失敗しない */
        $from = preg_split("/ from /i", $query, 2);
		//If we select the same field in select and grouping/soring then it will include order by and query failure will happen
        /** @var list<string> $fromAndWhereQuery */
        $fromAndWhereQuery = preg_split('/ order by /i', $from[1]);
		$sql = "SELECT count(*) AS count FROM ".$fromAndWhereQuery[0];
		return $sql;
	}
	/**
	 * Function returns report's data
	 * @param Vtiger_Paging_Model $pagingModel 呼び出し元は必ず渡す（渡さないと getStartIndex() の呼び出しで致命的エラーになっていたため、既定値 false を外した）
	 * @param string|bool $filterQuery generateData() は条件が無いとき true を渡す（SQL に " and 1" が付く）
	 * @return array<string, mixed>
	 */
	function getReportData($pagingModel, $filterQuery = false) {
		$reportRun = ReportRun::getInstance($this->getId());
		/** @var array<string, mixed> $data PDF 形式は data（行の配列）と count（件数）の配列を返す */
		$data = $reportRun->GenerateReport('PDF', $filterQuery, true, $pagingModel->getStartIndex(), $pagingModel->getPageLimit());
		return $data;
	}

	/**
	 * @param string|null $query
	 * @return int|string|null 件数（query_result の値）
	 */
	function getReportsCount($query = null){
		if($query == null) {
			/** @var string $query generateCountQuery() で作った件数の SQL */
			$query = $this->get('recordCountQuery');
		}
		global $adb;
		$count = 0;
		$result = $adb->pquery($query, array());
		if($adb->num_rows($result) > 0 ){
			$count = $adb->query_result($result, 0, 'count');
		}
		return $count;
	}

	/**
	 * @param string|bool $filterQuery
	 * @return mixed
	 */
	function getReportCalulationData($filterQuery = false) {
		$reportRun = ReportRun::getInstance($this->getId());
		$data = $reportRun->GenerateReport('TOTALXLS', $filterQuery, true);
		return $data;
	}
	/**
	 * Function exports reports data into a Excel file
	 * @param bool $type
	 * @return void
	 */
	function getReportXLS($type = false) {
		$reportRun = ReportRun::getInstance($this->getId());
		$advanceFilterSql = $this->getAdvancedFilterSQL();
		/** @var string $rootDirectory */
		$rootDirectory = vglobal('root_directory');
		/** @var string $tmpDir */
		$tmpDir = vglobal('tmp_dir');

		$tempFileName = (string) tempnam($rootDirectory.$tmpDir, 'xlsx');
		$fileName = decode_html($this->getName()).'.xlsx';
		$reportRun->writeReportToExcelFile($tempFileName, $advanceFilterSql);

		if(isset($_SERVER['HTTP_USER_AGENT']) && is_string($_SERVER['HTTP_USER_AGENT']) && strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE')) {
			header('Pragma: public');
			header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
		}

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Length: '.@filesize($tempFileName));
		header('Content-Disposition: attachment; filename="'.$fileName.'"');

		$fp = fopen($tempFileName, 'rb');
		// 開けないときは fpassthru(false) が TypeError で止まっていた
		if ($fp !== false) {
			fpassthru($fp);
			fclose($fp);
		}
		@unlink($tempFileName);
	}

	/**
	 * Function exports reports data into a csv file
	 * @param bool $type
	 * @return void
	 */
	function getReportCSV($type = false) {
		$reportRun = ReportRun::getInstance($this->getId());
		$advanceFilterSql = $this->getAdvancedFilterSQL();
		/** @var string $rootDirectory */
		$rootDirectory = vglobal('root_directory');
		/** @var string $tmpDir */
		$tmpDir = vglobal('tmp_dir');

		$tempFileName = (string) tempnam($rootDirectory.$tmpDir, 'csv');
		$reportRun->writeReportToCSVFile($tempFileName, $advanceFilterSql);
		$fileName = decode_html($this->getName());

		if(isset($_SERVER['HTTP_USER_AGENT']) && is_string($_SERVER['HTTP_USER_AGENT']) && strpos($_SERVER['HTTP_USER_AGENT'],'MSIE')) {
			header('Pragma: public');
			header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
		}

		// we are adding UTF-8 Byte Order Mark - BOM at the bottom so the size should be + 8 of the file size
//		$fileSize = @filesize($tempFileName) + 8;
		header('Content-Encoding: UTF-8');
		header('Content-type: text/csv; charset=UTF-8');
//		header('Transfer-Encoding: chuncked');
		header('Content-Length: '.@filesize($tempFileName));
//		header('Content-disposition: attachment; filename="'.$fileName.'"');
		header('Content-Disposition: attachment; filename="'.$fileName.'.csv";filename*=UTF-8\'ja\''.urlencode($fileName).".csv");
		// UTF-8 Byte Order Mark - BOM (Source : http://stackoverflow.com/questions/4348802/how-can-i-output-a-utf-8-csv-in-php-that-excel-will-read-properly)
//		echo "\xEF\xBB\xBF";

		$fp = fopen($tempFileName, 'rb');
		// 開けないときは fpassthru(false) が TypeError で止まっていた
		if ($fp !== false) {
			fpassthru($fp);
			fclose($fp);
		}
		@unlink($tempFileName);
	}

	/**
	 * Function returns data in printable format
	 * @return array{data: array{0: string, 1: int|null}, total: string|null}
	 */
	function getReportPrint() {
		$reportRun = ReportRun::getInstance($this->getId());
		$advanceFilterSql = $this->getAdvancedFilterSQL();
		$data = array();
		/** @var array{0: string, 1: int|null} $printData PRINT 形式は [行の HTML, 件数] を返す */
		$printData = $reportRun->GenerateReport('PRINT', $advanceFilterSql);
		$data['data'] = $printData;
		/** @var string|null $printTotal PRINT_TOTAL 形式は合計の HTML を返す（集計列が無いときは null） */
		$printTotal = $reportRun->GenerateReport('PRINT_TOTAL', $advanceFilterSql);
		$data['total'] = $printTotal;
		return $data;
	}

	/**
	 * Function returns reports is default or not
	 * @return bool
	 */
	function isDefault() {
		if ($this->get('state') == 'SAVED') {
			return true;
		}
		return false;
	}
    
    /**
     * Function to check whether report is custom report or not
     * @return bool
     */
    function isCustom(){
        $handlerClass = $this->get('handler_class');
		if(!empty($handlerClass)) {
			return true;
		}
		return false;
    }

	/**
	 * Function move report to another specified folder
	 * @param mixed $folderId folderid
	 * @return void
	 */
	function move($folderId) {
		$db = PearDatabase::getInstance();

		$db->pquery("UPDATE vtiger_report SET folderid = ? WHERE reportid = ?", array($folderId, $this->getId()));
	}

	/**
	 * Function to get Calculation fields for Primary module
	 * @return array<string, array<string, string>> Primary module calculation fields
	 */
	function getPrimaryModuleCalculationFields() {
		$primaryModule = $this->getPrimaryModule();
		$primaryModuleFields = $this->getPrimaryModuleFields();
		$calculationFields = array();
		$primaryModuleCalculationFields = array();
		foreach ($primaryModuleFields[$primaryModule] as $blocks) {
			if (!empty ($blocks)) {
				foreach ($blocks as $fieldType => $fieldName) {
					$fieldDetails = explode(':', $fieldType);
					if($fieldName == 'Send Reminder' && $primaryModule == 'Calendar') continue;
					if($primaryModule == 'ModComments' && ($fieldName == 'Integer' || $fieldName == 'Is Private')) continue;
					if ($fieldDetails[4] === "I" || $fieldDetails[4] === "N" || $fieldDetails[4] === "NN") {
						$calculationFields[$fieldType] = $fieldName;
					}
				}
			}
		}
		$primaryModuleCalculationFields[$primaryModule] = $calculationFields;
		return $primaryModuleCalculationFields;
	}

	/**
	 * Function to get Calculation fields for Secondary modules
	 * @return array<string, array<string, string>> Secondary modules calculation fields
	 */
	function getSecondaryModuleCalculationFields() {
		$secondaryModuleCalculationFields = array();
		$secondaryModules = $this->getSecondaryModules();
		if (!empty ($secondaryModules)) {
			$secondaryModulesList = explode(':', $secondaryModules);
			$count = php7_count($secondaryModulesList);

			$secondaryModuleFields = $this->getSecondaryModuleFields();

			for ($i=0; $i<$count; $i++) {
				$calculationFields = array();
				$secondaryModule = $secondaryModulesList[$i];
				// 項目が無いとき（null・未設定）は、以前も null として飛ばしていた
				$secondaryModuleBlocks = $secondaryModuleFields[$secondaryModule] ?? null;
				if ($secondaryModuleBlocks) {
					foreach ($secondaryModuleBlocks as $blocks) {
						if (!empty($blocks)) {
							foreach ($blocks as $fieldType => $fieldName) {
								$fieldDetails = explode(':', $fieldType);
								if ($fieldName == 'Send Reminder' && $secondaryModule == 'Calendar')
									continue;
								if($secondaryModule == 'ModComments' && ($fieldName == 'Integer' || $fieldName == 'Is Private'))
									continue;
								if ($fieldDetails[4] === "I" || $fieldDetails[4] === "N" || $fieldDetails[4] === "NN") {
									$calculationFields[$fieldType] = $fieldName;
								}
							}
						}
					}
				}
				$secondaryModuleCalculationFields[$secondaryModule] = $calculationFields;
			}
		}
		return $secondaryModuleCalculationFields;
	}

	/**
	 * Function to get Calculation fields for entire Report
	 * @return array<string, array<string, string>> report calculation fields
	 */
	function getCalculationFields() {
		$primaryModuleCalculationFields = $this->getPrimaryModuleCalculationFields();
		$secondaryModuleCalculationFields = $this->getSecondaryModuleCalculationFields();

		return array_merge($primaryModuleCalculationFields, $secondaryModuleCalculationFields);
	}

	/**
	 * Function used to transform the older filter condition to suit newer filters.
	 * The newer filters have only two groups one with ALL(AND) condition between each
	 * filter and other with ANY(OR) condition, this functions tranforms the older
	 * filter with 'AND' condition between filters of a group and will be placed under
	 * match ALL conditions group and the rest of it will be placed under match Any group.
	 * @return array{1: array{columns: array<int, mixed>, condition: string}, 2: array{columns: array<int, mixed>, condition: string}}
	 */
	function transformToNewAdvancedFilter() {
		$standardFilter = $this->transformStandardFilter();
		$advancedFilter = $this->getSelectedAdvancedFilter();
		$allGroupColumns = $anyGroupColumns = array();
		foreach($advancedFilter as $index=>$group) {
			$columns = $group['columns'];
			$and = $or = 0;
			$block = $group['condition'];
			if(php7_count($columns) != 1) {
				foreach($columns as $column) {
					if($column['column_condition'] == 'and') {
						++$and;
					} else {
						++$or;
					}
				}
				if($and == php7_count($columns)-1) {
					$allGroupColumns = array_merge($allGroupColumns, $group['columns']);
				} else {
					$anyGroupColumns = array_merge($anyGroupColumns, $group['columns']);
				}
			} else if($block == 'and' || $index == 1) {
				$allGroupColumns = array_merge($allGroupColumns, $group['columns']);
			} else {
				$anyGroupColumns = array_merge($anyGroupColumns, $group['columns']);
			}
		}
		if($standardFilter) {
			$allGroupColumns = array_merge($allGroupColumns,$standardFilter);
		}
		$transformedAdvancedCondition = array();
		$transformedAdvancedCondition[1] = array('columns' => $allGroupColumns, 'condition' => 'and');
		$transformedAdvancedCondition[2] = array('columns' => $anyGroupColumns, 'condition' => '');

		return $transformedAdvancedCondition;
	}

	/**
	 *  Function used to tranform the standard filter as like as advanced filter format
	 *	@return list<array<string, string|null>>|false array of tranformed standard filter
	 */
	public function transformStandardFilter(){
		$standardFilter = $this->getSelectedStandardFilter();
		if(!empty($standardFilter)){
			$tranformedStandardFilter = array();
			$tranformedStandardFilter['comparator'] = 'bw';

			$fields = explode(':', (string) $standardFilter['columnname']);
            $standardReports = array('Last Month Activities', 'This Month Activities');
			if($fields[1] == 'createdtime' || $fields[1] == 'modifiedtime' ||($fields[0] == 'vtiger_activity' && $fields[1] == 'date_start')){
                if(in_array($this->get('reportname'), $standardReports)){
                    $tranformedStandardFilter['columnname'] = "$fields[0]Calendar:$fields[1]:$fields[3]:$fields[2]:DT";
                    $tranformedStandardFilter['comparator'] = $standardFilter['type'];
                }else{
                    $tranformedStandardFilter['columnname'] = "$fields[0]:$fields[1]:$fields[3]:$fields[2]:DT";
                    $date[] = $standardFilter['startdate'].' 00:00:00';
                    $date[] = $standardFilter['enddate'].' 00:00:00';
                    $tranformedStandardFilter['value'] =  implode(',',$date);
                }
			} else{
				$tranformedStandardFilter['columnname'] = "$fields[0]:$fields[1]:$fields[3]:$fields[2]:D";
				$tranformedStandardFilter['value'] = $standardFilter['startdate'].','.$standardFilter['enddate'];
			}
			return array($tranformedStandardFilter);
		} else{
			return false;
		}
	}

	/**
	 * Function returns the Advanced filter SQL
	 * @return string
	 */
	function getAdvancedFilterSQL() {
		/** @var array<int|string, array{columns: array<int|string, array{columnname: string, comparator: string, value: string|null, column_condition: string}>, condition?: string, conditionexpression?: string}>|string $advancedFilter リクエストの advanced_filter。送られないときは '' */
		$advancedFilter = $this->get('advancedFilter');

		$advancedFilterCriteria = array();
		$advancedFilterCriteriaGroup = array();
		if(is_array($advancedFilter)) {
			foreach($advancedFilter as $groupIndex => $groupInfo) {
				$groupColumns = $groupInfo['columns'];
				// 最後のグループには condition が無い（未定義のキーは null として読んでいた）
				$groupCondition = $groupInfo['condition'] ?? null;

				if (empty ($groupColumns)) {
					unset($advancedFilter[1]['condition']);
				} else {
					if(!empty($groupCondition)){
						$advancedFilterCriteriaGroup[$groupIndex] = array('groupcondition'=>$groupCondition);
					}
				}

				foreach($groupColumns as $groupColumn){
					$groupColumn['groupid'] = $groupIndex;
					$groupColumn['columncondition'] = $groupColumn['column_condition'];
					unset($groupColumn['column_condition']);
					$advancedFilterCriteria[] = $groupColumn;
				}
			}
		}

		$this->reportRun = ReportRun::getInstance($this->getId());
		$filterQuery = $this->reportRun->RunTimeAdvFilter($advancedFilterCriteria,$advancedFilterCriteriaGroup);
		return $filterQuery;
	}

	/**
	 * Function to generate data for advanced filter conditions
	 * @param Vtiger_Paging_Model $pagingModel 呼び出し元は必ず渡す（getReportData() と同じ理由で既定値 false を外した）
	 * @return array<string, mixed>
	 */
	public function generateData($pagingModel) {
		$filterQuery = $this->getAdvancedFilterSQL();
		if (!$filterQuery) {
			$filterQuery = true;
		}
		return $this->getReportData($pagingModel, $filterQuery);
	}

	/**
	 * Function to generate data for advanced filter conditions
	 * @return mixed
	 */
	public function generateCalculationData() {
		$filterQuery = $this->getAdvancedFilterSQL();
		return $this->getReportCalulationData($filterQuery);
	}
	/**
	 * Function to check duplicate exists or not
	 * @return bool
	 */
	public function checkDuplicate() {
		$db = PearDatabase::getInstance();

		$query = "SELECT 1 FROM vtiger_report WHERE reportname = ?";
		$params = array($this->getName());

		$record = $this->getId();
		if ($record && !$this->get('isDuplicate')) {
			$query .= " AND reportid != ?";
			array_push($params, $record);
		}

		$result = $db->pquery($query, $params);
		if ($db->num_rows($result)) {
			return true;
		}
		return false;
	}

		/**
	 * Function is used for Inventory reports, filters should show line items fields only if they are selected in
	 * calculation otherwise it should not be shown
	 * @param list<string>|false $calculationFields
	 * @return bool
	 */
	function showLineItemFieldsInFilter($calculationFields=false) {
		if($calculationFields == false) $calculationFields = $this->getSelectedCalculationFields();

		$primaryModule = $this->getPrimaryModule();
		$inventoryModules = array('Invoice', 'Quotes', 'SalesOrder', 'PurchaseOrder');
		if(!in_array($primaryModule, $inventoryModules)) return false;
		if(!empty($calculationFields)) {
			foreach($calculationFields as $field) {
				if(stripos($field, 'cb:vtiger_inventoryproductrel') !== false) {
					return true;
				}
			}
			return false;
		}
		return true;
	}

	/**
	 * @return Reports_ScheduleReports_Model
	 */
	public function getScheduledReport(){
		return Reports_ScheduleReports_Model::getInstanceById($this->getId());
	}

	/**
	 * @return array<int, int|string> 選択したレポートの ID
	 */
	public static function getRecordsListFromRequest(Vtiger_Request $request) {
		$folderId = $request->get('viewname');
		/** @var string $module */
		$module = $request->get('module');
		/** @var array<int, int|string>|'all'|'' $selectedIds リクエストの selected_ids（ID の配列か all。送られないときは ''） */
		$selectedIds = $request->get('selected_ids');
		/** @var list<int|string>|'' $excludedIds リクエストの excluded_ids（ID の配列。送られないときは ''） */
		$excludedIds = $request->get('excluded_ids');
		$searchParams = $request->get('search_params');
		$searchParams = $searchParams[0];

		if(!empty($selectedIds) && $selectedIds !== 'all') {
			if(php7_count($selectedIds) > 0) {
				return $selectedIds;
			}
		}

		$reportFolderModel = Reports_Folder_Model::getInstance();
		$reportFolderModel->set('folderid', $folderId);
		return $reportFolderModel->getRecordIds($excludedIds,$module, $searchParams);
	}

	/**
	 * @return array<string, array<string, string>>
	 */
	function getModuleCalculationFieldsForReport(){
		$aggregateFunctions = $this->getAggregateFunctions();
		$moduleFields = array();
		$primaryModuleFields = $this->getPrimaryModuleCalculationFields();
		$secondaryModuleFields = $this->getSecondaryModuleCalculationFields();
		$moduleFields = array_merge($primaryModuleFields, $secondaryModuleFields);
		foreach ($moduleFields as $moduleName => $fieldList) {
			$fields = array();
			if(!empty($fieldList)){
				foreach ($fieldList as $column => $label) {
					foreach ($aggregateFunctions as $function) {
						$fLabel = vtranslate($label, $moduleName).' ('.vtranslate('LBL_'.$function, 'Reports').')';
						$fColumn = $column.':'.$function;
						$fields[$fColumn] = $fLabel;
					}
				}
			}
			$moduleFields[$moduleName] = $fields;
		}
		return $moduleFields;
	}

	/**
	 * @return list<string>
	 */
	function getAggregateFunctions(){
		$functions = array('SUM','AVG','MIN','MAX');
		return $functions;
	}

	/**
	 * Function to save reprot tyep data
	 * @return void
	 */
	function saveReportType(){
		$db = PearDatabase::getInstance();
		$data = $this->get('reporttypedata');
		if(!empty($data)){
			$db->pquery('DELETE FROM vtiger_reporttype WHERE reportid = ?', array($this->getId()));
			$db->pquery("INSERT INTO vtiger_reporttype(reportid, data) VALUES (?,?)",
			array($this->getId(), $data));
		}
	}

	/**
	 * @return string|null vtiger_reporttype.data（NULL 可の列）。行が無いときは ''
	 */
	function getReportTypeInfo() {
		$db = PearDatabase::getInstance();

		$result = $db->pquery("SELECT data FROM vtiger_reporttype WHERE reportid = ?", array($this->getId()));

		$dataFields = '';
		if($db->num_rows($result) > 0) {
			$dataFields = $db->query_result($result, 0, 'data');
		}
		return $dataFields;
	}

	/**
	 * Function is used in Charts and Pivots to remove fields like email, phone, descriptions etc
	 * as these fields are not generally used for grouping records
	 * @return mixed $fields - array of report field columns
	 */
	function getPrimaryModuleFieldsForAdvancedReporting() {
		$fields = $this->getPrimaryModuleFields();
		$primaryModule = $this->getPrimaryModule();
		$eventModuleFieldInstances = null;
		if($primaryModule == "Calendar"){
			$eventModuleModel = Vtiger_Module_Model::getInstance('Events');
			$eventModuleFieldInstances = $eventModuleModel->getFields();
		}
		$primaryModuleModel = Vtiger_Module_Model::getInstance($primaryModule);
		$primaryModuleFieldInstances = $primaryModuleModel->getFields();

		// getPrimaryModuleFields() は必ずブロックの配列を返す
		foreach($fields as $module => $blocks) {
			foreach($blocks as $blockLabel => $blockFields) {
				if(is_array($blockFields)) foreach($blockFields as $reportFieldInfo => $fieldLabel) {
					$fieldInfo = explode(':',$reportFieldInfo);

					$fieldInstance = $primaryModuleFieldInstances[$fieldInfo[3]];
					if(!$fieldInstance && $eventModuleFieldInstances){
						$fieldInstance = $eventModuleFieldInstances[$fieldInfo[3]];
					}
					if(empty($fieldInstance) || $fieldInfo[0] == 'vtiger_inventoryproductrel' || $fieldInstance->getFieldDataType() == 'email'
							|| $fieldInstance->getFieldDataType() == 'phone' || $fieldInstance->getFieldDataType() == 'image'
							|| $fieldInstance->get('uitype') == '4') {
						unset($fields[$module][$blockLabel][$reportFieldInfo]);
					}
				}
			}
		}
		return $fields;
	}

	/**
	 * Function is used in Charts and Pivots to remove fields like email, phone, descriptions etc
	 * as these fields are not generally used for grouping records
	 * @return mixed $fields - array of report field columns
	 */
	function getSecondaryModuleFieldsForAdvancedReporting() {
		$fields = $this->getSecondaryModuleFields();
		$secondaryModules = $this->getSecondaryModules();

		$secondaryModules = @explode(':', $secondaryModules);
		$eventModuleFieldInstances = array();
		// explode() は必ず配列を返すので、配列かどうかは確かめない
		$secondaryModuleFieldInstances = array();
		foreach($secondaryModules as $secondaryModule) {
			if(!empty($secondaryModule)) {
				if($secondaryModule == "Calendar"){
					$eventModuleModel = Vtiger_Module_Model::getInstance('Events');
					$eventModuleFieldInstances['Events'] = $eventModuleModel->getFields();
				}
				$secondaryModuleModel = Vtiger_Module_Model::getInstance($secondaryModule);
				$secondaryModuleFieldInstances[$secondaryModule] = $secondaryModuleModel->getFields();
			}
		}
		if(is_array($fields)) foreach($fields as $module => $blocks) {
			if(is_array($blocks)) foreach($blocks as $blockLabel => $blockFields) {
				if(is_array($blockFields)) foreach($blockFields as $reportFieldInfo => $fieldLabel) {
					$fieldInfo = explode(':',$reportFieldInfo);
					$fieldInstance = $secondaryModuleFieldInstances[$module][$fieldInfo[3]];
					if(!$fieldInstance && !empty($eventModuleFieldInstances['Events'])){
						$fieldInstance = $eventModuleFieldInstances['Events'][$fieldInfo[3]];
					}
					if(empty($fieldInstance) || $fieldInfo[0] == 'vtiger_inventoryproductrel'
							|| $fieldInstance->getFieldDataType() == 'email' || $fieldInstance->getFieldDataType() == 'phone'
								|| $fieldInstance->getFieldDataType() == 'image' || $fieldInstance->get('uitype') == '4') {
						unset($fields[$module][$blockLabel][$reportFieldInfo]);
					}
				}
			}
		}

		return $fields;
	}

	/**
	 * @return bool
	 */
	function isInventoryModuleSelected() {
		$inventoryModules = getInventoryModules();
		$primaryModule = $this->getPrimaryModule();
		$secondaryModules = explode(':', $this->getSecondaryModules());
		$selectedModules = array_merge(array($primaryModule), $secondaryModules);
		foreach($selectedModules as $module) {
			if(in_array($module, $inventoryModules)) {
				return true;
			}
		}
		return false;
	}

	/**
	 * @return bool
	 */
	public function isPinnedToDashboard() {
		$db = PearDatabase::getInstance();
		$currentUser = Users_Record_Model::getCurrentUserModel();
		$result = $db->pquery("SELECT 1 FROM vtiger_module_dashboard_widgets WHERE reportid = ? AND userid = ?", array($this->getId(), $currentUser->getId()));
		if($db->num_rows($result)) {
			return true;
		}
		return false;
	}

	/**
	 * @return bool
	 */
	function isEditableBySharing() {
		$db = PearDatabase::getInstance();
		$currentUserId = Users_Record_Model::getCurrentUserModel()->getId();
		$ownerResult = $db->pquery("SELECT owner FROM vtiger_report WHERE reportid = ?", array($this->getId()));
		$reportOnwer = $db->query_result($ownerResult, 0, 'owner');

		if($currentUserId == $reportOnwer) {
			return true;
		} else {
			$reportId = $this->getId();
			$query = "SELECT 1 FROM vtiger_report_sharegroups WHERE reportid = ? "
					. "UNION SELECT 1 FROM vtiger_report_sharerole WHERE reportid = ? "
					. "UNION SELECT 1 FROM vtiger_report_sharers WHERE reportid = ? "
					. "UNION SELECT 1 FROM vtiger_report_shareusers WHERE reportid = ?";
			$result = $db->pquery($query, array($reportId, $reportId, $reportId, $reportId));
			if($db->num_rows($result)) {
				return false;
			} else {
				return true;
			}
		}
	}
    
    /**
     * @param int|string $recordId
     * @return bool
     */
    public static function isReportExists($recordId) {
		$db = PearDatabase::getInstance();
		$reportResult = $db->pquery('SELECT * FROM vtiger_report WHERE reportid = ?', array($recordId));
		if($db->num_rows($reportResult) > 0) {
			return true;
		}

		return false;
	}

	/**
	 * @param string $primaryModuleName
	 * @param string $secondaryModuleName
	 * @return array<string, mixed>
	 */
	public function getRelationTables($primaryModuleName, $secondaryModuleName) {
		global $adb;
		$primary_obj = CRMEntity::getInstance($primaryModuleName);
		$secondary_obj = CRMEntity::getInstance($secondaryModuleName);

		$array = array();
		$reltables = array();

		$ui10_query = $adb->pquery("SELECT
										vtiger_field.tabid AS tabid,
										vtiger_field.tablename AS tablename,
										vtiger_field.columnname AS columnname,
										vtiger_field.fieldname AS fieldname,
										vtiger_field.fieldlabel AS fieldlabel,
										vtiger_fieldmodulerel.module AS module
									FROM
										vtiger_field
										INNER JOIN vtiger_fieldmodulerel ON vtiger_fieldmodulerel.fieldid = vtiger_field.fieldid
									WHERE
										vtiger_field.presence <> 1
										AND (
											( 
												vtiger_fieldmodulerel.module = ? 
												AND vtiger_fieldmodulerel.relmodule = ?
											) 
											OR ( 
												vtiger_fieldmodulerel.module = ? 
												AND vtiger_fieldmodulerel.relmodule = ?
											)
										)
									ORDER BY vtiger_field.fieldid", array(
											$primaryModuleName,
											$secondaryModuleName,
											$secondaryModuleName,
											$primaryModuleName
										));

		$cnt = $adb->num_rows($ui10_query);
		for($i = 0; $i<$cnt; $i++) {
			$reltables = array();
			$ui10_tablename = $adb->query_result($ui10_query,$i,'tablename');
			$ui10_columnname = $adb->query_result($ui10_query,$i,'columnname');
			$ui10_tabid = $adb->query_result($ui10_query,$i,'tabid');
			$ui10_fieldname = $adb->query_result($ui10_query,$i,'fieldname');
			$ui10_module = $adb->query_result($ui10_query,$i,'module');
			$ui10_fieldlabel = $adb->query_result($ui10_query,$i,'fieldlabel');

			if(in_array($ui10_tablename, $primary_obj->tab_name)){
				$reltables = array($ui10_tablename=>array("".$ui10_tablename."","$ui10_columnname"));
			} else if($secondary_obj->table_name == $ui10_tablename){
				$reltables = array($ui10_tablename=>array("$ui10_columnname","".$secondary_obj->table_index.""),"".$primary_obj->table_name."" => "".$primary_obj->table_index."");
			} else {
				if(isset($secondary_obj->tab_name_index[$ui10_tablename])){
					$rel_field = $secondary_obj->tab_name_index[$ui10_tablename];
					$reltables = array($ui10_tablename=>array("$ui10_columnname","$rel_field"),"".$primary_obj->table_name."" => "".$primary_obj->table_index."");
				} else {
					$rel_field = $primary_obj->tab_name_index[$ui10_tablename];
					$reltables = array($ui10_tablename=>array("$rel_field","$ui10_columnname"),"".$primary_obj->table_name."" => "".$primary_obj->table_index."");
				}
			}
			$array[$secondaryModuleName.'::'.$ui10_module.'::'.$ui10_fieldname.'::'.$ui10_fieldlabel] = $reltables;
		}

		if($cnt == 0) {
			// setRelationTables() は CRMEntity が持つので必ず呼べる
			$reltables = $primary_obj->setRelationTables($secondaryModuleName);
			$array[$secondaryModuleName.'::'.$primaryModuleName."::default::LBL_DEFAULT"] = $reltables;
		}

		// $reltables は上のどちらの経路でも配列になる
		if(!empty($reltables)){
			$rel_array = $reltables;
		} else {
			$rel_array = array("vtiger_crmentityrel"=>array("crmid","relcrmid"),"".$primary_obj->table_name."" => "".$primary_obj->table_index."");
			$array[$secondaryModuleName.'::'.$primaryModuleName."::default::LBL_DEFAULT"] = $rel_array;
		}

		return $array;	
	}
}
