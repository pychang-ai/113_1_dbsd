<?php   
    require_once ("Includes/session.php");  // 載入 Session 與登入、管理員檢查函數
    require_once ("Includes/simplecms-config.php"); // 載入資料庫設定檔(主機、帳號、密碼、資料庫名稱)
    require_once ("Includes/connectDB.php");  // 建立資料庫連線, 取得 $databaseConnection 物件
    include ("Includes/header.php");  // 載入網頁標頭與上方選單

    if (isset($_POST['submit']))  // 判斷使用者是否按下「登入」按鈕送出表單
    {
        $username = $_POST['username'];  // 取得表單輸入的使用者名稱
        $password = $_POST['password'];  // 取得表單輸入的密碼

        $query = "SELECT id, username FROM users WHERE username = ? AND password = SHA(?) LIMIT 1";  // 查詢帳號相同且密碼經 SHA 雜湊後也相同的使用者
        $statement = $databaseConnection->prepare($query);  // 預先編譯(prepare) SQL 指令
        $statement->bind_param('ss', $username, $password);  // 綁定參數: ss 表示兩個都是字串

        $statement->execute();  // 執行 SQL 指令
        $statement->store_result();  // 儲存執行結果, 之後才能讀取筆數

        if ($statement->num_rows == 1)  // 查到 1 筆代表帳號密碼正確
        {
            $statement->bind_result($_SESSION['userid'], $_SESSION['username']);  // 將查詢結果綁定到 Session 變數
            $statement->fetch();  // 取出記錄, 存入 Session 完成登入
            header ("Location: index.php");  // 導向首頁
        }
        else  // 否則(帳號或密碼錯誤)
        {
            echo "使用者名稱/密碼輸入不正確...";  // 顯示錯誤訊息
        }
    }
?>
<div id="main">
    <h2>登入</h2>
        <form action="logon.php" method="post">
            <fieldset>
            <legend>登入</legend>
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
            <input type="submit" name="submit" value="登入" />
            <p>
                <a href="index.php">取消</a>
            </p>
        </fieldset>
    </form>
</div>
</div> <!-- End of outer-wrapper which opens in header.php -->
<?php include ("Includes/footer.php"); ?>