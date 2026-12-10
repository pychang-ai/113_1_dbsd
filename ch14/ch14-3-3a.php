<?php 
// JSON字串
$jsontxt = '{ "Boss": "陳會安", ' .  // JSON字串第1段: 老闆
  '"Employees": [' .  // 第2段: 員工陣列開始
  '  { "name" : "陳允傑", "tel" : "02-22222222" },'.  // 第1位員工
  '  { "name" : "江小魚", "tel" : "03-33333333" }'.  // 第2位員工
  ']}';  // 員工陣列與JSON物件結束
// 解碼成物件
$objJson = json_decode($jsontxt);  // 預設解碼成PHP物件
echo "<pre>";  // <pre>標籤保留格式
print_r($objJson);  // 顯示物件內容
echo "</pre>";  // 結束<pre>標籤
echo "老闆姓名: " . $objJson->Boss;  // 用->存取物件屬性Boss
echo "<br/>";  // 換行
echo print_r($objJson->Employees);  // 顯示員工陣列
?>