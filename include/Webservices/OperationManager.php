<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/
	
	/**
	 * @param Zend_Json $json
	 * @return void
	 */
	function setBuiltIn($json){
		$json->useBuiltinEncoderDecoder = true;
	}
	
	class OperationManager{
		/** @var string */
		private $format;
		/** @var array<string, array{includePath: string, class: string, encodeMethod: string, decodeMethod: string, postCreate: callable-string}> */
		private $formatsData=array(
			"json"=>array(
				"includePath"=>"include/Zend/Json.php",
				"class"=>"Zend_Json",
				"encodeMethod"=>"encode",
				"decodeMethod"=>"decode",
				"postCreate"=>"setBuiltIn"
			)
		);
		/** @var array<string, array{encode: callable(mixed): (string|false), decode: callable(string): mixed}> */
		private $formatObjects ;
		/** @var array<string, callable(string): mixed> */
		private $inParamProcess ;
		/** @var SessionManager */
		private $sessionManager;
		/** @var PearDatabase */
		private $pearDB;
		/** @var string */
		private $operationName;
		/** @var string */
		private $type;
		/** @var string */
		private $handlerPath;
		/** @var callable-string */
		private $handlerMethod;
		/** @var string vtiger_ws_operation.prelogin（0 / 1） */
		private $preLogin;
		/** @var string */
		private $operationId;
		/** @var list<array<string, string>> */
		private $operationParams;
		/**
		 * @param PearDatabase $adb
		 * @param string $operationName
		 * @param string $format
		 * @param SessionManager $sessionManager
		 */
		function __construct($adb,$operationName,$format, $sessionManager)
		{
			$this->format = strtolower($format);
			$this->sessionManager = $sessionManager;
			$this->formatObjects = array();
			
			foreach($this->formatsData as $frmt=>$frmtData){
				require_once($frmtData["includePath"]);
				$instance = new $frmtData["class"]();
				$encode = array(&$instance,$frmtData["encodeMethod"]);
				$decode = array(&$instance,$frmtData["decodeMethod"]);
				if (!is_callable($encode) || !is_callable($decode)) {
					// 呼び出せないときは call_user_func() と同じく TypeError にする
					throw new TypeError('call_user_func(): Argument #1 ($callback) must be a valid callback');
				}
				$this->formatObjects[$frmt]["encode"] = $encode;
				$this->formatObjects[$frmt]["decode"] = $decode;
				if($frmtData["postCreate"]){
					call_user_func($frmtData["postCreate"],$instance);
				}
			}
			
			$this->pearDB = $adb;
			$this->operationName = $operationName;
			$this->inParamProcess = array();
			$this->inParamProcess["encoded"] = &$this->formatObjects[$this->format]["decode"];
			$this->fillOperationDetails($operationName);
		}
		/**
		 * @param PearDatabase $adb
		 * @param string $operationName
		 * @param string $format
		 * @param SessionManager $sessionManager
		 * @return void
		 */
		function OperationManager($adb,$operationName,$format, $sessionManager){
			// PHP4-style constructor.
			// This will NOT be invoked, unless a sub-class that extends `foo` calls it.
			// In that case, call the new-style constructor to keep compatibility.
			self::__construct($adb,$operationName,$format, $sessionManager);
			
		}
		
		/**
		 * @return bool
		 */
		function isPreLoginOperation(){
			return $this->preLogin == 1;
		}
		
		/**
		 * @param string $operationName
		 * @return void
		 */
		private function fillOperationDetails($operationName){
			$sql = "select * from vtiger_ws_operation where name=?";
			$result = $this->pearDB->pquery($sql,array($operationName));
			if($result){
				$rowCount = $this->pearDB->num_rows($result);
				if($rowCount > 0){
					$row = $this->pearDB->query_result_rowdata($result,0);
					if ($row !== false) {
						// vtiger_ws_operation の列はすべて NOT NULL のため、文字列のまま
						$this->type = (string)$row['type'];
						/** @var callable-string $handlerMethod 登録済みの API の関数名 */
						$handlerMethod = $row['handler_method'];
						$this->handlerMethod = $handlerMethod;
						$this->handlerPath = (string)$row['handler_path'];
						$this->preLogin = (string)$row['prelogin'];
						$this->operationName = (string)$row['name'];
						$this->operationId = (string)$row['operationid'];
						$this->fillOperationParameters();
						return;
					}
				}
			}
			throw new WebServiceException(WebServiceErrorCode::$UNKNOWNOPERATION,"Unknown operation requested");
		}
		
		/**
		 * @return void
		 */
		private function fillOperationParameters(){
			$sql = "select * from vtiger_ws_operation_parameters where operationid=? order by sequence";
			$result = $this->pearDB->pquery($sql,array($this->operationId));
			$this->operationParams = array();
			if($result){
				$rowCount = $this->pearDB->num_rows($result);
				if($rowCount > 0){
					for ($i=0;$i<$rowCount;++$i){
						$row = $this->pearDB->query_result_rowdata($result,$i);
						if ($row === false) {
							// 件数の範囲内の行は必ず取得できる
							continue;
						}
						// vtiger_ws_operation_parameters の列はすべて NOT NULL のため、文字列のまま
						array_push($this->operationParams,array((string)$row['name']=>(string)$row['type']));
					}
				}
			}
		}
		
		/**
		 * @return array<mixed>
		 */
		public function getOperationInput(){
			$type = strtolower($this->type);
			switch($type){
				case 'get': $input = &$_GET;
					return $input;
				case 'post': $input = &$_POST;
					return $input;
				default: $input = &$_REQUEST;
					return $input;
			}
		}
		
		/**
		 * @param array<mixed> $input
		 * @return array<string, mixed>
		 */
		function sanitizeOperation($input){
			return $this->sanitizeInputForType($input);
		}
		
		/**
		 * @param array<mixed> $input
		 * @return array<string, mixed>
		 */
		function sanitizeInputForType($input){
			
			$sanitizedInput = array();
			foreach($this->operationParams as $ind=>$columnDetails){
				foreach ($columnDetails as $columnName => $type) {
					$sanitizedInput[$columnName] = $this->handleType($type,vtws_getParameter($input,$columnName));
				}
			}
			return $sanitizedInput;
		}
		
		/**
		 * @param string $type
		 * @param mixed $value
		 * @return mixed
		 */
		function handleType($type,$value){
			$result = null;
			if ($value !== null && !is_scalar($value)) {
				// 文字列にできない値は stripslashes() と同じく TypeError にする
				throw new TypeError('stripslashes(): Argument #1 ($string) must be of type string, '.gettype($value).' given');
			}
			// stripslashes() と同じく文字列にする（null は空文字）
			$value = stripslashes((string)$value);
			$type = strtolower($type);
			// 値は空でない配列のため、キーがあるかどうかと同じ
			if(isset($this->inParamProcess[$type])){
				$result = call_user_func($this->inParamProcess[$type],$value);
			}else{
				$result = $value;
			}
			return $result;
		}
		
		/**
		 * @param array<string, mixed> $params
		 * @param Users|null $user
		 * @return mixed
		 */
		function runOperation($params,$user){
			global $API_VERSION;
			$funcArgs = array();//PHP8の場合はArrayのKeyを参照してエラーが発生するため、Keyを削除する
			foreach($params as $key => $value) {
				$funcArgs[] = $value;
			}
			try{
				$operation = strtolower($this->operationName);
				if(!$this->preLogin){
					$params['user'] = $user;
					return call_user_func_array($this->handlerMethod,$params);
				}else{
					/** @var Users|array<mixed> $userDetails */
					$userDetails = call_user_func_array($this->handlerMethod,$params);
					if(is_array($userDetails)){
						return $userDetails;
					}else{
						$this->sessionManager->set("authenticatedUserId", $userDetails->id);
						global $adb;
						$webserviceObject = VtigerWebserviceObject::fromName($adb,"Users");
						$userId = vtws_getId($webserviceObject->getEntityId(),$userDetails->id);
						$vtigerVersion = vtws_getVtigerVersion();
                        $userInfo = array(
                            'username' => $userDetails->user_name,
                            'first_name' => $userDetails->first_name,
                            'last_name' => $userDetails->last_name,
                            'email' => $userDetails->email1,
                            'time_zone' => $userDetails->time_zone,
                            'hour_format' => $userDetails->hour_format,
                            'date_format' => $userDetails->date_format,
                            'is_admin' => $userDetails->is_admin,
                            'call_duration' => $userDetails->callduration,
                            'other_event_duration' => $userDetails->othereventduration,
                            'sessionName'=>$this->sessionManager->getSessionId(),
                            'userId'=>$userId,
                            'version'=>$API_VERSION,
                            'vtigerVersion'=>$vtigerVersion
                        );
						return $userInfo;
					}
				}
			} catch (DuplicateException $e) {
				throw $e;
			}catch(WebServiceException $e){
				throw $e;
			}catch(Exception $e){
				throw new WebServiceException(WebServiceErrorCode::$INTERNALERROR,"Unknown Error while processing request");
			}
			
		}
		
		/**
		 * @param mixed $param
		 * @return string|false 変換に失敗したときは false（json_encode() と同じ）
		 */
		function encode($param){
			return call_user_func($this->formatObjects[$this->format]["encode"],$param);
		}
		
		/**
		 * @return list<string>
		 */
		function getOperationIncludes(){
			$includes = array();
			array_push($includes,$this->handlerPath);
			return $includes;
		}
		
	}
	
?>