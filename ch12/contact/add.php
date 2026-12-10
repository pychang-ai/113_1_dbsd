<!DOCTYPE html>
<html>    
<head>
<meta charset="utf-8" />
<title>add.php</title>
</head>
<body text="blue">
<center>
<?php
// 取得欄位資料
if (isset($_POST["Name"]) && isset($_POST["Tel"]) ) { // 姓名與電話兩個欄位都有送出才處理
   $name = $_POST["Name"]; // 取出表單輸入的姓名
   $tel = $_POST["Tel"]; // 取出表單輸入的電話
   // 檢查是否有輸入欄位資料
   if ($name != "" && $tel != "") { // 兩個欄位都不是空字串才新增
      require_once("mycontacts_open.inc"); // 引入共用檔: 連接 mycontacts 資料庫
      // 建立SQL字串
      $sql = "INSERT INTO contact (name, tel) values('"; // SQL 指令前半段: 新增到 contact 資料表
      $sql.= $name."', '".$tel."')";         // 接上姓名與電話的值, 結束括號
      if ( mysqli_query($link, $sql) ) { // 執行SQL指令
         echo "<font color=red>新增聯絡資料成功!"; // 顯示紅色的成功訊息
         echo "</font><br/>"; // 結束紅色字體並換行
      }
      require_once("mycontacts_close.inc"); // 引入共用檔: 關閉資料庫連接
   }
}
?>
<form action="add.php" method="post">
<table border="1" width="300">
<tr><td><font size="2">姓名: </font></td>
   <td><input type="text" name="Name" 
              size="20" maxlength="10"/></td></tr>
<tr><td><font size="2">電話: </font></td>
   <td><input type="text" name="Tel" 
              size="20" maxlength="20"/></td></tr>
<tr><td colspan="2" align="center">
   <input type="submit" value="新增聯絡資料"/></td></tr>
</table>
</form>
<hr/><a href="contacts.php">首頁</a>
| <a href="add.php">新增聯絡資料</a>
| <a href="search.php">搜尋通訊錄</a></center>
</body>
</html>