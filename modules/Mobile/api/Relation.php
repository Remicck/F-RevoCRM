<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

/**
 * @param string $query
 * @param string $button
 * @param string $returnset
 * @param string $module
 * @param CRMEntity|string $focus
 * @param int|string $id
 * @param string|null $relatedmodule
 * @param string $edit_val
 * @param string $del_val
 * @param bool $skipActions
 * @return array{query: string}
 */
function GetRelatedList($module,$relatedmodule,$focus,$query,$button,$returnset,$id='',$edit_val='',$del_val='',$skipActions=false) {
	return array( 'query' => $query );
}