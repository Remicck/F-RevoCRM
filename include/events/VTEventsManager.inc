<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

	/**
	 * Create and trigger events in vtiger
	 */
	class VTEventsManager{
		// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
		/** @var PearDatabase */
		public $adb;

		/**
		 * @param PearDatabase $adb
		 */
		function __construct($adb){
			$this->adb = $adb;
		}

		/**
		 * Register an event handler
		 *
		 * @param string $forEvent The name of the event to handle
		 * @param string $path The path to the php file containing the handler
		 * @param string $className The name of the VTEventHandler class.
		 * @param string $condition A condition which must evaluate true for the event to be accepted.
		 * @param string $depedentOn
		 * @return void
		 */
		function registerHandler($forEvent, $path, $className, $condition='', $depedentOn='[]'){
			$adb = $this->adb;
			$result = $adb->pquery("SELECT * FROM vtiger_eventhandlers WHERE event_name=? AND handler_path=? AND handler_class=?",
				array($forEvent, $path, $className));
			if($adb->num_rows($result)===0){
				$handlerId = $adb->getUniqueId('vtiger_eventhandlers');
				$adb->pquery("insert into vtiger_eventhandlers
					(eventhandler_id, event_name, handler_path, handler_class, cond, is_active, dependent_on)
					values (?,?,?,?,?, true, ?)", array($handlerId, $forEvent, $path, $className, $condition, $depedentOn));

				$this->clearTriggerCache($forEvent);
			}
		}

		/**
		 * Initialize Event Trigger Cache for the required event types.
		 *
		 * @param string|list<string>|false $for Optional String or Array of event_names for initializing.
		 * @param bool $force Optional Force the initialization of cache?
		 * @return void
		 */
		function initTriggerCache($for = false, $force = false) {
			VTEventTrigger::initCache($for, $force);
		}

		/**
		 * Clear the Event Trigger Cache
		 *
		 * @param string|false $forEvent
		 * @return void
		 */
		function clearTriggerCache($forEvent = false) {
			VTEventTrigger::clearCache($forEvent);
		}

		/**
		 * Set an event handler as inactive
		 * @param mixed $handlerClass The handler class to set as inactive
		 *
		 * @return void
		 */
		function setHandlerInActive($handlerClass){
			$adb = $this->adb;
			$adb->pquery("update vtiger_eventhandlers set is_active=false where handler_class=?", array($handlerClass));

			$this->clearTriggerCache();
		}

		/**
		 * Set an event handler as active
		 *
		 * @param mixed $handlerClass The handler class to set as active
		 * @return void
		 */
		function setHandlerActive($handlerClass){
			$adb = $this->adb;
			$adb->pquery("update vtiger_eventhandlers set is_active=true where handler_class=?", array($handlerClass));

			$this->clearTriggerCache();
		}


		/**
		 * Unregister a registered handler
		 *
		 * @param string $className The name of teh VTEventHandler class to unregister
		 * @return void
		 */
		function unregisterHandler($className){
			$adb = $this->adb;
			$adb->pquery("delete from vtiger_eventhandlers where handler_class=?",
				array($className));
			$adb->pquery("delete from vtiger_eventhandler_module where handler_class=?",
				array($className));

			$this->clearTriggerCache();
		}

		/**
		 * Get an event triger instance
		 *
		 * @param string $triggerName The name of the event.
		 * Returns: The trigger object for the event.
		 * @return VTEventTrigger
		 */
		function getTrigger($triggerName){
			$adb=$this->adb;
			return VTEventTrigger::getInstance($adb, $triggerName);
		}

		/**
		 * Trigger an event
		 *
		 * @param string $triggerName The name of the event.
		 * Returns: The trigger object for the event.
		 * @param mixed $data イベントハンドラに渡すデータ（VTEntityData など）
		 * @return void
		 */
		function triggerEvent($triggerName, $data){
			$this->getTrigger($triggerName)->trigger($data);
		}

		/**
		 * Set the module the handler belongs to
		 *
		 * @param string $moduleName - The name of the module
		 * @param mixed $handlerClass handlerClass - The name of the handler class
		 * @return void
		 */
		function setModuleForHandler($moduleName, $handlerClass){
			$adb = $this->adb;
			$result = $adb->pquery("SELECT * FROM vtiger_eventhandler_module WHERE handler_class=?",
				array($handlerClass));
			if($adb->num_rows($result)===0){
				$handlerModuleId = $adb->getUniqueId('vtiger_eventhandler_module');
				$adb->pquery("insert into vtiger_eventhandler_module
					(eventhandler_module_id, module_name, handler_class)
					values (?,?,?)", array($handlerModuleId, $moduleName, $handlerClass));
			}
		}

		/**
		 * List handler classes for a module
		 *
		 * @param string $moduleName - The name of the module
		 * @return list<string|null>
		 */
		function listHandlersForModule($moduleName){
		  $adb = $this->adb;
		  $result = $adb->pquery('SELECT handler_class FROM vtiger_eventhandler_module WHERE module_name=?', array($moduleName));
		  $it = new SqlResultIterator($adb, $result);
		  $arr = array();
		  foreach($it as $row){
			$arr[] = $row->get('handler_class');
		  }
		  return $arr;
		}

		/**
		 * List active events.
		 *
		 * Returns: A list of registered events.
		 * @return list<array{eventName: string|null, handlerPath: string|null, handlerClass: string|null, condition: string|null, isActive: string|null}>
		 */
		function listActiveEventHandlers(){
			$adb = $this->adb;
			$result = $adb->pquery("select * from vtiger_eventhandlers where is_active=true",
					array());
			return $this->listEventHandlers($result);
		}

		/**
		 * @return list<array{eventName: string|null, handlerPath: string|null, handlerClass: string|null, condition: string|null, isActive: string|null}>
		 */
		function listAllEventHandlers(){
			$adb = $this->adb;
			$result = $adb->pquery("select * from vtiger_eventhandlers", array());
			return $this->listEventHandlers($result);

		}

		/**
		 * @param ADORecordSet|ADORecordSet_empty|false $result
		 * @return list<array{eventName: string|null, handlerPath: string|null, handlerClass: string|null, condition: string|null, isActive: string|null}>
		 */
		private function listEventHandlers($result){
			$adb = $this->adb;
			$it = new SqlResultIterator($adb, $result);
			$out = array();
			foreach($it as $row){
				$el = array();
				$el['eventName'] = $row->get('event_name');
				$el['handlerPath'] = $row->get('handler_path');
				$el['handlerClass'] = $row->get('handler_class');
				$el['condition'] = $row->get('cond');
				$el['isActive'] = $row->get('is_active');
				$out[] = $el;
			}
			return $out;
		}
	}
?>
