<?php

/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

class PDFTemplates_Module_Model extends Vtiger_Module_Model {

	/** @var string */
	public static $BROWSER_MERGE_TAG = '$custom-viewinbrowser$';
	/**
	 * Function to get Alphabet Search Field 
	 * @return string
	 */
	public function getAlphabetSearchField() {
		return 'templatename';
	}

	/**
	 * Function to get the url for the Create Record view of the module
	 * @return string - url
	 */
	public function getCreateRecordUrl() {
		return 'index.php?module=' . $this->get('name') . '&view=' . $this->getEditViewName();
	}

	/**
	* Function to save a given record model of the current module
	* @param Vtiger_Record_Model $recordModel
	* @return Vtiger_Record_Model 保存した（ID を設定した）レコード
	*/
	public function saveRecord(Vtiger_Record_Model $recordModel) {
		$db = PearDatabase::getInstance();
		$recordId = $templateid = $recordModel->getId();
		$systemtemplate = $recordModel->get('systemtemplate');
		$pdffilename = $recordModel->get('pdffilename');
		if (empty($systemtemplate)) {
			$systemtemplate = '0';
		}
		if(empty($templateid)){
			$templateid = $db->getUniqueID('vtiger_pdftemplates');
			$sql = "INSERT INTO vtiger_pdftemplates(templatename, subject, description, module, body, deleted, systemtemplate, pdffilename, templateid) VALUES (?,?,?,?,?,?,?,?,?)";
		}else{
			if($systemtemplate) {
				$sql = "UPDATE vtiger_pdftemplates SET templatename=?, description=?, module=?, body=?, deleted=?, systemtemplate=?, pdffilename=? WHERE templateid = ?";
			} else {
				$sql = "UPDATE vtiger_pdftemplates SET templatename=?, subject=?, description=?, module=?, body=?, deleted=?, systemtemplate=?, pdffilename=? WHERE templateid = ?";
			}
		}
		// 画面の入力（文字列）か DB の列の値（NULL の列は null）
		/** @var string|null $templateName */
		$templateName = $recordModel->get('templatename');
		/** @var string|null $description */
		$description = $recordModel->get('description');
		/** @var string|null $subject */
		$subject = $recordModel->get('subject');
		if(!empty($recordId) && $systemtemplate) {
			$params = array(decode_html($templateName), decode_html($description),
				$recordModel->get('module'),$recordModel->get('body'), 0, $systemtemplate, $pdffilename,  $templateid);
		} else {
			$params = array(decode_html($templateName), decode_html($subject),
				decode_html($description), $recordModel->get('module'),$recordModel->get('body'), 0, 
				$systemtemplate, $pdffilename, $templateid);
		}
		$db->pquery($sql, $params);
		$recordModel->setId($templateid);
		return $recordModel;
	}

	/**
	 * Function to delete the pdf template
	 * @param Vtiger_Record_Model $recordModel
	 * @return void
	 */
	public function deleteRecord(Vtiger_Record_Model $recordModel) {
		$recordId = $recordModel->getId();
		$db = PearDatabase::getInstance();
		$db->pquery('DELETE FROM vtiger_pdftemplates WHERE templateid = ? AND systemtemplate = ? ', array($recordId, '0'));
	}

	/**
	 * Function to delete all the pdf templates
	 * @return void
	 */
	public function deleteAllRecords() {
		$db = PearDatabase::getInstance();
		$db->pquery('DELETE FROM vtiger_pdftemplates WHERE systemtemplate = ?', array('0'));
	}

