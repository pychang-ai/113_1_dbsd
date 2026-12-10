<?php    
// 設定報告等級
error_reporting(E_ERROR | E_WARNING);  // 只報告嚴重錯誤與警告, 隱藏一般提示訊息
/*
在PHP程式檔案提供資料庫相關操作, 
程式是使用Session變數取得資料庫屬性.
*/
// 含括所需的PHP類別宣告
include("classes/guestitinerary.php");  // 含括 GuestItinerary 類別(會再含括 Guest 類別)
include("classes/flight.php");  // 含括 Flight 類別
include("classes/schedule.php");  // 含括 Schedule 類別

$databaseURL;  // 宣告資料庫主機變數
$databaseUName;  // 宣告資料庫使用者帳號變數
$databasePWord;  // 宣告資料庫密碼變數
$databaseName; // 宣告資料庫名稱變數
/*
建立資料庫連接的初始函數, 可以傳回資料庫連接變數.
*/
function initDB(){  // 定義函數: 建立並傳回資料庫連線
    // 從Session變數取得航點資料
    if ( ! isset($_SESSION['databaseURL']) ){  // 如果 Session 還沒有資料庫連線資訊
       include("conf/conf.php");  // 含括資料庫設定類別 AAConf
       // 建立AAConf物件取得資料庫連接資訊
       $dbConf = new AAConf();  // 建立 AAConf 物件
       $databaseURL = $dbConf->get_databaseURL();  // 取得資料庫主機位址
       $databaseUName = $dbConf->get_databaseUName();  // 取得資料庫使用者帳號
       $databasePWord = $dbConf->get_databasePWord();  // 取得資料庫密碼
       $databaseName = $dbConf->get_databaseName();  // 取得資料庫名稱
            
       // 指定資料庫連接資訊的Session變數
       $_SESSION['databaseURL']=$databaseURL; // 將主機位址存入 Session
       $_SESSION['databaseUName']=$databaseUName; // 將使用者帳號存入 Session
       $_SESSION['databasePWord']=$databasePWord; // 將密碼存入 Session
       $_SESSION['databaseName']=$databaseName;        // 將資料庫名稱存入 Session
        
       mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
       $connection = mysqli_connect($databaseURL,$databaseUName,  // 用 mysqli_connect 連接 MySQL 伺服器
                                    $databasePWord,$databaseName)  // 傳入密碼與資料庫名稱
                     or die ("錯誤: 連接伺服器或資料庫錯誤!");  // 連接失敗就顯示錯誤訊息並停止程式
       // 送出utf8編碼與校對      
       mysqli_query($connection,'SET CHARACTER SET utf8');  // 設定連線使用 utf8 字元集, 中文才不會亂碼
       mysqli_query($connection,"SET collation_connection = 'utf8_general_ci'");  // 設定連線的校對規則
       
       $rowArray;  // 宣告存放航點的陣列變數
       $rowID = 1;  // 陣列索引從 1 開始
       $query = "SELECT * FROM Sectors";  // 查詢所有航點的 SQL
       $result = mysqli_query($connection,$query);  // 執行 SQL 查詢
       while($row = mysqli_fetch_array($result,MYSQLI_NUM)){ // 逐筆取出記錄(MYSQLI_NUM: 以欄位順序數字當索引)
          $rowArray[$rowID] = $row[1];   // 第 2 個欄位(索引 1)是航點名稱, 存入陣列
          $rowID = $rowID + 1;  // 索引加 1
       }  
       // 更新航點資訊的Session變數
       $_SESSION['sectors'] = $rowArray;    // 將航點陣列存入 Session
       mysqli_close($connection);  // 關閉這個暫時的資料庫連線
    }
    $databaseURL = $_SESSION['databaseURL'];  // 從 Session 取得主機位址
    $databaseUName = $_SESSION['databaseUName'];  // 從 Session 取得使用者帳號
    $databasePWord = $_SESSION['databasePWord'];  // 從 Session 取得密碼
    $databaseName = $_SESSION['databaseName']; // 從 Session 取得資料庫名稱

    mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
    $connection = mysqli_connect($databaseURL,$databaseUName,  // 用 mysqli_connect 連接 MySQL 伺服器
                                $databasePWord,$databaseName)  // 傳入密碼與資料庫名稱
                  or die ("錯誤: 連接伺服器或資料庫錯誤!");  // 連接失敗就顯示錯誤訊息並停止程式
    // 送出utf8編碼與校對      
    mysqli_query($connection,'SET CHARACTER SET utf8');  // 設定連線使用 utf8 字元集
    mysqli_query($connection,"SET collation_connection = 'utf8_general_ci'");  // 設定連線的校對規則
    
    return $connection;  // 傳回資料庫連線
}

