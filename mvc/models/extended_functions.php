<?php
// Extended functions for e-commerce features
// Include this file in function.php

// ==================== PHASE 1: ADVANCED SEARCH & FILTER ====================

// Lấy danh sách brand để hiển thị filter
function get_brands_list()
{
    global $post;
    $sql = "SELECT DISTINCT `brand` FROM `products` WHERE `brand` IS NOT NULL AND `brand` != '' ORDER BY `brand`";
    return $post->select($sql);
}

// Lấy range giá min-max
function get_price_range_data()
{
    global $post;
    $sql = "SELECT MIN(`price_pro`) as min_price, MAX(`price_pro`) as max_price FROM `products`";
    return $post->select($sql);
}

// Tìm kiếm & lọc sản phẩm nâng cao
function filter_products_advanced($params = [])
{
    global $post;
    $sql = "SELECT * FROM `products` WHERE 1=1";
    
    // Search keyword
    if (!empty($params['search'])) {
        $search = $params['search'];
        $sql .= " AND (`title_pro` LIKE '%$search%' OR `content_pro` LIKE '%$search%')";
    }
    
    // Filter by category
    if (!empty($params['cate_id'])) {
        $cate_id = $params['cate_id'];
        $sql .= " AND `cate_id` = $cate_id";
    }
    
    // Filter by brand
    if (!empty($params['brand'])) {
        $brand = $params['brand'];
        $sql .= " AND `brand` = '$brand'";
    }
    
    // Filter by price range
    if (!empty($params['min_price'])) {
        $min = $params['min_price'];
        $sql .= " AND `price_pro` >= $min";
    }
    if (!empty($params['max_price'])) {
        $max = $params['max_price'];
        $sql .= " AND `price_pro` <= $max";
    }
    
    // Filter by minimum rating
    if (!empty($params['min_rating'])) {
        $rating = $params['min_rating'];
        $sql .= " AND `rating_avg` >= $rating";
    }
    
    // Filter by color
    if (!empty($params['color'])) {
        $color = $params['color'];
        $sql .= " AND JSON_CONTAINS(`colors`, '\"$color\"')";
    }
    
    // Filter by size
    if (!empty($params['size'])) {
        $size = $params['size'];
        $sql .= " AND JSON_CONTAINS(`sizes`, '\"$size\"')";
    }
    
    // Only show visible products
    $sql .= " AND `hiden_pro` = 0";
    
    // Sorting
    if (!empty($params['sort'])) {
        switch ($params['sort']) {
            case 'price_asc':
                $sql .= " ORDER BY `price_pro` ASC";
                break;
            case 'price_desc':
                $sql .= " ORDER BY `price_pro` DESC";
                break;
            case 'rating':
                $sql .= " ORDER BY `rating_avg` DESC";
                break;
            case 'popular':
                $sql .= " ORDER BY `view_pro` DESC";
                break;
            case 'newest':
                $sql .= " ORDER BY `id_pro` DESC";
                break;
            default:
                $sql .= " ORDER BY `id_pro` DESC";
        }
    } else {
        $sql .= " ORDER BY `id_pro` DESC";
    }
    
    // Pagination
    if (isset($params['limit']) && isset($params['offset'])) {
        $limit = $params['limit'];
        $offset = $params['offset'];
        $sql .= " LIMIT $offset, $limit";
    }
    
    return $post->select($sql);
}

// Đếm số lượng sản phẩm sau khi filter (cho pagination)
function count_filtered_products_data($params = [])
{
    global $post;
    $sql = "SELECT COUNT(*) as total FROM `products` WHERE 1=1";
    
    // Search keyword
    if (!empty($params['search'])) {
        $search = $params['search'];
        $sql .= " AND (`title_pro` LIKE '%$search%' OR `content_pro` LIKE '%$search%')";
    }
    
    // Filter by category
    if (!empty($params['cate_id'])) {
        $cate_id = $params['cate_id'];
        $sql .= " AND `cate_id` = $cate_id";
    }
    
    // Filter by brand
    if (!empty($params['brand'])) {
        $brand = $params['brand'];
        $sql .= " AND `brand` = '$brand'";
    }
    
    // Filter by price range
    if (!empty($params['min_price'])) {
        $min = $params['min_price'];
        $sql .= " AND `price_pro` >= $min";
    }
    if (!empty($params['max_price'])) {
        $max = $params['max_price'];
        $sql .= " AND `price_pro` <= $max";
    }
    
    // Filter by minimum rating
    if (!empty($params['min_rating'])) {
        $rating = $params['min_rating'];
        $sql .= " AND `rating_avg` >= $rating";
    }
    
    // Filter by color
    if (!empty($params['color'])) {
        $color = $params['color'];
        $sql .= " AND JSON_CONTAINS(`colors`, '\"$color\"')";
    }
    
    // Filter by size
    if (!empty($params['size'])) {
        $size = $params['size'];
        $sql .= " AND JSON_CONTAINS(`sizes`, '\"$size\"')";
    }
    
    // Only show visible products
    $sql .= " AND `hiden_pro` = 0";
    
    $result = $post->select($sql);
    return $result[0]['total'];
}

