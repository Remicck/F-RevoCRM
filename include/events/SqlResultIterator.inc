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
	 * @implements Iterator<int, SqlResultIteratorRow>
	 */
	class SqlResultIterator implements Iterator{
		/** @var ADORecordSet|ADORecordSet_empty|false */
		private $result;
		/** @var PearDatabase */
		private $adb;
		/** @var int */
		private $pos;

		/**
		 * @param PearDatabase $adb
		 * @param ADORecordSet|ADORecordSet_empty|false $result PearDatabase::pquery() などの結果
		 */
		function __construct($adb, $result){
			$this->result = $result;
			$this->adb = $adb;
			$this->pos = 0;
		}

		/**
		 * @return void
		 */
		#[\ReturnTypeWillChange]
		public function rewind(){
			$this->pos = 0;
		}

		/**
		 * @return bool
		 */
		#[\ReturnTypeWillChange]
		function valid(){
			$adb = $this->adb;
			return $this->pos < $adb->num_rows($this->result);
		}

		/**
		 * @return void
		 */
		#[\ReturnTypeWillChange]
		public function next(){
			$this->pos+=1;
		}

		/**
		 * @return SqlResultIteratorRow
		 */
		#[\ReturnTypeWillChange]
		public function current(){
			$adb = $this->adb;
			$data = $adb->raw_query_result_rowdata($this->result, $this->pos);
			return new SqlResultIteratorRow($data);
		}

		/**
		 * @return int
		 */
		#[\ReturnTypeWillChange]
		public function key(){
			return $this->pos;
		}
		
		
		/**
		 * Return the contents of the resultset as an array. Destroys a running iterator's state.
		 *
		 * This method will reset the iterator using the rewind method.
		 * 
		 * $copyFields specify which fields of the result to copy to the array. 
		 * If not specified the function will return values for all the fields.
		 * @param array<int|string>|null $copyFields
		 * @return list<array<int|string, string|null>>
		 */
		function toArray($copyFields=null){
			$adb = $this->adb;
			$this->rewind();
			
			if($copyFields===null){
				$columnData = $adb->getFieldsDefinition($this->result);
				$columnNames = array();
				// 結果が空のときは 0 が返る（列は無い）
				if(!is_array($columnData)){
					$columnData = array();
				}
				foreach($columnData as $column){
					$columnNames[]=$column->name;
				}
				$copyFields = $columnNames;
			}
			
			$arr=array();
			foreach($this as $row){
				$rowArr = array();
				foreach($copyFields as $name){
					$rowArr[$name]=$row->$name;
				}
				$arr[]=$rowArr;
			}
			return $arr;
		}
	}
	
	class SqlResultIteratorRow{
		/** @var array<int|string, string|null>|false PearDatabase::raw_query_result_rowdata() の結果。行が無いときは false */
		public $data;

		/**
		 * @param array<int|string, string|null>|false $data
		 */
		function __construct($data){
			$this->data = $data;
		}
		
		/**
		 * @param int|string $column
		 * @return string|null
		 */
		function get($column){
			// 行が無いときは値も無い
			if($this->data === false){
				return null;
			}
			return $this->data[$column];
		}
		
		/**
		 * @param string $column
		 * @return string|null
		 */
		function __get($column){
			return $this->get($column);
		}
		
	}
	
	
?>
