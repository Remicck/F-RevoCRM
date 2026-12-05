<?php
/*+*******************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ******************************************************************************/

require_once 'includes/runtime/Cache.php';
require_once 'vtlib/Vtiger/Runtime.php';

/**
 * DbColumn: ADOConnection::MetaColumns() が返す列の情報（not_null などは ADODB_mysqli::MetaColumns() が動的に足す。stub 参照）
 * （バイナリの列には has_default・default_value が無く、既定値のある列にだけ default_value がある）
 * @phpstan-type DbColumn (ADOFieldObject&object{not_null: bool, primary_key: bool, auto_increment: bool, unsigned: bool, zerofill: bool, binary: true})|(ADOFieldObject&object{not_null: bool, primary_key: bool, auto_increment: bool, unsigned: bool, zerofill: bool, binary: false, has_default: true, default_value: string})|(ADOFieldObject&object{not_null: bool, primary_key: bool, auto_increment: bool, unsigned: bool, zerofill: bool, binary: false, has_default: false})
 */
class WebserviceField{
	/** @var int|string|null */
	private $fieldId;
	/** @var int|string|null */
	private $uitype;
	/** @var int|string|null */
	private $blockId;
	/** @var string|false|null getBlockName() の値（block が無いときは false） */
	private $blockName;
	/** @var bool */
	private $nullable;
	/** @var string|null vtiger_field.defaultvalue の列の値、または DB の列の既定値 */
	private $default;
	/** @var string */
	private $tableName;
	/** @var string */
	private $columnName;
	/** @var string */
	private $fieldName;
	/** @var string */
	private $fieldLabel;
	/** @var string */
	private $fieldType;
	/** @var int|string|null */
	private $displayType;
	/** @var bool */
	private $mandatory;
	/** @var bool */
	private $massEditable;
	/** @var int|string|null */
	private $tabid;
	/** @var int|string|null */
	private $presence;
	/**
	 *
	 * @var PearDatabase
	 */
	private $pearDB;
	/** @var string */
	private $typeOfData;
	/** @var string|null */
	private $fieldDataType;
	/** @var bool */
	private $dataFromMeta;
	/** @var array<string, array<string, DbColumn>> */
	private static $tableMeta = array();
	/** @var array<int|string, array<int|string, string|null>|false> uitype => vtiger_ws_fieldtype の行（無いときは false） */
	private static $fieldTypeMapping = array();
	/** @var list<string>|null */
	private $referenceList;
	/** @var bool */
	private $defaultValuePresent;
	/** @var bool */
	private $explicitDefaultValue;

	/** @var int */
	private $genericUIType = 10;

	/** @var int|string */
	private $readOnly = 0;
	/** @var bool|int */
	private $isunique = 0;

	// 次のプロパティは、参照先モジュールの項目を一覧で扱うときに EnhancedQueryGenerator が設定する
	/** @var string|null 項目のモジュール名（参照元の項目では参照先のモジュール名） */
	public $moduleName;
	/** @var WebserviceField|null 参照先モジュールの項目のときの、参照元の項目 */
	public $parentReferenceField;
	/** @var string|null 参照先モジュールの項目のときの名前（"(参照元の項目 ; (モジュール) 項目)"） */
	public $referenceFieldName;
	/** @var string|null 参照先モジュールの項目のときのラベル（"参照元のラベル-項目のラベル"） */
	public $referenceFieldLabel;
	/** @var bool|null 参照先モジュールの名前の項目のときは true */
	public $isNameField;

