<!DOCTYPE html>
<html>     
<head>
<meta charset="utf-8" />
<title>contacts.php</title>
</head>
<body text="blue">
<center>
<?php
session_start();  // 啟動交談期
$records_per_page = 3;  // 每一頁顯示的記錄筆數
// 取得URL參數的頁數
if (isset($_GET["page"])) $page = $_GET["page"]; // 網址有 ?page=N 參數就取出頁數
else                       $page = 1; // 沒有參數時預設第 1 頁
require_once("mycontacts_open.inc"); // 引入共用檔: 連接 mycontacts 資料庫
// 設定SQL查詢字串
if ( isset($_SESSION["SQL"])) // Session 有存搜尋條件(由 search.php 設定)
  $sql = $_SESSION["SQL"]; // 就使用搜尋頁組好的 SQL 指令
else // 否則
  $sql = "SELECT * FROM contact ORDER BY name"; // 預設查詢全部聯絡人, 依姓名排序
// 執行SQL查詢
$result = mysqli_query($link, $sql); // 執行查詢, 結果集存入 $result
$total_fields=mysqli_num_fields($result); // 取得欄位數
$total_records=mysqli_num_rows($result);  // 取得記錄數
// 計算總頁數
$total_pages = ceil($total_records/$records_per_page); // ceil() 無條件進位算出總頁數
// 計算這一頁第1筆記錄的位置
$offset = ($page - 1)*$records_per_page; // 這一頁第 1 筆的索引 = (頁數-1) x 每頁筆數
mysqli_data_seek($result, $offset); // 移到此記錄
echo "記錄總數: $total_records 筆<br/>"; // 顯示記錄總數
echo "<table border=1><tr><td>編號</td>"; // 輸出表格開頭與表頭第一欄
echo "<td>姓名</td><td>電話</td><td>功能</td></tr>"; // 輸出表頭其他欄位
$j = 1; // 計數器: 這一頁已顯示幾筆
while ($rows = mysqli_fetch_array($result, MYSQLI_NUM) // 取出一筆記錄(數字索引)
       and $j <= $records_per_page) { // 而且這一頁還沒顯示滿, 才繼續迴圈
   echo "<tr>"; // 開始一列
   for ( $i = 0; $i<= $total_fields-1; $i++ ) // 逐一跑過每一個欄位
      echo "<td>".$rows[$i]."</td>"; // 輸出該欄位的值
   echo "<td><a href='edit.php?action=edit&id="; // 「編輯」超連結: 呼叫 edit.php 並帶 action=edit
      echo $rows[0]."'><b>編輯</b> | "; // 接上這筆的編號 id
      echo "<a href='edit.php?action=del&id="; // 「刪除」超連結: 呼叫 edit.php 並帶 action=del
      echo $rows[0]."'><b>刪除</b></td>"; // 接上這筆的編號 id
      echo "</tr>";    // 結束這一列
   echo "</tr>"; // 再輸出一次結束列標籤(原範例重複, 瀏覽器會忽略)
   $j++; // 計數器加 1
}
echo "</table><br>"; // 輸出表格結束標籤
if ( $page > 1 )  // 顯示上一頁
   echo "<a href='contacts.php?page=".($page-1). // 輸出連到上一頁的超連結
        "'>上一頁</a>| "; // 超連結文字「上一頁」
for ( $i = 1; $i <= $total_pages; $i++ ) // 從第 1 頁跑到最後一頁, 產生頁碼
   if ($i != $page) // 不是目前這一頁
     echo "<a href=\"contacts.php?page=".$i."\">". // 就輸出可點選的頁碼超連結
          $i."</a> "; // 超連結文字是頁碼
   else // 是目前這一頁
     echo $i." "; // 只顯示頁碼, 不做成超連結
if ( $page < $total_pages )  // 顯示下一頁
   echo "|<a href='contacts.php?page=".($page+1). // 輸出連到下一頁的超連結
        "'>下一頁</a> "; // 超連結文字「下一頁」
mysqli_free_result($result);  // 釋放佔用的記憶體
require_once("mycontacts_close.inc"); // 引入共用檔: 關閉資料庫連接
?>
<hr/><a href="contacts.php">首頁</a>
| <a href="add.php">新增聯絡資料</a>
| <a href="search.php">搜尋通訊錄</a></center>
</body>
</html>