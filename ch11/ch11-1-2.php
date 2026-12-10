<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch11-1-2.php</title>
</head>
<body>
<?php
// 建立MySQL的資料庫連接 
mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
$link = mysqli_connect("localhost", "root", "A12345678")  // 連接 MySQL 伺服器(只給主機、帳號、密碼, 尚未指定資料庫)
        or die("無法開啟MySQL資料庫連接!<br/>"); // 若連接失敗, die() 顯示訊息並停止程式
// 指定開啟的資料庫名稱myschool
$dbname = "myschool"; // 把資料庫名稱 myschool 存入變數 $dbname
// 開啟指定的資料庫
if ( !mysqli_select_db($link, $dbname) ) // 用 mysqli_select_db() 切換資料庫, 失敗時傳回 false
   die("無法開啟 $dbname 資料庫!<br/>"); // 切換失敗就顯示訊息並停止程式
else // 否則代表切換成功
   echo "資料庫: $dbname 開啟成功!<br/>"; // 顯示資料庫開啟成功
// 指定開啟的資料庫名稱mysql
$dbname = "mysql"; // 改成要開啟系統資料庫 mysql
// 開啟指定的資料庫
if ( !mysqli_select_db($link, $dbname) )  // 再次切換資料庫, 失敗時傳回 false
   die("無法開啟 $dbname 資料庫!<br/>"); // 切換失敗就顯示訊息並停止程式
else // 否則代表切換成功
   echo "資料庫: $dbname 開啟成功!<br/>"; // 顯示資料庫開啟成功
mysqli_close($link);  // 關閉資料庫連接
?>
</body>
</html>