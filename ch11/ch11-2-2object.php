<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch11-2-2object.php</title>
</head>
<body>
<?php
// 建立mysqli物件 
mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
$mysqli = new mysqli("localhost","root","A12345678","myschool") // 建立 mysqli 物件, 連接 myschool 資料庫
        or die("無法開啟MySQL資料庫連接!<br/>"); // 若連接失敗, die() 顯示訊息並停止程式
// 指定SQL查詢字串
$sql = "SELECT * FROM students"; // SQL 指令: 查詢 students 資料表的所有欄位
// 送出查詢的SQL指令
if ( $result = $mysqli->query($sql) ) {  // 執行查詢, 成功時把結果集存入 $result
   echo "資料表: students<br>"; // 顯示資料表名稱
   // 取得欄位數
   $total_fields = $result->field_count; // field_count 屬性: 結果集的欄位數
   echo "欄位數: $total_fields 個<br/>"; // 顯示欄位數
   // 取得記錄數
   $total_records = $result->num_rows; // num_rows 屬性: 結果集的記錄筆數
   echo "記錄數: $total_records 筆<br/>";  // 顯示記錄數
   echo "<table border=1>"; // 輸出表格開頭標籤
   echo "<tr><td>欄位名稱</td><td>資料表</td>"; // 輸出表頭第一列的前兩欄
   echo "<td>最大長度</td><td>資料類型</td></tr>"; // 輸出表頭第一列的後兩欄
   // 顯示欄位資訊
   while ( $meta = $result->fetch_field() ) { // fetch_field() 每次取出一個欄位的資訊物件, 取完就結束迴圈
      echo "<tr><td>" . $meta->name . "</td>"; // 顯示欄位名稱 name
      echo "<td>" . $meta->table . "</td>"; // 顯示欄位所屬資料表 table
      echo "<td>" . $meta->max_length . "</td>";    // 顯示欄位內容的最大長度 max_length
      echo "<td>" . $meta->type . "</td></tr>";    // 顯示欄位資料類型代碼 type
   }
   echo "</table>"; // 輸出表格結束標籤
   $result->close(); // 釋放佔用記憶體 
} 
$mysqli->close();  // 關閉資料庫連接
?>
</body>
</html>
