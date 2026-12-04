<?php
/*+********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ********************************************************************************/

class VTWorkflowTemplateManager{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var PearDatabase */
	public $adb;

	/**
	 * @param PearDatabase $adb
	 */
	public function __construct($adb){
		$this->adb = $adb;
	}
	
	/**
	 * Create anew template instance from a workflow
	 *
	 * This template instance will not be saved. The save 
	 * will have to be done explicitly.
	 *
	 * @param string $title The title of the template
	 * @param Workflow $workflow A workflow instance.
	 * @return VTWorkflowTemplate
	 */
	public function newTemplate($title, $workflow){
		$adb = $this->adb;
		$wms = new VTWorkflowManager($adb);
		$str = $wms->serializeWorkflow($workflow);
		$template = new VTWorkflowTemplate();
		$template->title = $title;
		$template->moduleName = $workflow->moduleName;
		$template->template = $str;
		return $template;
	}
	
	/**
	 * Retrieve a template given it's id
	 *
	 * @param int|string $templateId The id of the template
	 * Returns: The template object
	 * @return VTWorkflowTemplate
	 */
	public function retrieveTemplate($templateId){
		$adb = $this->adb;
		$result = $adb->pquery('select * from com_vtiger_workflowtemplates where template_id=?', array($templateId));
		$it = new SqlResultIterator($adb, $result);
		/** @var SqlResultIteratorRow $data */
		$data = $it->current();
		$template = new VTWorkflowTemplate();
		$template->id = $templateId;
		$template->title = $data->get('title');
		$template->moduleName = $data->get('module_name');
		$template->template = $data->get('template');
		return $template;
	}

	/**
	 * Create a workflow from a template
	 *
	 * The new workflow will also be added to the database.
	 *
	 * @param VTWorkflowTemplate $template The template to use
	 * Returns: A workflow object.
	 * @return Workflow
	 */
	public function createWorkflow($template){
		$adb = $this->adb;
		$wfm = new VTWorkflowManager($adb);
		// テンプレートの中身が無いときは '' として読む（JSON の読み込みは null も '' も同じに扱う）
		return $wfm->deserializeWorkflow((string) $template->template);
	}

	/**
	 * Get template objects for a particular module.
	 *
	 * @param string $moduleName The name of the module
	 * Returns: An array containing template objects
	 * @return list<VTWorkflowTemplate>
	 */
	public function getTemplatesForModule($moduleName){
		$adb = $this->adb;
		$result = $adb->pquery("select * from com_vtiger_workflowtemplates where module_name=?", array($moduleName));
		return $this->getTemplatesForResult($result);
	}

	/**
	 * Get all templates
	 * 
	 * Get all the templates as an array
	 *
	 * Returns: An array containing template objects.
	 * @return list<VTWorkflowTemplate>
	 */
	public function getTemplates(){
		$adb = $this->adb;
		$result = $adb->query("select * from com_vtiger_workflowtemplates");
		return $this->getTemplatesForResult($result);
	}

	/**
	 * Save a template
	 *
	 * If the object is a newly created template it
	 * will be added to the database and a field id containing 
	 * the new id will be added to the object.
	 *
	 * @param VTWorkflowTemplate $template The template object to save.
	 * @return int|string
	 */
	public function saveTemplate($template){
		$adb = $this->adb;
		if(is_numeric($template->id)){//How do I check whether a member exists in php?
				$templateId = $template->id;
				$adb->pquery("update com_vtiger_workflowtemplates set title=?,".
										 " module_name=?, template=? where template_id=?", 
										 array($template->title, $template->moduleName, 
													 $template->template, $templateId));	
				return $templateId;
			}else{
				$templateId = $adb->getUniqueID("com_vtiger_workflowtemplates");
				if ($templateId === false) {
					// 採番できないときは保存できないため止める
					throw new Exception('Could not get a new template id');
				}
				$template->id = $templateId;
				$adb->pquery("insert into com_vtiger_workflowtemplates 
							(template_id, title, module_name, template) 
							values (?, ?, ?, ?)", 
					array($templateId, $template->title, 
								$template->moduleName, $template->template));
				return $templateId;
			}
	}

	/**
	 * Delete a template
	 *
	 * $templateId The id of the template to delete.
	 * @param int|string $templateId
	 * @return void
	 */
	public function deleteTemplate($templateId){
		$adb = $this->adb;
		$adb->pquery('delete from com_vtiger_workflowtemplates where template_id=?',
								 array($templateId));
	}
	
	
	/**
	 * Dump all the templates in vtiger into a string
	 *
	 * This can be used for exporting templates from one 
	 * machine to another
	 *
	 * Returns: The string dump of the templates.
	 * @return string
	 */
	public function dumpAllTemplates(){
		$adb = $this->adb;
		$result = $adb->query("select * from com_vtiger_workflowtemplates");
		$it = new SqlResultIterator($adb, $result);
		$arr = array();
		foreach($it as $row){
			/** @var SqlResultIteratorRow $row */
			$el = array(
				'moduleName'=>$row->get('module_name'),
				'title'=>$row->get('title'),
				'template'=>$row->get('template')
			);
			$arr[] = $el;
		}
		return Zend_Json::encode($arr);
	}
	
	/**
	 * Load templates form a dumped string
	 *
	 * @param string $str The string dump generated from dumpAllTemplates
	 * @return void
	 */
	public function loadTemplates($str){
			/** @var list<array{moduleName: string, title: string, template: string}> $arr dumpAllTemplates() が書き出した形 */
			$arr = Zend_Json::decode($str);
			foreach($arr as $el){
				$template = new VTWorkflowTemplate();
				$template->moduleName = $el['moduleName'];
				$template->title = $el['title'];
				$template->template = $el['template'];
				$this->saveTemplate($template);
				$this->createWorkflow($template);
			}
	}


	/**
	 * @param ADORecordSet|ADORecordSet_empty|false $result
	 * @return list<VTWorkflowTemplate>
	 */
	private function getTemplatesForResult($result){
		$adb = $this->adb;
		$it = new SqlResultIterator($adb, $result);
		$templates = array();
		foreach($it as $row){
			/** @var SqlResultIteratorRow $row */
			$template = new VTWorkflowTemplate();
			$template->id = $row->get('template_id');
			$template->title = $row->get('title');
			$template->moduleName = $row->get('module_name');
			$template->template = $row->get('template');
			$templates[] = $template;
		}
		return $templates;
	}
}

class VTWorkflowTemplate{
	// 以下は宣言せずに使っていた（動的プロパティになっていた）ため宣言した
	/** @var int|string|null */
	public $id;
	/** @var string|null */
	public $moduleName;
	/** @var string|null serializeWorkflow() が書き出したワークフローの JSON 文字列 */
	public $template;
	/** @var string|null */
	public $title;


	
}
?>