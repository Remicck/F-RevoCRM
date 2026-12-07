<?php
/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

vimport('~~/modules/WSAPP/synclib/models/SyncRecordModel.php');

class Google_Calendar_Model extends WSAPP_SyncRecordModel {
    
    // 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
    /** @var string|null */
    public $endDate;
    /** @var string|null */
    public $startDate;

    /** @var string|null */
    public $startUTC;
    /** @var string|null */
    public $endUTC;

    /**
     * Google カレンダーの予定（Google_Calendar_Connector が取得・作成したもの）
     * @return Google_Service_Calendar_Event
     */
    private function getEntity() {
        /** @var Google_Service_Calendar_Event $entity */
        $entity = $this->data['entity'];
        return $entity;
    }

    /**
     * return id of Google Record
     * @return string id
     */
    function getId() {
        return $this->getEntity()->getId();
    }

    /**
     * return modified time of Google Record
     * @return string modified time 
     */
    public function getModifiedTime() {
        return $this->vtigerFormat($this->getEntity()->getUpdated());
    }

    /**
     * return Subject of Google Record
     * @return string|null Subject 件名が無いイベントは null（google/apiclient v2 の Event::getSummary() は未設定なら null）
     */
    function getSubject() {
        return $this->getEntity()->getSummary();
    }

    /**
     * return Start time time in UTC of Google Record
     * @param Users_Record_Model|false $user
     * @return string start time
     */
    function getStartTimeUTC($user = false) {
        if (isset($this->startUTC)) {
            return $this->startUTC;
        }
        if(!$user) {
            $user = Users_Record_Model::getCurrentUserModel();
        }
        $when = $this->getEntity()->getStart();
        // google/apiclient v2 の型では start・end は常にある。無ければ下の $when->getDateTime() で Error になり、
        // 以前の empty($when) の分岐を通っても同じ Error になっていた
        if ($when->getDateTime()) {
            $gStart = $when->getDateTime();
        } else {
            $gStart = "00:00";
        }
        $start = new DateTime($gStart);
        $timeZone = new DateTimeZone('UTC');
        $start->setTimezone($timeZone);
        $startUTC = $start->format('H:i:s');
        $gDateTime = $when->getDateTime();
        if($startUTC == '00:00:00' && empty($gDateTime)) {
            $userTimezone = $user->get('time_zone');
            $startUTCObj = DateTimeField::convertTimeZone($startUTC, $userTimezone, DateTimeField::getDBTimeZone());
            $startUTC = $startUTCObj->format('H:i:s');
        }
        $this->startUTC = $startUTC;
        return $startUTC;
    }

    /**
     * return End time time in UTC of Google Record
     * @param Users_Record_Model|false $user
     * @return string end time
     */
    function getEndTimeUTC($user = false) {
        if (isset($this->endUTC)) {
            return $this->endUTC;
        }
        if(!$user) {
            $user = Users_Record_Model::getCurrentUserModel();
        }
        $when = $this->getEntity()->getEnd();
        // google/apiclient v2 の型では start・end は常にある。無ければ下の $when->getDateTime() で Error になり、
        // 以前の empty($when) の分岐を通っても同じ Error になっていた
        if ($when->getDateTime()) {
            $gEnd = $when->getDateTime();
        } else {
            $gEnd = "00:00";
        }
        $end = new DateTime($gEnd);
        $timeZone = new DateTimeZone('UTC');
        $end->setTimezone($timeZone);
        $endUTC = $end->format('H:i:s');
        $gDateTime = $when->getDateTime();
        if($endUTC == '00:00:00' && empty($gDateTime)) {
            $userTimezone = $user->get('time_zone');
            $startUTCObj = DateTimeField::convertTimeZone($endUTC, $userTimezone, DateTimeField::getDBTimeZone());
            $endUTC = $startUTCObj->format('H:i:s');
        }
        $this->endUTC = $endUTC;
        return $endUTC;
    }

