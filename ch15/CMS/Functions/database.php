<?php   
    require_once ("Includes/simplecms-config.php");  // 載入資料庫設定檔(主機、帳號、密碼、資料庫名稱)

    function prep_DB_content ()  // 定義函數: 準備資料庫內容(建立資料表與預設資料)
    {
        global $databaseConnection;  // 使用函數外的全域變數 $databaseConnection
        $admin_role_id = 1;  // 管理員角色的編號設為 1

        create_tables($databaseConnection);  // 建立所需的資料表
        create_roles($databaseConnection, $admin_role_id);  // 建立預設角色(admin 與 user)
        create_admin($databaseConnection, $admin_role_id);  // 建立預設管理員帳號
    }

    function create_tables($databaseConnection)  // 定義函數: 建立資料表
    {
        $query_users = "CREATE TABLE IF NOT EXISTS users (id INT NOT NULL AUTO_INCREMENT, username VARCHAR(50), password CHAR(40), PRIMARY KEY (id))";  // 建立 users 使用者資料表的 SQL(不存在才建立)
        $databaseConnection->query($query_users);  // 執行 SQL 指令

        $query_roles = "CREATE TABLE IF NOT EXISTS roles (id INT NOT NULL, name VARCHAR(50), PRIMARY KEY (id))";  // 建立 roles 角色資料表的 SQL
        $databaseConnection->query($query_roles);  // 執行 SQL 指令

        $query_users_in_roles = "CREATE TABLE IF NOT EXISTS users_in_roles (id INT NOT NULL AUTO_INCREMENT, user_id INT NOT NULL, role_id INT NOT NULL, ";  // 建立 users_in_roles 使用者角色資料表的 SQL(前半段)
        $query_users_in_roles .= " PRIMARY KEY (id), FOREIGN KEY (user_id) REFERENCES users(id), FOREIGN KEY (role_id) REFERENCES roles(id))";  // 用 .= 串接 SQL 後半段: 主鍵與兩個外來鍵
        $databaseConnection->query($query_users_in_roles);  // 執行 SQL 指令

        $query_pages = "CREATE TABLE IF NOT EXISTS pages (id INT NOT NULL AUTO_INCREMENT, menulabel VARCHAR(50), content TEXT, PRIMARY KEY (id))";  // 建立 pages 頁面資料表的 SQL
        $databaseConnection->query($query_pages);  // 執行 SQL 指令
    }

    function create_roles($databaseConnection, $admin_role_id)  // 定義函數: 建立預設角色
    {
        $query_check_roles_exist = "SELECT id FROM roles WHERE id <= 2";  // 查詢編號 2 以內的角色是否已存在
        $statement_check_roles_exist = $databaseConnection->prepare($query_check_roles_exist);  // 預先編譯(prepare) SQL 指令
        $statement_check_roles_exist->execute();  // 執行 SQL 指令
        $statement_check_roles_exist->store_result();  // 儲存執行結果, 之後才能讀取筆數
        if ($statement_check_roles_exist->num_rows == 0)  // 如果沒有任何角色資料
        {
            $query_insert_roles = "INSERT INTO roles (id, name) VALUES ($admin_role_id, 'admin'), (2, 'user')";  // 新增 admin 與 user 兩個角色的 SQL
            $statement_inser_roles = $databaseConnection->prepare($query_insert_roles);  // 預先編譯(prepare) SQL 指令
            $statement_inser_roles->execute();  // 執行 SQL 指令
        }
    }

    function create_admin($databaseConnection, $admin_role_id)  // 定義函數: 建立預設管理員帳號
    {
        // HACK: Storing config values in variables so that they aren't passed by reference later.
        $default_admin_username = DEFAULT_ADMIN_USERNAME;  // 從常數取得預設管理員帳號
        $default_admin_password = DEFAULT_ADMIN_PASSWORD;  // 從常數取得預設管理員密碼

        $query_check_admin_exists = "SELECT id FROM users WHERE username = ? LIMIT 1";  // 查詢管理員帳號是否已存在的 SQL
        $statement_check_admin_exists = $databaseConnection->prepare($query_check_admin_exists);  // 預先編譯(prepare) SQL 指令
        $statement_check_admin_exists->bind_param('s', $default_admin_username);  // 綁定參數: s 表示字串
        $statement_check_admin_exists->execute();  // 執行 SQL 指令
        $statement_check_admin_exists->store_result();  // 儲存執行結果, 之後才能讀取筆數
        if($statement_check_admin_exists->num_rows == 0)  // 如果管理員帳號不存在
        {
            $query_insert_admin = "INSERT INTO users (username, password) VALUES (?, SHA(?))";  // 新增管理員的 SQL, SHA() 將密碼雜湊加密後再儲存
            $statement_insert_admin = $databaseConnection->prepare($query_insert_admin);  // 預先編譯(prepare) SQL 指令
            $statement_insert_admin->bind_param('ss', $default_admin_username, $default_admin_password);  // 綁定參數: ss 表示兩個都是字串
            $statement_insert_admin->execute();  // 執行 SQL 指令
            $statement_insert_admin->store_result();  // 儲存執行結果

            $admin_user_id = $statement_insert_admin->insert_id;  // 取得剛新增管理員的自動編號
            $query_add_admin_to_role = "INSERT INTO users_in_roles(user_id, role_id) VALUES (?, ?)";  // 將使用者加入角色的 SQL
            $statement_add_admin_to_role = $databaseConnection->prepare($query_add_admin_to_role);  // 預先編譯(prepare) SQL 指令
            $statement_add_admin_to_role->bind_param('dd', $admin_user_id, $admin_role_id);  // 綁定參數: dd 表示兩個都是數字
            $statement_add_admin_to_role->execute();  // 執行 SQL 指令
            $statement_add_admin_to_role->close();  // 關閉 statement 釋放資源
        }
    }
?>