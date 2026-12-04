<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Import_Map_Model extends Vtiger_Base_Model {

	/** @var string */
	static $tableName = 'vtiger_import_maps';
	/** @var array<int|string, mixed> vtiger_import_maps の列名 => 値（content は「列見出し => 項目名」の配列） */
	var $map;
	/** @var Users|Users_Record_Model */
	var $user;

	/**
	 * @param array<int|string, mixed> $map
	 * @param Users|Users_Record_Model $user
	 */
	public function  __construct($map, $user) {
		$this->map = $map;
		$this->user = $user;
	}

	/**
	 * @param array<int|string, string|null> $row vtiger_import_maps の 1 行
	 * @param Users|Users_Record_Model $user
	 * @return Import_Map_Model
	 */
	public static function getInstanceFromDb($row, $user) {
		$map = array();
		foreach($row as $key=>$value) {
			if($key == 'content') {
				$content = array();
				$pairs = explode("&", decode_html($value));
				foreach($pairs as $pair) {
					list($mappedName, $sequence) = explode("=", $pair);
					$mappedName = str_replace('/eq/', '=', $mappedName);
					$mappedName = str_replace('/amp/', '&', $mappedName);
					$content["$mappedName"] = $sequence;
				}
				$map[$key] = $content;

			} else {
				$map[$key] = $value;
			}
		}
		return new Import_Map_Model($map, $user);
	}

	/**
	 * @param int|string $mapId
	 * @return void
	 */
	public static function markAsDeleted($mapId) {
		$db = PearDatabase::getInstance();
		$db->pquery('UPDATE vtiger_import_maps SET deleted=1 WHERE id=?', array($mapId));
	}

	/**
	 * @return mixed vtiger_import_maps.id（保存前のマップには無い）
	 */
	public function getId() {
		$map = $this->map;
		return $map['id'];
	}

	/**
	 * @return array<int|string, mixed>
	 */
	public function getAllValues() {
		return $this->map;
	}

	/**
	 * @param string $key
	 * @return mixed
	 */
	public function getValue($key) {
		$map = $this->map;
		return $map[$key];
	}

	/**
	 * @return string|null
	 */
	public function getStringifiedContent() {
		if(empty($this->map['content'])) return null;
		/** @var array<int|string, string|null> $content 列見出し（または列番号） => 項目名 */
		$content = $this->map['content'];
		$keyValueStrings = array();
		foreach($content as $key => $value) {
			$key = str_replace('=', '/eq/', (string) $key);
			$key = str_replace('&', '/amp/', $key);
			$keyValueStrings[] = $key.'='.$value;
		}
		$stringifiedContent = implode('&', $keyValueStrings);
		return $stringifiedContent;
	}

	/**
	 * @return void
	 */
	public function save() {
		$db = PearDatabase::getInstance();

		$map = $this->getAllValues();
		$map['content'] = "".$db->getEmptyBlob()."";
		$columnNames = array_keys($map);
		$columnValues = array_values($map);
		// content を入れたので $map は空にならない
		$db->pquery('INSERT INTO '.self::$tableName.' ('. implode(',',$columnNames).') VALUES ('. generateQuestionMarks($columnValues).')', array($columnValues));
		$mapName = $this->getValue('name');
		$mapModule = $this->getValue('module');
		// mysqli_real_escape_string() と同じく、スカラー・null は文字列にし、配列などは TypeError で止める
		if ((!is_scalar($mapName) && $mapName !== null) || (!is_scalar($mapModule) && $mapModule !== null)) {
			throw new TypeError('The map name and module must be strings');
		}
		$db->updateBlob(self::$tableName,"content","name='". $db->sql_escape_string((string) $mapName).
					"' AND module='".$db->sql_escape_string((string) $mapModule)."'",$this->getStringifiedContent());
	}

	/**
	 * @param string $moduleName
	 * @return array<array-key, Import_Map_Model> vtiger_import_maps.id => マップ
	 */
	public static function getAllByModule($moduleName) {
		global $current_user;
		$db = PearDatabase::getInstance();

		$result = $db->pquery('SELECT * FROM '.self::$tableName.' WHERE deleted=0 AND module=?', array($moduleName));
		$noOfMaps = $db->num_rows($result);

		$savedMaps = array();
		for($i=0; $i<$noOfMaps; ++$i) {
			$row = $db->query_result_rowdata($result, $i);
			// 行を取得できなかったときは処理しない
			if ($row === false) {
				continue;
			}
			$importMap = Import_Map_Model::getInstanceFromDb($row, $current_user);
			/** @var string $mapId DB から読んだマップの vtiger_import_maps.id（NOT NULL） */
			$mapId = $importMap->getId();
			$savedMaps[$mapId] = $importMap;
		}

		return $savedMaps;
	}

}