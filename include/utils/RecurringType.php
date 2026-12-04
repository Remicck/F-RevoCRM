<?php

/* * *******************************************************************************
 * * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *
 * ****************************************************************************** */
require_once('include/utils/utils.php');
require_once('modules/Calendar/Date.php');
global $app_strings;

class RecurringType {

	/** @var string|null 繰り返しの種類（Daily・Weekly・Monthly・Yearly） */
	var $recur_type;
	/** @var vt_DateTime */
	var $startdate;
	/** @var vt_DateTime */
	var $enddate;
	/** @var int|numeric-string 繰り返しの間隔（未指定なら 1） */
	var $recur_freq;
	/** @var list<int|numeric-string|null>|null 繰り返す曜日（0:日〜6:土）。指定が無いときは null */
	var $dayofweek_to_rpt = array();
	/** @var string|null 月ごとの繰り返し方（date・day） */
	var $repeat_monthby;
	/** @var int|numeric-string|null 月ごとに繰り返す日 */
	var $rptmonth_datevalue;
	/** @var string|null 月ごとに繰り返す週（first・last） */
	var $rptmonth_daytype;
	/** @var list<string> */
	var $recurringdates = array();
	/** @var null どこからも設定・参照されない */
	var $reminder;
	/** @var vt_DateTime */
	var $recurringenddate; 

	/**
	 * Constructor for class RecurringType
	 * @param array{startdate: string, starttime: string, enddate: string, endtime: string, recurringenddate: string, type: string|null, repeat_frequency: int|numeric-string, dayofweek_to_repeat?: list<int|numeric-string|null>, repeatmonth_type?: string|null, repeatmonth_date?: int|numeric-string|null, repeatmonth_daytype?: string|null} $repeat_arr - array contains recurring info（fromUserRequest・fromDBRequest で作る）
	 */
	function __construct($repeat_arr)
	{
		
		$st_date = explode("-", $repeat_arr["startdate"]);
		$st_time = explode(":", $repeat_arr["starttime"]);
		$end_date = explode("-", $repeat_arr["enddate"]);
		$end_time = explode(":", $repeat_arr['endtime']);
		$recurringenddate = explode("-", $repeat_arr["recurringenddate"]); 

		$start_date = Array(
			'day' => $st_date[2],
			'month' => $st_date[1],
			'year' => $st_date[0],
			'hour' => $st_time[0],
			'min' => $st_time[1]
		);
		$end_date = Array(
			'day' => $end_date[2],
			'month' => $end_date[1],
			'year' => $end_date[0],
			'hour' => $end_time[0],
			'min' => $end_time[1]
		);
		$recurringenddate = Array( 
			'day' => $recurringenddate[2], 
			'month' => $recurringenddate[1], 
			'year' => $recurringenddate[0], 
		); 
		$this->startdate = new vt_DateTime($start_date, true);
		$this->enddate = new vt_DateTime($end_date, true);
		$this->recurringenddate = new vt_DateTime($recurringenddate, true); 

		$this->recur_type = $repeat_arr['type'];
		$this->recur_freq = $repeat_arr['repeat_frequency'];
		if (empty($this->recur_freq)) {
			$this->recur_freq = 1;
		}
		// 指定が無い要素は null（未定義の要素を読んだときと同じ値）
		$this->dayofweek_to_rpt = $repeat_arr['dayofweek_to_repeat'] ?? null;
		$this->repeat_monthby = $repeat_arr['repeatmonth_type'] ?? null;
		if (isset($repeat_arr['repeatmonth_date']))
			$this->rptmonth_datevalue = $repeat_arr['repeatmonth_date'];
		$this->rptmonth_daytype = $repeat_arr['repeatmonth_daytype'] ?? null;
		
		$this->recurringdates = $this->_getRecurringDates();
	}
	/**
	 * @param array{startdate: string, starttime: string, enddate: string, endtime: string, recurringenddate: string, type: string|null, repeat_frequency: int|numeric-string, dayofweek_to_repeat?: list<int|numeric-string|null>, repeatmonth_type?: string|null, repeatmonth_date?: int|numeric-string|null, repeatmonth_daytype?: string|null} $repeat_arr
	 * @return void
	 */
	function RecurringType($repeat_arr) {
		// PHP4-style constructor.
		// This will NOT be invoked, unless a sub-class that extends `foo` calls it.
		// In that case, call the new-style constructor to keep compatibility.
		self::__construct($repeat_arr);
	}

