<?php
// 程式範例：getSuggest.php
header("Content-Type: text/json");  // 設定回應的內容是JSON
header("Expires: Mon, 5 Jul 2021 05:00:00 GMT");  // 設定過期日期, 避免瀏覽器快取
// 建立資料庫連接
mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
$link=mysqli_connect("localhost","root","A12345678","mysuggests");  // 連接MySQL的mysuggests資料庫
$arr = array();  // 建立空陣列存放查詢結果
// 檢查是否有輸入查詢字串
if ( isset($_GET["search"]) && $_GET["search"] != '' ) {
   // 處理特殊字元
   $search = addslashes($_GET["search"]);  // addslashes()在引號前加上反斜線
   // 建立SQL指令字串
   $sql = "SELECT distinct(title) " .   // 只取不重複的title欄位
          "FROM suggest WHERE title LIKE('" .   // 找出title開頭符合的資料
          $search . "%') ORDER BY title";  // 接上輸入的文字與%萬用字元, 並排序
   // 執行SQL查詢
   $result = mysqli_query($link, $sql);  // 送出SQL查詢
   // 取得記錄資料
   while ( $row = mysqli_fetch_row($result) ) {  // 每次取出一筆記錄成為索引陣列
      // 取得欄位值
      array_push($arr, $row[0]);  // 將第1個欄位值加入陣列
   }
}
echo json_encode($arr,JSON_UNESCAPED_UNICODE);//json編碼
mysqli_close($link);  // 關閉資料庫連接
?>



