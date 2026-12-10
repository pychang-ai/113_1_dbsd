<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-4-1.php</title>
<?php
// 檢查使用者密碼, 產生例外物件
function validPassword($pass) {  // 宣告檢查密碼的函數
   if ( trim($pass) == "" )  // 空字串
      throw new Exception("密碼是空字串!");  // 丟出例外並附上錯誤訊息
   if ( strlen($pass) <= 4 ) // 密碼太短
      throw new Exception("密碼太短!");  // 丟出例外: 密碼太短
   if ( is_numeric($pass) )  // 全是數字 
      throw new Exception("密碼全是數字!");  // 丟出例外: 密碼全是數字
}
?>
</head>
<body>
<?php
// 例外處理程式敘述
try {  // try區塊: 放可能產生例外的程式碼
   validPassword("1234567");   // 呼叫函數
} catch ( Exception $e ) {  // 處理例外物件
   print "檔案: " . $e->getFile() . "<br/>";  // 取得發生例外的檔案名稱
   print "行號: " . $e->getLine() . "<br/>";  // 取得發生例外的行號
   print "錯誤訊息: " . $e->getMessage() . "<br/>";  // 取得例外的錯誤訊息
   exit();  // 結束程式執行
}
echo "例外處理的程式敘述結束....<br/>";  // 沒有例外才會執行到這一行
?>
</body>
</html>