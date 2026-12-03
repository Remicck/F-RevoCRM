<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
class VTWorkflowApplication{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var string */
	public $action;
	/** @var string */
	public $label;
	/** @var string */
	public $name;
	/** @var mixed 未使用（どこからも設定されない） */
	public $request;
	/** @var string */
	public $returnUrl;

	/**
	 * @param string $action
	 */
	function __construct($action){
		global $_REQUEST;
		$this->name = "com_vtiger_workflow";
		$this->label = "Workflow";
		$this->action = $action;
		/** @var string $requestUri */
		$requestUri = $_SERVER["REQUEST_URI"];
		$this->returnUrl = $requestUri;
	}
	
	/**
	 * @return string
	 */
	function currentUrl(){
		// $req = $this->request;
		// $url = "index.php?module={$this->name}&action={$this->action}";
		// if($this->action=='editworkflow'){
		// 	if(isset($req['workflow_id'])){
		// 		$url.="&workflow_id=".$req['workflow_id'];
		// 	}
		// }else if($this->action=='edittask'){
		// 	if(isset($req['task_id'])){
		// 		$url.="&task_id=".$req['task_id'];
		// 	}
		// }
		/** @var string $requestUri */
		$requestUri = $_SERVER["REQUEST_URI"];
		return $requestUri;			
	}
	
	/**
	 * @return string
	 */
	function returnUrl(){
		return $this->returnUrl;
	}
	
	/**
	 * @return string
	 */
	function listViewUrl(){
		return "index.php?module={$this->name}&action=workflowlist";
	}
	
	/**
	 * @param int|string|null $id
	 * @return string
	 */
	function editWorkflowUrl($id=null){
		$idPart = ''; // ID が無いときは未定義（空）のまま埋め込んでいた
		if($id!=null){
			$idPart="&workflow_id=$id";
		}
		return "index.php?module={$this->name}&action=editworkflow$idPart&return_url=".urlencode($this->returnUrl());
	}
	
	/**
	 * @param int|string $id
	 * @return string
	 */
	function deleteWorkflowUrl($id){
		$idPart="&workflow_id=$id";
		return "index.php?module={$this->name}&action=deleteworkflow$idPart&return_url=".urlencode($this->returnUrl());
	}
	
	/**
	 * @param int|string|null $id
	 * @return string
	 */
	function editTaskUrl($id=null){
		$idPart = ''; // ID が無いときは未定義（空）のまま埋め込んでいた
		if($id!=null){
			$idPart="&task_id=$id";
		}
		return "index.php?module={$this->name}&action=edittask$idPart&return_url=".urlencode($this->returnUrl());
	}
	
	/**
	 * @param int|string $id
	 * @return string
	 */
	function deleteTaskUrl($id){
		$idPart="&task_id=$id";
		return "index.php?module={$this->name}&action=deletetask$idPart&return_url=".urlencode($this->returnUrl());
	}

	/**
	 * @param string $returnUrl
	 * @return void
	 */
	function setReturnUrl($returnUrl){
		$this->returnUrl = $returnUrl;
	}

	/**
	 * @param string $message
	 * @return string
	 */
	function errorPageUrl($message){
		return "index.php?module={$this->name}&action=errormessage&message=".urlencode($message);
	}
}
?>