// ==================== PHASE 2: PRODUCT REVIEWS & RATINGS ====================

// Thêm review với rating
function insert_review_with_rating($content, $rating, $images, $product_id, $user_id)
{
    global $post;
    
    // Convert images array to JSON
    $images_json = !empty($images) ? json_encode($images) : null;
    
    // Insert review (pending approval)
    $sql = "INSERT INTO `comments` (`content_cm`, `rating`, `images`, `product_id`, `user_id`, `parent_cm`, `is_approved`, `date`) 
            VALUES ('$content', $rating, '$images_json', $product_id, $user_id, 0, 0, NOW())";
    
    $post->execute($sql);
    
    // Update product rating average
    update_product_rating_avg($product_id);
}

// Cập nhật rating trung bình của sản phẩm
function update_product_rating_avg($product_id)
{
    global $post;
    
    // Calculate average rating from approved reviews
    $sql = "SELECT AVG(`rating`) as avg_rating, COUNT(*) as count_rating 
            FROM `comments` 
            WHERE `product_id` = $product_id 
            AND `is_approved` = 1 
            AND `rating` > 0";
    
    $result = $post->select($sql);
    
    if (!empty($result)) {
        $avg = round($result[0]['avg_rating'], 1);
        $count = $result[0]['count_rating'];
        
        // Update product table
        $update_sql = "UPDATE `products` 
                      SET `rating_avg` = $avg, `rating_count` = $count 
                      WHERE `id_pro` = $product_id";
        $post->execute($update_sql);
    }
}

// Lấy tất cả reviews đã được duyệt của một sản phẩm
function get_product_reviews($product_id)
{
    global $post;
    
    $sql = "SELECT c.*, u.name, u.avatar 
            FROM `comments` c 
            JOIN `users` u ON c.user_id = u.id_user 
            WHERE c.product_id = $product_id 
            AND c.is_approved = 1 
            AND c.parent_cm = 0
            ORDER BY c.date DESC";
    
    return $post->select($sql);
}

// Lấy tất cả màu sắc có sẵn
function get_all_colors()
{
    global $post;
    $sql = "SELECT DISTINCT `colors` FROM `products` WHERE `colors` IS NOT NULL AND `colors` != ''";
    $results = $post->select($sql);
    
    $all_colors = [];
    if (!empty($results)) {
        foreach ($results as $row) {
            $colors = json_decode($row['colors'], true);
            if (is_array($colors)) {
                $all_colors = array_merge($all_colors, $colors);
            }
        }
        $all_colors = array_unique($all_colors);
        sort($all_colors);
    }
    
    return $all_colors;
}

// Lấy tất cả sizes có sẵn
function get_all_sizes()
{
    global $post;
    $sql = "SELECT DISTINCT `sizes` FROM `products` WHERE `sizes` IS NOT NULL AND `sizes` != ''";
    $results = $post->select($sql);
    
    $all_sizes = [];
    if (!empty($results)) {
        foreach ($results as $row) {
            $sizes = json_decode($row['sizes'], true);
            if (is_array($sizes)) {
                $all_sizes = array_merge($all_sizes, $sizes);
            }
        }
        $all_sizes = array_unique($all_sizes);
        
        // Sort sizes in a logical order (S, M, L, XL, etc.)
        $size_order = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'];
        usort($all_sizes, function($a, $b) use ($size_order) {
            $pos_a = array_search($a, $size_order);
            $pos_b = array_search($b, $size_order);
            
            if ($pos_a !== false && $pos_b !== false) {
                return $pos_a - $pos_b;
            }
            
            return strcmp($a, $b);
        });
    }
    
    return $all_sizes;
}

// ==================== PHASE 3: COUPON MANAGEMENT ====================

// Validate coupon code
function validate_coupon($code, $order_total, $user_id = null)
{
    global $post;
    
    $sql = "SELECT * FROM `coupons` WHERE `code` = '$code' AND `is_active` = 1";
    $coupon = $post->select($sql);
    
    if (empty($coupon)) {
        return ['valid' => false, 'message' => 'Mã giảm giá không tồn tại hoặc đã hết hạn'];
    }
    
    $coupon = $coupon[0];
    
    // Check dates
    $now = date('Y-m-d H:i:s');
    if ($now < $coupon['start_date'] || $now > $coupon['end_date']) {
        return ['valid' => false, 'message' => 'Mã giảm giá đã hết hạn'];
    }
    
    // Check usage limit
    if ($coupon['usage_limit'] !== null && $coupon['used_count'] >= $coupon['usage_limit']) {
        return ['valid' => false, 'message' => 'Mã giảm giá đã hết lượt sử dụng'];
    }
    
    // Check minimum order value
    if ($order_total < $coupon['min_order_value']) {
        return ['valid' => false, 'message' => 'Đơn hàng chưa đủ giá trị tối thiểu để áp dụng mã'];
    }
    
    // Calculate discount
    $discount = 0;
    if ($coupon['discount_type'] == 'percent') {
        $discount = ($order_total * $coupon['discount_value']) / 100;
        if ($coupon['max_discount'] !== null && $discount > $coupon['max_discount']) {
            $discount = $coupon['max_discount'];
        }
    } else {
        $discount = $coupon['discount_value'];
    }
    
    return [
        'valid' => true,
        'coupon' => $coupon,
        'discount' => $discount,
        'message' => 'Mã giảm giá hợp lệ'
    ];
}

