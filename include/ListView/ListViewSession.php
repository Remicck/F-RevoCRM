<?php
/*********************************************************************************
** The contents of this file are subject to the vtiger CRM Public License Version 1.0
* ("License"); You may not use this file except in compliance with the License
* The Original Code is:  vtiger CRM Open Source
* The Initial Developer of the Original Code is vtiger.
* Portions created by vtiger are Copyright (C) vtiger.
* All Rights Reserved.
*
********************************************************************************/

require_once('include/logging.php');
require_once('modules/CustomView/CustomView.php');

class ListViewSession {

	/** @var string|null */
	var $module = null;
	/** @var null 使っていない */
	var $viewname = null;
	/** @var int|null */
	var $start = null;
	/** @var string|null 並び順（ASC / DESC） */
	var $sorder = null;
	/** @var string|null */
	var $sortby = null;
	/** @var null 使っていない */
	var $page_view = null;

/**initializes ListViewSession
 * Portions created by vtigerCRM are Copyright (C) vtigerCRM.
 * All Rights Reserved.
*/
	function __construct()
    {
        global $log,$currentModule;
		$log->debug("Entering ListViewSession() method ...");

		$this->module = $currentModule;
		$this->sortby = 'ASC';
		$this->start =1;
    }
	/**
	 * @return void
	 */
	function ListViewSession()
	{
		// PHP4-style constructor.
        // This will NOT be invoked, unless a sub-class that extends `foo` calls it.
        // In that case, call the new-style constructor to keep compatibility.
        self::__construct();
	}

	/**
	 * セッションに保存した、モジュールの一覧の状態（$_SESSION['lvs'][モジュール名]）を返す。無ければ空の配列
	 * @param string $module
	 * @return array<mixed>
	 */
	private static function getModuleListViewState($module) {
		$listViewState = $_SESSION['lvs'] ?? null;
		$moduleState = is_array($listViewState) ? ($listViewState[$module] ?? null) : null;
		return is_array($moduleState) ? $moduleState : array();
	}

	/**
	 * $_SESSION['lvs'][$module][$viewId][$key] に値を書く。
	 * 途中が未設定（null）・false なら、PHP が入れ子の書き込みで作るのと同じく空の配列から作る。
	 * 文字列などの配列でない値が入っていたときは、入れ子の書き込みと同じく止める
	 * @param string $module
	 * @param int|string $viewId
	 * @param string $key
	 * @param mixed $value
	 * @return void
	 */
	private static function setViewState($module, $viewId, $key, $value) {
		$listViewState = self::toWritableArray($_SESSION['lvs'] ?? null);
		$moduleState = self::toWritableArray($listViewState[$module] ?? null);
		$viewState = self::toWritableArray($moduleState[$viewId] ?? null);
		$viewState[$key] = $value;
		$moduleState[$viewId] = $viewState;
		$listViewState[$module] = $moduleState;
		$_SESSION['lvs'] = $listViewState;
	}

	/**
	 * 入れ子の書き込みの途中の値を配列にする（未設定・null・false は空の配列）
	 * @param mixed $value
	 * @return array<mixed>
	 */
	private static function toWritableArray($value) {
		if (is_array($value)) {
			return $value;
		}
		if ($value === null || $value === false) {
			return array();
		}
		throw new TypeError('Cannot use a scalar value as an array');
	}

	/**
	 * @param string $currentModule
	 * @param int|string|null $viewId CustomView::getViewId() の値（ビューが無ければ null）
	 * @return mixed セッションに保存した開始ページ（無ければ 1）
	 */
	public static function getCurrentPage($currentModule,$viewId){
		$moduleState = self::getModuleListViewState($currentModule);
		$viewState = $moduleState[$viewId] ?? null;
		if(is_array($viewState) && !empty($viewState['start'])){
			return $viewState['start'];
		}
		return 1;
	}

	/**
	 * @return float
	 */
	public static function getRequestStartPage(){
		$start = $_REQUEST['start'];
		if(!is_numeric($start)){
			$start = 1;
		}
		if($start < 1){
			$start = 1;
		}
		$start = ceil((float) $start);
		return $start;
	}

