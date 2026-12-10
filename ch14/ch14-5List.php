<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch14-5List.php</title>
<script src="jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {  // 網頁載入完成後才執行
   $("form").submit( function() {  // 表單送出時觸發此函數
      // 取得表單欄位值
      var $id = $('#id').val();  // 取得書號
      // 使用HTTP GET方法送出Ajax請求
      $.ajax({  // 呼叫$.ajax()送出非同步請求
        type: 'GET',  // HTTP方法: GET
        url:  'restAPI/book/list/' + $id,  // 相對路徑: 不寫死主機與埠號(原 localhost:8080), XAMPP 預設 80 埠也能呼叫 REST API
        success: function(data) {  // 請求成功時執行, data是傳回的JSON
          // 顯示傳回的資料
          $("#result").empty();  // 清空結果區
          $.each(data["output"], function (key, val) {  // 走訪output中的每一本書
               var str = '<li id="' + key + '">' +  // 建立<li>標籤, id為索引
                   val.bookid + ' : ' + val.booktitle + ' : ' +  // 內容: 書號、書名
                   val.bookauthor + ' : ' + val.bookprice + '</li>';  // 作者、書價
               $("#result").append(str);  // 加入到清單中
          });
        } 
      });
      return false;  // 傳回false避免表單真正送出
   });
});
</script>
</head>
<body>
<ul id="books"></ul>    
<form action="">
    <div>
        <label for="name">書號:</label>
        <input type="text" name="id" id="id" value="P703"/>
    </div><br/>
    <input type="submit" value="查詢圖書">  
</form><br/>
<ul id="result"></ul>
</div>
</body>
</html>