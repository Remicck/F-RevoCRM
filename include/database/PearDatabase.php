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

require_once 'include/logging.php';
// ADOdb は composer の adodb/adodb-php を使う（以前は libraries/adodb_vtigerfix に同梱していた）
require_once dirname(__DIR__, 2) . '/vendor/adodb/adodb-php/adodb.inc.php';

$log = Logger::getLogger('VT');
$logsqltm = Logger::getLogger('SQLTIME');

// Callback class useful to convert PreparedStatement Question Marks to SQL value
// See function convertPS2Sql in PearDatabase below
class PreparedQMark2SqlValue {
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var int */
	public $ctr;
	/** @var array<mixed> */
	public $vals;

	// Constructor
	/**
	 * @param array<mixed> $vals
	 */
	function __construct($vals){
        $this->ctr = 0;
        $this->vals = $vals;
    }
    /**
     * @param array<int|string, string> $matches
     * @return mixed
     */
    function call($matches){
            /**
             * If ? is found as expected in regex used in function convert2sql
             * /('[^']*')|(\"[^\"]*\")|([?])/
             *
             */
            if($matches[3]=='?'){
                    $this->ctr++;
                    return $this->vals[$this->ctr-1];
            }else{
                    return $matches[0];
            }
    }
}

/**
 * Performance perference API
 */
@include_once('config.performance.php'); // Ignore warning if not present
class PerformancePrefs {
	/**
	 * Get performance parameter configured value or default one
	 * @template T
	 * @param string $key
	 * @param T $defvalue
	 * @return scalar|T
	 */
	static function get($key, $defvalue=false) {
		global $PERFORMANCE_CONFIG;
		/** @var array<string, scalar>|null $PERFORMANCE_CONFIG config.performance.php で定義（値は bool・int） */
		if(isset($PERFORMANCE_CONFIG)){
			if(isset($PERFORMANCE_CONFIG[$key])) {
				return $PERFORMANCE_CONFIG[$key];
			}
		}
		return $defvalue;
	}
	/**
	 * Get boolean value
	 * @param string $key
	 * @param bool $defvalue
	 * @return scalar config.performance.php の値をそのまま返す（bool に変換しない）
	 */
	static function getBoolean($key, $defvalue=false) {
		return self::get($key, $defvalue);
	}
	/**
	 * Get Integer value
	 * @param string $key
	 * @param int|false $defvalue
	 * @return int
	 */
	static function getInteger($key, $defvalue=false) {
		return intval(self::get($key, $defvalue));
	}
}

class PearDatabase{
    /** @var ADOConnection|false|null ADONewConnection() は失敗すると false を返す。disconnect() で unset される */
    var $database = null;
    /** @var bool */
    var $dieOnError = false;
    /** @var string|null */
    var $dbType = null;
    /** @var string|null */
    var $dbHostName = null;
    /** @var string|null */
    var $dbName = null;
    /** @var array<string, mixed>|null */
    var $dbOptions = null;
    /** @var string|null */
    var $userName=null;
    /** @var string|null */
    var $userPassword=null;
    /** @var int */
    var $query_time = 0;
    /** @var Logger|null */
    var $log = null;
    /** @var int */
    var $lastmysqlrow = -1;
    /** @var bool */
    var $enableSQLlog = false;
    /** @var bool */
    var $continueInstallOnError = true;

    // If you want to avoid executing PreparedStatement, set this to true
    // PreparedStatement will be converted to normal SQL statement for execution
	/** @var bool */
	var $avoidPreparedSql = false;

	/**
	 * Performance tunning parameters (can be configured through performance.prefs.php)
	 * See the constructor for initialization
	 * @var scalar config.performance.php の DB_DEFAULT_CHARSET_UTF8 の値（PerformancePrefs::getBoolean() は変換しない）
	 */
	var $isdb_default_utf8_charset = false;

	/**
	 * Manage instance usage of this class
	 * @return PearDatabase
	 */
	static function &getInstance() {
		global $adb, $log;

		if(!isset($adb)) {
			$adb = new self();
		}
		return $adb;
	}
	// END

    /**
     * 接続（ADOConnection）を返す。
     * 未接続（connect() の失敗・disconnect() の後）のときは、元のコードでメソッドを呼んだときと同じく Error を投げる
     * @return ADOConnection
     */
    private function getConnection() {
        if (!($this->database instanceof ADOConnection)) {
            throw new Error('Call to a member function on ' . gettype($this->database) . ' (PearDatabase is not connected)');
        }
        return $this->database;
    }

    /**
     * ログ出力先を返す。コンストラクタを通らずに作られた（$log が null の）ときは、元のコードと同じく Error を投げる
     * @return Logger
     */
    private function getLogger() {
        if ($this->log === null) {
            throw new Error('Call to a member function on null (PearDatabase::$log is not set)');
        }
        return $this->log;
    }

    /**
     * @return bool
     */
    function isMySQL() { return (stripos((string) $this->dbType ,'mysql') === 0);}
    /**
     * @return bool
     */
    function isOracle() { return $this->dbType=='oci8'; }
    /**
     * @return bool
     */
    function isPostgres() { return $this->dbType=='pgsql'; }

    /**
     * @template T of array<mixed>|scalar|null
     * @param T $msg
     * @return T
     */
    function println($msg)
    {
		require_once('include/logging.php');
		$log1 = Logger::getLogger('VT');
		if(is_array($msg)) {
		    $log1->info("PearDatabse ->".print_r($msg,true));
		} else {
		    $log1->info("PearDatabase ->".$msg);
		}
		return $msg;
    }

    /**
     * @param bool $value
     * @return void
     */
    function setDieOnError($value){	 $this->dieOnError = $value; }
    /**
     * @param string|null $type
     * @return void
     */
    function setDatabaseType($type){ $this->dbType = $type; }
    /**
     * @param string|null $name
     * @return void
     */
    function setUserName($name){ $this->userName = $name; }

    /**
     * @param string $name
     * @param mixed $value
     * @return void
     */
    function setOption($name, $value){
		if(isset($this->dbOptions)) $this->dbOptions[$name] = $value;
		if(isset($this->database)) $this->getConnection()->setOption($name, $value);
    }

    /**
     * @param string|null $pass
     * @return void
     */
    function setUserPassword($pass){ $this->userPassword = $pass; }
    /**
     * @param string|null $db
     * @return void
     */
    function setDatabaseName($db){ $this->dbName = $db;	}
    /**
     * @param string|null $host
     * @return void
     */
    function setDatabaseHost($host){ $this->dbHostName = $host;	}

    /**
     * @return string
     */
    function getDataSourceName(){
		return 	$this->dbType. "://".$this->userName.":".$this->userPassword."@". $this->dbHostName . "/". $this->dbName;
    }

	/**
	 * @return void
	 */
	function startTransaction() {
		/* Restore php_mysql based behavior */
		if ($this->database) $this->database->Execute('SET AUTOCOMMIT=1'); 
    }

	/**
	 * @return void
	 */
	function completeTransaction() {
		/* Restore php_mysql based behaviour */	
    }

    /**
     * @return bool
     */
    function hasFailedTransaction(){ return $this->getConnection()->HasFailedTrans();   }

