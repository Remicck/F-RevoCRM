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

/**
 * イベントハンドラの条件式を解析・評価する。
 *
 * 旧 ANTLR 3.1 PHP Runtime (libraries/antlr) で解析していた 2 構文をネイティブ実装する:
 *   - SYMBOL == 'value'
 *   - SYMBOL in ['value1', 'value2', ...]
 */
class VTEventCondition {
	/** @var array<int, mixed>|null */
	public $expr = null;

	/** @var mixed */
	public $data = null;

	/**
	 * @param string $expr
	 */
	function __construct($expr) {
		$expr = is_string($expr) ? trim($expr) : '';
		if ($expr !== '') {
			$this->expr = $this->parse($expr);
		} else {
			$this->expr = null;
		}
	}

	/**
	 * @param mixed $obj
	 * @return bool
	 */
	function test($obj) {
		$this->data = $obj;
		if ($this->expr === null) {
			return true;
		}
		return (bool)$this->evaluate($this->expr);
	}

	/**
	 * 条件式文字列を AST 配列へ変換する。
	 *
	 * @param string $expr
	 * @return array<int, mixed>
	 */
	private function parse($expr) {
		// 構文 1: SYMBOL == 'string' (または "string")
		if (preg_match('/^([A-Za-z_][A-Za-z0-9_]*)\s*==\s*(\'(?:\\\\.|[^\'\\\\])*\'|"(?:\\\\.|[^"\\\\])*")$/u', $expr, $m)) {
			$symbol = new VTEventConditionSymbol($m[1]);
			$value = stripcslashes(substr($m[2], 1, -1));
			return array('==', $symbol, $value);
		}

		// 構文 2: SYMBOL in ['str1', 'str2', ...]
		if (preg_match('/^([A-Za-z_][A-Za-z0-9_]*)\s+in\s*\[\s*(.*)\s*\]$/isu', $expr, $m)) {
			$symbol = new VTEventConditionSymbol($m[1]);
			$listContent = trim($m[2]);
			$elements = array('list');

			if ($listContent !== '') {
				$pos = 0;
				$len = strlen($listContent);
				while ($pos < $len) {
					while ($pos < $len && ctype_space($listContent[$pos])) {
						$pos++;
					}
					if (!preg_match('/\G(\'(?:\\\\.|[^\'\\\\])*\'|"(?:\\\\.|[^"\\\\])*")/u', $listContent, $strMatch, 0, $pos)) {
						throw new InvalidArgumentException("Invalid VTEventCondition list literal: {$expr}");
					}
					$elements[] = stripcslashes(substr($strMatch[1], 1, -1));
					$pos += strlen($strMatch[0]);

					while ($pos < $len && ctype_space($listContent[$pos])) {
						$pos++;
					}
					if ($pos < $len) {
						if ($listContent[$pos] !== ',') {
							throw new InvalidArgumentException("Expected ',' in VTEventCondition list: {$expr}");
						}
						$pos++;
					}
				}
			}

			return array('in', $symbol, $elements);
		}

		throw new InvalidArgumentException("Invalid VTEventCondition expression: {$expr}");
	}

	/**
	 * @param mixed $expr
	 * @return mixed
	 */
	private function evaluate($expr) {
		if (is_array($expr)) {
			$oper = $expr[0];
			if ($oper === '.') {
				$out = $this->data;
				$syms = array_slice($expr, 1);
				foreach ($syms as $sym) {
					$out = $this->get($out, $sym->name);
				}
				return $out;
			}
			$evaled = array_map(array($this, 'evaluate'), array_slice($expr, 1));
			switch ($oper) {
				case 'in':
					return is_array($evaled[1]) && in_array($evaled[0], $evaled[1]);
				case '==':
					return $evaled[0] == $evaled[1];
				case 'list':
					return $evaled;
				default:
					return false;
			}
		}

		if ($expr instanceof VTEventConditionSymbol) {
			return $this->get($this->data, $expr->name);
		}
		return $expr;
	}

	/**
	 * @param mixed $obj
	 * @param string $field
	 * @return mixed
	 */
	private function get($obj, $field) {
		if (is_array($obj)) {
			return $obj[$field] ?? null;
		}
		$func = 'get' . ucwords($field);
		return $obj->$func();
	}
}