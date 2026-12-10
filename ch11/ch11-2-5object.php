<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch11-2-5object.php</title>
</head>
<body>
<?php
require_once("myschool_open_object.inc"); // 引入共用檔: 建立 mysqli 物件並設定 $sql 查詢字串
// 執行SQL查詢
$result = $mysqli->query($sql); // 執行查詢, 結果集存入 $result
echo "NUM類型: <br>"; // 顯示目前示範的類型
echo "<table border=1>"; // 輸出表格開頭標籤
while ( $rows = $result->fetch_array(MYSQLI_NUM) ) { // MYSQLI_NUM: 取出的記錄以數字 0,1,2... 當索引
   echo "<tr><td>$rows[0]</td>"; // 第 0 欄: 學號
   echo "<td>$rows[1]</td>"; // 第 1 欄: 姓名
   echo "<td>$rows[2]</td>"; // 第 2 欄: 住址
   echo "<td>$rows[3]</td></tr>"; // 第 3 欄: 生日
}
echo "</table>"; // 輸出表格結束標籤
$result->close(); // 釋放結果集佔用的記憶體
// 再次執行SQL查詢
$result = $mysqli->query($sql); // 重新執行同一個查詢, 取得新的結果集
echo "ASSOC類型: <br>"; // 顯示目前示範的類型
echo "<table border=1>"; // 輸出表格開頭標籤
while ($rows = $result->fetch_array(MYSQLI_ASSOC)) { // MYSQLI_ASSOC: 取出的記錄以欄位名稱當索引
   echo "<tr><td>".$rows["sno"]."</td>"; // 欄位 sno: 學號
   echo "<td>".$rows["name"]."</td>"; // 欄位 name: 姓名
   echo "<td>".$rows["address"]."</td>"; // 欄位 address: 住址
   echo "<td>".$rows["birthday"]."</td></tr>"; // 欄位 birthday: 生日
}
echo "</table>"; // 輸出表格結束標籤
$result->close(); // 釋放結果集佔用的記憶體
require_once("myschool_close_object.inc"); // 引入共用檔: 關閉資料庫連接
?>
</body>
</html>
