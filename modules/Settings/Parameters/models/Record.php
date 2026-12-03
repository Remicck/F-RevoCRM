<?php

/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

class Settings_Parameters_Record_Model extends Settings_Vtiger_Record_Model {
    /** @var array<string, string|null> キー => 値 */
    private static $cache = array();

    // 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
    /** @var string|int|null vtiger_parameters.id（get('id') と同じ値） */
    public $id;
    /** @var Settings_Vtiger_Module_Model|null setModule() で設定する（現在は設定している箇所が無い） */
    public $module;

    /**
     * vtiger_parameters の列の値。DB の行（文字列か NULL）か、Save API が設定した値（文字列・整数）。
     *
     * @param string $key
     * @return string|int|null
     */
    private function getColumnValue($key) {
        /** @var string|int|null $value */
        $value = $this->get($key);
        return $value;
    }

    /**
     * Function to get Id of this record instance
     * @return string|int|null id
     */
    public function getId() {
        return $this->getColumnValue('id');
    }

    /**
     * Function to get Name of this record
     * @return string|int|null
     */
    public function getKey() {
        return $this->getColumnValue('key');
    }

    /**
     * @return string|int|null
     */
    public function getValue() {
        return $this->getColumnValue('value');
    }

    /**
     * @return string|int|null
     */
    public function getDescription() {
        return $this->getColumnValue('description');
    }

    /**
     * @return string
     */
    public function getType() {
        /** @var string|null $type vtiger_parameters.type */
        $type = $this->get('type');
        return $type ?: 'string';
    }

    /**
     * @return int
     */
    public function getSecret() {
        return (int)$this->getColumnValue('secret');
    }

    /**
     * @return string|int|null
     */
    public function getName() {
        return $this->getColumnValue('key');
    }

    /**
     * Function to get module instance of this record
     * @return Settings_Vtiger_Module_Model|null
     */
    public function getModule() {
        return $this->module;
    }

    /**
     * Function to set module to this record instance
     * @param Settings_Vtiger_Module_Model $moduleModel
     * @return Settings_Parameters_Record_Model record model
     */
    public function setModule($moduleModel) {
        $this->module = $moduleModel;
        return $this;
    }

    /**
     * Function to get display value of every field from this record
     * @param string $fieldName
     * @return string|int|null
     */
    public function getDisplayValue($fieldName) {
        $fieldValue = $this->getColumnValue($fieldName);
        switch ($fieldName) {
        case 'modulename' :
            /** @var Settings_Vtiger_Module_Model $module 一覧（Settings_Vtiger_ListView_Model）が setModule() で設定している */
            $module = $this->module;
            $fieldValue = vtranslate($fieldValue,  $module->getParentName().':'.$module->getName());
            break;
        default :
            break;
        }
        return $fieldValue;
    }

