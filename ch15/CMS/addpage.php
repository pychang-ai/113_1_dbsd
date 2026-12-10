<?php               
    require_once ("Includes/session.php");  // 載入 Session 與登入、管理員檢查函數
    require_once ("Includes/simplecms-config.php"); // 載入資料庫設定檔(主機、帳號、密碼、資料庫名稱)
    require_once ("Includes/connectDB.php");  // 建立資料庫連線, 取得 $databaseConnection 物件
    include("Includes/header.php"); // 載入網頁標頭與上方選單
    confirm_is_admin();  // 確認目前使用者是管理員, 不是就導向其他頁面

    if (isset($_POST['submit']))  // 判斷使用者是否按下「新增」按鈕送出表單
    {
        $menulabel = $_POST['menulabel'];  // 取得表單輸入的選單標題
        $content = $_POST['content'];  // 取得表單輸入的頁面內容
        $query = "INSERT INTO pages (menulabel, content) VALUES (?, ?)";  // INSERT 新增指令, 兩個 ? 是稍後填入的參數

        $statement = $databaseConnection->prepare($query);  // 預先編譯(prepare) SQL 指令, 可防止 SQL 注入
        $statement->bind_param('ss', $menulabel, $content);  // 綁定參數: ss 表示兩個都是字串
        $statement->execute();  // 執行 SQL 指令
        $statement->store_result();  // 儲存執行結果, 之後才能讀取影響筆數

        if ($statement->error)  // 檢查執行時是否發生錯誤
        {
            die('Database query failed: ' . $statement->error);  // 顯示錯誤訊息並停止程式
        }

        $creationWasSuccessful = $statement->affected_rows == 1 ? true : false;  // 影響 1 筆記錄代表新增成功
        if ($creationWasSuccessful)  // 如果新增成功
        {
            header ("Location: index.php");  // 導向首頁
        }
        else  // 否則(新增失敗)
        {
            echo '錯誤: 新增新頁面失敗...';  // 顯示錯誤訊息
        }
    }
?>
<div id="main">
    <h2>新增頁面</h2>
        <form action="addpage.php" method="post">
            <fieldset>
            <legend>新增頁面</legend>
            <ol>
                <li>
                    <label for="menulabel">選單標題:</label> 
                    <input type="text" name="menulabel" value="" id="menulabel" />
                </li>
                <li>
                    <label for="content">頁面內容:</label>
                    <textarea name="content" id="content"></textarea>
                </li>
            </ol>
            <input type="submit" name="submit" value="新增" />
            <p>
                <a href="index.php">取消</a>
            </p>
        </fieldset>
    </form>
</div>
</div> <!-- End of outer-wrapper which opens in header.php -->
<?php include ("Includes/footer.php"); ?>

