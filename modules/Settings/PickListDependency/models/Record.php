<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/
vimport('~~modules/PickList/DependentPickListUtils.php');

class Settings_PickListDependency_Record_Model extends Settings_Vtiger_Record_Model {

	/** @var list<array<string, mixed>>|false */
	private $mapping = false;
	/** @var array<int|string, string>|false */
	private $sourcePickListValues = false;
	/** @var array<int|string, string>|false */
	private $targetPickListValues = false;
	/** @var array<int|string, string>|false */
	private $nonMappedSourcePickListValues = false;

	/**
	 * Function to get the Id
	 * @return string
	 */
	public function getId() {
		return '';
	}

	/**
	 * @return string
	 */
	public function getName() {
		return '';
	}

	/**
	 * @return list<Vtiger_Link_Model>
	 */
	public function getRecordLinks() {
		$soureModule = $this->getStringValue('sourceModule');
		$sourceField = $this->getStringValue('sourcefield');
		$targetField = $this->getStringValue('targetfield');
		$editLink = array(
			'linkurl' => "javascript:Settings_PickListDependency_Js.triggerEdit(event, '$soureModule', '$sourceField', '$targetField')",
			'linklabel' => 'LBL_EDIT',
			'linkicon' => 'icon-pencil'
		);
		$editLinkInstance = Vtiger_Link_Model::getInstanceFromValues($editLink);

		$deleteLink = array(
			'linkurl' => "javascript:Settings_PickListDependency_Js.triggerDelete(event, '$soureModule','$sourceField', '$targetField')",
			'linklabel' => 'LBL_DELETE',
			'linkicon' => 'icon-trash'
		);
		$deleteLinkInstance = Vtiger_Link_Model::getInstanceFromValues($deleteLink);
		return array($editLinkInstance,$deleteLinkInstance);
	}

	/**
	 * sourceModule（モジュール名）・sourcefield / targetfield（項目名）など、文字列で持っている値。
	 * getInstanceWith() か、一覧（Settings_PickListDependency_ListView_Model）が vtiger_picklist_dependency の値を設定する。
	 *
	 * @param string $key
	 * @return string
	 */
	private function getStringValue($key) {
		/** @var string $value */
		$value = $this->get($key);
		return $value;
	}

	/**
	 * @return array<int|string, string|null> 項目名 => 項目ラベル
	 */
	public function getAllPickListFields() {
		$db = PearDatabase::getInstance();
		$tabId = getTabid($this->getStringValue('sourceModule'));

		$query="select vtiger_field.fieldlabel,vtiger_field.fieldname FROM vtiger_field" .
				" where displaytype=1 and vtiger_field.tabid=? and vtiger_field.uitype in ('15','16') " .
				" and vtiger_field.presence in ('0','2') and vtiger_field.block != 'NULL'";

		$result = $db->pquery($query, array($tabId));
		$noofrows = $db->num_rows($result);

		$fieldlist = array();
		if($noofrows > 0) {
			for($i=0; $i<$noofrows; ++$i) {
				$fieldlist[$db->query_result($result,$i,"fieldname")] = $db->query_result($result,$i,"fieldlabel");
			}
		}
		return $fieldlist;
	}

	/**
	 * @return list<array<string, mixed>>
	 */
	public function getPickListDependency() {
		if(empty($this->mapping)) {
			$dependency = Vtiger_DependencyPicklist::getPickListDependency($this->getStringValue('sourceModule'), $this->getStringValue('sourcefield'), $this->getStringValue('targetfield'));
			$this->mapping = $dependency['valuemapping'];
		}
		return $this->mapping;
	}

	/**
	 * @param string $fieldName
	 * @return array<int|string, string>
	 */
	private function getPickListValues($fieldName) {
		$sourceModule = $this->get('sourceModule');
		//Need to decode the picklist values twice which are saved from old ui

		if ($fieldName == 'group_id') {
			$userRecordModel = Users_Record_Model::getCurrentUserModel();
			$picklists = array_map('decode_html', $userRecordModel->getAccessibleGroups());
		} else if ($fieldName == 'assigned_user_id') {
			$userRecordModel = Users_Record_Model::getCurrentUserModel();
			$picklists = array_map('decode_html', $userRecordModel->getAccessibleUsers());
		} else {
			$picklists = array_map('decode_html', getAllPickListValues($fieldName));
		}

		$picklistValues = array();
		foreach($picklists as $key=>$value) {
			$picklistValues[$key] = vtranslate($value, $sourceModule);
		}
		return $picklistValues;
	}

