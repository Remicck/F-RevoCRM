<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

	class VTEventCondition{
		// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
		/** @var mixed test() に渡されたデータ（VTEntityData など） */
		public $data;
		/** @var list<list<string|null>|string|VTEventConditionSymbol|null>|null 条件式の構文木。条件が空なら null */
		public $expr;

		/**
		 * @param string|null $expr
		 */
		function __construct($expr){
			if($expr!=''){
				$parser = $this->getParser($expr);
				$this->expr = $parser->statement();
			}else{
				$this->expr = null;
			}
		}
		
		
		/**
		 * @param mixed $obj
		 * @return mixed 条件が無ければ true、あれば式の評価結果
		 */
		function test($obj){
			$this->data = $obj;
			if($this->expr==null){
				return true;
			}else{
				return $this->evaluate($this->expr);
			}
		}
		
		/**
		 * @param string $expr
		 * @return VTEventConditionParserParser
		 */
		private function getParser($expr){
			$ass = new ANTLRStringStream($expr);
			$lex = new VTEventConditionParserLexer($ass);
			$cts = new CommonTokenStream($lex);
			$tap = new VTEventConditionParserParser($cts);
			return $tap;
		}
		
		
		/**
		 * @param list<list<string|null>|string|VTEventConditionSymbol|null>|list<string|null>|string|VTEventConditionSymbol|null $expr
		 * @return mixed
		 */
		private function evaluate($expr){
			if(is_array($expr)){
				$oper = $expr[0];
				if($oper=='.'){
					$out = $this->data;
					$syms = array_slice($expr, 1);
					foreach($syms as $sym){
						$out = $this->get($out, $sym->name);
					}
					return $out;
				}else{
					$evaled = array_map(array($this, 'evaluate'), array_slice($expr, 1));
					switch($oper){
						case "in":
							if (!is_array($evaled[1])) {
								// in の右辺はリスト。リストでなければ元のコードと同じく in_array() の TypeError にする
								throw new TypeError('in_array(): Argument #2 ($haystack) must be of type array, ' . get_debug_type($evaled[1]) . ' given');
							}
							return in_array($evaled[0], $evaled[1]);
						case "==":
							return $evaled[0] == $evaled[1];
						case "list":
							return $evaled;
						default:
							return false;
					}
				}
			}else{
				if($expr instanceof VTEventConditionSymbol){
					return $this->get($this->data, $expr->name);
				}else{
					return $expr;
				}
			}
		}
		
		/**
		 * @param mixed $obj 配列、または get<Field>() を持つオブジェクト
		 * @param string $field
		 * @return mixed
		 */
		private function get($obj, $field){
			if(is_array($obj)){
				return $obj[$field];
			}else{
				$func = "get".ucwords($field);
				return $obj->$func();
			}
			
		}
	}
?>