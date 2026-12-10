<?php
require_once("dataAccess.php");  // 插入資料存取類別檔

Class Book {  // 宣告Book類別
    private $books = array();  // 儲存圖書資料的陣列
    public function getBooks(){  // 方法: 查詢圖書
        if(isset($_GET['id'])){  // URL有傳入書號
            $id = $_GET['id'];  // 取得書號
            $query = 'SELECT * FROM books WHERE bookid = "' .$id. '"';  // 查詢指定書號的SQL指令
        } else {  // 否則(沒有書號)
            $query = 'SELECT * FROM books';  // 查詢全部圖書的SQL指令
        }
        $ds = new DataAccess();  // 建立資料存取物件
        $this->books = $ds->executeSelectQuery($query);  // 執行查詢並取得結果
        return $this->books;  // 傳回圖書資料
    }

    public function addBook(){  // 方法: 新增圖書
        if(isset($_POST['id']) && isset($_POST['title'])) {  // 檢查表單有書號與書名
            $id = $_POST['id'];  // 取得書號
            $title = $_POST['title'];  // 取得書名
            $author = '';  // 作者預設為空字串
            $price = '';  // 書價預設為空字串
            if(isset($_POST['author'])){  // 有傳入作者
                $author = $_POST['author'];  // 取得作者
            }
            if(isset($_POST['price'])){  // 有傳入書價
                $price = $_POST['price'];  // 取得書價
            }    
            $query = "INSERT INTO books (bookid,booktitle,bookauthor,bookprice) ";  // INSERT指令前半段
            $query .= "VALUES ('".$id."','".$title."','".$author."',".$price.")";  // 接上VALUES與各欄位值
            $ds = new DataAccess();  // 建立資料存取物件
            $result = $ds->executeQuery($query);  // 執行SQL指令, 傳回影響記錄數
            if($result != 0){  // 有影響記錄表示成功
                $result = array('success'=>1);  // 建立成功的結果陣列
                return $result;  // 傳回結果
            }
        }
    }
    
    public function deleteBook(){  // 方法: 刪除圖書
        if(isset($_GET['id'])){  // URL有傳入書號
            $id = $_GET['id'];  // 取得書號
            $query = "DELETE FROM books WHERE bookid = '".$id."'";  // 刪除指定書號的SQL指令
            $ds = new DataAccess();  // 建立資料存取物件
            $result = $ds->executeQuery($query);  // 執行SQL指令, 傳回影響記錄數
            if($result != 0){  // 有影響記錄表示成功
                $result = array('success'=>1);  // 建立成功的結果陣列
                return $result;  // 傳回結果
            }
        }
    }
    
    public function editBook(){  // 方法: 更新圖書
        if(isset($_POST['title']) && isset($_GET['id'])){  // 檢查有書名與書號
            $title = $_POST['title'];  // 取得書名
            $author = $_POST['author'];  // 取得作者
            $price = $_POST['price'];  // 取得書價
            $query = "UPDATE books SET booktitle='".$title."',bookauthor='";  // UPDATE指令前半段
            $query .= $author ."',bookprice=". $price ." WHERE bookid = '".$_GET['id']."'";  // 接上作者、書價與WHERE條件
        }
        $ds = new DataAccess();  // 建立資料存取物件
        $result= $ds->executeQuery($query);  // 執行SQL指令, 傳回影響記錄數
        if($result != 0){  // 有影響記錄表示成功
            $result = array('success'=>1);  // 建立成功的結果陣列
            return $result;  // 傳回結果
        }
    }    
}
?>