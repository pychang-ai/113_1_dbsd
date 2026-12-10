<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>ch14-3-4.php</title>
<script src="jquery-3.6.0.min.js"></script>
</head>
<body>
<script>
$(document).ready(function () {  // 網頁載入完成後才執行
    $.getJSON('getTitleJSON.php', function (data) {  // 取得getTitleJSON.php傳回的JSON資料
        $("#result").empty();  // 清空清單
        $.each(data, function (key, val) {  // 走訪JSON陣列的每一本書
            var str = '<li id="' + key + '">' +  // 建立<li>標籤, id為索引
                val.Id + ':' + val.Title + '</li>';  // 內容是書號與書名
            $("#result").append(str);  // 加入到清單中
        });
    });
});
</script>
<h1>圖書清單</h1>
<ul id="result"></ul>
</body>
</html>
