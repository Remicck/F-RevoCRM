<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Calendar_DragDropAjax_Action extends Calendar_SaveAjax_Action {

	function __construct() {
		$this->exposeMethod('updateDeltaOnResize');
		$this->exposeMethod('updateDeltaOnDrop');
	}

	/**
	 * @return void
	 */
	public function process(Vtiger_Request $request) {
		$mode = $request->getMode();
		if(!empty($mode) && $this->isMethodExposed($mode)) {
			$this->invokeExposedMethod($mode, $request);
			return;
		}

	}

	/**
	 * @return void
	 */
	public function updateDeltaOnResize(Vtiger_Request $request){
		$moduleName = $request->getModule();
		$activityType = $request->get('activitytype');
		$recordId = $request->get('id');
		// カレンダー画面（JS）が数値を送ってくる
		/** @var numeric-string $dayDelta */
		$dayDelta = $request->get('dayDelta');
		/** @var numeric-string $minuteDelta */
		$minuteDelta = $request->get('minuteDelta');
		/** @var numeric-string|null $secondsDelta */
		$secondsDelta = $request->get('secondsDelta',NULL);
		$recurringEditMode = $request->get('recurringEditMode');
		$is_allday = $request->get('allday');

		//Contactsを更新しないようにフラグを作成
		$_REQUEST['isDragDrop'] = 1;

		$actionname = 'EditView';
		$response = new Vtiger_Response();
		try {
			if(isPermitted($moduleName, $actionname, $recordId) === 'no'){
				$result = array('ispermitted'=>false,'error'=>false);
				$response->setResult($result);
			} else {
				$result = array('ispermitted'=>true,'error'=>false);
				/** @var Calendar_Record_Model $record */
				$record = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
				$record->set('mode','edit');

				if($is_allday == "false" && $record->isAllDay()){
					$endSecondsDelta = $secondsDelta + 7200;
				}else{
					$endSecondsDelta = $secondsDelta;
				}

				//終日チェックの更新
				if($is_allday == "true"){
					$record->set('is_allday',true);
					$record->getEntity()->is_allday = 1;
				}else{
					$record->set('is_allday','');
					$record->getEntity()->is_allday = 0;
				}

                $startDateTime = $this->getFormattedDateTime($record->get('date_start'), $record->get('time_start'));
                $oldDateTime = $this->getFormattedDateTime($record->get('due_date'), $record->get('time_end'));

				$resultDateTime = $this->changeDateTime($oldDateTime,$dayDelta,$minuteDelta,$endSecondsDelta);
				$interval = strtotime($resultDateTime) - strtotime($startDateTime);

				if(!empty($recurringEditMode) && $recurringEditMode != 'current') {
					$recurringRecordsList = $record->getRecurringRecordsList();
					// getRecurringRecordsList() は必ず 1 件の要素を返す
					$childRecords = array();
					foreach($recurringRecordsList as $parent=>$childs) {
						$parentRecurringId = $parent;
						$childRecords = $childs;
					}
					if($recurringEditMode == 'future') {
						$parentKey = array_keys($childRecords, $recordId);
						$childRecords = array_slice($childRecords, $parentKey[0]);
					}
					foreach($childRecords as $childId) {
						/** @var Calendar_Record_Model $recordModel */
						$recordModel = Vtiger_Record_Model::getInstanceById($childId, 'Events');
						$recordModel->set('mode','edit');

                        $startDateTime = $this->getFormattedDateTime($recordModel->get('date_start'), $recordModel->get('time_start'));
						$dueDate = strtotime($startDateTime) + $interval;
						$formatDate = date("Y-m-d H:i:s", $dueDate);
						$parts = explode(' ',$formatDate);
						$startDateTime = new DateTime($startDateTime);

						$recordModel->set('due_date',$parts[0]);
						if($activityType != 'Task') {
							$recordModel->set('time_end',$parts[1]);
						}

                        $endDateTime = $this->getFormattedDateTime($recordModel->get('due_date'), $recordModel->get('time_end'));
						$endDateTime = new DateTime($endDateTime);

						if($startDateTime <= $endDateTime) {
							$this->setRecurrenceInfo($recordModel);
							$recordModel->save();
						} else {
							$result['error'] = true;
						}
					}
					$result['recurringRecords'] = true;
				} else {
                    $oldDateTime = $this->getFormattedDateTime($record->get('due_date'), $record->get('time_end'));
					$resultDateTime = $this->changeDateTime($oldDateTime,$dayDelta,$minuteDelta,$endSecondsDelta);
					$parts = explode(' ',$resultDateTime);
					$record->set('due_date',$parts[0]);
					if($activityType != 'Task') {
						$record->set('time_end',$parts[1]);
					}

                    $startDateTime = $this->getFormattedDateTime($record->get('date_start'), $record->get('time_start'));
					$startDateTime = new DateTime($startDateTime);

                    $endDateTime = $this->getFormattedDateTime($record->get('due_date'), $record->get('time_end'));
					$endDateTime = new DateTime($endDateTime);
					//Checking if startDateTime is less than or equal to endDateTime
					if($startDateTime <= $endDateTime) {
						$this->setRecurrenceInfo($record);
						$record->save();
					} else {
						$result['error'] = true;
					}
					$result['recurringRecords'] = false;
				}

				$response->setResult($result);
			}
		} catch (DuplicateException $e) {
			$response->setError($e->getMessage(), $e->getDuplicationMessage(), $e->getMessage());
		} catch (Exception $e) {
			$response->setError($e->getMessage());
		}
		$response->emit();
	}

	/**
	 * @param Calendar_Record_Model $recordModel
	 * @return void
	 */
	function setRecurrenceInfo($recordModel) {
		//Activity.php insertIntoRecurringTable api depends on $_REQUEST mode edit
		$_REQUEST['mode'] = 'edit';
		// 日付・時刻はレコードに保存されている文字列（未入力なら null）
		/** @var string|null $dateStart */
		$dateStart = $recordModel->get('date_start');
		/** @var string|null $timeStart */
		$timeStart = $recordModel->get('time_start');
		/** @var string|null $dueDate */
		$dueDate = $recordModel->get('due_date');
		/** @var string|null $timeEnd */
		$timeEnd = $recordModel->get('time_end');
		$startDateTime = DateTimeField::convertToUserTimeZone($dateStart . ' ' . $timeStart);
		$endDateTime = DateTimeField::convertToUserTimeZone($dueDate . ' ' . $timeEnd);
		$_REQUEST['date_start'] = $startDateTime->format('Y-m-d');
		$_REQUEST['time_start'] = $startDateTime->format('H:i');
		$_REQUEST['due_date'] = $endDateTime->format('Y-m-d');
		$_REQUEST['time_end'] = $endDateTime->format('H:i');

		$recurringInfo = $recordModel->getRecurrenceInformation();
		$_REQUEST['recurringcheck'] = $recurringInfo['recurringcheck'];
		$_REQUEST['repeat_frequency'] = $recurringInfo['repeat_frequency'];
		$_REQUEST['recurringtype'] = $recurringInfo['eventrecurringtype'];
		$_REQUEST['calendar_repeat_limit_date'] = $recurringInfo['recurringenddate'];

		if ($recurringInfo['eventrecurringtype'] == 'Weekly') {
			$_REQUEST['sun_flag'] = $recurringInfo['week0'];
			$_REQUEST['mon_flag'] = $recurringInfo['week1'];
			$_REQUEST['tue_flag'] = $recurringInfo['week2'];
			$_REQUEST['wed_flag'] = $recurringInfo['week3'];
			$_REQUEST['thu_flag'] = $recurringInfo['week4'];
			$_REQUEST['fri_flag'] = $recurringInfo['week5'];
			$_REQUEST['sat_flag'] = $recurringInfo['week6'];
		}

		if ($recurringInfo['eventrecurringtype'] == 'Monthly') {
			if ($recurringInfo['repeatMonth'] == 'date') {
				$_REQUEST['repeatMonth'] = $recurringInfo['repeatMonth'];
				$_REQUEST['repeatMonth_date'] = $recurringInfo['repeatMonth_date'];
			} else if ($recurringInfo['repeatMonth'] == 'day') {
				$_REQUEST['repeatMonth_daytype'] = $recurringInfo['repeatMonth_daytype'];
				$_REQUEST['repeatMonth_day'] = $recurringInfo['repeatMonth_day'];
			}
		}
	}

	/**
	 * @return void
	 */
	public function updateDeltaOnDrop(Vtiger_Request $request){
		$moduleName = $request->getModule();
		$activityType = $request->get('activitytype');
		$recordId = $request->get('id');
		// カレンダー画面（JS）が数値を送ってくる
		/** @var numeric-string $dayDelta */
		$dayDelta = $request->get('dayDelta');
		/** @var numeric-string $minuteDelta */
		$minuteDelta = $request->get('minuteDelta');
		/** @var numeric-string|null $secondsDelta */
		$secondsDelta = $request->get('secondsDelta');
		$recurringEditMode = $request->get('recurringEditMode');
		$is_allday = $request->get('allday');
		$actionname = 'EditView';

		//ドラッグ&ドロップ時にContactsを更新しないようにフラグを作成
		$_REQUEST['isDragDrop'] = 1;

		$response = new Vtiger_Response();
		try {
			if(isPermitted($moduleName, $actionname, $recordId) === 'no'){
				$result = array('ispermitted'=>false);
				$response->setResult($result);
			} else {
				$result = array('ispermitted'=>true);
				/** @var Calendar_Record_Model $record */
				$record = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
				$record->set('mode','edit');

                $oldStartDateTime = $this->getFormattedDateTime($record->get('date_start'), $record->get('time_start'));
				$resultDateTime = $this->changeDateTime($oldStartDateTime, $dayDelta, $minuteDelta, $secondsDelta);
				$startDateInterval = strtotime($resultDateTime) - strtotime($oldStartDateTime);

				if($is_allday == "false" && $record->isAllDay()){
					$endSecondsDelta = $secondsDelta + 7200;
				}else{
					$endSecondsDelta = $secondsDelta;
				}

				//終日チェックの更新
				if($is_allday == "true"){
					$record->set('is_allday',true);
					$record->getEntity()->is_allday = 1;
				}else{
					$record->set('is_allday',false);
					$record->getEntity()->is_allday = 0;
				}

                $oldEndDateTime = $this->getFormattedDateTime($record->get('due_date'), $record->get('time_end'));
				$resultDateTime = $this->changeDateTime($oldEndDateTime, $dayDelta, $minuteDelta, $endSecondsDelta);
				$endDateInterval = strtotime($resultDateTime) - strtotime($oldEndDateTime);

				if (!empty($recurringEditMode) && $recurringEditMode != 'current') {
					$recurringRecordsList = $record->getRecurringRecordsList();
					// getRecurringRecordsList() は必ず 1 件の要素を返す
					$childRecords = array();
					foreach ($recurringRecordsList as $parent => $childs) {
						$parentRecurringId = $parent;
						$childRecords = $childs;
					}
					if ($recurringEditMode == 'future') {
						$parentKey = array_keys($childRecords, $recordId);
						$childRecords = array_slice($childRecords, $parentKey[0]);
					}
					foreach ($childRecords as $childId) {
						/** @var Calendar_Record_Model $recordModel */
						$recordModel = Vtiger_Record_Model::getInstanceById($childId, 'Events');
						$recordModel->set('mode', 'edit');

                        $startDateTime = $this->getFormattedDateTime($recordModel->get('date_start'), $recordModel->get('time_start'));
						$startDate = strtotime($startDateTime) + $startDateInterval;
						$formatStartDate = date("Y-m-d H:i:s", $startDate);
						$parts = explode(' ', $formatStartDate);
						$startDateTime = new DateTime($startDateTime);

						$recordModel->set('date_start', $parts[0]);
						if ($activityType != 'Task')
							$recordModel->set('time_start', $parts[1]);

                        $endDateTime = $this->getFormattedDateTime($recordModel->get('due_date'), $recordModel->get('time_end'));
						$endDate = strtotime($endDateTime) + $endDateInterval;
						$formatEndDate = date("Y-m-d H:i:s", $endDate);
						$endDateParts = explode(' ', $formatEndDate);
						$endDateTime = new DateTime($endDateTime);
						$recordModel->set('due_date', $endDateParts[0]);
						if ($activityType != 'Task')
							$recordModel->set('time_end', $endDateParts[1]);

						$this->setRecurrenceInfo($recordModel);

						if($activityType != 'Task' && $is_allday == "true"){
							$recordModel->set('time_start', "00:00:00");
							$recordModel->set('time_end', "00:00:00");
						}

						//終日チェックの更新
						if($is_allday == "true"){
							$recordModel->set('is_allday',true);
							$recordModel->getEntity()->is_allday = 1;
						}else{
							$recordModel->set('is_allday',false);
							$recordModel->getEntity()->is_allday = 0;
						}
						$recordModel->save();
					}
					$result['recurringRecords'] = true;
				} else {
                    $oldStartDateTime = $this->getFormattedDateTime($record->get('date_start'), $record->get('time_start'));
					$resultDateTime = $this->changeDateTime($oldStartDateTime,$dayDelta,$minuteDelta,$secondsDelta);
					$parts = explode(' ',$resultDateTime);
					$record->set('date_start',$parts[0]);
					$record->set('time_start',$parts[1]);

                    $oldEndDateTime = $this->getFormattedDateTime($record->get('due_date'), $record->get('time_end'));
					$resultDateTime = $this->changeDateTime($oldEndDateTime,$dayDelta,$minuteDelta,$endSecondsDelta);
					$parts = explode(' ',$resultDateTime);
					$record->set('due_date',$parts[0]);
					if($activityType != 'Task') {
						$record->set('time_end',$parts[1]);
					}

					$this->setRecurrenceInfo($record);

					if($activityType != 'Task' && $is_allday == "true"){
						$record->set('time_start', "00:00:00");
						$record->set('time_end', "00:00:00");
					}
					$record->save();
					$result['recurringRecords'] = false;
				}
			}
			$response->setResult($result);
		} catch (DuplicateException $e) {
			$response->setError($e->getMessage(), $e->getDuplicationMessage(), $e->getMessage());
		} catch (Exception $e) {
			$response->setError($e->getMessage());
		}
		$response->emit();
	}
	/* *
	 * Function adds days and minutes to datetime string
	 */
	/**
	 * @param string $datetime
	 * @param int|float|numeric-string $daysToAdd
	 * @param int|float|numeric-string $minutesToAdd
	 * @param int|float|numeric-string|null $secondsDelta
	 * @return string
	 */
	public function changeDateTime($datetime,$daysToAdd,$minutesToAdd,$secondsDelta=NULL){
		$datetime = strtotime($datetime);
		if($secondsDelta == NULL) {
			$secondsDelta = (60*$minutesToAdd)+(24*60*60*$daysToAdd);
		}
		$futureDate = $datetime+$secondsDelta;
		// date() も小数部を切り捨てて int にしていた
		$formatDate = date("Y-m-d H:i:s", (int) $futureDate);
		return $formatDate;
	}

}
?>
