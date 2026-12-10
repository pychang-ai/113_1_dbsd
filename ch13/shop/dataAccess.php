<!-- 程式範例：dataAccess.php -->
<?php
class dataAccess {  // dataAccess類別宣告
   private $link;   // 資料庫連接物件
   private $result; // 查詢結果物件
   public $affected_rows;  // 影響的記錄數
   public $num_fields;     // 欄位數
   public $num_rows;       // 記錄數
   // 建構子
   function __construct($host, $user, $pass, $db) {
      // 建立資料庫連接
      mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
      $this->link=mysqli_connect($host,$user,$pass,$db);
   }
   // 解構子
   function __destruct() {
      if (is_object($this->result)) // 釋放佔用的記憶體
         mysqli_free_result($this->result); 
      mysqli_close($this->link);  // 關閉資料庫連接
   }
   // 執行SQL查詢
   function fetchDB($sql) {
      // 送出查詢的SQL指令
      $this->result = mysqli_query($this->link, $sql);
      // 取得影響的記錄數
      $this->affected_rows = mysqli_affected_rows(  // mysqli_affected_rows()取得受影響記錄數
                             $this->link);  // 傳入資料庫連接
      if ( is_object($this->result) ) { // 是否是物件
         // 取得欄位數
         $this->num_fields=mysqli_num_fields($this->result);
         // 取得記錄數
         $this->num_rows=mysqli_num_rows($this->result);
      }
   }
   // 取得查詢結果一筆記錄到結合陣列
   function getRecord() {
      if ( $row = mysqli_fetch_array($this->result,   // 取得下一筆記錄
                                    MYSQLI_ASSOC) )  // MYSQLI_ASSOC: 以欄位名稱當作索引
         return $row;    // 傳回結合陣列
      else  // 否則(沒有記錄了)
         return false;  // 傳回false
   }   
}
?>