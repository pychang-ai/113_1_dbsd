<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch11-2-3object.php</title>
</head>
<body>
<?php
require_once("myschool_open_object.inc"); // 引入共用檔: 建立 mysqli 物件並設定 $sql 查詢字串
// 執行SQL查詢
$result = $mysqli->query($sql); // 執行查詢, 結果集存入 $result
// 一筆一筆的以表格顯示記錄
echo "<table border=1><tr>"; // 輸出表格開頭與第一列
// 顯示欄位名稱
while ( $meta = $result->fetch_field() ) // 每次取出一個欄位的資訊, 取完就結束迴圈
   echo "<td>".$meta->name."</td>"; // 把欄位名稱輸出成一格
echo "</tr>"; // 取得欄位數
$total_fields = $result->field_count; // field_count 屬性取得欄位數, 供下方迴圈使用
// 顯示每一筆記錄
while ($row = $result->fetch_row()) { // fetch_row() 每次取出一筆記錄(以數字 0,1,2... 當索引)
   echo "<tr>"; // 顯示每一筆記錄的欄位值
   for ($i=0; $i <= $total_fields-1; $i++) // 從第 0 欄跑到最後一欄
      echo "<td>" . $row[$i] . "</td>"; // 輸出第 $i 欄的值
   echo "</tr>"; // 結束這一列
}
echo "</table>"; // 輸出表格結束標籤
$result->close();    // 釋放佔用的記憶體  
require_once("myschool_close_object.inc"); // 引入共用檔: 關閉資料庫連接
?>
</body>
</html>
