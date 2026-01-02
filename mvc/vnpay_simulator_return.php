<?php
// Lấy thông tin từ simulator
$vnp_TxnRef = $_GET['vnp_TxnRef'] ?? '';
$vnp_Amount = $_GET['vnp_Amount'] ?? 0;
$vnp_OrderInfo = $_GET['vnp_OrderInfo'] ?? '';
$vnp_ResponseCode = $_GET['vnp_ResponseCode'] ?? '00';
$vnp_TransactionNo = $_GET['vnp_TransactionNo'] ?? '';
$vnp_BankCode = $_GET['vnp_BankCode'] ?? '';
$vnp_PayDate = $_GET['vnp_PayDate'] ?? '';
$return_url = $_GET['return_url'] ?? '';

// Tạo SecureHash giả (để test)
require_once("models/vnpay_config.php");

$inputData = array(
    "vnp_Amount" => $vnp_Amount,
    "vnp_BankCode" => $vnp_BankCode,
    "vnp_OrderInfo" => $vnp_OrderInfo,
    "vnp_PayDate" => $vnp_PayDate,
    "vnp_ResponseCode" => $vnp_ResponseCode,
    "vnp_TmnCode" => $vnp_TmnCode,
    "vnp_TransactionNo" => $vnp_TransactionNo,
    "vnp_TxnRef" => $vnp_TxnRef,
);

ksort($inputData);
$hashdata = "";
$i = 0;
foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashdata .= urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
}

$vnp_SecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);

// Redirect về return URL
$redirect_url = $return_url . 
    "&vnp_TxnRef=" . urlencode($vnp_TxnRef) .
    "&vnp_Amount=" . urlencode($vnp_Amount) .
    "&vnp_OrderInfo=" . urlencode($vnp_OrderInfo) .
    "&vnp_ResponseCode=" . urlencode($vnp_ResponseCode) .
    "&vnp_TransactionNo=" . urlencode($vnp_TransactionNo) .
    "&vnp_BankCode=" . urlencode($vnp_BankCode) .
    "&vnp_PayDate=" . urlencode($vnp_PayDate) .
    "&vnp_TmnCode=" . urlencode($vnp_TmnCode) .
    "&vnp_SecureHash=" . urlencode($vnp_SecureHash);

header("Location: " . $redirect_url);
exit();
?>
