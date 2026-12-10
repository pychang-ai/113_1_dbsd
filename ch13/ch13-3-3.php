<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-3-3.php</title>
<?php
class Vehicle {  // 父類別Vehicle類別
   private $no;  // 車號
   // 建構子方法
   function __construct($no) { $this->no = $no; }  // 建構子: 指定車號
   protected function showVehicle() { // 顯示車輛資料
      echo "車號: " . $this->no . "<br/>";  // 顯示車號
   }    
}
// Car類別宣告, 繼承自Vehicle類別 
class Car extends Vehicle {  // extends表示繼承Vehicle類別
   private $doors;     // 幾門
   // 建構子方法
   function __construct($no, $doors = 4) {  // 子類別的建構子: 車號與門數
      parent::__construct($no);  // 呼叫父類別的建構子
      $this->doors = $doors;  // 指定門數
   }
   // 覆寫父類別的成員方法
   function showVehicle() {   // 顯示轎車資料
      parent::showVehicle(); // 呼叫父類別的成員函數
      echo "幾門: " . $this->doors . "<hr/>";  // 顯示門數
   }    
}
?>
</head>
<body>
<?php
$joe = new Car(1234567);  // 建立物件
$jane = new Car(5678924, 5);   // 建立第二個Car物件, 5門
$joe->showVehicle();      // 呼叫物件的成員方法
$jane->showVehicle();  // 顯示第二部車的資料
?>
</body>
</html>