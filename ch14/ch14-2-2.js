$(document).ready(function() {  // 網頁載入完成後才執行
   $("form").submit( function() {  // 表單送出時觸發此函數
      // 取得表單欄位值
      var typeVal = $('#type').val();  // 取得下拉選單的值(date或time)
      var nameVal = $('#name').val();  // 取得姓名欄位的值
      // 使用HTTP GET方法送出Ajax請求
      $.ajax({  // 呼叫$.ajax()送出非同步請求
        type: 'GET',  // HTTP方法: GET
        url:  'getDateTime.php',  // 請求的伺服端程式
        data: { name : nameVal,  // 傳送的參數: 姓名
                type : typeVal },   // 傳送的參數: 類型
        success: function(data) {  // 請求成功時執行, data是傳回的XML
          // 顯示傳回的資料
          $('#date').html($(data).find('date').text());  // 從XML找出date元素的文字並顯示
          $('#myname').html($(data).find('name').text());  // 從XML找出name元素的文字並顯示
        } 
      });
      return false;  // 傳回false避免表單真正送出
   });
   $('a.tabs').click(function() {  // 按下class為tabs的超連結時觸發
      $.ajax({  // 送出非同步請求
        type: 'GET',  // HTTP方法: GET
        url:  'postDateTime.php',  // 請求的程式(不存在, 用來示範錯誤)
        error: function() {  // 請求失敗時執行
           alert("載入網頁錯誤!");  // 顯示錯誤訊息
        },        
        success: function(data) {  // 請求成功時執行
           alert("載入網頁成功!");  // 顯示成功訊息
        } 
      });    
      return false;  // 傳回false避免超連結換頁
   });
});