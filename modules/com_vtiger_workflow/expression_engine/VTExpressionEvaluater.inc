<?php
/*+*******************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ******************************************************************************/
interface VTExpressionEnv{
	/**
	 * @param string $var
	 * @return mixed
	 */
	function get($var);
}

/**
 * bcadd() / bcsub() に渡す値を、bcmath が受け取るときと同じ変換で文字列にする。
 * 文字列にした値が空（null・false・''）や符号・小数点だけ（'-'・'.' など）なら bcmath と同じく 0 として扱い、
 * 数値でない文字列は bcmath と同じ ValueError で止める
 * （数値の形でも bcmath が受け付けない書き方（指数表記・前後の空白）は、そのまま渡して bcmath の ValueError にする）
 * @param string|int|float|bool|null $value
 * @param string $functionName 'bcadd' / 'bcsub'
 * @param int $argumentNumber 1 / 2
 * @return numeric-string
 */
function __vt_bcmath_operand($value, $functionName, $argumentNumber) {
	$string = (string) $value;
	if (preg_match('/^[+-]?\.?$/', $string)) {
		return '0';
	}
	if (!is_numeric($string)) {
		throw new ValueError(sprintf('%s(): Argument #%d ($num%d) is not well-formed', $functionName, $argumentNumber, $argumentNumber));
	}
	return $string;
}

/**
 * 掛け算・割り算・符号の反転・日数に使う値。値の無い項目（空文字）は 0 にする
 * （そのまま算術演算に使うと TypeError になる。null・false は PHP が 0 として計算する）。
 * それ以外の値は変えない。
 *
 * @param string|int|float|bool|null $value
 * @return string|int|float|bool|null
 */
function __vt_arithmetic_operand($value) {
	return $value === '' ? 0 : $value;
}

/**
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 * @return mixed
 */
function __vt_add($arr){
	if(sizeof($arr)==1){
		return $arr[0];
	}else{
		if(strlen(substr((string) strrchr((string) $arr[0], "."), 1))>strlen(substr((string) strrchr((string) $arr[1], "."), 1))){
			$maxDigit = strlen(substr((string) strrchr((string) $arr[0], "."), 1));
		} else {
			$maxDigit = strlen(substr((string) strrchr((string) $arr[1], "."), 1));
		}
		return bcadd(__vt_bcmath_operand($arr[0], 'bcadd', 1), __vt_bcmath_operand($arr[1], 'bcadd', 2), $maxDigit);
	}
}

/**
 * @return float|int|string
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_sub($arr){
	if(sizeof($arr)==1){
		return -__vt_arithmetic_operand($arr[0]);
	}else{
		if(strlen(substr((string) strrchr((string) $arr[0], "."), 1))>strlen(substr((string) strrchr((string) $arr[1], "."), 1))){
			$maxDigit = strlen(substr((string) strrchr((string) $arr[0], "."), 1));
		} else {
			$maxDigit = strlen(substr((string) strrchr((string) $arr[1], "."), 1));
		}
		return bcsub(__vt_bcmath_operand($arr[0], 'bcsub', 1), __vt_bcmath_operand($arr[1], 'bcsub', 2), $maxDigit);
	}
}

/**
 * @return float|int
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_mul($arr){
	return __vt_arithmetic_operand($arr[0]) * __vt_arithmetic_operand($arr[1]);
}

/**
 * @return float|int
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_div($arr){
	if($arr[1] == 0 || empty($arr[1]))
		return 0;
	return __vt_arithmetic_operand($arr[0]) / $arr[1];
}

/**
 * @return bool
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_equals($arr){
	return $arr[0] == $arr[1];
}

/**
 * @return bool
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_ltequals($arr) {
	return $arr[0] <= $arr[1];
}

/**
 * @return bool
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_gtequals($arr) {
	return $arr[0] >= $arr[1];
}

/**
 * @return bool
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_lt($arr) {
	return $arr[0] < $arr[1];
}

/**
 * @return bool
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_gt($arr) {
	return $arr[0] > $arr[1];
}

/**
 * @return string
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_concat($arr){
	return implode($arr);
}
/* Date difference between (input times) or (current time and input time)
 *
 * @param Array $a $a[0] - Input time1, $a[1] - Input time2
 * (if $a[1] is not available $a[0] = Current Time, $a[1] = Input time1)
 * @return int difference timestamp
 */

