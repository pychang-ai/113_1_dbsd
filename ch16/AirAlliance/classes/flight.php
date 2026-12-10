<?php       
/*
Flight類別 -儲存航班資訊
*/

class Flight{  // 宣告 Flight 類別
    private $FID;  // 私有屬性: 航班編號
    private $fName;  // 私有屬性: 航班名稱
    private $source;  // 私有屬性: 出發地點
    private $dest;  // 私有屬性: 目的地點

    function set_FID($FID){  // 方法: 設定航班編號
            $this->FID = $FID;  // 將參數值指定給物件的航班編號屬性
        }
    function set_FName($fName){  // 方法: 設定航班名稱
            $this->fName = $fName;  // 將參數值指定給物件的航班名稱屬性
        }
    function set_source($source){  // 方法: 設定出發地點
            $this->source = $source;  // 將參數值指定給物件的出發地點屬性
        }
    function set_dest($dest){  // 方法: 設定目的地點
            $this->dest = $dest;  // 將參數值指定給物件的目的地點屬性
        }

    function get_FID(){  // 方法: 取得航班編號
            return $this->FID;  // 傳回物件的航班編號屬性
        }
    function get_FName(){  // 方法: 取得航班名稱
            return $this->fName;  // 傳回物件的航班名稱屬性
        }
    function get_source(){  // 方法: 取得出發地點
            return $this->source;  // 傳回物件的出發地點屬性
        } 
    function get_dest(){  // 方法: 取得目的地點
            return $this->dest;  // 傳回物件的目的地點屬性
        } 
}
?>