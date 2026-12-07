<?php

/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

require_once __DIR__ . '/VTEventConditionSymbol.php';
require_once __DIR__ . '/VTEventConditionParser.php';

/**
 * イベントハンドラの登録条件。書き方は VTEventConditionParser を参照。
 *
 * 判定は緩い比較（== と in_array の第 3 引数なし）。
 * 値は、対象が配列ならキー、オブジェクトなら get<項目名>() で読む。
 */
class VTEventCondition
{
    /** @var array{0: '=='|'in', 1: VTEventConditionSymbol, 2: string|array<int, string>}|null */
    public ?array $expr;

    public mixed $data = null;

    /**
     * @param string|null $expr 条件。空・null は「いつも真」
     */
    public function __construct(?string $expr)
    {
        $this->expr = $expr !== null && $expr !== '' ? VTEventConditionParser::parse($expr) : null;
    }

    public function test(mixed $obj): bool
    {
        $this->data = $obj;
        if ($this->expr === null) {
            return true;
        }
        $value = $this->get($obj, $this->expr[1]->name);
        $operand = $this->expr[2];
        if ($this->expr[0] === 'in') {
            return is_array($operand) && in_array($value, array_slice($operand, 1));
        }

        return $value == $operand;
    }

    private function get(mixed $obj, string $field): mixed
    {
        if (is_array($obj)) {
            return $obj[$field];
        }
        $func = 'get' . ucwords($field);
        if (!is_object($obj)) {
            throw new \Error(sprintf('Call to a member function %s() on %s', $func, get_debug_type($obj)));
        }

        return $obj->$func();
    }
}