	/**
	 * 文字列として使う値（リクエスト・DB の値）を文字列にする。スカラー・null は組み込み関数に渡したときと同じ変換をし、
	 * 文字列にできない値（配列など）は TypeError にする
	 * @param mixed $value
	 * @return string
	 */
	private static function toStringValue($value) {
		if ($value !== null && !is_scalar($value)) {
			throw new TypeError('The recurring value must be of type string, '.gettype($value).' given');
		}
		return (string) $value;
	}

	/**
	 * toStringValue と同じだが、null はそのまま返す
	 * @param mixed $value
	 * @return string|null
	 */
	private static function toNullableString($value) {
		if ($value === null) {
			return null;
		}
		return self::toStringValue($value);
	}

	/**
	 * 繰り返しの間隔を確かめる。空なら 1（コンストラクタと同じ）。
	 * 数値でない値は、使うところ（日付の計算）で止まっていたので、ここで止める
	 * @param mixed $value
	 * @return int|numeric-string
	 */
	private static function toFrequency($value) {
		if (empty($value)) {
			return 1;
		}
		if (is_int($value) || (is_string($value) && is_numeric($value))) {
			return $value;
		}
		throw new TypeError('The repeat frequency must be numeric, '.gettype($value).' given');
	}

	/**
	 * 曜日・日の値（数値）を確かめる。null はそのまま返す。
	 * 数値でない値は、使うところ（日付の計算）で止まっていたので、ここで止める
	 * @param mixed $value
	 * @return int|numeric-string|null
	 */
	private static function toNumericOrNull($value) {
		if ($value === null || is_int($value) || (is_string($value) && is_numeric($value))) {
			return $value;
		}
		throw new TypeError('The recurring day must be numeric, '.gettype($value).' given');
	}

