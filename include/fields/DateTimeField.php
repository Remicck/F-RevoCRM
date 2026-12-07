<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
require_once 'include/utils/utils.php';

class DateTimeField {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var null 使っていない（常に null） */
	public $date;
	/** @var null 使っていない（常に null） */
	public $time;

	/** @var string|null */
	static protected $databaseTimeZone = null;
	/** @var mixed コンストラクタに渡された日時（文字列のはず） */
	protected $datetime;
	/** @var array<string, array<string, DateTime>> */
	private static $cache = array();

	/**
	 *
	 * @param mixed $value
	 */
	public function __construct($value) {
		if(empty($value)) {
			$value = date("Y-m-d H:i:s");
		}
		$this->date = null;
		$this->time = null;
		$this->datetime = $value;
	}

	/**
	 * 組み込み関数の文字列の引数に渡すときと同じ変換をする（strict_types なし）。
	 * スカラー・null・__toString() を持つオブジェクトは文字列にし、それ以外は組み込み関数と同じく TypeError にする。
	 * @param mixed $value
	 * @return string
	 */
	private static function toStringArgument($value) {
		if (is_string($value)) {
			return $value;
		}
		if (is_scalar($value) || $value === null || $value instanceof Stringable) {
			return (string) $value;
		}
		throw new TypeError('DateTimeField: string expected, ' . get_debug_type($value) . ' given');
	}

	/**
	 * コンストラクタに渡された日時を、組み込み関数に渡すときと同じように文字列にして返す
	 * @return string
	 */
	private function getDateTimeString() {
		return self::toStringArgument($this->datetime);
	}

	/** Function to set date values compatible to database (YY_MM_DD)
	 * @param Users|null $user -- value :: Type Users
	 * @returns $insert_date -- insert_date :: Type string
	 * @return string
	 */
	function getDBInsertDateValue($user = null) {
		global $log;
		$datetime = $this->getDateTimeString();
		$log->debug("Entering getDBInsertDateValue(" . $datetime . ") method ...");
		$value = explode(' ', $datetime);
		if (php7_count($value) == 2) {
			$value[0] = self::convertToUserFormat($value[0]);
		}

		$insert_time = '';
		if ($value[1] != '') {
			$date = self::convertToDBTimeZone($datetime, $user);
			$insert_date = $date->format('Y-m-d');
		} else {
			$insert_date = self::convertToDBFormat($value[0]);
		}
		$log->debug("Exiting getDBInsertDateValue method ...");
		return $insert_date;
	}

	/**
	 *
	 * @param Users $user
	 * @return String
	 */
	public function getDBInsertDateTimeValue($user = null) {
		return $this->getDBInsertDateValue($user) . ' ' .
				$this->getDBInsertTimeValue($user);
	}

	/**
	 * @param Users|Users_Record_Model|null $user 使うのは time_zone・date_format プロパティだけ（Users_Record_Model は getInstanceFromUserObject() で写している）。空なら $current_user
	 * @return string
	 */
	public function getDisplayDateTimeValue ($user = null) {
		return $this->getDisplayDate($user) . ' ' . $this->getDisplayTime($user);
	}

    /**
     * @param Users|null $user
     * @return string
     */
    public function getFullcalenderDateTimevalue ($user = null) {
		return $this->getDisplayDate($user) . ' ' . $this->getFullcalenderTime($user);
	}

    /**
     *
     * @param string $date
     * @param Users  $user
     *
     * @return string
     * @global Users $current_user
     */
    public static function convertToDBFormat($date, $user = null)
    {
        global $current_user;
        if(empty($user)) {
                $user = $current_user;
        }

        $format = $current_user->date_format;
        if (empty($format)) {
            if (false === strpos($date, '-')) {
                if(false === strpos($date, '.')){
                    $format = 'dd/mm/yyyy';
                } else {
                    $format = 'dd.mm.yyyy';
                }
            } else {
                $format = 'dd-mm-yyyy';
            }
        }

        return self::__convertToDBFormat($date, $format);
    }

    /**
     *
     * @param string $date
     * @param string $format
     *
     * @return string
     */
    public static function __convertToDBFormat($date, $format)
    {
        $dbDate = '';
        if (empty($format)) {
            if (false === strpos($date, '-')) {
                if(false === strpos($date, '.')){
                    $format = 'dd/mm/yyyy';
                } else {
                    $format = 'dd.mm.yyyy';
                }
            } else {
                $format = 'dd-mm-yyyy';
            }
        }
        switch ($format) {
            case 'dd.mm.yyyy':
                list($d, $m, $y) = explode('.', $date);
                break;
            case 'dd/mm/yyyy':
                list($d, $m, $y) = explode('/', $date);
                break;
            case 'dd-mm-yyyy':
                list($d, $m, $y) = explode('-', $date);
                break;
            case 'mm-dd-yyyy':
                list($m, $d, $y) = explode('-', $date);
                break;
            case 'yyyy-mm-dd':
                list($y, $m, $d) = explode('-', $date);
                break;
        }

        if (!empty($y) && !empty($m) && !empty($d)) {
            $dbDate = $y . '-' . $m . '-' . $d;
        }

        return $dbDate;
    }