	/**
	 * Function to get PDF template fields from modules
	 * @return array<string, list<array{string, string}>> モジュール名ごとの [表示名, マージタグ] の一覧
	 */
	public function getAllModulePDFTemplateFields() {
		$currentUserModel = Users_Record_Model::getCurrentUserModel();
		$allModuleList = $this->getAllModuleList();
		$allRelFields = array();
		$allOptions = array();
		foreach ($allModuleList as $index => $module) {
			if($module == 'Users'){
				$fieldList = $this->getRelatedModuleFieldList($module, $currentUserModel);
				//Added for sending credentials through a system pdf from an pdf template
				$fieldList[] = array(
					'module' => $module,
					'fieldname' => 'user_password_custom',
					'columnname' => 'user_password_custom',
					'fieldlabel' => 'Password'
				);
			}else{
				$fieldList = $this->getRelatedFields($module, $currentUserModel);
			}
			$allFields = array();
			foreach ($fieldList as $key => $field) {
				$option = array(vtranslate($field['module'], $field['module']) . ':' . vtranslate($field['fieldlabel'], $field['module']), "$" . strtolower($field['module']) . "-" . $field['columnname'] . "$");
				$allFields[] = $option;
				if (!empty($field['referencelist'])) {
					foreach ($field['referencelist'] as $referenceList) {
						foreach($referenceList as $key => $relField) {
							if($relField['module'] == 'Products' || $relField['module'] == 'Services') {
								continue;
							}
							$relOption = array(vtranslate($field['fieldlabel'], $field['module']) . ':' . '(' . vtranslate($relField['module'], $relField['module']) . ')' . vtranslate($relField['fieldlabel'],$relField['module']), "$" . strtolower($field['module']) . "-" . $field['columnname'] . ":" . $relField['columnname'] . "$");
							$allRelFields[] = $relOption;
						}
					}
				}
			}
			$allFields[] = array(vtranslate($module, $module) . ':' . vtranslate('Sequence no', $module), "$" . strtolower($module) . "-sequence_no$");
			$allFields[] = array(vtranslate($module, $module) . ':' . vtranslate('Item total price', $module), "$" . strtolower($module) . "-producttotal$");
			$allFields[] = array(vtranslate($module, $module) . ':' . vtranslate('Item net price', $module), "$" . strtolower($module) . "-netprice$");
			$allFields[] = array(vtranslate($module, $module) . ':' . vtranslate('Tax', $module), "$" . strtolower($module) . "-tax_totalamount$");
			$allFields[] = array(vtranslate($module, $module) . ':' . vtranslate('Child key no', $module), "$" . strtolower($module) . "-child_key_no$");
			$allFields = array_merge($allFields, $allRelFields);
			$allRelFields= array();

			$childRefModules = $this->getChildReferenceModules($module);

			$allChildFields = array();
			foreach ($childRefModules as $childRefModule => $childRefFieldnameAndModules) {
				foreach ($childRefFieldnameAndModules as $key => $childRefFieldnameAndModule) {
					list($relfieldname, $relfieldlabel, $columnname) = $childRefFieldnameAndModule;
					$moduleModel = Vtiger_Module_Model::getInstance($childRefModule);
					if (!$moduleModel) continue;
					$blockModelList = $moduleModel->getBlocks();
					foreach ($blockModelList as $blockLabel => $blockModel) {
						$fieldModelList = $blockModel->getFields();
						if (!empty($fieldModelList)) {
							foreach ($fieldModelList as $fieldName => $fieldModel) {
								if ($fieldModel->isViewable()) {
									//Should not show starred and tag fields in edit task view
									if ($fieldModel->getDisplayType() == '6') {
										continue;
									}
	
									$option = array(vtranslate("Child Module") . vtranslate($childRefModule, $childRefModule) . '-' . vtranslate($relfieldlabel, $childRefModule) . ':' . vtranslate($fieldModel->get('label'), $childRefModule), "$[".$module."]" . $childRefModule . "-" . $columnname . ":" .  $fieldModel->get('column') . "$");
									$allChildFields[] = $option;
								}
							}
						}
					}
				}
			}
			$allFields = array_merge($allFields, $allChildFields);
			$allChildFields = array();

			$allOptions[$module] = $allFields;
			$allFields = array();
		}
		return $allOptions;
	}