	/**
	 * @param int|string $currentRecordId
	 * @return mixed 開始ページ => レコード ID の一覧（セッションの JSON を復元したものを含む）
	 */
	public static function getListViewNavigation($currentRecordId){
		global $currentModule,$current_user,$adb,$log,$list_max_entries_per_page;
		Zend_Json::$useBuiltinEncoderDecoder = true;
		$reUseData = false;
		$displayBufferRecordCount = 10;
		$bufferRecordCount = 15;
		// 一覧の情報が無いときは未定義の変数（null）を返していたため、null で初期化する
		$recordNavigationInfo = null;
		if($currentModule == 'Documents'){
			$sql = "select folderid from vtiger_notes where notesid=?";
			$params = array($currentRecordId);
			$result = $adb->pquery($sql,$params);
			$folderId = $adb->query_result($result,0,'folderid');
		}
		$cv = new CustomView();
		$viewId = $cv->getViewId($currentModule);
		if(!empty($_SESSION[$currentModule.'_DetailView_Navigation'.$viewId])){
			$navigationJson = $_SESSION[$currentModule.'_DetailView_Navigation'.$viewId];
			if (!is_string($navigationJson)) {
				// このクラスが JSON 文字列を保存する。文字列でないときは json_decode() と同じく TypeError で止める
				throw new TypeError('json_decode(): Argument #1 ($json) must be of type string, ' . get_debug_type($navigationJson) . ' given');
			}
			$recordNavigationInfo = Zend_Json::decode($navigationJson);
			$pageNumber =0;
			if(!is_array($recordNavigationInfo)){
				// 復元できないときは使い回さない（反復するものが無い）
			}elseif(php7_count($recordNavigationInfo) == 1){
				foreach ($recordNavigationInfo as $recordIdList) {
					if (!is_array($recordIdList)) {
						// 配列でないときは、元のコードと同じく in_array() と同じ TypeError で止める
						throw new TypeError('in_array(): Argument #2 ($haystack) must be of type array, ' . get_debug_type($recordIdList) . ' given');
					}
					if(in_array($currentRecordId,$recordIdList)){
						$reUseData = true;
					}
				}
			}else{
				$recordList = array();
				// 現在のレコードが見つからないときは未定義の変数（null）を比較していたため、null で初期化する
				$searchKey = null;
				foreach ($recordNavigationInfo as $start=>$recordIdList){
					if (!is_array($recordIdList)) {
						// 配列でないときは反復するものが無い
						continue;
					}
					foreach ($recordIdList as $index=>$recordId) {
						$recordList[] = $recordId;
						if (is_array($recordId) || is_object($recordId)) {
							// レコード ID => ページの対応は使っていないので作らない。
							// ただし配列のキーに使えない値は、作っていたときと同じく TypeError で止める
							throw new TypeError('Illegal offset type');
						}
						if($recordId == $currentRecordId){
							$searchKey = php7_count($recordList)-1;
							$_REQUEST['start'] = $start;
						}
					}
				}
				if($searchKey > $displayBufferRecordCount -1 && $searchKey < php7_count($recordList)-$displayBufferRecordCount){
					$reUseData= true;
				}
			}
		}

		$list_query = $_SESSION[$currentModule.'_listquery'];

		if($reUseData === false && !empty($list_query)){
			if (!is_string($list_query)) {
				// setSessionQuery() が SQL の文字列を保存する。文字列でないときは処理しない
				throw new TypeError('List query in session must be a string, ' . get_debug_type($list_query) . ' given');
			}
			$recordNavigationInfo = array();
			if(!empty($_REQUEST['start'])){
				$start = ListViewSession::getRequestStartPage();
			}else{
				$start = ListViewSession::getCurrentPage($currentModule,$viewId);
				if (!is_int($start) && !is_float($start) && !is_numeric($start)) {
					// 開始ページは getRequestCurrentPage() が整数で保存する。数値でないときは計算と同じく TypeError で止める
					throw new TypeError('Unsupported operand types: ' . get_debug_type($start) . ' - int');
				}
			}
			$startRecord = (($start - 1) * $list_max_entries_per_page) - $bufferRecordCount;
			if($startRecord < 0){
				$startRecord = 0;
			}

			$instance = CRMEntity::getInstance($currentModule);
			$instance->getNonAdminAccessControlQuery($currentModule, $current_user);
			vtlib_setup_modulevars($currentModule, $instance);
			if($currentModule=='Documents' && !empty($folderId)){
				/** @var Documents $instance CRMEntity::getInstance('Documents') は Documents を返す */
				$list_query = preg_replace("/[\n\r\s]+/"," ",$list_query);
				$list_query = explode('ORDER BY', (string) $list_query);
                $default_orderby = $list_query[1];
				$list_query = $list_query[0];
				$list_query .= " AND vtiger_notes.folderid=$folderId";
				$order_by = $instance->getOrderByForFolder($folderId);
				$sorder = $instance->getSortOrderForFolder($folderId);
				$tablename = getTableNameForField($currentModule,$order_by);
				$tablename = (($tablename != '')?($tablename."."):'');
				if(!empty($order_by)){
				    $list_query .= ' ORDER BY '.$tablename.$order_by.' '.$sorder;
				}else{
                    $list_query .= ' ORDER BY '.$default_orderby.'';
                }
			}
			if($start !=1){
				$recordCount = ($list_max_entries_per_page * $start + $bufferRecordCount);
			}else{
				$recordCount = ($list_max_entries_per_page+ $bufferRecordCount);
			}
			if( $adb->dbType == "pgsql"){
				$list_query .= " OFFSET $startRecord LIMIT $recordCount";
			}else{
				$list_query .= " LIMIT $startRecord, $recordCount";
			}

			$resultAllCRMIDlist_query=$adb->pquery($list_query,array());
			$navigationRecordList = array();
			while($forAllCRMID = $adb->fetch_array($resultAllCRMIDlist_query)) {
				$navigationRecordList[] = $forAllCRMID[$instance->table_index];
			}

			$pageCount = 0;
			// 開始ページは整数の値（getRequestStartPage() は ceil() した float、セッションには整数で保存する）。
			// 配列のキーにするため int にする（整数の float・数字の文字列はキーにしたときも同じ int になる）
			$current = (int) $start;
			if($start ==1){
				$firstPageRecordCount = $list_max_entries_per_page;
			}else{
				$firstPageRecordCount = $bufferRecordCount;
				$current -=1;
			}

			$searchKey = array_search($currentRecordId,$navigationRecordList);
			$recordNavigationInfo = array();
			if($searchKey !== false){
				foreach ($navigationRecordList as $index => $recordId) {
					if(!is_array($recordNavigationInfo[$current] ?? null)){
						$recordNavigationInfo[$current] = array();
					}
					if($index == $firstPageRecordCount  || $index == ($firstPageRecordCount+$pageCount * $list_max_entries_per_page)){
						$current++;
						$pageCount++;
					}
					$recordNavigationInfo[$current][] = $recordId;
				}
			}
			$_SESSION[$currentModule.'_DetailView_Navigation'.$viewId] =
				Zend_Json::encode($recordNavigationInfo);
		}
		return $recordNavigationInfo;
	}