	/**
	 *
	 * @param string|array<int, string>|null $date 日時の文字列、または explode(' ') 済みの配列（DB の NULL 列は null）
	 * @return array<int, string>
	 */
	public static function convertToInternalFormat($date) {
		if(!is_array($date)) {
			// null は以前も explode() が '' として扱っていた（非推奨警告あり）
			$date = explode(' ', (string) $date);
		}
		return $date;
	}

	/**
	 *
	 * @global Users $current_user
	 * @param string|array<int, string>|null $date 日付（日時）の文字列、または explode(' ') 済みの配列
	 * @param Users|Users_Record_Model|null $user 使うのは date_format プロパティだけ。空なら $current_user
	 * @return string
	 */
	public static function convertToUserFormat($date, $user = null) {
		global $current_user;
		if(empty($user)) {
			$user = $current_user;
		}
		$format = $user->date_format;
		if(empty($format)) {
			$format = 'dd-mm-yyyy';
		}
		return self::__convertToUserFormat($date, $format);
	}

    /**
     *
     * @param string|array<int, string>|null $date
     * @param string $format
     *
     * @return string
     */
    public static function __convertToUserFormat($date, $format)
    {
        $date = self::convertToInternalFormat($date);
        list($y, $m, $d) = explode('-', $date[0]);
		if($date[0]!='TODAY'){
			switch ($format) {
				case 'dd.mm.yyyy':
					$date[0] = $d . '.' . $m . '.' . $y;
					break;
				case 'mm.dd.yyyy':
					$date[0] = $m . '.' . $d . '.' . $y;
					break;
				case 'yyyy.mm.dd':
					$date[0] = $y . '.' . $m . '.' . $d;
					break;
				case 'dd/mm/yyyy':
					$date[0] = $d . '/' . $m . '/' . $y;
					break;
				case 'mm/dd/yyyy':
					$date[0] = $m . '/' . $d . '/' . $y;
					break;
				case 'yyyy/mm/dd':
					$date[0] = $y . '/' . $m . '/' . $d;
					break;
				case 'dd-mm-yyyy':
					$date[0] = $d . '-' . $m . '-' . $y;
					break;
				case 'mm-dd-yyyy':
					$date[0] = $m . '-' . $d . '-' . $y;
					break;
				case 'yyyy-mm-dd':
					$date[0] = $y . '-' . $m . '-' . $d;
					break;
			}
		}

        if ($date[1] != '') {
            $userDate = $date[0] . ' ' . $date[1];
        } else {
            $userDate = $date[0];
        }

        return $userDate;
    }

	/**
	 *
	 * @global Users $current_user
	 * @param mixed $value
	 * @param Users|Users_Record_Model|null $user 使うのは time_zone プロパティだけ。空なら $current_user
	 * @return DateTime
	 */
	public static function convertToUserTimeZone($value, $user = null ) {
		global $current_user, $default_timezone;
		if(empty($user)) {
			$user = $current_user;
		}
		$timeZone = $user->time_zone ? $user->time_zone : $default_timezone;
		return DateTimeField::convertTimeZone($value, self::getDBTimeZone(), $timeZone);
	}

	/**
	 *
	 * @global Users $current_user
	 * @param mixed $value
	 * @param Users $user
	 * @return DateTime
	 */
	public static function convertToDBTimeZone( $value, $user = null ) {
		global $current_user, $default_timezone;
		if(empty($user)) {
			$user = $current_user;
		}
		$timeZone = $user->time_zone ? $user->time_zone : $default_timezone;
		$value = self::sanitizeDate($value, $user);
		return DateTimeField::convertTimeZone($value, $timeZone, self::getDBTimeZone() );
	}

	/**
	 *
	 * @param mixed $time
	 * @param mixed $sourceTimeZoneName
	 * @param mixed $targetTimeZoneName
	 * @return DateTime
	 */
	public static function convertTimeZone($time, $sourceTimeZoneName, $targetTimeZoneName) {
		// TODO Caching is causing problem in getting the right date time format in Calendar module.
		// Need to figure out the root cause for the problem. Till then, disabling caching.
		//if(empty(self::$cache[$time][$targetTimeZoneName])) {
			// create datetime object for given time in source timezone
			// 引数は組み込み関数に渡すときと同じように文字列にする
			$sourceTimeZoneName = self::toStringArgument($sourceTimeZoneName);
			$targetTimeZoneName = self::toStringArgument($targetTimeZoneName);
			$sourceTimeZone = new DateTimeZone($sourceTimeZoneName);
			if($time == '24:00') $time = '00:00';
			$time = self::toStringArgument($time);
			// 日付・時刻が空の項目を ' ' でつないだ値（新規作成画面の date_start など）が来る。
			// PHP 8.5.13 からは空白だけの文字列を new DateTime() が「Empty string」の例外にするため、
			// それまでの PHP と同じく空文字（現在時刻）として扱う
			$dateTimeText = trim($time) === '' ? '' : $time;
			$myDateTime = new DateTime($dateTimeText, $sourceTimeZone);

			// convert this to target timezone using the DateTimeZone object
			$targetTimeZone = new DateTimeZone($targetTimeZoneName);
			$myDateTime->setTimeZone($targetTimeZone);
			self::$cache[$time][$targetTimeZoneName] = $myDateTime;
		//}
		$myDateTime = self::$cache[$time][$targetTimeZoneName];
		return $myDateTime;
	}

