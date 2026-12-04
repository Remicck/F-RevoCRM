<?php
/*********************************************************************************
** The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
*
 ********************************************************************************/

/**
 * To get the lists of vtiger_users id who shared their calendar with specified user
 * @param int|string $sharedid -- The shared user id :: Type integer
 * @returns $shared_ids -- a comma seperated vtiger_users id  :: Type string
 * @return string|null 共有しているユーザーがいなければ null
 */
function getSharedCalendarId($sharedid)
{
	global $adb;
	// 0 件のときは元も未定義の変数（null）を返していた
	$shared_ids = null;
	$userid = array();
	$query = "SELECT * from vtiger_sharedcalendar where sharedid=?";
	$result = $adb->pquery($query, array($sharedid));
	if($adb->num_rows($result)!=0)
	{
		for($j=0;$j<$adb->num_rows($result);$j++)
			$userid[] = $adb->query_result($result,$j,'userid');
		$shared_ids = implode (",",$userid);
	}
	return $shared_ids;
}

/**
 * To get hour,minute and format
 * @param string $starttime -- The date&time :: Type string
 * @param string $endtime -- The date&time :: Type string
 * @param string $format -- The format :: Type string
 * @returns $timearr :: Type Array
* @return ($format is '24'|'12'|'am/pm' ? array{starthour: string, startmin: string, startfmt: string, endhour: string, endmin: string, endfmt: string} : null)
*/
function getaddEventPopupTime($starttime,$endtime,$format)
{
	$timearr = Array();
	list($sthr,$stmin) = explode(":",$starttime);
	list($edhr,$edmin)  = explode(":",$endtime);
	if($format == 'am/pm' || $format == '12')
	{
		$hr = (int) $sthr;
		$timearr['startfmt'] = ($hr >= 12) ? "pm" : "am";
		if($hr == 0) $hr = 12;
		$timearr['starthour'] = twoDigit(($hr>12)?($hr-12):$hr);
		$timearr['startmin']  = $stmin;

		$edhr = (int) $edhr;
		$timearr['endfmt'] = ($edhr >= 12) ? "pm" : "am";
		if($edhr == 0) $edhr = 12;
		$timearr['endhour'] = twoDigit(($edhr>12)?($edhr-12):$edhr);
		$timearr['endmin']    = $edmin;
		return $timearr;
	}
	if($format == '24')
	{
		$timearr['starthour'] = twoDigit($sthr);
		$timearr['startmin']  = $stmin;
		$timearr['startfmt']  = '';
		$timearr['endhour']   = twoDigit($edhr);
		$timearr['endmin']    = $edmin;
		$timearr['endfmt']    = '';
		return $timearr;
	}
	return null;
}

/**
 * Function to get Acception Invitation short url
 * @param int $user_id - userId (invitee)
 * @param Events_Record_Model $eventRecordModel
 * @return mixed - short url for tracking acception action
 */
function getAcceptInvitationUrl($user_id,$eventRecordModel) {
    $options = array(
       'handler_path' => 'modules/Events/handlers/TrackAcceptInvitation.php',
       'handler_class' => 'Events_TrackAcceptInvitation_Handler',
       'handler_function' => "acceptInvitation",
       'handler_data' => array(
			'eventId' => $eventRecordModel->getId(),
			'userId' => $user_id
       )
   );
   return Vtiger_ShortURL_Helper::generateURL($options);
}

/**
 * Function to add accept event tracking link
 * @param string $body - email body 
 * @param int $user_id - userId
 * @param Events_Record_Model|null $recordModel
 * @return string - updated body with accept tracking link
 */
function addAcceptEventLink($body,$user_id,$recordModel) {
    if(!$recordModel) {
        return $body;
    }
    /** @var string $acceptInvitationUrl */
    $acceptInvitationUrl = getAcceptInvitationUrl($user_id,$recordModel);
    if(strpos($body,'$AcceptTrackingUrl')) {
        return str_replace('$AcceptTrackingUrl',$acceptInvitationUrl,$body);
    }
    //$AcceptTrackingUrl not found in body of template
    $acceptLink = '<div class="invitationresponse"><a href="' . 
            $acceptInvitationUrl. '" target="_blank">'.vtranslate("Accept - Add Event to F-RevoCRM Calendar", 'Calendar').'</a></div>';
    // </body> が無いとき strpos() は false で、元も 0 として扱われていた
    return substr_replace($body, $acceptLink, (int) strpos($body, '</body>'), 0);
}

