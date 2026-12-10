<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch11-1-1object.php</title>
</head>
<body>
<?php
// 建立mysqli物件 
mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
$mysqli = new mysqli(  // 用 new 建立 mysqli 物件來連接資料庫, 物件存入 $mysqli
            'localhost',  // MySQL主機名稱 
            'root',       // 使用者名稱 
            'A12345678',  // 密碼 
            'myschool');  // 預設使用的資料庫名稱 
if ( $mysqli->errno ) { // errno 屬性不是 0 代表有錯誤發生
   echo "MySQL資料庫連接錯誤!<br/>"; // 顯示連接錯誤訊息
   exit(); // 立即結束程式
}
else { // 否則代表連接成功
   echo "MySQL資料庫myschool連接成功!<br/>"; // 顯示連接成功訊息
}
$mysqli->close();  // 關閉資料庫連接
?>
</body>
</html>
