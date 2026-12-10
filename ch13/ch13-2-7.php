<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-2-7.php</title>
<?php
// Student類別
class Student {  // 宣告Student類別
    public function getAddress() {}  // getAddress()方法沒有傳回值, 所以會得到null
}
?>
</head>
<body>
<?php
$std = new Student();  // 建立Student物件
$city = $std->getAddress()->city;  // 對null存取屬性city會產生警告
?>
</body>
</html>