    /**
     * @param string $msg
     * @param bool $dieOnError
     * @return bool
     */
    function checkError($msg='', $dieOnError=false) {
		if($this->dieOnError || $dieOnError) {
			$bt = debug_backtrace();
			$ut = array();
			foreach ($bt as $t) {
				$ut[] = array('file'=>$t['file'] ?? null,'line'=>$t['line'] ?? null,'function'=>$t['function']);
			}
			echo '<pre>';
			var_export($ut);
			echo '</pre>';
		    $this->println("ADODB error ".$msg."->[".$this->getConnection()->ErrorNo()."]".$this->getConnection()->ErrorMsg());
		    die ($msg."ADODB error ".$msg."->".$this->getConnection()->ErrorMsg());
		} else {
		    $this->println("ADODB error ".$msg."->[".$this->getConnection()->ErrorNo()."]".$this->getConnection()->ErrorMsg());
		}
		return false;
    }

    /**
     * @param array<int|string, string|null>|false|null $arr
     * @return ($arr is array ? array<int|string, string|null> : ($arr is false ? false : null))
     */
    function change_key_case($arr) {
		return is_array($arr)?array_change_key_case($arr):$arr;
    }

    /** @var mixed 未使用 */
    var $req_flist;
    /**
     * @return void
     */
    function checkConnection(){
		global $log;

		if(!isset($this->database)) {
		    $this->println("TRANS creating new connection");
		    $this->connect(false);
		} else {
		    //$this->println("checkconnect using old connection");
		}
    }

	/**
	 * SQL のパラメータを implode() と同じ規則で文字列にする（ログ用）。
	 * パラメータは flatten_array() の後なので配列は含まない。文字列にできない値は implode() と同じく Error にする
	 * @param mixed $value
	 * @return string
	 */
	public static function paramToString($value) {
		if ($value === null || is_scalar($value) || $value instanceof Stringable) {
			return (string) $value;
		}
		throw new Error((is_object($value) ? 'Object of class '.get_class($value) : ucfirst(gettype($value))).' could not be converted to string');
	}

	/* SQLTime logging */
	/** @var int|false getUniqueID() で採番したログ ID。未採番のときは false */
	protected $logSqlTimingID = false;
	/**
	 * @param float $startat
	 * @param float $endat
	 * @param string|null $sql
	 * @param array<mixed>|false|null $params
	 * @return void
	 */
	function logSqlTiming($startat, $endat, $sql, $params=false) {
        if(!PerformancePrefs::getBoolean('SQL_LOG_INCLUDE_CALLER', false)) {
        	return;
        }

		$today  = date('Y-m-d H:i:s'); $logtable = 'vtiger_sqltimelog';
		$logsql = 'INSERT INTO '.$logtable.'(id, type, started, ended, data, loggedon) VALUES (?,?,?,?,?,?)';

		if ($this->logSqlTimingID === false) {
			$this->logSqlTimingID = $this->getUniqueID($logtable);

			$type = (php_sapi_name() == 'cli') ? 'CLI' : 'REQ';
			$data = '';
			if (isset($_SERVER['REQUEST_METHOD'])) {
				/** @var string $uri */
				$uri  = $_SERVER['REQUEST_URI'];
				$qmarkIndex = strpos($uri, '?');
				if ($qmarkIndex !== false) $uri = substr($uri, 0, $qmarkIndex);
				$data = $uri . '?'. http_build_query($_SERVER['REQUEST_METHOD'] == 'GET'? $_GET:$_POST);
			} else if ($argv) {
				$data = implode(' ', $argv);
			}

			$this->getConnection()->Execute($logsql, array($this->logSqlTimingID, $type, NULL, NULL, $data, $today));
		}

		$type = 'SQL';
		$data = trim((string) $sql);
		if (is_array($params) && !empty($params)) {
			// 値は implode() と同じ規則で文字列にする
			$data .= "\n[" . implode(",", array_map(array('PearDatabase', 'paramToString'), $params)) . "]";
		}
		$this->getConnection()->Execute($logsql, array($this->logSqlTimingID, $type, $startat, $endat, $data, $today));

		$type = 'CALLERS';
		$data = array();
		$callers = debug_backtrace();
		for ($calleridx = 0, $callerscount = count($callers); $calleridx < $callerscount; ++$calleridx) {
			if ($calleridx == 0) {
				continue;
			}
			$callerfunc = '';
			if ($calleridx < $callerscount) {
				$callerfunc = $callers[$calleridx+1]['function'] ?? null;
				if (!empty($callerfunc)) $callerfunc = " ($callerfunc) ";
			}
			$data[] = "CALLER: (" . ($callers[$calleridx]['line'] ?? '') . ') ' . ($callers[$calleridx]['file'] ?? '') . $callerfunc;
		}
		$this->getConnection()->Execute($logsql, array($this->logSqlTimingID, $type, NULL, NULL, implode("\n", $data), $today));
	}

	/**
	 * Execute SET NAMES UTF-8 on the connection based on configuration.
	 * @param bool $force
	 * @return void
	 */
	function executeSetNamesUTF8SQL($force = false) {
		global $default_charset;
		static $DEFAULTCHARSET = null;
		if ($DEFAULTCHARSET === null) $DEFAULTCHARSET = strtoupper($default_charset);
		
		// Performance Tuning: If database default charset is UTF-8, we don't need this
		if($DEFAULTCHARSET == 'UTF-8' && ($force || !$this->isdb_default_utf8_charset)) {

			$sql_start_time = microtime(true);

			$setnameSql = "SET NAMES utf8mb4 COLLATE utf8mb4_general_ci";
			$this->getConnection()->Execute($setnameSql);
			$this->logSqlTiming($sql_start_time, microtime(true), $setnameSql);
		}

		// Ensure sql_mode is friendly
		$this->getConnection()->Execute("SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION'");
	}

	/**
	 * Execute query in a batch.
	 *
	 * For example:
	 * INSERT INTO TABLE1 VALUES (a,b);
	 * INSERT INTO TABLE1 VALUES (c,d);
	 *
	 * like: INSERT INTO TABLE1 VALUES (a,b), (c,d)
	 * @param string $prefixsql
	 * @param array<string>|string $valuearray
	 * @return void
	 */
	function query_batch($prefixsql, $valuearray) {
		if(PerformancePrefs::getBoolean('ALLOW_SQL_QUERY_BATCH')) {
			$sql = $prefixsql;
			$suffixsql = is_array($valuearray) ? implode(',', $valuearray) : $valuearray;
			$this->query($prefixsql . $suffixsql);
		} else {
			if(is_array($valuearray) && !empty($valuearray)) {
				foreach($valuearray as $suffixsql) {
					$this->query($prefixsql . $suffixsql);
				}
			}
		}
	}

    /**
     * @param bool $dieOnError
     * @param string $msg
     * @param string $sql
     * @return ADORecordSet|ADORecordSet_empty|false SELECT 以外（INSERT・UPDATE など）は ADORecordSet_empty、失敗すると false
     */
    function query($sql, $dieOnError=false, $msg='')
    {
	global $log, $default_charset;

	$log->debug('query being executed : '.$sql);
	$this->checkConnection();

	$this->executeSetNamesUTF8SQL();

	$sql_start_time = microtime(true);
	/** @var ADORecordSet|ADORecordSet_empty|false $result ADOConnection::_Execute() は SELECT 以外で ADORecordSet_empty を返す（PHPDoc は ADORecordSet|bool） */
	$result = & $this->getConnection()->Execute($sql);
	$this->logSqlTiming($sql_start_time, microtime(true), $sql);

	$this->lastmysqlrow = -1;
	if(!$result)$this->checkError($msg.' Query Failed:' . $sql . '::', $dieOnError);

	return $result;
    }