/**
 * Function to get the vtiger_activity details for mail body
 * @param   array<string, mixed>   $description       - activity description（Events_Record_Model::getInviteUserMailData() の値）
 * @param   string   $from              - to differenciate from notification to invitation.
 * return   string   $list              - HTML in string format
 * @param string $user_id
 * @param Vtiger_Record_Model|bool $recordModel
 * @return string
 */
function getActivityDetails($description,$user_id,$from='',$recordModel=false) {
    global $log,$current_user;
	require_once 'include/utils/utils.php';
	// 配列を文字列にすると 'Array' になる（元のログ出力と同じ）
	$log->debug("Entering getActivityDetails(Array) method ...");

	// Show the start date and end date in the users date format and in his time zone
	/** @var Users $inviteeUser */
	$inviteeUser = CRMEntity::getInstance('Users');
	$inviteeUser->retrieveCurrentUserInfoFromFile($user_id);
	/** @var string $stDateTime */
	$stDateTime = $description['st_date_time'];
	/** @var string $endDateTime */
	$endDateTime = $description['end_date_time'];
	/** @var string $contactName */
	$contactName = $description['contact_name'];
	$startDate = new DateTimeField($stDateTime);
	$endDate = new DateTimeField($endDateTime);
	$current_username = getUserFullName($current_user->id);
	$name = getUserFullName($user_id);
	
	$db = PearDatabase::getInstance();
	$query='SELECT body FROM vtiger_emailtemplates WHERE subject=? AND systemtemplate=?';
	$result = $db->pquery($query, array('Invitation', '1'));
	$body=decode_html($db->query_result($result,0,'body'));
	//$body=addAcceptEventLink($body,$user_id,$recordModel);
    $list = $body;
	$list = str_replace('$invitee_name$', $name, $list);
	$list = str_replace('$events-date_start$',$startDate->getDisplayDateTimeValue($inviteeUser) .' '.vtranslate($inviteeUser->time_zone, 'Users'),$list);
	$list = str_replace('$events-due_date$',$endDate->getDisplayDateTimeValue($inviteeUser).' '.vtranslate($inviteeUser->time_zone, 'Users'),$list);
	$list = str_replace('$events-contactid$',$contactName,$list);
	$list = str_replace('$current_user_name$',$current_username,$list);

    $log->debug("Exiting getActivityDetails method ...");
    return $list;
}

/**
 * @param int|string $no
 * @return string
 */
function twoDigit( $no ){
	if($no < 10 && strlen(trim((string) $no)) < 2) return "0".$no;
	else return "".$no;
}

/**
 * @param string $inviteesid
 * @param string $mode
 * @param Vtiger_Record_Model $recordModel
 * @param array<string, mixed> $desc Events_Record_Model::getInviteUserMailData() の値
 * @return void
 */
function sendInvitation($inviteesid,$mode,$recordModel,$desc) {
	global $current_user,$mod_strings;
	require_once("vtlib/Vtiger/Mailer.php");
	$invitees_array = explode(';',$inviteesid);
	
	if($desc['mode'] == 'edit') {
        $subject = vtranslate("LBL_UPDATED_INVITATION", "Calendar").' : ';
    } else {
        $subject = vtranslate("LBL_INVITATION", "Calendar").' : ';
    }
	/** @var string|null $eventSubject 活動の件名 */
	$eventSubject = $recordModel->get('subject');
	$subject .= $eventSubject;
	/** @var int|string $eventRecordId 保存済みの活動の ID */
	$eventRecordId = $recordModel->getId();
	$current_user_id = $current_user->id;
	foreach($invitees_array as $inviteeid) {
		if($inviteeid != '' && $inviteeid != $current_user_id) {
			$attachment = generateIcsAttachment($desc, $inviteeid);
			$description=getActivityDetails($desc,$inviteeid,"invite",$recordModel);
			$description = getMergedDescription($description, $eventRecordId, 'Events');
			$to_email = decode_html(getUserEmailId('id',$inviteeid));
			$to_name = getUserFullName($inviteeid);
            $mail = new Vtiger_Mailer();
            $mail->IsHTML(true);
			$currentUserModel = Users_Record_Model::getCurrentUserModel();
			$userName = $currentUserModel->getName();
			$fromEmail = Emails_Record_Model::getFromEmailAddress();
			$mail->ConfigSenderInfo($fromEmail,$userName);
            $mail->Subject = $subject;
            $mail->Body = $description;
            $mail->AddAttachment($attachment, '', 'base64', 'text/calendar');
            $mail->SendTo($to_email, decode_html($to_name), false, false, true);
			unlink($attachment);
		}
	}
}

