<?php require_once ("Includes/session.php"); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>PHP 8+MySQL的教學網站</title>
        <link href="Styles/Site.css" rel="stylesheet" type="text/css" />
        <meta name="viewport" content="width=device-width, initial-scale=1"> 


    </head>
    <body>
        <div class="outer-wrapper">
        <header>
            <div class="content-wrapper">
                <div class="float-left">
                    <p class="site-title"><a href="index.php">PHP 8+MySQL的教學網站</a></p>
                </div>
                <div class="float-right">
                    <section id="login">
                        <ul id="login">
                        <?php
                        if (logged_on())  // 如果使用者已登入
                        {
                            echo '<li><a href="logoff.php">登出</a></li>' . "\n";  // 輸出「登出」連結
                            if (is_admin())  // 如果是管理員
                            {
                                echo '<li><a href="addpage.php">新增頁面</a></li>' . "\n";  // 輸出「新增頁面」連結
                                echo '<li><a href="selectpagetoedit.php">編輯頁面</a></li>' . "\n";  // 輸出「編輯頁面」連結
                                echo '<li><a href="deletepage.php">刪除頁面</a></li>' . "\n";  // 輸出「刪除頁面」連結
                            }
                        }
                        else  // 否則(尚未登入)
                        {
                            echo '<li><a href="logon.php">登入</a></li>' . "\n";  // 輸出「登入」連結
                            echo '<li><a href="register.php">註冊</a></li>' . "\n";  // 輸出「註冊」連結
                        }
                        ?>
                        </ul>
                        <?php if (logged_on()) {  // 如果使用者已登入
                            echo "<div class=\"welcomeMessage\">歡迎, <strong>{$_SESSION['username']}</strong></div>\n";  // 輸出歡迎訊息與 Session 中的使用者名稱
                        } ?>
                    </section>
                </div>

                <div class="clear-fix"></div>
            </div>

                <section class="navigation" data-role="navbar">
                    <nav>
                        <ul id="menu">
                            <li><a href="index.php">首頁</a></li>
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
                                    echo "<li><a href=\"page.php?pageid=$id\">$menulabel</a></li>\n";  // 輸出選單項目, 連結到 page.php 並帶頁面編號
                                }
                            ?>
                        </ul>
                    </nav>
            </section>
        </header>
