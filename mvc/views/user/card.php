<?php if (isset($_SESSION['mang_dathang'])) {
    unset($_SESSION['mang_dathang']);
} ?>

<?php
// Calculate cart totals
$cart_subtotal = 0;
$cart_total_savings = 0;
$cart_item_count = 0;

if (!empty($_SESSION['cart_pro'])) {
    foreach ($_SESSION['cart_pro'] as $item) {
        $original_price = $item['price_pro'] * $item['quantity_pro'];
        $discounted_price = ($item['price_pro'] - ($item['price_pro'] * ($item['sale_pro'] / 100))) * $item['quantity_pro'];
        $cart_subtotal += $discounted_price;
        $cart_total_savings += ($original_price - $discounted_price);
        $cart_item_count++;
    }
}
?>

<main class="container mt-4">
    <!-- Cart Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-shopping-cart"></i> Giỏ hàng của bạn</h2>
        <a href="<?= CONTROLLERS_USER ?>" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left"></i> Tiếp tục mua sắm
        </a>
    </div>

    <?php if (!empty($_SESSION['cart_pro'])): ?>
    <div class="row">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Sản phẩm (<?= $cart_item_count ?> món)</h5>
                    
                    <form action="<?= CONTROLLERS_USER ?>?action=dathang" method="post" id="cart-form">
                        <?php foreach ($_SESSION['cart_pro'] as $key => $val): 
                            extract($val);
                            $item_original = $price_pro * $quantity_pro;
                            $item_discount_price = $price_pro - ($price_pro * ($sale_pro / 100));
                            $item_total = $item_discount_price * $quantity_pro;
                            $item_savings = $item_original - $item_total;
                        ?>
                        <div class="cart-item border-bottom py-3">
                            <div class="row align-items-center">
                                <!-- Checkbox -->
                                <div class="col-auto">
                                    <input type="checkbox" name="checkbox[]" class="form-check-input" value="<?= $id_pro ?>" checked>
                                    <input type="hidden" name="id_cart[]" value="<?= $id_pro ?>">
                                </div>
                                
                                <!-- Product Image -->
                                <div class="col-md-2">
                                    <img src="<?= IMAGE ?><?= $anh_pro ?>" alt="<?= $title_pro ?>" class="img-fluid rounded" style="max-height: 100px; object-fit: cover;">
                                </div>
                                
                                <!-- Product Info -->
                                <div class="col-md-4">
                                    <h6 class="mb-1"><?= $title_pro ?></h6>
                                    <?php if ($sale_pro > 0): ?>
                                        <span class="badge bg-danger">-<?= $sale_pro ?>%</span>
                                    <?php endif; ?>
                                    <div class="text-muted small mt-1">
                                        <del><?= number_format($price_pro) ?>đ</del>
                                        <span class="text-danger fw-bold ms-2"><?= number_format($item_discount_price) ?>đ</span>
                                    </div>
                                </div>
                                
                                <!-- Quantity Controls -->
                                <div class="col-md-3">
                                    <div class="input-group input-group-sm">
                                        <button type="button" class="btn btn-outline-secondary btn-minus" data-id="<?= $id_pro ?>">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="number" name="number_cart[]" class="form-control text-center quantity-input" 
                                               value="<?= $quantity_pro ?>" min="1" max="99" data-id="<?= $id_pro ?>">
                                        <button type="button" class="btn-outline-secondary btn btn-plus" data-id="<?= $id_pro ?>">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Item Total -->
                                <div class="col-md-2 text-end">
                                    <div class="fw-bold text-primary"><?= number_format($item_total) ?>đ</div>
                                    <?php if ($item_savings > 0): ?>
                                        <small class="text-success">Tiết kiệm <?= number_format($item_savings) ?>đ</small>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Remove Button -->
                                <div class="col-auto">
                                    <a href="<?= GET ?>?id_cart_gh=<?= $id_pro ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('Bạn muốn xóa sản phẩm này?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <!-- Cart Actions -->
                        <div class="d-flex justify-content-between mt-3">
                            <button type="submit" name="capnhat_cart" class="btn btn-outline-primary">
                                <i class="fas fa-sync"></i> Cập nhật giỏ hàng
                            </button>
                            <a href="<?= GET ?>?action=xoa_all_cart" 
                               class="btn btn-outline-danger" 
                               onclick="return confirm('Bạn muốn xóa toàn bộ giỏ hàng?')">
                                <i class="fas fa-trash-alt"></i> Xóa giỏ hàng
                            </a>
                        </div>
                </div>
            </div>
        </div>
        
        <!-- Cart Summary -->
        <div class="col-lg-4">
            <div class="card shadow-sm sticky-top" style="top: 20px;">
                <div class="card-body">
                    <h5 class="card-title mb-3">Tổng đơn hàng</h5>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tạm tính:</span>
                        <span><?= number_format($cart_subtotal + $cart_total_savings) ?>đ</span>
                    </div>
                    
                    <?php if ($cart_total_savings > 0): ?>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span><i class="fas fa-tag"></i> Tiết kiệm:</span>
                        <span>-<?= number_format($cart_total_savings) ?>đ</span>
                    </div>
                    <?php endif; ?>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Tổng cộng:</strong>
                        <strong class="text-danger fs-5"><?= number_format($cart_subtotal) ?>đ</strong>
                    </div>
                    
                    <button type="submit" name="detal_check" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-shopping-bag"></i> Tiến hành đặt hàng
                    </button>
                    
                    <div class="text-center text-muted small mt-2">
                        <i class="fas fa-shield-alt"></i> Thanh toán an toàn & bảo mật
                    </div>
                </div>
            </div>
        </div>
        </form>
    </div>
    
    <!-- Related Products -->
    <?php
    // Get related products based on cart items
    $related_products = [];
    if (!empty($_SESSION['cart_pro'])) {
        $cart_product_ids = array_column($_SESSION['cart_pro'], 'id_pro');
        $cart_categories = [];
        
        // Get categories of cart products
        foreach ($cart_product_ids as $prod_id) {
            $product_info = $post->get_val_id('products', 'id_pro', $prod_id);
            if (!empty($product_info)) {
                $cart_categories[] = $product_info[0]['cate_id'];
            }
        }
        
        // Get related products from same categories
        if (!empty($cart_categories)) {
            $cart_categories = array_unique($cart_categories);
            $all_related = [];
            
            foreach ($cart_categories as $cat_id) {
                $cat_products = $post->get_val_id('products', 'cate_id', $cat_id);
                if (!empty($cat_products)) {
                    foreach ($cat_products as $prod) {
                        // Exclude products already in cart and hidden products
                        if (!in_array($prod['id_pro'], $cart_product_ids) && $prod['hiden_pro'] == 0) {
                            $all_related[] = $prod;
                        }
                    }
                }
            }
            
            // Sort by rating and views, limit to 4
            if (!empty($all_related)) {
                usort($all_related, function($a, $b) {
                    if ($a['rating_avg'] == $b['rating_avg']) {
                        return $b['view_pro'] - $a['view_pro'];
                    }
                    return $b['rating_avg'] - $a['rating_avg'];
                });
                $related_products = array_slice($all_related, 0, 4);
            }
        }
    }
    ?>
    
    <?php if (!empty($related_products)): ?>
    <div class="mt-5">
        <h4 class="mb-4"><i class="fas fa-heart"></i> Có thể bạn cũng thích</h4>
        <div class="row">
            <?php foreach ($related_products as $product): ?>
            <div class="col-md-3 mb-3">
                <div class="card h-100 shadow-sm hover-shadow">
                    <img src="<?= IMAGE ?><?= $product['image_pro'] ?>" class="card-img-top" alt="<?= $product['title_pro'] ?>" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="card-title text-truncate"><?= $product['title_pro'] ?></h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <?php if ($product['sale_pro'] > 0): ?>
                                    <del class="text-muted small"><?= number_format($product['price_pro']) ?>đ</del><br>
                                    <span class="text-danger fw-bold"><?= number_format($product['price_pro'] - ($product['price_pro'] * ($product['sale_pro'] / 100))) ?>đ</span>
                                <?php else: ?>
                                    <span class="fw-bold"><?= number_format($product['price_pro']) ?>đ</span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($product['rating_avg']) && $product['rating_avg'] > 0): ?>
                                <small class="text-warning">
                                    <i class="fas fa-star"></i> <?= number_format($product['rating_avg'], 1) ?>
                                </small>
                            <?php endif; ?>
                        </div>
                        <a href="<?= CONTROLLERS_USER ?>?action=chitiet&id_chitiet=<?= $product['id_pro'] ?>" class="btn btn-sm btn-outline-primary w-100 mt-2">
                            <i class="fas fa-eye"></i> Xem chi tiết
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <?php else: ?>
    <!-- Empty Cart State -->
    <div class="text-center py-5">
        <i class="fas fa-shopping-cart text-muted" style="font-size: 80px;"></i>
        <h3 class="mt-4">Giỏ hàng trống</h3>
        <p class="text-muted">Bạn chưa có sản phẩm nào trong giỏ hàng</p>
        <a href="<?= CONTROLLERS_USER ?>" class="btn btn-primary mt-3">
            <i class="fas fa-shopping-bag"></i> Mua sắm ngay
        </a>
    </div>
    <?php endif; ?>
</main>

<style>
.cart-item {
    transition: background-color 0.3s ease;
}

.cart-item:hover {
    background-color: #f8f9fa;
}

.hover-shadow {
    transition: box-shadow 0.3s ease;
}

.hover-shadow:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.quantity-input {
    max-width: 60px;
}

.btn-minus, .btn-plus {
    padding: 0.25rem 0.5rem;
}

.sticky-top {
    z-index: 1020;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quantity controls
    document.querySelectorAll('.btn-minus').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.quantity-input');
            const currentValue = parseInt(input.value);
            if (currentValue > 1) {
                input.value = currentValue - 1;
            }
        });
    });
    
    document.querySelectorAll('.btn-plus').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.quantity-input');
            const currentValue = parseInt(input.value);
            const maxValue = parseInt(input.getAttribute('max'));
            if (currentValue < maxValue) {
                input.value = currentValue + 1;
            }
        });
    });
    
    // Prevent negative or zero values
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            if (this.value < 1) this.value = 1;
            if (this.value > 99) this.value = 99;
        });
    });
});
</script>