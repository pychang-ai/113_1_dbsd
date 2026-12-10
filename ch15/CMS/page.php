<?php   
    require_once ("Includes/simplecms-config.php"); // 載入資料庫設定檔(主機、帳號、密碼、資料庫名稱)
    require_once  ("Includes/connectDB.php");  // 建立資料庫連線, 取得 $databaseConnection 物件
    include("Includes/header.php"); // 載入網頁標頭與上方選單
?>

<div id="main">
    <?php
        $pageid = $_GET['pageid'];  // 取得網址上的 pageid 參數
        $query = 'SELECT menulabel, content FROM pages WHERE id = ? LIMIT 1';  // SELECT 查詢指令, 取得指定頁面的標題與內容
        $statement = $databaseConnection->prepare($query);  // 預先編譯(prepare) SQL 指令
        $statement->bind_param('s', $pageid);  // 綁定參數: s 表示字串
        $statement->execute();  // 執行 SQL 指令
        $statement->store_result();  // 儲存執行結果, 之後才能讀取筆數
        if ($statement->error)  // 檢查執行時是否發生錯誤
        {
            die('資料庫查詢錯誤: ' . $statement->error);  // 顯示錯誤訊息並停止程式
        }

        if ($statement->num_rows == 1)  // 查到 1 筆代表頁面存在
        {
            $statement->bind_result($menulabel, $content);  // 將查詢結果的兩個欄位綁定到變數
            $statement->fetch();  // 取出記錄, 值會放進 $menulabel 與 $content
            echo "<h2>$menulabel</h2> $content";  // 輸出頁面標題與內容
        }
        else  // 否則(找不到頁面)
        {
            echo '頁面沒有找到...';  // 顯示找不到頁面的訊息
        }
    ?>
</div>
</div> <!-- End of outer-wrapper which opens in header.php -->
<?php 
    include ("Includes/footer.php");  // 載入網頁註腳, 並關閉資料庫連線
 ?>