<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/
ini_set("auto_detect_line_endings", true);

class Import_CSVReader_Reader extends Import_FileReader_Reader {

	/**
	 * @param array<int, string|false> $key 見出し（文字コードの変換に失敗した見出しは false）
	 * @param array<int, string|false> $value
	 * @return array<int|string, string|false>
	 */
	public function arrayCombine($key, $value) { 
		$combine = array(); 
		$dup = array(); 
		for($i=0;$i<count($key);$i++) { 
			// false の見出しは、配列のキーとしては PHP と同じく 0 として扱う（連結では元の値のまま使う）
			$arrayKey = is_bool($key[$i]) ? (int) $key[$i] : $key[$i];
			if(array_key_exists($arrayKey, $combine)){ 
				if(!$dup[$arrayKey]) $dup[$arrayKey] = 1;
				$key[$i] = $key[$i]."(".++$dup[$arrayKey].")";
				$arrayKey = $key[$i];
			} 
			$combine[$arrayKey] = $value[$i]; 
		} 
		return $combine; 
	}

	protected function cleanUpCsvValue(string $value, bool $isStripHtml = false): string
    {
        // preg_replace() が失敗したとき（null）は、以前も str_replace() が '' として扱っていた
        $value = (string) preg_replace("/^\xEF\xBB\xBF/", "", $value);
        $value = str_replace("\"", "", $value);
        
        return $isStripHtml ? trim(strip_tags(decode_html($value))) :  $value;
    }

	/**
	 * @param bool $hasHeader
	 * @return array<int|string, string|false>|false ファイルを開けなかったときは false
	 */
	public function getFirstRowData($hasHeader=true) {
		global $default_charset;

		$fileHandler = $this->getFileHandler();
		// ファイルを開けなかったときは処理しない
		if ($fileHandler === false) {
			return false;
		}
		$fileEncoding = $this->request->get('file_encoding');

		$headers = array();
		$firstRowData = array();
		$currentRow = 0;
		while($data = fgetcsv($fileHandler, 0, $this->request->get('delimiter'), "\"", "\"")) {
			if($currentRow == 0 || ($currentRow == 1 && $hasHeader)) {
				if($hasHeader && $currentRow == 0) {
					foreach($data as $key => $value) {
						// 空行は fgetcsv() が array(null) を返す。cleanUpCsvValue() に null を渡したときと同じ TypeError にする
						if ($value === null) {
							throw new TypeError('Import_CSVReader_Reader::cleanUpCsvValue(): Argument #1 ($value) must be of type string, null given');
						}
						$headers[$key] = $this->convertCharacterEncoding($this->cleanUpCsvValue($value, true), $fileEncoding, $default_charset);
					}
				} else {
					foreach($data as $key => $value) {
						// 空行は fgetcsv() が array(null) を返す。cleanUpCsvValue() に null を渡したときと同じ TypeError にする
						if ($value === null) {
							throw new TypeError('Import_CSVReader_Reader::cleanUpCsvValue(): Argument #1 ($value) must be of type string, null given');
						}
						$firstRowData[$key] = $this->convertCharacterEncoding($this->cleanUpCsvValue($value, true), $fileEncoding, $default_charset);
					}
					break;
				}
			}
			$currentRow++;
		}

		if($hasHeader) {
			$noOfHeaders = count($headers);
			$noOfFirstRowData = count($firstRowData);
			// Adjust first row data to get in sync with the number of headers
			if($noOfHeaders > $noOfFirstRowData) {
				$firstRowData = array_merge($firstRowData, array_fill($noOfFirstRowData, $noOfHeaders-$noOfFirstRowData, ''));
			} elseif($noOfHeaders < $noOfFirstRowData) {
				$firstRowData = array_slice($firstRowData, 0, count($headers), true);
			}
			$rowData = $this->arrayCombine($headers, $firstRowData);
		} else {
			$rowData = $firstRowData;
		}

		unset($fileHandler);
		return $rowData;
	}

	/**
	 * @return bool|null
	 */
	public function read() {
		global $default_charset;

		$fileHandler = $this->getFileHandler();
		$status = $this->createTable();
		if(!$status) {
			return false;
		}
		// ファイルを開けなかったときは処理しない（status・errorMessage は getFileHandler() で設定済み）
		if ($fileHandler === false) {
			return false;
		}

		$fieldMapping = $this->request->get('field_mapping');
		$delimiter    = $this->request->get('delimiter');
		$hasHeader    = $this->request->get('has_header');
		$fileEncoding = $this->request->get('file_encoding');
		
		// NOTE: Retaining row-read and insert as LOAD DATA command is being disabled by default.
		$i = -1;
		while($data = fgetcsv($fileHandler, 0, $delimiter)) {
			$i++;
			if($hasHeader && $i == 0) continue;
			$mappedData = array();
			$allValuesEmpty = true;
			foreach($fieldMapping as $fieldName => $index) {
				$fieldValue = $data[$index];
				$mappedData[$fieldName] = $fieldValue;
				if($fileEncoding != $default_charset) {
					$mappedData[$fieldName] = $this->convertCharacterEncoding($fieldValue, $fileEncoding, $default_charset);
				}
				if(!empty($fieldValue)) $allValuesEmpty = false;
			}
			if($allValuesEmpty) continue;
			$fieldNames = array_keys($mappedData);
			$fieldValues = array_values($mappedData);
			$this->addRecordToDB($fieldNames, $fieldValues);
		}
		unset($fileHandler);
		return null;
	}
}
?>
