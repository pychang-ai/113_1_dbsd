<?php   
/*
Guest類別 - 儲存客戶資料
*/

class Guest{  // 宣告 Guest 類別
    private $GID;  // 私有屬性: 客戶編號
    private $firstName;  // 私有屬性: 客戶名
    private $lastName;  // 私有屬性: 客戶姓

    function set_GID($GID){  // 方法: 設定客戶編號
            $this->GID = $GID;  // 將參數值指定給物件的客戶編號屬性
        }
    function set_firstName($firstName){  // 方法: 設定客戶名
            $this->firstName = $firstName;  // 將參數值指定給物件的客戶名屬性
        }
    function set_lastName($lastName){  // 方法: 設定客戶姓
            $this->lastName = $lastName;  // 將參數值指定給物件的客戶姓屬性
        }

    function get_GID(){  // 方法: 取得客戶編號
            return $this->GID;  // 傳回物件的客戶編號屬性
        }
    function get_firstName(){  // 方法: 取得客戶名
            return $this->firstName;  // 傳回物件的客戶名屬性
        }
    function get_lastName(){  // 方法: 取得客戶姓
            return $this->lastName;  // 傳回物件的客戶姓屬性
        } 
}
?>