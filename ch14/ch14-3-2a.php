<?php 
// PHP物件
class User {  // 類別宣告
   public $name;  // 成員變數: 姓名
   public $age;  // 成員變數: 年齡
   public $birthday;  // 成員變數: 生日
}
$user = new User();  // 建立物件
$user->name = "joe";  // 指定姓名
$user->age = 22;  // 指定年齡
echo json_encode($user);  // 物件轉成JSON字串並顯示
echo "<br/>";  // 換行
$user->birthday = new DateTime();  // 生日指定為目前日期時間的物件
echo json_encode($user);  // 再次轉成JSON並顯示
?>
