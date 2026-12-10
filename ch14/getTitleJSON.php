<?php
class Book {  // 類別宣告 
   public $Id;  // 成員變數: 書號
   public $Title;  // 成員變數: 書名
}
$bk1 = new Book();  // 建立物件
$bk1->Id = "W101";  // 指定書號
$bk1->Title = "ASP.NET程式設計";  // 指定書名
$bk2 = new Book();  // 建立物件
$bk2->Id = "M101";  // 指定書號
$bk2->Title = "Android程式設計";  // 指定書名
$bk3 = new Book();  // 建立物件
$bk3->Id = "P101";  // 指定書號
$bk3->Title = "Visual Basic程式設計";  // 指定書名
// 建立物件陣列
$model = array($bk1, $bk2, $bk3);  // 將3個物件放入陣列
echo json_encode($model);  // 轉成JSON陣列並輸出
?>
