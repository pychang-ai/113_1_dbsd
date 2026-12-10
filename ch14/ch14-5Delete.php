<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch14-5Delete.php</title>
<script src="jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {  // 網頁載入完成後才執行
   $("form").submit( function() {  // 表單送出時觸發此函數
      // 取得表單欄位值
      var $id = $('#id').val();  // 取得書號
      // 使用HTTP GET方法送出Ajax請求
      $.ajax({  // 呼叫$.ajax()送出非同步請求
        type: 'GET',  // HTTP方法: GET
        url:  'restAPI/book/delete/' + $id,  // 相對路徑: 不寫死主機與埠號(原 localhost:8080), XAMPP 預設 80 埠也能呼叫 REST API
        success: function(data) {  // 請求成功時執行, data是傳回的JSON
          // 顯示傳回的資料
          $("#result").empty();  // 清空結果區
          $.each(data["output"], function (key, val) {  // 走訪output中的每一個鍵值
               $("#result").append("<b>" + key + ":" + val + "</b>");  // 顯示鍵與值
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
        <input type="text" name="id" id="id" value="P100"/>
    </div><br/>
    <input type="submit" value="刪除圖書">  
</form><br/>
<div id="result"></div>
</div>
</body>
</html>