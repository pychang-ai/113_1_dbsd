<?php    
    session_start();
    require_once  ("Includes/connectDB.php");

    function logged_on()
    {
        return isset($_SESSION['userid']);
    }

    function confirm_is_admin() {
        if (!logged_on())
        {
            header ("Location: logon.php"); // 未登入: 導向登入頁
            exit; // 立即停止執行, 否則後面的新增/刪除程式仍會被執行
        }

        if (!is_admin())
        {
            header ("Location: index.php"); // 非管理員: 導回首頁
            exit; // 立即停止執行, 避免非管理員繞過權限新增/編輯/刪除頁面
        }
    }

    function is_admin()
    {
        global $databaseConnection;
        $query = "SELECT user_id FROM users_in_roles UIR INNER JOIN roles R on UIR.role_id = R.id WHERE R.name = 'admin' AND UIR.user_id = ? LIMIT 1";
        $statement = $databaseConnection->prepare($query);
        $statement->bind_param('d', $_SESSION['userid']);
        $statement->execute();
        $statement->store_result();
        return $statement->num_rows == 1;
    }
?>