/*
關閉資料庫連接
*/
function closeDB($connection){  // 定義函數: 關閉資料庫連線
    mysqli_close($connection);  // 關閉傳入的資料庫連線
}

/*
函數可以取消訂票
使用訂票編號刪除Itinerary和Schedule資料表的訂票資料,
但是保留客戶資料, 行程編號是從Itinerary資料表取得.
函數傳入訂票編號, 成功傳回 0
*/
function cancelReservation($IID){  // 定義函數: 取消訂票, 參數是訂票編號
    $connection = initDB();  // 建立資料庫連線
    
    // 查詢訂票編號的行程編號
    $query2 = "SELECT * FROM Itinerary WHERE IID='".$IID."'";  // 查詢該訂票編號的 SQL(用字串串接參數值)
    $result2 = mysqli_query($connection,$query2);  // 執行 SQL 查詢
        //or die ("查詢失敗: ".mysqli_error($connection));
    $SID;  // 宣告行程編號變數
    // 取得行程編號
    while($row2 = mysqli_fetch_array($result2,MYSQLI_NUM)){        // 逐筆取出記錄
            $SID = $row2[0];                         // 第 1 個欄位是行程編號 SID
    }
    // 刪除Schedule資料表的記錄資料
    $query2 = "DELETE FROM Schedule WHERE SID='".$SID."'";  // 刪除 Schedule 資料表中該行程的 SQL
    $result2 = mysqli_query($connection,$query2);  // 執行刪除
        //or die ("查詢失敗: ".mysqli_error($connection)); 
        
    // 刪除Itinerary資料表的記錄資料
    $query2 = "DELETE FROM Itinerary WHERE IID='".$IID."'";  // 刪除 Itinerary 資料表中該訂票的 SQL
    $result2 = mysqli_query($connection,$query2);  // 執行刪除
        //or die ("查詢失敗: ".mysqli_error($connection));

    closeDB($connection);  // 關閉資料庫連線
    return 0;  // 傳回 0 代表成功
}