	/**
	 * @param string $currentModule
	 * @param string $query
	 * @param int|string $viewid
	 * @param bool $queryMode
	 * @return mixed
	 */
	function getRequestCurrentPage($currentModule, $query, $viewid, $queryMode = false) {
		global $list_max_entries_per_page, $adb;
		$start = 1;
		if(isset($_REQUEST['query']) && $_REQUEST['query'] == 'true'&& $_REQUEST['start']!="last"){
			return ListViewSession::getRequestStartPage();
		}
		if(!empty($_REQUEST['start'])){
			$start = $_REQUEST['start'];
			if($start == 'last'){
				$count_result = $adb->query(Vtiger_Functions::mkCountQuery( $query));
				$noofrows = $adb->query_result($count_result,0,"count");
				if($noofrows > 0){
					$start = ceil($noofrows/$list_max_entries_per_page);
				}
			}
			if(!is_numeric($start)){
				$start = 1;
			}elseif($start < 1){
				$start = 1;
			}
			$start = ceil((float) $start);
		}else{
			// セッションに保存した開始ページがあれば使う
			$moduleState = self::getModuleListViewState($currentModule);
			$viewState = $moduleState[$viewid] ?? null;
			if(is_array($viewState) && !empty($viewState['start'])){
				$start = $viewState['start'];
			}
		}
		if(!$queryMode) {
			if (is_scalar($start) || is_array($start)) {
				$startPage = intval($start);
			} else {
				// オブジェクトは intval() に渡したときと同じく 1 になる（セッションの値は resource にならない）
				$startPage = 1;
			}
			self::setViewState($currentModule, $viewid, 'start', $startPage);
		}
		return $start;
	}

	/**
	 * @param string $currentModule
	 * @param string $query
	 * @param int|string|null $viewid getCurrentView() の値（無ければ null。文字列にするときは空文字と同じ）
	 * @return void
	 */
	public static function setSessionQuery($currentModule,$query,$viewid){
		if(isset($_SESSION[$currentModule.'_listquery'])){
			if($_SESSION[$currentModule.'_listquery'] != $query){
				unset($_SESSION[$currentModule.'_DetailView_Navigation'.$viewid]);
			}
		}
		$_SESSION[$currentModule.'_listquery'] = $query;
	}

	/**
	 * @param string $currentModule
	 * @return bool
	 */
	function hasViewChanged($currentModule) {
		$moduleState = self::getModuleListViewState($currentModule);
		if(empty($moduleState['viewname'])) return true;
		if(empty($_REQUEST['viewname'])) return false;
		if($_REQUEST['viewname'] != $moduleState['viewname']) return true;
		return false;
	}

	/**
	 * Function that sets the module filter in session
	 * @param string $module - module name
	 * @param int $viewId - filter id
	 * @return void
	 */
	public static function setCurrentView($module, $viewId) {
		$listViewState = self::toWritableArray($_SESSION['lvs'] ?? null);
		$moduleState = self::toWritableArray($listViewState[$module] ?? null);
		$moduleState['viewname'] = $viewId;
		$listViewState[$module] = $moduleState;
		$_SESSION['lvs'] = $listViewState;
	}

	/**
	 * Function that reads current module filter
	 * @param string $module - module name
	 * @return int|string|null セッションに保存したフィルタ ID（無ければ null）
	 */
	public static function getCurrentView($module) {
		$moduleState = self::getModuleListViewState($module);
		if(!empty($moduleState['viewname'])) {
			$viewName = $moduleState['viewname'];
			// セッションに入れるのは cvid（CustomView::getViewId()・setCurrentView() が入れる int|string）だけ
			if (!is_int($viewName) && !is_string($viewName)) {
				throw new UnexpectedValueException('The view id in the session is not an int or a string');
			}
			return $viewName;
		}
		return null;
	}
}
?>