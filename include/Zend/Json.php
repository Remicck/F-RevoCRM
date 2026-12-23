<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

/**
 * Legacy Zend_Json compatibility shim backed by PHP's native json_encode / json_decode.
 *
 * 既存コード・Smarty テンプレートからの Zend_Json / Zend_JSON / ZEND_JSON 呼び出しと
 * F-RevoCRM 独自の日本語エラー整形仕様を維持しつつ、廃止済みの ZF1 Encoder/Decoder への依存を除去する。
 */
class Zend_Json
{
	/**
	 * How objects should be decoded -- associative arrays or as stdClass.
	 */
	const TYPE_ARRAY = 1;
	const TYPE_OBJECT = 0;

	/**
	 * 後方互換性のために残置（PHP 8+ では常にネイティブ ext-json を使用する）。
	 * @var bool
	 */
	public static $useBuiltinEncoderDecoder = false;

	/**
	 * Decodes the given $encodedValue string which is encoded in the JSON format.
	 *
	 * @param string|null $encodedValue
	 * @param int $objectDecodeType
	 * @return mixed
	 */
	public static function decode($encodedValue, $objectDecodeType = Zend_Json::TYPE_ARRAY)
	{
		if ($encodedValue === null || $encodedValue === '') {
			return null;
		}
		return json_decode((string)$encodedValue, (bool)$objectDecodeType);
	}

	/**
	 * Encodes the mixed $valueToEncode into the JSON format.
	 *
	 * @param mixed $valueToEncode
	 * @param bool $cycleCheck 後方互換引数
	 * @return string|false
	 */
	public static function encode($valueToEncode, $cycleCheck = false)
	{
		$objectClass = '';
		if (!empty($valueToEncode) && is_object($valueToEncode)) {
			$objectClass = get_class($valueToEncode);
		}
		if (
			$objectClass != 'State'
			&& is_array($valueToEncode)
			&& !empty($valueToEncode['error'])
			&& is_array($valueToEncode['error'])
			&& !empty($valueToEncode['error']['message'])
			&& is_string($valueToEncode['error']['message'])
			&& preg_match('/[一-龠]+|[ぁ-ん]+|[ァ-ヴー]+|[ａ-ｚＡ-Ｚ０-９]+/u', $valueToEncode['error']['message']) === 1
		) {
			return json_encode($valueToEncode, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
		}
		return json_encode($valueToEncode);
	}
}
