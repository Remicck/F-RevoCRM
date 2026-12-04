<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
require_once("include/Zend/Json.php");

class VTJsonCondition {

	function __construct() {

	}

	/**
	 * @param string $condition 条件の JSON 文字列（com_vtiger_workflows.test）
	 * @param VTEntityCache $entityCache
	 * @param string $id Webservice ID
	 * @return bool|int 条件が 1 つだけのときは checkCondition() の結果（preg_match() の int のこともある）をそのまま返す
	 */
	function evaluate($condition, $entityCache, $id) {
		/** @var list<array{fieldname: string, operation: string, value: string, valuetype: string, joincondition: string, groupid: int|string, groupjoin?: string, isEvaluated?: bool}>|null $expr */
		$expr = Zend_Json::decode($condition);
		$finalResult = TRUE;
		if (is_array($expr)) {
			$entityData = $entityCache->forId($id);
			// レコードを取得できなかったときは null。値を読むだけなので空の配列と同じに扱う
			$data = $entityData->getData() ?? array();

			/** @var array<int|string, array{logicaloperator: string, result?: bool|int}> $groupResults */
			$groupResults = array();
			/** @var array<int|string, array<int, array{result?: bool|int, logicaloperator?: string}>> $expressionResults 条件ごとの結果と、前の条件との結合（and / or） */
			$expressionResults = array();
			$i = 0;
			foreach ($expr as $cond) {
				$conditionGroup = $cond['groupid'];
				if (empty($conditionGroup)) {
					$conditionGroup = 0;
				}
				preg_match('/(\w+) : \((\w+)\) (\w+)/', $cond['fieldname'], $matches);
				if (count($matches) == 0) {
					if ($cond['fieldname'] == '_VT_add_comment' && !empty($cond['isEvaluated'])) {
						$expressionResults[$conditionGroup][$i]['result'] = $cond['isEvaluated'];
					} else {
						$expressionResults[$conditionGroup][$i]['result'] = $this->checkCondition($entityData, $cond);
					}
				} else {
					list($full, $referenceField, $referenceModule, $fieldname) = $matches;
					/** @var string|null $referenceFieldId 参照項目の値（Webservice ID） */
					$referenceFieldId = $data[$referenceField];
					if (in_array($entityData->getModuleName(), getInventoryModules())) {
						if(in_array($referenceModule, array('Products','Services'))) {
							$referenceFieldId = array();
							/** @var list<array<string, string|null>> $lineItems 在庫系の明細行（vtws_retrieve() の LineItems） */
							$lineItems = $data['LineItems'];
							foreach ($lineItems as $key=>$value) {
								$referenceFieldId[] = $value[$referenceField];
							}
						}
					}
					if ($referenceFieldId != 0) {
						if(is_array($referenceFieldId)) {
							$checkResult = false;
							foreach ($referenceFieldId as $key=>$value) {
								if ($value === null) {
									// 明細行に値が無いときは、以前も取得に失敗したレコードとして読み飛ばされていた
									continue;
								}
								$entity = $entityCache->forId($value);
								if ($entity->getModuleName() == $referenceModule) {
									$cond['fieldname'] = $fieldname;
									$returnValue = $this->checkCondition($entity, $cond, $entityData);
									if($returnValue) {
										$checkResult = $returnValue;
									}
								}
							}
							$expressionResults[$conditionGroup][$i]['result'] = $checkResult;
						} else {
							$entity = $entityCache->forId($referenceFieldId);
							if ($entity->getModuleName() == $referenceModule) {
								$cond['fieldname'] = $fieldname;
								$expressionResults[$conditionGroup][$i]['result'] = $this->checkCondition($entity, $cond, $entityData);
							} else {
								$expressionResults[$conditionGroup][$i]['result'] = FALSE;
							}
						}
					} elseif($referenceFieldId == '' && $cond['operation'] == 'is empty'){
						$expressionResults[$conditionGroup][$i]['result'] = TRUE;
					} else {
						$expressionResults[$conditionGroup][$i]['result'] = FALSE;
					}
				}
				$expressionResults[$conditionGroup][$i + 1]['logicaloperator'] = (!empty($cond['joincondition'])) ? $cond['joincondition'] : 'and';
				$groupResults[$conditionGroup]['logicaloperator'] = (!empty($cond['groupjoin'])) ? $cond['groupjoin'] : 'and';
				$i++;
			}

			foreach ($expressionResults as $groupId => $groupExprResultSet) {
				$groupResult = TRUE;
				foreach ($groupExprResultSet as $exprResult) {
					$result = $exprResult['result'] ?? null;
					$logicalOperator = $exprResult['logicaloperator'] ?? null;
					if (isset($result)) { // Condition to skip last condition
						if (!empty($logicalOperator)) {
							switch ($logicalOperator) {
								case 'and' : $groupResult = ($groupResult && $result);
									break;
								case 'or' : $groupResult = ($groupResult || $result);
									break;
							}
						} else { // Case for the first condition
							$groupResult = $result;
						}
					}
				}
				$groupResults[$groupId]['result'] = $groupResult;
			}

			foreach ($groupResults as $groupId => $groupResult) {
				$result = $groupResult['result'] ?? null;
				$logicalOperator = $groupResult['logicaloperator'] ?? null;
				if (isset($result)) { // Condition to skip last condition
					if (!empty($logicalOperator)) {
						switch ($logicalOperator) {
							case 'and' : $finalResult = ($finalResult && $result);
								break;
							case 'or' : $finalResult = ($finalResult || $result);
								break;
						}
					} else { // Case for the first condition
						$finalResult = $result;
					}
				}
			}
		}
		return $finalResult;
	}

