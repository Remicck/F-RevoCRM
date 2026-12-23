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
 * Wrapper class over PHP's native ZipArchive (replaces legacy dZip).
 * @package vtlib
 */
class Vtiger_Zip {
	/** @var string */
	public $filename;

	/** @var bool */
	public $overwrite;

	/** @var ZipArchive|null */
	private $archive = null;

	/** @var bool */
	private $isOpen = false;

	public function __construct($filename, $overwrite = true) {
		$this->filename = $filename;
		$this->overwrite = $overwrite;
	}

	private function ensureArchive() {
		if ($this->isOpen && $this->archive !== null) {
			return true;
		}
		if (!class_exists('ZipArchive')) {
			return false;
		}
		$this->archive = new ZipArchive();
		$flags = ZipArchive::CREATE;
		if ($this->overwrite) {
			$flags |= ZipArchive::OVERWRITE;
		}
		$result = $this->archive->open($this->filename, $flags);
		if ($result !== true) {
			$this->archive = null;
			return false;
		}
		$this->isOpen = true;
		return true;
	}

	public function addDir($dirname, $fileComments = '') {
		if (substr($dirname, -1) != '/') {
			$dirname .= '/';
		}
		if (!$this->ensureArchive()) {
			return false;
		}
		$ok = $this->archive->addEmptyDir($dirname);
		if ($ok && $fileComments !== '') {
			$this->archive->setCommentName($dirname, $fileComments);
		}
		return $ok;
	}

	public function addFile($filename, $cfilename, $fileComments = '', $data = false) {
		if (!$this->ensureArchive()) {
			return false;
		}
		$cfilename = ltrim(str_replace('\\', '/', $cfilename), '/');
		if ($data !== false) {
			$ok = $this->archive->addFromString($cfilename, $data);
		} else {
			if (!is_file($filename) || !is_readable($filename)) {
				return false;
			}
			$ok = $this->archive->addFile($filename, $cfilename);
		}
		if ($ok && $fileComments !== '') {
			$this->archive->setCommentName($cfilename, $fileComments);
		}
		return $ok;
	}

	public function save($zipComments = '') {
		if (!$this->ensureArchive()) {
			return false;
		}
		if ($zipComments !== '') {
			$this->archive->setArchiveComment($zipComments);
		}
		$ok = $this->archive->close();
		$this->isOpen = false;
		$this->archive = null;
		return $ok;
	}

	/**
	 * Push out the file content for download.
	 */
	function forceDownload($zipfileName) {
		header("Pragma: public");
		header("Expires: 0");
		header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
		header("Cache-Control: private", false);
		header("Content-Type: application/zip");
		header("Content-Disposition: attachment; filename=".basename($zipfileName).";");
		$disk_file_size = filesize($zipfileName);
		header("Content-Length: ".$disk_file_size);
		$handle = fopen($zipfileName, "rb");
		if ($handle !== false) {
			$fileContent = fread($handle, $disk_file_size);
			fclose($handle);
			echo $fileContent;
		}
	}

	/**
	 * Get relative path (w.r.t base)
	 */
	function __getRelativePath($basepath, $srcpath) {
		$base_realpath = $this->__normalizePath(realpath($basepath));
		$src_realpath  = $this->__normalizePath(realpath($srcpath));
		$search_index  = strpos($src_realpath, $base_realpath);
		$relpath = '';
		if($search_index === 0) {
			$startindex = strlen($base_realpath)+1;
			// On windows $base_realpath ends with / and On Linux it will not have / at end!
			if(strrpos($base_realpath, '/') == strlen($base_realpath)-1) $startindex -= 1;
			$relpath = substr($src_realpath, $startindex);
		}
		return $relpath;
	}

	/**
	 * Check and add '/' directory separator
	 */
	function __fixDirSeparator($path) {
		if($path != '' && (strripos($path, '/') != strlen($path)-1)) $path .= '/';
		return $path;
	}

	/**
	 * Normalize the directory path separators.
	 */
	function __normalizePath($path) {
		if($path && strpos($path, '\\')!== false) $path = preg_replace("/\\\\/", "/", $path);
		return $path;
	}

	/**
	 * Copy the directory on the disk into zip file.
	 */
	function copyDirectoryFromDisk($dirname, $zipdirname=null, $excludeList=null, $basedirname=null) {
		$dir = opendir($dirname);
		if(strripos($dirname, '/') != strlen($dirname)-1)
			$dirname .= '/';

		if($basedirname == null) $basedirname = realpath($dirname);

		while(false !== ($file = readdir($dir))) {
			if($file != '.' && $file != '..' &&
				$file != '.svn' && $file != 'CVS') {
					// Exclude the file/directory
					if(!empty($excludeList) && in_array("$dirname$file", $excludeList))
						continue;

					if(is_dir("$dirname$file")) {
						$this->copyDirectoryFromDisk("$dirname$file", $zipdirname, $excludeList, $basedirname);
					} else {
						$zippath = $dirname;
						if($zipdirname != null && $zipdirname != '') {
							$zipdirname = $this->__fixDirSeparator($zipdirname);
							$zippath = $zipdirname.$this->__getRelativePath($basedirname, $dirname);
						}
						$this->copyFileFromDisk($dirname, $zippath, $file);
					}
				}
		}
		closedir($dir);
	}

	/**
	 * Copy the disk file into the zip.
	 */
	function copyFileFromDisk($path, $zippath, $file) {
		$path = $this->__fixDirSeparator($path);
		$zippath = $this->__fixDirSeparator($zippath);
		$this->addFile("$path$file", "$zippath$file");
	}
}
