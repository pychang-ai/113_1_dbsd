<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-4-2.php</title>
<?php
// ValidException類別
class ValidException extends Exception {  // 自訂例外類別, 繼承自Exception
   function getMyMessage() {  // 自訂方法: 顯示錯誤資訊
      print "檔案: ".$this->getFile()."<br/>";  // 顯示發生例外的檔案名稱
      print "行號: ".$this->getLine()."<br/>";  // 顯示發生例外的行號
      print "錯誤訊息: ".$this->getMessage()."<br/>";  // 顯示例外的錯誤訊息
   }
}
// 檢查使用者密碼, 產生例外物件
function validPassword($pass) {  // 宣告檢查密碼的函數
   if ( trim($pass) == "" )  // 空字串
      throw new ValidException("密碼是空字串!");  // 丟出自訂例外: 密碼是空字串
   if ( strlen($pass) <= 4 ) // 密碼太短
      throw new ValidException("密碼太短!");  // 丟出自訂例外: 密碼太短
   if ( is_numeric($pass) )  // 全是數字 
      throw new ValidException("密碼全是數字!");  // 丟出自訂例外: 密碼全是數字
}
?>
</head>
<body>
<?php
// 例外處理程式敘述
try {  // try區塊: 放可能產生例外的程式碼
   validPassword("a123");       // 呼叫函數
} catch ( ValidException $e ) { // 處理例外物件
   $e->getMyMessage();          // 顯示錯誤訊息
   exit();  // 結束程式執行
}
echo "例外處理的程式敘述結束....<br/>";  // 沒有例外才會執行到這一行
?>
</body>
</html>