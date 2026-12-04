<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/
	require_once 'include/events/VTBatchEventTrigger.inc';
	require_once("include/events/SqlResultIterator.inc");
	/**
	 * @phpstan-type EventInfo array{condition: string|null, handler_class: string|null, handler_path: string|null, dependent_on: string|null}
	 */
	class VTEventTrigger{

		// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
		/** @var PearDatabase */
		public $adb;
		/** @var string */
		public $name;

		/* EventTrigger cache management */
		/** @var array<string, list<EventInfo>|null> イベント名 => ハンドラ情報 */
		private static $cache = array();
		/** @var string */
		private static $cacheLookupType = '';

		/** @var list<string> */
		private static $mandatoryEventClass = array('VTEntityDelta', 'ModTrackerHandler', 'PBXManagerBatchHandler');

		const CACHE_LOOKUP_TYPE_ALL = 'ALL';

		/**
		 * @param string|list<string>|false $name イベント名（複数可）。false なら全イベント
		 * @param bool $force
		 * @return void
		 */
		static function initCache($name = false, $force = false) {
			global $adb;

			if($name) {
				$names = $name;
				if(!is_array($names)) $names = array($name);

				$evtinfos = self::getActiveEventInfos($adb, $names);

				foreach($evtinfos as $k=>$v) {
					if(!self::isCached($k) || $force) {
						self::$cache[$forname] = $evtinfos;
					}
				}
			} else {
				if(!self::isCached() || $force) {
					self::$cache = self::getActiveEventInfos($adb, $name);
					self::$cacheLookupType = self::CACHE_LOOKUP_TYPE_ALL;
				}
			}
		}
		/**
		 * @param string|false $name
		 * @return bool
		 */
		static function isCached($name = false) {
			if($name === false) {
				if(self::$cacheLookupType == self::CACHE_LOOKUP_TYPE_ALL) {
					// Was init cache done for ALL earlier?
					return true;
				}
			} else {
				return isset(self::$cache[$name]);
			}
			return false;
		}
		/**
		 * @param string|false $name
		 * @return void
		 */
		static function clearCache($name = false) {
			if($name === false) {
				self::$cache = array();
				self::$cacheLookupType = '';
			} else if(self::isCached($name)) {
				unset(self::$cache[$name]);
			}
		}
		/**
		 * @param string $name
		 * @return list<EventInfo>|null|false キャッシュに無いときは false
		 */
		static function lookupCache($name) {
			if(self::isCached($name)) {
				return self::$cache[$name];
			} else if(self::$cacheLookupType == self::CACHE_LOOKUP_TYPE_ALL) {
				return array();
			}
			return false;
		}

		/**
		 * @param PearDatabase $adb
		 * @param string|list<string>|false $name
		 * @return ($name is false ? array<string, list<EventInfo>> : list<EventInfo>|null) イベント名を指定したときはそのイベントのハンドラ情報（無ければ null）
		 */
		static function getActiveEventInfos($adb, $name = false) {
			$params = array();
			$query = "SELECT * FROM vtiger_eventhandlers WHERE is_active=true";
			if($name !== false) {
				if(is_array($name)) {
					$query .= " AND event_name IN (" . generateQuestionMarks($name) . ")";
				} else {
					$query .= " AND event_name = ?";
				}
				$params[] = $name;
			}
			if(CRMEntity::isBulkSaveMode()) {
				$query .= " AND handler_class IN (" . generateQuestionMarks(self::$mandatoryEventClass) . ")";
				array_push($params, self::$mandatoryEventClass);
			}

			$evtinfosbyname = array();

			$result= $adb->pquery($query, $params);
			$it = new SqlResultIterator($adb, $result);
			foreach($it as $row) {
				$evtinfosbyname[$row->get('event_name')][] = array(
					'condition'     => $row->get('cond'),
					'handler_class' => $row->get('handler_class'),
					'handler_path'  => $row->get('handler_path'),
					'dependent_on'	=> $row->get('dependent_on'),
				);
			}

			if($name) return $evtinfosbyname[$name];
			else return $evtinfosbyname;
		}
		/**
		 * END *
		 * @param string $name
		 * @param PearDatabase $adb
		 */

		function __construct($adb, $name){
			$this->name=$name;
			$this->adb = $adb;
		}

		/**
		 * @param mixed $data イベントハンドラに渡すデータ（VTEntityData など）
		 * @return void
		 */
		function trigger($data){
			$adb = $this->adb;

			$eventInfos = self::lookupCache($this->name);
			if($eventInfos === false) {
				$eventInfos = self::getActiveEventInfos($this->adb, $this->name);
			}

			$completedEvents = array();
			if($eventInfos) {
				while(php7_count($eventInfos) > php7_count($completedEvents)) {
					$handlerCounter = 0; // Tracks the number of handlers triggered for the current iteration.
					foreach($eventInfos as $eventInfo){
						$condition = new VTEventCondition($eventInfo['condition']);
						if($condition->test($data)){
							$handler_class = $eventInfo['handler_class'];
							if(in_array($handler_class, $completedEvents)) {
								continue;
							}

							$dependentEventsNotCompleted = false;
							$dependentOn = $eventInfo['dependent_on'];
							$dependentEvents = Zend_Json::decode((string)$dependentOn);
							// dependent_on は依存するハンドラクラス名の JSON 配列（配列でなければ依存は無い）
							if(!is_array($dependentEvents)) {
								$dependentEvents = array();
							}
							foreach($dependentEvents as $eventHandlerClass) {
								if(!in_array($eventHandlerClass, $completedEvents)) {
									$dependentEventsNotCompleted = true;
								}
							}
							if($dependentEventsNotCompleted) continue;

							require_once($eventInfo['handler_path']);
							$handler = new $handler_class();

							$handler->handleEvent($this->name, $data);
							$completedEvents[] = $handler_class;
							$handlerCounter++;
						} else {
							// Mark the event-handler as finished - without actually invoking.
							$completedEvents[] = $eventInfo['handler_class'];
						}
					}
					if($handlerCounter == 0 && php7_count($eventInfos) > php7_count($completedEvents)) {
						$uncompletedEvents = array();
						foreach($eventInfos as $eventInfo){
							if(!in_array($eventInfo['handler_class'], $completedEvents)) {
								$uncompletedEvents[] = $eventInfo['handler_class'];
							}
						}
						throw new Exception("Deadlock occured for events: ". implode(' , ', $uncompletedEvents));
					}
				}
			}
		}

		/**
		 * @param string $triggerName
		 * @param PearDatabase $adb
		 * @return VTBatchEventTrigger|VTEventTrigger
		 */
		public static function getInstance($adb, $triggerName) {
			if(stripos($triggerName, 'batch')) {
				return new VTBatchEventTrigger($adb, $triggerName);
			}
			return new self($adb, $triggerName);
		}
	}
?>