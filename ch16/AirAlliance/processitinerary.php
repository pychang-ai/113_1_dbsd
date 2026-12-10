<?php     
if(! isset($_SESSION['sectors'])){  // 如果 Session 還沒有航點資料(第一次進入此頁)
    session_start();  // 啟動 Session, 才能使用 $_SESSION 變數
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
    $_SESSION['databaseName']=$databaseName;  // 將資料庫名稱存入 Session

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
    while($row = mysqli_fetch_array($result,MYSQLI_ASSOC)){    // 逐筆取出記錄(MYSQLI_ASSOC: 以欄位名稱當索引)
            $rowArray[$rowID] = $row['Sector'];   // 將航點名稱存入陣列
            $rowID = $rowID + 1;  // 索引加 1
        }  
        
    // 更新航點資訊的Session變數
    $_SESSION['sectors'] = $rowArray;  // 將航點陣列存入 Session, 之後不必再查詢
    mysqli_close($connection);  // 關閉資料庫連線
}

$rowArray2 = $_SESSION['sectors']; // 從 Session 取出航點陣列, 給下方下拉選單使用

?>
<?php
    include("itinerarymanager.php");    // 含括資料庫操作函數檔
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <title>處理線上訂票</title>
        <meta name="keywords" content="itinerary, list" />
        <meta name="description" content="This page provides a list of all itineraries" />
        <link href="css/default.css" rel="stylesheet" type="text/css" />
    </head>    
    <body>
        <div id="wrapper">
            <?php include 'include/header.php'; ?>   						        
            <?php            
            $fname;  // 宣告客戶名變數
            $lname;  // 宣告客戶姓變數
            $sourcelist;  // 宣告出發地點變數
            $destlist;  // 宣告目的地點變數
						// 取得客戶名          
            if(isset($_REQUEST["fname"])){  // 如果有傳入 fname 參數
                $fname = $_REQUEST["fname"];  // 取得客戶名
            }
            // 取得客戶姓
            if(isset($_REQUEST["lname"])){  // 如果有傳入 lname 參數
                $lname = $_REQUEST["lname"];  // 取得客戶姓
            }
            // 取得出發地點
            if(isset($_REQUEST["sourcelist"])){  // 如果有傳入 sourcelist 參數
                $sourcelist = $_REQUEST["sourcelist"];  // 取得出發地點
            }
            // 取得目的地點
            if(isset($_REQUEST["destlist"])){  // 如果有傳入 destlist 參數
                $destlist = $_REQUEST["destlist"];  // 取得目的地點
            } 
            // 取得出發日期
            if(isset($_REQUEST["sdate"])){  // 如果有傳入 sdate 參數
                $sdate = $_REQUEST["sdate"];  // 取得出發日期
            }            
            ?>
            <!-- end div#header -->
            <div id="page">
                <div id="content">                    
                    <h1>提供旅程的訂票資料</h1>
                    <!--body-->
            <?php
            // 有輸入客名姓名, 進行表單處理
            if(isset($_REQUEST["fname"]) && !isset($_REQUEST["confirmed"])){                                // 有客戶名但尚未確認: 顯示可用航班讓客戶選擇
               // 取得旅程資料來進行訂票
               // 找出可用的航班
            ?>
                    <form action="processitinerary.php" method="POST">                        
                        <?php
                            // 找出可用的航班
                            $flightsArray = getAvailableFlights($sourcelist,$destlist);  // 呼叫函數找出兩地點之間可用的航班陣列
                            if( count($flightsArray) < 1 ){  // 沒有可用的航班
                                echo "<h3>沒有可用的航班</h3>";  // 輸出沒有航班的標題
                                echo "<h4>在選擇的地點之間沒有可用的航班, 請重新選擇</h4><br><br>";  // 輸出提示訊息
														  	echo "<a href='processitinerary.php'>返回</a> | <a href='flightinfo.php'>可用的航班</a><br>";                                // 輸出返回與航班資訊的連結
                            }
                            else {  // 有可用的航班
                                echo "<form action='processitinerary.php' method='POST'>";  // 輸出表單開始標籤
                                echo "<h3>可用的航班</h3>";  // 輸出標題
                                echo "<h4>下列是選擇地點之間的可用航班, 請選擇一個航班後繼續</h4><br>";  // 輸出提示訊息
                                for($index=0;$index < count($flightsArray);$index++){                                        // for 迴圈逐一處理可用航班
                                    // 顯示可用航班清單來確認航班
                                    echo "<input class='form_tfield' type='radio' name='flight' value='".$flightsArray[$index+1]."' /> ".$flightsArray[$index+1]."<br>";  // 輸出單選按鈕, 值是航班名稱(陣列索引從 1 開始, 所以用 $index+1)
                                }
                                echo "<br>";  // 輸出換行
                                // 使用隱藏欄位傳遞旅程資料
                                echo "<input type='hidden' name='fname' value='".$fname."'>";  // 隱藏欄位: 客戶名
                                echo "<input type='hidden' name='lname' value='".$lname."'>";  // 隱藏欄位: 客戶姓
                                echo "<input type='hidden' name='sourcelist' value='".$sourcelist."'>";  // 隱藏欄位: 出發地點
                                echo "<input type='hidden' name='destlist' value='".$destlist."'>";  // 隱藏欄位: 目的地點
                                echo "<input type='hidden' name='sdate' value='".$sdate."'>";  // 隱藏欄位: 出發日期
                                echo "<input type='hidden' name='confirmed' value='yes'>";  // 隱藏欄位: 標記為已確認, 下次送出會進入訂票處理
                         ?>
                                
                        <input class="form_submitb" type="submit" value="處理訂票" />
                    </form>                     
                    <?php
                    }
            }
            elseif(isset($_REQUEST["confirmed"])){  // 否則如果已確認: 進行訂票
                // 確認訂票, 建立訂票資料
                $flight;  // 宣告航班變數
                if(isset($_REQUEST["flight"])){  // 如果有傳入選擇的航班
                   $flight = $_REQUEST["flight"];  // 取得選擇的航班名稱
                }  
                $IID = processReservation($fname,$lname,$sourcelist,$destlist,$flight,$sdate);  // 呼叫函數處理訂票, 傳回訂票編號
                if ( $IID != -1 ){  // 不是 -1 代表訂票成功
                    echo "<h2>確認旅程 - 訂票成功</h2>";  // 輸出訂票成功標題
                    echo "<p>你的旅程已經成功處理訂票<br>";  // 輸出成功訊息
                    echo "<p>你的訂票編號是 : ".$IID.". 請使用此訂票編號來進行之後的處理.";  // 輸出訂票編號
                    echo "<br><br><a href='listitinerary.php'>顯示所有訂票</a>";  // 輸出顯示所有訂票的連結
                }
                else{  // 否則(訂票失敗)
                    echo "<h2>拒絕旅程 - 訂票失敗</h2>";  // 輸出訂票失敗標題
                    echo "<p>你的旅程已經被拒絕訂票<br>";  // 輸出失敗訊息
                    echo "<p>在我們的記錄中已經有相似旅程的訂票, 因為輸入的旅客姓名, 航班資訊和出發日期相同.";  // 說明失敗原因: 重複訂票
                    echo "<br><br><a href='listitinerary.php'>顯示所有訂票</a>";                    // 輸出顯示所有訂票的連結
                }
            }
            else {            // 否則(第一次進入): 顯示下方訂票表單
            ?>
                <form action="processitinerary.php">
                    <div id="UILabel">客戶姓: </div><input class="form_tfield" type="text" name="lname" value="" /><br/><br/>
                    <div id="UILabel">客戶名: </div><input class="form_tfield" type="text" name="fname" value="" /><br/><br/>
                    <div id="UILabel">選擇出發地點: </div><select class="form_tfield" name="sourcelist"><br/><br/>
                        <?php
                            echo "<option selected>".$rowArray2[1]."</option>"; // 輸出第一個航點並設為預設選取
                            for ( $index=2;$index < count($rowArray2);$index++){  // for 迴圈輸出其餘航點
                               echo "<option>".$rowArray2[$index]."</option>";  // 輸出一個下拉選單選項
                            }
                        ?>                            
                    </select>
                    <br/><br/>
                    <div id="UILabel">選擇目的地點: </div><select class="form_tfield" name="destlist">
                        <?php
                            echo "<option selected>".$rowArray2[1]."</option>";  // 輸出第一個航點並設為預設選取
                            for ( $index=2;$index < count($rowArray2);$index++){  // for 迴圈輸出其餘航點
                               echo "<option>".$rowArray2[$index]."</option>";  // 輸出一個下拉選單選項
                            }
                        ?>
                    </select>
                    <br/><br/>
                    <div id="UILabel">出發日期: </div><input class="form_tfield" type="text" name="sdate" value="" /><br/>
                    <div id="note">
                        <p>輸入的日期格式為: yyyy-mm-dd</p>
                    </div>
                    <input class="form_submitb" type="submit" value="處理訂票" />
                </form>
            <?php
            }
            ?>                    
                    <!--body ends-->                    
                    <!-- end div#welcome -->                    
                </div>  
                <!-- end div#content -->
                <div id="sidebar">
                    <ul>
                        <?php include 'include/nav.php'; ?>
                        <!-- end navigation -->
                        <?php include 'include/updates.php'; ?>
                        <!-- end updates -->
                    </ul>
                </div>
                <!-- end div#sidebar -->
                <div style="clear: both; height: 1px"></div>
            </div>
            <?php include 'include/footer.php'; ?>
        </div>
        <!-- end div#wrapper -->
    </body>
</html>