	/**
	 * @param array<string, mixed> $requestArray リクエストの値（startdate・starttime・enddate・endtime・recurringenddate・type・repeat_frequency・*_flag・repeatmonth_* など）
	 * @return RecurringType
	 */
	public static function fromUserRequest($requestArray) {
		// All the information from the user is received in User Time zone
		// Convert Start date and Time to DB Time zone
		$startDateObj = DateTimeField::convertToDBTimeZone(self::toStringValue($requestArray["startdate"]) . ' ' . self::toStringValue($requestArray['starttime']));
		$startDate = $startDateObj->format('Y-m-d');
		$startTime = $startDateObj->format('H:i');
		$endDateObj = DateTimeField::convertToDBTimeZone(self::toStringValue($requestArray["enddate"]) . ' ' . self::toStringValue($requestArray['endtime']));
		$endDate = $endDateObj->format('Y-m-d');
		$endTime = $endDateObj->format('H:i');
		if(!empty($requestArray["recurringenddate"])){ 
			$reccurringDateObj = DateTimeField::convertToDBTimeZone(self::toStringValue($requestArray["recurringenddate"]) . ' ' . $endTime); 
			$recurringEndDate = $reccurringDateObj->format('Y-m-d'); 
		} else {
			// 空の値は、コンストラクタで explode に渡したときと同じく文字列にする
			$recurringEndDate = self::toStringValue($requestArray["recurringenddate"]);
		}

		$dayOfWeekToRepeat = null;
		if ($requestArray['sun_flag']) {
			$dayOfWeekToRepeat[] = 0;
		}
		if ($requestArray['mon_flag']) {
			$dayOfWeekToRepeat[] = 1;
		}
		if ($requestArray['tue_flag']) {
			$dayOfWeekToRepeat[] = 2;
		}
		if ($requestArray['wed_flag']) {
			$dayOfWeekToRepeat[] = 3;
		}
		if ($requestArray['thu_flag']) {
			$dayOfWeekToRepeat[] = 4;
		}
		if ($requestArray['fri_flag']) {
			$dayOfWeekToRepeat[] = 5;
		}
		if ($requestArray['sat_flag']) {
			$dayOfWeekToRepeat[] = 6;
		}

		$repeatInfo = array(
			'startdate' => $startDate,
			'starttime' => $startTime,
			'enddate' => $endDate,
			'endtime' => $endTime,
			'recurringenddate' => $recurringEndDate,
			'type' => self::toNullableString($requestArray['type']),
			'repeat_frequency' => self::toFrequency($requestArray['repeat_frequency']),
			'repeatmonth_type' => self::toNullableString($requestArray['repeatmonth_type'] ?? null),
			'repeatmonth_daytype' => self::toNullableString($requestArray['repeatmonth_daytype'] ?? null),
		);

		if ($repeatInfo['type'] == 'Weekly') {
			if ($dayOfWeekToRepeat != null) {
				$userStartDateTime = DateTimeField::convertToUserTimeZone($startDate . ' ' . $startTime);
				$dayOfWeek = $dayOfWeekToRepeat;
				$dbDaysOfWeek = array();
				for ($i = 0; $i < php7_count($dayOfWeek); ++$i) {
					$selectedDayOfWeek = $dayOfWeek[$i];
					$currentDayOfWeek = (int) $userStartDateTime->format('w');
					$newDate = (int) $userStartDateTime->format('d') + ($selectedDayOfWeek - $currentDayOfWeek);
					$userStartDateTime->setDate((int) $userStartDateTime->format('Y'), (int) $userStartDateTime->format('m'), $newDate);
					$dbDaysOfWeek[] = self::toNumericOrNull($userStartDateTime->format('w'));
				}
				$dayOfWeekToRepeat = $dbDaysOfWeek;
			}
		} elseif ($repeatInfo['type'] == 'Monthly') {
			$userStartDateTime = DateTimeField::convertToUserTimeZone($startDate . ' ' . $startTime);
			if ($repeatInfo['repeatmonth_type'] == 'date') {
				$dayOfMonth = self::toNumericOrNull($requestArray['repeatmonth_date']);
				// 引数の int への変換と同じく、null は 0 にする
				$userStartDateTime->setDate((int) $userStartDateTime->format('Y'), (int) $userStartDateTime->format('m'), (int) $dayOfMonth);
				$userStartDateTime->setTimezone(new DateTimeZone(DateTimeField::getDBTimeZone()));
				$repeatInfo['repeatmonth_date'] = self::toNumericOrNull($userStartDateTime->format('d'));
			} else {
				// 曜日の指定が無いときは null（未定義の要素を読んだときと同じ値）
				$dayOfWeek = $dayOfWeekToRepeat !== null ? $dayOfWeekToRepeat[0] : null;
				// 該当しないときは、未定義の変数を setDate に渡したときと同じく 0
				$date = 0;
				if ($repeatInfo['repeatmonth_daytype'] == 'first') {
					$userStartDateTime->setDate((int) $userStartDateTime->format('Y'), (int) $userStartDateTime->format('m'), 1);
					$dayOfWeekForFirstDay = (int) $userStartDateTime->format('N');
					if ($dayOfWeekForFirstDay < $dayOfWeek) {
						$date = $dayOfWeek - $dayOfWeekForFirstDay + 1;
					} else {
						$date = (7 - $dayOfWeekForFirstDay) + $dayOfWeek + 1;
					}
				} elseif ($repeatInfo['repeatmonth_daytype'] == 'last') {
					$daysInMonth = (int) $userStartDateTime->format('t');
					$userStartDateTime->setDate((int) $userStartDateTime->format('Y'), (int) $userStartDateTime->format('m'), $daysInMonth);
					$dayOfWeekForLastDay = (int) $userStartDateTime->format('N');
					if ($dayOfWeekForLastDay < $dayOfWeek) {
						$date = $daysInMonth - 7 + ($dayOfWeek - $dayOfWeekForLastDay);
					} else {
						$date = $daysInMonth - ($dayOfWeekForLastDay - $dayOfWeek);
					}
				}
				$userStartDateTime->setDate((int) $userStartDateTime->format('Y'), (int) $userStartDateTime->format('m'), $date);
				$userStartDateTime->setTimezone(new DateTimeZone(DateTimeField::getDBTimeZone()));
				$dayOfWeekToRepeat[0] = (int)$userStartDateTime->format('N')%7;
			}
		}
		if ($dayOfWeekToRepeat !== null) {
			$repeatInfo['dayofweek_to_repeat'] = $dayOfWeekToRepeat;
		}

		return new RecurringType($repeatInfo);
	}

