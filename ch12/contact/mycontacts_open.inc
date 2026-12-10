<!-- 程式範例：mycontacts_open.inc -->
<?php
// 建立MySQL的資料庫連接
mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
$link = mysqli_connect("localhost", "root", "A12345678")  // 連接 MySQL 伺服器, 結果存入 $link
        or die("無法開啟MySQL資料庫連接!<br/>"); // 若連接失敗, die() 顯示訊息並停止程式
mysqli_select_db($link, "mycontacts");  // 選擇mycontacts資料庫
?>