<?php
class DataAccess {
    private $conn = "";
    private $host = "localhost";
    private $user = "root";
    private $password = "A12345678";
    private $database = "shop";

    function __construct() {
        $conn = $this->connectDB();
        if(!empty($conn)) {
            $this->conn = $conn;            
        }
    }

    function connectDB() {
        mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
        $conn = mysqli_connect($this->host,$this->user,
                               $this->password,$this->database);
        return $conn;
    }

    function executeQuery($query) {
        $conn = $this->connectDB();    
        $result = mysqli_query($conn, $query);
        if (!$result) {
            //check for duplicate entry
            if($conn->errno == 1062) {
                return false;
            } else {
                trigger_error (mysqli_error($conn),E_USER_NOTICE);
                
            }
        }        
        $affectedRows = mysqli_affected_rows($conn);
        return $affectedRows;
        
    }
    function executeSelectQuery($query) {
        $result = mysqli_query($this->conn,$query);
        while($row=mysqli_fetch_assoc($result)) {
            $resultset[] = $row;
        }
        if(!empty($resultset))
            return $resultset;
    }
}
?>
