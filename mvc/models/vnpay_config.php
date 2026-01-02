<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
  
$vnp_TmnCode = "DEMOV210"; // Demo merchant code - supports full testing
$vnp_HashSecret = "RAOEXHYVSDDIIENYWSLDIIZTANXUXZFJ"; // Demo secret key

// Use dynamic host/port
$protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
$base_path = "/A/btlphp/Thoitrang/mvc/";

$vnp_Url = "http://localhost/A/btlphp/Thoitrang/mvc/vnpay_simulator.php"; // Simulator usually stays on standard port or needs adjustment? 
// Actually if simulator is local, it should match host too
$vnp_Url = $protocol . $host . $base_path . "vnpay_simulator.php";

$vnp_Returnurl = $protocol . $host . $base_path . "controllers/user.php?action=vnpay_return";
$vnp_apiUrl = "http://sandbox.vnpayment.vn/merchant_webapi/merchant.html";
$apiUrl = "https://sandbox.vnpayment.vn/merchant_webapi/api/transaction";
//Config input format
//Expire
$startTime = date("YmdHis");
$expire = date('YmdHis',strtotime('+15 minutes',strtotime($startTime)));