	/**
	 * Convert PreparedStatement to SQL statement
	 * @param string $ps
	 * @param array<mixed>|null $vals
	 * @return string|null preg_replace_callback() が失敗すると null
	 */
	function convert2Sql($ps, $vals) {
		if(empty($vals)) { return $ps; }
		// TODO: Checks need to be added array out of bounds situations
		for($index = 0; $index < count($vals); $index++) {
            // Package import pushes data after XML parsing, so type-cast it
            if($vals[$index] instanceof SimpleXMLElement) {
                $vals[$index] = (string) $vals[$index];
            }
			if(is_string($vals[$index])) {
				if($vals[$index] == '') {
					$vals[$index] = $this->getConnection()->Quote($vals[$index]);
				}
				else {
					$vals[$index] = "'".$this->sql_escape_string($vals[$index]). "'";
				}
			}
			if($vals[$index] === null) {
				$vals[$index] = "NULL";
			}
		}
		$sql = preg_replace_callback("/('[^']*')|(\"[^\"]*\")|([?])/", array(new PreparedQMark2SqlValue($vals),"call"), $ps);
		return $sql;
	}

  	/* ADODB prepared statement Execution
   	* @param $sql -- Prepared sql statement
   	* @param $params -- Parameters for the prepared statement
   	* @param $dieOnError -- Set to true, when query execution fails
   	* @param $msg -- Error message on query execution failure
   	*/
	/**
	 * @param string $sql
	 * @param array<mixed>|''|false|null $params 入れ子の配列も可（flatten_array() で平らにする。''・false は null と同じくパラメータ無し）
	 * @param bool $dieOnError
	 * @param string $msg
	 * @return ADORecordSet|ADORecordSet_empty|false SELECT 以外（INSERT・UPDATE など）は ADORecordSet_empty、失敗すると false
	 */
	function pquery($sql, $params=array(), $dieOnError=false, $msg='') {
		global $log, $default_charset;
		$log->debug('Prepared sql query being executed : '.$sql);
		$this->checkConnection();

		$this->executeSetNamesUTF8SQL();

		$sql_start_time = microtime(true);
		$params = $this->flatten_array($params);
		if (is_array($params) && count($params) > 0) {
			// 値は implode() と同じ規則で文字列にする（flatten_array() の後なので配列は含まない）
			$log->debug('Prepared sql query parameters : [' . implode(",", array_map(array('PearDatabase', 'paramToString'), $params)) . ']');
		}

		if($this->avoidPreparedSql || empty($params)) {
			$sql = $this->convert2Sql($sql, $params);
			/** @var ADORecordSet|ADORecordSet_empty|false $result ADOConnection::_Execute() は SELECT 以外で ADORecordSet_empty を返す（PHPDoc は ADORecordSet|bool） */
			// convert2Sql() が null を返したときは、組み込み関数と同じく空文字として渡す
			$result = $this->getConnection()->Execute((string) $sql);
		} else {
			/** @var ADORecordSet|ADORecordSet_empty|false $result ADOConnection::_Execute() は SELECT 以外で ADORecordSet_empty を返す（PHPDoc は ADORecordSet|bool） */
			$result = $this->getConnection()->Execute($sql, $params);
		}
		$sql_end_time = microtime(true);
		$this->logSqlTiming($sql_start_time, $sql_end_time, $sql, $params);

		$this->lastmysqlrow = -1;
		if(!$result)$this->checkError($msg.' Query Failed:' . $sql . '::', $dieOnError);

		return $result;
	}

	/**
	 * Flatten the composite array into single value.
	 * Example:
	 * $input = array(10, 20, array(30, 40), array('key1' => '50', 'key2'=>array(60), 70));
	 * returns array(10, 20, 30, 40, 50, 60, 70);
	 * @param array<mixed>|''|false|null $input ''・false は null と同じく空として扱う（== null）
	 * @param array<mixed>|null $output
	 * @return ($output is array ? array<mixed> : array<mixed>|null) $input と $output がともに空のときは null
	 */
	function flatten_array($input, $output=null) {
		if($input == null) return $output;
		if($output === null) $output = array();
		foreach($input as $value) {
			if(is_array($value)) {
				$output = $this->flatten_array($value, $output);
			} else {
				array_push($output, $value);
			}
		}
		return $output;
	}

    /**
     * @param bool $is_string
     * @return string|null
     */
    function getEmptyBlob($is_string=true)
    {
	//if(dbType=="oci8") return 'empty_blob()';
	//else return 'null';
	if ($is_string) return 'null';
	return null;
    }

    /**
     * @param string $tablename
     * @param string $colname
     * @param int|string $id 更新対象の行を指す WHERE 句（例: "attachmentsid=1"）
     * @param string|null $data プレースホルダで渡すので、null は NULL として保存される
     * @return mixed ADOConnection::UpdateBlob() の戻り値（実行結果）
     */
    function updateBlob($tablename, $colname, $id, $data)
    {
	$this->println("updateBlob t=".$tablename." c=".$colname." id=".$id);
	$this->checkConnection();
	$this->executeSetNamesUTF8SQL();

	$sql_start_time = microtime(true);
	$result = $this->getConnection()->UpdateBlob($tablename, $colname, $data, $id);
	$this->logSqlTiming($sql_start_time, microtime(true), "Update Blob $tablename, $colname, $id");

	$this->println("updateBlob t=".$tablename." c=".$colname." id=".$id." status=".$result);
	return $result;
    }

    /**
     * @param string $tablename
     * @param string $colname
     * @param int|string $id 更新対象の行を指す WHERE 句
     * @param string $filename
     * @return mixed ADOConnection::UpdateBlobFile() の戻り値（実行結果）
     */
    function updateBlobFile($tablename, $colname, $id, $filename)
    {
	$this->println("updateBlobFile t=".$tablename." c=".$colname." id=".$id." f=".$filename);
	$this->checkConnection();
	$this->executeSetNamesUTF8SQL();

	$sql_start_time = microtime(true);
	$result = $this->getConnection()->UpdateBlobFile($tablename, $colname, $filename, $id);
	$this->logSqlTiming($sql_start_time, microtime(true), "Update Blob $tablename, $colname, $id");

	$this->println("updateBlobFile t=".$tablename." c=".$colname." id=".$id." f=".$filename." status=".$result);
	return $result;
    }

    /**
     * @param float|int|string $start
     * @param int|string $count
     * @param bool $dieOnError
     * @param string $msg
     * @param string $sql
     * @return ADORecordSet|ADORecordSet_empty|false
     */
    function limitQuery($sql,$start,$count, $dieOnError=false, $msg='')
    {
	global $log;
	//$this->println("ADODB limitQuery sql=".$sql." st=".$start." co=".$count);
	$log->debug(' limitQuery sql = '.$sql .' st = '.$start .' co = '.$count);
	$this->checkConnection();

	$this->executeSetNamesUTF8SQL();

	$sql_start_time = microtime(true);
	/** @var ADORecordSet|ADORecordSet_empty|false $result 内部で Execute() するため失敗すると false（PHPDoc は ADORecordSet） */
	// SelectLimit() は件数・開始位置を最初に (int) にするため、同じ変換をしてから渡す
	$result =& $this->getConnection()->SelectLimit($sql,(int) $count,(int) $start);
	$this->logSqlTiming($sql_start_time, microtime(true), "$sql LIMIT $count, $start");

	if(!$result) $this->checkError($msg.' Limit Query Failed:' . $sql . '::', $dieOnError);
	return $result;
    }