	/** 
	* Function retrives all company details merge tags and add to field array 
	 * @return list<array{string, string}> [表示名, マージタグ] の一覧
	 */ 
	function getCompanyMergeTagsInfo(){ 
		global $site_URL; 
		/** @var Settings_Vtiger_CompanyDetails_Model $companyModuleModel */
		$companyModuleModel = Settings_Vtiger_CompanyDetails_Model::getInstance(); 
		$basicFields = $companyModuleModel->companyBasicFields; 
		$socialFields = $companyModuleModel->companySocialLinks; 
		$qualifiedModule = "Settings:Vtiger"; 
		$moduleName = vtranslate("LBL_COMPANY_DETAILS", $qualifiedModule); 
		$allFields = array(); 
		$logoPath = $site_URL . '/' . $companyModuleModel->getLogoPath(); 
		foreach ($basicFields as $columnName => $value) { 
			//For column logo we need place logo in content 
			if($columnName == 'logo'){
				$allFields[] = array($moduleName.':'. vtranslate($columnName, $qualifiedModule),"$$columnName$");
			} else {
				$allFields[] = array($moduleName.':'. vtranslate($columnName, $qualifiedModule),"$".strtolower("companydetails")."-".$columnName."$");
			}
		} 
		// Social links will be having hyperlink redirected to URL mentioned 
		foreach($socialFields as $columnName => $value){ 
			/** @var string|null $url vtiger_organizationdetails の列の値 */
			$url = $companyModuleModel->get($columnName); 
			if($columnName == 'website'){ 
				$websiteURL = $url;
				if(empty($url)){
					$websiteURL = $columnName;
				}
				$allFields[] = array($moduleName.':'. vtranslate($columnName, $qualifiedModule),"<a target='_blank' href='".$url."'>$websiteURL</a>"); 
			} else { 
				$allFields[] = array($moduleName.':'. vtranslate($columnName, $qualifiedModule),"<a target='_blank' href='".$url."'>$columnName</a>"); 
			} 
		} 
		return $allFields; 
	} 

	/**
	 * Function returns custom merge tags	
	 * @return list<array{string, string}>
	 */
	function getCustomMergeTags(){
		$customMergeTags = array(
			array('Current Date', '$custom-currentdate$'),
			array('Current Time', '$custom-currenttime$'),
			array('View in browser',"<a target='_blank' href='".self::$BROWSER_MERGE_TAG."'>View in browser</a>"),
			array('CRM Detail View Url','$custom-crmdetailviewurl$'),
			array('Portal Detail View Url','$custom-portaldetailviewurl$'),
			array('Site Url','$custom-siteurl$'),
			array('Portal Url','$custom-portalurl$'));
		return $customMergeTags;
	}

	/**
	 * Function to get module fields
	 * @param string $module
	 * @param Users|Users_Record_Model $currentUserModel
	 * @return list<array{module: string, fieldname: string, columnname: string, fieldlabel: string, referencelist: list<list<array{module: string, fieldname: string, columnname: string, fieldlabel: string}>>}>
	 */
	function getRelatedFields($module, $currentUserModel) {
		$handler = vtws_getModuleHandlerFromName($module, $currentUserModel);
		$meta = $handler->getMeta();
		$moduleFields = $meta->getModuleFields();
		$db = PearDatabase::getInstance();
		//adding record id merge tag option 
		$fieldInfo = array('columnname' => 'id','fieldname' => 'id','fieldlabel' =>vtranslate('LBL_RECORD_ID', $this->getName()));
		$recordIdField = WebserviceField::fromArray($db, $fieldInfo);
		$moduleFields[$recordIdField->getFieldName()] = $recordIdField;

		$returnData = array();
		foreach ($moduleFields as $key => $field) {
			if(!in_array($field->getPresence(), array(0,2)) || $field->getFieldDataType() === "blank"){
				continue;
			}
			$referencelist = array();
			$relatedField = $field->getReferenceList();
			if ($field->getFieldName() == 'assigned_user_id') {
				$relModule = 'Users';
				$referencelist[] = $this->getRelatedModuleFieldList($relModule, $currentUserModel);
			}
			if (!empty($relatedField)) {
				foreach ($relatedField as $ind => $relModule) {
					$referencelist[] = $this->getRelatedModuleFieldList($relModule, $currentUserModel);
				}
			}
			$returnData[] = array('module' => $module, 'fieldname' => $field->getFieldName(), 'columnname' => $field->getColumnName(), 'fieldlabel' => $field->getFieldLabelKey(), 'referencelist' => $referencelist);
		}
		return $returnData;
	}

