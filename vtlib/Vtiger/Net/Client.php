<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

/**
 * Provides API to work with HTTP Connection.
 * Backed by Composer-managed guzzlehttp/guzzle (replaces legacy PEAR HTTP_Request).
 * @package vtlib
 */
class Vtiger_Net_Client {
	/** @var Client|null */
	var $client;

	/** @var string */
	var $url;

	/** @var mixed */
	var $response;

	/** @var array<string, string> */
	private $headers = array();

	/** @var list<array{name: string, path: string, contentType: string}> */
	private $files = array();

	/** @var bool */
	private $hasError = false;

	/**
	 * Constructor
	 * @param string $url URL of the site
	 * @param Client|null $httpClient Optional custom Guzzle client (e.g. for testing)
	 */
	function __construct($url, ?Client $httpClient = null) {
		$this->client = $httpClient;
		$this->setURL($url);
	}

	/**
	 * Set another url for this instance
	 * @param string $url URL to use go forward
	 */
	function setURL($url) {
		$this->url = $url;
		if ($this->client === null) {
			$this->client = new Client();
		}
		$this->response = false;
		$this->headers = array();
		$this->files = array();
		$this->hasError = false;
		$this->setDefaultHeaders();
	}

	function setDefaultHeaders() {
		$headers = array();
		global $site_URL;
		$baseUrl = is_string($site_URL) ? $site_URL : '';
		if (isset($_SERVER)) {
			$headers['referer'] = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ($baseUrl . '?noreferer');
			if (isset($_SERVER['HTTP_USER_AGENT'])) {
				$headers['user-agent'] = $_SERVER['HTTP_USER_AGENT'];
			}
		} else {
			$headers['referer'] = ($baseUrl . '?noreferer');
		}
		$this->setHeaders($headers);
	}

	/**
	 * Set custom HTTP Headers
	 * @param array<string, string> $values HTTP Header and Value Pairs
	 */
	function setHeaders($values) {
		if (!is_array($values)) {
			return;
		}
		foreach ($values as $key => $value) {
			$this->headers[$key] = $value;
		}
	}

	/**
	 * Perform a GET request
	 * @param array<string, mixed>|false $params key-value pair or false
	 * @param int|float|null $timeout timeout value in seconds
	 * @return string|false
	 */
	function doGet($params = false, $timeout = null) {
		$options = array(
			'headers' => $this->headers,
			'http_errors' => false,
		);
		if ($timeout) {
			$options['timeout'] = $timeout;
		}
		if (is_array($params) && !empty($params)) {
			$options['query'] = $params;
		}

		return $this->sendRequest('GET', $options);
	}

	/**
	 * Perform a POST request
	 * @param array<string, mixed>|string|false $params key-value pair, raw string, or false
	 * @param int|float|null $timeout timeout value in seconds
	 * @return string|false
	 */
	function doPost($params = false, $timeout = null) {
		$options = array(
			'headers' => $this->headers,
			'http_errors' => false,
		);
		if ($timeout) {
			$options['timeout'] = $timeout;
		}

		if (!empty($this->files)) {
			$multipart = array();
			if (is_array($params)) {
				foreach ($params as $key => $value) {
					$multipart[] = array(
						'name' => (string)$key,
						'contents' => (string)$value,
					);
				}
			}
			foreach ($this->files as $file) {
				$handle = @fopen($file['path'], 'r');
				if ($handle !== false) {
					$multipart[] = array(
						'name' => $file['name'],
						'contents' => $handle,
						'filename' => basename($file['path']),
						'headers' => array('Content-Type' => $file['contentType']),
					);
				}
			}
			$options['multipart'] = $multipart;
		} elseif ($params !== false && $params !== null) {
			if (is_string($params)) {
				$options['body'] = $params;
			} elseif (is_array($params)) {
				$options['form_params'] = $params;
			}
		}

		return $this->sendRequest('POST', $options);
	}

	/**
	 * Add File to Send with a post
	 * @param string $inputName file upload fieldname
	 * @param string $filePath path of file to add
	 * @param string $fileContentType file content type of file being uploaded
	 */
	function addFiles($inputName, $filePath, $fileContentType = 'application/octet-stream') {
		$this->files[] = array(
			'name' => (string)$inputName,
			'path' => (string)$filePath,
			'contentType' => (string)$fileContentType,
		);
	}

	/**
	 * Did last request result in error?
	 * @return bool
	 */
	function wasError() {
		return $this->_isError();
	}

	/**
	 * Tell whether the last request failed with a transport error.
	 * @return bool
	 */
	function _isError() {
		return $this->hasError;
	}

	/**
	 * Disconnect this instance (no-op for Guzzle).
	 */
	function disconnect() {
		// Guzzle manages connection pooling automatically.
	}

	/**
	 * Execute HTTP request via Guzzle.
	 *
	 * @param string $method
	 * @param array<string, mixed> $options
	 * @return string|false
	 */
	private function sendRequest($method, array $options) {
		$this->hasError = false;
		$this->response = false;

		if ($this->client === null) {
			$this->client = new Client();
		}

		try {
			$psrResponse = $this->client->request($method, $this->url, $options);
			$this->response = $psrResponse;
			$content = (string)$psrResponse->getBody();
		} catch (GuzzleException $e) {
			$this->hasError = true;
			$this->response = $e;
			$content = false;
		}

		$this->disconnect();
		return $content;
	}
}
