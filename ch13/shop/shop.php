<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>shop.php</title>
<?php
// 設定報告等級
error_reporting(E_ERROR | E_WARNING);  // 只顯示錯誤與警告訊息
require_once "class.Cart.php";  // 插入購物車的PHP類別檔
session_start();    // 啟用交談期
$cart =& $_SESSION['classCart']; // 指向購物車物件
if( !is_object($cart) ) {  // session中還沒有購物車物件
   $cart = new Cart([  // 建立購物車物件
      "cartMaxItem"      => 0,  // 0表示商品項數不限制
      "itemMaxQuantity"  => 99,  // 每項商品最多99個
      "useCookie"        => false,  // 不使用cookie, 改用session儲存
   ]);  // 選項陣列與建構子結束
}
$msg = "";  // 訊息字串初值為空
// 檢查是否是表單送回
if ( isset($_POST["Order"]) ) {        // 按下「訂購」按鈕送出表單才執行
   // 新增至購物車
   $id = $_POST["BookID"];  // 取得表單欄位
   $title = $_POST["BookTitle"];  // 取得書名
   $price = $_POST["BookPrice"];  // 取得價格
   $quantity = $_POST["Quantity"];  // 取得數量
   if ( $quantity == "" ) $quantity = 1;  // 沒填數量就預設為1
   $cart->add($id,$quantity,[  // 將商品加入購物車
      "price" => $price,  // 屬性: 價格
      "title" => $title  // 屬性: 書名
   ]);  // 屬性陣列與add()呼叫結束
   $msg = "<font color='red'>已將選購商品".$id;  // 建立顯示給使用者的訊息
   $msg .= "放入購物車!</font><br/>";  // 接續訊息字串
}
?>
</head>
<body bgcolor="#FFCC77" text="blue">
<center><table border="0">
<tr bgcolor="#CC99FF">
   <td>編號</td><td>圖書名稱</td>
   <td>價格</td><td>數量</td><td>訂購</td>
</tr>
<?php
// 插入函式庫的PHP檔案
require_once("dataAccess.php");  // require_once: 只插入一次
// 建立dataAccess物件的資料庫連接
$dao = new dataAccess("localhost","root",  // 建立物件並傳入主機與帳號
                      "A12345678","shop");  // 接續傳入密碼與資料庫名稱
$sql = "SELECT * FROM books";  // 建立SQL指令字串
$dao->fetchDB($sql);  // 執行SQL查詢指令字串
$flag = false;  // 旗標變數, 用來交替顯示列的色彩
// 顯示資料庫內容
while ( $row = $dao->getRecord() ) {  // 每次取出一筆記錄, 直到沒有記錄
   if ($flag) {  // 旗標為true時
      $flag = false;  // 切換旗標
      $color="#FF99CC";  // 設定列的色彩
   } else {  // 否則
      $flag = true;  // 切換旗標
      $color="#99FFC";  // 設定另一種列的色彩
   }
   // 顯示選購商品的表單
?>
<form action="shop.php" method="post">
   <input type="hidden" name="BookID" 
          value="<?php echo $row["bookid"] ?>"/>
   <input type="hidden" name="BookTitle" 
          value="<?php echo $row["booktitle"] ?>"/>
   <input type="hidden" name="BookPrice"
          value="<?php echo $row["bookprice"]; ?>"/>
<tr bgcolor="<?php echo $color ?>">
   <td><?php echo $row["bookid"] ?></td>
   <td><?php echo $row["booktitle"] ?></td>
   <td><?php echo $row["bookprice"] ?></td>
   <td valign="top">
   <input type="text" size="5" name="Quantity" value="1"/>
   </td><td valign="top">
      <input type="submit" name="Order" value="訂購"/>
   </td>
</tr>
</form>
<?php
} ?>
</table><?php echo $msg ?>
<hr/>| <a href="shop.php">網路商店</a>
| <a href="shoppingcart.php">檢視購物車內容</a> |
</center>
</body>
</html>
