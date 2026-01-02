<?php
// Test script để kiểm tra gửi email OTP
require_once '../models/database.php';
require_once '../mail/index.php';

$mail = new Mailer();

// Thông tin test
$test_email = 'luyenden1607@gmail.com'; // Email bạn vừa đăng ký
$test_name = 'Test User';
$test_otp = '123456';

echo "<h2>Testing OTP Email Sending...</h2>";
echo "<p>Sending to: <strong>$test_email</strong></p>";
echo "<p>OTP Code: <strong>$test_otp</strong></p>";
echo "<hr>";

try {
    $emailTitle = 'Mã OTP xác thực tài khoản - Shop BBK (TEST)';
    $emailContent = "
        <div style='font-family: Arial, sans-serif; padding: 20px; background-color: #f4f4f4;'>
            <div style='max-width: 600px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 10px;'>
                <h2 style='color: #333; text-align: center;'>Xác Thực Tài Khoản (TEST)</h2>
                <p style='color: #666; font-size: 16px;'>Xin chào <strong>$test_name</strong>,</p>
                <p style='color: #666; font-size: 16px;'>Đây là email test từ hệ thống OTP.</p>
                <div style='background-color: #f8f9fa; padding: 20px; text-align: center; margin: 20px 0; border-radius: 5px;'>
                    <p style='color: #666; margin: 0 0 10px 0;'>Mã OTP test của bạn là:</p>
                    <h1 style='color: #007bff; font-size: 36px; margin: 10px 0; letter-spacing: 5px;'>$test_otp</h1>
                    <p style='color: #999; font-size: 14px; margin: 10px 0 0 0;'>Đây là email test</p>
                </div>
                <p style='color: #666; font-size: 16px;'>Nếu bạn nhận được email này, tức là hệ thống gửi email đang hoạt động tốt!</p>
            </div>
        </div>
    ";
    
    echo "<p>Đang gửi email...</p>";
    $mail->sendMail($emailTitle, $emailContent, $test_email);
    echo "<p style='color: green;'><strong>✅ Gửi email thành công!</strong></p>";
    echo "<p>Vui lòng kiểm tra hộp thư email của bạn (có thể trong Spam/Junk)</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>❌ Lỗi khi gửi email:</strong></p>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}

echo "<hr>";
echo "<p><a href='../controllers/user.php?action=dangky'>← Quay lại đăng ký</a></p>";
?>