	/**
	 * @param array<int|string, mixed>|false $resultRow vtiger_recurringevents と vtiger_activity の行（開始・終了日時はリクエストの値で上書きされることがある）
	 * @return RecurringType
	 */
	public static function fromDBRequest($resultRow) {
		// All the information from the database is received in DB Time zone
		if ($resultRow === false) {
			// 呼び出し側で件数を確かめてから渡しているので、行は必ずある
			throw new Exception('The recurring event row is not found');
		}

		$repeatInfo = array(
			'startdate' => self::toStringValue($resultRow['date_start']),
			'starttime' => self::toStringValue($resultRow['time_start']),
			'enddate' => self::toStringValue($resultRow['due_date']),
			'endtime' => self::toStringValue($resultRow['time_end']),
			'type' => self::toNullableString($resultRow['recurringtype']),
			'repeat_frequency' => self::toFrequency($resultRow['recurringfreq']),
			'recurringenddate' => self::toStringValue($resultRow['recurringenddate']),
		);
		if(!empty($resultRow['recurringenddate'])) {
			$repeatInfo['enddate'] = $repeatInfo['recurringenddate'];
		}

		$recurringInfoString = self::toStringValue($resultRow['recurringinfo']);
		$recurringInfo = explode('::', $recurringInfoString);

		if ($repeatInfo['type'] == 'Weekly') {
			$startIndex = 1; // 0 is for Recurring Type
			$length = php7_count($recurringInfo);
			$dayOfWeekToRepeat = array();
			for ($i = $startIndex; $i < $length; ++$i) {
				$dayOfWeekToRepeat[] = self::toNumericOrNull($recurringInfo[$i]);
			}
			// 曜日が無いときは要素を作らない
			if ($dayOfWeekToRepeat !== array()) {
				$repeatInfo['dayofweek_to_repeat'] = $dayOfWeekToRepeat;
			}
		} elseif ($repeatInfo['type'] == 'Monthly') {
			// 区切りの数が足りないときは null（未定義の要素を読んだときと同じ値）
			$repeatInfo['repeatmonth_type'] = $recurringInfo[1] ?? null;
			if ($repeatInfo['repeatmonth_type'] == 'date') {
				$repeatInfo['repeatmonth_date'] = self::toNumericOrNull($recurringInfo[2] ?? null);
			} else {
				$repeatInfo['repeatmonth_daytype'] = $recurringInfo[2] ?? null;
				$repeatInfo['dayofweek_to_repeat'] = array(0 => self::toNumericOrNull($recurringInfo[3] ?? null));
			}
		}

		return new RecurringType($repeatInfo);
	}

	/**
	 * @return string|null
	 */
	function getRecurringType() {
		return $this->recur_type;
	}

	/**
	 * @return int|numeric-string 繰り返しの間隔（リクエスト・DB の値。未指定なら 1）
	 */
	function getRecurringFrequency() {
		return $this->recur_freq;
	}
	/**
	 * @return vt_DateTime
	 */
	function getRecurringEndDate() { 
		return $this->recurringenddate; 
	} 

	/**
	 * @return string
	 */
	function getDBRecurringInfoString() {
		$recurringType = $this->getRecurringType();
		$recurringInfo = '';
		if ($recurringType === 'Daily' || $recurringType === 'Yearly') {
			$recurringInfo = $recurringType;
		} elseif ($recurringType === 'Weekly') {
			if ($this->dayofweek_to_rpt != null) {
				$recurringInfo = $recurringType . '::' . implode('::', $this->dayofweek_to_rpt);
			} else {
				$recurringInfo = $recurringType;
			}
		} elseif ($recurringType == 'Monthly') {
			$recurringInfo = $recurringType . '::' . $this->repeat_monthby;
			if ($this->repeat_monthby == 'date') {
				$recurringInfo = $recurringInfo . '::' . $this->rptmonth_datevalue;
			} else {
				// 曜日の指定が無いときは null（未定義の要素を読んだときと同じ値）
				$recurringInfo = $recurringInfo . '::' . $this->rptmonth_daytype . '::' . ($this->dayofweek_to_rpt[0] ?? null);
			}
		}

		return $recurringInfo;
	}

