<?php        
        include("itinerarymanager.php");  // 含括資料庫操作函數檔(訂票相關函數)
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <title>確認訂票</title>
        <meta name="keywords" content="reservation, list" />
        <meta name="description" content="This page confirm the reservations" />
        <link href="css/default.css" rel="stylesheet" type="text/css" />
    </head>    
    <body>
        <div id="wrapper">
        <?php include 'include/header.php'; ?>
            <!-- end div#header -->
            <div id="page">
                <div id="content">
                    <div id="welcome">
                        <h1>確認訂票</h1>
                        <p>
                            當你線上訂票後, AirAlliance航空公司會提供你訂票編號.
                            你可以使用訂票編號來查詢預訂狀態.
                        </p>                            
                        <!--body-->                        
                        <?php   
                            $IID;                            // 宣告訂票編號變數
                            if(isset($_REQUEST["IID"])){  // 如果有傳入訂票編號 IID 參數
                                $IID = $_REQUEST["IID"];  // 取得訂票編號
                                
                                // 檢查是否是取消操作
                                $isCancelAction = false;  // 預設不是取消操作
                                
                                if(isset($_REQUEST["action"])){  // 如果有傳入 action 參數
                                    $action = $_REQUEST["action"];  // 取得 action 參數值
                                    if($action == "cancel"){  // 如果 action 是 cancel(取消)
                                        $isCancelAction = true;  // 標記為取消操作
                                    }
                                }
                                if(!$isCancelAction){                                    // 如果不是取消操作, 就顯示訂票資料
                                    // 取得指定編號的訂票資料
                                    $itineraryData = getItinerary($IID);  // 呼叫函數取得訂票資料陣列
                                    if(count($itineraryData) > 0){   // 如果陣列有資料(有找到訂票)
                                        echo "<h3>訂票資料</h3>";  // 輸出標題
                                        echo "<table class='aatable'>";  // 輸出表格開始標籤
                                        echo "<tr>";  // 輸出表格列開始標籤
                                        echo "<th>客戶姓名</th>";  // 輸出欄位標題: 客戶姓名
                                        echo "<th>航班名稱</th>";  // 輸出欄位標題: 航班名稱
                                        echo "<th>出發地點</th>";  // 輸出欄位標題: 出發地點
                                        echo "<th>目的地點</th>";  // 輸出欄位標題: 目的地點
                                        echo "<th>出發日期</th> ";  // 輸出欄位標題: 出發日期
                                        echo "</tr>";  // 輸出表格列結束標籤
                                        
                                        for($index=0;$index < count($itineraryData);$index++){  // for 迴圈逐筆處理訂票資料
                                            $guestItinerary = $itineraryData[$index];  // 取出一筆 GuestItinerary 物件
                                            echo "<tr>";  // 輸出表格列開始標籤
                                            echo "<td>".$guestItinerary->get_lastName().$guestItinerary->get_firstName()."</td>";  // 輸出客戶姓名(姓 + 名)
                                            echo "<td><a class='data' href='flightinfo.php?FID=".$guestItinerary->get_FID()."'>".$guestItinerary->get_FName()."</a></td>";  // 輸出航班名稱, 並連結到航班資訊頁

                                            echo "<td>".$guestItinerary->get_source()."</td>";  // 輸出出發地點
                                            echo "<td>".$guestItinerary->get_dest()."</td>";  // 輸出目的地點
                                            echo "<td>".$guestItinerary->get_travelDate()."</td>";  // 輸出出發日期
                                            echo "</tr>";  // 輸出表格列結束標籤
                                        }
                                        echo "</table>";  // 輸出表格結束標籤

                                        echo "<br><a href='confirmreservation.php?action=cancel&IID=".$IID."'>取消訂票</a>";  // 輸出取消訂票的連結, 網址帶 action=cancel 與訂票編號
                                    }
                                    else{  // 否則(找不到訂票)
                                        echo "<br><br><h3>沒有找到訂票編號, 請再次檢查訂票編號</h3>";  // 輸出找不到訂票的訊息
                                        echo "<h4><a href='confirmreservation.php'>請再試一次</a></h4>";  // 輸出重試的連結
                                    }                                    
                                }
                                else{  // 否則(是取消操作)
                                    // 客戶取消訂票                                    
                                    $result = cancelReservation($IID);  // 呼叫函數取消訂票
                                    if($result == 0){  // 傳回 0 代表取消成功
                                        echo "<h2>取消訂票</h2>";  // 輸出標題
                                        echo "<h4>你的訂票資料已經取消. 是否保留客戶資料來處理新訂票.</h4>";  // 輸出取消成功訊息
                                        echo "<p><a href='processitinerary.php'>建立新訂票</a></p>";  // 輸出建立新訂票的連結
                                    }
                                }
                            }
                            else {  // 否則(沒有輸入訂票編號): 顯示下方查詢表單
                            ?>
                                <form action="confirmreservation.php">
                                   <input class="form_tfield" type="text" name="IID" value=""/>
                                   <input class="form_submitb" name="imageField" type="submit" value="送出"/>
                                </form>
                                <div id="note">
                                   <p>請輸入訂票編號. (例如: 5)</p>
                                </div>
                        <?php
                            }
                        ?>                        
                        <!--body ends-->
                    </div>                    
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