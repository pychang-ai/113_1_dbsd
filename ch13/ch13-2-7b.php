<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-2-7b.php</title>
<?php
// Student類別
class Student {  // 宣告Student類別
    public function getAddress() {}
}
?>
</head>
<body>
<?php
$std = new Student();  // 建立Student物件
// PHP 8的 Nullsafe 運算子
$city = $std?->getAddress()?->city;  // 任一環節是null就直接傳回null, 不會產生錯誤
var_dump($city);  // 顯示city變數的型態與值
?>
</body>
</html>
