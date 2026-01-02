<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VNPay - Cổng thanh toán</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }
        .header {
            text-align: center;
            padding: 20px;
            background: white;
            border-radius: 10px 10px 0 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header img {
            height: 40px;
        }
        .container {
            max-width: 500px;
            margin: 20px auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .order-info {
            background: #f8f9fa;
            padding: 20px;
            border-bottom: 2px solid #e9ecef;
        }
        .order-info h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .order-info p {
            margin: 8px 0;
            color: #666;
            font-size: 14px;
        }
        .order-info .amount {
            font-size: 24px;
            color: #0088cc;
            font-weight: bold;
            margin-top: 10px;
        }
        .payment-form {
            padding: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #0088cc;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        .btn-primary {
            background: #0088cc;
            color: white;
        }
        .btn-primary:hover {
            background: #006699;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,136,204,0.3);
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .test-info {
            background: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: none; /* Hidden */
        }
        .test-info h4 {
            color: #856404;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .test-info p {
            color: #856404;
            font-size: 13px;
            margin: 5px 0;
        }
        .secure-badge {
            text-align: center;
            padding: 15px;
            color: #28a745;
            font-size: 12px;
        }
        .secure-badge i {
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <svg width="120" height="40" viewBox="0 0 120 40">
                <text x="10" y="28" font-family="Arial" font-size="24" font-weight="bold" fill="#0088cc">VNPAY</text>
            </svg>
        </div>
        
        <?php
        // Lấy thông tin từ URL
        $vnp_TxnRef = isset($_GET['vnp_TxnRef']) ? $_GET['vnp_TxnRef'] : 'N/A';
        $vnp_Amount = isset($_GET['vnp_Amount']) ? $_GET['vnp_Amount'] / 100 : 0;
        $vnp_OrderInfo = isset($_GET['vnp_OrderInfo']) ? $_GET['vnp_OrderInfo'] : 'N/A';
        $vnp_ReturnUrl = isset($_GET['vnp_ReturnUrl']) ? $_GET['vnp_ReturnUrl'] : '';
        ?>
        
        <div class="order-info">
            <h3>Thông tin đơn hàng</h3>
            <p><strong>Mã đơn hàng:</strong> <?= htmlspecialchars($vnp_TxnRef) ?></p>
            <p><strong>Nội dung:</strong> <?= htmlspecialchars($vnp_OrderInfo) ?></p>
            <p class="amount"><?= number_format($vnp_Amount) ?> VND</p>
        </div>
        
        <form class="payment-form" method="POST" action="vnpay_simulator_process.php">
            <input type="hidden" name="vnp_TxnRef" value="<?= htmlspecialchars($vnp_TxnRef) ?>">
            <input type="hidden" name="vnp_Amount" value="<?= htmlspecialchars($_GET['vnp_Amount'] ?? 0) ?>">
            <input type="hidden" name="vnp_OrderInfo" value="<?= htmlspecialchars($vnp_OrderInfo) ?>">
            <input type="hidden" name="return_url" value="<?= htmlspecialchars($vnp_ReturnUrl) ?>">
            
            <div class="test-info">
                <h4>🧪 Môi trường Test - Thông tin thẻ mẫu:</h4>
                <p><strong>Số thẻ:</strong> 9704 1985 2619 1432 198</p>
                <p><strong>Tên chủ thẻ:</strong> NGUYEN VAN A</p>
                <p><strong>Ngày hết hạn:</strong> 07/15</p>
                <p><strong>Mã OTP:</strong> 123456</p>
            </div>
            
            <div class="form-group">
                <label>Ngân hàng</label>
                <select name="bank_code" required>
                    <option value="NCB">Ngân hàng NCB</option>
                    <option value="VIETCOMBANK">Vietcombank</option>
                    <option value="VIETINBANK">VietinBank</option>
                    <option value="BIDV">BIDV</option>
                    <option value="AGRIBANK">Agribank</option>
                    <option value="TECHCOMBANK">Techcombank</option>
                    <option value="ACB">ACB</option>
                    <option value="MBBANK">MB Bank</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Số thẻ</label>
                <input type="text" name="card_number" placeholder="9704 1985 2619 1432 198" 
                       pattern="[0-9\s]+" maxlength="23" required>
            </div>
            
            <div class="form-group">
                <label>Tên chủ thẻ</label>
                <input type="text" name="card_holder" placeholder="NGUYEN VAN A" 
                       style="text-transform: uppercase" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Ngày hết hạn</label>
                    <input type="text" name="expiry_date" placeholder="MM/YY" 
                           pattern="[0-9]{2}/[0-9]{2}" maxlength="5" required>
                </div>
                <div class="form-group">
                    <label>Mã OTP</label>
                    <input type="text" name="otp" placeholder="123456" 
                           pattern="[0-9]{6}" maxlength="6" required>
                </div>
            </div>
            
            <button type="submit" name="action" value="success" class="btn btn-primary">
                🔒 Xác nhận thanh toán
            </button>
            
            <button type="submit" name="action" value="cancel" class="btn btn-secondary">
                ❌ Hủy giao dịch
            </button>
        </form>
        
        <div class="secure-badge">
            🔒 Giao dịch được mã hóa và bảo mật
        </div>
    </div>
    
    <script>
        // Auto-format card number
        document.querySelector('input[name="card_number"]').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formattedValue;
        });
        
        // Auto-format expiry date
        document.querySelector('input[name="expiry_date"]').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                e.target.value = value.substring(0, 2) + '/' + value.substring(2, 4);
            } else {
                e.target.value = value;
            }
        });
    </script>
</body>
</html>
