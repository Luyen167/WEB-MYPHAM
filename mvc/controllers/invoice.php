<?php
// Invoice Controller
include_once "../models/function.php";

if (!isset($_GET['id'])) {
    die("Order ID is required");
}

$order_id = intval($_GET['id']);

// Get invoice data
$invoice_data = get_order_invoice_data($order_id);

if (!$invoice_data) {
    die("Order not found");
}

$order = $invoice_data['order'];
$items = $invoice_data['items'];
$company = $invoice_data['company'];

// Calculate totals
$subtotal = 0;
foreach ($items as $item) {
    $price = $item['price_pro'];
    $sale = $item['sale_pro'];
    $final_price = $price - ($price * $sale / 100);
    $subtotal += $final_price * $item['quantity_detail'];
}

$shipping_fee = $order['shipping_fee'] ?? 0;
$discount = $order['discount_amount'] ?? 0;
$total = $order['total_order'];

// Include invoice template
include "../views/admin/invoice_template.php";
?>
