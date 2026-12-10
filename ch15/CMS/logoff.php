<?php       
		session_start();  // 啟動 Session, 才能存取目前的 Session
		$_SESSION = array();  // 清空所有 Session 變數
		if(isset($_COOKIE[session_name()])) {  // 如果瀏覽器有 Session 的 Cookie
			setcookie(session_name(), '', time()-300, '/');  // 將 Cookie 設為過期時間, 讓瀏覽器刪除它
		}
		session_destroy();  // 銷毀伺服器上的 Session
	    header ("Location: logon.php");  // 導向登入頁面
?>