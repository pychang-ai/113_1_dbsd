<!DOCTYPE html>
<html>

<head>
   <meta charset="utf-8" />
   <title>ch11-1-1.php</title>
</head>

<body>
   <?php
   // 建立MySQL的資料庫連接 
   mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
   $link = @mysqli_connect( // 呼叫 mysqli_connect() 建立連接, 前面的 @ 會隱藏錯誤警告, 結果存入 $link
      'localhost',  // MySQL主機名稱 
      'root',       // 使用者名稱 
      'A12345678',  // 密碼 
      'myschool' // 第4個參數: 連接後預設使用的資料庫 myschool
   );  // 預設使用的資料庫名稱 
   if (!$link) { // 若 $link 是 false, 代表連接失敗
      echo "MySQL資料庫連接錯誤!<br/>"; // 顯示連接錯誤訊息
      exit(); // 立即結束程式
   } else { // 否則代表連接成功
      echo "MySQL資料庫myschool連接成功!<br/>"; // 顯示連接成功訊息
   }
   mysqli_close($link);  // 關閉資料庫連接
   ?>
</body>

</html>