/*
函數是用來處理訂票, 在取得客戶輸入旅程資訊後, 
更新資料庫的記錄資料, 在更新後產生訂票編號IID, 
可以用來檢查訂票狀態. 
函數傳入姓, 名, 出發地點(例如: SFO), 
目地地點, 喜愛的航班(例如: AA056)和出發日期
函數傳回訂票編號, 失敗傳回-1.
*/
function processReservation($fname,$lname,$sourcelist,$destlist,$flight,$sdate){  // 定義函數: 處理訂票, 傳入客戶姓名、地點、航班與日期
    $connection = initDB();  // 建立資料庫連線
    $query2;  // 宣告 SQL 指令變數
        
    // 更新Guest資料表
    $query2 = "SELECT * FROM Guest WHERE FirstName='".$fname."' AND LastName='".$lname."'";  // 依姓名查詢客戶是否已存在
    $result2 = mysqli_query($connection,$query2);  // 執行 SQL 查詢
        //or die ("查詢失敗: ".mysqli_error($connection));

    $registeredGuest = false;  // 預設不是已登記的客戶
    $guestID;  // 宣告客戶編號變數

    while($row2 = mysqli_fetch_array($result2,MYSQLI_NUM)){        // 逐筆取出記錄(找到代表客戶已存在)
       $guestID = $row2['GID'];  // 取得客戶編號
       $registeredGuest = true;               // 標記為已登記的客戶
    }
    // 客戶編號錯誤, 表示是第一次搭飛機.
    if(! $registeredGuest){        // 如果不是已登記的客戶
        // 更新Guest資料表, 取得最後一個客戶編號
        $query2 = "SELECT MAX(GID) FROM Guest";  // 查詢目前最大客戶編號的 SQL
        $result2 = mysqli_query($connection,$query2);  // 執行 SQL 查詢
                //or die ("查詢失敗: ".mysqli_error($connection));
        $row2 = mysqli_fetch_array($result2,MYSQLI_NUM);  // 取出查詢結果
        $MGID = $row2[0];  // 取得最後一個客戶編號
        
        $guestID = $MGID + 1;  // 取得新的客戶編號
        
        // 新增客戶資料
        $query2 = "INSERT INTO Guest Values('".$guestID."','".$fname."','".$lname."')";  // 新增客戶資料的 SQL
        $result2 = mysqli_query($connection,$query2);  // 執行新增
                //or die ("查詢失敗: ".mysqli_error($connection)); 
    }        
        
    // 取得航班編號
    $query = "SELECT * FROM Flights WHERE FName='".$flight."'";  // 依航班名稱查詢航班的 SQL
    $result = mysqli_query($connection,$query);  // 執行 SQL 查詢
        //or die ("查詢失敗: ".mysqli_error($connection));
    $row2 = mysqli_fetch_array($result,MYSQLI_ASSOC);  // 取出查詢結果(以欄位名稱當索引)
    $FID = $row2['FID'];         // 取得航班編號 FID
        
    // 取得Schedule資料表最後一個行程編號 
    $query2 = "SELECT MAX(SID) FROM Schedule";  // 查詢目前最大行程編號的 SQL
    $result2 = mysqli_query($connection,$query2);  // 執行 SQL 查詢
        //or die ("查詢失敗: ".mysqli_error($connection));
    $row2 = mysqli_fetch_array($result2,MYSQLI_NUM);  // 取出查詢結果
    $MSID = $row2[0];     // 取得最大的行程編號

    $SID = $MSID + 1;     // 取得新的行程編號     
    // 在新增Schedule和Itinerary資料表前, 檢查是否有重複記錄
    $query2 = "SELECT * FROM Schedule WHERE GID='".$guestID."' AND FID='".$FID."' AND Date='".$sdate."'";  // 查詢同一客戶、同一航班、同一日期的行程是否已存在
    $result2 = mysqli_query($connection,$query2);  // 執行 SQL 查詢
        //or die ("查詢失敗: ".mysqli_error($connection));

    $duplicateItinerary = false;  // 預設沒有重複訂票
    $guestID;  // 宣告客戶編號變數(不影響已有的值)
    // 如果有查詢到記錄, 就表示重複訂票
    while($row2 = mysqli_fetch_array($result2,MYSQLI_NUM)){  // 逐筆取出記錄
       $duplicateItinerary = true;               // 有記錄就標記為重複訂票
    }

    if($duplicateItinerary){  // 如果是重複訂票
        // 訂票資料重複, 傳回 -1.
        return -1;  // 傳回 -1 表示失敗
    }   

    // 新增行程資料
    $query2 = "INSERT INTO Schedule Values('".$SID."','".$guestID."','".$FID."','".$sdate."')";  // 新增行程資料的 SQL
    $result2 = mysqli_query($connection,$query2);  // 執行新增
        //or die ("查詢失敗: ".mysqli_error($connection));
        
    // 取得Itinerary資料表的最後一個訂票編號       
    $query2 = "SELECT MAX(IID) FROM Itinerary";  // 查詢目前最大訂票編號的 SQL
    $result2 = mysqli_query($connection,$query2);  // 執行 SQL 查詢
        // or die ("查詢失敗: ".mysqli_error($connection));
    $row2 = mysqli_fetch_array($result2,MYSQLI_NUM);  // 取出查詢結果
    $MIID = $row2[0];     // 取得最大的訂票編號 
    
    $IID = $MIID + 1;     // 取得新的訂票編號 
    // 最後新增訂票資料 
    $query2 = "INSERT INTO Itinerary Values('".$IID."','".$guestID."','".$FID."','".$SID."')";  // 新增訂票資料的 SQL
    $result2 = mysqli_query($connection,$query2);  // 執行新增
        //or die ("查詢失敗: ".mysqli_error($connection));

    closeDB($connection);  // 關閉資料庫連線
    return $IID;  // 傳回新的訂票編號
}

