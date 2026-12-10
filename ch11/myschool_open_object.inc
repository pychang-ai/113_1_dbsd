<!-- 程式範例：myschool_open_object.inc -->
<?php
// 建立mysqli物件
mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
$mysqli = new mysqli("localhost", "root", "A12345678") 
        or die("無法開啟MySQL資料庫連接!<br/>");
$mysqli->select_db("myschool");  // 選擇myschool資料庫
// 設定SQL查詢字串
$sql = "SELECT * FROM students";
?>