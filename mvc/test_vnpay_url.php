<?php
require_once("models/vnpay_config.php");

// Test data
$vnp_TxnRef = 12345; // Mã đơn hàng test
$vnp_OrderInfo = 'Thanh toan don hang ' . $vnp_TxnRef;
$vnp_OrderType = 'billpayment';
$vnp_Amount = 100000 * 100; // 100,000 VND
$vnp_Locale = 'vn';
$vnp_BankCode = 'NCB'; // Test với NCB
$vnp_IpAddr = '127.0.0.1';

$inputData = array(
    "vnp_Version" => "2.1.0",
    "vnp_TmnCode" => $vnp_TmnCode,
    "vnp_Amount" => $vnp_Amount,
    "vnp_Command" => "pay",
    "vnp_CreateDate" => date('YmdHis'),
    "vnp_CurrCode" => "VND",
    "vnp_IpAddr" => $vnp_IpAddr,
    "vnp_Locale" => $vnp_Locale,
    "vnp_OrderInfo" => $vnp_OrderInfo,
    "vnp_OrderType" => $vnp_OrderType,
    "vnp_ReturnUrl" => $vnp_Returnurl,
    "vnp_TxnRef" => $vnp_TxnRef,
);

if (isset($vnp_BankCode) && $vnp_BankCode != "") {
    $inputData['vnp_BankCode'] = $vnp_BankCode;
}

ksort($inputData);
$query = "";
$i = 0;
$hashdata = "";
foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashdata .= urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
    $query .= urlencode($key) . "=" . urlencode($value) . '&';
}

$vnp_Url_final = $vnp_Url . "?" . $query;
if (isset($vnp_HashSecret)) {
    $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
    $vnp_Url_final .= 'vnp_SecureHash=' . $vnpSecureHash;
}

echo "<h2>VNPay URL Test</h2>";
echo "<p><strong>Generated URL:</strong></p>";
echo "<textarea style='width:100%; height:200px;'>" . $vnp_Url_final . "</textarea>";
echo "<p><a href='" . $vnp_Url_final . "' target='_blank'>Click để test thanh toán</a></p>";
echo "<hr>";
echo "<h3>Parameters:</h3>";
echo "<pre>";
print_r($inputData);
echo "</pre>";
?>
