<!DOCTYPE html>      
<html>
    <head>
        <meta charset="utf-8" />
        <title>顯示航班資訊</title>
        <meta name="keywords" content="fight info, info" />
        <meta name="description" content="This page provides flight info." />
        <link href="css/default.css" rel="stylesheet" type="text/css" />
    </head>
    <?php
        include("itinerarymanager.php");  // 含括資料庫操作函數檔
        $FID = 0;  // 航班編號預設 0, 代表查詢全部航班
        if(isset($_REQUEST["FID"])){  // 如果網址有傳入 FID 參數
            $FID = $_REQUEST["FID"];  // 取得指定的航班編號
        }
    ?>    
    <body>
        <div id="wrapper">
        <?php include 'include/header.php'; ?>
            <!-- end div#header -->
            <div id="page">
                <div id="content">
                    <div id="welcome">
                        <h1>顯示航班資訊</h1>
                        <p>
                            您可以透過我們廣泛舒適的航班，了解我們航班可以到達的城市。
                        </p>
                        <!-- Fetch Rows -->
                        <table class="aatable">
                            <tr>
                                <th>航班編號</th>
                                <th>航班名稱</th>
                                <th>起飛地點</th>
                                <th>降落地點</th>                                 
                            </tr>
                            <?php
                            $flightData = getFlightInfo($FID);  // 呼叫函數取得航班資訊(Flight 物件陣列)
                            
                            for($index=0;$index < count($flightData);$index++){  // for 迴圈逐筆處理航班資料
                                $flight = $flightData[$index];  // 取出一筆 Flight 物件
                                echo "<tr>";  // 輸出表格列開始標籤
                                echo "<td>".$flight->get_FID()."</td>";  // 輸出航班編號
                                echo "<td>".$flight->get_FName()."</td>";  // 輸出航班名稱
                            
                                echo "<td>".$flight->get_source()."</td>";  // 輸出起飛地點
                                echo "<td>".$flight->get_dest()."</td>";  // 輸出降落地點
                            
                                echo "</tr>";  // 輸出表格列結束標籤
                            }
                            ?>
                        </table>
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