	/**
	 * @param string $str
	 * @param string $subStr
	 * @return bool
	 */
	function startsWith($str, $subStr) {
		$sl = strlen($str);
		$ssl = strlen($subStr);
		if ($sl >= $ssl) {
			return substr_compare($str, $subStr, 0, $ssl) == 0;
		} else {
			return FALSE;
		}
	}

	/**
	 * @param string $str
	 * @param string $subStr
	 * @return bool
	 */
	function endsWith($str, $subStr) {
		$sl = strlen($str);
		$ssl = strlen($subStr);
		if ($sl >= $ssl) {
			return substr_compare($str, $subStr, $sl - $ssl, $ssl) == 0;
		} else {
			return FALSE;
		}
	}

	/**
	 * @param string $value ' |##| ' またはカンマ区切りの値
	 * @return list<string>
	 */
	function getPicklistArray($value){
		if ($value && strpos($value, ' |##| ') !== false){
			$value = explode(' |##| ', $value);
		} else {
			$value = explode(',', $value);
		}
		return $value;
	}

	/**
	 * @param VTWorkflowEntity $entityData
	 * @param array{fieldname: string, operation: string, value: string, valuetype: string, joincondition: string, groupid: int|string, groupjoin?: string, isEvaluated?: bool} $cond
	 * @param VTWorkflowEntity|null $referredEntityData 参照先の項目で比べるときの元のレコード
	 * @return bool|int
	 */
	function checkCondition($entityData, $cond, $referredEntityData=null) {
		// レコードを取得できなかったときは null。値を読むだけなので空の配列と同じに扱う
		$data = $entityData->getData() ?? array();

		$condition = $cond['operation'];
		if(empty($condition)) return false;
		// 日時の項目のときだけ値を入れる（それ以外の項目では未定義のまま null として比べていた）
		$rawFieldValue = null;

		if($cond['fieldname'] == 'date_start' || $cond['fieldname'] == 'due_date') {
			$fieldName = $cond['fieldname'];
			$dateTimePair = array('date_start' => 'time_start', 'due_date' => 'time_end');
			if(array_key_exists($dateTimePair[$fieldName], $data)) {
				/** @var string|null $datePart */
				$datePart = $data[$fieldName];
				/** @var string|null $timePart */
				$timePart = $data[$dateTimePair[$fieldName]];
				$fieldValue = $datePart." ".$timePart;
			} else {
				$fieldValue = $data[$fieldName];
			}
			$rawFieldValue = $fieldValue;
		} else {
			$fieldValue = $data[$cond['fieldname']];
		}
		/** @var string|int|float|null $fieldValue 項目の値（vtws_retrieve() の値は DB の文字列。ワークフローの項目更新で数値が入ることもある。値が無いときは null） */
		$value = trim(html_entity_decode($cond['value']));
		$expressionType = $cond['valuetype'];

		if ($expressionType == 'fieldname') {
			if ($referredEntityData != null) {
				$referredData = $referredEntityData->getData() ?? array();
			} else {
				$referredData = $data;
			}
			/** @var string|int|float|null $value 比べる相手の項目の値 */
			$value = $referredData[$value];
		} elseif ($expressionType == 'expression') {
			require_once 'modules/com_vtiger_workflow/expression_engine/include.inc';
			try{
				$parser = new VTExpressionParser(new VTExpressionSpaceFilter(new VTExpressionTokenizer($value)));
				$expression = $parser->expression();
				$exprEvaluater = new VTFieldExpressionEvaluater($expression);
				if ($referredEntityData != null) {
					/** @var string|int|float|bool|null $value 式の結果（項目の値・定数・関数の結果） */
					$value = $exprEvaluater->evaluate($referredEntityData);
				} else {
					/** @var string|int|float|bool|null $value 式の結果（項目の値・定数・関数の結果） */
					$value = $exprEvaluater->evaluate($entityData);
				}
			}catch(Exception $e) {
				echo $e->getMessage();
				throw $e;
			}
		}

		global $current_user;
		$handler = vtws_getModuleHandlerFromName($entityData->getModuleName(), $current_user);
		$moduleFields = $handler->getMeta()->getModuleFields();
		$fieldInstance = $moduleFields[$cond['fieldname']] ?? null;

		if($fieldInstance && $fieldInstance->getFieldDataType() == 'datetime') {
			//Convert the DB Date Time Format to User Date Time Format
			$rawFieldValue = $fieldValue;
			$date = new DateTimeField($fieldValue);
			$fieldValue = $date->getDisplayDateTimeValue();
			$valueArray = explode(' ', (string) $value);
			if(php7_count($valueArray) == 1) {
				$fieldValueArray = explode(' ', $fieldValue);
				$fieldValue = getValidDBInsertDateValue($fieldValueArray[0]);
			}
		}
		//strtotime condition is added for days before, days after where we give integer values, so strtotime will return 0 for such cases.
		if($fieldInstance && $fieldInstance->getFieldDataType() == 'date' && $condition != 'between' && strtotime((string) $value)) {
			//Convert User Date Format filter value to DB date format
			$value = getValidDBInsertDateValue((string) $value);
		}

		if($fieldInstance && $fieldInstance->getFieldDataType() == 'time') {
			if($value){
				$value = $value.':00';	// time fields will not have seconds appended to it, so we are adding 
			}
		}

		// 担当者の条件で比べる ID の一覧（担当者とグループの両方の Webservice ID）。以前は $value に配列を入れていた
		$ownerIdList = null;
		if ($fieldInstance && ($fieldInstance->getFieldDataType() == 'owner' || $fieldInstance->getFieldDataType() == 'ownergroup')) {
			if($condition == 'is' || $condition == 'is not') { 
				//To avoid again checking whether it is user or not 
				$idList = array();
				// ID は文字列につなげて使われる
				$idList[] = vtws_getWebserviceEntityId('Users',(string) $value); 
				$idList[] = vtws_getWebserviceEntityId('Groups',(string) $value);
				$ownerIdList = $idList;
				$condition = ($condition == 'is') ? 'contains' : 'does not contain';
			}
		}
		if($fieldInstance && $fieldInstance->getFieldName() == 'folderid') {
			$value = vtws_getWebserviceEntityId('DocumentFolders', (string) $value);
		}

		if(is_numeric($fieldValue) && is_numeric($value)){
			$fieldValue = round((float) $fieldValue, 8);
			$value = round((float) $value,8);
		}

		switch ($condition) {
			case "equal to":
				return $fieldValue == $value;
			case "less than":
				return $fieldValue < $value;
			case "greater than":
				return $fieldValue > $value;
			case "does not equal":
				return $fieldValue != $value;
			case "less than or equal to":
				return $fieldValue <= $value;
			case "greater than or equal to":
				return $fieldValue >= $value;
			case "is":
				if (preg_match('/([^:]+):boolean$/', (string) $value, $match)) {
					$value = $match[1];
					if ($value == 'true') {
						return $fieldValue === 'on' || $fieldValue === 1 || $fieldValue === '1';
					} else {
						return $fieldValue === 'off' || $fieldValue === 0 || $fieldValue === '0' || $fieldValue === '';
					}
				} else if($fieldInstance && $fieldInstance->getFieldDataType() == 'multipicklist'){
					$fieldValue = $this->getPicklistArray((string) $fieldValue);
					$value = $this->getPicklistArray((string) $value);
					return empty(array_diff($fieldValue, $value)) && empty(array_diff($value, $fieldValue));
				} else {
					if($fieldInstance && $fieldInstance->getFieldDataType() == 'datetime') {
						$value = getValidDBInsertDateValue((string) $value);
					} 
					return $fieldValue == $value;
				}
			case "is not":
				if (preg_match('/([^:]+):boolean$/', (string) $value, $match)) {
					$value = $match[1];
					if ($value == 'true') {
						return $fieldValue === 'off' || $fieldValue === 0 || $fieldValue === '0' || $fieldValue === '';
					} else {
						return $fieldValue === 'on' || $fieldValue === 1 || $fieldValue === '1';
					}
				} else if($fieldInstance && $fieldInstance->getFieldDataType() == 'multipicklist'){
					$fieldValue = $this->getPicklistArray((string) $fieldValue);
					$value = $this->getPicklistArray((string) $value);
					return !empty(array_diff($fieldValue, $value)) || !empty(array_diff($value, $fieldValue));
				} else {
					if($fieldInstance && $fieldInstance->getFieldDataType() == 'datetime') {
						$value = getValidDBInsertDateValue((string) $value);
					}
					return $fieldValue != $value;
				}
			case "contains":
				if($fieldInstance && $fieldInstance->getFieldDataType() == 'multipicklist'){
					if(empty($fieldValue) && empty($value)) {
						return true;
					} else if(!empty($fieldValue)) {
						$fieldValue = $this->getPicklistArray((string) $fieldValue);
						// getPicklistArray() は必ず配列を返す
						$valueExplodedArr = $this->getPicklistArray((string) $value);
						$matchcount = 0;
						foreach($valueExplodedArr as $val){
							foreach ($fieldValue as $arrayValue) {
								if($val == $arrayValue){
									$matchcount++;
									break;
								}
							}
						}
						if($matchcount == php7_count($valueExplodedArr)){
							return true;
						}else{
							return false;
						}
					}
					return false;
				}
				if($ownerIdList !== null){ 
					return in_array($fieldValue, $ownerIdList); 
				}
				if(empty($fieldValue) && empty($value)) {
					return true;
				}
				return strpos((string) $fieldValue, (string) $value) !== FALSE;
			case "does not contain":
				if($fieldInstance && $fieldInstance->getFieldDataType() == 'multipicklist'){
					if(empty($fieldValue) && empty($value)) {
						return false;
					} else if(!empty($fieldValue)) {
						$fieldValue = $this->getPicklistArray((string) $fieldValue);
						// getPicklistArray() は必ず配列を返す
						$valueExplodedArr = $this->getPicklistArray((string) $value);
						$matchcount = 0;
						foreach($valueExplodedArr as $val){
							foreach ($fieldValue as $arrayValue) {
								if($val == $arrayValue){
									$matchcount++;
									break;
								}
							}
						}
						if($matchcount == php7_count($valueExplodedArr)){
							return false;
						}else{
							return true;
						}
					}
					return true;
				}
				// 空のときは以前 unset() して未定義（null）として使っていた
				if(empty($value)) $value = null;
				if($ownerIdList !== null){ 
					return !in_array($fieldValue, $ownerIdList); 
				} 
				return strpos((string) $fieldValue, (string) $value) === FALSE;
			case "starts with":
				return $this->startsWith((string) $fieldValue, (string) $value);
			case "ends with":
				return $this->endsWith((string) $fieldValue, (string) $value);
			case "matches":
				return preg_match((string) $value, (string) $fieldValue);

			case "has changed" :
				$entityDelta = new VTEntityDelta();
				$idParts = vtws_getIdComponents($entityData->getId());
				$hasChanged = $entityDelta->hasChanged($entityData->getModuleName(), $idParts[1], $cond['fieldname']);
				if (empty($value)) {
					return $hasChanged;
				} else if($fieldInstance && $fieldInstance->getFieldDataType() == 'multipicklist'){
					return $hasChanged;
				} else {
					return $hasChanged && $fieldValue == $value;
				}
			case "is empty":
				if(empty($fieldValue)) {
					return true;
				}
				return false;
			case "is not empty":
				if(empty($fieldValue)) {
					return false;
				}
				return true;
			case "before":
				if(empty($fieldValue)) {
					return false;
				}
				$value = getValidDBInsertDateValue((string) $value);
				if($fieldValue < $value) {
					return true;
				}
				return false;
			case "after":
				if(empty($fieldValue)) {
					return false;
				}
				$value = getValidDBInsertDateValue((string) $value);
				if($fieldValue > $value) {
					return true;
				}
				return false;
			case "between":
				if(empty($fieldValue)) {
					return false;
				}
				$values = explode(',', (string) $value);
				$values = array_map('getValidDBInsertDateValue',$values);
				if($fieldValue > $values[0] && $fieldValue < $values[1]) {
					return true;
				}
				return false;
			case 'is today':
				$today = date('Y-m-d');
				if($cond['fieldname'] == 'birthday') {
					$fieldValue = date('m-d', (int) strtotime((string) $fieldValue));
					$today = date('m-d');
				} else {
					$fieldValue = date('Y-m-d', (int) strtotime((string) $fieldValue));
				}

				if($fieldValue == $today) {
					return true;
				}
				return false;
			case 'less than days ago':
				if(empty($fieldValue) || empty($value)) {
					return false;
				}
				$today = date('Y-m-d');
				$olderDate = date('Y-m-d', (int) strtotime('-'.$value.' days'));
				if($olderDate <= $fieldValue && $fieldValue <= $today) {
					return true;
				}
				return false;
			case 'more than days ago':
				if(empty($fieldValue) || empty($value)) {
					return false;
				}
				$olderDate = date('Y-m-d', (int) strtotime('-'.$value.' days'));
				if($fieldValue <= $olderDate) {
					return true;
				}
				return false;
			case 'in less than':
				if(empty($fieldValue) || empty($value)) {
					return false;
				}
				$today = date('Y-m-d');
				$futureDate = date('Y-m-d', (int) strtotime('+'.$value.' days'));
				if($today <= $fieldValue && $fieldValue <= $futureDate) {
					return true;
				}
				return false;
			case 'in more than':
				if(empty($fieldValue) || empty($value)) {
					return false;
				}
				$futureDate = date('Y-m-d', (int) strtotime('+'.$value.' days'));
				if($fieldValue >= $futureDate) {
					return true;
				}
				return false;
			case 'days ago':
				if(empty($fieldValue) || empty($value)) {
					return false;
				}
				$olderDate = date('Y-m-d', (int) strtotime('-'.$value.' days'));
				$fieldValue = date('Y-m-d', (int) strtotime((string) $fieldValue));
				if($fieldValue == $olderDate) {
					return true;
				}
				return false;
			case 'days later':
				if(empty($fieldValue) || empty($value)) {
					return false;
				}
				$futureDate = date('Y-m-d', (int) strtotime('+'.$value.' days'));
				$fieldValue = date('Y-m-d', (int) strtotime((string) $fieldValue));
				if($fieldValue == $futureDate) {
					return true;
				}
				return false;

			case 'less than hours before':
				if(empty($rawFieldValue) || empty($value)) {
					return false;
				}
				$currentTime = date('Y-m-d H:i:s');
				$olderDateTime = date('Y-m-d H:i:s', (int) strtotime('-'.$value.' hours'));
				if($olderDateTime <= $rawFieldValue && $rawFieldValue <= $currentTime) {
					return true;
				}
				return false;

			case 'less than hours later':
				if(empty($fieldValue) || empty($value)) {
					return false;
				}
				$currentTime = date('Y-m-d H:i:s');
				$futureDateTime = date('Y-m-d H:i:s', (int) strtotime('+'.$value.' hours'));
				if($currentTime <= $rawFieldValue && $rawFieldValue <= $futureDateTime) {
					return true;
				}
				return false;

			case 'more than hours before':
				if(empty($rawFieldValue) || empty($value)) {
					return false;
				}
				$olderDateTime = date('Y-m-d H:i:s', (int) strtotime('-'.$value.' hours'));
				if($rawFieldValue <= $olderDateTime) {
					return true;
				}
				return false;
			case 'more than hours later':
				if(empty($rawFieldValue) || empty($value)) {
					return false;
				}
				$futureDateTime = date('Y-m-d H:i:s', (int) strtotime('+'.$value.' hours'));

				if($rawFieldValue >= $futureDateTime) {
					return true;
				}
				return false;
			case 'has changed to' :
				$entityDelta = new VTEntityDelta();
				$idParts = vtws_getIdComponents($entityData->getId());
				return $entityDelta->hasChanged($entityData->getModuleName(), $idParts[1], $cond['fieldname'], $value);
			case 'has changed from' :
				$entityDelta = new VTEntityDelta();
				$idParts = vtws_getIdComponents($entityData->getId());
				return ($entityDelta->hasChanged($entityData->getModuleName(), $idParts[1], $cond['fieldname'])
					&& (decode_html((string) $value) == decode_html($entityDelta->getOldValue($entityData->getModuleName(), $idParts[1], $cond['fieldname']))));
			case 'is added':
				//This condition was used only for comments. It should not execute from not from workflows, So it was always "FALSE"
				return false;
			case 'is tomorrow' :
				$tomorrow = date('Y-m-d', (int) strtotime('+1 days'));
				$fieldValue = date('Y-m-d', (int) strtotime((string) $fieldValue));
				if($fieldValue == $tomorrow) {
					return true;
				}
				return false;
			case 'is yesterday' :
				$yesterday = date('Y-m-d', (int) strtotime('-1 days'));
				$fieldValue = date('Y-m-d', (int) strtotime((string) $fieldValue));
				if($fieldValue == $yesterday) {
					return true;
				}
				return false;
			case 'less than days later' :
				if(empty($fieldValue) || empty($value)) {
					return false;
				}
				$futureDate = date('Y-m-d', (int) strtotime('-'.$value.' days'));
				if($fieldValue <= $futureDate) {
					return true;
				}
				return false;
			case 'more than days later' :
				if(empty($fieldValue) || empty($value)) {
					return false;
				}
				$futureDate = date('Y-m-d', (int) strtotime('+'.$value.' days'));
				if($fieldValue >= $futureDate) {
					return true;
				}
				return false;

			default:
				//Unexpected condition
				throw new Exception("Found an unexpected condition: " . $condition);
		}
	}

}

?>
