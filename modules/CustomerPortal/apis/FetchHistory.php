<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class CustomerPortal_FetchHistory extends CustomerPortal_FetchRecord {

	/**
	 * @return CustomerPortal_API_Response
	 */
	function process(CustomerPortal_API_Request $request) {
		$statuslabel = null;
		global $adb;
		$response = new CustomerPortal_API_Response();
		$current_user = $this->getActiveUser();
		$pageLimit = (int) $request->getString('pageLimit');

		if (empty($pageLimit))
			$pageLimit = CustomerPortal_Config::$DEFAULT_PAGE_LIMIT;

		if ($current_user) {
			$module = $request->getString('module');
			$recordId = $request->getString('record');

			if (!CustomerPortal_Utils::isModuleActive($module)) {
				throw new Exception("History not available for this module", 1412);
			}

			if (!ModTracker::isTrackingEnabledForModule($module)) {
				throw new Exception("Module not tracked for changes.", 1412);
			}

			//Incase of ProjectTask and Milestones parent will be Project
			$parentId = $request->getString('parentId');
			if (!empty($parentId)) {
				if (!$this->isRecordAccessible($parentId)) {
					throw new Exception("Parent record not accessible", 1412);
				} else {
					$relatedIds = $this->relatedRecordIds($module, CustomerPortal_Utils::getRelatedModuleLabel($module), $parentId);
				}
			} else {
				$relatedIds = $this->relatedRecordIds($module, CustomerPortal_Utils::getRelatedModuleLabel($module));
			}
			if (empty($relatedIds)) {
				throw new Exception("No records found", 1412);
			}
			$recordIds = array();

			if (!empty($recordId)) {
				if (!in_array($recordId, $relatedIds)) {
					throw new Exception("Record not accessible", 1412);
				}

				$idComponents = explode("x", $recordId);
				$recordIds[] = $idComponents[1];
			} else {
				foreach ($relatedIds as $id) {
					$idComponents = explode("x", $id);
					$recordIds[] = $idComponents[1];
				}
			}

			$sql = 'SELECT vtiger_modtracker_basic.* FROM vtiger_modtracker_basic
		            INNER JOIN vtiger_crmentity ON vtiger_modtracker_basic.crmid = vtiger_crmentity.crmid WHERE 
                    vtiger_modtracker_basic.module = ? AND vtiger_crmentity.deleted = ? AND vtiger_modtracker_basic.crmid IN ('.generateQuestionMarks($recordIds).')
                    ORDER BY changedon DESC';

			$params = array();
			$params[] = $module;
			$params[] = '0';

			foreach ($recordIds as $id) {
				$params[] = $id;
			}

			$result = $adb->pquery($sql, $params);
			$recordValuesMap = array();
			$orderedIds = array();

			while ($row = $adb->fetch_array($result)) {
				$orderedIds[] = $row['id'];
				$whodid = vtws_history_entityIdHelper('Users', $row['whodid']);
				$crmid = vtws_history_entityIdHelper($module, $row['crmid']);
				$status = $row['status'];

				switch ($status) {
					case ModTracker::$UPDATED: $statuslabel = 'updated';
						break;
					case ModTracker::$DELETED: $statuslabel = 'deleted';
						break;
					case ModTracker::$CREATED: $statuslabel = 'created';
						break;
					case ModTracker::$RESTORED: $statuslabel = 'restored';
						break;
					case ModTracker::$LINK: $statuslabel = 'link';
						break;
					case ModTracker::$UNLINK: $statuslabel = 'unlink';
						break;
				}

				$item['modifieduser'] = $whodid;
				$item['id'] = $crmid;
				$item['modifiedtime'] = $row['changedon'];
				$item['values'] = array();
				$item['status'] = $statuslabel;

				$recordValuesMap[$row['id']] = $item;
			}

			$historyItems = array();

			if (!empty($orderedIds)) {
				$activeFields = CustomerPortal_Utils::getActiveFields($module);
				$sql = 'SELECT vtiger_modtracker_detail.* FROM vtiger_modtracker_detail';
				$sql .= ' WHERE id IN ('.generateQuestionMarks($orderedIds).') AND 
                          fieldname IN('.generateQuestionMarks($activeFields).') ORDER BY id DESC LIMIT ?,?';

				$params = $orderedIds;
				foreach ($activeFields as $field) {
					$params[] = $field;
				}
				$page = $request->getString('page');

				if (empty($page)) {
					$params[] = 0;
				} else {
					// ページ番号は数値で送られる
					if (!is_numeric($page)) {
						throw new Exception("Invalid page", 1412);
					}
					$params[] = $page * $pageLimit;
				}
				$params[] = $pageLimit;

				$result = $adb->pquery($sql, $params);

				while ($row = $adb->fetch_array($result)) {
					$item = $recordValuesMap[$row['id']];

					// NOTE: For reference field values transform them to webservice id.
					$item['values'][$row['fieldname']] = array(
						'previous' => decode_html($row['prevalue']),
						'current' => decode_html($row['postvalue'])
					);


					$recordValuesMap[$row['id']] = $item;
				}

				// Group the values per basic-transaction
				foreach ($orderedIds as $id) {
					if (php7_count($recordValuesMap[$id]['values']) > 0)
						$historyItems[] = $recordValuesMap[$id];
				}
			}

			if (!empty($historyItems))
				$this->resolveReferences($historyItems, $module, $current_user);
			$response->setResult(array('history' => $historyItems));
		} else {
			$response->setError(1404, "No permission to perform this operation.");
		}
		return $response;
	}

	/**
	 * @param string $module
	 * @param list<array{modifieduser: string, id: string, modifiedtime: string|null, values: array<string, array{previous: string, current: string}>, status: string|null}> $items
	 * @param Users $user
	 * @return void
	 */
	protected function resolveReferences(&$items, $module, $user) {
		$ids = array();

		foreach ($items as $item) {
			$ids[] = $item['id'];
		}
		$labels = Vtiger_Util_Helper::fetchRecordLabelsForIds($ids);
		$describe = vtws_describe($module, $user);

		foreach ($items as &$item) {
			$modifiedUser = $this->fetchLabelForUserId($item['modifieduser'], $user);
			$modifiedUser['label'] = decode_html($modifiedUser['label']);
			$item['modifieduser'] = $modifiedUser;
			$item['label'] = decode_html($labels[$item['id']]);
			$values = $item['values'];



			foreach ($values as $field => $value) {
				if (CustomerPortal_Utils::isOwnerType($field, $describe)) {
					$previous = $value['previous'];
					$current = $value['current'];

					if (!empty($previous)) {
						$previousOwnerType = self::ownerTypeOf($previous);
						$previousWSId = vtws_getWebserviceEntityId($previousOwnerType, $previous);
						$value['previous'] = trim((string) vtws_getName($previousWSId, $user));
					}

					$currentOwnerType = self::ownerTypeOf($current);
					$currentWSId = vtws_getWebserviceEntityId($currentOwnerType, $current);
					$value['current'] = trim((string) vtws_getName($currentWSId, $user));
				}

				if (CustomerPortal_Utils::isReferenceType($field, $describe)) {
					$previous = $value['previous'];
					$current = $value['current'];

					if (!empty($previous)) {
						$value['previous'] = Vtiger_Util_Helper::getRecordName($previous, true);
					}
					$value['current'] = Vtiger_Util_Helper::getRecordName($current, true);
				}

				$value['previous'] = decode_html($value['previous']);
				$value['current'] = decode_html($value['current']);
				$values[$field] = $value;
			}
			$item['values'] = $values;
			unset($item);
		}
	}

	/**
	 * @param string $id
	 * @param Users $user
	 * @return array{value: string, label: string}
	 */
	protected function fetchLabelForUserId($id, $user) {
		$label = trim((string) vtws_getName($id, $user));
		return array('value' => $id, 'label' => $label);
	}

	/**
	 * 担当者の ID が ユーザー・グループ のどちらかを返す
	 * @param string $ownerId
	 * @return 'Groups'|'Users'
	 */
	protected static function ownerTypeOf($ownerId) {
		$ownerType = vtws_getOwnerType($ownerId);
		if ($ownerType === false) {
			// どちらでもない ID は、vtws_getWebserviceEntityId() に渡したときと同じ例外にする
			throw new WebServiceException(WebServiceErrorCode::$ACCESSDENIED, "Permission to perform the operation is denied for name : ");
		}
		return $ownerType;
	}

}
