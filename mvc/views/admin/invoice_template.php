<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hóa Đơn #<?= $order_id ?> - BBK Shop</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f5f5;
            padding: 20px;
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 3px solid #007bff;
        }
        
        .company-info {
            flex: 1;
        }
        
        .company-logo {
            max-width: 150px;
            height: auto;
            margin-bottom: 15px;
        }
        
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 5px;
        }
        
        .company-details {
            font-size: 13px;
            color: #666;
            line-height: 1.8;
        }
        
        .invoice-title {
            text-align: right;
            flex: 1;
        }
        
        .invoice-title h1 {
            font-size: 32px;
            color: #007bff;
            margin-bottom: 10px;
        }
        
        .invoice-number {
            font-size: 16px;
            color: #666;
        }
        
        .invoice-date {
            font-size: 14px;
            color: #999;
            margin-top: 5px;
        }
        
        .customer-info {
            background: #f8f9fa;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 5px;
        }
        
        .customer-info h3 {
            color: #007bff;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 8px;
        }
        
        .info-label {
            font-weight: bold;
            width: 150px;
            color: #555;
        }
        
        .info-value {
            flex: 1;
            color: #333;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .items-table thead {
            background: #007bff;
            color: white;
        }
        
        .items-table th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }
        
        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .items-table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .totals-section {
            margin-left: auto;
            width: 350px;
            margin-bottom: 40px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .total-row.grand-total {
            font-size: 20px;
            font-weight: bold;
            color: #007bff;
            border-top: 2px solid #007bff;
            border-bottom: 2px solid #007bff;
            margin-top: 10px;
            padding-top: 15px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }
        
        .status-pending { background: #fff3cd; color: #856404; }
        .status-shipping { background: #d1ecf1; color: #0c5460; }
        .status-completed { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        
        .footer {
            text-align: center;
            padding-top: 30px;
            border-top: 2px solid #dee2e6;
            color: #666;
            font-size: 13px;
        }
        
        .footer p {
            margin: 5px 0;
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #007bff;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .print-button:hover {
            background: #0056b3;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .invoice-container {
                box-shadow: none;
                padding: 20px;
            }
            
            .print-button {
                display: none;
            }
        }
    </style>
</head>
<body>
    <button class="print-button" onclick="window.print()">
        <i class="fas fa-print"></i> In Hóa Đơn
    </button>
    
    <div class="invoice-container">
        <!-- Header -->
        <div class="invoice-header">
            <div class="company-info">
                <?php if ($company && !empty($company['logo'])): ?>
                    <img src="<?= IMAGE . $company['logo'] ?>" alt="Company Logo" class="company-logo">
                <?php endif; ?>
                <div class="company-name">BBK Shop</div>
                <div class="company-details">
                    <?php if ($company): ?>
                        <?= htmlspecialchars($company['adress_info'] ?? '') ?><br>
                        Điện thoại: <?= htmlspecialchars($company['phone_info'] ?? '') ?><br>
                        Email: <?= htmlspecialchars($company['email_info'] ?? '') ?>
                    <?php else: ?>
                        Địa chỉ: Hà Nội<br>
                        Điện thoại: 392748463<br>
                        Email: luyenden@gmail.com
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="invoice-title">
                <h1>HÓA ĐƠN</h1>
                <div class="invoice-number">Số: #<?= str_pad($order_id, 6, '0', STR_PAD_LEFT) ?></div>
                <div class="invoice-date">Ngày: <?= date('d/m/Y', strtotime($order['date_order'])) ?></div>
            </div>
        </div>
        
        <!-- Customer Info -->
        <div class="customer-info">
            <h3>Thông Tin Khách Hàng</h3>
            <div class="info-row">
                <span class="info-label">Họ và tên:</span>
                <span class="info-value"><?= htmlspecialchars($order['name_order']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Số điện thoại:</span>
                <span class="info-value"><?= htmlspecialchars($order['phone_order']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Email:</span>
                <span class="info-value"><?= htmlspecialchars($order['email_order']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Địa chỉ:</span>
                <span class="info-value"><?= htmlspecialchars($order['adress_order']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Trạng thái:</span>
                <span class="info-value">
                    <?php
                    $status_classes = [0 => 'pending', 1 => 'shipping', 2 => 'completed', 3 => 'cancelled'];
                    $status_names = [0 => 'Chờ xác nhận', 1 => 'Đang giao hàng', 2 => 'Hoàn thành', 3 => 'Đã hủy'];
                    $status = $order['action'];
                    ?>
                    <span class="status-badge status-<?= $status_classes[$status] ?>">
                        <?= $status_names[$status] ?>
                    </span>
                </span>
            </div>
            <?php if (!empty($order['content_order'])): ?>
            <div class="info-row">
                <span class="info-label">Ghi chú:</span>
                <span class="info-value"><?= htmlspecialchars($order['content_order']) ?></span>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Sản phẩm</th>
                    <th class="text-center">Số lượng</th>
                    <th class="text-right">Đơn giá</th>
                    <th class="text-right">Giảm giá</th>
                    <th class="text-right">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $stt = 1;
                foreach ($items as $item): 
                    $price = $item['price_pro'];
                    $sale = $item['sale_pro'];
                    $final_price = $price - ($price * $sale / 100);
                    $line_total = $final_price * $item['quantity_detail'];
                ?>
                <tr>
                    <td class="text-center"><?= $stt++ ?></td>
                    <td><?= htmlspecialchars($item['title_pro']) ?></td>
                    <td class="text-center"><?= $item['quantity_detail'] ?></td>
                    <td class="text-right"><?= number_format($price) ?>đ</td>
                    <td class="text-right"><?= $sale ?>%</td>
                    <td class="text-right"><strong><?= number_format($line_total) ?>đ</strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <!-- Totals -->
        <div class="totals-section">
            <div class="total-row">
                <span>Tạm tính:</span>
                <span><?= number_format($subtotal) ?>đ</span>
            </div>
            <div class="total-row">
                <span>Phí vận chuyển:</span>
                <span><?= number_format($shipping_fee) ?>đ</span>
            </div>
            <?php if ($discount > 0): ?>
            <div class="total-row">
                <span>Giảm giá:</span>
                <span>-<?= number_format($discount) ?>đ</span>
            </div>
            <?php endif; ?>
            <div class="total-row grand-total">
                <span>TỔNG CỘNG:</span>
                <span><?= number_format($total) ?>đ</span>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p><strong>Cảm ơn quý khách đã mua hàng tại BBK Shop!</strong></p>
            <p>Hotline: 392748463 | Email: luyenden@gmail.com</p>
            <p style="margin-top: 15px; font-size: 11px;">
                Hóa đơn này được tạo tự động bởi hệ thống - Ngày in: <?= date('d/m/Y H:i') ?>
            </p>
        </div>
    </div>
    
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
