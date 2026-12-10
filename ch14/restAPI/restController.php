<?php
require_once("bookRestHandler.php");  // 插入REST處理類別檔
$method = $_SERVER['REQUEST_METHOD'];  // 取得HTTP請求方法
$view = "";  // 初始變數
if (isset($_GET["type"])) {  // URL有傳入type參數(由.htaccess改寫)
    $type = $_GET["type"];  // 取得操作類型
    switch($type){  // 依操作類型執行不同處理
        case "list":  // 查詢圖書
            // 處理 REST URL: /book/list/
            // 處理 REST URL: /book/list/<row_id>
            $bookRestHandler = new BookRestHandler();  // 建立REST處理物件
            $result = $bookRestHandler->getBooks();  // 查詢並輸出JSON
            break;        // 跳出switch
        case "create":  // 新增圖書
            // 處理 REST URL: /book/create/
            $bookRestHandler = new BookRestHandler();  // 建立REST處理物件
            $bookRestHandler->addBook();  // 新增並輸出JSON
            break;          // 跳出switch
        case "delete":  // 刪除圖書
            // 處理 REST URL: /book/delete/<row_id>
            $bookRestHandler = new BookRestHandler();  // 建立REST處理物件
            $result = $bookRestHandler->deleteBookById();  // 刪除並輸出JSON
            break;           // 跳出switch
        case "update":  // 更新圖書
            // 處理 REST URL: /book/update/<row_id>
            $bookRestHandler = new BookRestHandler();  // 建立REST處理物件
            $bookRestHandler->editBookById();  // 更新並輸出JSON
            break;  // 跳出switch
     }       
}
?>
