<?php
// JSON字串 
$jsontxt = '{ "Boss": "陳會安", ' .  // JSON字串第1段: 老闆
  '"Employees": [' .  // 第2段: 員工陣列開始
  '  { "name" : "陳允傑", "tel" : "02-22222222" },'.  // 第1位員工
  '  { "name" : "江小魚", "tel" : "03-33333333" }'.  // 第2位員工
  ']}';  // 員工陣列與JSON物件結束
// 解碼成結合陣列
$arrJson = json_decode($jsontxt, TRUE);  // 第2個參數TRUE表示解碼成結合陣列
echo "<pre>";  // <pre>標籤保留格式
print_r($arrJson);  // 顯示陣列內容
echo "</pre>";  // 結束<pre>標籤
echo "老闆姓名: " . $arrJson['Boss'];  // 用鍵Boss存取陣列元素
echo "<br/>";  // 換行
echo print_r($arrJson['Employees']);  // 顯示員工陣列
?>