/**
 * @return int|string
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_time_diff($arr) {
	$storedTimeZone = date_default_timezone_get();
	/** @var string $defaultTimezone config.inc.php の $default_timezone */
	$defaultTimezone = vglobal('default_timezone');
	date_default_timezone_set($defaultTimezone);
	$time_operand1 = $time_operand2 = 0;
	$time1 = $time2 = null; // 引数が 1 個のときは未定義（null）のまま使っていた
	if(php7_count($arr) > 1) {
			$time_operand1 = $time1 = $arr[0];
			$time_operand2 = $time2 = $arr[1];

			$trimmedOperand1 = trim((string) $time_operand1);
			$trimmedOperand2 = trim((string) $time_operand2);
			list($date1,$time1) = explode(' ', $trimmedOperand1);
			list($date2,$time2) = explode(' ', $trimmedOperand2);
			if(strpos($date1,":")){
				$time1 = $date1;
				$date1 = '';
			}
			if(strpos($date2,":")){
			   $time2 = $date2;
			   $date2='';
			}
			if(empty($time1)) {
				$time_operand1 = $time_operand1." 00:00:00";
			} else {
				$time_operand1 = $userStartDateTime = DateTimeField::convertToUserTimeZone($time_operand1); // convert to user time 
				$time_operand1 = $time_operand1->format('Y-m-d H:i:s');
			}
			if(empty($time2)) {
				$time_operand2 = $time_operand2." 00:00:00";
			} else {
				$time_operand2 = $userStartDateTime = DateTimeField::convertToUserTimeZone($time_operand2); // convert to user time 
				$time_operand2 = $time_operand2->format('Y-m-d H:i:s');
			}
			} else {

		// Added as we need to compare with the values based on the user date format and timezone

		$time_operand1 = date('Y-m-d H:i:s'); // Current time
		$time_operand1 = $userStartDateTime = DateTimeField::convertToUserTimeZone($time_operand1); // convert to user time 
		$time_operand1 = $time_operand1->format('Y-m-d H:i:s');

		$time_operand2 = $arr[0];
		$trimmedOperand = trim((string) $time_operand2);
		list($date,$time) = explode(' ', $trimmedOperand);
		if(empty($time)) {
			$time_operand2 = $time_operand2." 00:00:00";
		} else {
			$time_operand2 = $userStartDateTime = DateTimeField::convertToUserTimeZone($time_operand2); // convert to user time 
			$time_operand2 = $time_operand2->format('Y-m-d H:i:s');
		}
	}

	$time_operand1 = getValidDBInsertDateTimeValue($time_operand1);
	$time_operand2 = getValidDBInsertDateTimeValue($time_operand2);

	//to give the difference if it is only time field
	if(empty($time_operand1) && empty($time_operand2)) {
		$pattern = "/([01]?[0-9]|2[0-3]):[0-5][0-9]/";
		if(preg_match($pattern, (string) $time1) && preg_match($pattern, (string) $time2)){
			$timeDiff = strtotime((string) $time1) - strtotime((string) $time2);
			return date('H:i:s', $timeDiff);
		}
	}
	date_default_timezone_set($storedTimeZone);
	return ((int) strtotime((string) $time_operand1) - (int) strtotime((string) $time_operand2));
}
/**
 * Calculate the time difference (input times) or (current time and input time) and
 * convert it into number of days.
 * $arr[0] - Input time1, $arr[1] - Input time2
 * (if $arr[1] is not available $arr[0] = Current Time, $arr[1] = Input time1)
 * @return float number of days（round() の結果）
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_time_diffdays($arr) {
	//Two Input timediffdays
	if(php7_count($arr)>1){
		$operand1 = explode(' ',trim((string) $arr[0]));
		$operand2 = explode(' ',trim((string) $arr[1]));
		//If both inputs are datetime 
		if($operand1[1] && $operand2[1]){
			$timediff  = __vt_time_diff($arr);
		}else{
			//If one of input is date then ignore time part
			$storedTimeZone = date_default_timezone_get();
			/** @var string $defaultTimezone config.inc.php の $default_timezone */
			$defaultTimezone = vglobal('default_timezone');
			date_default_timezone_set($defaultTimezone);
			$arr[0]=$operand1[1]?DateTimeField::convertToUserTimeZone($arr[0])->format('Y-m-d'):$operand1[0];  
			$arr[1]=$operand2[1]?DateTimeField::convertToUserTimeZone($arr[1])->format('Y-m-d'):$operand2[0]; 
			date_default_timezone_set($storedTimeZone);
			$timediff  = __vt_time_diff($arr);
		}
	//One input timediffdays
	}else{
		$operand1 = explode(' ',trim((string) $arr[0]));
		$operand2=$arr[0];
		if($operand1[1]){
			$arr[0]=date('Y-m-d H:i:s'); // Current DateTime- user timezone
			$arr[1]=$operand2;
			$timediff  = __vt_time_diff($arr);
		}else{
			$arr[0]=date('Y-m-d'); // Current date - user timezone
			$arr[1]=$operand1[0];
			$timediff  = __vt_time_diff($arr);
		}
	}
	$days_diff = round($timediff / (60 * 60 * 24));
	return $days_diff;
}