// User Select Customization
/**
 * Function returns the id of the User selected by current user in the picklist of the ListView or Calendar view of Current User
 * return String -  Id of the user that the current user has selected
 * @return int|string
 */
function calendarview_getSelectedUserId() {
	global $current_user, $default_charset;
	/** @var string $onlyforuser */
	$onlyforuser = $_REQUEST['onlyforuser'];
	// vtlib_purifyForSql() が false のとき、元も strip_tags() で '' になっていた
	$only_for_user = htmlspecialchars(strip_tags((string) vtlib_purifyForSql($onlyforuser)),ENT_QUOTES,$default_charset);
	if($only_for_user == '') $only_for_user = $current_user->id;
	return $only_for_user;
}

/**
 * @return string
 */
function calendarview_getSelectedUserFilterQuerySuffix() {
	global $current_user, $adb;
	$only_for_user = calendarview_getSelectedUserId();
	$qcondition = '';
	if(!empty($only_for_user)) {
		if($only_for_user != 'ALL') {
			// For logged in user include the group records also.
			if($only_for_user == $current_user->id) {
				$user_group_ids = fetchUserGroupids($current_user->id);
				// User does not belong to any group? Let us reset to non-existent group
				if(!empty($user_group_ids)) $user_group_ids .= ',';
				else $user_group_ids = '';
				$user_group_ids .= $current_user->id;
				$qcondition = " AND vtiger_activity.smownerid IN (" . $user_group_ids .")";
			} else {
				$qcondition = " AND vtiger_activity.smownerid = "  . $adb->sql_escape_string($only_for_user);
			}
		}
	}
	return $qcondition;
}

/*
 * Function to generate ICS file to send as attachment with email
 * invitation when a user is invited for an event
 * @params $record Event record
 * @return filename as event name
 */
/**
 * @param array<string, mixed> $record Events_Record_Model::getInviteUserMailData() の値
 * @param string $inviteeid
 * @return string
 */