    /**
     * @param string $sql
     * @param bool $dieOnError
     * @param string $msg
     * @return string|false|null 1 行目の 1 列目の値。行が無いときは false（ADOConnection::GetOne()）
     */
    function getOne($sql, $dieOnError=false, $msg='')
    {
	$this->println("ADODB getOne sql=".$sql);
	$this->checkConnection();

	$this->executeSetNamesUTF8SQL();

	$sql_start_time = microtime(true);
	/** @var string|false|null $result mysqli は値を文字列（NULL は null）で返す。行が無いときは false */
	$result =& $this->getConnection()->GetOne($sql);
	$this->logSqlTiming($sql_start_time, microtime(true), "$sql GetONE");

	if(!$result) $this->checkError($msg.' Get one Query Failed:' . $sql . '::', $dieOnError);
	return $result;
    }

    /**
     * @template TResult of ADORecordSet|ADORecordSet_empty|false|null
     * @param TResult $result
     * @return list<ADOFieldObject>|0
     */
    function getFieldsDefinition(&$result)
    {
	//$this->println("ADODB getFieldsArray");
	$field_array = array();
	if(! isset($result) || empty($result))
	{
		return 0;
	}

	if (!($result instanceof ADORecordSet))
	{
		// ADORecordSet_empty（SELECT 以外の結果）は列が無い（FieldCount() が 0）ので、空の配列を返す
		return $field_array;
	}
	$i = 0;
	$n = $result->FieldCount();
	while ($i < $n)
	{
		$meta = $result->FetchField($i);
		if (!$meta)
		{
			return 0;
		}
		array_push($field_array,$meta);
		$i++;
	}

	//$this->println($field_array);
	return $field_array;
    }

    /**
     * @template TResult of ADORecordSet|ADORecordSet_empty|false|null
     * @param TResult $result
     * @return list<string>|0
     */
    function getFieldsArray(&$result)
    {
	//$this->println("ADODB getFieldsArray");
	$field_array = array();
	if(! isset($result) || empty($result))
	{
	    return 0;
	}

	if (!($result instanceof ADORecordSet))
	{
		// ADORecordSet_empty（SELECT 以外の結果）は列が無い（FieldCount() が 0）ので、空の配列を返す
		return $field_array;
	}
	$i = 0;
	$n = $result->FieldCount();
	while ($i < $n)
	{
	    $meta = $result->FetchField($i);
	    if (!$meta)
	    {
		return 0;
	    }
	    array_push($field_array,$meta->name);
	    $i++;
	}

	//$this->println($field_array);
	return $field_array;
    }

    /**
     * @template TResult of ADORecordSet|ADORecordSet_empty|false|''|null
     * @param TResult $result
     * @return (TResult is ADORecordSet|ADORecordSet_empty ? int : null) 結果が空（false など）のときは null
     */
    function getRowCount(&$result){
		global $log;
		$rows = null;
		if(isset($result) && !empty($result))
		    $rows= $result->RecordCount();
		return $rows;
    }

    /* ADODB newly added. replacement for mysql_num_rows */
    /**
     * @template TResult of ADORecordSet|ADORecordSet_empty|false|''|null
     * @param TResult $result
     * @return (TResult is ADORecordSet|ADORecordSet_empty ? int : null) 結果が空（false など）のときは null
     */
    function num_rows(&$result) {
		return $this->getRowCount($result);
    }

    /* ADODB newly added. replacement form mysql_num_fields */
    /**
     * @template TResult of ADORecordSet|ADORecordSet_empty|false
     * @param TResult $result
     * @return int
     */
    function num_fields(&$result) {
		if ($result === false) {
			// 元のコードと同じく、結果が無いときはメソッド呼び出しの失敗として Error を投げる
			throw new Error('Call to a member function FieldCount() on bool');
		}
		return $result->FieldCount();
    }

    /* ADODB newly added. replacement for mysql_fetch_array() */
    /**
     * @template TResult of ADORecordSet|ADORecordSet_empty|false|null
     * @param TResult $result
     * @return array<int|string, string|null>|false|null 行が無いときは null
     */
    function fetch_array(&$result) {
		if(!$result || $result->EOF) {
		    //$this->println("ADODB fetch_array return null");
		    return NULL;
		}
		/** @var array<int|string, string|null>|false $arr mysqli は値を文字列（NULL は null）で返す */
		$arr = $result->FetchRow();
        if(is_array($arr))
			$arr = array_map('to_html', $arr);
        return $this->change_key_case($arr);
    }

    ## adds new functions to the PearDatabase class to come around the whole
    ## broken query_result() idea
    ## Code-Contribution given by weigelt@metux.de - Starts
    /**
     * @param string $query
     * @return array<int|string, string|null>|false|null
     */
    function run_query_record_html($query) {
	    if (!is_array($rec = $this->run_query_record($query)))
	    	return $rec;
	    $r = null;
	    foreach ($rec as $walk => $cur)
	    	$r[$walk] = to_html($cur);
	    return $r;
    }

    /**
     * @param mixed $data 値、または array{type: string, value: mixed}
     * @return string
     */
    function sql_quote($data) {
		if (is_array($data)) {
			switch($cur = $data['type']) {
			case 'text':
			case 'numeric':
			case 'integer':
			case 'oid':
				return $this->quote($data['value']);
			case 'timestamp':
				return $this->formatDate($data['value']);
			default:
				throw new Exception("unhandled type: ".serialize($cur));
			}
		} else
			return $this->quote($data);
    }

    /**
     * @param string $table
     * @param mixed $data 配列でなければ例外
     * @return string
     */
    function sql_insert_data($table, $data) {
		if (!$table)
			throw new Exception("missing table name");
		if (!is_array($data))
			throw new Exception("data must be an array");
		if (!count($data))
	    	throw new Exception("no data given");

		$sql_fields = '';
		$sql_data = '';
		foreach($data as $walk => $cur) {
			$sql_fields .= ($sql_fields?',':'').$walk;
			$sql_data   .= ($sql_data?',':'').$this->sql_quote($cur);
		}
		return 'INSERT INTO '.$table.' ('.$sql_fields.') VALUES ('.$sql_data.')';
    }

    /**
     * @param string $table
     * @param array<string, mixed> $data
     * @return void
     */
    function run_insert_data($table,$data) {
	    $query = $this->sql_insert_data($table,$data);
	    $res = $this->query($query);
	    $this->query("commit;");
    }

    /**
     * @param string $query
     * @return array<int|string, string|null>|false|null
     */
    function run_query_record($query) {
	    $result = $this->query($query);
	    if (!$result)
	    	return null;
	    /** @var array<int|string, string|null>|false $res mysqli は値を文字列（NULL は null）で返す */
	    $res = $result->FetchRow();
	    $rowdata = $this->change_key_case($res);
	    return $rowdata;
    }