	/**
	 * @param PearDatabase $adb
	 * @param array<int|string, mixed> $row vtiger_field の行（DB から読んだときは列番号のキーも含む）
	 */
	private function __construct($adb,$row){
		/** @var int|string|null $uitype */
		$uitype = $row['uitype'];
		$this->uitype = $uitype;
		/** @var int|string|null $blockId */
		$blockId = $row['block'];
		$this->blockId = $blockId;
		$this->blockName = null;
		/** @var string $tableName */
		$tableName = $row['tablename'];
		$this->tableName = $tableName;
		/** @var string $columnName */
		$columnName = $row['columnname'];
		$this->columnName = $columnName;
		/** @var string $fieldName */
		$fieldName = $row['fieldname'];
		$this->fieldName = $fieldName;
		/** @var string $fieldLabel */
		$fieldLabel = $row['fieldlabel'];
		$this->fieldLabel = $fieldLabel;
		/** @var int|string|null $displayType */
		$displayType = $row['displaytype'];
		$this->displayType = $displayType;
		$this->massEditable = ($row['masseditable'] === '1')? true: false;
		/** @var int|string|null $presence */
		$presence = $row['presence'];
		$this->presence = $presence;
		$this->isunique = ($row['isunique']) ? true : false;
		/** @var string $typeOfData */
		$typeOfData = $row['typeofdata'];
		$this->typeOfData = $typeOfData;
		$typeOfData = explode("~",$typeOfData);
		$this->mandatory = ($typeOfData[1] == 'M')? true: false;
		if($this->uitype == 4){
			$this->mandatory = false;
		}
		$this->fieldType = $typeOfData[0];
		/** @var int|string|null $tabid */
		$tabid = $row['tabid'];
		$this->tabid = $tabid;
		/** @var int|string|null $fieldId */
		$fieldId = $row['fieldid'];
		$this->fieldId = $fieldId;
		$this->pearDB = $adb;
		$this->fieldDataType = null;
		$this->dataFromMeta = false;
		$this->defaultValuePresent = false;
		$this->referenceList = null;
		$this->explicitDefaultValue = false;

		/** @var int|string $readOnly */
		$readOnly = (isset($row['readonly']))? $row['readonly'] : 0;
		$this->readOnly = $readOnly;

		if(array_key_exists('defaultvalue', $row)) {
			/** @var string|null $defaultValue vtiger_field.defaultvalue の列の値 */
			$defaultValue = $row['defaultvalue'];
			$this->setDefault($defaultValue);
		}
	}

	/**
	 * @param int $rowNumber
	 * @param PearDatabase $adb
	 * @param ADORecordSet|ADORecordSet_empty|false $result PearDatabase::pquery() の結果
	 * @return WebserviceField
	 */
	public static function fromQueryResult($adb,$result,$rowNumber){
		$row = $adb->query_result_rowdata($result,$rowNumber);
		if ($row === false) {
			// 呼び出し元は件数の範囲内の行だけを読むため、ここには来ない
			throw new WebServiceException(WebServiceErrorCode::$DATABASEQUERYERROR, 'Failed to read the field row');
		}
		 return new WebserviceField($adb,$row);
	}

	/**
	 * @param PearDatabase $adb
	 * @param array<string, mixed> $row
	 * @return WebserviceField
	 */
	public static function fromArray($adb,$row){
		return new WebserviceField($adb,$row);
	}

	/**
	 * @return string
	 */
	public function getTableName(){
		return $this->tableName;
	}

	/**
	 * @return string
	 */
	public function getFieldName(){
		return $this->fieldName;
	}

	/**
	 * @return string
	 */
	public function getFieldLabelKey(){
		return $this->fieldLabel;
	}

	/**
	 * @return string
	 */
	public function getFieldType(){
		return $this->fieldType;
	}

	/**
	 * @return bool
	 */
	public function isMandatory(){
		return $this->mandatory;
	}

	/**
	 * @return string
	 */
	public function getTypeOfData(){
		return $this->typeOfData;
	}

	/**
	 * @return int|string|null
	 */
	public function getDisplayType(){
		return $this->displayType;
	}

	/**
	 * @return bool|int
	 */
	public function isUnique(){
		return $this->isunique;
	}

	/**
	 * @return bool
	 */
	public function getMassEditable(){
		return $this->massEditable;
	}

	/**
	 * @return int|string|null
	 */
	public function getFieldId(){
		return $this->fieldId;
	}

	/**
	 * @return string|null
	 */
	public function getDefault(){
		if($this->dataFromMeta !== true && $this->explicitDefaultValue !== true){
			$this->fillColumnMeta();
		}
		return $this->default;
	}

	/**
	 * @return string
	 */
	public function getColumnName(){
		return $this->columnName;
	}

	/**
	 * @return int|string|null
	 */
	public function getBlockId(){
		return $this->blockId;
	}

	/**
	 * @return string|false|null
	 */
	public function getBlockName(){
		if(empty($this->blockName)) {
			$this->blockName = getBlockName($this->blockId);
		}
		return $this->blockName;
	}

