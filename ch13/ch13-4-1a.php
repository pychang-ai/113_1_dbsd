<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-4-1a.php</title>
</head>
<body>
<?php
// 例外處理程式敘述
try {  // try區塊: 放可能產生例外的程式碼
   throw new Exception("產生例外物件!");  // 直接丟出一個例外物件
} catch ( Exception ) {  // 處理例外物件
   echo "執行例外處理....<br/>";  // 顯示正在處理例外
   exit();  // 結束程式執行
}
?>
</body>
</html>