    /**
     * @param string $query
     * @return array<int, array<int|string, string|null>|false|null>
     */
    function run_query_allrecords($query) {
	    $result = $this->query($query);
	    $records = array();
	    if ($result === false) {
	    	// 失敗したときは件数が null のためループに入らない
	    	return $records;
	    }
	    $sz = $this->num_rows($result);
	    for ($i=0; $i<$sz; $i++) {
		    /** @var array<int|string, string|null>|false $row mysqli は値を文字列（NULL は null）で返す */
		    $row = $result->FetchRow();
			$records[$i] = $this->change_key_case($row);
	    }
	    return $records;
    }

    /**
     * @param string $query
     * @param int|string $field
     * @return string|null
     */
    function run_query_field($query,$field='') {
	    $rowdata = $this->run_query_record($query);
	    if($field != '')
	    	return is_array($rowdata) ? $rowdata[$field] : null;
	    if (!is_array($rowdata)) {
	    	// 元のコードと同じく、行が無いときは array_shift() の引数の型の誤りとして TypeError を投げる
	    	throw new TypeError('array_shift(): Argument #1 ($array) must be of type array, ' . gettype($rowdata) . ' given');
	    }
	    return array_shift($rowdata);
    }

    /**
     * @param string $query
     * @param int|string $field
     * @return void
     */
    function run_query_list($query,$field){
	    $records = $this->run_query_allrecords($query);
	    foreach($records as $walk => $cur)
			$list[] = is_array($cur) ? $cur[$field] : null;
    }

    /**
     * @param string $query
     * @param int|string $field
     * @return string|null
     */
    function run_query_field_html($query,$field){
	    return to_html($this->run_query_field($query,$field));
    }

    /**
     * @param ADORecordSet|ADORecordSet_empty $result
     * @return array<int|string, string|null>|false
     */
    function result_get_next_record($result){
	    /** @var array<int|string, string|null>|false $row mysqli は値を文字列（NULL は null）で返す */
	    $row = $result->FetchRow();
	    return $this->change_key_case($row);
    }

    // create an IN expression from an array/list
    /**
     * @param mixed $a 配列でなければ例外
     * @return string
     */
    function sql_expr_datalist($a) {
	    if (!is_array($a))
	    	throw new Exception("not an array");
	    if (!count($a))
	    	throw new Exception("empty arrays not allowed");

	    $l = '';
	    foreach($a as $walk => $cur)
	    	$l .= ($l?',':'').$this->quote($cur);
	    return ' ( '.$l.' ) ';
    }

    // create an IN expression from an record list, take $field within each record
    /**
     * @param mixed $a レコード（配列）の配列。配列でなければ例外
     * @param int|string $field
     * @return string
     */
    function sql_expr_datalist_from_records($a,$field) {
	    if (!is_array($a))
	    	throw new Exception("not an array");
	    if (!$field)
	    	throw new Exception("missing field");
	    if (!count($a))
	    	throw new Exception("empty arrays not allowed");

	    $l = '';
	    foreach($a as $walk => $cur)
	    	$l .= ($l?',':'').$this->quote($cur[$field]);

	    return ' ( '.$l.' ) ';
    }

    /**
     * @param array<string> $list
     * @return string
     */
    function sql_concat($list) {
	    switch ($this->dbType) {
		    case 'mysql':
			    return 'concat('.implode(',',$list).')';
                    case 'mysqli':
                            return 'concat('.implode(',',$list).')';
		    case 'pgsql':
			    return '('.implode('||',$list).')';
		    default:
			    throw new Exception("unsupported dbtype \"".$this->dbType."\"");
	    }
    }
    ## Code-Contribution given by weigelt@metux.de - Ends

    /* ADODB newly added. replacement for mysql_result() */
    /**
     * @template TResult of ADORecordSet|ADORecordSet_empty|false|''|null
     * @param TResult $result
     * @param int|numeric-string $row
     * @param int|string|null $col null は '' のキーとして扱われ、その列が無ければ null を返す
     * @return string|null
     */
    function query_result(&$result, $row, $col=0) {
		if (!is_object($result))
	                throw new Exception("result is not an object");
		if (!($result instanceof ADORecordSet)) {
			// ADORecordSet_empty（SELECT 以外の結果）には Move() が無い。元のコードと同じく Error を投げる
			throw new Error('Call to undefined method ' . get_class($result) . '::Move()');
		}
		$result->Move($row);
		/** @var array<int|string, string|null>|false $fetched mysqli は値を文字列（NULL は null）で返す */
		$fetched = $result->FetchRow();
		$rowdata = $this->change_key_case($fetched);
		if (!$rowdata) return null;
		//$this->println($rowdata);
		//Commented strip_selected_tags and added to_html function for HTML tags vulnerability
		if($col == 'fieldlabel') $coldata = $rowdata[$col];
		else $coldata = isset($rowdata[$col]) ? to_html($rowdata[$col]) : null;
		return $coldata;
    }

	// Function to get particular row from the query result
	/**
	 * @template TResult of ADORecordSet|ADORecordSet_empty|false|''|null
	 * @param TResult $result
	 * @param int|numeric-string $row
	 * @return array<int|string, string|null>|false 行が無いときは false
	 */
	function query_result_rowdata(&$result, $row=0) {
		if (!is_object($result))
                throw new Exception("result is not an object");
		if (!($result instanceof ADORecordSet)) {
			// ADORecordSet_empty（SELECT 以外の結果）には Move() が無い。元のコードと同じく Error を投げる
			throw new Error('Call to undefined method ' . get_class($result) . '::Move()');
		}
		$result->Move($row);
		/** @var array<int|string, string|null>|false $fetched mysqli は値を文字列（NULL は null）で返す */
		$fetched = $result->FetchRow();
		$rowdata = $this->change_key_case($fetched);
		if (!is_array($rowdata)) {
			// 行が無いときは false をそのまま返す
			return $rowdata;
		}

		foreach($rowdata as $col => $coldata) {
			if($col != 'fieldlabel')
				$rowdata[$col] = to_html($coldata);
		}
		return $rowdata;
	}

	/**
	 * Get an array representing a row in the result set
	 * Unlike it's non raw siblings this method will not escape
	 * html entities in return strings.
	 *
	 * The case of all the field names is converted to lower case.
	 * as with the other methods.
	 *
	 * @template TResult of ADORecordSet|ADORecordSet_empty|false|''|null
	 * @param TResult $result
	 * @param int|numeric-string $row The row number to fetch. It's default value is 0
	 * @return array<int|string, string|null>|false 行が無いときは false
	 */
	function raw_query_result_rowdata(&$result, $row=0) {
		if (!is_object($result))
                throw new Exception("result is not an object");
		if (!($result instanceof ADORecordSet)) {
			// ADORecordSet_empty（SELECT 以外の結果）には Move() が無い。元のコードと同じく Error を投げる
			throw new Error('Call to undefined method ' . get_class($result) . '::Move()');
		}
		$result->Move($row);
		/** @var array<int|string, string|null>|false $fetched mysqli は値を文字列（NULL は null）で返す */
		$fetched = $result->FetchRow();
		$rowdata = $this->change_key_case($fetched);
		return $rowdata;
	}



    /**
     * @param mixed $result 使っていない（直前の更新の件数を接続から取る）
     * @return int|false
     */
    function getAffectedRowCount(&$result){
		global $log;
		$log->debug('getAffectedRowCount');
		$rows =$this->getConnection()->Affected_Rows();
		$log->debug('getAffectedRowCount rows = '.$rows);
		return $rows;
    }

