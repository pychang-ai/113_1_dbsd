<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-2-4.php</title>
</head>
<body>
<?php 
class Author {       // 宣告Author類別
   public $name;     // 成員變數
   // 建構子方法
   function __construct($name) { $this->name=$name; }     // 建構子: 指定作者姓名
}
class BookView {     // 宣告BookView類別
   private $id;      // 成員變數
   private $title;  // 成員變數: 書名
   private $author;  // 物件的成員變數
   private $price;  // 成員變數: 書價
   private $page;    // 儲存網頁內容
   // 建構子方法
   function __construct($id,$title,$author,$price=650) {  // 建構子: 接收書號、書名、作者與書價
      $this->id = $id;  // 指定書號
      $this->title = $title;  // 指定書名
      $this->author = new Author($author); // 建立物件
      $this->price = $price;  // 指定書價
   }   
   // 成員方法
   function header() {   // HTML網頁開頭
      $this->page = "<html><head><title>";  // 設定網頁開頭的HTML標籤
      $this->page .= "使用物件的成員變數</title>";  // 接上網頁標題文字
      $this->page .= "</head><body>";  // 結束head區塊並開始body
   }
   function content() {  // 產生網頁內容的方法
      $this->page .= "<hr/>";  // 加入水平線
      $this->bookinfo();  // 呼叫私用方法加入圖書資料
      $this->page .= "<hr/>";  // 再加入水平線
   }
   private function bookInfo() { // 圖書資料
      $this->page .="書號: ".$this->id."<br/>";  // 加入書號資料
      $this->page .="書名: ".$this->title."<br/>";  // 加入書名資料
      $this->page .="作者: ".$this->author->name."<br/>";  // 透過Author物件取得作者姓名
      $this->page .="書價: ".$this->price."<br/>";  // 加入書價資料
   }   
   function footer() {   // HTML網頁結尾
      $this->page .= "</body></html>";  // 加入網頁結尾的HTML標籤
   }
   function getPage() {  // 取得網頁內容的方法
      return $this->page; // 傳回網頁內容
   }
}
// 建立物件
$page = new BookView("P789","Python程式設計範例教本",  // 建立BookView物件並傳入書號、書名
                     "陳會安", 580);  // 接續傳入作者與書價
$page->header();         // 呼叫成員方法
$page->content();  // 呼叫方法產生圖書資料
$page->footer();  // 呼叫方法產生網頁結尾
echo $page->getPage();   // 顯示網頁內容
?>
</body>
</html>