<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-2-1.php</title>
</head>
<body>
<?php
class BookView { // 宣告BookView類別
   var $id;      // 成員變數
   var $title;  // 成員變數: 書名
   var $price;  // 成員變數: 書價
   var $page;    // 儲存網頁內容
   // 成員方法
   function header() {   // HTML網頁開頭
      $this->page = "<html><head><title>";  // 設定網頁開頭的HTML標籤
      $this->page .= "宣告類別與建立物件</title>";  // 接上網頁標題文字
      $this->page .= "</head><body>";  // 結束head區塊並開始body
   }
   function content() { // 圖書資料
      $this->page .= "書號: " . $this->id . "<br/>";  // 加入書號資料
      $this->page .= "書名: " . $this->title . "<br/>";  // 加入書名資料
      $this->page .= "書價: " . $this->price . "<br/>";  // 加入書價資料
   }   
   function footer() {   // HTML網頁結尾
      $this->page .= "</body></html>";  // 加入網頁結尾的HTML標籤
   }
   function getPage() {  // 取得網頁內容的方法
      return $this->page; // 傳回網頁內容
   }
}
$page = new BookView();  // 建立物件
$page->id = "P797";      // 存取成員變數
$page->title = "ASP.NET網頁設計範例教本";  // 指定書名
$page->price = 650;  // 指定書價
$page->header();         // 呼叫成員方法
$page->content();  // 呼叫方法產生圖書資料
$page->footer();  // 呼叫方法產生網頁結尾
echo $page->getPage();   // 顯示網頁內容
?>
</body>
</html>