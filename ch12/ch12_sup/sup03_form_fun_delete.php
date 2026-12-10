<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>SQL Query Form</title>
</head>

<body>
    <h1>從 myschool 資料庫刪除學生資料</h1>
    <form method="post" action="">
        <table border="1">
            <tr>
                <td>學號:</td>
                <td><input type="text" name="sid" size="6"/></td>
            </tr>
        </table>
        <hr>
        <input type="submit" name="Delete" value="刪除">
    </form>

    <?php
    if (isset($_POST["Delete"])) { // 按下「刪除」按鈕送出表單時才執行
        require_once 'sup02_db_connection.php'; // 引入定義 getDatabaseConnection() 的檔案(只引入一次)
        
        // 使用函數獲取資料庫連接
        $conn = getDatabaseConnection(); // 呼叫函式取得連線物件

        // 建立刪除記錄的SQL指令字串
        $sql = "DELETE FROM students WHERE sno = '".$_POST["sid"]."'"; // 組合 SQL 指令: 刪除學號等於表單輸入值的記錄
        echo "<b>SQL指令: $sql</b><br/>"; // 顯示組合好的 SQL 指令

        // 執行刪除
        if ($conn->query($sql)) { // 執行刪除, 成功時傳回 true
            echo "資料庫刪除記錄成功, 影響記錄數: " . $conn->affected_rows . "<br/>"; // affected_rows 屬性: 這次被刪除的記錄筆數
        } else { // 刪除失敗時
            echo "Error: " . $conn->error; // 顯示錯誤訊息
        }

        // 關閉連接
        $conn->close(); // 關閉資料庫連線
    }
    ?>
</body>

</html>