	/** Function to set timee values compatible to database (GMT)
	 * @param Users|null $user -- value :: Type Users
	 * @returns $insert_date -- insert_date :: Type string
	 * @return string
	 */
	function getDBInsertTimeValue($user = null) {
		global $log;
		$datetime = $this->getDateTimeString();
		$log->debug("Entering getDBInsertTimeValue(" . $datetime . ") method ...");
		$date = self::convertToDBTimeZone($datetime, $user);
		$log->debug("Exiting getDBInsertTimeValue method ...");
		return $date->format("H:i:s");
	}

	/**
	 * This function returns the date in user specified format.
	 * @global type $log
	 * @global Users $current_user
	 * @param Users|Users_Record_Model|null $user 使うのは time_zone・date_format プロパティだけ。空なら $current_user
	 * @return string
	 */
	function getDisplayDate( $user = null ) {
		global $log;
		$datetime = $this->getDateTimeString();
		$log->debug("Entering getDisplayDate(" . $datetime . ") method ...");

		$date_value = explode(' ',$datetime);
		if ($date_value[1] != '') {
			$date = self::convertToUserTimeZone($datetime, $user);
			$date_value = $date->format('Y-m-d');
		}

		$display_date = self::convertToUserFormat($date_value, $user);
		$log->debug("Exiting getDisplayDate method ...");
		return $display_date;
	}

	/**
	 * @param Users|Users_Record_Model|null $user 使うのは time_zone プロパティだけ。空なら $current_user
	 * @return string
	 */
	function getDisplayTime( $user = null ) {
		global $log;
		$datetime = $this->getDateTimeString();
		$log->debug("Entering getDisplayTime(" . $datetime . ") method ...");
		$date = self::convertToUserTimeZone($datetime, $user);
		$time = $date->format("H:i:s");
		$log->debug("Exiting getDisplayTime method ...");
		return $time;
	}
	/**
	 * @param Users|null $user
	 * @return string
	 */
	function getDisplayTimeWithoutSec( $user = null ) {
		global $log;
		$datetime = $this->getDateTimeString();
		$log->debug("Entering getDisplayTimeWithoutSec(" . $datetime . ") method ...");
		$date = self::convertToUserTimeZone($datetime, $user);
		$time = $date->format("H:i");
		$log->debug("Exiting getDisplayTimeWithoutSec method ...");
		return $time;
	}
    
     /**
      * @param Users|null $user
      * @return string
      */
     function getFullcalenderTime( $user = null ) {
		global $log;
		$datetime = $this->getDateTimeString();
		$log->debug("Entering getDisplayTime(" . $datetime . ") method ...");
		$date = self::convertToUserTimeZone($datetime, $user);
		$time = $date->format("H:i:s");
		$log->debug("Exiting getDisplayTime method ...");
        return $time;
	}

	/**
	 * @return string
	 */
	static function getDBTimeZone() {
		if(empty(self::$databaseTimeZone)) {
			$defaultTimeZone = date_default_timezone_get();
			if(empty($defaultTimeZone)) {
				$defaultTimeZone = 'UTC';
			}
			self::$databaseTimeZone = $defaultTimeZone;
		}
		return self::$databaseTimeZone;
	}

	/**
	 * @param Users|null $user
	 * @return string
	 */
	static function getPHPDateFormat( $user = null) {
		global $current_user;
		if(empty($user)) {
			$user = $current_user;
		}
		return str_replace(array('yyyy', 'mm','dd'), array('Y', 'm', 'd'), $user->date_format);
	}

	/**
	 * @param mixed $value
	 * @param Users|null $user
	 * @return mixed
	 */
	private static function sanitizeDate($value, $user) {
		global $current_user;
		if(empty($user)) {
			$user = $current_user;
		}

		$y = false;
		$m = false;
		$d = false;
		$time = false;

		if($user->date_format) {
			list($date, $time) = explode(' ', self::toStringArgument($value));
			if(!empty($date)) {
				switch ($user->date_format) {
					case 'mm.dd.yyyy': list($m, $d, $y) = explode('.', $date); break;
					case 'dd.mm.yyyy': list($d, $m, $y) = explode('.', $date); break;
					case 'dd/mm/yyyy': list($d, $m, $y) = explode('/', $date); break;
					case 'mm/dd/yyyy': list($d, $m, $y) = explode('/', $date); break;
					case 'mm-dd-yyyy': list($m, $d, $y) = explode('-', $date); break;
					case 'dd-mm-yyyy': list($d, $m, $y) = explode('-', $date); break;
				}
			}
			if ($y) {
				$value = "$y-$m-$d ".rtrim($time);
			}
		}
		return $value;
	}


}