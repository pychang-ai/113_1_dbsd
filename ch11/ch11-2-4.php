<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch11-2-4.php</title>
</head>
<body>
<?php
require_once("myschool_open.inc"); // 引入共用檔: 連接資料庫並設定 $sql 查詢字串
// 執行SQL查詢
$result = mysqli_query($link, $sql); // 執行查詢, 結果集存入 $result
echo "將記錄指標移動到第3筆記錄<br/>"; // 顯示說明文字
mysqli_data_seek($result, 2); // mysqli_data_seek() 把記錄指標移到索引 2(從 0 起算, 即第3筆)
$row = mysqli_fetch_row($result); // 取出指標所在的那一筆記錄
echo "sno = ".$row[0]."，name = ".$row[1]."<hr/>"; // 顯示第 0 欄學號與第 1 欄姓名
echo "將記錄指標移動到第5筆記錄<br/>"; // 顯示說明文字
mysqli_data_seek($result , 4); // 把記錄指標移到索引 4(第5筆)
$row = mysqli_fetch_row($result); // 取出指標所在的那一筆記錄
echo "sno = ".$row[0]."，name = ".$row[1]."<br/>"; // 顯示第 0 欄學號與第 1 欄姓名
mysqli_free_result($result); // 釋放佔用的記憶體  
require_once("myschool_close.inc"); // 引入共用檔: 關閉資料庫連接
?>
</body>
</html>