	/**
	 * @return array{dayofweek_to_repeat?: list<int|numeric-string|null>, repeatmonth_type?: string|null, repeatmonth_date?: string, repeatmonth_daytype?: string|null}
	 */
	function getUserRecurringInfo() {
		$recurringType = $this->getRecurringType();
		$recurringInfo = array();

		if ($recurringType == 'Weekly') {
			if ($this->dayofweek_to_rpt != null) {
				$recurringInfo['dayofweek_to_repeat'] = $this->dayofweek_to_rpt;
			}
		} elseif ($recurringType == 'Monthly') {
			$dbStartDateTime = new DateTime($this->startdate->get_DB_formatted_date() . ' ' . $this->startdate->get_formatted_time());
			$recurringInfo['repeatmonth_type'] = $this->repeat_monthby;
			if ($this->repeat_monthby == 'date') {
				$dayOfMonth = $this->rptmonth_datevalue;
				// 引数の int への変換と同じく、null は 0 にする
				$dbStartDateTime->setDate((int) $dbStartDateTime->format('Y'), (int) $dbStartDateTime->format('m'), (int) $dayOfMonth);
				$userStartDateTime = DateTimeField::convertToUserTimeZone($dbStartDateTime->format('Y-m-d') . ' ' . $dbStartDateTime->format('H:i'));
				$recurringInfo['repeatmonth_date'] = $userStartDateTime->format('d');
			} else {
				// 曜日の指定が無いときは null（未定義の要素を読んだときと同じ値）
				$dayOfWeek = $this->dayofweek_to_rpt[0] ?? null;
				$recurringInfo['repeatmonth_daytype'] = $this->rptmonth_daytype;
				// 該当しないときは、未定義の変数を setDate に渡したときと同じく 0
				$date = 0;
				if ($this->rptmonth_daytype == 'first') {
					$dbStartDateTime->setDate((int) $dbStartDateTime->format('Y'), (int) $dbStartDateTime->format('m'), 1);
					$dayOfWeekForFirstDay = (int) $dbStartDateTime->format('N');
					if ($dayOfWeekForFirstDay < $dayOfWeek) {
						$date = (int) $dayOfWeek - $dayOfWeekForFirstDay + 1;
					} else {
						$date = (7 - $dayOfWeekForFirstDay) + (int) $dayOfWeek + 1;
					}
				} elseif ($this->rptmonth_daytype == 'last') {
					$daysInMonth = (int) $dbStartDateTime->format('t');
					$dbStartDateTime->setDate((int) $dbStartDateTime->format('Y'), (int) $dbStartDateTime->format('m'), $daysInMonth);
					$dayOfWeekForLastDay = (int) $dbStartDateTime->format('N');
					if ($dayOfWeekForLastDay < $dayOfWeek) {
						$date = $daysInMonth - 7 + ((int) $dayOfWeek - $dayOfWeekForLastDay);
					} else {
						$date = $daysInMonth - ($dayOfWeekForLastDay - (int) $dayOfWeek);
					}
				}
				$dbStartDateTime->setDate((int) $dbStartDateTime->format('Y'), (int) $dbStartDateTime->format('m'), $date);
				$userStartDateTime = DateTimeField::convertToUserTimeZone($dbStartDateTime->format('Y-m-d') . ' ' . $dbStartDateTime->format('H:i'));
				$recurringInfo['dayofweek_to_repeat'][0] = (int)$userStartDateTime->format('N')%7;
			}
		}
		return $recurringInfo;
	}

