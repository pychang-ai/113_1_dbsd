<?php
header('Content-Type: application/json');  // 設定回應的內容是JSON
require_once("book.php");  // 插入Book類別檔
        
class BookRestHandler {  // 宣告處理REST請求的類別
    function getBooks() {   // 處理查詢圖書
        $book = new Book();  // 建立Book物件
        $rawData = $book->getBooks();  // 取得圖書資料
        if(empty($rawData)) {  // 沒有資料
            $rawData = array('success' => 0);   // 傳回success為0
        }
        $result["output"] = $rawData;  // 將資料放在output鍵
        $response = $this->encodeJson($result);  // 轉成JSON字串
        echo $response;  // 輸出JSON
    }
   
    function addBook() {      // 處理新增圖書
        $book = new Book();  // 建立Book物件
        $rawData = $book->addBook();  // 新增圖書並取得結果
        if(empty($rawData)) {  // 沒有結果表示失敗
            $rawData = array('success' => 0);          // 傳回success為0
        } 
        $result["output"] = $rawData;  // 將資料放在output鍵
        $response = $this->encodeJson($result);  // 轉成JSON字串
        echo $response;  // 輸出JSON
    }

    function deleteBookById() {      // 處理刪除圖書
        $book = new Book();  // 建立Book物件
        $rawData = $book->deleteBook();          // 刪除圖書並取得結果
        if(empty($rawData)) {  // 沒有結果表示失敗
            $rawData = array('success' => 0);          // 傳回success為0
        } 
        $result["output"] = $rawData;  // 將資料放在output鍵
        $response = $this->encodeJson($result);  // 轉成JSON字串
        echo $response;  // 輸出JSON
    }
    
    function editBookById() {      // 處理更新圖書
        $book = new Book();  // 建立Book物件
        $rawData = $book->editBook();  // 更新圖書並取得結果
        if(empty($rawData)) {  // 沒有結果表示失敗
            $rawData = array('success' => 0);          // 傳回success為0
        }
        $result["output"] = $rawData;  // 將資料放在output鍵
        $response = $this->encodeJson($result);  // 轉成JSON字串
        echo $response;  // 輸出JSON
    }
    
    public function encodeJson($responseData) {  // 將資料轉成JSON的方法
        $jsonResponse = json_encode($responseData);  // json_encode()轉成JSON字串
        return $jsonResponse;          // 傳回JSON字串
    }
}
?>