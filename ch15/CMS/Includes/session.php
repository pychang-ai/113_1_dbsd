<?php    
    session_start();  // 啟動 Session, 才能使用 $_SESSION 變數
    require_once  ("Includes/connectDB.php");  // 建立資料庫連線

    function logged_on()  // 定義函數: 檢查使用者是否已登入
    {
        return isset($_SESSION['userid']);  // Session 有 userid 就代表已登入
    }

    function confirm_is_admin() {  // 定義函數: 確認使用者是管理員
        if (!logged_on())  // 如果尚未登入
        {
            header ("Location: logon.php"); // 未登入: 導向登入頁
            exit; // 立即停止執行, 否則後面的新增/刪除程式仍會被執行
        }

        if (!is_admin())  // 如果不是管理員
        {
            header ("Location: index.php"); // 非管理員: 導回首頁
            exit; // 立即停止執行, 避免非管理員繞過權限新增/編輯/刪除頁面
        }
    }

    function is_admin()  // 定義函數: 檢查使用者是否是管理員
    {
        global $databaseConnection;  // 使用函數外的全域變數 $databaseConnection
        $query = "SELECT user_id FROM users_in_roles UIR INNER JOIN roles R on UIR.role_id = R.id WHERE R.name = 'admin' AND UIR.user_id = ? LIMIT 1";  // 用 INNER JOIN 合併兩個資料表, 查詢使用者是否屬於 admin 角色
        $statement = $databaseConnection->prepare($query);  // 預先編譯(prepare) SQL 指令
        $statement->bind_param('d', $_SESSION['userid']);  // 綁定參數: Session 中的使用者編號
        $statement->execute();  // 執行 SQL 指令
        $statement->store_result();  // 儲存執行結果, 之後才能讀取筆數
        return $statement->num_rows == 1;  // 查到 1 筆就傳回 true(是管理員)
    }
?>