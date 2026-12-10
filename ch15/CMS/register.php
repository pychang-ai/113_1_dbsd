<?php       
    require_once ("Includes/simplecms-config.php"); // 載入資料庫設定檔(主機、帳號、密碼、資料庫名稱)
    require_once  ("Includes/connectDB.php");  // 建立資料庫連線, 取得 $databaseConnection 物件
    include("Includes/header.php"); // 載入網頁標頭與上方選單

    if (isset($_POST['submit'])){  // 判斷使用者是否按下「註冊」按鈕送出表單
        $username = $_POST['username'];  // 取得表單輸入的使用者名稱
        $password = $_POST['password'];  // 取得表單輸入的密碼
        $query = "INSERT INTO users (username, password) VALUES (?, SHA(?))";  // INSERT 新增使用者, SHA() 將密碼雜湊加密後再儲存

        $statement = $databaseConnection->prepare($query);  // 預先編譯(prepare) SQL 指令
        $statement->bind_param('ss', $username, $password);  // 綁定參數: ss 表示兩個都是字串
        $statement->execute();  // 執行 SQL 指令
        $statement->store_result();  // 儲存執行結果, 之後才能讀取影響筆數

        $creationWasSuccessful = $statement->affected_rows == 1 ? true : false;  // 影響 1 筆記錄代表註冊成功
        if ($creationWasSuccessful)  // 如果註冊成功
        {
            $userId = $statement->insert_id;  // 取得新使用者的自動編號

            $addToUserRoleQuery = "INSERT INTO users_in_roles (user_id, role_id) VALUES (?, ?)";  // 將使用者加入角色的 SQL
            $addUserToUserRoleStatement = $databaseConnection->prepare($addToUserRoleQuery);  // 預先編譯(prepare) SQL 指令

            // TODO: Extract magic number for the 'user' role ID.
            $userRoleId = 2;  // 一般使用者(user)角色的編號為 2
            $addUserToUserRoleStatement->bind_param('dd', $userId, $userRoleId);  // 綁定參數: dd 表示兩個都是數字
            $addUserToUserRoleStatement->execute();  // 執行 SQL 指令
            $addUserToUserRoleStatement->close();  // 關閉 statement 釋放資源

            $_SESSION['userid'] = $userId;  // 註冊後直接登入: 記錄使用者編號
            $_SESSION['username'] = $username;  // 記錄使用者名稱
            header ("Location: index.php");  // 導向首頁
        }
        else  // 否則(註冊失敗)
        {
            echo "錯誤: 註冊失敗...";  // 顯示錯誤訊息
        }
    }
?>
<div id="main">
    <h2>註冊帳戶</h2>
        <form action="register.php" method="post">
            <fieldset>
                <legend>註冊帳戶</legend>
                <ol>
                    <li>
                        <label for="username">使用者名稱:</label> 
                        <input type="text" name="username" value="" id="username" />
                    </li>
                    <li>
                        <label for="password">使用者密碼:</label>
                        <input type="password" name="password" value="" id="password" />
                    </li>
                </ol>
                <input type="submit" name="submit" value="註冊" />
                <p>
                    <a href="index.php">取消</a>
                </p>
            </fieldset>
        </form>
     </div>
</div> <!-- End of outer-wrapper which opens in header.php -->
<?php
    include ("Includes/footer.php");  // 載入網頁註腳, 並關閉資料庫連線
?>