<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
	class VTConditionalExpression{
		// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
		/** @var array<string, mixed> 式の変数（sym）の値 */
		public $env;
		/** @var array{0: string, 1: mixed, 2: mixed} 演算子・左辺・右辺（子は同じ形の配列、葉は [種類, 値] のトークン） */
		public $expTree;

		/**
		 * @param string $expression
		 */
		public function __construct($expression){
			$parser = new VTConditionalParser($expression);
			$this->expTree = $parser->parse();
		}

		/**
		 * @param array<string, mixed> $data
		 * @return bool|null
		 */
		public function evaluate($data){
			$this->env=$data;
			return $this->evalGate($this->expTree);
		}
		
		/**
		 * @param array<int, mixed> $tree
		 * @return bool|null
		 */
		private function evalGate($tree){
			if(in_array($tree[0], array("and", "or"))){
				/** @var array<int, mixed> $left and・or の子は部分木（parse() が組んだ配列） */
				$left = $tree[1];
				/** @var array<int, mixed> $right */
				$right = $tree[2];
				switch($tree[0]){
					case "and":
						return $this->evalGate($left) and $this->evalGate($right);
					case "or":
						return $this->evalGate($left) or $this->evalGate($right);
				}
				return null;
			}else{
				return $this->evalCondition($tree);
			}
		}
		
		/**
		 * @param array<int, mixed> $tree
		 * @return bool|null
		 */
		private function evalCondition($tree){
			switch($tree[0]){
				case "=":
					/** @var array{string, string} $leftNode = の両辺は葉のトークン [種類, 値] */
					$leftNode = $tree[1];
					/** @var array{string, string} $rightNode */
					$rightNode = $tree[2];
					/** @var string|int|float|null $leftValue 項目の値か数値の文字列 */
					$leftValue = $this->getVal($leftNode);
					/** @var string|int|float|null $rightValue */
					$rightValue = $this->getVal($rightNode);
					return (int)$leftValue == (int)$rightValue;
			}
			return null;
		}
		
		/**
		 * @param array{string, string} $node [種類（sym・num）, 値]
		 * @return mixed
		 */
		private function getVal($node){
			list($valueType, $value) = $node;
			switch($valueType){
				case "sym":
					return $this->env[$value];
				case "num":
					return $value;
			}
		}
	}
	
class VTParseFailed extends Exception { }
	
/**
 * This is a simple parser for conditional expressions used to trigger workflow actions.
 * 
 */
class VTConditionalParser{
	
		
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var int */
	public $pos;
	/** @var list<array{string, string}> [種類（op・num・sym）, 値] */
	public $tokens;

	/**
	 * @param string $expr
	 */
	public function __construct($expr){
		$this->tokens = $this->getTokens($expr);
		$this->pos = 0;
	}
	
	/**
	 * @param string $expression
	 * @return list<array{string, string}>
	 */
	private function getTokens($expression){
		preg_match_all('/and|or|\\d+|=|\\w+|\\(|\\)/',$expression, $matches, PREG_SET_ORDER);
		$tokens=array();
		foreach($matches as $arr){
			$tokenVal = $arr[0];
			if(in_array($tokenVal, array("and", "or", "=", "(", ")"))){
				$tokenType = "op";
			}else if(is_numeric($tokenVal)){
				$tokenType = "num";
			}else{
				$tokenType = "sym";
			}
			$tokens[]=array($tokenType, $tokenVal);
		}
		return $tokens;
	}
	
	
	/**
	 * @return array{0: string, 1: mixed, 2: mixed} 演算子・左辺・右辺（子は同じ形の配列、葉は [種類, 値] のトークン）
	 */
	public function parse(){
		$op =  array(
			"and"=>array("op", "and"),
			"or"=>array("op", "or"),
			"="=>array("op", "="),
			"("=>array("op", "("),
			")"=>array("op", ")"));

		if($this->peek()==$op['(']){
			$this->nextToken();
			$left = $this->parse();
			if($this->nextToken()!= $op[')']){
				throw new VTParseFailed();
			}
		}else{
			$left = $this->cond();
		}
		if(sizeof($this->tokens)>$this->pos and in_array($this->peek(), array($op["and"], $op["or"]))){
			$nt = $this->nextToken();
			return array($nt[1], $left, $this->parse());
		}else{
			return $left;
		}
	}
	
	/**
	 * @return array{string, array{string, string}, array{string, string}}
	 */
	private function cond(){
		$left = $this->nextToken();
		$operator = $this->nextToken();
		$right = $this->nextToken();
		return array($operator[1], $left, $right);
	}
	
	/**
	 * @return array{string, string}
	 */
	private function peek(){
		return $this->tokens[$this->pos];
	}
	
	/**
	 * @return array{string, string}
	 */
	private function nextToken(){
		$this->pos+=1;
		return $this->tokens[$this->pos - 1];
	}
}
	
?>