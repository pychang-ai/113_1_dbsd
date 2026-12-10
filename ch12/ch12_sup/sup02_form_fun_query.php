<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>SQL Query Form</title>
</head>

<body>
    <h1>Execute SQL Query on myschool Database</h1>
    <form method="post" action="">
        <label for="query">SQL Query:</label><br>

        <textarea id="query" name="query" rows="4" cols="50">
SELECT * FROM students
        </textarea><br><br>
        <input type="submit" value="Execute">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") { // 表單用 POST 送出時才執行
        require_once 'sup02_db_connection.php'; // 引入定義 getDatabaseConnection() 的檔案(只引入一次)
        $query = $_POST['query']; // 取出表單輸入的 SQL 指令

        // 使用函數獲取資料庫連接
        $conn = getDatabaseConnection(); // 呼叫函式取得連線物件

        // 執行查詢
        if ($result = $conn->query($query)) { // 執行查詢, 成功時結果集存入 $result
            echo "<h2>Query Results:</h2>"; // 顯示標題
            echo "<table border='1'>"; // 輸出表格開頭標籤
            echo "<tr>"; // 開始表頭這一列
            while ($field = $result->fetch_field()) { // 每次取出一個欄位的資訊
                echo "<th>{$field->name}</th>"; // 把欄位名稱輸出成表頭, {} 可在字串中放入物件屬性
            }
            echo "</tr>"; // 結束表頭這一列
            while ($row = $result->fetch_assoc()) { // 每次取出一筆記錄(以欄位名稱當索引)
                echo "<tr>"; // 開始一列
                foreach ($row as $data) { // 逐一取出這筆記錄的每個欄位值
                    echo "<td>{$data}</td>"; // 輸出該欄位的值
                }
                echo "</tr>"; // 結束這一列
            }
            echo "</table>"; // 輸出表格結束標籤
            $result->free(); // 釋放結果集佔用的記憶體
        } else { // 查詢失敗時
            echo "Error: " . $conn->error; // 顯示錯誤訊息
        }

        // 關閉連接
        $conn->close(); // 關閉資料庫連線
    }
    ?>
</body>

</html>