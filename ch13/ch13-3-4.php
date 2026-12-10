<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-3-4.php</title>
<?php include_once "ch13-3-4.inc"; ?>
</head>
<body>
<?php  
if (class_exists("Vehicle")) { // 建立物件
   $vehicle = new Vehicle();   // 建立Vehicle物件
   echo "建立\$vehicle物件<br>";  // 顯示訊息(\$可以顯示$符號)
}
if (class_exists("Car")) {  // 檢查Car類別是否存在
   $car = new Car(1234567);  // 建立Car物件
   echo "建立\$car物件<br>";  // 顯示已建立的訊息
}
// 顯示物件所屬的類別
echo "\$vehicle物件是類別: ".get_class($vehicle)."<br>";  // get_class()取得物件的類別名稱
echo "\$car物件是類別: ".get_class($car). "<br>";  // 顯示$car物件的類別名稱
echo "\$car物件的父類別: ".get_parent_class($car)."<br>";  // get_parent_class()取得父類別名稱
echo "\$car物件的成員變數: <br>";  // 顯示成員變數
$array = get_object_vars($car);  // get_object_vars()取得物件的成員變數陣列
var_dump($array);  // 顯示陣列內容
// 顯示成員方法
echo "<br>\$car物件的成員方法: <br>";  // 顯示標題文字
$array = get_class_methods(get_class($car));  // get_class_methods()取得類別的所有成員方法
foreach ($array as $method)  // 走訪每一個方法名稱
   echo "$method() ";  // 顯示方法名稱
echo "<br>";  // 換行
// 檢查物件方法是否存在
if (method_exists($car, "printCar"))  // method_exists()檢查是否有printCar()方法
   echo "\$car物件的printCar()成員方法存在<br>";  // 方法存在才顯示此訊息
if (is_subclass_of($car, "Vehicle"))  // is_subclass_of()檢查是否為Vehicle的子類別
   echo "\$car物件是Vehicle的子類別<br>";  // 是子類別才顯示此訊息
?>
</body>
</html>