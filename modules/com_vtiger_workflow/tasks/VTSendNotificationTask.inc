<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

require_once('modules/com_vtiger_workflow/tasks/VTEmailTask.inc');

class VTSendNotificationTask extends VTEmailTask {

	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var array<string, mixed>|string|false|null キューに積むときの内容（JSON 文字列。組み立て中は配列） */
	public $contents;

	/**
	 * @param VTWorkflowEntity $entity
	 * @return void
	 */
	public function doTask($entity) {
		global $adb, $current_user;
		$util = new VTWorkflowUtils();
		$admin = $util->adminUser();
		$module = $entity->getModuleName();

		/** @var array{fromEmail: string, fromName: string|null, replyTo: string|null, toEmail: string, ccEmail: string, bccEmail: string, subject: string, content: string}|null $taskContents getContents() が false（宛先・送信元が無い）のときは null */
		// false（宛先・送信元が無い）は '' として読む（JSON の読み込みは false も '' も同じに扱う）
		$taskContents = Zend_Json::decode((string) $this->getContents($entity));
		// 内容が無い（null）ときは各値も null（以前も null から読んで null になっていた）
		$fromEmail	= $taskContents['fromEmail'] ?? null;
		$fromName	= $taskContents['fromName'] ?? null;
		$toEmail	= $taskContents['toEmail'] ?? null;
		$cc			= $taskContents['ccEmail'] ?? null;
		$bcc		= $taskContents['bccEmail'] ?? null;
		$subject	= $taskContents['subject'] ?? null;
		$content	= $taskContents['content'] ?? null;

		//Storing the details of emails
		$entityIdDetails = vtws_getIdComponents($entity->getId());
		$entityId = $entityIdDetails[1];
		$moduleName = 'Emails';
		$userId = $current_user->id;
		/** @var Emails $emailFocus */
		$emailFocus = CRMEntity::getInstance($moduleName);
		$dateTime = new DateTimeField(null);

		$emailFocus->column_fields['assigned_user_id'] = $userId;
		$emailFocus->column_fields['subject'] = $subject;
		$emailFocus->column_fields['description'] = $content;
		$emailFocus->column_fields['from_email'] = $fromEmail;
		$emailFocus->column_fields['saved_toid'] = $toEmail;
		$emailFocus->column_fields['ccmail'] = $cc;
		$emailFocus->column_fields['bccmail'] = $bcc;
		$emailFocus->column_fields['parent_id'] = $entityId."@$userId|";
		$emailFocus->column_fields['email_flag'] = 'SENT';
		$emailFocus->column_fields['activitytype'] = $moduleName;
		$emailFocus->column_fields['date_start'] = date($dateTime->getDisplayDate($current_user));
		$emailFocus->column_fields['time_start'] = date($dateTime->getDisplayTime($current_user));
		$emailFocus->column_fields['mode'] = '';
		$emailFocus->column_fields['id'] = '';
		$emailFocus->save($moduleName);

		//Including email tracking details
		global $site_URL, $application_unique_key;
		$emailId = $emailFocus->id;
		$trackURL = Vtiger_Functions::generateTrackingURL(['record'=>$entityId,'mailid'=>$emailId, 'method'=>'open']);
		$content = "<img src='$trackURL' alt='' width='1' height='1'>$content";

		$logo = ''; // 本文にロゴが無いときは未定義（null）のまま渡していた（send_mail は $logo == 1 だけを見るので既定値の '' と同じ）
		if (stripos($content, '<img src="cid:logo" />')) {
			$logo = 1;
		}

		$status = send_mail($module, $toEmail, $fromName, $fromEmail, $subject, $content, $cc, $bcc, '', '', $logo);

		if(!empty($emailId)) {
			$emailFocus->setEmailAccessCountValue($emailId);
		}
		if(!$status) {
			//If mail is not sent then removing the details about email
			$emailFocus->trash($moduleName, $emailId);
		}

		$util->revertUser();
	}

	/**
	 * Function to get contents of this task
	 * @param VTWorkflowEntity $entity
	 * @param VTEntityCache|false $entityCache
	 * @return string|false contents の JSON 文字列
	 */
	public function getContents($entity, $entityCache=false) {
		if (!$this->contents) {
			$util = new VTWorkflowUtils();
			$admin = $util->adminUser();
			$entityCache = new VTEntityCache($admin);

			/** @var string $entityOwnerId 担当の Webservice ID */
			$entityOwnerId = $entity->get('assigned_user_id');
			$entityId = $entity->getId();
			$entity = $entityCache->forId($entityId);

			list($referenceEntityId, $ownerId) = vtws_getIdComponents($entityOwnerId);

			$referenceEntity = $entityCache->forId($entityOwnerId);
			if($referenceEntity->getModuleName() === 'Groups') {
				require_once('include/utils/GetGroupUsers.php');

				$groupModel = new GetGroupUsers();
				$groupModel->getAllUsersInGroup($ownerId);

				//Clearing static cache for sub groups
				GetGroupUsers::$groupIdsList = array();
				$usersList = $groupModel->group_users;
				if ($usersList) {
					$ownerId = $usersList[0];
				}
			}
			if ($ownerId) {
				/** @var Users $ownerFocus */
				$ownerFocus = CRMEntity::getInstance('Users');
				$ownerFocus->retrieve_entity_info($ownerId, 'Users');

				/** @var string|null $dateStart */
				$dateStart = $entity->get('date_start');
				/** @var string|null $timeStart */
				$timeStart = $entity->get('time_start');
				$dateTime = new DateTimeField($dateStart .' '. $timeStart);
				$entity->set('date_start', $dateTime->getDisplayDate($ownerFocus));
				$entity->set('time_start', $dateTime->getDisplayTime($ownerFocus));

				/** @var string|null $dueDate */
				$dueDate = $entity->get('due_date');
				/** @var string|null $timeEnd */
				$timeEnd = $entity->get('time_end');
				$dateTime = new DateTimeField($dueDate .' '. $timeEnd);
				$entity->set('due_date', $dateTime->getDisplayDate($ownerFocus));
				$entity->set('time_end', $dateTime->getDisplayTime($ownerFocus));
			}
			$entityCache->cache[$entityId] = $entity;
			$this->contents = parent::getContents($entity, $entityCache);
			$util->revertUser();
		}
		return $this->contents;
	}
}

?>