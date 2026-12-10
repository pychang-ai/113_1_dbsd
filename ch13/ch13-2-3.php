<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-2-3.php</title>
</head>
<body>
<?php
class BookView {     // 宣告BookView類別
   private $id;      // 成員變數
   private $title;  // private: 只有類別內部可存取
   private $price;  // private成員變數: 書價
   private $page;    // 儲存網頁內容
   // 建構子方法
   function __construct($id, $title, $price = 650) {  // 建構子: 建立物件時自動執行, 書價預設650
      echo "指定成員變數值...<br>";  // 顯示訊息表示正在指定變數值
      $this->id = $id;  // 將參數指定給成員變數id
      $this->title = $title;  // 將參數指定給成員變數title
      $this->price = $price;  // 將參數指定給成員變數price
   }
   // 解構子方法
   function __destruct() {  // 解構子: 物件被釋放時自動執行
      $fp = fopen("ch13-2-3.html", "w"); // 建立文字檔案
      echo "建立HTML檔案ch13-2-3.html...<br/>";  // 顯示正在建立檔案的訊息
      if (fwrite($fp, $this->page))    // 寫入網頁內容
         echo "將網頁內容寫入HTML檔案成功...<br/>";  // 寫入成功時顯示的訊息
      else  // 否則(寫入失敗)
         echo "寫入HTML檔案失敗...<br/>";  // 顯示寫入失敗的訊息
      fclose($fp);   // 關閉檔案
   }
   // 成員方法
   function header() {   // HTML網頁開頭
      $this->page = "<html><head>";  // 設定網頁開頭的HTML標籤
      $this->page .= "<title>建構子與解構子</title>";  // 加入網頁標題
      $this->page .= "</head><body>";  // 結束head區塊並開始body
   }
   function content() {  // 產生網頁內容的方法
      $this->page .= "<hr>";  // 加入水平線
      $this->bookinfo();  // 呼叫私用方法加入圖書資料
      $this->page .= "<hr>";  // 再加入水平線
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
// 建立物件
$page = new BookView("P779","Java程式設計範例教本");  // 傳入書號與書名, 書價使用預設值
$page->header();         // 呼叫成員方法
$page->content();  // 呼叫方法產生圖書資料
$page->footer();  // 呼叫方法產生網頁結尾
echo $page->getPage();   // 顯示網頁內容
?>
</body>
</html>