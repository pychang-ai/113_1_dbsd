<?php    
/*
Schedule類別 - 儲存行程資訊
*/

class Schedule{  // 宣告 Schedule 類別
    private $SID;  // 私有屬性: 行程編號
    private $SDate;  // 私有屬性: 行程日期
    private $flights;  // 私有屬性: 航班資料
    
    function set_SID($SID){  // 方法: 設定行程編號
            $this->SID = $SID;  // 將參數值指定給物件的行程編號屬性
        }
    function set_SDate($SDate){  // 方法: 設定行程日期
            $this->SDate = $SDate;  // 將參數值指定給物件的行程日期屬性
        }
    function set_flights($flights){  // 方法: 設定航班資料
            $this->flights = $flights;  // 將參數值指定給物件的航班資料屬性
        }
   

    function get_SID(){  // 方法: 取得行程編號
            return $this->SID;  // 傳回物件的行程編號屬性
        }
    function get_SDate(){  // 方法: 取得行程日期
            return $this->SDate;  // 傳回物件的行程日期屬性
        }
    function get_flights(){  // 方法: 取得航班資料
            return $this->flights;  // 傳回航班屬性(原寫成 fligths 拼錯, 呼叫時會出現 Undefined property 警告, 已更正)
        }     
}
?>