<?php

/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class Settings_LayoutEditor_Module_Model extends Vtiger_Module_Model {

	/** @var array<string, string>|false モジュール名 => 表示名（未取得なら false） */
	public static $supportedModules = false;
	const ONE_TO_ONE = '1:1';
	const ONE_TO_MANY = '1:N';
	const MANY_TO_ONE = 'N:1';
	const MANY_TO_MANY = 'N:N';

	/** @var string|null */
	public $relationtype = null;

	/**
	 * Function that returns all the fields for the module
	 * @param mixed $blockInstance 使わない（親クラスとの互換のため）
	 * @return array<int|string, Vtiger_Field_Model> - list of field models
	 */
	public function getFields($blockInstance = false) {
		if(empty($this->fields)){
			$fieldList = array();
			$blocks = $this->getBlocks();
			$blockId = array();
			foreach ($blocks as $block) {
				//to skip events hardcoded block id
				if($block->get('id') == 'EVENT_INVITE_USER_BLOCK_ID') {
					continue;
				}
				$blockId[] = $block->get('id');
			}
			if(php7_count($blockId) > 0) {
				// 元は未定義の $moduleModel（= null）を第 2 引数に渡しており、モジュールは設定されていなかった。同じ動きのまま省いた
				$fieldList = Settings_LayoutEditor_Field_Model::getInstanceFromBlockIdList($blockId);
			}
			//To handle special case for invite users
			if($this->getName() == 'Events') {
				$blockModel = new Settings_LayoutEditor_Block_Model();
				$blockModel->set('id','EVENT_INVITE_USER_BLOCK_ID');
				$blockModel->set('label','LBL_INVITE_USER_BLOCK');
				$blockModel->set('module', $this);

				$fieldModel = new Settings_LayoutEditor_Field_Model();
				$fieldModel->set('name','selectedusers');
				$fieldModel->set('label','LBL_INVITE_USERS');
				$fieldModel->set('block',$blockModel);
				$fieldModel->setModule($this);
				$fieldList[] = $fieldModel;
			}
			$this->fields = $fieldList;
		}
		return $this->fields;
	}

	/**
	 * Function returns all the blocks for the module
	 * @return array<string, Vtiger_Block_Model> - list of block models
	 */
	public function getBlocks() {
		if(empty($this->blocks)) {
			$blocksList = array();
			$moduleBlocks = Settings_LayoutEditor_Block_Model::getAllForModule($this);
			foreach($moduleBlocks as $block){
				if(!$block->get('label')) {
					continue;
				}
				if($this->getName() == 'HelpDesk' && $block->get('label') == 'LBL_COMMENTS'){
					continue;
				}

				if($block->get('label') != 'LBL_RELATED_PRODUCTS') {
					$blocksList[$block->get('label')] = $block;
				}
			}
			//To handle special case for invite users block
			if($this->getName() == 'Events') {
				$blockModel = new Settings_LayoutEditor_Block_Model();
				$blockModel->set('id','EVENT_INVITE_USER_BLOCK_ID');
				$blockModel->set('label','LBL_INVITE_USER_BLOCK');
				$blockModel->set('module', $this);
				$blocksList['LBL_INVITE_USER_BLOCK'] = $blockModel;
			}
			$this->blocks = $blocksList;
		}
		return $this->blocks;
	}

	/**
	 * @return list<string>
	 */
	public function getAddSupportedFieldTypes() {
		return array(
			//Skypeサービス終了のため、Skype項目を削除
			'Text','Decimal','Integer','Percent','Currency','Date','Email','Phone','Picklist',
			'URL','Checkbox','TextArea','MultiSelectCombo','Time','Reference','Blank'
		);
	}

	/**
	 * Function whcih will give information about the field types that are supported for add
	 * @return array<string, array<string, mixed>>
	 */
	public function getAddFieldTypeInfo() {
		$fieldTypesInfo = array();
		$addFieldSupportedTypes = $this->getAddSupportedFieldTypes();
		$lengthSupportedFieldTypes = array('Text','Decimal','Integer','Currency');
		foreach($addFieldSupportedTypes as $fieldType) {
			$details = array();
			if(in_array($fieldType,$lengthSupportedFieldTypes)) {
				$details['lengthsupported'] = true;
			}
			if($fieldType == 'Decimal' || $fieldType == 'Currency') {
				$details['decimalSupported']  = true;
				$details['maxFloatingDigits'] = 5;
				if($fieldType == 'Currency') {
					$details['decimalReadonly'] = true;
					$details['decimalhidden'] = true;
				}
				//including mantisaa and integer part
				$details['maxLength'] = 64;
			}
			if($fieldType == 'Picklist' || $fieldType == 'MultiSelectCombo') {
				$details['preDefinedValueExists'] = true;
				//text area value type , can give multiple values
				$details['preDefinedValueType'] = 'text';
				if($fieldType == 'Picklist')
					$details['picklistoption'] = true;
			}
			if($fieldType == 'Reference') {
				$details['isrelation'] = true;
				$details['defaultDisabled'] = true;
			}
			if($fieldType == 'Blank'){
				// empty field
			}
			$fieldTypesInfo[$fieldType] = $details;
		}
		$fieldTypesInfo['Relation']['relationModules'] = self::getEntityModulesList();
		return $fieldTypesInfo;
	}

	/**
	 * @param string $fieldType
	 * @param int|string $blockId
	 * @param array<string, mixed> $params リクエストの値（Vtiger_Request::getAll()）
	 * @return Settings_LayoutEditor_Field_Model
	 */
	public function addField($fieldType, $blockId, $params) {

		$db = PearDatabase::getInstance();

		/** @var string $fieldLabel 画面の入力値 */
		$fieldLabel = $params['fieldLabel'];
		$label = $params['fieldLabel'] = trim($fieldLabel);
		if($params['fieldType'] !== 'Blank' && $this->checkFieldExists($label)){
			throw new Exception(vtranslate('LBL_DUPLICATE_FIELD_EXISTS', 'Settings::LayoutEditor'), 513);
		}
		$supportedFieldTypes = $this->getAddSupportedFieldTypes();
		if(!in_array($fieldType, $supportedFieldTypes)) {
			throw new Exception(vtranslate('LBL_WRONG_FIELD_TYPE', 'Settings::LayoutEditor'), 513);
		}

		// getUniqueIDで取得すると、vtiger_field_seqがインクリメントされるので、ここで取得した値はfieldidとして使用する
		$max_fieldid = $db->getUniqueID("vtiger_field");
		$columnName = 'cf_'.$max_fieldid;
		$custfld_fieldid = $max_fieldid;
		$moduleName = $this->getName();

		$focus = CRMEntity::getInstance($moduleName);
		// customFieldTable を持たないモジュール（宣言だけで値が null）もあるため確かめる。元の isset() と違うのは空配列のときだけ（元はその場合も壊れたテーブル名になっていた）
		if (!empty($focus->customFieldTable)) {
			$tableName=$focus->customFieldTable[0];
		} else {
			$tableName= 'vtiger_'.strtolower($moduleName).'cf';
		}

		// Usersの場合はvtiger_usersに登録する
		if($moduleName == 'Users'){
			$tableName = 'vtiger_users';
		}

		$details = $this->getTypeDetailsForAddField($fieldType, $params);
		$uitype = $details['uitype'];
		$typeofdata = $details['typeofdata'];
		$dbType = $details['dbType'];

		$quickCreate = in_array($moduleName,  getInventoryModules()) ? 3 : $params['quickcreate'];

		$fieldModel = new Settings_LayoutEditor_Field_Model();
		$fieldModel->set('addNewId', $custfld_fieldid)
				   ->set('name', $columnName)
				   ->set('table', $tableName)
				   ->set('generatedtype',2)
				   ->set('uitype', $uitype)
				   ->set('label', $label)
				   ->set('typeofdata',$typeofdata)
				   ->set('quickcreate',$quickCreate)
				   ->set('columntype', $dbType)
				   ->updateTypeofDataFromMandatory($params['mandatory'])
				   ->set('masseditable',$params['masseditable'])
				   ->set('summaryfield',$params['summaryfield'])
				   ->set('headerfield',$params['headerfield']);

		/** @var string|list<string>|null $defaultValue 画面の入力値（複数選択では配列） */
		$defaultValue = $params['fieldDefaultValue'];
		if(strtolower($fieldType) == 'date') {
			if($defaultValue != 'TODAY'){
				$dateInstance = new Vtiger_Date_UIType();
				$defaultValue = $dateInstance->getDBInsertedValue($defaultValue);
			}
		} else if (strtolower($fieldType) == 'time') {
			$defaultValue = Vtiger_Time_UIType::getTimeValueWithSeconds($defaultValue);
		} else if (strtolower($fieldType) == 'currency') {
			/** @var string|null $currencyValue 通貨の初期値は文字列 */
			$currencyValue = $defaultValue;
			$defaultValue = CurrencyField::convertToDBFormat($currencyValue, null, true);
		} else if (strtolower($fieldType) == 'decimal') {
			/** @var string|null $decimalValue 数値の初期値は文字列 */
			$decimalValue = $defaultValue;
			$defaultValue = CurrencyField::convertToDBFormat($decimalValue, null, true);
		}

		if (is_array($defaultValue)) {
			/** @var list<string> $defaultValues 複数選択の初期値 */
			$defaultValues = $defaultValue;
			$defaultValue = implode(' |##| ', $defaultValues);
		}
		$fieldModel->set('defaultvalue', $defaultValue);

		$blockModel = Vtiger_Block_Model::getInstance($blockId, $this);
		$blockModel->addField($fieldModel);

		// If the column failed to create then do not add entry to vtiger_field table
		$columnNames = $db->getColumnNames($tableName);
		if(!in_array($columnName, is_array($columnNames) ? $columnNames : array())) {
			// vtiger_fieldには登録されてしまっているので、レコードを削除する
			$id = $fieldModel->get('id');
			$db->pquery("DELETE FROM vtiger_field where fieldid = ?", array($id));
			throw new Exception(vtranslate('LBL_FIELD_COULD_NOT_BE_CREATED', 'Settings::LayoutEditor', $label), 513);
		}

		if($fieldType == 'Picklist' || $fieldType == 'MultiSelectCombo') {
			/** @var string $pickListValuesText カンマ区切りの選択肢 */
			$pickListValuesText = $params['pickListValues'];
			$pickListValues = explode(',',$pickListValuesText);
			$fieldModel->setPicklistValues($pickListValues);
		}

		if($fieldType == 'Reference') {
			/** @var list<string> $relationModules 関連先モジュール名 */
			$relationModules = $params['relationmodule'];
			$fieldModel->setRelatedModules($relationModules);

			$db->pquery("DELETE FROM vtiger_relatedlists WHERE relationfieldid = ?", array($fieldModel->getId()));
			$module = Vtiger_Module::getInstance($fieldModel->getModuleName());
			foreach($relationModules as $relModuleName) {
				$relModule = Vtiger_Module::getInstance($relModuleName);
				$relModule->setRelatedList($module, vtranslate($fieldModel->getModuleName(),$relModule->name)."_".$fieldModel->get('label'), Array('ADD'), 'get_dependents_list', $fieldModel->getId());
			}
		}
		return $fieldModel;
	}

	/**
	 * @param string $fieldType getAddSupportedFieldTypes() のどれか（addField() で確かめてから呼ぶ）
	 * @param array<string, mixed> $params
	 * @return array{uitype: int|null, typeofdata: string|null, dbType: string|null}
	 */
	public function getTypeDetailsForAddField($fieldType,$params) {
		// 対応しない種類では元も未定義変数（= null）を返していた
		$uitype = null;
		$uichekdata = null;
		$type = null;
		switch ($fieldType) {
				Case 'Text' :
							   /** @var numeric-string $fieldLength 画面で入力した桁数 */
							   $fieldLength = $params['fieldLength'];
							   $uichekdata='V~O~LE~'.$fieldLength;
							   $uitype = 1;
							   $type = "VARCHAR(".$fieldLength.") default ''"; // adodb type
							   break;
				Case 'Decimal' :
							   /** @var numeric-string $fieldLength 画面で入力した桁数 */
							   $fieldLength = $params['fieldLength'];
							   /** @var numeric-string $decimal 画面で入力した小数桁数 */
							   $decimal = $params['decimal'];
							   $uitype = 7;
							   //this may sound ridiculous passing decimal but that is the way adodb wants
							   $dbfldlength = $fieldLength + $decimal + 1;
							   $type="NUMERIC(".$dbfldlength.",".$decimal.")";	// adodb type
							   // Fix for http://trac.vtiger.com/cgi-bin/trac.cgi/ticket/6363
							   $uichekdata='NN~O';
							   break;
			   Case 'Percent' :
							   $uitype = 9;
							   $type="NUMERIC(5,2)"; //adodb type
							   $uichekdata='N~O~2~2';
							   break;
			   Case 'Currency' :
							   /** @var numeric-string $fieldLength 画面で入力した桁数 */
							   $fieldLength = $params['fieldLength'];
                               /** @var numeric-string $decimal 画面で入力した小数桁数 */
                               $decimal = $params['decimal'];
                               $uitype = 71;
                               $dbfldlength = $fieldLength + $decimal;
                               $type="NUMERIC(".$dbfldlength.",".$decimal.")"; //adodb type
                               $uichekdata='N~O';
                               break;
			   Case 'Date' :
							   $uichekdata='D~O';
							   $uitype = 5;
							   $type = "DATE"; // adodb type
							   break;
			   Case 'Email' :
							   $uitype = 13;
							   $type = "VARCHAR(256) default '' "; //adodb type
							   $uichekdata='E~O';
							   break;
			   Case 'Time' :
							   $uitype = 14;
							   $type = "TIME";
							   $uichekdata='T~O';
							   break;
			   Case 'Phone' :
							   $uitype = 11;
							   $type = "VARCHAR(30) default '' "; //adodb type
							   $uichekdata='V~O';
							   break;
			   Case 'Picklist' :
							   $uitype = 16;
							   if(!empty($params['isRoleBasedPickList']))
									$uitype = 15;
							   $type = "VARCHAR(255) default '' "; //adodb type
							   $uichekdata='V~O';
							   break;
			   Case 'URL' :
							   $uitype = 17;
							   $type = "VARCHAR(255) default '' "; //adodb type
							   $uichekdata='V~O';
							   break;
			   Case 'Checkbox' :
							   $uitype = 56;
							   $type = "VARCHAR(3) default 0"; //adodb type
							   $uichekdata='C~O';
							   break;
			   Case 'TextArea' :
							   $uitype = 21;
							   $type = "TEXT"; //adodb type
							   $uichekdata='V~O';
							   break;
			   Case 'MultiSelectCombo' :
							   $uitype = 33;
							   $type = "TEXT"; //adodb type
							   $uichekdata='V~O';
							   break;
			   Case 'Skype' :
							   $uitype = 85;
							   $type = "VARCHAR(255) default '' "; //adodb type
							   $uichekdata='V~O';
							   break;
			   Case 'Integer' :
							   /** @var numeric-string $fieldLength 画面で入力した桁数 */
							   $fieldLength = $params['fieldLength'];
							   $uitype = 7;
							   if ($fieldLength > 10) {
									$type = "BIGINT(".$fieldLength.")"; //adodb type
							   } else {
									$type = "INTEGER(".$fieldLength.")"; //adodb type
							   }
							   $uichekdata='I~O';
							   break;
				Case 'Reference' :
							   $uitype = 10;
							   $type = "INT(19)"; //adodb type
							   $uichekdata='I~O';
							   break;
				Case 'Blank' :
							   $uitype = 999;
							   $type = "VARCHAR(0) default ''"; //adodb type
							   $uichekdata='V~O';
							   break;
		}
		return array(
			'uitype' => $uitype,
			'typeofdata' => $uichekdata,
			'dbType' => $type,
		);

	}

	/**
	 * @param string $fieldLabel
	 * @return bool
	 */
	public function checkFieldExists($fieldLabel) {
		$db = PearDatabase::getInstance();
		$tabId = array($this->getId());
		if($this->getName() == 'Calendar' || $this->getName() == 'Events') {
			//Check for fiel exists in both calendar and events module
			$tabId = array('9','16');
		}
		$query = 'SELECT 1 FROM vtiger_field WHERE tabid IN ('.  generateQuestionMarks($tabId).') AND fieldlabel=?';
		$result = $db->pquery($query, array($tabId,$fieldLabel));
		return ($db->num_rows($result) > 0 ) ? true : false;
	}

	/**
	 * @return array<string, string>
	 */
	public static function getSupportedModules() {
		if(empty(self::$supportedModules)) {
		   self::$supportedModules = self::getEntityModulesList();
		}
		return self::$supportedModules;
	}


	/**
	 * @param string $moduleName
	 * @return Settings_LayoutEditor_Module_Model
	 */
	public static function getInstanceByName($moduleName) {
		$moduleInstance = Vtiger_Module_Model::getInstance($moduleName);
		$objectProperties = get_object_vars($moduleInstance);
		$selfInstance = new self();
		foreach($objectProperties as $properName=>$propertyValue){
			$selfInstance->$properName = $propertyValue;
		}
		return $selfInstance;
	}

	/**
	 * Function to get Entity module names list
	 * @return array<string, string> List of Entity modules（モジュール名 => 表示名）
	 */
	public static function getEntityModulesList() {
		$db = PearDatabase::getInstance();
		self::preModuleInitialize2();

		$presence = array(0, 2);
		$restrictedModules = array('Webmails', 'SMSNotifier', 'Emails', 'Integration', 'Dashboard', 'ModComments', 'vtmessages', 'vttwitter');

		$query = 'SELECT name FROM vtiger_tab WHERE
						presence IN ('. generateQuestionMarks($presence) .')
						AND isentitytype = ?
						AND name NOT IN ('. generateQuestionMarks($restrictedModules) .')';
		$result = $db->pquery($query, array($presence, 1, $restrictedModules));
		$numOfRows = $db->num_rows($result);

		$modulesList = array();
		for($i=0; $i<$numOfRows; $i++) {
			$moduleName = (string) $db->query_result($result, $i, 'name');
			$modulesList[$moduleName] = vtranslate($moduleName, $moduleName);
		}
		// Usersの追加
		$modulesList["Users"] = vtranslate("Users", "Users");	
		return $modulesList;
	}

	/**
	 * Function to check field is editable or not
	 * @return bool true/false
	 */
	public function isSortableAllowed() {
		return true;
	}

	/**
	 * Function to check blocks are sortable for the module
	 * @param string $blockName
	 * @return bool true/false
	 */
	public function isBlockSortableAllowed($blockName) {
		$moduleName = $this->getName();
		if (in_array($moduleName, array('Calendar', 'Events'))) {
			return false;
		}

		if (($blockName === 'LBL_INVITE_USER_BLOCK')
				|| (in_array($moduleName, getInventoryModules()) && $blockName === 'LBL_ITEM_DETAILS')) {
			return false;
		}
		return true;
	}

	/**
	 * Function to check fields are sortable for the block
	 * @param string $blockName
	 * @return bool true/false
	 */
	public function isFieldsSortableAllowed($blockName) {
		$moduleName = $this->getName();
		$blocksEliminatedArray = array('HelpDesk' => array('LBL_TICKET_RESOLUTION', 'LBL_COMMENTS'),
										'Faq' => array('LBL_COMMENT_INFORMATION'),
										'Calendar' => array('LBL_TASK_INFORMATION', 'LBL_DESCRIPTION_INFORMATION'),
										'Invoice' => array('LBL_ITEM_DETAILS'),
										'Quotes' => array('LBL_ITEM_DETAILS'),
										'SalesOrder' => array('LBL_ITEM_DETAILS'),
										'PurchaseOrder' => array('LBL_ITEM_DETAILS'),
										'Events' => array('LBL_EVENT_INFORMATION', 'LBL_REMINDER_INFORMATION', 'LBL_RECURRENCE_INFORMATION', 'LBL_RELATED_TO', 'LBL_DESCRIPTION_INFORMATION', 'LBL_INVITE_USER_BLOCK'));
		if (in_array($moduleName, array_merge(getInventoryModules(), array('Calendar', 'Events', 'HelpDesk', 'Faq')))) {
			if(!empty($blocksEliminatedArray[$moduleName])) {
				if(in_array($blockName, $blocksEliminatedArray[$moduleName])) {
					return false;
				}
			} else {
				return false;
			}
		}
		return true;
	}

	/**
	 * @return list<Vtiger_Relation_Model>
	 */
	public function getRelations() {
		if($this->relations === null) {
			$this->relations = Vtiger_Relation_Model::getAllRelations($this, false);
		}

		// Contacts relation-tab is turned into custom block on DetailView.
		if ($this->getName() == 'Calendar') {
			$contactsIndex = false;
			foreach ($this->relations as $index => $model) {
				if ($model->getRelationModuleName() == 'Contacts') {
					$contactsIndex = $index;
					break;
				}
			}
			if ($contactsIndex !== false) {
				array_splice($this->relations, $contactsIndex, 1);
			}
		}

		return $this->relations;
	}

	/**
	 * @param Vtiger_Field_Model $fieldModel
	 * @return string
	 */
	public function getRelationTypeFromRelationField($fieldModel) {
		$db = PearDatabase::getInstance();
		$result = $db->pquery('SELECT 1 FROM vtiger_relatedlists WHERE relationfieldid=?',array($fieldModel->getId()));
		return ($db->num_rows($result) > 0) ? self::MANY_TO_ONE : self::ONE_TO_ONE;
	}

	/**
	 * @param int|string $rule vtiger_tab.allowduplicates に入れる値
	 * @param list<int|string> $fieldIdsList 重複チェックに使う項目 ID
	 * @param int|string|null $syncActionId
	 * @return bool
	 */
	public function updateDuplicateHandling($rule, $fieldIdsList = array(), $syncActionId = 1) {
		$db = PearDatabase::getInstance();
		$tabId = $this->getId();

		if (!$fieldIdsList) {
			$fieldIdsList = array(0);
		}

		//Fields Info
		if (php7_count($fieldIdsList) < 4) {//Maximum 3 fields are allowed
			$query = 'UPDATE vtiger_field SET isunique = CASE WHEN fieldid IN ('.  generateQuestionMarks($fieldIdsList).') THEN 1 ELSE 0 END WHERE tabid=?';
			$params = array_merge($fieldIdsList, array($tabId));
			$db->pquery($query, $params);
		}

		if (!$syncActionId) {
			$syncActionId = 1;
		}

		//Rule
		$db->pquery('UPDATE vtiger_tab SET allowduplicates=?, sync_action_for_duplicates=? WHERE tabid=?', array($rule, $syncActionId, $tabId));
		Vtiger_Cache::flushModuleCache($this->getName());
		return true;
	}

}