// Apply coupon to order
function apply_coupon($coupon_id, $user_id, $order_id, $discount_amount)
{
    global $post;
    
    // Record coupon usage
    $sql = "INSERT INTO `coupon_usage` (`coupon_id`, `user_id`, `order_id`, `discount_amount`) 
            VALUES ($coupon_id, $user_id, $order_id, $discount_amount)";
    $post->insert($sql);
    
    // Increment used count
    $update_sql = "UPDATE `coupons` SET `used_count` = `used_count` + 1 WHERE `id_coupon` = $coupon_id";
    $post->update($update_sql);
}

// ==================== PHASE 4: ORDER CONFIRMATION ====================

// Send order confirmation email
function send_order_confirmation_email($order_id, $customer_email, $customer_name, $order_details)
{
    // Fix path to be relative to index.php or use absolute path if constant defined
    if (file_exists('mvc/mail/index.php')) {
        require_once 'mvc/mail/index.php';
    } elseif (file_exists('../mvc/mail/index.php')) {
        require_once '../mvc/mail/index.php';
    } else {
        // Fallback for different directory structures
        require_once __DIR__ . '/../mail/index.php';
    }
    
    $mailer = new Mailer();
    
    $title = "Xác nhận đơn hàng #$order_id - BBK Shop";
    
    $content = "
    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
        <div style='background-color: #007bff; color: white; padding: 20px; text-align: center;'>
            <h1>BBK Shop</h1>
            <p>Cảm ơn bạn đã đặt hàng!</p>
        </div>
        
        <div style='padding: 20px; background-color: #f8f9fa;'>
            <h2>Xin chào $customer_name,</h2>
            <p>Chúng tôi đã nhận được đơn hàng của bạn và đang xử lý.</p>
            
            <div style='background-color: white; padding: 15px; margin: 20px 0; border-radius: 5px;'>
                <h3>Thông tin đơn hàng</h3>
                <p><strong>Mã đơn hàng:</strong> #$order_id</p>
                <p><strong>Ngày đặt:</strong> " . date('d/m/Y H:i') . "</p>
                <p><strong>Phương thức thanh toán:</strong> {$order_details['payment_method']}</p>
                <p><strong>Hình thức giao hàng:</strong> {$order_details['shipping_method']}</p>
            </div>
            
            <div style='background-color: white; padding: 15px; margin: 20px 0; border-radius: 5px;'>
                <h3>Chi tiết sản phẩm</h3>
                {$order_details['products_html']}
            </div>
            
            <div style='background-color: white; padding: 15px; margin: 20px 0; border-radius: 5px;'>
                <h3>Tổng đơn hàng</h3>
                <table style='width: 100%;'>
                    <tr>
                        <td>Tạm tính:</td>
                        <td style='text-align: right;'>{$order_details['subtotal']}đ</td>
                    </tr>
                    <tr>
                        <td>Phí vận chuyển:</td>
                        <td style='text-align: right;'>{$order_details['shipping_fee']}đ</td>
                    </tr>
                    <tr style='font-size: 18px; font-weight: bold; color: #dc3545;'>
                        <td>Tổng cộng:</td>
                        <td style='text-align: right;'>{$order_details['total']}đ</td>
                    </tr>
                </table>
            </div>
            
            <div style='background-color: #fff3cd; padding: 15px; margin: 20px 0; border-radius: 5px; border-left: 4px solid #ffc107;'>
                <p><strong>Lưu ý:</strong> Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất để xác nhận đơn hàng.</p>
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
    
    $mailer->sendMail($title, $content, $customer_email);
}

// Send SMS notification (placeholder - requires SMS gateway integration)
function send_order_sms($phone_number, $order_id, $total_amount)
{
    // TODO: Integrate with SMS gateway (Twilio, Nexmo, etc.)
    // For now, just log the SMS
    $message = "BBK Shop: Don hang #$order_id cua ban da duoc xac nhan. Tong tien: " . number_format($total_amount) . "d. Cam on!";
    
    // Log SMS (in production, replace with actual SMS API call)
    error_log("SMS to $phone_number: $message");
    
    return true;
}

// ==================== PHASE 5: USER ADDRESS MANAGEMENT ====================

// Get all addresses for a user
// Get all addresses for a user
function get_user_addresses($user_id)
{
    global $post;
    $sql = "SELECT * FROM `user_addresses` WHERE `user_id` = $user_id ORDER BY `is_default` DESC, `id_address` DESC";
    return $post->select($sql);
}