/**
 * @return string
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_add_days($arr) {

	$baseDate = null; // 引数が 1 個のときは未定義（null）のまま今日の日付にしていた
	if (php7_count($arr) > 1) {
		$baseDate = $arr[0];
		$noOfDays = __vt_arithmetic_operand($arr[1]);
	} else {
		$noOfDays = __vt_arithmetic_operand($arr[0]);
	}
	if($baseDate==null || empty($baseDate)) {
		$baseDate = date('Y-m-d'); // Current date
	}
	preg_match('/\d\d\d\d-\d\d-\d\d/', (string) $baseDate, $match);
	// 日付が無いときは以前も null（無いキー）を渡して false になっていた
	$baseDate = strtotime($match[0] ?? '');
//	$date = strftime('%Y-%m-%d', $baseDate + ($noOfDays * 24 * 60 * 60));
	$date = date('Y-m-d', $baseDate + ($noOfDays * 24 * 60 * 60));
	return $date;
}

/**
 * @return string
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_sub_days($arr) {

	$baseDate = null; // 引数が 1 個のときは未定義（null）のまま今日の日付にしていた
	if (php7_count($arr) > 1) {
		$baseDate = $arr[0];
		$noOfDays = __vt_arithmetic_operand($arr[1]);
	} else {
		$noOfDays = __vt_arithmetic_operand($arr[0]);
	}
	if($baseDate==null || empty($baseDate)) {
		$baseDate = date('Y-m-d'); // Current date
	}
	preg_match('/\d\d\d\d-\d\d-\d\d/', (string) $baseDate, $match);
	// 日付が無いときは以前も null（無いキー）を渡して false になっていた
	$baseDate = strtotime($match[0] ?? '');
//	$date = strftime('%Y-%m-%d', $baseDate - ($noOfDays * 24 * 60 * 60));
	$date = date('Y-m-d', $baseDate - ($noOfDays * 24 * 60 * 60));
	return $date;
}
/**
 * @return int
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_get_age($arr){
	$time_current = date('Y/m/d');
	$time_current_int = (int)date('Ymd', (int) strtotime($time_current)); 
	$time_users_int = (int)date('Ymd', (int) strtotime((string) $arr[0]));   
	$age = (int)(($time_current_int - $time_users_int) / 10000);
	return $age;
}

/**
 * @return string
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_get_date($arr) {
	$type = $arr[0];
	switch ($type) {
		case 'today': return date('Y-m-d');
		case 'tomorrow': return date('Y-m-d', (int) strtotime('+1 day'));
		case 'yesterday': return date('Y-m-d', (int) strtotime('-1 day'));
		default : return date('Y-m-d');
	}
}

/**
 * @return string
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_add_time($arr) {
	if(php7_count($arr) > 1) {
		$baseTime = $arr[0];
		$minutes = $arr[1];
	} else {
		$baseTime = date('H:i:s');
		$minutes = $arr[0];
	}
	// 基準の時刻を読めないときの false は、以前も 0 として渡していた
	$endTime = strtotime("+$minutes minutes", (int) strtotime((string) $baseTime));
	return date('H:i:s',(int) $endTime);
}

/**
 * @return string
 * @param array<int, string|int|float|bool|null> $arr 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_sub_time($arr) {
	if(php7_count($arr) > 1) {
		$baseTime = $arr[0];
		$minutes = $arr[1];
	} else {
		$baseTime = date('H:i:s');
		$minutes = $arr[0];
	}
	// 基準の時刻を読めないときの false は、以前も 0 として渡していた
	$endTime = strtotime("-$minutes minutes", (int) strtotime((string) $baseTime));
	return date('H:i:s',(int) $endTime);
}

/**
 * @return float|int
 * @param array<int, string|int|float|bool|null> $elements 評価済みの引数（項目の値・定数・他の関数の結果）
 */
