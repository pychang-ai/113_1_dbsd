<!-- 程式範例：delete.php -->  f
<?php
$id = $_GET["Id"];  // 取得URL參數
// 設定報告等級
error_reporting(E_ERROR | E_WARNING);  // 只顯示錯誤與警告訊息
require_once "class.Cart.php";  // 插入購物車的PHP類別檔
session_start();  // 啟用交談期
$cart =& $_SESSION['classCart']; // 指向購物車物件
if( !is_object($cart) ) {
   $cart = new Cart([  // 建立購物車物件
      "cartMaxItem"      => 0,  // 0表示商品項數不限制
      "itemMaxQuantity"  => 99,  // 每項商品最多99個
      "useCookie"        => false,  // 不使用cookie, 改用session儲存
   ]);  // 選項陣列與建構子結束
} 
$cart->remove($id);  // 刪除商品
header("Location: shoppingcart.php");  // 轉址
?>