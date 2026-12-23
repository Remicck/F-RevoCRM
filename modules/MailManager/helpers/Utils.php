<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

/**
 * メール本文内のインライン添付画像 (cid:...) を HTMLPurifier で許可するためのスキーム定義。
 */
class MailManager_HTMLPurifier_URIScheme_cid extends HTMLPurifier_URIScheme {
	public $browsable = true;
	public $may_omit_host = true;

	public function doValidate(&$uri, $config, $context) {
		$uri->userinfo = null;
		$uri->host = null;
		$uri->port = null;
		$uri->query = null;
		$uri->fragment = null;
		// Content-ID は RFC 2392 に準じた安全な文字のみ許可する
		return is_string($uri->path) && $uri->path !== '' && preg_match('/^[A-Za-z0-9._@%+\-]+$/', $uri->path) === 1;
	}
}

class MailManager_Utils_Helper {

	/** @var HTMLPurifier|null */
	private static $purifierInstance = null;

	public static function safe_html_string($string) {
		if (!is_string($string) || $string === '') {
			return (string)$string;
		}

		// HipChat 等が送る閉じタグなしの <?xml ...> 宣言が残ると本文が途切れるため除去する
		$string = preg_replace('/<\?xml\b[^>]*\??>/i', '', $string);
		if (!is_string($string)) {
			return '';
		}

		return self::getPurifier()->purify($string);
	}

	private static function getPurifier() {
		if (self::$purifierInstance !== null) {
			return self::$purifierInstance;
		}

		HTMLPurifier_URISchemeRegistry::instance()->register('cid', new MailManager_HTMLPurifier_URIScheme_cid());

		global $default_charset, $root_directory;
		$charset = !empty($default_charset) ? $default_charset : 'UTF-8';
		$cacheDir = (!empty($root_directory) ? rtrim($root_directory, '/\\') : dirname(__DIR__, 3)) . '/test/vtlib';

		$config = HTMLPurifier_Config::createDefault();
		$config->set('Core.Encoding', $charset);
		if (is_dir($cacheDir) && is_writable($cacheDir)) {
			$config->set('Cache.SerializerPath', $cacheDir);
		} else {
			$config->set('Cache.DefinitionImpl', null);
		}
		$config->set('CSS.AllowTricky', true);
		$config->set('Attr.EnableID', true);
		$config->set('URI.AllowedSchemes', array(
			'http' => true,
			'https' => true,
			'mailto' => true,
			'ftp' => true,
			'nntp' => true,
			'news' => true,
			'cid' => true,
		));

		self::$purifierInstance = new HTMLPurifier($config);
		return self::$purifierInstance;
	}

	public static function allowedFileExtension($filename) {
		$parts = explode('.', $filename);
		if (php7_count($parts) > 1) {
			$extension = $parts[php7_count($parts)-1];
			return (in_array(strtolower($extension), vglobal('upload_badext')) === false);
		}
		return false;
	}

	public static function emitJSON($object) {
		Zend_Json::$useBuiltinEncoderDecoder = true;
		echo Zend_Json::encode($object);
	}
}