/*
函數可以取得可用的航班資訊
在傳入兩個航點後, 傳回查詢Flights資料表的可用航班
函數傳入出發地點(例如: SFO) 和目的地點
傳回值是可用的航班陣列
*/
function getAvailableFlights($source,$dest){  // 定義函數: 取得兩個地點之間可用的航班

    $connection = initDB();  // 建立資料庫連線
    $query2;       // 宣告 SQL 指令變數
    // 取得出發地點的航點編號SID (請注意! 它和行程編號的欄位名稱相同)
    $query2 = "SELECT * FROM Sectors WHERE Sector='".$source."'";  // 查詢出發地點航點的 SQL
    $result2 = mysqli_query($connection,$query2);  // 執行 SQL 查詢
        //or die ("查詢失敗: ".mysqli_error($connection));                
    $row2 = mysqli_fetch_array($result2,MYSQLI_ASSOC);  // 取出查詢結果(以欄位名稱當索引)
    $SourceSID = $row2['SID'];  // 取得出發地點的航點編號
    // 取得目的地點的航點編號SID
    $query3 = "SELECT * FROM Sectors WHERE Sector='".$dest."'";  // 查詢目的地點航點的 SQL
    $result3 = mysqli_query($connection,$query3);  // 執行 SQL 查詢
        // or die ("查詢失敗: ".mysqli_error($connection));                
    $row3 = mysqli_fetch_array($result3,MYSQLI_ASSOC);  // 取出查詢結果
    $destSID= $row3['SID'];  // 取得目的地點的航點編號
        
    // 取得Flights資料表的可用航班
    $query3 = "SELECT * FROM Flights WHERE SourceSID='".$SourceSID."' AND DestSID='".$destSID."'";  // 查詢起點與終點都符合的航班 SQL
    $result3 = mysqli_query($connection,$query3);  // 執行 SQL 查詢
        //  or die ("查詢失敗: ".mysqli_error($connection)); 

    $flightsArray;  // 宣告航班陣列變數
    $flightsID = 1;  // 陣列索引從 1 開始
    // 建立可用航班陣列
    while($row = mysqli_fetch_array($result3,MYSQLI_ASSOC)){        // 逐筆取出航班記錄
       $fName= $row['FName'];  // 取得航班名稱
       $flightsArray[$flightsID] = $fName;  // 將航班名稱存入陣列
       $flightsID = $flightsID + 1;  // 索引加 1
    }
    closeDB($connection);  // 關閉資料庫連線
    return $flightsArray;  // 傳回可用航班陣列
}

