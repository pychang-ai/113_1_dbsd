<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch11-1-3.php</title>
</head>
<body>
<?php
// 建立MySQL的資料庫連接
mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
$link = mysqli_connect("localhost","root", // 連接 MySQL 伺服器, 參數依序是主機、帳號
                       "A12345678","myschool") // 接著是密碼與預設資料庫 myschool
        or die("無法開啟MySQL資料庫連接!<br/>"); // 若連接失敗, die() 顯示訊息並停止程式
echo "資料庫myschool開啟成功!<br/>"; // 顯示資料庫開啟成功
echo "主機資訊: ".mysqli_get_host_info($link)."<br/>"; // mysqli_get_host_info() 取得主機與連線方式
echo "伺服器資訊: ".mysqli_get_server_info($link); // mysqli_get_server_info() 取得伺服器版本字串
echo "<br/>伺服器版本: " .  // 顯示伺服器版本(下一行接著取得)
             mysqli_get_server_version($link) . "<br/>"; // mysqli_get_server_version() 取得整數格式的版本號
echo "通訊協定版本: ".mysqli_get_proto_info($link); // mysqli_get_proto_info() 取得通訊協定版本
echo "<br/>客戶端函式庫資訊: " . // 顯示客戶端函式庫資訊(下一行接著取得)
             mysqli_get_client_info() . "<br/>"; // mysqli_get_client_info() 取得 PHP 端 MySQL 函式庫資訊
echo "客戶端函式庫版本: " . mysqli_get_client_version(); // mysqli_get_client_version() 取得 PHP 端函式庫版本號
mysqli_close($link);  // 關閉資料庫連接
?>
</body>
</html>