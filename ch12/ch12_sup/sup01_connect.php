<?php
// 程式範例: sup01_connect.php - 測試與 MySQL/MariaDB 的連線(本機 XAMPP 或 AWS 雲端擇一)

mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 改由下方 connect_error 判斷連線是否成功

$use_aws = false; // 連線目標開關: false = 本機 XAMPP, true = AWS 雲端資料庫

// 本機 XAMPP 的連線設定
$servername = "localhost"; // 資料庫主機: 本機
$username = "root";        // 使用者名稱: XAMPP 預設 root
$password = "";            // 密碼: XAMPP 預設為空字串
$dbname = "myschool";      // 要使用的資料庫名稱

// AWS 雲端資料庫的連線設定(上課時換成當學期 EC2 的公開 IP, 帳密不要用 root/root)
$aws_server = "13.54.4.168"; // AWS 主機 IP(原寫法 "IP:3306" 會被當成主機名稱而連線失敗, 埠號改由下一行傳入)
$aws_port = 3306;            // MySQL 預設埠號
$aws_username = "root";      // AWS 資料庫使用者名稱
$aws_password = "root";      // AWS 資料庫密碼

if ($use_aws) { // 開關為 true 時連 AWS
    $conn = new mysqli($aws_server, $aws_username, $aws_password, $dbname, $aws_port); // 建立 AWS 連線(第 5 個參數是埠號)
} else { // 否則連本機
    $conn = new mysqli($servername, $username, $password, $dbname); // 建立本機 XAMPP 連線
}

// 檢查連線是否成功
if ($conn->connect_error) { // connect_error 有內容代表連線失敗
    die("Connection failed: " . $conn->connect_error); // 顯示錯誤原因並停止程式
}
echo "Connected successfully"; // 連線成功的訊息
$conn->close(); // 關閉資料庫連線
