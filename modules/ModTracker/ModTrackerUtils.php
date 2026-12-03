<?php
require_once('include/utils/utils.php');
require_once 'vtlib/Vtiger/Module.php';
require_once dirname(__FILE__) .'/ModTracker.php';
class ModTrackerUtils
{
	/**
	 * @param string $status
	 * @param int|string $tabid
	 * @return void
	 */
	static function modTrac_changeModuleVisibility($tabid,$status) {
		if($status == 'module_disable'){
			ModTracker::disableTrackingForModule($tabid);
		} else {
			ModTracker::enableTrackingForModule($tabid);
		}
	}
	/**
	 * @return list<array{tabid: string|null, visible: string|null, name: string|null}>
	 */
	function modTrac_getModuleinfo(){
		global $adb;
		/** @var PearDatabase $adb */
		$query = $adb->pquery("SELECT vtiger_modtracker_tabs.visible,vtiger_tab.name,vtiger_tab.tabid
								FROM vtiger_tab
								LEFT JOIN vtiger_modtracker_tabs ON vtiger_modtracker_tabs.tabid = vtiger_tab.tabid
								WHERE vtiger_tab.isentitytype = 1 AND vtiger_tab.name NOT IN('Emails', 'Webmails')",array());
		$rows = $adb->num_rows($query);
		$infomodules = array();

        for($i = 0;$i < $rows; $i++){
			$infomodules[] = array(
				'tabid' => $adb->query_result($query,$i,'tabid'),
				'visible' => $adb->query_result($query,$i,'visible'),
				'name' => $adb->query_result($query,$i,'name'),
			);
		}

		return $infomodules;
	}
}
?>
