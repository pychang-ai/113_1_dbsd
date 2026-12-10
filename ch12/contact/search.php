<!DOCTYPE html>
<html>    
<head>
<meta charset="utf-8" />
<title>search.php</title>
</head>
<body text="blue">
<center>
<?php
session_start();  // 啟用交談期
if (isset($_POST["Search"])) { // 按下「搜尋」按鈕送出表單時才執行
   // 建立SQL字串
   $sql = "SELECT * FROM contact "; // SQL 指令開頭: 查詢 contact 資料表
   // 檢查是否輸入姓名
   if (chop($_POST["Name"]) != "" ) // chop() 去除尾端空白後, 姓名欄不是空的
      $name = "name LIKE '%".$_POST["Name"]."%' "; // 組合姓名條件: LIKE '%關鍵字%' 代表包含關鍵字
   else // 姓名欄是空的
      $name = ""; // 不加姓名條件
   // 檢查是否輸入電話號碼
   if (chop($_POST["Tel"]) != "" ) // 去除尾端空白後, 電話欄不是空的
      $tel = "tel LIKE '%".$_POST["Tel"]."%' "; // 組合電話條件: 包含輸入的號碼
   else // 電話欄是空的
      $tel = ""; // 不加電話條件
   // if條件組合SQL字串
   if ( chop($name) != "" && chop($tel) != "" ) // 姓名與電話都有輸入
      $sql.= "WHERE ".$name." AND ".$tel; // 兩個條件用 AND 同時成立
   elseif ( chop($name) != "" )  // 只有姓名
          $sql .= "WHERE ".$name; // 只加上姓名條件
   elseif ( chop($tel) != "" )  // 只有電話號碼
          $sql .= "WHERE ".$tel; // 只加上電話條件
   $sql.= " ORDER BY name";  // 最後加上排序
   $_SESSION["SQL"] = $sql; // 把組好的 SQL 指令存入 Session, 讓 contacts.php 使用
   header("Location: contacts.php");  // 轉址
}
?>
<form action="search.php" method="post">
<table border="1">
<tr><td>搜尋姓名: </td>
  <td><input type="text" name="Name" 
             size="10" maxlength="20"/></td></tr>
<tr><td>搜尋電話: </td>
  <td><input type="text" name="Tel"
             size="20" maxlength="20"/></td></tr>
<tr><td colspan="2" align="center">
  <input type="submit" name="Search" value="搜尋"/></td>
</tr>
</table>
</form>
<hr/><a href="contacts.php">首頁</a>
| <a href="add.php">新增聯絡資料</a>
| <a href="search.php">搜尋通訊錄</a></center>
</body>
</html>