<!DOCTYPE html>
<html>    
<head>
<meta charset="utf-8" />
<title>edit.php</title>
</head>
<body text="blue">
<?php
$id = $_GET["id"];  // 取得URL參數的編號
$action = $_GET["action"];  // 取得操作種類
require_once("mycontacts_open.inc"); // 引入共用檔: 連接 mycontacts 資料庫
// 執行操作
switch ($action) { // 依 $action 的值選擇要執行哪一種操作
   case "update": // 更新操作    
      $name = $_POST["Name"]; // 取得欄位資料
      $tel = $_POST["Tel"]; // 取出表單輸入的電話
      $sql = "UPDATE contact SET name='".$name. // 組合更新的 SQL 指令: 設定新姓名
             "', tel='".$tel."' WHERE id=".$id; // 接上新電話與條件(只更新這個 id)
      mysqli_query($link, $sql);  // 執行SQL指令
      header("Location: contacts.php"); // 轉址
      break; // 跳出 switch
   case "del":    // 刪除操作
      $sql = "DELETE FROM contact WHERE id=".$id; // 組合刪除的 SQL 指令: 刪除這個 id
      mysqli_query($link, $sql);  // 執行SQL指令
      header("Location: contacts.php"); // 轉址
      break; // 跳出 switch
   case "edit":   // 編輯操作
      $sql = "SELECT * FROM contact WHERE id=".$id; // 組合查詢的 SQL 指令: 取出這個 id 的資料
      $result = mysqli_query($link, $sql); // 執行SQL指令
      $row = mysqli_fetch_assoc($result); // 取回記錄
      $name = $row['name']; // 取得欄位name
      $tel = $row['tel'];   // 取得欄位tel
// 顯示編輯表單
?>
<center>
<form action="edit.php?action=update&id=<?php echo $id ?>"
      method="post">
<table border="1">
<tr><td><font size="2">姓名: </font></td>
   <td><input type="text" name="Name" size="20" 
   maxlength="10" value="<?php echo $name ?>"/></td></tr>
<tr><td><font size="2">電話 : </font></td>
   <td><input type="text" name="Tel" size="20"
   maxlength="20" value="<?php echo $tel ?>"/></td></tr>
<tr><td colspan="2" align="center">
    <input type="submit" value="更新連絡資料"/></td></tr>
</table>
</form>
<hr/><a href="contacts.php">首頁</a>
| <a href="add.php">新增聯絡資料</a>
| <a href="search.php">搜尋通訊錄</a></center>
<?php   
       break; // 跳出 switch
} 
require_once("mycontacts_close.inc"); // 引入共用檔: 關閉資料庫連接
?>
</body>
</html>