	/**
	 * @return array<string, mixed>
	 */
	function getDisplayRecurringInfo() {
		global $currentModule;

		$displayRecurringData = array();

		$recurringInfo = $this->getUserRecurringInfo();

		$displayRecurringData['recurringcheck'] = getTranslatedString('LBL_YES', $currentModule);
		$displayRecurringData['repeat_frequency'] = $this->getRecurringFrequency();
		$displayRecurringData['recurringtype'] = $this->getRecurringType();

		if ($this->getRecurringType() == 'Weekly') {
			// 曜日の指定が無いときは 0 件（php7_count(null) と同じ）
			$daysToRepeat = $recurringInfo['dayofweek_to_repeat'] ?? array();
			$noOfDays = php7_count($daysToRepeat);
			$translatedRepeatDays = array();
			for ($i = 0; $i < $noOfDays; ++$i) {
				$translatedRepeatDays[] = getTranslatedString('LBL_DAY' . $daysToRepeat[$i], $currentModule);
			}
			$displayRecurringData['repeat_str'] = getTranslatedString('On', $currentModule).' '.implode(',', $translatedRepeatDays);
		} elseif ($this->getRecurringType() == 'Monthly') {

			$translatedRepeatDays = array();
			// 月ごとの繰り返しでは getUserRecurringInfo が必ず設定する要素（無いときは null で、未定義の要素を読んだときと同じ値）
			$repeatMonthType = $recurringInfo['repeatmonth_type'] ?? null;
			$displayRecurringData['repeatMonth'] = $repeatMonthType;
			if ($repeatMonthType == 'date') {
				$repeatMonthDate = $recurringInfo['repeatmonth_date'] ?? null;
				$displayRecurringData['repeatMonth_date'] = $repeatMonthDate;
				$displayRecurringData['repeat_str'] = getTranslatedString('on', $currentModule)
						. ' ' . $repeatMonthDate
						. ' ' . getTranslatedString('day of the month', $currentModule);
			} else {
				$repeatMonthDayType = $recurringInfo['repeatmonth_daytype'] ?? null;
				$repeatMonthDay = $recurringInfo['dayofweek_to_repeat'][0] ?? null;
				$displayRecurringData['repeatMonth_daytype'] = $repeatMonthDayType;
				$displayRecurringData['repeatMonth_day'] = $repeatMonthDay;
				$translatedRepeatDay = getTranslatedString('LBL_DAY' . $repeatMonthDay, $currentModule);

				$displayRecurringData['repeat_str'] = getTranslatedString('On', $currentModule)
						. ' ' . getTranslatedString($repeatMonthDayType, $currentModule)
						. ' ' . $translatedRepeatDay;
			}
		}

		return $displayRecurringData;
	}

