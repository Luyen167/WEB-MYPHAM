<?php
// Controller for product listing with advanced filter
// This file is included before danhmuc.php view

// Get filter parameters from GET
$filter_params = [
    'search' => $_GET['search'] ?? '',
    'cate_id' => $_GET['cate_id'] ?? '',
    'brand' => $_GET['brand'] ?? '',
    'min_price' => $_GET['min_price'] ?? '',
    'max_price' => $_GET['max_price'] ?? '',
    'min_rating' => $_GET['min_rating'] ?? '',
    'sort' => $_GET['sort'] ?? '',
];

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$products_per_page = 12;
$offset = ($page - 1) * $products_per_page;

// Add pagination to filter params
$filter_params['limit'] = $products_per_page;
$filter_params['offset'] = $offset;

// Get filtered products
$save_dm = filter_products_advanced($filter_params);

// Count total products for pagination
$filter_params_count = $filter_params;
unset($filter_params_count['limit']);
unset($filter_params_count['offset']);
$total_products = count_filtered_products_data($filter_params_count);

// Calculate pagination
$mang = phantrang($total_products, $products_per_page, $page);
?>
