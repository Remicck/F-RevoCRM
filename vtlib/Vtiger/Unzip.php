<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

/**
 * Provides API to make working with zip file extractions easy.
 * Backed by PHP's native ZipArchive (replaces legacy dUnzip2).
 * @package vtlib
 */
class Vtiger_Unzip {

	/** @var string */
	public $fileName;

	/** @var bool */
	public $debug = false;

	/** @var array<string, array<string, mixed>>|null */
	public $compressedList = null;

	/** @var ZipArchive|null */
	private $archive = null;

	/** @var bool */
	private $isOpen = false;

	public function __construct($fileName, $overwrite = true) {
		$this->fileName = $fileName;
	}

	public function __destruct() {
		$this->close();
	}

	private function ensureArchive() {
		if ($this->isOpen && $this->archive !== null) {
			return true;
		}
		if (!class_exists('ZipArchive') || !is_file($this->fileName)) {
			return false;
		}
		$this->archive = new ZipArchive();
		if ($this->archive->open($this->fileName) !== true) {
			$this->archive = null;
			return false;
		}
		$this->isOpen = true;
		return true;
	}

	public function close() {
		if ($this->isOpen && $this->archive !== null) {
			$this->archive->close();
		}
		$this->isOpen = false;
		$this->archive = null;
	}

	public function debugMsg($level, $string) {
		if ($this->debug) {
			if ($level == 1) {
				echo "<b style='color: #777'>Vtiger_Unzip:</b> $string<br>";
			} elseif ($level == 2) {
				echo "<b style='color: #F00'>Vtiger_Unzip:</b> $string<br>";
			}
		}
	}

	/**
	 * Return list of entries inside the zip archive.
	 * @param string|false $stopOnFile
	 * @return array<string, array<string, mixed>>
	 */
	public function getList($stopOnFile = false) {
		if ($this->compressedList !== null && $stopOnFile === false) {
			return $this->compressedList;
		}
		if (!$this->ensureArchive()) {
			return array();
		}

		$list = array();
		for ($i = 0; $i < $this->archive->numFiles; $i++) {
			$stat = $this->archive->statIndex($i);
			if ($stat === false) {
				continue;
			}
			$name = $stat['name'];
			$list[$name] = array(
				'file_name' => $name,
				'compression_method' => $stat['comp_method'],
				'version_needed' => 0,
				'lastmod_datetime' => $stat['mtime'],
				'crc-32' => str_pad(dechex($stat['crc']), 8, '0', STR_PAD_LEFT),
				'compressed_size' => $stat['comp_size'],
				'uncompressed_size' => $stat['size'],
			);
			if ($stopOnFile !== false && $stopOnFile === $name) {
				return $list;
			}
		}

		if ($stopOnFile === false) {
			$this->compressedList = $list;
		}
		return $list;
	}

	/**
	 * Extract a single entry to disk or return its contents as a string when $targetFileName is false.
	 * @param string $compressedFileName
	 * @param string|false $targetFileName
	 * @param int|false $applyChmod
	 * @return string|bool
	 */
	public function unzip($compressedFileName, $targetFileName = false, $applyChmod = 0755) {
		if (!$this->ensureArchive()) {
			return false;
		}
		$contents = $this->archive->getFromName($compressedFileName);
		if ($contents === false) {
			return false;
		}
		if ($targetFileName === false) {
			return $contents;
		}
		$targetDir = dirname($targetFileName);
		if (!is_dir($targetDir)) {
			@mkdir($targetDir, 0755, true);
		}
		$written = file_put_contents($targetFileName, $contents);
		if ($written === false) {
			return false;
		}
		if ($applyChmod) {
			@chmod($targetFileName, $applyChmod);
		}
		return true;
	}

