<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch11-4.php</title>
</head>
<?php
function error_handle($link) { // 自訂函式: 顯示錯誤代碼與訊息後結束程式
   echo "錯誤代碼: ".mysqli_errno($link)."<br/>"; // mysqli_errno() 傳回最近一次錯誤的代碼
   echo "錯誤訊息: ".mysqli_error($link)."<br/>"; // mysqli_error() 傳回最近一次錯誤的文字說明
   exit(); // 結束程式
}
?>
<body>
<?php
// 取得URL參數
if (isset($_GET["db"])) $dbname=$_GET["db"]; // 網址有 ?db= 參數就用它當資料庫名稱
else                    $dbname = "myschool"; // 否則預設使用 myschool
if ( isset($_GET["sql"]) ) $sql = $_GET["sql"]; // 網址有 ?sql= 參數就用它當 SQL 指令
else           $sql = "SELECT * FROM students"; // 否則預設查詢 students 資料表
// 建立MySQL的資料庫連接
mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
$link = mysqli_connect("localhost","root","A12345678"); // 連接 MySQL 伺服器
if ( mysqli_errno($link) != 0) {  // 是否有錯誤
   error_handle($link);   // 呼叫自訂函式顯示錯誤並結束
} else { // 沒有錯誤
   echo "開啟MySQL資料庫連接成功!<br/>"; // 顯示連接成功
   if ( !mysqli_select_db($link, $dbname) ) // 切換到指定的資料庫, 失敗時傳回 false
      error_handle($link); // 切換失敗就顯示錯誤
   else  echo "選擇資料庫: $dbname 成功!<br/>"; // 否則顯示切換成功
   $result = mysqli_query($link, $sql); // 執行 SQL 指令
   if ( mysqli_errno($link) != 0 ) error_handle($link); // 錯誤代碼不是 0 就顯示錯誤, 否則往下
   else  echo "SQL指令: $sql 查詢成功!<br/>"; // 顯示查詢成功
   mysqli_free_result($result); // 釋放結果集佔用的記憶體
   mysqli_close($link);  // 關閉資料庫連接
}
?>
</body>
</html>