	/**
	 * Function to get related module fields
	 * @param string $relModule
	 * @param Users|Users_Record_Model $user
	 * @return list<array{module: string, fieldname: string, columnname: string, fieldlabel: string}>
	 */

	function getRelatedModuleFieldList($relModule, $user) {
		$handler = vtws_getModuleHandlerFromName($relModule, $user);
		$relMeta = $handler->getMeta();
		if (!$relMeta->isModuleEntity()) {
			return array();
		}
		$relModuleFields = $relMeta->getModuleFields();
		$relModuleFieldList = array();
		foreach ($relModuleFields as $relind => $relModuleField) {
			if(!in_array($relModuleField->getPresence(), array(0,2))){
				continue;
			}
			if($relModule == 'Users') {
				if(in_array($relModuleField->getFieldDataType(),array('string','phone','email','text'))) {
					$skipFields = array(98,115,116,31,32);
					if(!in_array($relModuleField->getUIType(), $skipFields) && $relModuleField->getFieldName() != 'asterisk_extension'){
						$relModuleFieldList[] = array('module' => $relModule, 'fieldname' => $relModuleField->getFieldName(), 'columnname' => $relModuleField->getColumnName(), 'fieldlabel' => $relModuleField->getFieldLabelKey());
					}
				}
			} else {
				$relModuleFieldList[] = array('module' => $relModule, 'fieldname' => $relModuleField->getFieldName(), 'columnname' => $relModuleField->getColumnName(), 'fieldlabel' => $relModuleField->getFieldLabelKey());
			}
		}
		return $relModuleFieldList;
	}


	/**
	 * Function to get module list which has the pdf field.
	 * @return list<string>
	 */
	public function getAllModuleList(){
		$restrictedModulesList = array(
			'Emails', 'ModComments', 'Integration', 'PBXManager', 'Dashboard',
			'Home', 'Reports', 'Import', 'ModTracker', 'WSAPP', 'CustomerPortal',
			'Users', 'Mobile', 'RecycleBin', 'EmailTemplates', 'PDFTemplates',
			'SMSNotifier', 'Rss', 'Events', 'Calendar', 'ExtensionStore',
			'CTILink','Portal','Webmails','MailManager','Webforms',
		);
		$modules = Vtiger_Module_Model::getAll(array(0,2), $restrictedModulesList);
		$moduleList = array();
		foreach($modules as $m) {
			$moduleList[] = $m->getName();
		}
		return $moduleList;
	}

	/**
	 * Function to get the Quick Links for the module
	 * @param array<string, mixed> $linkParams
	 * @return array<string, list<Vtiger_Link_Model>> List of Vtiger_Link_Model instances
	 */
	public function getSideBarLinks($linkParams) {
		$linkTypes = array('SIDEBARLINK', 'SIDEBARWIDGET');
		$links = Vtiger_Link_Model::getAllByType($this->getId(), $linkTypes, $linkParams);

		$quickLinks = array(
			array(
				'linktype' => 'SIDEBARLINK',
				'linklabel' => 'LBL_RECORDS_LIST',
				'linkurl' => $this->getDefaultUrl(),
				'linkicon' => '',
			),
		);
		foreach($quickLinks as $quickLink) {
			$links['SIDEBARLINK'][] = Vtiger_Link_Model::getInstanceFromValues($quickLink);
		}
		return $links;
	}