	/**
	 * @return int|string|null
	 */
	public function getTabId(){
		return $this->tabid;
	}

	/**
	 * @return bool
	 */
	public function isNullable(){
		if($this->dataFromMeta !== true){
			$this->fillColumnMeta();
		}
		return $this->nullable;
	}

	/**
	 * @return bool
	 */
	public function hasDefault(){
		if($this->dataFromMeta !== true && $this->explicitDefaultValue !== true){
			$this->fillColumnMeta();
		}
		return $this->defaultValuePresent;
	}

	/**
	 * @return int|string|null
	 */
	public function getUIType(){
		return $this->uitype;
	}

	/**
	 * @return bool
	 */
	public function isReadOnly() {
		if($this->readOnly == 1) return true;
		return false;
	}

	/**
	 * @param bool $nullable
	 * @return void
	 */
	private function setNullable($nullable){
		$this->nullable = $nullable;
	}

	/**
	 * @param string|null $value
	 * @return void
	 */
	public function setDefault($value){
		$this->default = $value;
		$this->explicitDefaultValue = true;
		$this->defaultValuePresent = true;
	}

	/**
	 * @param string $dataType
	 * @return void
	 */
	public function setFieldDataType($dataType){
		$this->fieldDataType = $dataType;
	}

	/**
	 * @param list<string> $referenceList
	 * @return void
	 */
	public function setReferenceList($referenceList){
		$this->referenceList = $referenceList;
	}

	/**
	 * @return array<string, DbColumn>
	 */
	public function getTableFields(){
		$tableFields = null;
		if(isset(WebserviceField::$tableMeta[$this->getTableName()])){
			$tableFields = WebserviceField::$tableMeta[$this->getTableName()];
		}else{
			$database = $this->pearDB->database;
			if (!($database instanceof ADOConnection)) {
				// 接続が無いときは、メソッドを呼んだときと同じく Error にする
				throw new Error('Call to a member function MetaColumns() on '.($database === null ? 'null' : 'bool'));
			}
			$dbMetaColumns = $database->MetaColumns($this->getTableName());
			if ($dbMetaColumns === false) {
				// 列の情報が取れないときは列なし（false を foreach したときと同じく何も入らない）
				$dbMetaColumns = array();
			}
			$tableFields = array();
			foreach ($dbMetaColumns as $key => $dbField) {
				$tableFields[$dbField->name] = $dbField;
			}
			WebserviceField::$tableMeta[$this->getTableName()] = $tableFields;
		}
		return $tableFields;
	}
	/**
	 * @return void
	 */
	public function fillColumnMeta(){
		$tableFields = $this->getTableFields();
		foreach ($tableFields as $fieldName => $dbField) {
			if(strcmp($fieldName,$this->getColumnName())===0){
				$this->setNullable(!$dbField->not_null);
				// バイナリの列には has_default が無い（未定義のときは null と同じく既定値なしとして扱う）。
				// has_default が true の列には default_value が必ずある
				if(isset($dbField->has_default) && $dbField->has_default === true && !$this->explicitDefaultValue){
					$this->defaultValuePresent = $dbField->has_default;
					$this->setDefault($dbField->default_value ?? null);
				}
			}
		}
		$this->dataFromMeta = true;
	}

	/**
	 * @return string
	 */
	public function getFieldDataType(){
		if($this->fieldDataType === null){
			$fieldDataType = $this->getFieldTypeFromUIType();
			if($fieldDataType === null){
				$fieldDataType = $this->getFieldTypeFromTypeOfData();
			}
			if($fieldDataType == 'date' || $fieldDataType == 'datetime' || $fieldDataType == 'time') {
				$tableFieldDataType = $this->getFieldTypeFromTable();
				// 値は文字列か null のため、厳密な比較でも同じ結果
				if($tableFieldDataType === 'datetime'){
					$fieldDataType = $tableFieldDataType;
				}
			}
			$this->fieldDataType = $fieldDataType;
		}
		return $this->fieldDataType;
	}

