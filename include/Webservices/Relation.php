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
 * @param string $module
 * @param string|null $relatedmodule
 * @param CRMEntity|string $focus
 * @param string $query
 * @param string $button
 * @param string $returnset
 * @param int|string $id
 * @param string $edit_val
 * @param string $del_val
 * @param bool $skipActions
 * @return array{query: string, entries: array{}}
 */
function GetRelatedList($module,$relatedmodule,$focus,$query,$button,$returnset,$id='',$edit_val='',$del_val='',$skipActions=false) {
	return array( 'query' => $query , 'entries' => array() );
}

/**
 * Function that returns Activity History Query
 * @param string $parentmodule
 * @param string $query
 * @param int|string $id
 * @return array{query: string}
 */
function GetHistory($parentmodule,$query,$id){
    return array('query' => $query);
}
?>
