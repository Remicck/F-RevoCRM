<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

vimport('modules.Calendar.iCal.iCalendar_rfc2445');
vimport('modules.Calendar.iCal.iCalendar_components');
vimport('modules.Calendar.iCal.iCalendar_properties');
vimport('modules.Calendar.iCal.iCalendar_parameters');

class Calendar_ExportData_Action extends Vtiger_ExportData_Action {

	/**
	 * Function that generates Export Query based on the mode
	 * @param Vtiger_Request $request
	 * @return string export query
	 */
	public function getExportQueryForIcal(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);

		return $moduleModel->getExportQuery('', '');
	}

	/**
	 * Function returns the export type - This can be extended to support different file exports
	 * @param Vtiger_Request $request
	 * @return string
	 */
	public function getExportContentType(Vtiger_Request $request) {
		if ($request->get('type') == 'csv') {
			return parent::getExportContentType($request);
		}
		return 'text/calendar';
	}

	/**
	 * Function exports the data based on the mode
	 * @param Vtiger_Request $request
	 * @return void
	 */
	public function ExportData(Vtiger_Request $request) {
		$this->moduleCall = true;
		if ($request->get('type') == 'csv') {
			parent::ExportData($request);
			return;
		}

		$db = PearDatabase::getInstance();
		$moduleModel = Vtiger_Module_Model::getInstance($request->getModule());
		$moduleModel->getFields();

		$moduleModel->setEventFieldsForExport();
		$moduleModel->setTodoFieldsForExport();

		$query = $this->getExportQueryForIcal($request);
		$result = $db->pquery($query, array());

		$this->outputIcal($request, $result, $moduleModel);
	}

	/**
	 * Function that create the exported file
	 * @param Vtiger_Request $request
	 * @param ADORecordSet|ADORecordSet_empty|false $result PearDatabase::pquery() の結果
	 * @param Vtiger_Module_Model $moduleModel
	 * @return void
	 */
	public function outputIcal($request, $result, $moduleModel) {
		$fileName = $request->getModule();
		// for content disposition header comma should not be there in filename 
		$fileName = str_replace(',', '_', $fileName);
		$exportType = $this->getExportContentType($request);

		// Send the right content type and filename
		header("Content-type: $exportType");
		header("Content-Disposition: attachment; filename={$fileName}.ics");

		$timeZone = new iCalendar_timezone;
		/** @var list<string> $timeZoneId split() は区切り文字が正しい正規表現なら false を返さない */
		$timeZoneId = split('/', date_default_timezone_get());

		if(!empty($timeZoneId[1])) {
			$zoneId = $timeZoneId[1];
		} else {
			$zoneId = $timeZoneId[0];
		}

		$timeZone->add_property('TZID', $zoneId);
		$timeZone->add_property('TZOFFSETTO', date('O'));

		if(date('I') == 1) {
			$timeZone->add_property('DAYLIGHTC', date('I'));
		} else {
			$timeZone->add_property('STANDARDC', date('I'));
		}

		$myiCal = new iCalendar;
		$myiCal->add_component($timeZone);

		// 取得に失敗したとき（false）は出力する予定が無いものとする
		while ($result && !$result->EOF) {
			/** @var array<string, string> $eventFields EOF でなければ現在の行 */
			$eventFields = $result->fields;
			$id = $eventFields['activityid'];
			$type = $eventFields['activitytype'];
			if($type != 'Task') {
				/** @var array<string, string|int> $temp Calendar_Module_Model::setEventFieldsForExport() で入れたフィールド名 => 権限 */
				$temp = $moduleModel->get('eventFields');
				foreach($temp as $fieldName => $access) {
					/* Priority property of ical is Integer
					 * http://kigkonsult.se/iCalcreator/docs/using.html#PRIORITY
					 */
					if($fieldName == 'priority'){
						$priorityMap = array('High'=>'1','Medium'=>'2','Low'=>'3');
						$priorityval = $eventFields[$fieldName];
						$icalZeroPriority = 0;
						if(array_key_exists($priorityval, $priorityMap))
							$temp[$fieldName] = $priorityMap[$priorityval];
						else 
							$temp[$fieldName] = $icalZeroPriority;
					}
					else
						$temp[$fieldName] = $eventFields[$fieldName];
				}
				$temp['id'] = $id;

				$iCalTask = new iCalendar_event;
				$iCalTask->assign_values($temp);

				$iCalAlarm = new iCalendar_alarm;
				$iCalAlarm->assign_values($temp);
				$iCalTask->add_component($iCalAlarm);
			} else {
				/** @var array<string, string|int> $temp Calendar_Module_Model::setTodoFieldsForExport() で入れたフィールド名 => 権限 */
				$temp = $moduleModel->get('todoFields');
				foreach($temp as $fieldName => $access) {
					if($fieldName == 'priority'){
						$priorityMap = array('High'=>'1','Medium'=>'2','Low'=>'3');
						$priorityval = $eventFields[$fieldName];
						$icalZeroPriority = 0;
						if(array_key_exists($priorityval, $priorityMap))
							$temp[$fieldName] = $priorityMap[$priorityval];
						else 
							$temp[$fieldName] = $icalZeroPriority;
					}
					else
						$temp[$fieldName] = $eventFields[$fieldName];
				}
				$iCalTask = new iCalendar_todo;
				$iCalTask->assign_values($temp);
			}

			$myiCal->add_component($iCalTask);
			$result->MoveNext();
		}
		echo $myiCal->serialize();
	}

	/**
	 * @return string
	 */
	public function getExportQuery(Vtiger_Request $request) {
		$query = parent::getExportQuery($request);

		// preg_split() はパターンが正しければ false を返さない
		/** @var list<string> $queryComponents */
		$queryComponents = preg_split('/ FROM /i', $query);
		// FROM が 1 つでないときは、元も未定義の変数（null）を preg_split() に渡して '' として扱っていた
		$exportQuery = '';
		if (php7_count($queryComponents) == 2) {
			$exportQuery = "$queryComponents[0], vtiger_activity.activityid FROM $queryComponents[1]";
		}

		/** @var list<string> $queryComponents */
		$queryComponents = preg_split('/ WHERE /i', $exportQuery);
		$exportQuery = "$queryComponents[0] WHERE vtiger_activity.activitytype != 'Emails' AND $queryComponents[1]";

		$orderByComponents = preg_split('/ ORDER BY /i', $exportQuery);
		if (php7_count($orderByComponents) == 1) {
			$limitQuery = '';
			/** @var list<string> $limitComponents */
			$limitComponents = preg_split('/ LIMIT /i', $exportQuery);
			list($exportQuery, $limitQuery) = $limitComponents;
			$exportQuery = "$exportQuery ORDER BY str_to_date(concat(date_start,time_start),'%Y-%m-%d %H:%i:%s') DESC";

			if ($limitQuery) {
				$exportQuery = "$exportQuery LIMIT $limitQuery";
			}
		}

		return $exportQuery;
	}

	/**
	 * @param string $moduleName
	 * @return array<string, Vtiger_Field_Model>
	 */
	public function moduleFieldInstances($moduleName) {
		$skippedFields = array('contact_id', 'duration_hours', 'duration_minutes', 'recurringtype', 'reminder_time');

		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
		$moduleFields = $moduleModel->getFields();

		$eventsModuleModel = Vtiger_Module_Model::getInstance('Events');
		$eventModuleFieldList = $eventsModuleModel->getFields();
		$moduleFields = array_merge($moduleFields, $eventModuleFieldList);

		foreach ($moduleFields as $fieldName => $fieldModel) {
			if (in_array($fieldName, $skippedFields)) {
				unset($moduleFields[$fieldName]);
			}
		}

		return $moduleFields;
	}

	/**
	 * @param array<string, mixed> $arr エクスポートする 1 行（列名 => 値）
	 * @param string|null $format
	 * @return array<string, mixed>
	 */
	public function sanitizeValues($arr, $format=null) {
		/** @var int|string $activityId */
		$activityId = $arr['activityid'];
		/** @var array<string, string> $sanitizeValues */
		$sanitizeValues = parent::sanitizeValues($arr,$format);

		$startDateParts = explode(' ', $sanitizeValues['date_start']);
		$dueDateParts = explode(' ', $sanitizeValues['due_date']);

		$sanitizeValues['time_start']	= $startDateParts[1];
		if ($sanitizeValues['time_end']) {
			$sanitizeValues['time_end']	= $dueDateParts[1];
		}
		$sanitizeValues['due_date']		= trim($dueDateParts[0].' '.$sanitizeValues['time_end']);
		$sanitizeValues['activitytype'] = $arr['activitytype'];

		$moduleModel = Vtiger_Module_Model::getInstance('Events');
		/** @var Calendar_Record_Model $recordModel */
		$recordModel = Vtiger_Record_Model::getInstanceById($activityId, $moduleModel);
		$db = PearDatabase::getInstance();

		$query = 'SELECT crmid, label FROM vtiger_crmentity
					INNER JOIN vtiger_cntactivityrel ON vtiger_cntactivityrel.contactid = vtiger_crmentity.crmid
					WHERE vtiger_cntactivityrel.activityid = ?';
		$result = $db->pquery($query, array($activityId));
		$numOfRows = $db->num_rows($result);

		$relatedContacts = array();
		$importableRelatedContacts = array();

		switch($format) {
			case 'ExportImportableFormat'	:	while ($rowData = $db->fetch_row($result)) {
													$relatedContacts[] = 'Contacts::::contactid===='.decode_html(Vtiger_Util_Helper::toSafeHTML($rowData['crmid']));
												}
												$contactInfo = implode(', ', $relatedContacts);
												$sanitizeValues['contact_id'] = $contactInfo;
												break;

			case 'ExportLabelOnly'	:	while ($rowData = $db->fetch_row($result)) {
											$relatedContacts[] = decode_html(Vtiger_Util_Helper::toSafeHTML($rowData['label']));
										}
										$contactInfo = implode(', ', $relatedContacts);
										$sanitizeValues['contact_id'] = $contactInfo;
										break;

			case 'ExportBoth'	:	while ($rowData = $db->fetch_row($result)) {
										$relatedContacts[] = decode_html(Vtiger_Util_Helper::toSafeHTML($rowData['label']));
										$importableRelatedContacts[] = 'Contacts::::contactid===='.decode_html(Vtiger_Util_Helper::toSafeHTML($rowData['crmid']));
									}
									$contactInfo = implode(', ', $relatedContacts);
									$sanitizeValues['contact_id'] = $contactInfo;
									$importableContactInfo = implode(', ', $importableRelatedContacts);
									$sanitizeValues['contact_id_importable_format'] = $importableContactInfo;
									break;
			
			default :	break;
		}		


		if ($recordModel->getType() == 'Events') {
			$sanitizeValues['status'] = $sanitizeValues['eventstatus'];
		}
		unset($sanitizeValues['eventstatus']);
		return $sanitizeValues;
	}

	/**
	 * @param string|null $format
	 * @return array<int, string>
	 */
	public function getHeaders($format=null) {
		$translatedHeaders = array_unique(parent::getHeaders($format));
		$moduleModel = Vtiger_Module_Model::getInstance('Calendar');

		$fieldModel = $moduleModel->getField('contact_id');
		if($format == 'ExportBoth'){
			$translatedHeaders[] = vtranslate(html_entity_decode($fieldModel->get('label'), ENT_QUOTES), 'Calendar').'('.vtranslate('LBL_LABEL', 'Calendar').')';
			$translatedHeaders[] = vtranslate(html_entity_decode($fieldModel->get('label'), ENT_QUOTES), 'Calendar');
		} else {
			$translatedHeaders[] = vtranslate(html_entity_decode($fieldModel->get('label'), ENT_QUOTES), 'Calendar');
		}

		return $translatedHeaders;
	}

}