    /**
     * @param string $sql
     * @param bool $dieOnError
     * @param string $msg
     * @param bool $encode
     * @return ADORecordSet|ADORecordSet_empty|false|'' ちょうど 1 行でなければ ''
     */
    function requireSingleResult($sql, $dieOnError=false,$msg='', $encode=true) {
		$result = $this->query($sql, $dieOnError, $msg);

		if($this->getRowCount($result ) == 1)
	    	return $result;
		$this->getLogger()->error('Rows Returned:'. $this->getRowCount($result) .' More than 1 row returned for '. $sql);
		return '';
    }
	/* function which extends requireSingleResult api to execute prepared statment
	 */

    /**
     * @param string $sql
     * @param array<mixed>|null $params pquery() と同じ
     * @param bool $dieOnError
     * @param string $msg
     * @param bool $encode
     * @return ADORecordSet|ADORecordSet_empty|false|'' ちょうど 1 行でなければ ''
     */
    function requirePsSingleResult($sql, $params, $dieOnError=false,$msg='', $encode=true) {
		$result = $this->pquery($sql, $params, $dieOnError, $msg);

		if($this->getRowCount($result ) == 1)
	    	return $result;
		$this->getLogger()->error('Rows Returned:'. $this->getRowCount($result) .' More than 1 row returned for '. $sql);
		return '';
    }

    /**
     * @template TResult of ADORecordSet|ADORecordSet_empty|false
     * @param TResult $result
     * @param int $rowNum
     * @param bool $encode
     * @return array<int|string, string|null>|false|null 行が無いときは null
     */
    function fetchByAssoc(&$result, $rowNum = -1, $encode=true) {
		if (!$result) {
			// 元のコードと同じく、結果が無いときはメソッド呼び出しの失敗として Error を投げる
			throw new Error('Call to a member function GetRowAssoc() on ' . gettype($result));
		}
		// ADORecordSet_empty（SELECT 以外の結果）は常に EOF
		if($result->EOF || !($result instanceof ADORecordSet)) {
		    $this->println("ADODB fetchByAssoc return null");
		    return NULL;
		}
		if($rowNum < 0) {
		    /** @var array<int|string, string|null>|false $assoc mysqli は値を文字列（NULL は null）で返す */
		    $assoc = $result->GetRowAssoc(false);
		    $row = $this->change_key_case($assoc);
		    $result->MoveNext();
		    if($encode&& is_array($row))
				return array_map('to_html', $row);
		    return $row;
		}

		if($this->getRowCount($result) > $rowNum) {
		    $result->Move($rowNum);
		}
		$this->lastmysqlrow = $rowNum;
		/** @var array<int|string, string|null>|false $assoc mysqli は値を文字列（NULL は null）で返す */
		$assoc = $result->GetRowAssoc(false);
		$row = $this->change_key_case($assoc);
		$result->MoveNext();
		$this->println($row);

		if($encode&& is_array($row))
			return array_map('to_html', $row);
		return $row;
    }

    /**
     * @template TResult of ADORecordSet|ADORecordSet_empty|false|null
     * @param TResult $result
     * @param bool $encode
     * @return array<int|string, string|null>|false|null
     */
    function getNextRow(&$result, $encode=true){
		global $log;
		$log->info('getNextRow');
		if(isset($result)){
			if ($result === false) {
				// 元のコードと同じく、結果が無いときはメソッド呼び出しの失敗として Error を投げる
				throw new Error('Call to a member function FetchRow() on bool');
			}
	    	/** @var array<int|string, string|null>|false $fetched mysqli は値を文字列（NULL は null）で返す */
	    	$fetched = $result->FetchRow();
	    	$row = $this->change_key_case($fetched);
		    if($row && $encode)
				return array_map('to_html', $row);
	    	return $row;
		}
		return null;
    }

    /**
     * @template TResult of ADORecordSet|ADORecordSet_empty|false|null
     * @param TResult $result
     * @param bool $encode 使っていない（常に getNextRow() の既定の true）
     * @return array<int|string, string|null>|false|null
     */
    function fetch_row(&$result, $encode=true) {
		return $this->getNextRow($result);
    }

    /**
     * @template TResult of ADORecordSet
     * @param TResult $result
     * @param int $col
     * @return ADOFieldObject|false
     */
    function field_name(&$result, $col) {
		return $result->FetchField($col);
    }

    /**
     * @return int
     */
    function getQueryTime(){
		return $this->query_time;
    }

    /**
     * @param bool $dieOnError
     * @return void
     */
    function connect($dieOnError = false) {
		global $dbconfigoption,$dbconfig;
		if(!isset($this->dbType)) {
		    $this->println("ADODB Connect : DBType not specified");
		    return;
		}

		// Backward compatible mode for adodb library.
		if ($this->dbType == 'mysqli') {
			mysqli_report(MYSQLI_REPORT_ALL ^ MYSQLI_REPORT_STRICT);
		}

		$this->database = ADONewConnection($this->dbType);
		$connection = $this->getConnection();
		// doNotUseBoundVariables は mysqli ドライバ（ADODB_mysqli）だけが持つ。ADONewConnection('mysqli') は ADODB_mysqli を返す
		if ($this->dbType == 'mysqli' && $connection instanceof ADODB_mysqli) {
			// ADOdb 5.22 の mysqli ドライバは、パラメータ付きの SQL をサーバー側のプリペアドステートメントで
			// 流す（値の型が数値になる、文字列の中の ? の扱いが変わる、など）。以前の ADOdb と同じく、
			// ? を値で置き換えた SQL の文字列を流すようにする
			$connection->doNotUseBoundVariables = true;
		}
	
		// Setting client flag for Import csv to database(LOAD DATA LOCAL INFILE.....)
		// clientFlags は mysqli ドライバ（ADODB_mysqli）だけが持つ
		if ($connection instanceof ADODB_mysqli && $connection->clientFlags == 0 && isset($dbconfigoption['clientFlags'])) {
			$connection->clientFlags = $dbconfigoption['clientFlags'];
		}

		// ADONewConnection('mysqli') は ADODB_mysqli を返す
		if ($this->dbType == 'mysqli' && $connection instanceof ADODB_mysqli) {
			$optionFlags = array();
			if ($connection->optionFlags) {
				$optionFlags = $connection->optionFlags;
			}

			$optionFlags = array_merge($optionFlags, array(array(MYSQLI_OPT_LOCAL_INFILE, true)));
			$connection->optionFlags = $optionFlags;
		}
		// End

		$result = $connection->PConnect($this->dbHostName, $this->userName, $this->userPassword, $this->dbName);
		if ($result) {
			$connection->LogSQL($this->enableSQLlog);

			// 'SET NAMES utf8mb4' needs to be executed even if database has default CHARSET utf8mb4
			// as mysql server might be running with different charset!
			// We will notice problem reading UTF8 characters otherwise.
			if($this->isdb_default_utf8_charset) {
				$this->executeSetNamesUTF8SQL(true);
			}
		}
	}

	/**
	 * Constructor
	 * @param string $dbtype
	 * @param string $host
	 * @param string $dbname
	 * @param string $username
	 * @param string $passwd
	 */
    function __construct($dbtype='',$host='',$dbname='',$username='',$passwd='') {
		global $currentModule;
		$this->log = Logger::getLogger('PearDatabase_'. $currentModule);
		$this->resetSettings($dbtype,$host,$dbname,$username,$passwd);

		// Initialize performance parameters
		$this->isdb_default_utf8_charset = PerformancePrefs::getBoolean('DB_DEFAULT_CHARSET_UTF8');
		// END

	if(!isset($this->dbType))
	{
	    $this->println("ADODB Connect : DBType not specified");
	    return;
	}

    }