	/**
	 * @return array<int|string, string>
	 */
	public function getSourcePickListValues() {
		if(empty($this->sourcePickListValues)) {
			$this->sourcePickListValues = $this->getPickListValues($this->getStringValue('sourcefield'));
		}
		return $this->sourcePickListValues;
	}

	/**
	 * @return array<int|string, string>
	 */
	public function getTargetPickListValues() {
		if(empty($this->targetPickListValues)) {
			$this->targetPickListValues = $this->getPickListValues($this->getStringValue('targetfield'));
		}
		return $this->targetPickListValues;
	}

	/**
	 * @return array<int|string, string>
	 */
	public function getNonMappedSourcePickListValues() {
		if(empty($this->nonMappedSourcePickListValues)) {
			$sourcePickListValues = $this->getSourcePickListValues();
			$dependencyMapping = $this->getPickListDependency();
			foreach($dependencyMapping as $mappingDetails) {
				/** @var string $sourceValue vtiger_picklist_dependency.sourcevalue */
				$sourceValue = $mappingDetails['sourcevalue'];
				unset($sourcePickListValues[$sourceValue]);
			}
			$this->nonMappedSourcePickListValues =  $sourcePickListValues;
		}
		return $this->nonMappedSourcePickListValues;
	}

	/**
	 * @param mixed $mapping valuemapping（画面から送られた対応表）
	 * @return bool
	 */
	public function save($mapping) {
		$dependencyMap = array();
		$dependencyMap['sourcefield'] = $this->get('sourcefield');
		$dependencyMap['targetfield'] = $this->get('targetfield');
		$dependencyMap['valuemapping'] = $mapping;
		Vtiger_DependencyPicklist::savePickListDependencies($this->getStringValue('sourceModule'), $dependencyMap);
		return true;
	}

	/**
	 * @return bool
	 */
	public function delete() {
		Vtiger_DependencyPicklist::deletePickListDependencies($this->getStringValue('sourceModule'), $this->getStringValue('sourcefield'), $this->getStringValue('targetfield'));
		return true;
	}

	/**
	 * @return void
	 */
	private function loadFieldLabels()  {
		$db = PearDatabase::getInstance();

		$tabId = getTabid($this->getStringValue('sourceModule'));
		$fieldNames = array($this->get('sourcefield'),$this->get('targetfield'));

		$query = 'SELECT fieldlabel,fieldname FROM vtiger_field WHERE fieldname IN ('.generateQuestionMarks($fieldNames).') AND tabid = ?';
		$params = array($fieldNames, $tabId);
		$result = $db->pquery($query, $params);
		$num_rows = $db->num_rows($result);
		for($i=0; $i<$num_rows; $i++) {
			/** @var array<string, string|null> $row $i < num_rows なので行は必ずある */
			$row = $db->query_result_rowdata($result,$i);
			$fieldName = $row['fieldname'];
			if($fieldName == $this->get('sourcefield')) {
				$this->set('sourcelabel', $row['fieldlabel']);
			}else{
				$this->set('targetlabel', $row['fieldlabel']);
			}
		}
	}

	/**
	 * @return string
	 */
	public function getSourceFieldLabel() {
		$sourceFieldLabel = $this->get('sourcelabel');
		if(empty($sourceFieldLabel)) {
			$this->loadFieldLabels();
		}
		return vtranslate($this->get('sourcelabel'), $this->get('sourceModule'));
	}

	/**
	 * @return string
	 */
	public function getTargetFieldLabel() {
		$targetFieldLabel = $this->get('targetlabel');
		if(empty($targetFieldLabel)) {
			$this->loadFieldLabels();
		}
		return vtranslate($this->get('targetlabel'), $this->get('sourceModule'));
	}

	/**
	 * @param string $module
	 * @param string $sourceField
	 * @param string $targetField
	 * @return Settings_PickListDependency_Record_Model
	 */
	public static function getInstanceWith($module, $sourceField, $targetField) {
		$self = new self();
		$self->set('sourceModule', $module)
			->set('sourcefield', $sourceField)
			->set('targetfield', $targetField);
		return $self;
	}

	/**
	 * @param string $key
	 * @return string
	 */
	public function getDisplayValue($key) {
		return vtranslate($this->get($key), $this->get('sourceModule'));
	}

}