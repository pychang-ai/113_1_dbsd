<?php
function getDatabaseConnection() { // 自訂函式: 建立並傳回資料庫連線, 讓其他程式共用
    $servername = "localhost"; // 資料庫主機: 本機
    $username = "root"; // 使用者名稱: XAMPP 預設 root
    $password = ""; // 密碼: XAMPP 預設為空字串
    $dbname = "myschool"; // 要使用的資料庫名稱

    // 建立連接
    mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
    $conn = new mysqli($servername, $username, $password, $dbname); // 建立 mysqli 物件連接 myschool 資料庫

    // 檢查連接
    if ($conn->connect_error) { // connect_error 有內容代表連線失敗
        die("連接失敗: " . $conn->connect_error); // 顯示錯誤原因並停止程式
    }

    return $conn; // 把連線物件傳回給呼叫者
}
?> 