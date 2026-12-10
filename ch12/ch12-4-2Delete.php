<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch12-4-2Delete.php</title>
</head>
<body>
<?php
// 是否是表單送回
if (isset($_POST["Delete"])) { // 按下「刪除」按鈕送出表單時才執行
   // 開啟MySQL的資料庫連接
   mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
   $link = @mysqli_connect("localhost","root","A12345678")  // 連接 MySQL 伺服器, @ 隱藏警告
         or die("無法開啟MySQL資料庫連接!<br/>"); // 若連接失敗, die() 顯示訊息並停止程式
   mysqli_select_db($link, "myschool");  // 選擇資料庫
   // 建立刪除記錄的SQL指令字串
   $sql = "DELETE FROM students "; // SQL 指令前半段: 從 students 刪除
   $sql.= " WHERE sno = '".$_POST["Sno"]."'"; // 用 .= 接上條件: 學號等於表單輸入的 Sno
   echo "<b>SQL指令: $sql</b><br/>"; // 顯示組合好的 SQL 指令
   //送出UTF8編碼的MySQL指令
   mysqli_query($link, 'SET NAMES utf8');  // 設定與資料庫溝通使用 UTF-8 編碼, 避免中文亂碼
   if ( mysqli_query($link, $sql) ) // 執行SQL指令
      echo "資料庫刪除記錄成功, 影響記錄數: ".  // 顯示成功訊息(下一行接著取得筆數)
           mysqli_affected_rows($link) . "<br/>"; // mysqli_affected_rows() 傳回這次被刪除的記錄筆數
   else // 執行失敗時
      die("資料庫刪除記錄失敗<br/>");    // 顯示失敗訊息並停止程式
   mysqli_close($link);      // 關閉資料庫連接
}
?>
<form action="ch12-4-2Delete.php" method="post">
<table border="1">
<tr><td>學號:</td>
   <td><input type="text" name="Sno" size ="6"/></td>
</tr>
</table><hr>
<input type="submit" name="Delete" value="刪除"/>
</form>
</body>
</html>