<!DOCTYPE html>
<html>    
<head>
<meta charset="utf-8" />
<title>shoppingcart.php</title>
</head>
<body bgcolor="#FFCC77" text="blue">
<center><table border="0">
<tr bgcolor="#CC99FF">
   <td>功能</td><td>商品編號</td><td>商品名稱</td>
   <td>訂價</td><td>數量</td><td>小計</td></tr>
<?php
// 設定報告等級
error_reporting(E_ERROR | E_WARNING);  // 只顯示錯誤與警告訊息
require_once "class.Cart.php";  // 插入購物車的PHP類別檔
session_start();  // 啟用交談期
$cart =& $_SESSION['classCart']; // 指向購物車物件
if( !is_object($cart) ) {  // session中還沒有購物車物件
   $cart = new Cart([  // 建立購物車物件
      "cartMaxItem"      => 0,  // 0表示商品項數不限制
      "itemMaxQuantity"  => 99,  // 每項商品最多99個
      "useCookie"        => false,  // 不使用cookie, 改用session儲存
   ]);  // 選項陣列與建構子結束
} 
$flag = false;  // 旗標變數, 用來交替顯示列的色彩
if(!$cart->isEmpty()) { // 檢查購物車是否有商品
   $total = 0;  // 總金額初值為0
   // 顯示購物車的內容
   foreach($cart->getItems() as $items) {  // 走訪購物車中每一個商品編號
	   if ($flag) {   // 切換顯示色彩
         $flag = false;  // 切換旗標
         $color="#FF99CC";  // 設定列的色彩
      } else {  // 否則
         $flag = true;  // 切換旗標
         $color="#99FFC";  // 設定另一種列的色彩
      }      
      foreach($items as $item) {  // 走訪同編號的每一項商品
         $quantity = $item['quantity'];  // 取得數量
         $price = $item['attributes']['price'];  // 取得價格
         $subtotal = $quantity * $price;  // 計算小計 = 數量 x 價格
         echo "<tr bgcolor='".$color."'>";  // 輸出表格列開頭
         echo "<td><a href='delete.php?Id=".$item['id']."'>";  // 輸出刪除商品的超連結
         echo "刪除</a></td>";       // 超連結文字
         // 顯示選購的商品資料
         echo "<td>".$item['id']."</td>";  // 顯示商品編號
         echo "<td>".$item['attributes']['title']."</td>";  // 顯示商品名稱
         echo "<td>".number_format($price,2)."</td>";  // 顯示價格(2位小數)
         echo "<td>".$quantity."</td>";  // 顯示數量
         echo "<td>".number_format($subtotal,2)."</td>";  // 顯示小計(2位小數)
      }
      $total = $total + $subtotal;  // 累加到總金額
   }
   echo "<tr bgcolor=yellow><td colspan='6' align='right'>";  // 輸出總金額的表格列
   echo "總金額 = NT$".number_format($total,2)."元</td></tr>";	  // 顯示總金額
} 
else {  // 否則(購物車是空的)
   echo "目前購物車沒有選購商品!";  // 顯示購物車沒有商品
}
?>
</table>
<hr/> | <a href="shop.php">網路商店</a>
| <a href="shoppingcart.php">檢視購物車內容</a> |
</center>
</body>
</html>