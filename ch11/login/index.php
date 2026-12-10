<!DOCTYPE html>
<html> 
<head>
<meta charset="utf-8" />
<title>index.php</title>
</head>
<body>
<?php
session_start();  // 啟用交談期
// 檢查Session變數是否存在, 表示是否已成功登入
if ( ($_SESSION["login_session"] ?? false) != true ) { // ?? false: 第一次進站尚無此變數時視為未登入, 避免 PHP 8 的 Undefined array key 警告
   header("Location: login.php"); // 未登入則轉址到登入頁
   exit; // 轉址後立即停止, 不再輸出歡迎訊息
}
echo "歡迎使用者進入網站!<br/>"; // 已登入才會執行到這裡, 顯示歡迎訊息
?>
</body>
</html>