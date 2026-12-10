<!-- 程式範例：ch13-3-4.inc -->
<?php 
class Vehicle {   // 父類別Vehicle類別
   public $no;    // 車號
   function setNumber($no) { $this->no=$no; }  // 設定車號的方法
   protected function showVehicle() {  // 顯示車輛資料
      echo "車號: " . $this->no . "<br/>";  // 顯示車號
   }
}
// Car類別宣告, 繼承自Vehicle類別 
class Car extends Vehicle {  // extends表示繼承Vehicle類別
   public $doors;    // 幾門
   // 建構子方法
   function __construct($no, $doors = 4) {  // 建構子: 傳入車號與門數(預設4門)
      parent::setNumber($no);  // 呼叫父類別的成員方法
      $this->doors = $doors;  // 指定門數
   }
   function showCar() { // 顯示轎車資料      
      parent::showVehicle();   // 呼叫父類別的成員函數
      echo "幾門: " . $this->doors . "<hr/>";  // 顯示門數
   }
}
?>
