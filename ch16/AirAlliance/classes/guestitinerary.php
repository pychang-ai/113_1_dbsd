<?php    
/*
繼承Guest的GuestItinerary類別
 - 儲存客戶的旅程資訊
*/

include("guest.php");  // 含括父類別 Guest 的宣告檔

class GuestItinerary extends Guest{  // 宣告 GuestItinerary 類別, 用 extends 繼承 Guest
    private $FID;  // 私有屬性: 航班編號
    private $fName;  // 私有屬性: 航班名稱
    private $SID;  // 私有屬性: 行程編號
    private $source;  // 私有屬性: 出發地點
    private $dest;  // 私有屬性: 目的地點
    private $travelDate;  // 私有屬性: 出發日期

    function __constructor($FID,$SID,$source,$dest,$travelDate){  // 自訂初始化方法(PHP 的建構函數名稱是 __construct, 此方法不會自動呼叫)
            $this->FID = $FID;  // 指定航班編號
            $this->SID = $SID;  // 指定行程編號
            $this->source = $source;  // 指定出發地點
            $this->dest = $dest;  // 指定目的地點
            $this->travelDate = $travelDate;  // 指定出發日期
        }

    function set_FID($FID){  // 方法: 設定航班編號
            $this->FID = $FID;  // 將參數值指定給物件的航班編號屬性
        }
    function set_FName($fName){  // 方法: 設定航班名稱
            $this->fName = $fName;  // 將參數值指定給物件的航班名稱屬性
        }
    function set_SID($SID){  // 方法: 設定行程編號
            $this->SID = $SID;  // 將參數值指定給物件的行程編號屬性
        }
    function set_source($source){  // 方法: 設定出發地點
            $this->source = $source;  // 將參數值指定給物件的出發地點屬性
        }
    function set_dest($dest){  // 方法: 設定目的地點
            $this->dest = $dest;  // 將參數值指定給物件的目的地點屬性
        }
    function set_travelDate($travelDate){  // 方法: 設定出發日期
            $this->travelDate = $travelDate;  // 將參數值指定給物件的出發日期屬性
        }

    function get_FID(){  // 方法: 取得航班編號
            return $this->FID;  // 傳回物件的航班編號屬性
        }
    function get_SID(){  // 方法: 取得行程編號
            return $this->SID;  // 傳回物件的行程編號屬性
        }
    function get_source(){  // 方法: 取得出發地點
            return $this->source;  // 傳回物件的出發地點屬性
        }
    function get_dest(){  // 方法: 取得目的地點
            return $this->dest;  // 傳回物件的目的地點屬性
        }
    function get_travelDate(){  // 方法: 取得出發日期
            return $this->travelDate;  // 傳回物件的出發日期屬性
        }
    function get_FName(){  // 方法: 取得航班名稱
            return $this->fName;  // 傳回物件的航班名稱屬性
        }
}
?>