<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Test VNPay Direct</title>
</head>
<body>
    <h2>Test Thanh Toán VNPay</h2>
    <form action="../controllers/user.php?action=dathang" method="POST">
        <input type="hidden" name="ten_dathang" value="Nguyen Van A">
        <input type="hidden" name="diachi_dathang" value="Ha Noi">
        <input type="hidden" name="email_dathang" value="test@example.com">
        <input type="hidden" name="phone_dathang" value="0123456789">
        <input type="hidden" name="noidung_dathang" value="Test order">
        <input type="hidden" name="tong_all" value="100000">
        <input type="hidden" name="payment_method" value="VNPAY">
        <input type="hidden" name="id_dathang[]" value="1">
        <input type="hidden" name="quantity_dathang[]" value="1">
        
        <button type="submit" name="thanhtoan_donhang">Test Thanh Toán VNPay</button>
    </form>
    
    <hr>
    <p><strong>Hoặc test simulator trực tiếp:</strong></p>
    <a href="vnpay_simulator.php?vnp_TxnRef=12345&vnp_Amount=10000000&vnp_OrderInfo=Test&vnp_ReturnUrl=<?= urlencode('http://localhost/A/mvc/Thoitrang/mvc/controllers/user.php?action=vnpay_return') ?>" target="_blank">
        Click để mở VNPay Simulator
    </a>
</body>
</html>
