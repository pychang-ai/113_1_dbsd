<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch14-5Update.php</title>
<script src="jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {  // 網頁載入完成後才執行
   $("form").submit( function() {  // 表單送出時觸發此函數
      var form = $(this);  // 取得表單物件
      var $id = $('#id').val();  // 取得書號(在表單外的欄位)
      // 使用HTTP POST方法送出Ajax請求
      $.ajax({  // 呼叫$.ajax()送出非同步請求
        type: 'POST',  // HTTP方法: POST(更新資料)
        url:  'restAPI/book/update/' + $id,  // 相對路徑: 不寫死主機與埠號(原 localhost:8080), XAMPP 預設 80 埠也能呼叫 REST API
        data: form.serialize(),   // serialize()將表單欄位轉成參數字串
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
<div>
   <label for="name">書號:</label>
   <input type="text" name="id" id="id" value="P100"/>
</div><hr/>
<form action="">
<table border="1">
<tr><td>書名:</td>
   <td><input type="text" name="title" id="title" size="20" value="Python程式設計2"/></td>
</tr><tr><td>作者:</td>
   <td><input type="text" name="author" id="author" size="12" value="陳允傑"/></td>
</tr><tr><td>書價:</td>
   <td><input type="text" name="price" id="price" size="10" value="650"/>
	 </td></tr>
</table><hr/>
<input type="submit" value="更新圖書"/>
</form><br/>
<div id="result"></div>
</div>
</body>
</html>