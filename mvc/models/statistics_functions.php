<?php
// Statistics and Reporting Functions

// ==================== REVENUE STATISTICS ====================

// Get revenue by period (day, month, year)
function get_revenue_by_period($period = 'month', $start_date = null, $end_date = null)
{
    global $post;
    
    $sql = "SELECT 
                DATE_FORMAT(date_order, ";
    
    switch ($period) {
        case 'day':
            $sql .= "'%Y-%m-%d') as period_label,
                     DATE(date_order) as period_date";
            break;
        case 'month':
            $sql .= "'%Y-%m') as period_label,
                     DATE_FORMAT(date_order, '%Y-%m-01') as period_date";
            break;
        case 'year':
            $sql .= "'%Y') as period_label,
                     DATE_FORMAT(date_order, '%Y-01-01') as period_date";
            break;
        default:
            $sql .= "'%Y-%m') as period_label,
                     DATE_FORMAT(date_order, '%Y-%m-01') as period_date";
    }
    
    $sql .= ",
            COUNT(*) as order_count,
            SUM(total_order) as total_revenue,
            AVG(total_order) as avg_order_value
            FROM `orders`
            WHERE `action` = 2"; // Only completed orders
    
    if ($start_date) {
        $sql .= " AND date_order >= '$start_date'";
    }
    if ($end_date) {
        $sql .= " AND date_order <= '$end_date'";
    }
    
    $sql .= " GROUP BY period_label
              ORDER BY period_date DESC";
    
    return $post->select($sql);
}

// Get revenue growth percentage
function get_revenue_growth($current_start, $current_end, $previous_start, $previous_end)
{
    global $post;
    
    $current_sql = "SELECT SUM(total_order) as revenue 
                    FROM `orders` 
                    WHERE `action` = 2 
                    AND date_order BETWEEN '$current_start' AND '$current_end'";
    $current = $post->select($current_sql);
    $current_revenue = $current[0]['revenue'] ?? 0;
    
    $previous_sql = "SELECT SUM(total_order) as revenue 
                     FROM `orders` 
                     WHERE `action` = 2 
                     AND date_order BETWEEN '$previous_start' AND '$previous_end'";
    $previous = $post->select($previous_sql);
    $previous_revenue = $previous[0]['revenue'] ?? 0;
    
    if ($previous_revenue == 0) {
        return $current_revenue > 0 ? 100 : 0;
    }
    
    $growth = (($current_revenue - $previous_revenue) / $previous_revenue) * 100;
    
    return [
        'current' => $current_revenue,
        'previous' => $previous_revenue,
        'growth_percent' => round($growth, 2),
        'growth_amount' => $current_revenue - $previous_revenue
    ];
}

// ==================== PRODUCT PERFORMANCE ====================

// Get best selling products
function get_best_selling_products($limit = 10, $start_date = null, $end_date = null)
{
    global $post;
    
    $sql = "SELECT 
                p.id_pro,
                p.title_pro,
                p.image_pro,
                p.price_pro,
                p.sale_pro,
                SUM(od.quantity_detail) as total_sold,
                SUM(od.quantity_detail * (p.price_pro - p.price_pro * p.sale_pro / 100)) as total_revenue
            FROM `order_detail` od
            JOIN `products` p ON od.product_id = p.id_pro
            JOIN `orders` o ON od.order_id = o.id_order
            WHERE o.action = 2";
    
    if ($start_date) {
        $sql .= " AND o.date_order >= '$start_date'";
    }
    if ($end_date) {
        $sql .= " AND o.date_order <= '$end_date'";
    }
    
    $sql .= " GROUP BY p.id_pro
              ORDER BY total_sold DESC
              LIMIT $limit";
    
    return $post->select($sql);
}

// Get slow selling products
function get_slow_selling_products($limit = 10, $start_date = null, $end_date = null)
{
    global $post;
    
    // Get products that have been sold but in small quantities
    $sql = "SELECT 
                p.id_pro,
                p.title_pro,
                p.image_pro,
                p.price_pro,
                p.sale_pro,
                p.quantity_pro,
                COALESCE(SUM(od.quantity_detail), 0) as total_sold,
                COALESCE(SUM(od.quantity_detail * (p.price_pro - p.price_pro * p.sale_pro / 100)), 0) as total_revenue
            FROM `products` p
            LEFT JOIN `order_detail` od ON p.id_pro = od.product_id
            LEFT JOIN `orders` o ON od.order_id = o.id_order AND o.action = 2";
    
    if ($start_date && $end_date) {
        $sql .= " AND (o.date_order BETWEEN '$start_date' AND '$end_date' OR o.date_order IS NULL)";
    }
    
    $sql .= " WHERE p.hiden_pro = 0
              GROUP BY p.id_pro
              ORDER BY total_sold ASC
              LIMIT $limit";
    
    return $post->select($sql);
}

// Get products by category performance
function get_products_by_category_performance()
{
    global $post;
    
    $sql = "SELECT 
                c.id_cate,
                c.name_cate,
                COUNT(DISTINCT p.id_pro) as product_count,
                COALESCE(SUM(od.quantity_detail), 0) as total_sold,
                COALESCE(SUM(od.quantity_detail * (p.price_pro - p.price_pro * p.sale_pro / 100)), 0) as total_revenue
            FROM `cates` c
            LEFT JOIN `products` p ON c.id_cate = p.cate_id
            LEFT JOIN `order_detail` od ON p.id_pro = od.product_id
            LEFT JOIN `orders` o ON od.order_id = o.id_order AND o.action = 2
            GROUP BY c.id_cate
            ORDER BY total_revenue DESC";
    
    return $post->select($sql);
}

// ==================== CATEGORY PERFORMANCE ====================

// Get best selling categories
function get_best_selling_categories($limit = 5)
{
    global $post;
    
    $sql = "SELECT 
                c.id_cate,
                c.name_cate,
                SUM(od.quantity_detail) as total_sold,
                SUM(od.quantity_detail * (p.price_pro - p.price_pro * p.sale_pro / 100)) as total_revenue
            FROM `cates` c
            JOIN `products` p ON c.id_cate = p.cate_id
            JOIN `order_detail` od ON p.id_pro = od.product_id
            JOIN `orders` o ON od.order_id = o.id_order
            WHERE o.action = 2
            GROUP BY c.id_cate
            ORDER BY total_revenue DESC
            LIMIT $limit";
    
    return $post->select($sql);
}

// Get slow selling categories
function get_slow_selling_categories($limit = 5)
{
    global $post;
    
    $sql = "SELECT 
                c.id_cate,
                c.name_cate,
                COALESCE(SUM(od.quantity_detail), 0) as total_sold,
                COALESCE(SUM(od.quantity_detail * (p.price_pro - p.price_pro * p.sale_pro / 100)), 0) as total_revenue
            FROM `cates` c
            LEFT JOIN `products` p ON c.id_cate = p.cate_id
            LEFT JOIN `order_detail` od ON p.id_pro = od.product_id
            LEFT JOIN `orders` o ON od.order_id = o.id_order AND o.action = 2
            GROUP BY c.id_cate
            ORDER BY total_sold ASC
            LIMIT $limit";
    
    return $post->select($sql);
}

// ==================== INVENTORY REPORTS ====================

// Get low stock products
function get_low_stock_products($threshold = 10)
{
    global $post;
    
    $sql = "SELECT 
                id_pro,
                title_pro,
                image_pro,
                quantity_pro,
                price_pro,
                (quantity_pro * price_pro) as stock_value
            FROM `products`
            WHERE quantity_pro > 0 AND quantity_pro <= $threshold
            AND hiden_pro = 0
            ORDER BY quantity_pro ASC";
    
    return $post->select($sql);
}

// Get out of stock products
function get_out_of_stock_products()
{
    global $post;
    
    $sql = "SELECT 
                id_pro,
                title_pro,
                image_pro,
                price_pro
            FROM `products`
            WHERE quantity_pro = 0
            AND hiden_pro = 0
            ORDER BY title_pro ASC";
    
    return $post->select($sql);
}

// Get inventory value
function get_inventory_value()
{
    global $post;
    
    $sql = "SELECT 
                COUNT(*) as total_products,
                SUM(quantity_pro) as total_quantity,
                SUM(quantity_pro * price_pro) as total_value,
                SUM(CASE WHEN quantity_pro = 0 THEN 1 ELSE 0 END) as out_of_stock_count,
                SUM(CASE WHEN quantity_pro > 0 AND quantity_pro <= 10 THEN 1 ELSE 0 END) as low_stock_count
            FROM `products`
            WHERE hiden_pro = 0";
    
    $result = $post->select($sql);
    return $result[0] ?? [];
}

// ==================== DASHBOARD SUMMARY ====================

// Get dashboard summary
function get_dashboard_summary()
{
    global $post;
    
    $today = date('Y-m-d');
    $month_start = date('Y-m-01');
    
    // Today's stats
    $today_sql = "SELECT 
                    COUNT(*) as orders_today,
                    COALESCE(SUM(total_order), 0) as revenue_today
                  FROM `orders`
                  WHERE DATE(date_order) = '$today' AND action = 2";
    $today_stats = $post->select($today_sql)[0];
    
    // This month's stats
    $month_sql = "SELECT 
                    COUNT(*) as orders_month,
                    COALESCE(SUM(total_order), 0) as revenue_month
                  FROM `orders`
                  WHERE date_order >= '$month_start' AND action = 2";
    $month_stats = $post->select($month_sql)[0];
    
    // Total stats
    $total_sql = "SELECT 
                    COUNT(*) as total_orders,
                    COALESCE(SUM(total_order), 0) as total_revenue,
                    COALESCE(AVG(total_order), 0) as avg_order_value
                  FROM `orders`
                  WHERE action = 2";
    $total_stats = $post->select($total_sql)[0];
    
    // Products sold
    $products_sql = "SELECT SUM(quantity_detail) as products_sold
                     FROM `order_detail` od
                     JOIN `orders` o ON od.order_id = o.id_order
                     WHERE o.action = 2";
    $products_stats = $post->select($products_sql)[0];
    
    return array_merge($today_stats, $month_stats, $total_stats, $products_stats);
}

// ==================== EXPORT FUNCTIONS ====================

// Export to CSV
function export_to_csv($data, $filename, $headers = [])
{
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    // Add BOM for Excel UTF-8 support
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Headers
    if (!empty($headers)) {
        fputcsv($output, $headers);
    } elseif (!empty($data)) {
        fputcsv($output, array_keys($data[0]));
    }
    
    // Data
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    
    fclose($output);
    exit;
}
