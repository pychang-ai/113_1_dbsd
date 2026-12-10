<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-5-1.php</title>
</head>
<body>
<?php
// 建立MySQL的資料庫連接 
mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
$mysqli = new mysqli("localhost","root","A12345678");  // 建立mysqli物件, 連接本機MySQL伺服器
if ( mysqli_connect_errno() ) {  // 檢查連接是否發生錯誤
   echo "連接錯誤代碼: ".mysqli_connect_errno()."<br/>";  // 顯示連接錯誤代碼
   echo "連接錯誤訊息: ".mysqli_connect_error()."<br/>";  // 顯示連接錯誤訊息
   exit();  // 結束程式執行
}
$mysqli->select_db("myschool");  // 選擇myschool資料庫
$sql = "SELECT * FROM students";  // 建立查詢students資料表的SQL指令
echo "SQL查詢字串: $sql <br/>";  // 顯示SQL指令字串
// 送出查詢的SQL指令
if ( $result = $mysqli->query($sql) ) {   // 執行查詢, 成功會取得結果物件
   echo "<b>學生資料:</b><br/>";  // 顯示查詢結果
   // 取得欄位數
   $total_fields = $result->field_count;  // field_count屬性: 欄位數
   echo "欄位數: $total_fields 個<br/>";  // 顯示欄位數
   // 取得記錄數
   $total_records = $result->num_rows;  // num_rows屬性: 記錄數
   echo "記錄數: $total_records 筆<br/>";   // 顯示記錄數
   while( $row = $result->fetch_assoc() ){   // 每次取出一筆記錄成為結合陣列, 直到沒有記錄
      echo $row["sno"]."-".$row["name"]."<br/>";  // 顯示學號與姓名
   } 
   // 釋放佔用的記憶體 
   $result->close();   // 關閉結果物件
} 
$mysqli->close();  // 關閉資料庫連接
?>
</body>
</html>