// Add new address
function add_user_address($user_id, $data)
{
    global $post;
    
    $full_name = $data['full_name'];
    $phone = $data['phone'];
    $address = $data['address']; // Input data key is still 'address' from form
    $city = $data['city'];
    $district = $data['district'];
    $ward = $data['ward'];
    $is_default = isset($data['is_default']) ? 1 : 0;
    
    // If this is default, unset other defaults
    if ($is_default) {
        $post->execute("UPDATE `user_addresses` SET `is_default` = 0 WHERE `user_id` = $user_id");
    }
    
    $sql = "INSERT INTO `user_addresses` (`user_id`, `full_name`, `phone`, `address_line`, `city`, `district`, `ward`, `is_default`) 
            VALUES ($user_id, '$full_name', '$phone', '$address', '$city', '$district', '$ward', $is_default)";
    
    return $post->execute($sql);
}

// Update address
function update_user_address($address_id, $user_id, $data)
{
    global $post;
    
    $full_name = $data['full_name'];
    $phone = $data['phone'];
    $address = $data['address'];
    $city = $data['city'];
    $district = $data['district'];
    $ward = $data['ward'];
    $is_default = isset($data['is_default']) ? 1 : 0;
    
    // If this is default, unset other defaults
    if ($is_default) {
        $post->execute("UPDATE `user_addresses` SET `is_default` = 0 WHERE `user_id` = $user_id AND `id_address` != $address_id");
    }
    
    $sql = "UPDATE `user_addresses` 
            SET `full_name` = '$full_name', `phone` = '$phone', `address_line` = '$address', 
                `city` = '$city', `district` = '$district', `ward` = '$ward', `is_default` = $is_default
            WHERE `id_address` = $address_id AND `user_id` = $user_id";
    
    return $post->execute($sql);
}

// Delete address
function delete_user_address($address_id, $user_id)
{
    global $post;
    $sql = "DELETE FROM `user_addresses` WHERE `id_address` = $address_id AND `user_id` = $user_id";
    return $post->execute($sql);
}

// Set default address
function set_default_address($address_id, $user_id)
{
    global $post;
    
    // Unset all defaults
    $post->execute("UPDATE `user_addresses` SET `is_default` = 0 WHERE `user_id` = $user_id");
    
    // Set new default
    $sql = "UPDATE `user_addresses` SET `is_default` = 1 WHERE `id_address` = $address_id AND `user_id` = $user_id";
    return $post->execute($sql);
}

// -------------------- RATINGS & REVIEWS --------------------

// Add review
// -------------------- RATINGS & REVIEWS --------------------

// Approve review
function approve_review($id)
{
    global $post;
    $sql = "UPDATE `comments` SET `is_approved` = 1 WHERE `id_cm` = $id";
    return $post->execute($sql);
}

// Reject review (Delete)
function reject_review($id)
{
    global $post;
    $sql = "DELETE FROM `comments` WHERE `id_cm` = $id";
    return $post->execute($sql);
}

// ==================== PHASE 6: PRODUCT COMPARISON ====================

// Add product to comparison
function add_to_comparison($product_id, $user_id = null, $session_id = null)
{
    global $post;
    
    // For logged-in users, use database
    if ($user_id !== null) {
        // Check if already in comparison
        $check_sql = "SELECT * FROM `product_comparisons` WHERE `user_id` = $user_id";
        $existing = $post->select($check_sql);
        
        if (!empty($existing)) {
            $product_ids = json_decode($existing[0]['product_ids'], true);
            
            // Check if product already in list
            if (in_array($product_id, $product_ids)) {
                return ['success' => false, 'message' => 'Sản phẩm đã có trong danh sách so sánh'];
            }
            
            // Check max limit (4 products)
            if (count($product_ids) >= 4) {
                return ['success' => false, 'message' => 'Chỉ có thể so sánh tối đa 4 sản phẩm'];
            }
            
            // Add to existing list
            $product_ids[] = $product_id;
            $product_ids_json = json_encode($product_ids);
            
            $update_sql = "UPDATE `product_comparisons` 
                          SET `product_ids` = '$product_ids_json', `created_at` = NOW() 
                          WHERE `user_id` = $user_id";
            $post->execute($update_sql);
        } else {
            // Create new comparison list
            $product_ids = [$product_id];
            $product_ids_json = json_encode($product_ids);
            
            $insert_sql = "INSERT INTO `product_comparisons` (`user_id`, `session_id`, `product_ids`) 
                          VALUES ($user_id, NULL, '$product_ids_json')";
            $post->execute($insert_sql);
        }
        
        return ['success' => true, 'message' => 'Đã thêm sản phẩm vào danh sách so sánh'];
    }
    
    // For guest users, use session
    if ($session_id !== null) {
        if (!isset($_SESSION['compare'])) {
            $_SESSION['compare'] = [];
        }
        
        // Check if already in comparison
        if (in_array($product_id, $_SESSION['compare'])) {
            return ['success' => false, 'message' => 'Sản phẩm đã có trong danh sách so sánh'];
        }
        
        // Check max limit
        if (count($_SESSION['compare']) >= 4) {
            return ['success' => false, 'message' => 'Chỉ có thể so sánh tối đa 4 sản phẩm'];
        }
        
        $_SESSION['compare'][] = $product_id;
        return ['success' => true, 'message' => 'Đã thêm sản phẩm vào danh sách so sánh'];
    }
    
    return ['success' => false, 'message' => 'Lỗi hệ thống'];
}

