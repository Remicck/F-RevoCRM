<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class ModComments_FilePreview_View extends Vtiger_IndexAjax_View {

	public function checkPermission(Vtiger_Request $request) {
		$moduleName = $request->getModule();

		if (!Users_Privileges_Model::isPermitted($moduleName, 'DetailView', $request->get('record'))) {
			throw new AppException(vtranslate('LBL_PERMISSION_DENIED', $moduleName));
		}
		return true;
	}

	/**
	 * @return void
	 */
	public function process(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$recordId = $request->get('record');
		$attachmentId = $request->get('attachmentid');
		$basicFileTypes = array('txt', 'csv', 'ics');
		$imageFileTypes = array('image/gif', 'image/png', 'image/jpeg');
		//supported by video js
		$videoFileTypes = array('video/mp4', 'video/ogg', 'audio/ogg', 'video/webm');
		$audioFileTypes = array('audio/mp3', 'audio/mpeg', 'audio/wav');
		//supported by viewer js
		$opendocumentFileTypes = array('odt', 'ods', 'odp', 'fodt');
		/** @var ModComments_Record_Model $recordModel */
		$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
		$attachments = $recordModel->getFileDetails($attachmentId);
		$fileDetails = $attachments[0];
		$fileContent = false;
		if (!empty($fileDetails)) {
			$filePath = $fileDetails['path'];
			$fileName = $fileDetails['name'];
            $storedFileName = $fileDetails['storedname'];
			/** @var string|null $defaultCharset config.inc.php の $default_charset */
			$defaultCharset = vglobal('default_charset');
			// 名前が無い（null）ときは、html_entity_decode() と同じく空文字として扱う
			$fileName = html_entity_decode((string)$fileName, ENT_QUOTES, $defaultCharset);
			$savedFile = $fileDetails['attachmentsid']."_".$storedFileName;

			$fileSize = filesize($filePath.$savedFile);
			$fileSize = $fileSize + ($fileSize % 1024);

			$fileHandle = fopen($filePath.$savedFile, "r");
			if ($fileHandle) {
				// 空のファイル（大きさ 0）は fread() が ValueError で止まる。同じ例外をここで投げる
				if ($fileSize < 1) {
					throw new ValueError('fread(): Argument #2 ($length) must be greater than 0');
				}
				$fileContent = fread($fileHandle, $fileSize);
			}
		}

		$type = $fileDetails['type'];
		$contents = $fileContent;
		$filename = $fileDetails['name'];
		// 名前が無い（null）ときは、explode() と同じく空文字として扱う
		$parts = explode('.', (string)$filename);
		$downloadUrl = null;
		$trimmedFileName = null;
		if ($recordModel->get('filename')) {
                    $fileDetails = $recordModel->getFileNameAndDownloadURL($recordId, $attachmentId);
                    $downloadUrl =  $recordModel->getDownloadFileURL($attachmentId);
                    $trimmedFileName = $fileDetails[0]['trimmedFileName'];
                }

		//support for plain/text document
		$extn = 'txt';
		if (count($parts) > 1) {
			$extn = end($parts);
		}
		$viewer = $this->getViewer($request);
		$viewer->assign('MODULE_NAME', $moduleName);
		if (in_array($extn, $basicFileTypes))
			$viewer->assign('BASIC_FILE_TYPE', 'yes');
		else if (in_array($type, $videoFileTypes))
			$viewer->assign('VIDEO_FILE_TYPE', 'yes');
		else if (in_array($type, $imageFileTypes))
			$viewer->assign('IMAGE_FILE_TYPE', 'yes');
		else if (in_array($type, $audioFileTypes))
			$viewer->assign('AUDIO_FILE_TYPE', 'yes');
		else if (in_array($extn, $opendocumentFileTypes)) {
			$viewer->assign('OPENDOCUMENT_FILE_TYPE', 'yes');
			$downloadUrl .= "&type=$extn";
		} else if ($extn == 'pdf') {
			$viewer->assign('PDF_FILE_TYPE', 'yes');
		} else
			$viewer->assign('FILE_PREVIEW_NOT_SUPPORTED', 'yes');

		$viewer->assign('DOWNLOAD_URL', $downloadUrl);
		$viewer->assign('TRIMMED_FILE_NAME', $trimmedFileName);
		$viewer->assign('FILE_NAME', $filename);
		$viewer->assign('FILE_EXTN', $extn);
		$viewer->assign('FILE_TYPE', $type);
		$viewer->assign('FILE_CONTENTS', $contents);
		$site_URL = vglobal('site_URL');
		$viewer->assign('SITE_URL', $site_URL);

		echo $viewer->view('FilePreview.tpl', $moduleName, true);
	}

}
