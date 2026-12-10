<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch11-1-2object.php</title>
</head>
<body>
<?php
// 建立mysqli物件 
mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
$mysqli = new mysqli("localhost", "root", "A12345678") 
        or die("無法開啟MySQL資料庫連接!<br/>");
// 指定開啟的資料庫名稱myschool
$dbname = "myschool";
// 開啟指定的資料庫
if ( !$mysqli->select_db($dbname) )
   die("無法開啟 $dbname 資料庫!<br/>");
else
   echo "資料庫: $dbname 開啟成功!<br/>";
// 指定開啟的資料庫名稱mysql
$dbname = "mysql";
// 開啟指定的資料庫
if ( !$mysqli->select_db($dbname) ) 
   die("無法開啟 $dbname 資料庫!<br/>");
else
   echo "資料庫: $dbname 開啟成功!<br/>";
$mysqli->close();  // 關閉資料庫連接
?>
</body>
</html>