	/**
	 * @param list<int|string> $skipRecords
	 * @return list<string>
	 */
	public function getRecordIds($skipRecords){
		$db = PearDatabase::getInstance();

		$query = 'SELECT templateid FROM vtiger_pdftemplates WHERE templateid NOT IN ('.generateQuestionMarks($skipRecords).')';
		$result = $db->pquery($query, $skipRecords);
		$num_rows = $db->num_rows($result);
		$recordIds = array();
		for($i = 0; $i<$num_rows; $i++){
			/** @var string $templateId templateid は主キー（NOT NULL） */
			$templateId = $db->query_result($result, $i, 'templateid');
			$recordIds[] = $templateId;
		}
		return $recordIds;
	}

	/**
	 * Funxtion to identify if the module supports quick search or not
	 * @return bool
	 */
	public function isQuickSearchEnabled() {
		return false;
	}

	/**
	 * @return string
	 */
	public function getPopupUrl() {
		return 'module=PDFTemplates&view=Popup';
	}

	/**
	 * @return array<string, Vtiger_Block_Model>
	 */
	public function getBlocks() {
		if(empty($this->blocks)) {
			$blockLabelKeys = array('SINGLE_PDFTemplates', 'LBL_PDF_TEMPLATE');
			$blocks = array();
			foreach($blockLabelKeys as $blockIndex => $blockLabel){
				$blockInstance = new PDFTemplates_Block_Model();
				$blockInstance->set('blocklabel',$blockLabel)->set('sequence',$blockIndex+1)->set('module',$this)->set('id',$blockIndex+1);
				$blocks[$blockLabel] = $blockInstance;
			}
			$this->blocks = $blocks;
		}
		return parent::getBlocks();
	}

	/**
	 * Function to get supported utility actions for a module
	 * @return list<string>
	 */
	function getUtilityActionsNames() {
		return array();
	}

	/**
	 * Function to get Module Header Links (for Vtiger7)
	 * @return list<array{linktype: string, linklabel: string, linkurl: string, linkicon: string}>
	 */
	public function getModuleBasicLinks(){
		$basicLinks = array();
		$createPermission = Users_Privileges_Model::isPermitted($this->getName(), 'CreateView');
		$moduleName = $this->getName();
		if($createPermission) {
			$basicLinks[] = array(
				'linktype' => 'BASIC',
				'linklabel' => 'LBL_ADD_RECORD',
				'linkurl' => $this->getCreateRecordUrl(),
				'linkicon' => 'fa-plus'
			);
		}

		return $basicLinks;
	}

	/**
	 * @return bool
	 */
	function isFilterColumnEnabled() {
		return false;
	}

	/**
	 * @return list<string>
	 */
	function getPDFFormats()
	{
		$pdfFormats = array('A0', 'A1', 'A2', 'A3', 'A4', 'A5', 'A6','Letter', 'Legal', 'Tabloid', 'Ledger');
		return $pdfFormats;
	}