function __vt_power($elements) {
	if(!empty($elements[0])) {
		$exponent = ($elements[1]) ? $elements[1] : 0;
		return pow($elements[0], $exponent);
	}
	return 0;
}

/** END * */
class VTFieldExpressionEvaluater{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var VTWorkflowEntity|VTEntityData|null 式の項目を読み出すレコード（作成するレコードの値を使うときは VTEntityData） */
	public $env;
	/** @var VTExpressionTreeNode|VTExpressionSymbol|string|int|float */
	public $expr;
	/** @var WebserviceField|null 値を書き込む先の項目 */
	public $fieldInstance;
	/** @var array<string, callable(array<int, string|int|float|bool|null>): mixed> */
	public $functions;
	/** @var array<string, callable(array<int, string|int|float|bool|null>): mixed> */
	public $operations;
	/** @var array<string, callable(array<int, string|int|float|bool|null>): mixed> */
	public $operators;

	/**
	 * @param VTExpressionTreeNode|VTExpressionSymbol|string|int|float $expr
	 */
	function __construct($expr){

		$this->operators = array(
				'+'  => '__vt_add',
				'-'  => '__vt_sub',
				'*'  => '__vt_mul',
				'/'  => '__vt_div',
				'==' => '__vt_equals',
				'<=' => '__vt_ltequals',
				'>=' => '__vt_gtequals',
				'<' => '__vt_lt',
				'>' => '__vt_gt',
		);
		$this->functions = array(
				'concat'=>'__vt_concat',
				'time_diff' => '__vt_time_diff',
				'time_diffdays' => '__vt_time_diffdays',
				'add_days' => '__vt_add_days',
				'sub_days' => '__vt_sub_days',
				'get_date' => '__vt_get_date',
				'get_age'  => '__vt_get_age',
				'add_time' => '__vt_add_time',
				'sub_time' => '__vt_sub_time',
				'power'	   => '__vt_power'
		);

		$this->operations = array_merge($this->functions, $this->operators);
		$this->expr = $expr;

	}

	/**
	 * @param VTWorkflowEntity|VTEntityData|null $env
	 * @return mixed
	 */
	function evaluate($env){
		$this->env = $env;
		return $this->exec($this->expr);
	}

	/**
	 * @param mixed $expr
	 * @return mixed
	 */
	function exec($expr){
		if($expr instanceof VTExpressionSymbol){
			return $this->env($expr);
		}else if($expr instanceof VTExpressionTreeNode){
			$op = $expr->getName();
			if($op->value=='if'){
				$params = $expr->getParams();
				$cond = $this->exec($params[0]);
				if($cond){
					return $this->exec($params[1]);
				}else{
					return $this->exec($params[2]);
				}
			}else{
				/** @var array<int, string|int|float|bool|null> $params 評価済みの引数（項目の値・定数・他の関数の結果） */
			$params = array_map(array($this, 'exec'), $expr->getParams());
				$func = $this->operations[$op->value];
				return $func($params);
			}
		}else{
			return $expr;
		}
	}

