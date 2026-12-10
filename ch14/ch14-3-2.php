<?php
// 一維索引陣列
$data = array('陳會安', '江小魚', '陳允傑');  // 建立含3個姓名的索引陣列
$json_string = json_encode($data);  // json_encode()將陣列轉成JSON字串
echo $json_string;  // 顯示JSON字串
echo "<br/>";  // 換行
$grades = array(78, 55, 89, 93);  // 建立成績的索引陣列
echo json_encode($grades);  // 轉成JSON並顯示
echo "<br/>";  // 換行
// 結合陣列
$arr = array("color"=>"Yellow", "name"=> "Joe",   // 建立結合陣列, 鍵與值配對
             "shape"=>"Triangle", 100 );  // 最後一個元素沒有鍵, 會自動編號
echo json_encode($arr);   // 結合陣列會轉成JSON物件
?>
