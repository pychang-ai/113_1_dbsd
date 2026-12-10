<?php  
    require_once ("simplecms-config.php");  // 載入資料庫設定檔(主機、帳號、密碼、資料庫名稱)
    require_once ("Functions/database.php");  // 載入建立資料表的函數

    // Create database connection
    mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
    $databaseConnection = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);  // 建立 mysqli 物件連線到 MySQL 資料庫
    if ($databaseConnection->connect_error)  // 檢查連線是否失敗
    {
        die("Database selection failed: " . $databaseConnection->connect_error);  // 顯示連線錯誤訊息並停止程式
    }

    // Create tables if needed.
    prep_DB_content();  // 第一次執行時建立資料表與預設資料
?>