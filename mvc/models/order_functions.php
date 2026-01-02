<?php
// ==================== ORDER MANAGEMENT FUNCTIONS ====================

// Get order details for invoice
function get_order_invoice_data($order_id)
{
    global $post;
    
    // Get order info
    $order_sql = "SELECT o.*, u.name as customer_name, u.email as customer_email 
                  FROM `orders` o
                  LEFT JOIN `histrorys` h ON o.id_order = h.id_order
                  LEFT JOIN `users` u ON h.id_user = u.id_user
                  WHERE o.id_order = ?";
    $order = $post->select($order_sql, [$order_id]);
    
    if (empty($order)) {
        return null;
    }
    
    $order = $order[0];
    
    // Get order items
    $items_sql = "SELECT od.*, p.title_pro, p.image_pro, p.price_pro, p.sale_pro
                  FROM `order_detail` od
                  JOIN `products` p ON od.product_id = p.id_pro
                  WHERE od.order_id = ?";
    $items = $post->select($items_sql, [$order_id]);
    
    // Get company info
    $info_sql = "SELECT * FROM `info` LIMIT 1";
    $company_info = $post->select($info_sql);
    $company = !empty($company_info) ? $company_info[0] : null;
    
    return [
        'order' => $order,
        'items' => $items,
        'company' => $company
    ];
}

// Update order status with email notification
function update_order_status($order_id, $new_status, $send_email = true)
{
    global $post;
    
    try {
        // Validate status
        if (!in_array($new_status, [0, 1, 2, 3])) {
            return ['success' => false, 'message' => 'Trạng thái không hợp lệ'];
        }
        
        // Get current order
        $order_sql = "SELECT * FROM `orders` WHERE `id_order` = ?";
        $order = $post->select($order_sql, [$order_id]);
        
        if (empty($order)) {
            return ['success' => false, 'message' => 'Đơn hàng không tồn tại'];
        }
        
        $old_status = $order[0]['action'];
        
        // If cancelling order (status 3), restore product quantities
        if ($new_status == 3 && $old_status != 3) {
            $items_sql = "SELECT * FROM `order_detail` WHERE `order_id` = ?";
            $items = $post->select($items_sql, [$order_id]);
            
            foreach ($items as $item) {
                $product_sql = "SELECT `quantity_pro` FROM `products` WHERE `id_pro` = ?";
                $product = $post->select($product_sql, [$item['product_id']]);
                
                if (!empty($product)) {
                    $new_quantity = $product[0]['quantity_pro'] + $item['quantity_detail'];
                    $update_qty_sql = "UPDATE `products` SET `quantity_pro` = ? WHERE `id_pro` = ?";
                    $post->execute($update_qty_sql, [$new_quantity, $item['product_id']]);
                }
            }
        }
        
        // Update order status
        $update_sql = "UPDATE `orders` SET `action` = ? WHERE `id_order` = ?";
        $post->execute($update_sql, [$new_status, $order_id]);
        
        // Send email notification
        if ($send_email) {
            send_order_status_email($order_id, $new_status);
        }
        
        return ['success' => true, 'message' => 'Cập nhật trạng thái thành công'];
        
    } catch (Exception $e) {
        error_log("Error updating order status: " . $e->getMessage());
        return ['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()];
    }
}

// Get customer orders
function get_customer_orders($user_id, $status = null)
{
    global $post;
    
    $sql = "SELECT o.* FROM `orders` o
            JOIN `histrorys` h ON o.id_order = h.id_order
            WHERE h.id_user = ?";
    
    $params = [$user_id];
    
    if ($status !== null) {
        $sql .= " AND o.action = ?";
        $params[] = $status;
    }
    
    $sql .= " ORDER BY o.date_order DESC";
    
    return $post->select($sql, $params);
}

// Send order status change email
function send_order_status_email($order_id, $status)
{
    global $post, $mail;
    
    // Get order data
    $invoice_data = get_order_invoice_data($order_id);
    
    if (!$invoice_data) {
        return false;
    }
    
    $order = $invoice_data['order'];
    $customer_email = $order['customer_email'] ?? $order['email_order'];
    $customer_name = $order['customer_name'] ?? $order['name_order'];
    
    // Status messages
    $status_info = [
        0 => ['title' => 'Chờ xác nhận', 'color' => '#ffc107', 'message' => 'Đơn hàng của bạn đang chờ xác nhận.'],
        1 => ['title' => 'Đang giao hàng', 'color' => '#17a2b8', 'message' => 'Đơn hàng của bạn đang được giao.'],
        2 => ['title' => 'Hoàn thành', 'color' => '#28a745', 'message' => 'Đơn hàng đã được giao thành công!'],
        3 => ['title' => 'Đã hủy', 'color' => '#dc3545', 'message' => 'Đơn hàng đã bị hủy.']
    ];
    
    $info = $status_info[$status];
    
    $title = "Cập nhật đơn hàng #{$order_id} - {$info['title']}";
    
    $content = "
    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
        <div style='background-color: {$info['color']}; color: white; padding: 20px; text-align: center;'>
            <h1>BBK Shop</h1>
            <p>{$info['title']}</p>
        </div>
        
        <div style='padding: 20px; background-color: #f8f9fa;'>
            <h2>Xin chào {$customer_name},</h2>
            <p>{$info['message']}</p>
            
            <div style='background-color: white; padding: 15px; margin: 20px 0; border-radius: 5px;'>
                <h3>Thông tin đơn hàng</h3>
                <p><strong>Mã đơn hàng:</strong> #{$order_id}</p>
                <p><strong>Ngày đặt:</strong> " . date('d/m/Y H:i', strtotime($order['date_order'])) . "</p>
                <p><strong>Tổng tiền:</strong> " . number_format($order['total_order']) . "đ</p>
                <p><strong>Trạng thái:</strong> <span style='color: {$info['color']};'>{$info['title']}</span></p>
            </div>
            
            <div style='text-align: center; margin-top: 30px;'>
                <p>Cảm ơn bạn đã mua sắm tại BBK Shop!</p>
                <p>Hotline: 1900-xxxx | Email: support@bbkshop.com</p>
            </div>
        </div>
        
        <div style='background-color: #343a40; color: white; padding: 15px; text-align: center;'>
            <p style='margin: 0;'>© 2024 BBK Shop. All rights reserved.</p>
        </div>
    </div>
    ";
    
    try {
        if (isset($mail) && method_exists($mail, 'sendMail')) {
            $mail->sendMail($title, $content, $customer_email);
        }
        return true;
    } catch (Exception $e) {
        error_log("Error sending order status email: " . $e->getMessage());
        return false;
    }
}

// Get order status name
function get_order_status_name($status)
{
    $statuses = [
        0 => 'Chờ xác nhận',
        1 => 'Đang giao hàng',
        2 => 'Hoàn thành',
        3 => 'Đã hủy'
    ];
    
    return $statuses[$status] ?? 'Không xác định';
}

// Get order status badge class
function get_order_status_badge($status)
{
    $badges = [
        0 => 'warning',
        1 => 'info',
        2 => 'success',
        3 => 'danger'
    ];
    
    return $badges[$status] ?? 'secondary';
}