    /**
     * @param string $dbtype
     * @param string $host
     * @param string $dbname
     * @param string $username
     * @param string $passwd
     * @return void
     */
    function resetSettings($dbtype,$host,$dbname,$username,$passwd){
		global $dbconfig, $dbconfigoption;

		if (!$host && !$dbconfig) {
			return;
		}

		if($host == '') {
		    $this->disconnect();
		    $this->setDatabaseType($dbconfig['db_type']);
	    	$this->setUserName($dbconfig['db_username']);
		    $this->setUserPassword($dbconfig['db_password']);
		    $this->setDatabaseHost( $dbconfig['db_hostname']);
	    	$this->setDatabaseName($dbconfig['db_name']);
		    $this->dbOptions = $dbconfigoption;
		    if($dbconfig['log_sql'])
	    		$this->enableSQLlog = ($dbconfig['log_sql'] == true);
		} else {
		    $this->disconnect();
		    $this->setDatabaseType($dbtype);
	    	$this->setDatabaseName($dbname);
		    $this->setUserName($username);
		    $this->setUserPassword($passwd);
	    	$this->setDatabaseHost( $host);
		}
    }

    /**
     * @param mixed $string
     * @return string
     */
    function quote($string){
		if ($string instanceof Stringable) {
			// 文字列に変換できるオブジェクトは mysqli_real_escape_string() と同じく文字列にして渡す
			$string = (string)$string;
		} elseif (!is_scalar($string) && $string !== null) {
			// 配列などは ADODB_mysqli::qStr() の中の mysqli_real_escape_string() と同じ TypeError で止める
			throw new TypeError('mysqli_real_escape_string(): Argument #2 ($string) must be of type string, ' . get_debug_type($string) . ' given');
		}
		return $this->getConnection()->qstr($string);
    }

    /**
     * @return void
     */
    function disconnect() {
		$this->println("ADODB disconnect");
		if(isset($this->database)){
	    	if($this->dbType == "mysql"){
			mysql_close($this->getConnection()->_connectionID);
	    }else if($this->dbType=="mysqli"){
                $connectionId = $this->getConnection()->_connectionID;
                if (!($connectionId instanceof mysqli)) {
                    // 接続していないときは mysqli_close() と同じ TypeError で止める
                    throw new TypeError('mysqli_close(): Argument #1 ($mysql) must be of type mysqli, ' . get_debug_type($connectionId) . ' given');
                }
                mysqli_close($connectionId);
            } 
            else {
			$this->getConnection()->disconnect();
	    }
	    unset($this->database);
		}
    }

    /**
     * @param bool|int $value
     * @return void
     */
    function setDebug($value) {
		$this->getConnection()->debug = $value;
    }

    // ADODB newly added methods
    /**
     * @param string $schemaFile
     * @param string|false $dbHostName
     * @param string|false $userName
     * @param string|false $userPassword
     * @param string|false $dbName
     * @param string|false $dbType
     * @return mixed adoSchema::ExecuteSchema() の戻り値
     */
    function createTables($schemaFile, $dbHostName=false, $userName=false, $userPassword=false, $dbName=false, $dbType=false) {
		$this->println("ADODB createTables ".$schemaFile);
		if($dbHostName!=false) $this->dbHostName=$dbHostName;
		if($userName!=false) $this->userName=$userName;
		if($userPassword!=false) $this->userPassword=$userPassword;
		if($dbName!=false) $this->dbName=$dbName;
		if($dbType!=false) $this->dbType=$dbType;

		$this->checkConnection();
		$db = $this->getConnection();

		require_once dirname(__DIR__, 2) . '/vendor/adodb/adodb-php/adodb-xmlschema.inc.php';
		require_once dirname(__DIR__) . '/database/SchemaAlterTables.php';
		$schema = new adoSchema( $db );
		
		//Debug Adodb XML Schema
		$schema->XMLS_DEBUG = TRUE;
		//Debug Adodb
		$schema->debug = true;
		// <table alter="true"> は ADOdb が扱えないため外し、外部キーなどの ALTER TABLE は
		// テーブルを全部作った後に流す（以前は ADOdb に手を入れて同じ SQL を作っていた）
		$alterTables = SchemaAlterTables::fromFile($schemaFile);
		$sql = $schema->ParseSchemaString( $alterTables->getSchemaWithoutAlterTables() );
		if (is_array($sql)) {
			$sql = array_merge($sql, $alterTables->getAlterSql());
		}

		$this->println("--------------Starting the table creation------------------");
		$result = $schema->ExecuteSchema( $sql, $this->continueInstallOnError );
		if($result) print $db->errorMsg();
		// needs to return in a decent way
		$this->println("ADODB createTables ".$schemaFile." status=".$result);
		return $result;
    }

    /**
     * @param string $tablename
     * @param string $flds
     * @return int ADODB_DataDict::ExecuteSQLArray() の戻り値（0: 失敗, 1: 一部失敗, 2: 成功）
     */
    function createTable($tablename, $flds) {
		$this->println("ADODB createTable table=".$tablename." flds=".$flds);
		$this->checkConnection();
		$connection = $this->getConnection();
		$dict = NewDataDictionary($connection);
		if ($dict === false) {
			throw new Error('Call to a member function on bool (NewDataDictionary failed)');
		}
		$sqlarray = $dict->CreateTableSQL($tablename, $flds);
		$result = $dict->ExecuteSQLArray($sqlarray);
		$this->println("ADODB createTable table=".$tablename." flds=".$flds." status=".$result);
		return $result;
    }

    /**
     * @param string $tablename
     * @param string $flds
     * @param string $oper 'Add_Column' または 'Delete_Column'
     * @return int ADODB_DataDict::ExecuteSQLArray() の戻り値（0: 失敗, 1: 一部失敗, 2: 成功）
     */
    function alterTable($tablename, $flds, $oper) {
		$this->println("ADODB alterTableTable table=".$tablename." flds=".$flds." oper=".$oper);
		$this->checkConnection();
		$connection = $this->getConnection();
		$dict = NewDataDictionary($connection);
		if ($dict === false) {
			throw new Error('Call to a member function on bool (NewDataDictionary failed)');
		}

		$sqlarray = null;
		if($oper == 'Add_Column') {
		    $sqlarray = $dict->AddColumnSQL($tablename, $flds);
		} else if($oper == 'Delete_Column') {
		    $sqlarray = $dict->DropColumnSQL($tablename, $flds);
		}
		$this->println("sqlarray");
		$this->println($sqlarray);

		$result = $dict->ExecuteSQLArray($sqlarray);

		$this->println("ADODB alterTableTable table=".$tablename." flds=".$flds." oper=".$oper." status=".$result);
		return $result;
    }

    /**
     * @param string $tablename
     * @return array<int, string>|null 列が取れないときは未定義の変数を返すため null
     */
    function getColumnNames($tablename) {
		$this->println("ADODB getColumnNames table=".$tablename);
		$this->checkConnection();
		$adoflds = $this->getConnection()->MetaColumns($tablename);
		$i=0;
		$colNames = null;
        if(!empty($adoflds)){
            foreach($adoflds as $fld) {
                $colNames[$i] = $fld->name;
                $i++;
            }
        }
		return $colNames;
    }

