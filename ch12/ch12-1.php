<!DOCTYPE html>
<html>

<head>
   <meta charset="utf-8" />
   <title>ch12-1.php</title>
</head>

<body>
   <?php
   // 是否是表單送回
   if (isset($_POST["Query"])) { // 按下「查詢」按鈕送出表單時, $_POST 才會有 Query
      // 取得SQL指令
      $sql = stripslashes($_POST["Sql"]); // 取出表單輸入的 SQL 指令, stripslashes() 去除多餘的反斜線
      echo "SQL指令:<b> $sql </b><br/>"; // 顯示要執行的 SQL 指令
      // 開啟MySQL的資料庫連接
      mysqli_report(MYSQLI_REPORT_OFF); // 關閉例外模式(PHP 8.1起預設會拋例外), 讓下方 if/or die 的錯誤處理能照課本方式運作
      $link = new mysqli("localhost", "root", "A12345678") // 建立 mysqli 物件連接伺服器, 存入 $link
         or die("無法開啟MySQL資料庫連接!<br/>"); // 若連接失敗, die() 顯示訊息並停止程式
      mysqli_select_db($link, "myschool");  // 選擇myschool資料庫
      // 執行SQL查詢
      $result = @mysqli_query($link, $sql); // 執行查詢, @ 隱藏警告, 結果集存入 $result
      if (mysqli_errno($link) != 0) { // 錯誤代碼不是 0 代表 SQL 指令有錯
         echo "錯誤代碼: " . mysqli_errno($link) . "<br/>"; // 顯示錯誤代碼
         echo "錯誤訊息: " . mysqli_error($link) . "<br/>"; // 顯示錯誤訊息
      } else { // 沒有錯誤就用表格顯示查詢結果
         echo "<br/><table border=1>"; // 輸出表格開頭標籤
         echo "<tr>"; // 開始表頭這一列
         while ($meta = mysqli_fetch_field($result)) // 每次取出一個欄位的資訊
            echo "<td>" . $meta->name . "</td>"; // 把欄位名稱輸出成表頭
         echo "</tr>"; // 結束表頭這一列
         // 取得欄位數
         $total_fields = mysqli_num_fields($result); // 取得欄位數, 供下方迴圈使用
         while ($rows = mysqli_fetch_array($result, MYSQLI_NUM)) { // 每次取出一筆記錄(數字索引), 取完就結束
            echo "<tr>"; // 開始一列
            for ($i = 0; $i < $total_fields; $i++) // 逐一跑過每一個欄位
               echo "<td>" . $rows[$i] . "</td>"; // 輸出該欄位的值
            echo "</tr>"; // 結束這一列
         }
         echo "</table>"; // 輸出表格結束標籤
         // 取得記錄數
         $total_records = mysqli_num_rows($result); // 取得查詢結果的記錄筆數
         echo "記錄總數: $total_records 筆<br/><br/>"; // 顯示記錄總數
         mysqli_free_result($result); // 釋放結果集佔用的記憶體
      }
      mysqli_close($link); // 關閉資料庫連接
   } else // 不是表單送回(第一次開啟網頁)
      $sql = "SELECT * FROM students"; // 預設在文字框中顯示的 SQL 指令
   ?>
   <form method="post" action="ch12-1.php">
      <textarea name="Sql" cols="50"><?php echo $sql ?></textarea>
      <input type="submit" name="Query" value="查詢">
   </form>
</body>

</html>