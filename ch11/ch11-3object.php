<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch11-3object.php</title>
</head>
<body>
<?php
$records_per_page = 2;  // 每一頁顯示的記錄筆數
// 取得URL參數的頁數
if (isset($_GET["page"])) $page = $_GET["page"]; // 網址有 ?page=N 參數就取出頁數
else                       $page = 1; // 沒有參數時預設第 1 頁
require_once("myschool_open_object.inc"); // 引入共用檔: 建立 mysqli 物件並設定 $sql 查詢字串
// 執行SQL查詢
$result = $mysqli->query($sql); // 執行查詢, 結果集存入 $result
$total_fields = $result->field_count; // 取得欄位數
$total_records = $result->num_rows;   // 取得記錄數
// 計算總頁數
$total_pages = ceil($total_records/$records_per_page); // ceil() 無條件進位, 例如 5 筆每頁 2 筆 = 3 頁
// 計算這一頁第1筆記錄的位置
$offset = ($page - 1)*$records_per_page; // 例如第 2 頁從索引 (2-1)*2 = 2 開始
$result->data_seek($offset); // 移到此記錄
echo "記錄總數: $total_records 筆<br>"; // 顯示記錄總數
echo "<table border=1><tr>"; // 輸出表格開頭與第一列
while ( $meta = $result->fetch_field() ) // 每次取出一個欄位的資訊
   echo "<td>".$meta->name."</td>"; // 把欄位名稱輸出成表頭
echo "</tr>"; // 結束表頭這一列
$j = 1; // 計數器: 這一頁已顯示幾筆
while ($rows = $result->fetch_array(MYSQLI_NUM) // 取出一筆記錄(數字索引)
       and $j <= $records_per_page) { // 而且這一頁還沒顯示滿, 才繼續迴圈
   echo "<tr>"; // 開始一列
   for ( $i = 0; $i<= $total_fields-1; $i++ ) // 逐一跑過每一個欄位
      echo "<td>".$rows[$i]."</td>"; // 輸出該欄位的值
   echo "</tr>"; // 結束這一列
   $j++; // 計數器加 1
}
echo "</table><br>"; // 輸出表格結束標籤
if ( $page > 1 )  // 顯示上一頁
   echo "<a href='ch11-3object.php?page=". ($page-1) ."'>上一頁</a>| "; // 輸出連到上一頁的超連結
for ( $i = 1; $i <= $total_pages; $i++ ) // 從第 1 頁跑到最後一頁, 產生頁碼
   if ($i != $page) // 不是目前這一頁
     echo "<a href=\"ch11-3object.php?page=".$i."\">". // 就輸出可點選的頁碼超連結
          $i."</a> "; // 超連結文字是頁碼
   else // 是目前這一頁
     echo $i." "; // 只顯示頁碼, 不做成超連結
if ( $page < $total_pages )  // 顯示下一頁
   echo "|<a href='ch11-3object.php?page=". ($page+1) ."'>下一頁</a> "; // 輸出連到下一頁的超連結
$result->close();  // 釋放佔用的記憶體
require_once("myschool_close_object.inc"); // 引入共用檔: 關閉資料庫連接
?>
</body>
</html>
