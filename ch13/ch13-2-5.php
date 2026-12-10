<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-2-5.php</title>
<body>
<?php
class Student {  // 宣告Student類別
   const MAX_STUDENTS = 50;            // 類別常數
   public static $teacherNo = "1002";// 類別變數
   private static $count = 0;  // 私用類別變數: 記錄學生人數
   private $name;                      // 成員變數
   private $score;    // 成員變數: 成績
   // 建構子方法
   function __construct($name, $score) {  // 建構子: 傳入姓名與成績
      $this->name = $name;  // 指定學生姓名
      $this->score = $score;        // 指定學生成績
      self::$count++;              // 學生人數加一
   }
   // 類別方法
   static function numOfStudents() {return self::$count;}  // 類別方法: 傳回目前學生人數
   // 成員方法
   function printStudent() {  // 顯示學生資料的方法
      echo "學生姓名 : " .$this->name. "<br/>";  // 顯示學生姓名
      echo "學生成績 : " .$this->score. "<br/>";  // 顯示學生成績
   }
}
?>
</head>
<body>
<?php
$std1 = new Student("陳會安", 68.5);  // 建立物件
$std2 = new Student("江小魚", 77.6);  // 建立第二個學生物件
echo "最大學生數: ".Student::MAX_STUDENTS."<br/>";  // 用「類別名稱::常數」取得類別常數
echo "指導老師編號: ".Student::$teacherNo."<br/><hr/>";  // 用「類別名稱::$變數」取得類別變數
$std1->printStudent();  // 呼叫成員方法
$std2->printStudent();  // 顯示第二位學生資料
echo "<hr>目前學生數: ".Student::numOfStudents()."<br/>";  // 呼叫類別方法取得目前學生數
?>
</body>
</html>