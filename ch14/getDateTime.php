<?php
header("Content-Type: text/xml"); // XML文件
// 取得欄位值
$name = (isset($_POST["name"]) ) ? $_POST["name"] : $_GET["name"];  // 有POST就取POST的姓名, 否則取GET的
$type = (isset($_POST["type"]) ) ? $_POST["type"] : $_GET["type"];  // 有POST就取POST的類型, 否則取GET的
// 輸出XML宣告
echo "<?xml version=\"1.0\" ?>";
if ($type == "date")  // 類型是date
   $dt = date("m/j/Y");  // 取得日期(月/日/年)
else  // 否則
   $dt = date("h:i:s A");  // 取得時間(時:分:秒 AM/PM)
echo "<result>";   // 輸出XML根元素開頭
echo "<name>" . $name . "</name>";  // 輸出name元素
echo "<date>" . $dt . "</date>";  // 輸出date元素
echo "</result>";  // 輸出XML根元素結尾
?> 
