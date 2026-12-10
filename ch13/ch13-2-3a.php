<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-2-3a.php</title>
</head>
<body>
<?php
class BMIClass {   // 宣告BMIClass類別
   public $w;      // 成員變數
   public $h;  // 成員變數: 身高(公分)
   // 建構子方法
   function __construct($w = 75, $h = 175) {  // 建構子: 體重預設75, 身高預設175
      $this->w = $w;   // 初始成員變數
      $this->h = $h;  // 初始身高
   }
   // 成員方法
   function cal() {   // 計算BMI值
      return $this->w/($this->h/100.0)**2;  // BMI = 體重 / 身高(公尺)的平方
   }
}
// 建立物件
$bmi = new BMIClass();  // 使用預設值建立BMI物件
echo $bmi->cal();  // 呼叫cal()方法並顯示BMI值
?>
</body>
</html>