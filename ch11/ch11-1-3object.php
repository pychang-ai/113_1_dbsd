<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch11-1-3object.php</title>
</head>
<body>
<?php
// 建立mysqli物件 
mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
$mysqli = new mysqli("localhost","root","A12345678","myschool") // 建立 mysqli 物件, 連接 myschool 資料庫
        or die("無法開啟MySQL資料庫連接!<br/>"); // 若連接失敗, die() 顯示訊息並停止程式
echo "資料庫myschool開啟成功!<br/>"; // 顯示資料庫開啟成功
echo "主機資訊: ".$mysqli->host_info."<br/>"; // host_info 屬性: 主機與連線方式
echo "伺服器資訊: ".$mysqli->server_info; // server_info 屬性: 伺服器版本字串
echo "通訊協定版本: ".$mysqli->protocol_version; // protocol_version 屬性: 通訊協定版本
echo "<br/>客戶端函式庫資訊: " . // 顯示客戶端函式庫資訊(下一行接著取得)
             $mysqli->client_info . "<br/>"; // client_info 屬性: PHP 端 MySQL 函式庫資訊
echo "客戶端函式庫版本: " . $mysqli->client_version; // client_version 屬性: PHP 端函式庫版本號
$mysqli->close();  // 關閉資料庫連接
?>
</body>
</html>