/*
函數傳回航班資訊
使用航班編號查詢Flight資料表的航班資訊
並且查詢Sectors資料表的航點資訊.
函數傳入航班編號. 如果為0就是取得所有航班資訊
傳回Flight物件陣列的航班資訊,
類別宣告是在classes/子資料夾的flight.php.
*/
function getFlightInfo($FID){  // 定義函數: 取得航班資訊, 傳入 0 代表全部
    $connection = initDB();  // 建立資料庫連線
    $query;  // 宣告 SQL 指令變數
    // 以參數建立SQL指令查詢所有航班或只有指定航班資料
    if( $FID == 0 ){  // 如果航班編號是 0
       $query = "SELECT * FROM Flights";   // 全部             
    }
    else{  // 否則
       $query = "SELECT * FROM Flights WHERE FID='".$FID."'";               // 只查詢指定航班的 SQL
    }

    $result = mysqli_query($connection,$query);  // 執行 SQL 查詢
        // or die ("查詢失敗: ".mysqli_error($connection));

    $flightData;  // 宣告 Flight 物件陣列變數
    $flightID = 0;  // 陣列索引從 0 開始

    while($row = mysqli_fetch_array($result,MYSQLI_ASSOC)){   // 逐筆取出航班記錄
       $FID = $row['FID'];  // 取得航班編號
       $FName = $row['FName'];  // 取得航班名稱
       $SourceSID = $row['SourceSID'];  // 取得出發地點的航點編號
       $DestSID = $row['DestSID'];  // 取得目的地點的航點編號
       // 取得出發地點的航點資訊
       $query2 = "SELECT * FROM Sectors WHERE SID='".$SourceSID."'";  // 依航點編號查詢出發地點名稱的 SQL
       $result2 = mysqli_query($connection,$query2);  // 執行 SQL 查詢
              //or die ("查詢失敗 ".mysqli_error($connection));                
       $row2 = mysqli_fetch_array($result2,MYSQLI_ASSOC);  // 取出查詢結果
       $source = $row2['Sector'];  // 取得出發地點名稱
       // 取得目的地點的航點資訊 
       $query3 = "SELECT * FROM Sectors WHERE SID='".$DestSID."'";  // 依航點編號查詢目的地點名稱的 SQL
       $result3 = mysqli_query($connection,$query3);  // 執行 SQL 查詢
                //or die ("查詢失敗: ".mysqli_error($connection));                
       $row3 = mysqli_fetch_array($result3,MYSQLI_ASSOC);  // 取出查詢結果
       $dest= $row3['Sector'];  // 取得目的地點名稱
                
       // 建立Flight物件
       $flight = new Flight();        // 用 new 建立 Flight 物件
       $flight->set_FID($FID);  // 設定航班編號
       $flight->set_FName($FName);  // 設定航班名稱
       $flight->set_source($source);  // 設定出發地點
       $flight->set_dest($dest);  // 設定目的地點
           
       // 建立Flight物件陣列
       $flightData[$flightID] = $flight;  // 將物件存入陣列
       $flightID = $flightID +1;              // 索引加 1
    }
    closeDB($connection);  // 關閉資料庫連線
    return $flightData;  // 傳回 Flight 物件陣列
}

