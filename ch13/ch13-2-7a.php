<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-2-7a.php</title>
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
// 使用巢狀if條件檢查null
$city = null;  // 先將city預設為null
if ($std !== null) {  // 確認物件不是null
    $address = $std->getAddress();  // 呼叫方法取得地址物件
    if ($address !== null) {  // 確認地址物件不是null
        $city = $address->city;  // 才存取city屬性
    }
}
var_dump($city);  // 顯示city變數的型態與值
?>
</body>
</html>
