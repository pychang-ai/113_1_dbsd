<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-2-3b.php</title>
</head>
<body>
<?php
class BMIClass {   // 宣告BMIClass類別
   // 建構子方法
   public function __construct(  // PHP 8建構子屬性提升: 參數直接成為成員變數
		public $w = 75,  // 成員變數w(體重), 預設75
		public $h = 175  // 成員變數h(身高), 預設175
   ) {}  // 建構子本體是空的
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