	/**
	 * @param VTExpressionSymbol $sym
	 * @return mixed
	 */
	function env($sym){
		if($this->env) {
			global $current_user;
			$fieldName = $sym->value;
			//if the field is reference fields field name 
			// format (account_id : (Accounts) phone)
			preg_match('/\((\w+) : \((\w+)\) (\w+)\)/',$fieldName,$matches);
			if(count($matches) > 0){
				//reference field update
				$referenceField = $matches[1];
				$referencedModule = $matches[2];
				$referencedFieldName = $matches[3];
				/** @var string|null $referenceRecordId 参照項目の値（Webservice ID） */
				$referenceRecordId = $this->env->get($referenceField);
				if(empty($referenceRecordId)) return '';
				else{
					global $current_user;
					$referenceRecordEntity = VTEntityCache::getCachedEntity($referenceRecordId);
					if(empty($referenceRecordEntity)) {
					$referenceEntity = new VTEntityCache($current_user);
					$referenceRecordEntity = $referenceEntity->forId($referenceRecordId);
						VTEntityCache::setCachedEntity($referenceRecordId, $referenceRecordEntity);
					}
					$referenceModuleHandler = vtws_getModuleHandlerFromName($referencedModule, $current_user);
					$referenceModuleMeta = $referenceModuleHandler->getMeta();
					$referenceModuleFields = $referenceModuleMeta->getModuleFields();
					$referenceFieldInstance = $referenceModuleFields[$referencedFieldName] ?? null;
					if(!empty($referenceFieldInstance) && ($referenceFieldInstance->getFieldDataType() == "reference")){
						/** @var string|null $referenceWsRecordId 参照項目の値（Webservice ID） */
						$referenceWsRecordId = $referenceRecordEntity->get($referencedFieldName);
						$referenceRecordIdComponents = vtws_getIdComponents((string) $referenceWsRecordId);
						$referenceRecordId = $referenceRecordIdComponents[1];
						if(!empty($referenceRecordId)) {
							$referenceList = $referenceFieldInstance->getReferenceList();
							if((php7_count($referenceList) == 1) && $referenceList[0] == "Users") {
								$userRecordLabels = Vtiger_Functions::getOwnerRecordLabels($referenceRecordId);
								return $userRecordLabels[$referenceRecordId];
							}
							return Vtiger_Util_Helper::getRecordName($referenceRecordId);
						}
						return $referenceRecordId;
					}

					if ($referenceFieldInstance && $referenceFieldInstance->getUIType() == '72') {
						/** @var string|null $currencyConversionRate */
						$currencyConversionRate = $referenceRecordEntity->get('conversion_rate');
						if (!empty($currencyConversionRate)) {
							if (!empty($this->fieldInstance) && $this->fieldInstance->getFieldDataType() == "currency" && $this->fieldInstance->getUIType() != 72) {
								/** @var string|null $currencyValue 通貨項目の値 */
								$currencyValue = $referenceRecordEntity->get($referencedFieldName);
								$rawBaseCurrencyValue = CurrencyField::convertToDollar($currencyValue, $currencyConversionRate);
								return $rawBaseCurrencyValue;
							}
						}
					}

					return $referenceRecordEntity->get($referencedFieldName);
				}
			}

			$moduleName = $this->env->getModuleName();
			$moduleHandler = vtws_getModuleHandlerFromName($moduleName, $current_user);
			$handlerMeta = $moduleHandler->getMeta();
			$moduleFields = $handlerMeta->getModuleFields();
			$fieldInstance = $moduleFields[$sym->value] ?? null;
			if(!empty($fieldInstance)&& ($fieldInstance->getFieldDataType() == "reference")){
				/** @var string|null $referenceWsRecordId 参照項目の値（Webservice ID） */
				$referenceWsRecordId = $this->env->get($sym->value);
				$referenceRecordIdComponents = vtws_getIdComponents((string) $referenceWsRecordId);
				$referenceRecordId = $referenceRecordIdComponents[1];
				if(!empty($referenceRecordId)) {
					$referenceList = $fieldInstance->getReferenceList();
					if((php7_count($referenceList) == 1) && $referenceList[0] == "Users") {
						$userRecordLabels = Vtiger_Functions::getOwnerRecordLabels($referenceRecordId);
						return $userRecordLabels[$referenceRecordId];
					}
					return Vtiger_Util_Helper::getRecordName($referenceRecordId);
				}
				return $referenceRecordId;
			}

			if (!empty($fieldInstance) && $fieldInstance->getUIType() == '72') {
				/** @var string|null $currencyConversionRate */
				$currencyConversionRate = $this->env->get('conversion_rate');
				if (!empty($currencyConversionRate)) {
					if (!empty($this->fieldInstance) && $this->fieldInstance->getFieldDataType() == "currency" && $this->fieldInstance->getUIType() != 72) {
						/** @var string|null $currencyValue 通貨項目の値 */
						$currencyValue = $this->env->get($sym->value);
						$rawBaseCurrencyValue = CurrencyField::convertToDollar($currencyValue, $currencyConversionRate);
						return $rawBaseCurrencyValue;
					}
				}
			}
			return $this->env->get($sym->value);
		} else {
			return $sym->value;
		}
	}
}
?>