	/**
	 * Extract all entries into $targetDir.
	 */
	public function unzipAll($targetDir = false, $baseDir = '', $maintainStructure = true, $applyChmod = 0755) {
		if ($targetDir === false) {
			$targetDir = dirname(__FILE__) . '/';
		}
		$lista = $this->getList();
		foreach ($lista as $fileName => $trash) {
			if (substr($fileName, -1, 1) == '/') {
				continue;
			}
			$dirname = dirname($fileName);
			if ($baseDir !== '' && substr($dirname, 0, strlen($baseDir)) != $baseDir) {
				continue;
			}
			$outPath = $maintainStructure
				? "$targetDir/$dirname/" . basename($fileName)
				: "$targetDir/" . basename($fileName);
			$this->unzip($fileName, $outPath, $applyChmod);
		}
	}

	/**
	 * Check existence of path in the given array
	 * @access private
	 */
	function __checkPathInArray($path, $pathArray) {
		foreach($pathArray as $checkPath) {
			if(strpos($path, $checkPath) === 0)
				return true;
		}
		return false;
	}

	/**
	 * Check if the file path is directory
	 * @param String Zip file path
	 */
	function isdir($filepath) {
		if(substr($filepath, -1, 1) == "/") return true;
		return false;
	}

	/**
	 * Extended unzipAll function
	 * Allows you to rename while unzipping and handle exclusions.
	 * @access private
	 */
	function unzipAllEx($targetDir=false, $includeExclude=false, $renamePaths=false, $ignoreFiles=false,
		$baseDir="", $applyChmod=0755){

		// We want to always maintain the structure
		$maintainStructure = true;

		if($targetDir === false)
			$targetDir = dirname(__FILE__)."/";

		if($renamePaths === false) $renamePaths = Array();

		/*
		 * Setup includeExclude parameter
		 * FORMAT:
		 * Array(
		 * 'include'=> Array('zipfilepath1', 'zipfilepath2', ...),
		 * 'exclude'=> Array('zipfilepath3', ...)
		 * )
		 *
		 * DEFAULT: If include is specified only files under the specified path will be included.
		 * If exclude is specified folders or files will be excluded.
		 */
		if($includeExclude === false) $includeExclude = Array();

		$lista = $this->getList();
		if(sizeof($lista)) foreach($lista as $fileName=>$trash){
			// Should the file be ignored?
			if(!empty($includeExclude['include']) &&
				!$this->__checkPathInArray($fileName, $includeExclude['include'])) {
					// Do not include something not specified in include
					continue;
			}
			if(!empty($includeExclude['exclude']) &&
				$this->__checkPathInArray($fileName, $includeExclude['exclude'])) {
					// Do not include something not specified in include
					continue;
			}
			// END

			$dirname  = dirname($fileName);

			// Rename the path with the matching one (as specified)
			if(!empty($renamePaths)) {
				foreach($renamePaths as $lookup => $replace) {
					if(strpos($dirname, $lookup) === 0) {
						$dirname = substr_replace($dirname, $replace, 0, strlen($lookup));
						break;
					}
				}
			}
			// END

			$outDN    = "$targetDir/$dirname";

			if($baseDir !== "" && substr($dirname, 0, strlen($baseDir)) != $baseDir)
				continue;

			if(!is_dir($outDN) && $maintainStructure){
				$str = "";
				$folders = explode("/", $dirname);
				foreach($folders as $folder){
					if ($folder === '' || $folder === '.') {
						continue;
					}
					$str = $str?"$str/$folder":$folder;
					if(!is_dir("$targetDir/$str")){
						$this->debugMsg(1, "Creating folder: $targetDir/$str");
						mkdir("$targetDir/$str");
						if($applyChmod)
							@chmod("$targetDir/$str", $applyChmod);
					}
				}
			}
			if(substr($fileName, -1, 1) == "/")
				continue;

			$fileChmod = (substr($fileName, -3) == '.sh') ? 0775 : $applyChmod;
			$this->unzip($fileName, "$targetDir/$dirname/".basename($fileName), $fileChmod);
		}
	}

	/**
	 * Function checks if the file exist in the zip
	 * @param string $fileName
	 * @return boolean
	 */
	function checkFileExistsInRootFolder($fileName) {
		$fileList = $this->getList();
		foreach($fileList as $file => $details) {
			if($fileName === $file)
				return true;
		}
		return false;
	}
}
