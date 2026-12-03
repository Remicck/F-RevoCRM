<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

	class VTBatchData {

		// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
		/** @var array<VTEntityData> */
		public $data;
		/** @var mixed */
		public $moduleName;

		/**
		 * Gets the array of data from the entity object as an array.
		 * Returns: An array representation VTEntityData
		 * @return array<VTEntityData>
		 */
		function getData(){
			return $this->data;
		}
        

		/**
		 * Function gives an array of VTEntityData
		 * @param array<VTEntityData> $data
		 * @return void
		 */
		function setData($data) {
			$this->data = $data;
		}

		/**
		 * Get the name of the module triggering the event
		 * Returns: The module name.
		 * @return mixed
		 */
		function getModuleName(){
			return $this->moduleName;
		}

		/**
		 * Function sets the module name
		 * @param mixed $module
		 * @return void
		 */
		function setModuleName($module) {
			$this->moduleName = $module;
		}
	}
