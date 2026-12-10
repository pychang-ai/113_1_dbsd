<?php
class DataAccess {  // 宣告資料存取類別
    private $conn = "";  // 資料庫連接物件
    private $host = "localhost";  // MySQL主機
    private $user = "root";  // 使用者帳號
    private $password = "A12345678";  // 使用者密碼
    private $database = "shop";  // 資料庫名稱

    function __construct() {  // 建構子
        $conn = $this->connectDB();  // 建立資料庫連接
        if(!empty($conn)) {  // 連接成功
            $this->conn = $conn;              // 儲存連接物件
        }
    }

    function connectDB() {  // 連接資料庫的方法
        mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
        $conn = mysqli_connect($this->host,$this->user,  // 連接MySQL資料庫
                               $this->password,$this->database);  // 傳入密碼與資料庫名稱
        return $conn;  // 傳回連接物件
    }

    function executeQuery($query) {  // 執行新增、刪除、更新的方法
        $conn = $this->connectDB();      // 建立資料庫連接
        $result = mysqli_query($conn, $query);  // 執行SQL指令
        if (!$result) {  // 執行失敗
            //check for duplicate entry
            if($conn->errno == 1062) {  // 錯誤代碼1062表示主鍵重複
                return false;  // 傳回false
            } else {  // 否則(其他錯誤)
                trigger_error (mysqli_error($conn),E_USER_NOTICE);  // 產生錯誤通知訊息
                
            }
        }        
        $affectedRows = mysqli_affected_rows($conn);  // 取得受影響的記錄數
        return $affectedRows;  // 傳回受影響的記錄數
        
    }
    function executeSelectQuery($query) {  // 執行查詢的方法
        $result = mysqli_query($this->conn,$query);  // 執行SELECT查詢
        while($row=mysqli_fetch_assoc($result)) {  // 每次取出一筆記錄成為結合陣列
            $resultset[] = $row;  // 加入結果陣列
        }
        if(!empty($resultset))  // 有查詢結果
            return $resultset;  // 傳回結果陣列
    }
}
?>
