<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>login.php</title>
</head>
<body>
<?php
session_start();  // 啟用交談期
$username = "";  $password = ""; // 先把帳號與密碼變數設為空字串
// 取得表單欄位值
if ( isset($_POST["Username"]) ) // 表單有送出 Username 欄位
   $username = $_POST["Username"]; // 取出使用者名稱
if ( isset($_POST["Password"]) ) // 表單有送出 Password 欄位
   $password = $_POST["Password"]; // 取出密碼
// 檢查是否輸入使用者名稱和密碼
if ($username != "" && $password != "") { // 帳號與密碼都不是空字串才查詢資料庫
   // 建立MySQL的資料庫連接 
   mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
   $link = mysqli_connect("localhost","root", // 連接 MySQL 伺服器, 參數依序是主機、帳號
                          "A12345678","myschool") // 接著是密碼與預設資料庫 myschool
        or die("無法開啟MySQL資料庫連接!<br/>"); // 若連接失敗, die() 顯示訊息並停止程式
   // 建立SQL指令字串
   $sql = "SELECT * FROM students WHERE password='"; // SQL 指令前半段: 比對密碼
   $sql.= $password."' AND username='".$username."'"; // 用 .= 接上後半段: 比對帳號(直接串接輸入值有 SQL 注入風險)
   // 執行SQL查詢
   $result = mysqli_query($link, $sql); // 執行查詢, 結果集存入 $result
   $total_records = mysqli_num_rows($result); // 取得查到的記錄筆數
   // 是否有查詢到使用者記錄
   if ( $total_records > 0 ) { // 筆數大於 0 代表帳號密碼正確
      // 成功登入, 指定Session變數
      $_SESSION["login_session"] = true; // 設定 Session 變數, 記住已登入
      header("Location: index.php"); // 轉址到網站首頁 index.php
   } else {  // 登入失敗
      echo "<center><font color='red'>"; // 輸出紅色字體開頭標籤
      echo "使用者名稱或密碼錯誤!<br/>"; // 顯示錯誤訊息
      echo "</font>"; // 結束紅色字體
      $_SESSION["login_session"] = false; // 設定 Session 變數為未登入
   }
   mysqli_close($link);  // 關閉資料庫連接  
}
?>
<form action="login.php" method="post">
<table align="center" bgcolor="#FFCC99">
 <tr><td><font size="2">使用者名稱:</font></td>
   <td><input type="text" name="Username" 
             size="15" maxlength="10"/>
   </td></tr>
 <tr><td><font size="2">使用者密碼:</font></td>
   <td><input type="password" name="Password"
              size="15" maxlength="10"/>
   </td></tr>
 <tr><td colspan="2" align="center">
   <input type="submit" value="登入網站"/>
   </td></tr> 
</table>
</form>
</body>
</html>