    /**
     * @param int $id
     * @return Settings_Parameters_Record_Model
     */
    public static function getInstanceById($id) {
        global $adb;
        
        $record = new self();
        if(empty($id)) {
            return $record;
        }

        $result = $adb->pquery("SELECT
                                    `id`,
                                    `key`,
                                    `value`,
                                    `type`,
                                    `secret`,
                                    `description`
                                FROM
                                    vtiger_parameters
                                WHERE
                                    `id` = ?
                                ORDER BY
                                    `key`
            ", array($id));

        if($adb->num_rows($result) > 0) {
            $record->set("id", $adb->query_result($result, 0, "id"));
            $record->set("key", $adb->query_result($result, 0, "key"));
            $record->set("value" ,$adb->query_result($result, 0, "value"));
            $record->set("type", $adb->query_result($result, 0, "type"));
            $record->set("secret", $adb->query_result($result, 0, "secret"));
            $record->set("description", $adb->query_result($result, 0, "description"));
            $record->id = $record->getId();
        }

        return $record;
    }

    /**
     * @param string $key
     * @return Settings_Parameters_Record_Model
     */
    public static function getInstanceByKey($key) {
        global $adb;
        
        $record = new self();
        if(empty($key)) {
            return $record;
        }

        $result = $adb->pquery("SELECT
                                    `id`,
                                    `key`,
                                    `value`,
                                    `type`,
                                    `secret`,
                                    `description`
                                FROM
                                    vtiger_parameters
                                WHERE
                                    `key` = ?
            ", array($key));

        if($adb->num_rows($result) > 0) {
            $record->set("id", $adb->query_result($result, 0, "id"));
            $record->set("key", $adb->query_result($result, 0, "key"));
            $record->set("value" ,$adb->query_result($result, 0, "value"));
            $record->set("type", $adb->query_result($result, 0, "type"));
            $record->set("secret", $adb->query_result($result, 0, "secret"));
            $record->set("description", $adb->query_result($result, 0, "description"));
            $record->id = $record->getId();
        }

        return $record;
    }

    /**
     * @return void
     */
    public function delete() {
        global $adb;
        $adb->pquery("DELETE FROM vtiger_parameters WHERE `id` = ?", array($this->id));
    }

    /**
     * @return string|int|null
     */
    public function save() {
        global $adb;
        if(empty($this->id)) {
            if(!$this->exsitsKey()) {
                throw new Exception(vtranslate("LBL_DUPLICATE_KEY", 'Settings::Parameters'));
            }
            $adb->pquery("INSERT INTO vtiger_parameters(`key`, `value`, `type`, `secret`, `description`) values(?, ?, ?, ?, ?)"
                , array($this->get('key'), $this->get('value'), $this->getType(), $this->getSecret(), $this->get('description')));

            $id = $adb->pquery("SELECT `id` FROM vtiger_parameters WHERE `key` = ?", array($this->get('key')));
            $this->set('id', $adb->query_result($id, 0, "id"));
        } else {
            if(!$this->canUpdate()) {
                throw new Exception(vtranslate("LBL_DUPLICATE_KEY", 'Settings::Parameters'));
            }
            $adb->pquery("UPDATE vtiger_parameters SET `key` = ?, `value` = ?, `type` = ?, `secret` = ?, `description` = ? WHERE id = ?"
                , array($this->get('key'), $this->get('value'), $this->getType(), $this->getSecret(), $this->get('description'), $this->id));
        }
        return $this->getId();
    }

    /**
     * @return bool
     */
    private function exsitsKey() {
        global $adb;
        $result = $adb->pquery("SELECT `id` FROM vtiger_parameters WHERE `key` = ?", array($this->get('key')));
        if($adb->num_rows($result) > 0) {
            return false;
        }
        return true;
    }

    /**
     * @return bool
     */
    private function canUpdate() {
        global $adb;

        $result = $adb->pquery("SELECT `key` FROM vtiger_parameters WHERE `id` = ?", array($this->id));
        if($adb->num_rows($result) <= 0) {
            throw new Exception("Cannot Update, Update Record Not Found.");
        }

        // 更新前とキーが一致していれば更新可
        if ($this->get('key') == $adb->query_result($result, 0, "key")) {
            return true;
        }

        // 更新前とキーが不一致であれば存在しているか確認
        return $this->exsitsKey();
    }

    /**
     * @return list<Vtiger_Link_Model>
     */
    public function getRecordLinks() {
        $editLink = array(
            'linkurl' => "javascript:Settings_Parameters_Js.triggerEdit(event, '".$this->getId()."')",
            'linklabel' => 'LBL_EDIT',
            'linkicon' => 'icon-pencil'
        );
        $editLinkInstance = Vtiger_Link_Model::getInstanceFromValues($editLink);

        // 削除リンクは表示しない（システム変数は画面からの削除を許可しない）
        return array($editLinkInstance);
    }

    /**
     * パラメーターの値を取得する
     * @param string $key
     * @param string|null $defaultValue
     * @return string|null
     */
    public static function getParameterValue($key, $defaultValue=null) {
        global $adb;

        if(array_key_exists($key, self::$cache)) {
            return self::$cache[$key];
        }

        $value = null;
        $result = $adb->pquery("SELECT `value` FROM vtiger_parameters WHERE `key` = ?",array($key));
        if($adb->num_rows($result) > 0) {
            $value = $adb->query_result($result, 0, "value");
        } else {
            // システム変数に設定されていないパラメーターを取得しようとした時、デフォルト値が入力されていればデフォルト値を返す
            if (!is_null($defaultValue)) {
                return $defaultValue;
            }
        }
        self::$cache[$key] = $value;
        return self::$cache[$key];
    }
}

