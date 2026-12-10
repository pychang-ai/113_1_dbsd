<?php
/*        
AAConf類別 - 資料庫連接設定, 
儲存連接MySQL資料庫的設定
*/

class AAConf{  // 宣告 AAConf 類別, 集中保存資料庫連線設定
    private $databaseURL = "localhost";    // 主機
    private $databaseUName = "root";       // 使用者
    private $databasePWord = "A12345678";  // 密碼
    private $databaseName = "AirAlliance"; // 資料庫名稱

    function get_databaseURL(){  // 方法: 取得主機位址
            return $this->databaseURL;  // 傳回物件的主機位址屬性
        }
    function get_databaseUName(){  // 方法: 取得使用者帳號
            return $this->databaseUName;  // 傳回物件的使用者帳號屬性
        }
    function get_databasePWord(){  // 方法: 取得密碼
            return $this->databasePWord;  // 傳回物件的密碼屬性
        } 
    function get_databaseName(){  // 方法: 取得資料庫名稱
            return $this->databaseName;  // 傳回物件的資料庫名稱屬性
        } 
}
?>