	/**
	 *  Function to get recurring dates depending on the recurring type
	 *  return  array   $recurringDates     -  Recurring Dates in format
	 * 	Recurring date will be returned in DB Time Zone, as well as DB format
	 * @return list<string>
	 */
	function _getRecurringDates() {
		global $app_strings;
		$startdateObj = $this->startdate;
		$startdate = $startdateObj->get_DB_formatted_date();
		$recurringDates[] = $startdate;
		$tempdateObj = $startdateObj;
		$tempdate = $startdate;
		$enddate = $this->enddate->get_DB_formatted_date();

		$dbDateTime = strtotime($startdate);
		$userDateTime = strtotime($startdateObj->get_userTimezone_formatted_date());
		$dateDiff = $dbDateTime - $userDateTime;
		$dayDiff = null;
		if ($dateDiff < 0) {
			$dayDiff = $dateDiff/3600/24;
		} elseif ($dateDiff > 0) {
			$dayDiff = $dateDiff/3600/24;
		}

		// 週次は基準日(tempdate)と生成日(repeatDate)が最大±6日ズレる。
		// 基準日単独で判定するとenddateと同週の未処理曜日を取りこぼすため、週次のみ6日分許容。
		// 実際の採否は内側の $repeatDate <= $enddate で担保。
		$loopEnddate = $enddate;
		$isSunday = false;
		if ($this->recur_type == 'Weekly') {
			$loopEnddate = date('Y-m-d', (int) strtotime($enddate . ' +6 days'));
		}

		while ($tempdate <= $loopEnddate) {
			$date = $tempdateObj->get_Date();
			$month = $tempdateObj->getMonth();
			$year = $tempdateObj->getYear();

			if ($this->recur_type == 'Daily') {
				// recur_freq はコンストラクタで常に設定される
				$index = (int) $date + (int) $this->recur_freq - 1;
				$tempdateObj = $this->startdate->getThismonthDaysbyIndex($index, '', $month, $year);
				$tempdate = $tempdateObj->get_DB_formatted_date();
				if($tempdate <= $enddate) {
					$recurringDates[] = $tempdate;
				}
			} elseif ($this->recur_type == 'Weekly') {
				if ($this->dayofweek_to_rpt === null || php7_count($this->dayofweek_to_rpt) == 0) {
					$this->dayofweek_to_rpt[] = self::toNumericOrNull($this->startdate->dayofweek);
				}

				for ($i = 0; $i < php7_count($this->dayofweek_to_rpt); $i++) {
					$repeat = $this->dayofweek_to_rpt[$i];
					if ($repeat == 0) {
						$repeat = $repeat+1;
						$isSunday = true;
					}
					$repeatDay = $tempdateObj->getThisweekDaysbyIndex((int) $repeat);
					$repeatDate = $repeatDay->get_DB_formatted_date();
					if ($dayDiff) {
						$repeatDate = date('Y-m-d', (int) strtotime($dayDiff.' day', (int) strtotime($repeatDate)));
					}
					if ($isSunday) {
						$repeatDate = date('Y-m-d', (int) strtotime('-1 day', (int) strtotime($repeatDate)));
						$isSunday = false;
					}
					if ($repeatDate > $startdate && $repeatDate <= $enddate) {
						$recurringDates[] = $repeatDate;
					}
				}

				// recur_freq はコンストラクタで常に設定される
				$index = (int) $this->recur_freq * 7;
				$date_arr = Array(
					'day' => (int) $date + $index,
					'month' => $month,
					'year' => $year
				);
				$tempdateObj = new vt_DateTime($date_arr, true);
				$tempdate = $tempdateObj->get_DB_formatted_date();
			} elseif ($this->recur_type == 'Monthly') {
				if ($this->repeat_monthby == 'date') {
					if ($this->rptmonth_datevalue <= $date) {
						$index = (int) $this->rptmonth_datevalue - 1;
						$day = $this->rptmonth_datevalue;
						// recur_freq はコンストラクタで常に設定される
						$month = (int) $month + (int) $this->recur_freq;
						$tempdateObj = $tempdateObj->getThismonthDaysbyIndex($index, $day, $month, $year);
					}
					else {
						$index = (int) $this->rptmonth_datevalue - 1;
						$day = $this->rptmonth_datevalue;
						$tempdateObj = $tempdateObj->getThismonthDaysbyIndex($index, $day, $month, $year);
					}
				} elseif ($this->repeat_monthby == 'day') {
					// 曜日の指定が無いときは null（未定義の要素を読んだときと同じ値）
					if ($this->rptmonth_daytype == 'first') {
						$date_arr = Array(
							'day' => 1,
							'month' => $month,
							'year' => $year
						);
						$tempdateObj = new vt_DateTime($date_arr, true);
						$firstdayofmonthObj = $this->getFistdayofmonth($this->dayofweek_to_rpt[0] ?? null, $tempdateObj);
						if ($firstdayofmonthObj->get_DB_formatted_date() <= $tempdate) {
							// recur_freq はコンストラクタで常に設定される
							$month = (int) $firstdayofmonthObj->getMonth() + (int) $this->recur_freq;
							$dateObj = $firstdayofmonthObj->getThismonthDaysbyIndex(0, 1, $month, $firstdayofmonthObj->getYear());
							$nextmonthObj = $this->getFistdayofmonth($this->dayofweek_to_rpt[0] ?? null, $dateObj);
							$tempdateObj = $nextmonthObj;
						} else {
							$tempdateObj = $firstdayofmonthObj;
						}
					} elseif ($this->rptmonth_daytype == 'last') {
						$date_arr = Array(
							'day' => $tempdateObj->getDaysInMonth(),
							'month' => $tempdateObj->getMonth(),
							'year' => $tempdateObj->getYear()
						);
						$tempdateObj = new vt_DateTime($date_arr, true);
						$lastdayofmonthObj = $this->getLastdayofmonth($this->dayofweek_to_rpt[0] ?? null, $tempdateObj);
						if ($lastdayofmonthObj->get_DB_formatted_date() <= $tempdate) {
							// recur_freq はコンストラクタで常に設定される
							$month = (int) $lastdayofmonthObj->getMonth() + (int) $this->recur_freq;
							$dateObj = $lastdayofmonthObj->getThismonthDaysbyIndex(0, 1, $month, $lastdayofmonthObj->getYear());
							$dateObj = $dateObj->getThismonthDaysbyIndex((int) $dateObj->getDaysInMonth() - 1,
											$dateObj->getDaysInMonth(), $month, $lastdayofmonthObj->getYear());
							$nextmonthObj = $this->getLastdayofmonth($this->dayofweek_to_rpt[0] ?? null, $dateObj);
							$tempdateObj = $nextmonthObj;
						}
						else {
							$tempdateObj = $lastdayofmonthObj;
						}
					}
				} else {
					$date_arr = Array(
						'day' => $date,
						'month' => (int) $month + 1,
						'year' => $year
					);
					$tempdateObj = new vt_DateTime($date_arr, true);
				}
				$tempdate = $tempdateObj->get_DB_formatted_date();
				if ($tempdate <= $enddate) {
					$recurringDates[] = $tempdate;
				}
			} elseif ($this->recur_type == 'Yearly') {

				// recur_freq はコンストラクタで常に設定される
				$index = (int) $year + (int) $this->recur_freq;
				if ($index > 2037 || $index < 1970) {
					print("<font color='red'>" . $app_strings['LBL_CAL_LIMIT_MSG'] . "</font>");
					exit;
				}
				$date_arr = Array(
					'day' => $date,
					'month' => $month,
					'year' => $index
				);
				$tempdateObj = new vt_DateTime($date_arr, true);
				$tempdate = $tempdateObj->get_DB_formatted_date();
				if ($tempdate <= $enddate) {
					$recurringDates[] = $tempdate;
				}
			} else {
				die("Recurring Type " . $this->recur_type . " is not defined");
			}
		}
		return $recurringDates;
	}

