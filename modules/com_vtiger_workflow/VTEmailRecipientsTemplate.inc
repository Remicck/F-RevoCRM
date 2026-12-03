<?php
/*+*******************************************************************************
 *  The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *
 *********************************************************************************/

require_once 'modules/com_vtiger_workflow/VTSimpleTemplate.inc';

/**
 * Description of VTEmailRecipientsTemplate
 *
 * @author MAK
 */
class VTEmailRecipientsTemplate extends VTSimpleTemplate {

	/**
	 * @param string|null $templateString
	 */
	public function __construct($templateString) {
		parent::__construct($templateString);
	}

	/**
	 * @param array<string, mixed>|null $data
	 * @param string $fieldname
	 * @return bool
	 */
	protected function useValue($data, $fieldname) {
		return $data['emailoptout'] == 0;
	}
}
?>