// Remove product from comparison
function remove_from_comparison($product_id, $user_id = null, $session_id = null)
{
    global $post;
    
    // For logged-in users
    if ($user_id !== null) {
        $check_sql = "SELECT * FROM `product_comparisons` WHERE `user_id` = $user_id";
        $existing = $post->select($check_sql);
        
        if (!empty($existing)) {
            $product_ids = json_decode($existing[0]['product_ids'], true);
            $product_ids = array_diff($product_ids, [$product_id]);
            
            if (empty($product_ids)) {
                // Delete if no products left
                $delete_sql = "DELETE FROM `product_comparisons` WHERE `user_id` = $user_id";
                $post->execute($delete_sql);
            } else {
                // Update with remaining products
                $product_ids_json = json_encode(array_values($product_ids));
                $update_sql = "UPDATE `product_comparisons` 
                              SET `product_ids` = '$product_ids_json' 
                              WHERE `user_id` = $user_id";
                $post->execute($update_sql);
            }
        }
        
        return ['success' => true, 'message' => 'Đã xóa sản phẩm khỏi danh sách so sánh'];
    }
    
    // For guest users
    if ($session_id !== null && isset($_SESSION['compare'])) {
        $_SESSION['compare'] = array_diff($_SESSION['compare'], [$product_id]);
        $_SESSION['compare'] = array_values($_SESSION['compare']); // Re-index array
        return ['success' => true, 'message' => 'Đã xóa sản phẩm khỏi danh sách so sánh'];
    }
    
    return ['success' => false, 'message' => 'Lỗi hệ thống'];
}

// Get comparison products with full details
function get_comparison_products($user_id = null, $session_id = null)
{
    global $post;
    $product_ids = [];
    
    // Get product IDs from database or session
    if ($user_id !== null) {
        $sql = "SELECT `product_ids` FROM `product_comparisons` WHERE `user_id` = $user_id";
        $result = $post->select($sql);
        
        if (!empty($result)) {
            $product_ids = json_decode($result[0]['product_ids'], true);
        }
    } elseif ($session_id !== null && isset($_SESSION['compare'])) {
        $product_ids = $_SESSION['compare'];
    }
    
    // Get full product details
    if (empty($product_ids)) {
        return [];
    }
    
    $ids_string = implode(',', $product_ids);
    $products_sql = "SELECT * FROM `products` WHERE `id_pro` IN ($ids_string) AND `hiden_pro` = 0";
    return $post->select($products_sql);
}

// Clear all comparison
function clear_comparison($user_id = null, $session_id = null)
{
    global $post;
    
    if ($user_id !== null) {
        $sql = "DELETE FROM `product_comparisons` WHERE `user_id` = $user_id";
        $post->execute($sql);
        return ['success' => true, 'message' => 'Đã xóa tất cả sản phẩm khỏi danh sách so sánh'];
    }
    
    if ($session_id !== null) {
        unset($_SESSION['compare']);
        return ['success' => true, 'message' => 'Đã xóa tất cả sản phẩm khỏi danh sách so sánh'];
    }
    
    return ['success' => false, 'message' => 'Lỗi hệ thống'];
}

// Get comparison count
function get_comparison_count($user_id = null, $session_id = null)
{
    global $post;
    
    if ($user_id !== null) {
        $sql = "SELECT `product_ids` FROM `product_comparisons` WHERE `user_id` = $user_id";
        $result = $post->select($sql);
        
        if (!empty($result)) {
            $product_ids = json_decode($result[0]['product_ids'], true);
            return count($product_ids);
        }
        return 0;
    }
    
    if ($session_id !== null && isset($_SESSION['compare'])) {
        return count($_SESSION['compare']);
    }
    
    return 0;
}

// ==================== PHASE 7: LIVE CHAT SUPPORT ====================

// Create or get existing conversation
function get_or_create_conversation($user_id = null, $session_id = null, $name = '', $email = '')
{
    global $post;
    
    // Try to find existing active conversation
    if ($user_id !== null) {
        $sql = "SELECT * FROM `chat_conversations` 
                WHERE `user_id` = $user_id AND `status` = 'active' 
                ORDER BY `updated_at` DESC LIMIT 1";
    } else {
        $sql = "SELECT * FROM `chat_conversations` 
                WHERE `session_id` = '$session_id' AND `status` = 'active' 
                ORDER BY `updated_at` DESC LIMIT 1";
    }
    
    $existing = $post->select($sql);
    
    if (!empty($existing)) {
        return $existing[0];
    }
    
    // Create new conversation
    $user_id_val = $user_id !== null ? $user_id : 'NULL';
    $insert_sql = "INSERT INTO `chat_conversations` (`user_id`, `session_id`, `user_name`, `user_email`) 
                   VALUES ($user_id_val, '$session_id', '$name', '$email')";
    $post->execute($insert_sql);
    
    // Get the newly created conversation
    $last_id = $post->select("SELECT LAST_INSERT_ID() as id")[0]['id'];
    return $post->select("SELECT * FROM `chat_conversations` WHERE `id_conversation` = $last_id")[0];
}

