<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

	class DataTransform{

		/** @var string */
		public static $recordString = "record_id";
		/** @var string */
		public static $recordModuleString = 'record_module';
		/** @var string */
		public static $recordSource = 'WEBSERVICE';

		/**
		 * 項目の値を文字列にする。null は空文字（文字列関数に渡したときと同じ）。
		 * 文字列にできない値（配列など）は TypeError にする
		 * @param mixed $value
		 * @return string
		 */
		private static function toStringValue($value){
			if($value !== null && !is_scalar($value)){
				throw new TypeError('The field value must be of type string, '.gettype($value).' given');
			}
			return (string)$value;
		}

		/**
		 * 金額の項目の値を確かめる（数値または文字列。null は空のときだけで、呼び出し側で除いている）
		 * @param mixed $value
		 * @return int|float|string|null
		 */
		private static function toCurrencyValue($value){
			if($value !== null && !is_int($value) && !is_float($value) && !is_string($value)){
				throw new TypeError('The currency value must be of type string, '.gettype($value).' given');
			}
			return $value;
		}

		/**
		 * @param array<int|string, mixed> $row DB の行（列番号のキーを含むことがある）
		 * @param EntityMeta $meta
		 * @return array<string, mixed>
		 */
		static function sanitizeDataWithColumn($row,$meta){

			$newRow = array();
			if(isset($row['count(*)'])){
				return DataTransform::sanitizeDataWithCountColumn($row,$meta);
			}
			$fieldColumnMapping = $meta->getFieldColumnMapping();
			// 列名が null の項目は array_flip() でも読み飛ばされるため、先に除く
			$columnFieldMapping = array_flip(array_filter($fieldColumnMapping, 'is_string'));
			foreach($row as $col=>$val){
				if(array_key_exists($col,$columnFieldMapping))
					$newRow[$columnFieldMapping[$col]] = $val;
			}
			$newRow = DataTransform::sanitizeData($newRow,$meta,true);
			return $newRow;
		}

		/**
		 * @param array<int|string, mixed> $row
		 * @param EntityMeta $meta
		 * @return array<string, mixed>
		 */
		static function sanitizeDataWithCountColumn($row,$meta){
			$newRow = array();
			foreach($row as $col=>$val){
				$newRow['count'] = $val;
			}
			return $newRow;
		}

		/**
		 * @param array<int|string, mixed>|TrackableObject $row DB の行（列番号のキーを含むことがある）、または CRMEntity::$column_fields（添字で読むだけ）
		 * @param EntityMeta $meta
		 * @return array<string, mixed>
		 */
		static function filterAndSanitize($row,$meta){
			$recordLabel = $row['label'];
			$row = DataTransform::filterAllColumns($row,$meta);
			$row = DataTransform::sanitizeData($row,$meta);
			if(!empty($recordLabel)){
				$row['label'] = $recordLabel;
			}
			return $row;
		}

		/**
		 * @param array<string, mixed>|TrackableObject $newRow 配列、または CRMEntity::$column_fields の TrackableObject（値を書き換えて返す）
		 * @param EntityMeta $meta
		 * @param bool|null $t
		 * @return ($newRow is TrackableObject ? TrackableObject : array<string, mixed>)
		 */
		static function sanitizeData($newRow,$meta,$t=null){

			$newRow = DataTransform::sanitizeReferences($newRow,$meta);
			$newRow = DataTransform::sanitizeOwnerFields($newRow,$meta,$t);
            $newRow = DataTransform::sanitizeFileFieldsForIds($newRow, $meta);
			$newRow = DataTransform::sanitizeFields($newRow,$meta);
			return $newRow;
		}

		/**
		 * @param array<string, mixed> $row
		 * @param EntityMeta $meta
		 * @return array<string, mixed>
		 */
		static function sanitizeForInsert($row,$meta){
			global $adb;
			$associatedToUser = false;
			$parentTypeId = null;
			if(strtolower($meta->getEntityName()) == "emails"){
				if(isset($row['parent_id'])){
					$components = vtws_getIdComponents(self::toStringValue($row['parent_id']));
					$userObj = VtigerWebserviceObject::fromName($adb,'Users');
					$parentTypeId = $components[0];
					if($components[0] == $userObj->getEntityId()){
						$associatedToUser = true;
					}
				}
			}
						// added to handle the setting reminder time
			if(strtolower($meta->getEntityName()) == "events"){
				if(isset($row['reminder_time'])&& $row['reminder_time']!= null && $row['reminder_time'] != 0){
					$_REQUEST['set_reminder'] = "Yes";
					$_REQUEST['mode'] = 'edit';

					$reminder = $row['reminder_time'];
					if(!is_numeric($reminder)){
						// 数値でない値は計算と同じく TypeError にする
						throw new TypeError('Unsupported operand types: '.gettype($reminder).' / int');
					}
					$seconds = (int)$reminder%60;
					$minutes = (int)($reminder/60)%60;
					$hours = (int)($reminder/(60*60))%24;
					$days =  (int)($reminder/(60*60*24));

					//at vtiger there cant be 0 minutes reminder so we are setting to 1
					if($minutes == 0){
							$minutes = 1;
					}

					$_REQUEST['remmin'] = $minutes;
					$_REQUEST['remhrs'] = $hours;
					$_REQUEST['remdays'] = $days;
				} else {
					$_REQUEST['set_reminder'] = "No";
				}
			} elseif(strtolower($meta->getEntityName()) == "calendar") {
				if(empty($row['sendnotification']) || strtolower(self::toStringValue($row['sendnotificaiton']))=='no'
						|| $row['sendnotificaiton'] == '0' || $row['sendnotificaiton'] == 'false'
						|| strtolower(self::toStringValue($row['sendnotificaiton'])) == 'n') {
					unset($row['sendnotification']);
				}
			}
			$references = $meta->getReferenceFieldDetails();
			foreach($references as $field=>$typeList){
				$referenceId = self::toStringValue($row[$field]);
				if(strpos($referenceId,'x')!==false){
					$row[$field] = vtws_getIdComponents($referenceId);
					$row[$field] = $row[$field][1];
				}
			}
			$ownerFields = $meta->getOwnerFields();
			foreach($ownerFields as $index=>$field){
				if(isset($row[$field]) && $row[$field]!=null){
					$ownerDetails = vtws_getIdComponents(self::toStringValue($row[$field]));
					$row[$field] = $ownerDetails[1];
				}
			}
			if(strtolower($meta->getEntityName()) == "emails"){
				if(isset($row['parent_id'])){
					// 上で ID の形を確かめた値（文字列にできる値）
					$parentId = self::toStringValue($row['parent_id']);
					if($associatedToUser === true){
						$_REQUEST['module'] = 'Emails';
						$row['parent_id'] = $parentId."@-1|";
						$_REQUEST['parent_id'] = $row['parent_id'];
					}else{
						if($parentTypeId === null){
							// parent_id があれば上で必ず設定している
							throw new WebServiceException(WebServiceErrorCode::$ACCESSDENIED,"Permission to perform the operation is denied for id");
						}
						$referenceHandler = vtws_getModuleHandlerFromId($parentTypeId,
								$meta->getUser());
						/** @var VtigerCRMObjectMeta $referenceMeta メールの関連先は CRM のレコード（Contacts・Accounts など） */
						$referenceMeta = $referenceHandler->getMeta();
						$fieldId = getEmailFieldId($referenceMeta, $row['parent_id']);
						$row['parent_id'] = $parentId."@$fieldId|";
					}
				}
			}
			if($row["id"]){
				unset($row["id"]);
			}
			if(isset($row[$meta->getObectIndexColumn()])){
				unset($row[$meta->getObectIndexColumn()]);
			}

			$row = DataTransform::sanitizeDateFieldsForInsert($row,$meta);
			$row = DataTransform::sanitizeCurrencyFieldsForInsert($row,$meta);

			// New field added to store Source of Created Record
			if (!isset($row['source'])) {
				$row['source'] = self::$recordSource;
			}

			return $row;

		}

		/**
		 * @param array<int|string, mixed>|TrackableObject $row DB の行（列番号のキーを含むことがある）、または CRMEntity::$column_fields（添字で読むだけ）
		 * @param EntityMeta $meta
		 * @return array<string, mixed>
		 */
		static function filterAllColumns($row,$meta){

			$recordString = DataTransform::$recordString;

			$allFields = $meta->getFieldColumnMapping();
			$newRow = array();
			foreach($allFields as $field=>$col){
				$newRow[$field] = $row[$field];
			}
			if(isset($row[$recordString])){
				$newRow[$recordString] = $row[$recordString];
			}
			return $newRow;

		}

		/**
		 * @param array<string, mixed>|TrackableObject $row 配列、または CRMEntity::$column_fields の TrackableObject（値を書き換えて返す）
		 * @param EntityMeta $meta
		 * @return ($row is TrackableObject ? TrackableObject : array<string, mixed>)
		 */
		static function sanitizeFields($row,$meta){
			/** @var string $default_charset config.inc.php の文字コード */
			$default_charset = VTWS_PreserveGlobal::getGlobal('default_charset');
			$recordString = DataTransform::$recordString;

			$recordModuleString = DataTransform::$recordModuleString;

			if(isset($row[$recordModuleString])){
				unset($row[$recordModuleString]);
			}

			if(isset($row['id'])){
				$rowId = self::toStringValue($row['id']);
				if(strpos($rowId,'x')===false){
					$row['id'] = vtws_getId($meta->getEntityId(),$rowId);
				}
			}

			if(isset($row[$recordString])){
				$row['id'] = vtws_getId($meta->getEntityId(),self::toStringValue($row[$recordString]));
				unset($row[$recordString]);
			}

			if(!isset($row['id'])){
				if($row[$meta->getObectIndexColumn()] ){
					$row['id'] = vtws_getId($meta->getEntityId(),self::toStringValue($row[$meta->getObectIndexColumn()]));
				}else{
					//TODO Handle this.
					//echo 'error id noy set' ;
				}
			}else if(isset($row[$meta->getObectIndexColumn()]) && strcmp((string)$meta->getObectIndexColumn(),"id")!==0){
				unset($row[$meta->getObectIndexColumn()]);
			}

			foreach ($row as $field => $value) {
				$row[$field] = html_entity_decode(self::toStringValue($value), ENT_QUOTES, $default_charset);
			}
			return $row;
		}

		/**
		 * @param array<string, mixed>|TrackableObject $row 配列、または CRMEntity::$column_fields の TrackableObject（値を書き換えて返す）
		 * @param EntityMeta $meta
		 * @return ($row is TrackableObject ? TrackableObject : array<string, mixed>)
		 */
		static function sanitizeReferences($row,$meta){
			global $adb,$log;
			$references = $meta->getReferenceFieldDetails();
			foreach($references as $field=>$typeList){
				if(strtolower($meta->getEntityName()) == "emails"){
					if(isset($row['parent_id'])){
						list($row['parent_id'], $fieldId) = explode('@', self::toStringValue($row['parent_id']));
					}
				}
				if($row[$field]){
					$found = false;
					foreach ($typeList as $entity) {
						$webserviceObject = VtigerWebserviceObject::fromName($adb,$entity);
						$handlerPath = $webserviceObject->getHandlerPath();
						$handlerClass = $webserviceObject->getHandlerClass();

						require_once $handlerPath;

						/** @var WebserviceEntityOperation $handler */
						$handler = new $handlerClass($webserviceObject,$meta->getUser(),$adb,$log);
						$entityMeta = $handler->getMeta();
						// 保存後のワークフローで明細を読み直すとき、明細の parent_id は ['1366'] のような配列で来る。
						// 元のコードと同じく、文字列にせずそのまま渡す（配列で例外にすると在庫の保存が止まる）
						/** @var int|string $referenceId 上のとおり配列のこともある */
						$referenceId = $row[$field];
						if($entityMeta->exists($referenceId)){
							$row[$field] = vtws_getId($webserviceObject->getEntityId(),$referenceId);
							$found = true;
							break;
						}
					}
					if($found !== true){
						//This is needed as for query operation of the related record is deleted.
						$row[$field] = null;
					}
				//0 is the default for most of the reference fields, so handle the case and return null instead as its the 
				//only valid value, which is not a reference Id.
				}elseif(isset($row[$field]) && $row[$field]==0){
					$row[$field] = null;
				}
			}
			return $row;
		}

		/**
		 * @param array<string, mixed>|TrackableObject $row 配列、または CRMEntity::$column_fields の TrackableObject（値を書き換えて返す）
		 * @param EntityMeta $meta
		 * @param bool|null $t
		 * @return ($row is TrackableObject ? TrackableObject : array<string, mixed>)
		 */
		static function sanitizeOwnerFields($row,$meta,$t=null){
			global $adb;
			$ownerFields = $meta->getOwnerFields();
			foreach($ownerFields as $index=>$field){
				if(isset($row[$field]) && $row[$field]!=null && $row[$field] != 0){
					$ownerId = self::toStringValue($row[$field]);
					$ownerType = vtws_getOwnerType($ownerId);
					if ($ownerType) {
						$webserviceObject = VtigerWebserviceObject::fromName($adb,$ownerType);
						$row[$field] = vtws_getId($webserviceObject->getEntityId(),$ownerId);
					}
				}
			}
			return $row;
		}
        
        /**
         * Function to attach the image/file ids in retrieve/query operations
         * @param array<string, mixed>|TrackableObject $row 配列、または CRMEntity::$column_fields の TrackableObject（値を書き換えて返す）
         * @param EntityMeta $meta
         * @return ($row is TrackableObject ? TrackableObject : array<string, mixed>)
         */
        static function sanitizeFileFieldsForIds($row, $meta) {
            $moduleFields = $meta->getModuleFields();
            $supportedUITypes = array(61, 69, 28); //file and image uitypes
            $attachmentIds = array();
            foreach ($moduleFields as $fieldName => $fieldObj) {
                if (in_array($fieldObj->getUIType(), $supportedUITypes)) {
                    //while doing retrieve operation we have record_id and on query operation we have id.
                    $id = $row['record_id'] ? $row['record_id'] : $row['id'];
                    $ids = Vtiger_Functions::getAttachmentIds(self::toStringValue($id), (string)$meta->getEntityId());
                if($ids) {
                        foreach($ids as $id){
                            array_push($attachmentIds, $id);
                        }
                    }
                    break;
                }
            }

            if (!empty($attachmentIds)){
                $row['imageattachmentids'] = implode(',', $attachmentIds);
            }

            return $row;
        }

		/**
		 * 受け取った配列（または CRMEntity::$column_fields の TrackableObject）の値を書き換えて返す
		 * @param array<string, mixed>|TrackableObject $row
		 * @param EntityMeta $meta
		 * @return ($row is TrackableObject ? TrackableObject : array<string, mixed>)
		 */
		static function sanitizeDateFieldsForInsert($row,$meta){
			global $current_user;
			$moduleFields = $meta->getModuleFields();
			foreach($moduleFields as $fieldName=>$fieldObj){
				if($fieldObj->getFieldDataType()=="date"){
					if(!empty($row[$fieldName])){
						$dateFieldObj = new DateTimeField($row[$fieldName]);
						$row[$fieldName] = $dateFieldObj->getDisplayDate($current_user);
					}
				}
			}
			return $row;
		}

		/**
		 * 受け取った配列（または CRMEntity::$column_fields の TrackableObject）の値を書き換えて返す
		 * @param array<string, mixed>|TrackableObject $row
		 * @param EntityMeta $meta
		 * @return ($row is TrackableObject ? TrackableObject : array<string, mixed>)
		 */
		static function sanitizeCurrencyFieldsForInsert($row,$meta){
			global $current_user;
			$moduleFields = $meta->getModuleFields();
			foreach($moduleFields as $fieldName=>$fieldObj){
				if (!empty($row[$fieldName])) {
					if($fieldObj->getFieldDataType()=="currency") {
						if($fieldObj->getUIType() == '71') {
							$row[$fieldName."_raw"] = $row[$fieldName];
							$row[$fieldName] = CurrencyField::convertToUserFormat(self::toCurrencyValue($row[$fieldName]),$current_user);
						} else if($fieldObj->getUIType() == '72') {
							$currencyConversionRate = $row['conversion_rate'];
							if (!empty($currencyConversionRate)) {
								$rawBaseCurrencyValue = CurrencyField::convertToDollar(self::toCurrencyValue($row[$fieldName]), self::toCurrencyValue($currencyConversionRate));
								$row[$fieldName."_raw"] = $rawBaseCurrencyValue;
								$row[$fieldName."_raw_converted"] = CurrencyField::convertToUserFormat($rawBaseCurrencyValue, $current_user);
							}
							$row[$fieldName] = CurrencyField::convertToUserFormat(self::toCurrencyValue($row[$fieldName]),$current_user,true);
						}
					}
				}
			}
			return $row;
		}
	}	
?>
