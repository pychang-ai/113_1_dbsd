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
    if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['insert'])) { // 表單用 POST 送出, 而且不是按「Insert」按鈕時, 執行查詢
        $query = $_POST['query']; // 取出表單輸入的 SQL 指令

        // Database connection
        $servername = "localhost"; // 資料庫主機: 本機
        $username = "root"; // 使用者名稱: XAMPP 預設 root
        $password = ""; // 密碼: XAMPP 預設為空字串
        $dbname = "myschool"; // 要使用的資料庫名稱

        // Create connection
        mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
        $conn = new mysqli($servername, $username, $password, $dbname); // 建立 mysqli 物件連接資料庫

        // Check connection
        if ($conn->connect_error) { // connect_error 有內容代表連線失敗
            die("Connection failed: " . $conn->connect_error); // 顯示錯誤原因並停止程式
        }

        // Execute query
        if ($result = $conn->query($query)) { // 執行查詢, 成功時結果集存入 $result
            echo "<h2>Query Results:</h2>"; // 顯示標題
            echo "<table border='1'>"; // 輸出表格開頭標籤
            echo "<tr>"; // 開始表頭這一列
            while ($field = $result->fetch_field()) { // 每次取出一個欄位的資訊
                echo "<th>{$field->name}</th>"; // 把欄位名稱輸出成表頭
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

        // Close connection
        $conn->close(); // 關閉資料庫連線
    }
    ?>

    <h1>Insert New Student Record</h1>
    <form method="post" action="">
        <label for="sno">Student Number:</label><br>
        <input type="text" id="sno" name="sno"><br><br>
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name"><br><br>
        <label for="address">Address:</label><br>
        <input type="text" id="address" name="address"><br><br>
        <label for="birthday">Birthday:</label><br>
        <input type="date" id="birthday" name="birthday"><br><br>
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username"><br><br>
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password"><br><br>
        <input type="submit" value="Insert" name="insert">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['insert'])) { // 表單用 POST 送出, 而且按的是「Insert」按鈕時, 新增記錄
        $sno = $_POST['sno']; // 取出表單輸入的學號
        $name = $_POST['name']; // 取出姓名
        $address = $_POST['address']; // 取出住址
        $birthday = $_POST['birthday']; // 取出生日
        $username = $_POST['username']; // 取出帳號
        $password = $_POST['password']; // 取出密碼

        // Database connection
        $servername = "localhost"; // 資料庫主機: 本機
        $db_username = "root"; // 資料庫帳號(用不同變數名, 避免蓋掉學生的 $username)
        $db_pwd = ""; // 資料庫密碼(避免蓋掉學生的 $password)
        $dbname = "myschool"; // 要使用的資料庫名稱

        // Create connection
        mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
        $conn = new mysqli($servername, $db_username, $db_pwd, $dbname); // 建立 mysqli 物件連接資料庫

        // Check connection
        if ($conn->connect_error) { // connect_error 有內容代表連線失敗
            die("Connection failed: " . $conn->connect_error); // 顯示錯誤原因並停止程式
        }

        // Insert query
        $insert_query = "INSERT INTO students (sno, name, address, birthday, username, password) VALUES ('$sno', '$name', '$address', '$birthday', '$username', '$password')"; // 組合 INSERT 指令, 雙引號字串會自動代入變數值

        if ($conn->query($insert_query) === TRUE) { // 執行新增, 成功時傳回 TRUE
            echo "New record created successfully"; // 顯示新增成功
        } else { // 新增失敗時
            echo "Error: " . $insert_query . "<br>" . $conn->error; // 顯示 SQL 指令與錯誤訊息
        }

        // Close connection
        $conn->close(); // 關閉資料庫連線
    }
    ?>
</body>

</html>