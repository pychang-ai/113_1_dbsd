<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>SQL Query Form</title>
</head>

<body>
    <h1>更新 myschool 資料庫學生資料</h1>
    
    <!-- Search Form -->
    <form method="post" action="">
        <label for="search_sid">請輸入學號查詢:</label>
        <input type="text" id="search_sid" name="search_sid" size="6"/>
        <input type="submit" name="Search" value="查詢">
    </form>
    
    <?php
    if (isset($_POST["Search"])) { // 按下「查詢」按鈕送出表單時才執行
        require_once 'sup02_db_connection.php'; // 引入定義 getDatabaseConnection() 的檔案(只引入一次)
        
        // 使用函數獲取資料庫連接
        $conn = getDatabaseConnection(); // 呼叫函式取得連線物件
        
        // 建立查詢記錄的SQL指令字串
        $search_sid = $_POST["search_sid"]; // 取出要查詢的學號
        $sql = "SELECT * FROM students WHERE sno='$search_sid'"; // 組合 SQL 指令: 查詢這個學號的記錄
        
        $result = $conn->query($sql); // 執行查詢, 結果集存入 $result
        
        if ($result->num_rows > 0) { // num_rows 大於 0 代表有找到資料
            $row = $result->fetch_assoc(); // 取出這一筆記錄(以欄位名稱當索引)
            $sid = $row["sno"]; // 學號存入 $sid, 供下方更新表單顯示
            $name = $row["name"]; // 姓名
            $address = $row["address"];  // 住址
            $birthday = $row["birthday"]; // 生日
            $username = $row["username"]; // 帳號
            $password = $row["password"]; // 密碼
        } else { // 找不到資料時
            echo "查無此學號的資料。<br/>"; // 顯示查無資料
        }
        
        // 關閉連接
        $conn->close(); // 關閉資料庫連線
    }
    ?>
    
    <!-- Update Form -->
    <form method="post" action="">
        <table border="1">
            <tr>
                <td>學號:</td>
                <td><input type="text" name="sid" size="6" value="<?php echo $sid ?? ''; ?>" readonly/></td>
            </tr>
            <tr>
                <td>姓名:</td>
                <td><input type="text" name="name" size="20" value="<?php echo $name ?? ''; ?>"/></td>
            </tr>
            <tr>
                <td>地址:</td>
                <td><input type="text" name="address" size="50" value="<?php echo $address ?? ''; ?>"/></td>
            </tr>
            <tr>
                <td>生日:</td>
                <td><input type="date" name="birthday" value="<?php echo $birthday ?? ''; ?>"/></td>
            </tr>
            <tr>
                <td>用戶名:</td>
                <td><input type="text" name="username" size="12" value="<?php echo $username ?? ''; ?>"/></td>
            </tr>
            <tr>
                <td>密碼:</td>
                <td><input type="password" name="password" size="12" value="<?php echo $password ?? ''; ?>"/></td>
            </tr>
        </table>
        <hr>
        <input type="submit" name="Update" value="更新">
    </form>

    <?php
    if (isset($_POST["Update"])) { // 按下「更新」按鈕送出表單時才執行
        require_once 'sup02_db_connection.php'; // 引入定義 getDatabaseConnection() 的檔案(只引入一次)
        
        // 使用函數獲取資料庫連接
        $conn = getDatabaseConnection(); // 呼叫函式取得連線物件
        
        // 建立更新記錄的SQL指令字串
        $sql = "UPDATE students SET "; // SQL 指令開頭: 更新 students 資料表
        $sql .= "name='".$_POST["name"]."', "; // 接上新的姓名
        $sql .= "address='".$_POST["address"]."', "; // 接上新的住址
        $sql .= "birthday='".$_POST["birthday"]."', "; // 接上新的生日
        $sql .= "username='".$_POST["username"]."', "; // 接上新的帳號
        $sql .= "password='".$_POST["password"]."' "; // 接上新的密碼
        $sql .= "WHERE sno='".$_POST["sid"]."'"; // 接上條件: 只更新這個學號
        
        echo "<b>SQL指令: $sql</b><br/>"; // 顯示組合好的 SQL 指令
        
        // 執行更新
        if ($conn->query($sql)) { // 執行更新, 成功時傳回 true
            echo "資料庫更新記錄成功, 影響記錄數: {$conn->affected_rows}<br/>"; // 顯示成功訊息與被更新的記錄筆數
        } else { // 更新失敗時
            echo "Error: {$conn->error}"; // 顯示錯誤訊息
        }
        
        // 關閉連接
        $conn->close(); // 關閉資料庫連線
    }
    ?>
</body>

</html>
