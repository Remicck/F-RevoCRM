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
 * @param string $url
 * @return object{channel: array{title: string, link: string}, items: list<array<string, mixed>>}
 */
function fetch_feed_and_transform($url) {
    $reader = \Feed::load($url);
    $return = [];
    $return["channel"] = ["title" => (string)$reader->title, "link" => (string)$reader->link];
    $return["items"] = [];
    foreach ($reader->item as $item) {
        /** @var array<string, mixed> $itemArray item 要素は子要素（title・link など）を持つので配列になる */
        $itemArray = $reader->toArray($item);
        $return["items"][] = $itemArray;
    }
    return (object) $return;
}

class Rss_Record_Model extends Vtiger_Record_Model {
    
    /**
	 * Function to get the id of the Record
	 * @return int|string|null - Rss Id
	 */
	public function getId() {
		/** @var int|string|null $rssId vtiger_rss.rssid */
		$rssId = $this->get('rssid');
		return $rssId;
	}

	/**
	 * Function to set the id of the Record
	 * @param mixed $value - id value
	 * @return object - current instance
	 */
	public function setId($value) {
		return $this->set('rssid', $value);
	}

	/**
	 * Fuction to get the Name of the Record
	 * @return string
	 */
	function getName() {
		/** @var string $rssTitle vtiger_rss.rsstitle、またはフィードのタイトル */
		$rssTitle = $this->get('rsstitle');
		return $rssTitle;
	}
    
    /**
     * Function to get Rss fetched object
     * @return list<array<string, mixed>>|null - フィードの記事（setRssObject() で設定）
     */
    public function getRssObject() { 
        /** @var list<array<string, mixed>>|null $rssItems */
        $rssItems = $this->get('rss');
        return $rssItems;
    }
    
    /**
     * Function to set Rss Object
     * @param object{items: list<array<string, mixed>>} $rss - rss fetched object
     * @return $this
     */
    public function setRssObject($rss) {
        return $this->set('rss',$rss->items);
    }
    
    /**
     * Function to set Rss values
     * @param object{channel: array{title: string, link: string}} $rss - Rss fetched object
     * @return void
     */
    public function setRssValues($rss) {
        $this->set('rsstitle', $rss->channel["title"]);
        $this->set('url', $rss->channel["link"]);
    }

	/**
	 * Function to save the record
	 * @return int|false 採番した ID（保存できないときは false）
	 */
	public function save() {
        $url = $this->get('url');
        
        $db = PearDatabase::getInstance();
        $title = $this->getName();
        $id = $db->getUniqueID("vtiger_rss");
        
        if($title == "") {
            $title = $url;
        }
        
        $params = array($id, $url, $title);
        $sql = "INSERT INTO vtiger_rss (rssid,rssurl,rsstitle) values (?,?,?)";
        $result = $db->pquery($sql, $params);
        
        if($result) {
            $this->setId($id);
            return $id;
        } else {
            return false;
        }
	}
    
    /**
     * Function to delete a record
     * @return void
     */
    public function delete() {
        $db = PearDatabase::getInstance();
        $recordId = $this->getId();
        
        $sql = 'DELETE FROM vtiger_rss where rssid = ?';
        $db->pquery($sql,array($recordId));
    }
    
    /**
     * Function to make a record default for an rss record
     * @return void
     */
    public function makeDefault() {
        $db = PearDatabase::getInstance();
        $recordId = $this->getId();
        
        $sql = 'UPDATE vtiger_rss set starred = 0';
        $db->pquery($sql,array());
        
        $sql = 'UPDATE vtiger_rss set starred = 1 where rssid = ?';
        $db->pquery($sql,array($recordId));
    }

	/**
	 * Function to get record instance by using id and moduleName
	 * @param int|string|null $recordId
	 * @param string $qualifiedModuleName
	 * @return Rss_Record_Model|false RecordModel（見つからないときは false）
	 */
	static public function getInstanceById($recordId, $qualifiedModuleName = null) {
		$db = PearDatabase::getInstance();
		$result = $db->pquery('SELECT * FROM vtiger_rss WHERE rssid = ?', array($recordId));

		if ($db->num_rows($result)) {
			/** @var array<int|string, string|null> $rowData 行があることは num_rows() で確かめている */
			$rowData = $db->query_result_rowdata($result, 0);

			$recordModel = new self();
			$recordModel->setData($rowData);
            $recordModel->setModule($qualifiedModuleName);
            /** @var string|null $rssUrl vtiger_rss.rssurl */
            $rssUrl = $recordModel->get('rssurl');
            $rss = fetch_feed_and_transform(decode_html($rssUrl));
            // 以前は $rss->items を書き換えてから $rss を渡していた（setRssObject() が使うのは items だけ）
            $rssItems = $recordModel->setSenderInfo($rss->items);
            $recordModel->setRssValues($rss);
            $recordModel->setRssObject((object) array('items' => $rssItems));

			return $recordModel;
		}
        
		return false;
	} 
    
    /**
     * Function to set the sender address to the record
     * @param list<array<string, mixed>> $rssItems
     * @return list<array<string, mixed>> $items
     */
    public function setSenderInfo($rssItems) {
        $items = array();
        foreach($rssItems as $item) {
            $item['sender'] = $this->getName();
            $items[] = $item;
        }
        
        return $items;
    }
    
    /**
	 * Function to get clean record instance by using moduleName
	 * @param string $qualifiedModuleName
	 * @return Rss_Record_Model
	 */
	static public function getCleanInstance($qualifiedModuleName) {
		$recordModel = new self();
		$recordModel->setModule($qualifiedModuleName);
		return $recordModel;
	}
    
    /**
     * Function to validate the rss url
     * @param string $url
     * @return bool 
     */
    public function validateRssUrl($url) {
        // 読み込めないときは Feed::load() が例外を投げる。戻り値はオブジェクトなので常に真（以前の false を返す分岐は到達しなかった）
        $rss = fetch_feed_and_transform($url);
        $this->setRssValues($rss);
        return true;
    }
    
    /**
     * Function to get the default rss
     * @return void
     */
    public function getDefaultRss() {
        $db = PearDatabase::getInstance();
        
        $result = $db->pquery('SELECT rssid FROM vtiger_rss where starred = 1', array());
        $recordId = $db->query_result($result,'0','rssid');
        if($recordId) {
            $this->setId($recordId);
        } else {
            $result = $db->pquery('SELECT rssid FROM vtiger_rss', array());
            $recordId = $db->query_result($result,'0','rssid');
            $this->setId($recordId);
        }
    }
    
    /**
     * Function to get html contents from feed
     * @param string $url
     * @return string html contents of url
     */
    public function getHtmlFromUrl($url) {
        $html = file_get_html($url);
        return $html->innertext;
    }
}
