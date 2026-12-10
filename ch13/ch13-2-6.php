<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch13-2-6.php</title>
<?php
// 使用匿名類別建立物件
$cal = new class(10) {  // new class建立沒有名稱的類別, 並傳入10給建構子
    private $opd1;  // 成員變數: 第一個運算元
    // 建構子
    function __construct($opd1){  // 建構子: 接收第一個運算元
        $this->opd1 = $opd1;  // 指定給成員變數
    }
    // 成員方法
    function multiply($opd2){  // 乘法方法: 接收第二個運算元
        return $this->opd1 * $opd2;  // 傳回兩數相乘的結果
    }
};  // 匿名類別宣告結束(要加分號)
?>
</head>
<body>
<?php
$result = $cal->multiply(15);  // 呼叫multiply()方法計算10*15
echo "10 * 15 = " . $result;  // 顯示計算結果
?>
</body>
</html>
