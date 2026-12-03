<?php

class iCal { 

    /** @var string */
    var $folders;
    
    function __construct() {
        $this->folders = 'cache/import/';
    }
    /**
     * @return void
     */
    function iCal() {
        self::__construct();
    }
    
    /**
     * @param string $filename
     * @param string $root_directory
     * @return list<array<string, array<string, string>|string>>
     */
    function iCalReader($filename,$root_directory='') {
        $iCaltoArray = $this->iCalDecoder($filename,$root_directory);
        return $iCaltoArray;
    }
    
    /**
     * @param string $file
     * @param string $root_directory
     * @return list<array<string, array<string, string>|string>>
     */
    function iCalDecoder($file,$root_directory) {
        $ical = (string) file_get_contents($root_directory.$this->folders.$file);
        preg_match_all('/BEGIN:VEVENT.*?END:VEVENT/si', $ical, $eventresult, PREG_PATTERN_ORDER);
        preg_match_all('/BEGIN:VTODO.*?END:VTODO/si', $ical, $todoresult, PREG_PATTERN_ORDER);
        // 呼び出し元は php7_count() で件数を数えるので、0 件のとき null でなく空配列を返しても同じ
        $icalarray = array();
        for ($i = 0; $i < php7_count($eventresult[0]); $i++) {
            $tmpbyline = explode("\r\n", $eventresult[0][$i]);
            $begin = false;
            $key=NULL;
            // 1 行目は必ず BEGIN:VEVENT / BEGIN:VTODO なので、TYPE が入る
            /** @var array<string, array<string, string>|string> $majorarray */
            $majorarray = array();
            foreach ($tmpbyline as $item) {
                $tmpholderarray = explode(":",$item,2);
                
                if (php7_count($tmpholderarray) >1) { 
                    if($tmpholderarray[0]=='BEGIN'){
                 		if($begin==false){
                 			$begin = true;
                 			$majorarray['TYPE']=$tmpholderarray[1];
                 		} else {
                 			$majorarray[$tmpholderarray[1]]=array();
                 			$key = $tmpholderarray[1];
                 		}
                    } else if($tmpholderarray[0]=='END'){
                    	if(!empty($key)){
                    		$key = NULL;
                    	}
                    } else {
                    	// $majorarray[$key] が文字列だと、元のコードは代入でエラーになっていた
                    	if(!empty($key) && is_array($majorarray[$key])){
                    		$majorarray[$key][$tmpholderarray[0]] = $tmpholderarray[1];
                    	} else {
                    		$majorarray[$tmpholderarray[0]] = $tmpholderarray[1];
                    	}
                    }
                }
                
            }
            $icalarray[] = $majorarray;
            unset($majorarray);
        }
        
        for ($i = 0; $i < php7_count($todoresult[0]); $i++) {
            $tmpbyline = explode("\r\n", $todoresult[0][$i]);
            $begin = false;
            $key=NULL;
            // 1 行目は必ず BEGIN:VEVENT / BEGIN:VTODO なので、TYPE が入る
            /** @var array<string, array<string, string>|string> $majorarray */
            $majorarray = array();
            foreach ($tmpbyline as $item) {
                $tmpholderarray = explode(":",$item);
                
                if (php7_count($tmpholderarray) >1) { 
                    if($tmpholderarray[0]=='BEGIN'){
                 		if($begin==false){
                 			$begin = true;
                 			$majorarray['TYPE']=$tmpholderarray[1];
                 		} else {
                 			$majorarray[$tmpholderarray[1]]=array();
                 			$key = $tmpholderarray[1];
                 		}
                    } else if($tmpholderarray[0]=='END'){
                    	if(!empty($key)){
                    		$key = NULL;
                    	}
                    } else {
                    	// $majorarray[$key] が文字列だと、元のコードは代入でエラーになっていた
                    	if(!empty($key) && is_array($majorarray[$key])){
                    		$majorarray[$key][$tmpholderarray[0]] = $tmpholderarray[1];
                    	} else {
                    		$majorarray[$tmpholderarray[0]] = $tmpholderarray[1];
                    	}
                    }
                }
                
            }
            $icalarray[] = $majorarray;
            unset($majorarray);
        }
        return $icalarray;
    }
}

?>
