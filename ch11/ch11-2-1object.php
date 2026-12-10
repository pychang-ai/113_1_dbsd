<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch11-2-1object.php</title>
</head>
<body>
<?php
// 建立mysqli物件
mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
$mysqli = new mysqli("localhost","root","A12345678","myschool") // 建立 mysqli 物件, 連接 myschool 資料庫
        or die("無法開啟MySQL資料庫連接!<br/>"); // 若連接失敗, die() 顯示訊息並停止程式
echo "資料庫myschool開啟成功!<br/>"; // 顯示資料庫開啟成功
// 指定SQL查詢字串
$sql = "SELECT * FROM students"; // SQL 指令: 查詢 students 資料表的所有欄位
echo "SQL查詢字串: $sql <br/>"; // 把要執行的 SQL 指令顯示在網頁上
// 送出查詢的SQL指令
if ( $result = $mysqli->query($sql) ) {  // 用物件的 query() 方法執行查詢, 成功時把結果集存入 $result
   echo "<b>學生資料:</b><br/>";  // 顯示查詢結果
   while( $row = $result->fetch_assoc() ){  // fetch_assoc() 每次取出一筆記錄(以欄位名稱當索引), 沒有記錄時結束迴圈
      echo $row["sno"]."-".$row["name"]."<br/>"; // 顯示這筆記錄的學號 sno 和姓名 name
   }    
   $result->close(); // 釋放佔用記憶體 
} 
$mysqli->close();  // 關閉資料庫連接
?>
</body>
</html>
