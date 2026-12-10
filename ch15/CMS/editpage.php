<?php     
require_once ("Includes/session.php");  // 載入 Session 與登入、管理員檢查函數
require_once ("Includes/simplecms-config.php");  // 載入資料庫設定檔(主機、帳號、密碼、資料庫名稱)
require_once ("Includes/connectDB.php");  // 建立資料庫連線, 取得 $databaseConnection 物件
include("Includes/header.php");  // 載入網頁標頭與上方選單
confirm_is_admin();  // 確認目前使用者是管理員, 不是就導向其他頁面

$pageId = null;  // 頁面編號預設為 null(空值)
$menulabel = null;  // 選單標題預設為 null
$content = null;  // 頁面內容預設為 null
if(isset($_GET['id']))  // 網址有 id 參數: 從選擇頁面轉來, 要讀出原本內容
{
    $pageId = $_GET['id'];  // 取得網址上的頁面編號
    $query = "SELECT menulabel, content FROM pages WHERE id = ?";  // SELECT 查詢指令, 取得該頁面的標題與內容
    $statement = $databaseConnection->prepare($query);  // 預先編譯(prepare) SQL 指令
    $statement->bind_param('d', $pageId);  // 綁定參數: d 表示數字
    $statement->execute();  // 執行 SQL 指令
    $statement->store_result();  // 儲存執行結果, 之後才能讀取筆數

    if ($statement->error)  // 檢查執行時是否發生錯誤
    {
        die('資料庫查詢錯誤: ' . $statement->error);  // 顯示錯誤訊息並停止程式
    }

    $pageExists = $statement->num_rows == 1;  // 查到 1 筆代表頁面存在
    if ($pageExists)  // 如果頁面存在
    {
        $statement->bind_result($menulabel, $content);  // 將查詢結果的兩個欄位綁定到變數
        $statement->fetch();  // 取出記錄, 值會放進 $menulabel 與 $content
    }
    else  // 否則(頁面不存在)
    {
        header("Location: index.php");  // 導回首頁
    }
}
else if (isset($_POST['submit']))  // 否則如果是按下「更新」按鈕送出表單
{
    $pageId = $_POST['pageId'];  // 取得隱藏欄位的頁面編號
    $menulabel = $_POST['menulabel'];  // 取得表單輸入的選單標題
    $content = $_POST['content'];  // 取得表單輸入的頁面內容
    $query = "UPDATE pages SET menulabel = ?, content = ? WHERE Id = ?";  // UPDATE 更新指令, 三個 ? 依序是標題、內容、編號

    $statement = $databaseConnection->prepare($query);  // 預先編譯(prepare) SQL 指令
    $statement->bind_param('ssd', $menulabel, $content, $pageId);  // 綁定參數: ssd 表示字串、字串、數字
    $statement->execute();  // 執行 SQL 指令
    $statement->store_result();  // 儲存執行結果, 之後才能讀取影響筆數

    if ($statement->error)  // 檢查執行時是否發生錯誤
    {
        die('資料庫查詢錯誤: ' . $statement->error);  // 顯示錯誤訊息並停止程式
    }

    $creationWasSuccessful = $statement->affected_rows == 1 ? true : false;  // 影響 1 筆記錄代表更新成功
    if ($creationWasSuccessful)  // 如果更新成功
    {
        header ("Location: index.php");  // 導向首頁
    }
    else  // 否則(更新失敗)
    {
        echo '錯誤: 編輯頁面錯誤...';  // 顯示錯誤訊息
    }
}
else  // 其他情況(沒有 id 也沒有送出表單)
{
    header ("Location: index.php");  // 導回首頁
}
?>
<div id="main">

    <h1>編輯頁面</h1>
    <form action="editpage.php" method="post">
            <fieldset>
                <legend>編輯頁面</legend>
                <ol>
                    <li>
			<input type="hidden" id="pageId" name="pageId" value="<?php echo $pageId; ?>" />
                        <label for="menulabel">選單標題:</label> 
                        <input type="text" name="menulabel" value="<?php echo $menulabel; ?>" id="menulabel" />
                    </li>
                    <li>
                        <label for="content">頁面內容:</label>
                        <textarea name="content" id="content"><?php echo $content; ?></textarea>
                    </li>
                </ol>
                <input type="submit" name="submit" value="更新" />
                <p>
                    <a href="index.php">取消</a>
                </p>
        </fieldset>
    </form>
</div>
</div> <!-- End of outer-wrapper which opens in header.php -->
<?php include ("Includes/footer.php"); ?>

