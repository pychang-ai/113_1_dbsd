<?php         
require_once ("Includes/simplecms-config.php");  // 載入資料庫設定檔(主機、帳號、密碼、資料庫名稱)
require_once  ("Includes/connectDB.php");  // 建立資料庫連線, 取得 $databaseConnection 物件
include("Includes/header.php");  // 載入網頁標頭與上方選單
confirm_is_admin();  // 確認目前使用者是管理員, 不是就導向其他頁面

if (isset($_POST['submit']))  // 判斷使用者是否按下「編輯」按鈕送出表單
{
    $pageId = $_POST['pageId'];  // 取得下拉選單選擇的頁面編號
    $query = "SELECT Id FROM pages WHERE id = ?";  // SELECT 查詢指令, 確認該頁面是否存在
    $statement = $databaseConnection->prepare($query);  // 預先編譯(prepare) SQL 指令
    $statement->bind_param('d', $pageId);  // 綁定參數: d 表示數字
    $statement->execute();  // 執行 SQL 指令
    $statement->store_result();  // 儲存執行結果, 之後才能讀取筆數

    if ($statement->error)  // 檢查執行時是否發生錯誤
    {
        die('資料庫查詢錯誤: ' . $statement->error);  // 顯示錯誤訊息並停止程式
    }

    // TODO: Check for == 1 instead of > 0 when page names become unique.
    $pageExists = $statement->num_rows == 1;  // 查到 1 筆代表頁面存在
    if ($pageExists)  // 如果頁面存在
    {
        header ("Location: editpage.php?id=$pageId");  // 轉到編輯頁面, 網址帶上頁面編號
    }
    else  // 否則(找不到頁面)
    {
        echo "無法找到編輯的頁面...";  // 顯示錯誤訊息
    }
}
?>
<div id="main">
    <h2>編輯頁面</h2>
    <form action="selectpagetoedit.php" method="post">
        <fieldset>
            <legend>編輯頁面</legend>
            <ol>
                <li>
                    <label for="pageId">標題:</label>
                    <select id="pageId" name="pageId">
                        <option value="0">--選擇頁面--</option>
                        <?php
                        $statement = $databaseConnection->prepare("SELECT id, menulabel FROM pages");  // 預先編譯查詢所有頁面編號與標題的 SQL 指令
                        $statement->execute();  // 執行 SQL 指令

                        if($statement->error)  // 檢查執行時是否發生錯誤
                        {
                            die("資料庫查詢錯誤: " . $statement->error);  // 顯示錯誤訊息並停止程式
                        }

                        $statement->bind_result($id, $menulabel);  // 將查詢結果的兩個欄位綁定到 $id 與 $menulabel 變數
                        while($statement->fetch())  // 逐筆取出記錄, 沒有記錄時結束迴圈
                        {
                            echo "<option value=\"$id\">$menulabel</option>\n";  // 輸出一個下拉選單選項(值是頁面編號, 文字是標題)
                        }
                        ?>
                    </select>
                </li>
            </ol>
            <input type="submit" name="submit" value="編輯" />
        </fieldset>
    </form>
    <br/>
    <a href="index.php">取消</a>
</div>
</div> <!-- End of outer-wrapper which opens in header.php -->
<?php include ("Includes/footer.php"); ?>