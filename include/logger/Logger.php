<?php
require_once 'vendor/autoload.php';
include_once dirname(__FILE__) . '/LoggerPropertyConfigurator.php';

/**
 * アプリ全体のロガー。log4php の API（Logger::getLogger()->info() など）を Monolog で実装する。
 *
 * @phpstan-type LoggerConfig array{level: string, MaxBackupIndex: string|int, File: string}
 */
class Logger {
	/** @var array<string, Logger> */
	private static $instances = array();
	/** @var Monolog\Logger */
	private $log = null;
		
	/**
	 * @param string $name
	 * @param LoggerConfig|false $configinfo LoggerPropertyConfigurator::getConfigInfo() の戻り値
	 */
	function __construct($name, $configinfo = false) {
		if ($configinfo === false) {
			throw new InvalidArgumentException('ロガー ' . $name . ' の設定がありません');
		}

		// log4phpは開発終了のため、monologを利用する
		$dateFormat = "Y-m-d H:i:s";
		$output     = "[%datetime%][%level_name%][".$name."] %message%\n";  // 複数チャンネルあるなら[%channel%]も追加
		$formatter  = new Monolog\Formatter\LineFormatter($output, $dateFormat, false, true);
		$formatter->includeStacktraces(true); // これでスタックトレースをキレイに出せる

		$filepath = $configinfo['File'];
		$maxbackup = (int) $configinfo['MaxBackupIndex'];
		$level = $this->getLogLevel($configinfo['level']);

		// RotatingFileHandler追加。日単位でログファイルを残す。
		// 第5引数 filePermission は8進数リテラルで指定すること。
		// 10進数 666 を渡すと8進数 1232 (--w--wx-wT) になりログが読めなくなる。
		// 0666 にしているのは、cron の実行ユーザーと Web の実行ユーザーが異なる環境でも
		// 同じログファイルへ追記できるようにするため。logs/ は公開ディレクトリではない。
		$rotatingFileHandler = new Monolog\Handler\RotatingFileHandler($filepath, $maxbackup, $level, true, 0666);
		$rotatingFileHandler->setFilenameFormat('{filename}_{date}', 'Ymd');
		$rotatingFileHandler->setFormatter($formatter); // ログ書式
		$log = new Monolog\Logger($name);
		
		$log->pushHandler($rotatingFileHandler);

		$this->log = $log;
	}
	
	/**
	 * @param string|\Stringable $message
	 * @return void
	 */
	function info($message) {
		$this->log->info($message);
	}
	
	/**
	 * @param string|\Stringable $message
	 * @return void
	 */
	function debug($message) {
		$this->log->debug($message);
	}
	
	/**
	 * @param string|\Stringable $message
	 * @return void
	 */
	function warn($message) {
		$this->log->warning($message);
	}
	
	/**
	 * @param string|\Stringable $message
	 * @return void
	 */
	function fatal($message) {
		$this->log->critical($message);
	}
	
	/**
	 * @param string|\Stringable $message
	 * @return void
	 */
	function error($message) {
		$this->log->error($message);
	}
        
	/**
	 * @param string $name
	 * @return Logger
	 */
	static function getlogger($name = 'ROOT') {
		// 未登録の名前で呼ばれると PHP 8 では警告になるため、存在確認してから読む
		if(isset(self::$instances[$name])) {
			return self::$instances[$name];
		}

		$configinfo = LoggerPropertyConfigurator::getInstance()->getConfigInfo($name);
		$logger = new Logger($name, $configinfo);

		return $logger;
	}

	/**
	 * @param string $config log4php.properties のパス
	 * @return void
	 */
	static function configure($config) {
		$configinfo = LoggerPropertyConfigurator::getInstance();
		$configinfo->configure($config);
	}

	/**
	 * @param string $loglevel
	 * @return Monolog\Logger::DEBUG|Monolog\Logger::INFO|Monolog\Logger::WARNING|Monolog\Logger::ERROR|Monolog\Logger::CRITICAL
	 */
	function getLogLevel($loglevel) {
		$level = Monolog\Logger::INFO;
		switch($loglevel) {
			case 'ERROR':
				$level = Monolog\Logger::ERROR;
				break;
			case 'WARN':
				$level = Monolog\Logger::WARNING;
				break;
			case 'INFO':
				$level = Monolog\Logger::INFO;
				break;
			case 'DEBUG':
				$level = Monolog\Logger::DEBUG;
				break;
			case 'FATAL':
				$level = Monolog\Logger::CRITICAL;
				break;
		}
		return $level;
	}
}
