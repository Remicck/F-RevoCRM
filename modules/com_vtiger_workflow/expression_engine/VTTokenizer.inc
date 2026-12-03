<?php
/*+*******************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ******************************************************************************/
class VTExpressionToken{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var string トークンの種類（SYMBOL・STRING・INTEGER・FLOAT・OPERATOR・EOF など） */
	public $label;
	/** @var VTExpressionSymbol|string|int|float|null 値（記号・演算子は VTExpressionSymbol、文字列・数値はその値。EOF は null） */
	public $value;

	/**
	 * @param string $label
	 */
	function __construct($label){
		$this->label = $label;
	}
}

/**
 * @param string $token
 * @return string
 */
function _vt_processtoken_id($token){
	return $token;
}

/**
 * @param string $token
 * @return VTExpressionSymbol
 */
function _vt_processtoken_symbol($token){
	return new VTExpressionSymbol($token);
}

class VTExpressionTokenizer{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var VTExpressionToken */
	public $EOF;
	/** @var int */
	public $idx;
	/** @var list<array<int, string>> */
	public $matches;
	/** @var list<string> */
	public $tokenNames;
	/** @var array<string, array{string, callable(string): (VTExpressionSymbol|string|int|float)}> トークン名 => [正規表現, 値への変換関数] */
	public $tokenTypes;

	/**
	 * @param string $expr
	 */
	function __construct($expr){		
		$tokenTypes = array(
				"SPACE" => array('\s+', '_vt_processtoken_id'),
				"SYMBOL" => array('[a-zA-Z][\w]*|\(\w+ : \(\w+\) \w+\)', '_vt_processtoken_symbol'),
				"ESCAPED_SYMBOL" => array('?:`([^`]+)`', '_vt_processtoken_symbol'),
				//"STRING" => array('?:(?:"((?:\\\\"|[^"])+)"|'."'((?:\\\\'|[^'])+)')", 'stripcslashes'),
                //"STRING" => array('?:"((?:\\\\"|[^"])+)"', 'stripcslashes'),
                "STRING" => array("?:'((?:\\\\'|[^'])+)'", 'stripcslashes'),
				"FLOAT" => array('\d+[.]\d+', 'floatval'),
				"INTEGER" => array('\d+', 'intval'),
				'OPERATOR' => array('[+]|[-]|[*]|>=|<=|[<]|[>]|==|\/', '_vt_processtoken_symbol'),
				// NOTE: Any new Operator added should be updated in VTParser.inc::$precedence and operation at VTExpressionEvaluater				
				'OPEN_BRACKET' => array('[(]', '_vt_processtoken_symbol'),
				'CLOSE_BRACKET' => array('[)]', '_vt_processtoken_symbol'),
				'COMMA' => array('[,]', '_vt_processtoken_symbol')
		);
		$tokenReArr = array();
		$tokenNames = array();
		$this->tokenTypes = $tokenTypes;
			
		foreach($tokenTypes as $tokenName => $code){
			list($re, $processtoken) = $code;
			$tokenReArr[] = '('.$re.')';
			$tokenNames[] = $tokenName;
		}
		$this->tokenNames = $tokenNames;
		$tokenRe = '/'.implode('|', $tokenReArr).'/';
		$this->EOF = new VTExpressionToken("EOF");
			
		$matches = array();
		preg_match_all($tokenRe, $expr, $matches, PREG_SET_ORDER);
		$this->matches = $matches;
		$this->idx = 0;
	}
	/**
	 * @return VTExpressionToken
	 */
	function nextToken(){
		$matches = $this->matches;
		$idx = $this->idx;
		if($idx == sizeof($matches)){
			return $this->EOF;
		}else{
			$match = $matches[$idx];
			$this->idx = $idx + 1;
			$i=1;
			while($match[$i]==null){
				$i+=1;
			}
			$tokenName = $this->tokenNames[$i-1];
			$token = new VTExpressionToken($tokenName);
			$token->value = $this->tokenTypes[$tokenName][1]($match[$i]);
			return $token;
		}
	}
}

class VTExpressionSpaceFilter{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var VTExpressionTokenizer */
	public $tokens;

	/**
	 * @param VTExpressionTokenizer $tokens
	 */
	function __construct($tokens){
		$this->tokens = $tokens;
	}

	/**
	 * @return VTExpressionToken
	 */
	function nextToken(){
		do{
			$token = $this->tokens->nextToken();
		}while($token->label == "SPACE");
		return $token;
	}
}


?>