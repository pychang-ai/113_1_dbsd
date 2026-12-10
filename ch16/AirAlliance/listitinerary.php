<!DOCTYPE html>  
<?php
    include("itinerarymanager.php");  // 含括資料庫操作函數檔
?>
<html>
    <head>
        <meta charset="utf-8" />
        <title>顯示訂票資料</title>
        <meta name="keywords" content="itinerary, list" />
        <meta name="description" content="This page provides a list of all itineraries" />
        <link href="css/default.css" rel="stylesheet" type="text/css" />
    </head>    
    <body>
        <div id="wrapper">
             <?php include 'include/header.php'; ?>
            <!-- end div#header -->
            <div id="page">
                <div id="content">
                    <div id="welcome">
                        <h1>顯示航班的訂票清單</h1>
                        <p>
                            顯示目前航班的所有訂票清單。
                        </p>
                        <!-- Fetch Rows -->
                               <table class="aatable">
                                   <tr>
                                    <th>客戶姓名</th>
                                    <th>航班名稱</th>
                                    <th>出發地點</th>
                                    <th>目的地點</th>
                                    <th>出發日期</th>                                     
                                </tr>
                                <?php
                                    $itineraryData = getItinerary(0);  // 傳入 0 取得所有訂票資料
                                    
                                    for($index=0;$index < count($itineraryData);$index++){  // for 迴圈逐筆處理訂票資料
                                        $guestItinerary = $itineraryData[$index];  // 取出一筆 GuestItinerary 物件
                                        echo "<tr>";  // 輸出表格列開始標籤
                                        echo "<td>".$guestItinerary->get_lastName().$guestItinerary->get_firstName()."</td>";  // 輸出客戶姓名(姓 + 名)
                                        echo "<td><a class='data' href='flightinfo.php?FID=".$guestItinerary->get_FID()."'>".$guestItinerary->get_FName()."</a></td>";  // 輸出航班名稱, 並連結到航班資訊頁
                                       
                                        echo "<td>".$guestItinerary->get_source()."</td>";  // 輸出出發地點
                                        echo "<td>".$guestItinerary->get_dest()."</td>";  // 輸出目的地點
                                        echo "<td>".$guestItinerary->get_travelDate()."</td>";                                        // 輸出出發日期
                                        echo "</tr>";  // 輸出表格列結束標籤
                                    }
                                ?>
                                </table>
                    </div>
                    <div id="note">
                        <p>按一下航班名稱可以顯示進一步資訊</p>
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
