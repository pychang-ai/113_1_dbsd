<?php
// JSON字串 
$jsontxt = '{ "Boss": "陳會安" ' .  // JSON字串第1段(故意少了逗號)
  '"Employees": [' .  // 第2段: 員工陣列開始
  '  { "name" : "陳允傑", "tel" : "02-22222222" },'.  // 第1位員工
  '  { "name" : "江小魚", "tel" : "03-33333333" }'.  // 第2位員工
  ']}';  // 員工陣列與JSON物件結束
// 解碼成物件
$objJson = json_decode($jsontxt);  // 解碼JSON字串
switch(json_last_error()) {  // json_last_error()取得最後的錯誤代碼
    case JSON_ERROR_NONE:  // 沒有錯誤
       echo "JSON剖析成功...";  // 顯示剖析成功
       break;  // 跳出switch
    case JSON_ERROR_SYNTAX:  // 語法錯誤
       echo "錯誤! JSON剖析語法錯誤...";  // 顯示語法錯誤
       break;  // 跳出switch
    case JSON_ERROR_DEPTH:  // 超過最大深度
       echo "錯誤! JSON字串超過最大允許的遞迴深度...";  // 顯示深度錯誤
       break;  // 跳出switch
    case JSON_ERROR_CTRL_CHAR:  // 控制字元錯誤
       echo "錯誤! 控制字元錯誤...";  // 顯示控制字元錯誤
       break;  // 跳出switch
}
?>