// Send chat message
function send_chat_message($conversation_id, $sender_type, $sender_id, $message)
{
    global $post;
    
    $message = addslashes($message);
    $sender_id_val = $sender_id !== null ? $sender_id : 'NULL';
    
    $sql = "INSERT INTO `chat_messages` (`conversation_id`, `sender_type`, `sender_id`, `message`) 
            VALUES ($conversation_id, '$sender_type', $sender_id_val, '$message')";
    $post->execute($sql);
    
    // Update conversation timestamp
    $post->execute("UPDATE `chat_conversations` SET `updated_at` = NOW() WHERE `id_conversation` = $conversation_id");
    
    return ['success' => true, 'message' => 'Tin nhắn đã được gửi'];
}

// Get chat messages
function get_chat_messages($conversation_id, $last_message_id = 0)
{
    global $post;
    
    $sql = "SELECT m.*, u.name as sender_name, u.avatar 
            FROM `chat_messages` m
            LEFT JOIN `users` u ON m.sender_id = u.id_user AND m.sender_type = 'admin'
            WHERE m.conversation_id = $conversation_id 
            AND m.id_message > $last_message_id
            ORDER BY m.created_at ASC";
    
    return $post->select($sql);
}

// Get all active conversations (for admin)
function get_active_conversations()
{
    global $post;
    
    $sql = "SELECT c.*, 
            (SELECT COUNT(*) FROM `chat_messages` WHERE `conversation_id` = c.id_conversation AND `sender_type` = 'customer' AND `is_read` = 0) as unread_count,
            (SELECT `message` FROM `chat_messages` WHERE `conversation_id` = c.id_conversation ORDER BY `created_at` DESC LIMIT 1) as last_message
            FROM `chat_conversations` c
            WHERE c.status = 'active'
            ORDER BY c.updated_at DESC";
    
    return $post->select($sql);
}

// Mark messages as read
function mark_messages_read($conversation_id, $sender_type)
{
    global $post;
    
    // Mark messages from the opposite sender as read
    $opposite_type = ($sender_type == 'customer') ? 'admin' : 'customer';
    
    $sql = "UPDATE `chat_messages` 
            SET `is_read` = 1 
            WHERE `conversation_id` = $conversation_id 
            AND `sender_type` = '$opposite_type' 
            AND `is_read` = 0";
    
    $post->execute($sql);
}

// Close conversation
function close_conversation($conversation_id)
{
    global $post;
    
    $sql = "UPDATE `chat_conversations` SET `status` = 'closed' WHERE `id_conversation` = $conversation_id";
    $post->execute($sql);
    
    return ['success' => true, 'message' => 'Đã đóng cuộc trò chuyện'];
}

// Get unread message count for user
function get_unread_count($user_id = null, $session_id = null)
{
    global $post;
    
    if ($user_id !== null) {
        $sql = "SELECT COUNT(*) as count FROM `chat_messages` m
                JOIN `chat_conversations` c ON m.conversation_id = c.id_conversation
                WHERE c.user_id = $user_id AND c.status = 'active'
                AND m.sender_type = 'admin' AND m.is_read = 0";
    } else {
        $sql = "SELECT COUNT(*) as count FROM `chat_messages` m
                JOIN `chat_conversations` c ON m.conversation_id = c.id_conversation
                WHERE c.session_id = '$session_id' AND c.status = 'active'
                AND m.sender_type = 'admin' AND m.is_read = 0";
    }
    
    $result = $post->select($sql);
    return !empty($result) ? $result[0]['count'] : 0;
}

// Get total unread count for admin (badge)
function get_admin_total_unread_count()
{
    global $post;
    
    $sql = "SELECT COUNT(*) as count FROM `chat_messages` m
            JOIN `chat_conversations` c ON m.conversation_id = c.id_conversation
            WHERE c.status = 'active'
            AND m.sender_type = 'customer' AND m.is_read = 0";
            
    $result = $post->select($sql);
    return !empty($result) ? $result[0]['count'] : 0;
}

// ==================== PHASE 8: CUSTOMER FEEDBACK ====================

// Submit customer feedback
function submit_feedback($data)
{
    global $post;
    
    $user_id = isset($data['user_id']) && $data['user_id'] ? $data['user_id'] : 'NULL';
    $name = addslashes($data['name']);
    $email = addslashes($data['email']);
    $phone = isset($data['phone']) ? addslashes($data['phone']) : '';
    $category = $data['category'];
    $subject = addslashes($data['subject']);
    $message = addslashes($data['message']);
    
    $sql = "INSERT INTO `customer_feedback` (`user_id`, `name`, `email`, `phone`, `category`, `subject`, `message`) 
            VALUES ($user_id, '$name', '$email', '$phone', '$category', '$subject', '$message')";
    
    $post->execute($sql);
    
    return ['success' => true, 'message' => 'Cảm ơn bạn đã gửi phản hồi! Chúng tôi sẽ liên hệ sớm nhất.'];
}

