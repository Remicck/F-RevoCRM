<?php
/*+*******************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ******************************************************************************/
class VTExpressionTreeNode{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var non-empty-list<VTExpressionTreeNode|VTExpressionSymbol|string|int|float> 先頭が演算子・関数名、残りが引数 */
	public $arr;

	/**
	 * @param non-empty-list<VTExpressionTreeNode|VTExpressionSymbol|string|int|float> $arr
	 */
	function __construct($arr){
		$this->arr = $arr;
	}

	/**
	 * @return list<VTExpressionTreeNode|VTExpressionSymbol|string|int|float>
	 */
	function getParams(){
		$arr = $this->arr;
		return array_slice($arr, 1, sizeof($arr)-1);
	}

	/**
	 * @return VTExpressionSymbol 演算子・関数名
	 */
	function getName(){
		return $this->arr[0];
	}
}


class VTExpressionSymbol{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var string */
	public $value;

	/**
	 * @param string $value
	 */
	function __construct($value){
		$this->value = $value;
	}

	function __toString(){
		return "VTExpressionSymbol({$this->value})";
	}
}

class VTExpressionParser{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var list<VTExpressionToken> 先読みしたトークン */
	public $tokenQueue;
	/** @var VTExpressionSpaceFilter */
	public $tokens;

	/**
	 * @param VTExpressionSpaceFilter $tokens
	 */
	function __construct($tokens){
		$this->tokens = $tokens;
		$this->tokenQueue = array();
	}

	/**
	 * @return VTExpressionToken
	 */
	function nextToken(){
		if(sizeof($this->tokenQueue)==0){
			return $this->tokens->nextToken();
		}else{
			return array_shift($this->tokenQueue);
		}
	}

	/**
	 * @param int $n
	 * @return VTExpressionToken
	 */
	function la($n = 1){
		for($i=sizeof($this->tokenQueue); $i<$n; $i++){
			$token = $this->tokens->nextToken();
			$this->tokenQueue[] = $token;
		}
		return $this->tokenQueue[$n-1];
	}

	/**
	 * @param string $label
	 * @param VTExpressionSymbol $value
	 * @return void
	 */
	function consume($label, $value){
		$token=$this->nextToken();
		if($token->label!=$label || $token->value!=$value){
			throw new Exception("Was expecting a $label of value $value got a {$token->label} of {$token->value} instead.");
		}
	}

	/**
	 * @param string $sym
	 * @return void
	 */
	function consumeSymbol($sym){
		$this->consume('SYMBOL', new VTExpressionSymbol($sym));
	}


	/**
	 * @param string $label
	 * @param VTExpressionSymbol $value
	 * @param VTExpressionToken $token
	 * @return bool
	 */
	function check($token, $label, $value){
		return $token->label == $label && $token->value==$value;
	}

	/**
	 * @param string $sym
	 * @param VTExpressionToken $token
	 * @return bool
	 */
	function checkSymbol($token, $sym){
		return $this->check($token, 'SYMBOL', new VTExpressionSymbol($sym));
	}

	/**
	 * @return VTExpressionTreeNode|VTExpressionSymbol|string|int|float
	 */
	function atom(){
		$token = $this->nextToken();
		switch($token->label){
			case "STRING":
				return $token->value;
			case "INTEGER":
				return $token->value;
			case "FLOAT":
				return $token->value;
			case "SYMBOL":
				return $token->value;
			case "OPEN_BRACKET":
				$val = $this->expression();
				$close = $this->nextToken();
				if($close->label != 'CLOSE_BRACKET'){
					throw new Exception("Was expecting a close bracket");
				}
				return $val;
			default:
				throw new Exception();
		}
	}

	/**
	 * @return VTExpressionTreeNode
	 */
	function ifCondition(){
		$this->consumeSymbol('if');
		$cond = $this->expression();
		$this->consumeSymbol('then');
		$ifTrue = $this->expression();
		$this->consumeSymbol('else');
		if($this->checkSymbol($this->la(), 'if')){
			$ifFalse = $this->ifCondition();
		}else{
			$ifFalse = $this->expression();
			$this->consumeSymbol('end');
		}
		return new VTExpressionTreeNode(array(new VTExpressionSymbol('if'), $cond, $ifTrue, $ifFalse));
	}

	/**
	 * @return VTExpressionTreeNode|VTExpressionSymbol|string|int|float
	 */
	function expression(){
		$la1 = $this->la(1);
		$la2 = $this->la(2);
		if($this->checkSymbol($la1, 'if')){
			return $this->ifCondition();
		}else if($la1->label=='SYMBOL' && $la2->label=='OPEN_BRACKET'){
			$arr = array($this->nextToken()->value);
			$this->nextToken();
			if($this->la()->label != 'CLOSE_BRACKET'){
				$arr[] = $this->expression();
				$comma = $this->nextToken();
				while($comma->label == 'COMMA'){
					$arr[] = $this->expression();
					$comma = $this->nextToken();
				}
				if($comma->label != 'CLOSE_BRACKET'){
					throw new Exception("Was expecting a closing bracket");
				}
			}else{
				$this->consume('CLOSE_BRACKET', new VTExpressionSymbol(')'));
			}
			return new VTExpressionTreeNode($arr);
		}else{
			return $this->binOp();
		}
	}

	/** @var list<list<string>> 優先順位の低い順ではなく、添字の大きいほうが先に結合を試す演算子の組 */
	var $precedence = array(
		array('*', '/'),
		array('+', '-'),
		array('and', 'or'),
		array('==', '>=', '<=', '>', '<')		
	);

	/**
	 * @return VTExpressionTreeNode|VTExpressionSymbol|string|int|float
	 */
	function binOp(){
		return $this->binOpPrec(sizeof($this->precedence)-1);
	}

	/**
	 * @param int $prec
	 * @return VTExpressionTreeNode|VTExpressionSymbol|string|int|float
	 */
	private function binOpPrec($prec){
		if($prec>=0){
			$lhs = $this->binOpPrec($prec-1);
			$la = $this->la();
			if($la->label == 'OPERATOR' && in_array($la->value->value, $this->precedence[$prec])){
				$operator = $this->nextToken()->value;
				$rhs = $this->binOpPrec($prec);
				return new VTExpressionTreeNode(array($operator, $lhs, $rhs));
			}else{
				return $lhs;
			}
		}else{
			return $this->unaryOp();
		}
	}

	/**
	 * @return VTExpressionTreeNode|VTExpressionSymbol|string|int|float
	 */
	function unaryOp(){
		$la = $this->la();
		if($la->label=="OPERATOR" && in_array($la->value->value, array('+', '-'))){
			$token = $this->nextToken();
			$operator = $la->value;
			$operand = $this->unaryOp();
			return new VTExpressionTreeNode(array($operator, $operand));
		}else{
			return $this->atom();
		}
	}
}
?>