function generateIcsAttachment($record, $inviteeid) {
    /** @var string $subject */
    $subject = $record['subject'];
    /** @var string $stDateTime */
    $stDateTime = $record['st_date_time'];
    /** @var string $endDateTime */
    $endDateTime = $record['end_date_time'];
    /** @var string $description */
    $description = $record['description'];
    /** @var string $location */
    $location = $record['location'];
    /** @var int|string $assignedUserId */
    $assignedUserId = $record['user_id'];
    $fileName = str_replace(' ', '_', decode_html($subject));
    $userModel = Users_Record_Model::getInstanceById($assignedUserId, 'Users');
    $inviteeUserModel = Users_Record_Model::getInstanceById($inviteeid, 'Users');
		/** @var string $firstName */
		$firstName = $userModel->getEntity()->column_fields['first_name'];
    /** @var string $lastName */
    $lastName = $userModel->getEntity()->column_fields['last_name'];
    /** @var string $email */
    $email = $userModel->getEntity()->column_fields['email1'];
    /** @var string $time_zone */
    $time_zone = $inviteeUserModel->getEntity()->column_fields['time_zone'];

		// ユーザーのTIMEZONEを取る
		/** @var Users $inviteeUser */
		$inviteeUser = CRMEntity::getInstance('Users');
		$inviteeUser->retrieveCurrentUserInfoFromFile($inviteeid);

		$stDatetime = date_format(DateTimeField::convertToUserTimeZone($stDateTime, $inviteeUser), "Y/m/d H:i:s");
		$endDatetime = date_format(DateTimeField::convertToUserTimeZone($endDateTime, $inviteeUser), "Y/m/d H:i:s");
		$sanitizedFileName = preg_replace('/[\/\\\\]/', '_', $fileName);
		$ics_filename = 'test/upload/'.$sanitizedFileName.'_'.$inviteeid.'.ics';
    $fp = fopen($ics_filename, "w");
    if ($fp === false) {
        // 元のコードでも、開けなかったときは fwrite() に false を渡して TypeError になっていた
        throw new TypeError('Cannot open '.$ics_filename);
    }

		// TZ OFFSETを設定
		if(empty($time_zone)) {
			$time_zone = DateTimeField::getDBTimeZone();
		}
    $userTz = new DateTime(date('Y/m/d H:i:s', (int) strtotime($stDatetime)), new DateTimeZone($time_zone));
		$userOffset = $userTz->getOffset() / 3600;
		$code = ($userOffset < 0) ? "-" : "+";
		$userOffset = str_pad(str_replace("-" , "", (string) $userOffset), 2, '0', STR_PAD_LEFT);

    // add timezone
	fwrite($fp, "BEGIN:VCALENDAR\n");
    fwrite($fp, "BEGIN:VTIMEZONE\n");
    fwrite($fp, "TZID:".$time_zone."\n");
    fwrite($fp, "BEGIN:STANDARD\n");
    fwrite($fp, "TZOFFSETFROM:".$code.$userOffset."00\n");
    fwrite($fp, "TZOFFSETTO:".$code.$userOffset."00\n");
    fwrite($fp, "DTSTART:19700101T000000\n");
    fwrite($fp, "END:STANDARD\n");
    fwrite($fp, "END:VTIMEZONE\n");

    fwrite($fp, "VERSION:2.0\nBEGIN:VEVENT\n");
    fwrite($fp, "ORGANIZER;CN=".$lastName." ".$firstName.":MAILTO:".$email."\n");
    fwrite($fp, "DTSTART;TZID=".$time_zone.":".date('Ymd\THis', (int) strtotime($stDatetime))."\n");
    fwrite($fp, "DTEND;TZID=".$time_zone.":".date('Ymd\THis', (int) strtotime($endDatetime))."\n");
    fwrite($fp, "DTSTAMP;TZID=".$time_zone.":".date('Ymd\THis')."\n");
    fwrite($fp, "DESCRIPTION:".$description."\nLOCATION:".$location."\n");
    fwrite($fp, "STATUS:CONFIRMED\nSUMMARY:".$subject."\nEND:VEVENT\nEND:VCALENDAR");
    fclose($fp);
    
    return $ics_filename;
}

/**
 * 参加者情報を再度作成する
 * @param int|string $activityId
 * @param int|string $inviteeParentId
 * @param bool $isRestore
 * @return void
 */
function reCreateInviteesRecord($activityId, $inviteeParentId, $isRestore = false)
{
	global $adb;
	// 他に関連する活動レコードがあるか、ある場合は参加者（ユーザーのID）を取得する
	$getInviteesQuery  = "SELECT smownerid 
						  FROM vtiger_activity 
						  WHERE deleted = 0 
							AND invitee_parentid = ? AND activityid <> ?";
	$getInviteesParams = [ $inviteeParentId, $activityId ];
	
	// 復元の場合は復元されるレコード自体も含める
	if($isRestore) {
		$getInviteesQuery  = "SELECT smownerid 
							  FROM vtiger_activity 
							  WHERE deleted = 0 AND invitee_parentid = ?";
		$getInviteesParams = [ $inviteeParentId ];
	}
	
	$inviteesResult    = $adb->pquery($getInviteesQuery, $getInviteesParams);
	$inviteesCount     = $adb->num_rows($inviteesResult);
	
	if($inviteesCount > 0) {
		// 既存の参加者情報を一度削除する
		$inviteeQuery  = "DELETE FROM vtiger_invitees WHERE activityid = ?";
		$inviteeParams = [ $inviteeParentId ]; 
		$adb->pquery($inviteeQuery, $inviteeParams);
		
		// 参加者情報を再度作り直す
		//（招待レコードで更新が発生した場合に参加者情報が完全に消えることがあるため）
		$newInviteeQuery  = "INSERT INTO vtiger_invitees VALUES "
							.implode(', ', array_fill(0, $inviteesCount, '(?,?,?)'));
		$newInviteeParams = [];
		
		for($i=0; $i<$inviteesCount; $i++) {
			$smownerId = $adb->query_result($inviteesResult, $i, 'smownerid');
			$newParams = [ $inviteeParentId, $smownerId, 'sent' ];
			$newInviteeParams = array_merge($newInviteeParams, $newParams); 
		}
		
		$adb->pquery($newInviteeQuery, $newInviteeParams);
	}
}

?>