// Get all feedback (for admin)
function get_all_feedback($status = null)
{
    global $post;
    
    $sql = "SELECT f.*, u.name as user_name 
            FROM `customer_feedback` f
            LEFT JOIN `users` u ON f.user_id = u.id_user";
    
    if ($status !== null) {
        $sql .= " WHERE f.status = '$status'";
    }
    
    $sql .= " ORDER BY f.created_at DESC";
    
    return $post->select($sql);
}

// Update feedback status
function update_feedback_status($feedback_id, $status)
{
    global $post;
    
    $sql = "UPDATE `customer_feedback` SET `status` = '$status' WHERE `id_feedback` = $feedback_id";
    $post->execute($sql);
    
    return ['success' => true, 'message' => 'Đã cập nhật trạng thái'];
}

// ==================== PHASE 9: PAGES CONTENT MANAGEMENT ====================

// Get page content by slug
function get_page_by_slug($slug)
{
    global $post;
    
    $sql = "SELECT * FROM `pages_content` WHERE `slug` = '$slug' AND `is_active` = 1";
    $result = $post->select($sql);
    
    return !empty($result) ? $result[0] : null;
}

// Get all pages (for admin)
function get_all_pages()
{
    global $post;
    
    $sql = "SELECT * FROM `pages_content` ORDER BY `title` ASC";
    return $post->select($sql);
}

// Update page content (for admin)
function update_page_content($id_page, $title, $content, $meta_description = '')
{
    global $post;
    
    $title = addslashes($title);
    $content = addslashes($content);
    $meta_description = addslashes($meta_description);
    
    $sql = "UPDATE `pages_content` 
            SET `title` = '$title', `content` = '$content', `meta_description` = '$meta_description', `updated_at` = NOW()
            WHERE `id_page` = $id_page";
    
    $post->execute($sql);
    
    return ['success' => true, 'message' => 'Đã cập nhật nội dung trang'];
}

// ==================== COUPON MANAGEMENT CRUD ====================

// Get all coupons
function get_all_coupons()
{
    global $post;
    $sql = "SELECT * FROM `coupons` ORDER BY `created_at` DESC";
    return $post->select($sql);
}

// Create new coupon
function create_coupon($data)
{
    global $post;
    
    // Check if code already exists
    $check_sql = "SELECT * FROM `coupons` WHERE `code` = '{$data['code']}'";
    $existing = $post->select($check_sql);
    
    if (!empty($existing)) {
        return ['success' => false, 'message' => 'Mã giảm giá đã tồn tại'];
    }
    
    $sql = "INSERT INTO `coupons` 
            (`code`, `discount_type`, `discount_value`, `max_discount`, `min_order_value`, 
             `usage_limit`, `start_date`, `end_date`) 
            VALUES 
            ('{$data['code']}', '{$data['discount_type']}', {$data['discount_value']}, 
             {$data['max_discount']}, {$data['min_order_value']}, {$data['usage_limit']}, 
             '{$data['start_date']}', '{$data['end_date']}')";
    
    $post->execute($sql);
    return ['success' => true, 'message' => 'Tạo mã giảm giá thành công'];
}

// Update coupon
function update_coupon($id_coupon, $updates)
{
    global $post;
    
    $set_clauses = [];
    foreach ($updates as $key => $value) {
        if (is_numeric($value)) {
            $set_clauses[] = "`$key` = $value";
        } else {
            $set_clauses[] = "`$key` = '$value'";
        }
    }
    
    $sql = "UPDATE `coupons` SET " . implode(', ', $set_clauses) . " WHERE `id_coupon` = $id_coupon";
    $post->execute($sql);
    
    return ['success' => true, 'message' => 'Cập nhật mã giảm giá thành công'];
}

// Delete coupon
function delete_coupon($id_coupon)
{
    global $post;
    $sql = "DELETE FROM `coupons` WHERE `id_coupon` = $id_coupon";
    $post->execute($sql);
    
    return ['success' => true, 'message' => 'Xóa mã giảm giá thành công'];
}

// ==================== CUSTOMER ANALYTICS ====================

// Get customer statistics summary
function get_customer_statistics_summary()
{
    global $post;
    
    $stats = [];
    
    // Total customers (role = 0, not admin)
    $sql = "SELECT COUNT(*) as total FROM `users` WHERE `role` = 0";
    $result = $post->select($sql);
    $stats['total_customers'] = $result[0]['total'] ?? 0;
    
    // Active customers (not locked)
    $sql = "SELECT COUNT(*) as total FROM `users` WHERE `role` = 0 AND `look` = 0";
    $result = $post->select($sql);
    $stats['active_customers'] = $result[0]['total'] ?? 0;
    
    // Customers with orders (via email)
    $sql = "SELECT COUNT(DISTINCT o.email_order) as total 
            FROM `orders` o 
            INNER JOIN `users` u ON o.email_order = u.email 
            WHERE u.role = 0";
    $result = $post->select($sql);
    $stats['customers_with_orders'] = $result[0]['total'] ?? 0;
    
    // Total revenue
    $sql = "SELECT SUM(`total_order`) as total FROM `orders` WHERE `action` != 0";
    $result = $post->select($sql);
    $stats['total_revenue'] = $result[0]['total'] ?? 0;
    
    return $stats;
}