	/**
	 * @param bool $hideDisabledModules
	 * @return list<string>
	 */
	public function getReferenceList($hideDisabledModules = true){
		static $referenceList = array();
		if($this->referenceList === null){
			if(isset($referenceList[$this->getFieldId()])){
				$this->referenceList = $referenceList[$this->getFieldId()];
				return $referenceList[$this->getFieldId()];
			}
			if(!isset(WebserviceField::$fieldTypeMapping[$this->getUIType()])){
				$this->getFieldTypeFromUIType();
			}
			$fieldTypeData = WebserviceField::$fieldTypeMapping[$this->getUIType()];
			$referenceTypes = array();
			if($this->getUIType() != $this->genericUIType){
				$sql = "select type from vtiger_ws_referencetype where fieldtypeid=?";
				// 行が無い（false）ときは、false の要素を読んだときと同じく null
				$params = array(is_array($fieldTypeData) ? $fieldTypeData['fieldtypeid'] : null);
			}else{
				$sql = 'SELECT relmodule AS type FROM vtiger_fieldmodulerel WHERE fieldid=? ORDER BY sequence ASC';
				$params = array($this->getFieldId());
			}
			$result = $this->pearDB->pquery($sql,$params);
			$numRows = $this->pearDB->num_rows($result);
			for($i=0;$i<$numRows;++$i){
				// type・relmodule は NOT NULL のため、文字列のまま
				array_push($referenceTypes,(string)$this->pearDB->query_result($result,$i,"type"));
			}
            if($hideDisabledModules) {
				global $current_user;
				$types = vtws_listtypes(null, $current_user);
				$accessibleTypes = $types['types'];
	            //If it is non admin user or the edit and view is there for profile then users module will be accessible
				if(!is_admin($current_user)&& !in_array("Users",$accessibleTypes)) {
					array_push($accessibleTypes, 'Users');
				}

				$referenceTypes = array_values(array_intersect($referenceTypes, $accessibleTypes));
            }
			$referenceList[$this->getFieldId()] = $referenceTypes;
			$this->referenceList = $referenceTypes;
			return $referenceTypes;
		}
		return $this->referenceList;
	}

	/**
	 * @return string|null
	 */
	private function getFieldTypeFromTable(){
		$tableFields = $this->getTableFields();
		foreach ($tableFields as $fieldName => $dbField) {
			if(strcmp($fieldName,$this->getColumnName())===0){
				return $dbField->type;
			}
		}
		//This should not be returned if entries in DB are correct.
		return null;
	}

	/**
	 * @return string
	 */
	private function getFieldTypeFromTypeOfData(){
		switch($this->fieldType){
			case 'T': return "time";
			case 'D':
			case 'DT': return "date";
			case 'E': return "email";
			case 'N':
			case 'NN': return "double";
			case 'P': return "password";
			case 'I': return "integer";
			case 'V':
			default: return "string";
		}
	}

	/**
	 * @return string|null
	 */
	private function getFieldTypeFromUIType(){

		// Cache all the information for futher re-use
		if(empty(self::$fieldTypeMapping)) {
			$result = $this->pearDB->pquery("select * from vtiger_ws_fieldtype", array());
			while($resultrow = $this->pearDB->fetch_array($result)) {
				self::$fieldTypeMapping[$resultrow['uitype']] = $resultrow;
			}
		}

		if(isset(WebserviceField::$fieldTypeMapping[$this->getUIType()])){
			if(WebserviceField::$fieldTypeMapping[$this->getUIType()] === false){
				return null;
			}
			$row = WebserviceField::$fieldTypeMapping[$this->getUIType()];
			/** @var string $fieldType vtiger_ws_fieldtype.fieldtype は NOT NULL */
			$fieldType = $row['fieldtype'];
			return $fieldType;
		} else {
			WebserviceField::$fieldTypeMapping[$this->getUIType()] = false;
			return null;
		}
	}

