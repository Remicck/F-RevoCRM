<?php

/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

require_once dirname(__DIR__, 2) . '/vendor/adodb/adodb-php/adodb-xmlschema.inc.php';

/**
 * vtiger の schema/DatabaseSchema.xml が使用する <table alter="true"> と
 * テーブルレベル <constraint> / <opt> を、Composer 管理の adodb/adodb-php を
 * 直接改変せずにサポートするためのサブクラス。
 */
class VtigerDbTable extends dbTable
{
    /** @var string|null */
    public $alter = null;

    public function __construct(&$parent, $attributes = null)
    {
        parent::__construct($parent, $attributes);
        if (is_array($attributes) && isset($attributes['ALTER'])) {
            $this->alter = (string)$attributes['ALTER'];
        }
    }

    public function _tag_cdata(&$parser, $cdata)
    {
        $this->currentElement = strtoupper($this->currentElement);

        switch ($this->currentElement) {
            case 'CONSTRAINT':
                if (isset($this->current_field)) {
                    $this->addFieldOpt($this->current_field, $this->currentElement, $cdata);
                } else {
                    $this->addTableOpt($cdata, 'CONSTRAINTS');
                }
                break;
            case 'OPT':
                $this->addTableOpt($cdata, 'mysql');
                break;
            default:
                parent::_tag_cdata($parser, $cdata);
                break;
        }
    }

    public function addTableOpt($opt, $key = null)
    {
        if ($key !== null) {
            if (isset($this->opts[$key])) {
                $this->opts[$key] .= $opt;
            } else {
                $this->opts[$key] = $opt;
            }
            return $this->opts;
        }
        return parent::addTableOpt($opt);
    }

    public function create(&$xmls)
    {
        if (!isset($this->alter) || $this->alter === '' || $this->alter === 'false') {
            return parent::create($xmls);
        }

        // vtiger 独自拡張: <table name="..." alter="true"> は既存テーブルへの制約追加用 ALTER TABLE を生成する
        $dict = $xmls->dict;
        $tableName = $dict->TableName($this->name);
        $alterPrefix = 'ALTER TABLE ' . $tableName . ' ';
        $clauses = [];

        if (!empty($this->flds)) {
            $fldarray = [];
            foreach ($this->flds as $fld) {
                $fldarray[] = $fld;
            }
            $colSqls = $dict->ChangeTableSQL($this->name, $fldarray, false);
            if (is_array($colSqls)) {
                foreach ($colSqls as $stmt) {
                    $clauses[] = preg_replace('/^ALTER TABLE\s+\S+\s+/i', '', trim((string)$stmt));
                }
            }
        }

        $alterSql = $alterPrefix;
        if (!empty($clauses)) {
            $alterSql .= implode(",\n", $clauses);
        }
        if (isset($this->opts['CONSTRAINTS']) && trim($this->opts['CONSTRAINTS']) !== '') {
            $alterSql .= "\n" . trim($this->opts['CONSTRAINTS']);
        }
        $upperKey = $dict->upperName . '_CONSTRAINTS';
        if (isset($this->opts[$upperKey]) && trim($this->opts[$upperKey]) !== '') {
            $alterSql .= "\n" . trim($this->opts[$upperKey]);
        }

        $sql = [];
        if (trim($alterSql) !== trim($alterPrefix)) {
            $sql[] = $alterSql;
        }

        if (is_array($this->indexes)) {
            foreach ($this->indexes as $index) {
                $sql = array_merge($sql, $index->create($xmls));
            }
        }

        return $sql;
    }
}

class VtigerAdoSchema extends adoSchema
{
    public function _tag_open(&$parser, $tag, $attributes)
    {
        if (strtoupper($tag) === 'TABLE') {
            $this->obj = new VtigerDbTable($this, $attributes);
            xml_set_object($parser, $this->obj);
            return;
        }
        parent::_tag_open($parser, $tag, $attributes);
    }
}