    /**
     * @param string $tablename
     * @param string $fldname
     * @param string $str
     * @return string
     */
    function formatString($tablename,$fldname, $str) {
		$this->checkConnection();
		$adoflds = $this->getConnection()->MetaColumns($tablename);
		if ($adoflds === false) {
			// 列の情報が取れないときは列なし（false を foreach したときと同じく何もしない）
			$adoflds = array();
		}

		foreach ( $adoflds as $fld ) {
		    if(strcasecmp($fld->name,$fldname)==0) {
				$fldtype =strtoupper($fld->type);
				if(strcmp($fldtype,'CHAR')==0 || strcmp($fldtype,'VARCHAR') == 0 || strcmp($fldtype,'VARCHAR2') == 0 || strcmp($fldtype,'LONGTEXT')==0 || strcmp($fldtype,'TEXT')==0) {
				    return $this->getConnection()->Quote($str);
				} else if(strcmp($fldtype,'DATE') ==0 || strcmp($fldtype,'TIMESTAMP')==0) {
				    return $this->formatDate($str);
				} else {
				    return $str;
				}
		    }
		}
		$this->println("format String Illegal field name ".$fldname);
		return $str;
    }

    /**
     * @param mixed $datetime 日時の文字列・UNIX 時刻・DateTime など（ADOConnection::DBTimeStamp() が解釈する）
     * @param bool $strip_quotes
     * @return string
     */
    function formatDate($datetime, $strip_quotes=false) {
		$this->checkConnection();
		$db = $this->getConnection();
		if ($datetime === array()) {
			// 空の配列は ADOConnection::DBTimeStamp() で空の値（null と同じ 'null'）として扱われる
			$datetime = null;
		} elseif (!is_scalar($datetime) && !is_object($datetime) && $datetime !== null) {
			// 配列などは ADOConnection::DBTimeStamp() の中の abs() と同じ TypeError で止める
			throw new TypeError('abs(): Argument #1 ($num) must be of type int|float, ' . get_debug_type($datetime) . ' given');
		}
		$date = $db->DBTimeStamp($datetime);
		/* remove single quotes to use the date as parameter for Prepared statement */
		if($strip_quotes == true) {
			return trim($date, "'");
		}
		return $date;
    }

    /**
     * @param string $datecolname
     * @return string
     */
    function getDBDateString($datecolname) {
		$this->checkConnection();
		$db = $this->getConnection();
		$datestr = $db->SQLDate("Y-m-d, H:i:s" ,$datecolname);
		return $datestr;
    }

    /**
     * @param string $seqname
     * @return int|false 採番できないときは false（ADODB_mysqli::GenID()）
     */
    function getUniqueID($seqname) {
		$this->checkConnection();
		return $this->getConnection()->GenID($seqname."_seq",1);
	}

    /**
     * @return array<int, string>|false
     */
    function get_tables() {
		$this->checkConnection();
		$result = & $this->getConnection()->MetaTables('TABLES');
		$this->println($result);
		return $result;
    }

	//To get a function name with respect to the database type which escapes strings in given text
	/**
	 * @param string $str
	 * @return string
	 */
	function sql_escape_string($str)
	{
		if($this->isMySql()){
			if ($this->dbType=='mysqli') {
				$connectionId = $this->getConnection()->_connectionID;
				if (!($connectionId instanceof mysqli)) {
					// 接続していないときは mysqli_real_escape_string() と同じ TypeError で止める
					throw new TypeError('mysqli_real_escape_string(): Argument #1 ($mysql) must be of type mysqli, ' . get_debug_type($connectionId) . ' given');
				}
				$result_data = mysqli_real_escape_string($connectionId,$str);
			} else {
				$result_data = mysql_real_escape_string($str);
			}
                }
		elseif($this->isPostgres())
			$result_data = pg_escape_string($str);
		return $result_data;
	}

	// Function to get the last insert id based on the type of database
	/**
	 * @param string $seqname
	 * @return int|string|false|null
	 */
	function getLastInsertID($seqname = '') {
		$last_insert_id = null;
		if($this->isPostgres()) {
			$result = pg_query("SELECT currval('".$seqname."_seq')");
			if($result)
			{
				$row = pg_fetch_row($result);
				$last_insert_id = $row === false ? null : $row[0];
			}
		} else {
			$last_insert_id = $this->getConnection()->Insert_ID();
		}
		return $last_insert_id;
	}

	// Function to escape the special characters in database name based on database type.
	/**
	 * @param string $dbName
	 * @return string|null
	 */
	function escapeDbName($dbName='') {
		if ($dbName == '')  $dbName = $this->dbName;
		if($this->isMySql()) {
			$dbName = "`{$dbName}`";
		}
		return $dbName;
	}

	/**
	 * @return bool
	 */
	function check_db_utf8_support() {
		global $db_type;
		if($db_type == 'pgsql')
			return true;
		/** @var ADORecordSet|ADORecordSet_empty|false $dbvarRS ADOConnection::_Execute() は SELECT 以外で ADORecordSet_empty を返す（PHPDoc は ADORecordSet|bool） */
		$dbvarRS = $this->getConnection()->Execute("show variables like '%_database' ");
		if ($dbvarRS === false) {
			// 元のコードと同じく、取得に失敗したときはメソッド呼び出しの失敗として Error を投げる
			throw new Error('Call to a member function FetchRow() on bool');
		}
		$db_character_set = null;
		$db_collation_type = null;
		while(!$dbvarRS->EOF) {
			/** @var array<int|string, string|null> $arr EOF でなければ行がある */
			$arr = $dbvarRS->FetchRow();
			$arr = array_change_key_case($arr);
			switch($arr['variable_name']) {
				case 'character_set_database' : $db_character_set = $arr['value']; break;
				case 'collation_database'     : $db_collation_type = $arr['value']; break;
			}
			// If we have all the required information break the loop.
			if($db_character_set != null && $db_collation_type != null) break;
		}
		return (stristr((string) $db_character_set, 'utf8') && stristr((string) $db_collation_type, 'utf8'));
	}

	/**
	 * @return string|null
	 */
	function get_db_charset() {
		global $db_type;
		if($db_type == 'pgsql')
			return 'UTF8';
		/** @var ADORecordSet|ADORecordSet_empty|false $dbvarRS ADOConnection::_Execute() は SELECT 以外で ADORecordSet_empty を返す（PHPDoc は ADORecordSet|bool） */
		$dbvarRS = $this->getConnection()->query("show variables like '%_database' ");
		if ($dbvarRS === false) {
			// 元のコードと同じく、取得に失敗したときはメソッド呼び出しの失敗として Error を投げる
			throw new Error('Call to a member function FetchRow() on bool');
		}
		$db_character_set = null;
		while(!$dbvarRS->EOF) {
			/** @var array<int|string, string|null> $arr EOF でなければ行がある */
			$arr = $dbvarRS->FetchRow();
			$arr = array_change_key_case($arr);
			if($arr['variable_name'] == 'character_set_database') {
				$db_character_set = $arr['value'];
				break;
			}
		}
		return $db_character_set;
	}
} /* End of class */

if(empty($adb)) {
	$adb = new PearDatabase();
	$adb->connect();
}
//$adb->database->setFetchMode(ADODB_FETCH_BOTH);
?>