/*
函數傳回訂票資料
使用訂票編號查詢Itinerary資料表的訂票資訊
並且查詢Guest資料表的客戶姓名, Schedule行程資料表的日期, 
Flights資料表的名稱, 出發地點和目的地點, 然後就可以
查詢Sectors資料表的航點資訊.
函數傳入訂票編號. 如果為0就是取得所有訂票資訊
傳回GuestItinerary物件陣列的客戶訂票資訊,
類別宣告是在classes/子資料夾的guestitinerary.php.
*/
function getItinerary($IID){  // 定義函數: 取得訂票資料, 傳入 0 代表全部
    $connection = initDB();  // 建立資料庫連線
    $query;  // 宣告 SQL 指令變數
    // 以參數建立SQL指令查詢所有訂票或只有指定訂票資料
    if($IID == 0){  // 如果訂票編號是 0
        $query = "SELECT * FROM Itinerary";   // 全部             
    }
    else{  // 否則
        $query = "SELECT * FROM Itinerary WHERE IID='".$IID."'";               // 只查詢指定訂票的 SQL
    }

    $result = mysqli_query($connection,$query);  // 執行 SQL 查詢
        //or die ("查詢失敗: ".mysqli_error($connection));
        
    $itineraryID = 0;  // 陣列索引從 0 開始
    $itineraryData;  // 宣告 GuestItinerary 物件陣列變數

    while($row = mysqli_fetch_array($result,MYSQLI_ASSOC)){   // 逐筆取出訂票記錄
        $GID = $row['GID'];  // 取得客戶編號
        $FID = $row['FID'];  // 取得航班編號
        $SID = $row['SID'];  // 取得行程編號
               
        // 取得客戶姓名
        $query2 = "SELECT * FROM Guest WHERE GID='".$GID."'";  // 依客戶編號查詢客戶的 SQL
        $result2 = mysqli_query($connection,$query2);  // 執行 SQL 查詢
        $row2 = mysqli_fetch_array($result2,MYSQLI_ASSOC);  // 取出查詢結果
        $firstName = $row2['FirstName'];  // 取得客戶名
        $lastName = $row2['LastName'];  // 取得客戶姓
                
        // 取得行程的日期
        $query3 = "SELECT * FROM Schedule WHERE SID='".$SID."'";  // 依行程編號查詢行程的 SQL
        $result3 = mysqli_query($connection,$query3);  // 執行 SQL 查詢
        $row3 = mysqli_fetch_array($result3,MYSQLI_ASSOC);  // 取出查詢結果
        $travelDate = $row3['Date'];  // 取得出發日期
                
        // 取得航班資料的名稱, 出發地點和目的地點
        $query3 = "SELECT * FROM Flights WHERE FID='".$FID."'";  // 依航班編號查詢航班的 SQL
        $result3 = mysqli_query($connection,$query3);  // 執行 SQL 查詢
        $row3 = mysqli_fetch_array($result3,MYSQLI_ASSOC);  // 取出查詢結果
        $sourceSID = $row3['SourceSID'];  // 取得出發地點的航點編號
        $destSID = $row3['DestSID'];  // 取得目的地點的航點編號
        $fName = $row3['FName'];  // 取得航班名稱
        // 取得出發地點的航點資訊
        $query4 = "SELECT Sector FROM Sectors WHERE SID='".$sourceSID."'";  // 查詢出發地點名稱的 SQL
        $result4 = mysqli_query($connection,$query4);  // 執行 SQL 查詢
        $row4 = mysqli_fetch_array($result4,MYSQLI_ASSOC);  // 取出查詢結果
        $source = $row4['Sector'];  // 取得出發地點名稱
        // 取得目的地點的航點資訊 
        $query4 = "SELECT Sector FROM Sectors WHERE SID='".$destSID."'";  // 查詢目的地點名稱的 SQL
        $result4 = mysqli_query($connection,$query4);  // 執行 SQL 查詢
        $row4 = mysqli_fetch_array($result4,MYSQLI_ASSOC);  // 取出查詢結果
        $dest = $row4['Sector'];  // 取得目的地點名稱
                
        // 建立GuestItinerary物件  
        $guestItinerary = new GuestItinerary();  // 用 new 建立 GuestItinerary 物件
     
        $guestItinerary->set_FID($FID);  // 設定航班編號
        $guestItinerary->set_FName($fName);  // 設定航班名稱
        $guestItinerary->set_SID($SID);  // 設定行程編號
        $guestItinerary->set_source($source);  // 設定出發地點
        $guestItinerary->set_dest($dest);  // 設定目的地點
        $guestItinerary->set_travelDate($travelDate);  // 設定出發日期
      
        $guestItinerary->set_GID($GID);  // 設定客戶編號(繼承自 Guest 的方法)
        $guestItinerary->set_firstName($firstName);  // 設定客戶名
        $guestItinerary->set_lastName($lastName);    // 設定客戶姓
        // 建立GuestItinerary物件陣列
        $itineraryData[$itineraryID]=$guestItinerary;  // 將物件存入陣列
        $itineraryID = $itineraryID + 1;        // 索引加 1
    }

    closeDB($connection);      // 關閉資料庫連線
    return $itineraryData;  // 傳回 GuestItinerary 物件陣列
}
?>
