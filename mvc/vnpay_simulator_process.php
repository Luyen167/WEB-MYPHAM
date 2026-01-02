<?php
// Xử lý form thanh toán
$vnp_TxnRef = $_POST['vnp_TxnRef'] ?? '';
$vnp_Amount = $_POST['vnp_Amount'] ?? 0;
$vnp_OrderInfo = $_POST['vnp_OrderInfo'] ?? '';
$return_url = $_POST['return_url'] ?? '';
$action = $_POST['action'] ?? 'success';

// Validate thông tin thẻ (giả lập)
$card_number = str_replace(' ', '', $_POST['card_number'] ?? '');
$card_holder = $_POST['card_holder'] ?? '';
$expiry_date = $_POST['expiry_date'] ?? '';
$otp = $_POST['otp'] ?? '';
$bank_code = $_POST['bank_code'] ?? 'NCB';

// Kiểm tra thông tin thẻ test
$valid_card = ($card_number == '9704198526191432198' && 
               strtoupper($card_holder) == 'NGUYEN VAN A' && 
               $expiry_date == '07/15' && 
               $otp == '123456');

// Xác định response code
if ($action == 'cancel') {
    $vnp_ResponseCode = '24'; // User cancelled
} elseif (!$valid_card) {
    $vnp_ResponseCode = '07'; // Invalid card info
} else {
    $vnp_ResponseCode = '00'; // Success
}

$vnp_TransactionNo = ($vnp_ResponseCode == '00') ? rand(10000000, 99999999) : 0;
$vnp_PayDate = date('YmdHis');

// Tạo SecureHash
require_once("models/vnpay_config.php");

$inputData = array(
    "vnp_Amount" => $vnp_Amount,
    "vnp_BankCode" => $bank_code,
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
    "&vnp_BankCode=" . urlencode($bank_code) .
    "&vnp_PayDate=" . urlencode($vnp_PayDate) .
    "&vnp_TmnCode=" . urlencode($vnp_TmnCode) .
    "&vnp_SecureHash=" . urlencode($vnp_SecureHash);

header("Location: " . $redirect_url);
exit();
?>
