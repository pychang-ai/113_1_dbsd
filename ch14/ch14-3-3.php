<?php
$data = array('陳會安', '江小魚', '陳允傑');   // 建立索引陣列
$json_string = json_encode($data);  // 轉成JSON字串
$arrJson = json_decode($json_string);  // json_decode()將JSON字串解碼
echo "<pre>";  // <pre>標籤保留格式
print_r($arrJson);  // 顯示解碼後的陣列內容
echo "</pre>";  // 結束<pre>標籤
?>
