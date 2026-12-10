<?php

use Illuminate\Support\Facades\Route; // 匯入 Route 類別, 用來定義網址與處理程式的對應

Route::get('/', function () { // 定義 GET 請求的首頁路由 "/"
    return view('welcome'); // 回傳 resources/views/welcome.blade.php 畫面
}); // 路由定義結束