	/**
	 * @return list<array{label: mixed, value: mixed}>
	 */
	function getPicklistDetails(){
		$cache = Vtiger_Cache::getInstance();
        $fieldName = $this->getFieldName();
		if($cache->getPicklistDetails($this->getTabId(),$this->getFieldName())){
			return $cache->getPicklistDetails($this->getTabId(),$this->getFieldName());
		} else {
			//Inventory picklist values
			if ($this->getDisplayType() == 5 && $this->getFieldName() === 'region_id') {
				$picklistDetails = array();
				$allRegions = getAllRegions();
				foreach ($allRegions as $regionId => $regionDetails) {
					$picklistDetails[] = array('value' => $regionId, 'label' => $regionDetails['name']);
				}
			}elseif ($fieldName == 'defaultlandingpage') {
                $picklistDetails = array(); 
                $presence = array(0);
                $restrictedModules = array('Webmails', 'Emails', 'Integration', 'Dashboard','ModComments');
                $query = 'SELECT name, tablabel, tabid FROM vtiger_tab WHERE presence IN (' . generateQuestionMarks($presence) . ') AND isentitytype = ? AND name NOT IN (' . generateQuestionMarks($restrictedModules) . ')';

                $result = $this->pearDB->pquery($query, array($presence, '1', $restrictedModules));
                $numOfRows = $this->pearDB->num_rows($result);

                $picklistDetails[] = array('value' => 'Home', 'label' => vtranslate('Home', 'Home'));
                for ($i = 0; $i < $numOfRows; $i++) {
                    // vtiger_tab.name は NOT NULL のため、文字列のまま
                    $moduleName = (string)$this->pearDB->query_result($result, $i, 'name');

                    // check the module access permission, if user has permission then show it in default module list
                    if (vtlib_isModuleActive($moduleName)) {
                        $moduleLabel = $this->pearDB->query_result($result, $i, 'tablabel');
                        $picklistDetails[] = array('value' => $moduleName, 'label' => vtranslate($moduleLabel, $moduleName));
                    }
                }
            } else {
				$hardCodedPickListNames = array('hdntaxtype','email_flag');
				$hardCodedPickListValues = array('hdntaxtype'=> array(	array('label' => 'Individual',	'value' => 'individual'),
																		array('label' => 'Group',		'value' => 'group')),
												 'email_flag'=> array(	array('label' => 'SAVED',		'value' => 'SAVED'),
																		array('label' => 'SENT',		'value' => 'SENT'),
																		array('label' => 'MAILSCANNER',	'value' => 'MAILSCANNER')));

				if (in_array(strtolower($this->getFieldName()), $hardCodedPickListNames)) {
					return $hardCodedPickListValues[strtolower($this->getFieldName())];
				}
				$picklistDetails = $this->getPickListOptions();
			}
			$cache->setPicklistDetails($this->getTabId(),$this->getFieldName(),$picklistDetails);
			return $picklistDetails;
		}
	}

	/**
	 * @return list<array{label: mixed, value: mixed}>
	 */
	function getPickListOptions(){
		$fieldName = $this->getFieldName();
		$language = Vtiger_Language_Handler::getLanguage();

		$default_charset = VTWS_PreserveGlobal::getGlobal('default_charset');
		$options = array();
		$sql = "select * from vtiger_picklist where name=?";
		$result = $this->pearDB->pquery($sql,array($fieldName));
		$numRows = $this->pearDB->num_rows($result);

		$moduleName = getTabModuleName($this->getTabId());
		if ($moduleName == 'Events') $moduleName = 'Calendar';

		if($numRows == 0){
			$sql = "SELECT * FROM vtiger_$fieldName ORDER BY sortorderid";
			$result = $this->pearDB->pquery($sql,array());
			$numRows = $this->pearDB->num_rows($result);
			for($i=0;$i<$numRows;++$i){
				$elem = array();
				$picklistValue = $this->pearDB->query_result($result,$i,$fieldName);
				$picklistValue = decode_html($picklistValue);
				$elem["label"] = getTranslatedString($picklistValue, $moduleName, $language);
				$elem["value"] = $picklistValue;
				array_push($options,$elem);
			}
		}else{
			/** @var Users $user webservice の処理中は利用者が設定されている */
			$user = VTWS_PreserveGlobal::getGlobal('current_user');
			$details = getPickListValues($fieldName,$user->roleid);
			for($i=0;$i<sizeof($details);++$i){
				$elem = array();
				$picklistValue = decode_html($details[$i]);
				$elem["label"] = getTranslatedString($picklistValue, $moduleName, $language);
				$elem["value"] = $picklistValue;
				array_push($options,$elem);
			}
		}
		return $options;
	}

	/**
	 * @return int|string|null
	 */
	function getPresence() {
		return $this->presence;
	}

}

?>