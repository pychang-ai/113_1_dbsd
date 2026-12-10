<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-2-2.php</title>
</head>
<body>
<?php
class BookView {  // 宣告BookView類別
   var $id;       // 成員變數
   public $title;  // public: 類別外也可以存取
   public $price;  // public成員變數: 書價
   protected $page;  // 儲存網頁內容
   // 成員方法
   function header() {   // HTML網頁開頭
      $this->page = "<html><head><title>";  // 設定網頁開頭的HTML標籤
      $this->page .= "成員變數與方法的存取</title>";  // 接上網頁標題文字
      $this->page .= "</head><body>";  // 結束head區塊並開始body
   }
   public function content() {  // public成員方法: 產生網頁內容
      $this->page .= "<hr/>";  // 加入水平線
      $this->bookinfo();  // 呼叫私用方法加入圖書資料
      $this->page .= "<hr/>";  // 再加入水平線
   }
   private function bookInfo() { // 圖書資料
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
$page->id = "P795";     // 存取成員變數
$page->title = "C/C++語言程式設計";  // 指定書名
$page->price = 520;  // 指定書價
$page->header();         // 呼叫成員方法
$page->content();  // 呼叫方法產生圖書資料
$page->footer();  // 呼叫方法產生網頁結尾
echo $page->getPage();   // 顯示網頁內容
?>
</body>
</html>