// Get customer analytics with search and filters
function get_customer_analytics($search = '', $status = '', $sort = 'total_spent_desc')
{
    global $post;
    
    $sql = "SELECT 
                u.id_user,
                u.email,
                u.phone,
                u.name,
                u.look,
                COUNT(DISTINCT o.id_order) as total_orders,
                COALESCE(SUM(CASE WHEN o.action != 0 THEN o.total_order ELSE 0 END), 0) as total_spent,
                MAX(o.date_order) as last_order_date
            FROM `users` u
            LEFT JOIN `orders` o ON u.email = o.email_order
            WHERE u.role = 0";
    
    // Search filter
    if (!empty($search)) {
        $sql .= " AND (u.name LIKE '%$search%' OR u.email LIKE '%$search%' OR u.phone LIKE '%$search%')";
    }
    
    // Status filter
    if ($status == 'active') {
        $sql .= " AND u.look = 0";
    } elseif ($status == 'locked') {
        $sql .= " AND u.look = 1";
    }
    
    $sql .= " GROUP BY u.id_user";
    
    // Sorting
    switch ($sort) {
        case 'total_spent_desc':
            $sql .= " ORDER BY total_spent DESC";
            break;
        case 'total_spent_asc':
            $sql .= " ORDER BY total_spent ASC";
            break;
        case 'orders_desc':
            $sql .= " ORDER BY total_orders DESC";
            break;
        case 'recent':
            $sql .= " ORDER BY last_order_date DESC";
            break;
        default:
            $sql .= " ORDER BY total_spent DESC";
    }
    
    return $post->select($sql);
}

// Lock customer account
function lock_customer($id_user)
{
    global $post;
    $sql = "UPDATE `users` SET `look` = 1 WHERE `id_user` = $id_user AND `role` = 0";
    $post->execute($sql);
    return ['success' => true, 'message' => 'Đã khóa tài khoản'];
}

// Unlock customer account
function unlock_customer($id_user)
{
    global $post;
    $sql = "UPDATE `users` SET `look` = 0 WHERE `id_user` = $id_user AND `role` = 0";
    $post->execute($sql);
    return ['success' => true, 'message' => 'Đã mở khóa tài khoản'];
}

// ==================== SUPPLIER MANAGEMENT ====================

// Get all suppliers
function get_all_suppliers()
{
    global $post;
    $sql = "SELECT * FROM `suppliers` ORDER BY `name` ASC";
    return $post->select($sql);
}

// Create new supplier
function create_supplier($data)
{
    global $post;
    
    try {
        $sql = "INSERT INTO `suppliers` 
                (`name`, `contact_person`, `phone`, `email`, `address`, 
                 `contract_number`, `contract_start`, `contract_end`, 
                 `product_categories`, `notes`) 
                VALUES 
                (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['name'],
            $data['contact_person'],
            $data['phone'],
            $data['email'],
            $data['address'],
            $data['contract_number'] ?: null,
            $data['contract_start'] ?: null,
            $data['contract_end'] ?: null,
            $data['product_categories'],
            $data['notes']
        ];
        
        $result = $post->execute($sql, $params);
        
        if ($result === false) {
            error_log("Failed to create supplier: " . print_r($data, true));
            return ['success' => false, 'message' => 'Lỗi khi thêm nhà cung cấp'];
        }
        
        return ['success' => true, 'message' => 'Thêm nhà cung cấp thành công'];
    } catch (Exception $e) {
        error_log("Exception in create_supplier: " . $e->getMessage());
        return ['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()];
    }
}

// Update supplier
function update_supplier($id_supplier, $data)
{
    global $post;
    
    $sql = "UPDATE `suppliers` SET 
            `name` = ?,
            `contact_person` = ?,
            `phone` = ?,
            `email` = ?,
            `address` = ?,
            `contract_number` = ?,
            `contract_start` = ?,
            `contract_end` = ?,
            `product_categories` = ?,
            `is_active` = ?,
            `notes` = ?
            WHERE `id_supplier` = ?";
    
    $params = [
        $data['name'],
        $data['contact_person'],
        $data['phone'],
        $data['email'],
        $data['address'],
        $data['contract_number'],
        $data['contract_start'],
        $data['contract_end'],
        $data['product_categories'],
        $data['is_active'],
        $data['notes'],
        $id_supplier
    ];
    
    $post->execute($sql, $params);
    return ['success' => true, 'message' => 'Cập nhật nhà cung cấp thành công'];
}

// Delete supplier
function delete_supplier($id_supplier)
{
    global $post;
    $sql = "DELETE FROM `suppliers` WHERE `id_supplier` = ?";
    $post->execute($sql, [$id_supplier]);
    return ['success' => true, 'message' => 'Xóa nhà cung cấp thành công'];
}