	/**
	 * @return list<array{string, string}> [説明, 書式] の一覧
	 */
	function getCustomFunctions()
	{
		$customFunctions = array(
			array(vtranslate("Conditional branching (if)", "PDFTemplates"), vtranslate("[FUNCTION|if|columnname|==|value|iftrue|iffalse|FUNCTION]", "PDFTemplates")),// 条件分岐（if）
			array(vtranslate("Conditional branching (ifs)", "PDFTemplates"), vtranslate("[FUNCTION|ifs|columnname1|==|value1|ANDOR|columnname2|==|value2|iftrue|iffalse|FUNCTION]", "PDFTemplates")),// 条件分岐（ifs）
			array(vtranslate("Date format conversion (datefmt)", "PDFTemplates"), vtranslate("[FUNCTION|datefmt|columnname|formatstring|FUNCTION]", "PDFTemplates")),// 日付フォーマット変換（datefmt）
			array(vtranslate("String replacement (strreplace)", "PDFTemplates"), vtranslate("[FUNCTION|strreplace|columnname|searchstring|replacestring|FUNCTION]", "PDFTemplates")),// 文字列置換（strreplace）
			array(vtranslate("Aggregating the sum of child records (aggset_sum)", "PDFTemplates"), vtranslate("[FUNCTION|aggset_sum|aggrcolumnname|columnname1|==|value1|ANDOR|columnname2|==|value2|FUNCTION]", "PDFTemplates")),// 子レコードの合計値を集計（aggset_sum）
			array(vtranslate("Aggregate average value of child records (aggset_average)", "PDFTemplates"), vtranslate("[FUNCTION|aggset_average|aggrcolumnname|columnname1|==|value1|ANDOR|columnname2|==|value2|FUNCTION]", "PDFTemplates")),// 子レコードの平均値を集計（aggset_average）
			array(vtranslate("Aggregate the minimum value of child records (aggset_min)", "PDFTemplates"), vtranslate("[FUNCTION|aggset_min|aggrcolumnname|columnname1|==|value1|ANDOR|columnname2|==|value2|FUNCTION]", "PDFTemplates")),// 子レコードの最小値を集計（aggset_min）
			array(vtranslate("Aggregate the minimum value of a child record (aggset_max)", "PDFTemplates"), vtranslate("[FUNCTION|aggset_max|aggrcolumnname|columnname1|==|value1|ANDOR|columnname2|==|value2|FUNCTION]", "PDFTemplates")),// 子レコードの最小値を集計（aggset_max）

			array(vtranslate('Conditional setting for child records (loop-child_where) *must be on the same line as the line containing $loop-child$.', "PDFTemplates"), vtranslate("[FUNCTION|loop-child_where|columnname|==|value|FUNCTION]", "PDFTemplates")),// 子レコードの条件設定（loop-child_where）※$loop-child$が記載されている行と同じ行に記載する事
			array(vtranslate('Setting the sort order of child records (loop-child_sortorder) *must be on the same line as the line containing $loop-child$.', "PDFTemplates"), vtranslate("[FUNCTION|loop-child_sortorder|columnname|sortorder|FUNCTION]", "PDFTemplates")),// 子レコードの並び順設定（loop-child_sortorder）※$loop-child$が記載されている行と同じ行に記載する事
		);
		return $customFunctions;
	}

	/**
	 * @param string $moduleName
	 * @return array<string, list<array{string|null, string|null, string|null}>> 参照元モジュール名ごとの [項目名, 項目ラベル, 列名]
	 */
	public function getChildReferenceModules($moduleName)
	{
		$returnarray = array();
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
		$tabid = $moduleModel->getId();
		$relmodulename = $moduleModel->getName();

		global $adb;
		$result = $adb->query("SELECT
			vtiger_field.fieldname
			, vtiger_field.fieldlabel
			, vtiger_field.columnname
			, vtiger_fieldmodulerel.module 
		FROM
			vtiger_fieldmodulerel 
			LEFT JOIN vtiger_field 
				ON vtiger_field.fieldid = vtiger_fieldmodulerel.fieldid 
		WHERE
			relmodule = '$relmodulename'");
		$rows = $adb->num_rows($result);
		if ($rows == 0) return $returnarray;

		for ($i = 0; $i < $rows; $i++) {
			$fieldname = $adb->query_result($result, $i, 'fieldname');
			$fieldlabel = $adb->query_result($result, $i, 'fieldlabel');
			$columnName = $adb->query_result($result, $i, 'columnname');
			$related_modulename = $adb->query_result($result, $i, 'module');
			$returnarray[$related_modulename][] = array($fieldname, $fieldlabel, $columnName);
		}

		return $returnarray;
	}
}
