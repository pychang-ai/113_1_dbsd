<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-5-2object.php</title>
</head>
<body>
<?php
// 是否是表單送回
if (isset($_POST["Insert"])) {  // 按下「新增」按鈕送出表單才執行
   // 建立mysqli物件
   mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
   $mysqli = new mysqli("localhost","root","A12345678")   // 建立mysqli物件連接MySQL伺服器
         or die("無法開啟MySQL資料庫連接!<br>");  // 連接失敗就顯示訊息並結束
   $mysqli->select_db("myschool");  // 選擇資料庫
   // 建立新增記錄的SQL指令字串
   $sql ="INSERT INTO students (sno, name, address, ";  // SQL指令前半段(問號是參數位置)
   $sql.="birthday) VALUES (?,?,?,?)";  // SQL指令後半段, 4個問號對應4個參數
   if ( $stmt = $mysqli->prepare($sql) ) {  // 用物件方法建立Prepared Statement
      // 連繫參數的變數
      $stmt->bind_param("ssss",$stdno,$name,$address,  // "ssss"表示4個參數都是字串
                             $birthday);  // 第4個參數: 生日
      $stdno = $_POST["Sno"];  // 取得表單欄位: 學號
      $name = $_POST["Name"];  // 取得表單欄位: 姓名
      $address = $_POST["Address"];  // 取得表單欄位: 住址
      $birthday = $_POST["Birthday"];  // 取得表單欄位: 生日
      $stmt->execute();  // 執行SQL指令
      echo "資料庫新增記錄成功, 影響記錄數: ".   // 顯示新增成功訊息
           $stmt->affected_rows . "<br/>";  // affected_rows: 受影響的記錄數
      $stmt->close();    // 關閉Prepared Statement
   }
   else  // 否則(建立失敗)
      exit("資料庫新增記錄失敗<br/>");  // 顯示失敗訊息並結束
   $mysqli->close();      // 關閉資料庫連接
}
?>
<form action="ch13-5-2object.php" method="post">
<table border="1">
<tr><td>學號:</td>
   <td><input type="text" name="Sno" size ="6"/></td>
</tr><tr><td>姓名:</td>
   <td><input type="text" name="Name" size="12"/></td>
</tr><tr><td>住址:</td>
   <td><input type="text" name="Address" size="25"/></td>
</tr><tr><td>生日:</td>
   <td><input type="text" name="Birthday" size="10"/>
	 </td></tr>
</table><hr/>
<input type="submit" name="Insert" value="新增"/>
</form>
</body>
</html>