    /**
     * return start date in UTC of Google Record
     * @param Users_Record_Model|false $user
     * @return string start date
     */
    function getStartDate($user = false) {
        if (isset($this->startDate)) {
            return $this->startDate;
        }
        if(!$user) {
            $user = Users_Record_Model::getCurrentUserModel();
        }
        $when = $this->getEntity()->getStart();
        // google/apiclient v2 の型では start・end は常にある。無ければ下の $when->getDateTime() で Error になり、
        // 以前の empty($when) の分岐を通っても同じ Error になっていた
        if ($when->getDateTime()) {
            $gStart = $when->getDateTime();
        } else if($when->getDate()) {
            $gStart = $when->getDate();
        } else {
            $gStart = date('Y-m-d');
        }
        $start = new DateTime($gStart);
        $timeZone = new DateTimeZone('UTC');
        $start->setTimezone($timeZone);
        $startDate = $start->format('Y-m-d');
        $gDateTime = $when->getDateTime();
        if($start->format('H:i:s') == '00:00:00' && empty($gDateTime)) {
            $userTimezone = $user->get('time_zone');
            $startUTCObj = DateTimeField::convertTimeZone($startDate, $userTimezone, DateTimeField::getDBTimeZone());
            $startDate = $startUTCObj->format('Y-m-d');
        }
        $this->startDate = $startDate;
        return $startDate;
    }

    /**
     * return  End  date in UTC of Google Record
     * @param Users_Record_Model|false $user
     * @return string end date
     */
    function getEndDate($user = false) {
        if (isset($this->endDate)) {
            return $this->endDate;
        }
        if(!$user) {
            $user = Users_Record_Model::getCurrentUserModel();
        }
        $when = $this->getEntity()->getEnd();
        // google/apiclient v2 の型では start・end は常にある。無ければ下の $when->getDateTime() で Error になり、
        // 以前の empty($when) の分岐を通っても同じ Error になっていた
        if ($when->getDateTime()) {
            $gEnd = $when->getDateTime();
        } else if ($when->getDate()) {
            $gEnd = $when->getDate();
        } else {
            $gEnd = date('Y-m-d');
        }
        $end = new DateTime($gEnd);
        $timeZone = new DateTimeZone('UTC');
        $end->setTimezone($timeZone);
        $endDate = $end->format('Y-m-d');
        $gDateTime = $when->getDateTime();
        if($end->format('H:i:s') == '00:00:00' && empty($gDateTime)) {
            $userTimezone = $user->get('time_zone');
            $endUTCObj = DateTimeField::convertTimeZone($endDate, $userTimezone, DateTimeField::getDBTimeZone());
            $endDate = $endUTCObj->format('Y-m-d');
        }
        $this->endDate = $endDate;
        return $endDate;
    }

    /**
     * return tilte of Google Record
     * @return string|null title
     */
    function getTitle() {
        $title = $this->getEntity()->getSummary();
        return empty($title) ? null : $title;
    }
    
    /**
     * function to get Visibility of google calendar event
     * Google 側が既定のときは、ユーザーのカレンダー共有設定から決める
     * @param Users_Record_Model $user
     * @return string visibility of google event (Private or Public)
     */
    function getVisibility($user) {
        $visibility = $this->getEntity()->getVisibility();
        if(strpos($visibility, 'private') !== false)
            return 'Private';
        else if(strpos($visibility, 'public') !== false)
            return 'Public';
        else {
            $calendarsharedtype = $user->get('calendarsharedtype');
            if($calendarsharedtype == 'selectedusers' || $calendarsharedtype == 'public') {
                return 'Public';
            }
            return 'Private';
        }
    }

    /**
     * return discription of Google Record
     * @return string|null Discription
     */
    function getDescription() {
        return $this->getEntity()->getDescription();
    }

    /**
     * return location of Google Record
     * @return string|null location
     */
    function getWhere() {
        $where = $this->getEntity()->getLocation();
        return $where;
    }

    /**
     * return attendentees of Google Record
     * @return list<string|null> 参加者のメールアドレス
     */
    public function getAttendees() {
        $attendeeDetails = array();
        $attendees = $this->getEntity()->getAttendees();
        if(is_array($attendees)) {
            /** @var Google_Service_Calendar_EventAttendee $attendee */
            foreach($attendees as $attendee) {
                $attendeeDetails[] = $attendee->getEmail();
            }
        }
        return $attendeeDetails;
    }

    /**
     * Returns the Google_Calendar_Model of Google Record
     * @param array<string, mixed> $recordValues
     * @return Google_Calendar_Model
     */
    public static function getInstanceFromValues($recordValues) {
        $model = new Google_Calendar_Model($recordValues);
        return $model;
    }

    /**
     * converts the Google Format date to 
     * @param string $date Google Date
     * @return string Vtiger date Format
     */
    public function vtigerFormat($date) {
        list($date, $timestring) = explode('T', $date);
        list($time, $tz) = explode('.', $timestring);

        return $date . " " . $time;
    }

}

?>