	/** Function to get first day of the month(like first Monday or Friday and etc.)
	 *  @param int|numeric-string|null $dayofweek   -- day of the week to repeat the event :: Type string
	 *  @param vt_DateTime $dateObj     -- date object  :: Type vt_DateTime Object
	 *  return $dateObj -- the date object on which the event repeats :: Type vt_DateTime Object
	 *  @return vt_DateTime
	 */
	function getFistdayofmonth($dayofweek, & $dateObj) {
		if ($dayofweek < $dateObj->dayofweek) {
			$index = (7 - (int) $dateObj->dayofweek) + (int) $dayofweek;
			$day = 1 + $index;
			$month = $dateObj->month;
			$year = $dateObj->year;
			$dateObj = $dateObj->getThismonthDaysbyIndex($index, $day, $month, $year);
		} else {
			$index = (int) $dayofweek - (int) $dateObj->dayofweek;
			$day = 1 + $index;
			$month = $dateObj->month;
			$year = $dateObj->year;
			$dateObj = $dateObj->getThismonthDaysbyIndex($index, $day, $month, $year);
		}
		return $dateObj;
	}

	/** Function to get last day of the month(like last Monday or Friday and etc.)
	 *  @param int|numeric-string|null $dayofweek   -- day of the week to repeat the event :: Type string
	 *  @param vt_DateTime $dateObj     -- date object  :: Type vt_DateTime Object
	 *  return $dateObj -- the date object on which the event repeats :: Type vt_DateTime Object
	 *  @return vt_DateTime
	 */
	function getLastdayofmonth($dayofweek, & $dateObj) {
		if ($dayofweek == $dateObj->dayofweek) {
			return $dateObj;
		} else {
			if ($dayofweek > $dateObj->dayofweek)
				$day = (int) $dateObj->day - 7 + ((int) $dayofweek - (int) $dateObj->dayofweek);
			else
				$day = (int) $dateObj->day - ((int) $dateObj->dayofweek - (int) $dayofweek);
			$index = $day - 1;
			$month = $dateObj->month;
			$year = $dateObj->year;
			$dateObj = $dateObj->getThismonthDaysbyIndex($index, $day, $month, $year);
			return $dateObj;
		}
	}

}

?>
