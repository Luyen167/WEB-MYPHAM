<!-- Product Comparison Page -->
<main class="main__one mt-3 container-xl">
    <div class="tieude-main p-3 mt-3">
        <a href="">
            <span class="text-white"><i class="fas fa-balance-scale"></i> So sánh sản phẩm</span>
        </a>
    </div>

    <?php
    // Get comparison products
    $user_id = isset($_COOKIE['id_user']) ? $_COOKIE['id_user'] : null;
    $session_id = session_id();
    $comparison_products = get_comparison_products($user_id, $session_id);
    
    if (!empty($comparison_products)):
    ?>
    
    <div class="comparison-container bg-white p-4 mt-3 rounded shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Đang so sánh <?= count($comparison_products) ?> sản phẩm</h5>
            <a href="<?= CONTROLLERS_USER ?>?clear_compare=1" class="btn btn-danger btn-sm">
                <i class="fas fa-trash"></i> Xóa tất cả
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered comparison-table">
                <thead class="table-light">
                    <tr>
                        <th style="width: 200px;">Thuộc tính</th>
                        <?php foreach ($comparison_products as $product): ?>
                            <th class="text-center">
                                <a href="<?= CONTROLLERS_USER ?>?remove_from_compare=<?= $product['id_pro'] ?>" 
                                   class="btn btn-sm btn-outline-danger float-end">
                                    <i class="fas fa-times"></i>
                                </a>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <!-- Product Images -->
                    <tr>
                        <td><strong>Hình ảnh</strong></td>
                        <?php foreach ($comparison_products as $product): ?>
                            <td class="text-center">
                                <a href="<?= CONTROLLERS_USER ?>?action=chitiet&id_chitiet=<?= $product['id_pro'] ?>">
                                    <img src="<?= IMAGE ?><?= $product['image_pro'] ?>" 
                                         alt="<?= $product['title_pro'] ?>" 
                                         class="img-fluid" 
                                         style="max-height: 200px; object-fit: cover;">
                                </a>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Product Names -->
                    <tr>
                        <td><strong>Tên sản phẩm</strong></td>
                        <?php foreach ($comparison_products as $product): ?>
                            <td class="text-center">
                                <a href="<?= CONTROLLERS_USER ?>?action=chitiet&id_chitiet=<?= $product['id_pro'] ?>" 
                                   class="text-decoration-none">
                                    <strong><?= $product['title_pro'] ?></strong>
                                </a>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Brand -->
                    <tr>
                        <td><strong>Thương hiệu</strong></td>
                        <?php foreach ($comparison_products as $product): ?>
                            <td class="text-center">
                                <?php if (!empty($product['brand'])): ?>
                                    <span class="badge bg-primary"><?= $product['brand'] ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Price -->
                    <tr>
                        <td><strong>Giá gốc</strong></td>
                        <?php foreach ($comparison_products as $product): ?>
                            <td class="text-center">
                                <span class="text-decoration-line-through text-muted">
                                    <?= number_format($product['price_pro']) ?>đ
                                </span>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Sale Price -->
                    <tr class="table-warning">
                        <td><strong>Giá sau giảm</strong></td>
                        <?php foreach ($comparison_products as $product): 
                            $sale_price = $product['price_pro'] - ($product['price_pro'] * ($product['sale_pro'] / 100));
                        ?>
                            <td class="text-center">
                                <strong class="text-danger fs-5"><?= number_format($sale_price) ?>đ</strong>
                                <?php if ($product['sale_pro'] > 0): ?>
                                    <br><span class="badge bg-danger">-<?= $product['sale_pro'] ?>%</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Rating -->
                    <tr>
                        <td><strong>Đánh giá</strong></td>
                        <?php foreach ($comparison_products as $product): ?>
                            <td class="text-center">
                                <?php if (!empty($product['rating_avg']) && $product['rating_avg'] > 0): ?>
                                    <div class="rating-stars">
                                        <?php 
                                        $full_stars = floor($product['rating_avg']);
                                        $half_star = ($product['rating_avg'] - $full_stars) >= 0.5 ? 1 : 0;
                                        $empty_stars = 5 - $full_stars - $half_star;
                                        
                                        for ($i = 0; $i < $full_stars; $i++) {
                                            echo '<i class="fas fa-star text-warning"></i>';
                                        }
                                        if ($half_star) {
                                            echo '<i class="fas fa-star-half-alt text-warning"></i>';
                                        }
                                        for ($i = 0; $i < $empty_stars; $i++) {
                                            echo '<i class="far fa-star text-warning"></i>';
                                        }
                                        ?>
                                    </div>
                                    <small class="text-muted">
                                        <?= number_format($product['rating_avg'], 1) ?>/5 
                                        (<?= $product['rating_count'] ?> đánh giá)
                                    </small>
                                <?php else: ?>
                                    <span class="text-muted">Chưa có đánh giá</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Colors -->
                    <tr>
                        <td><strong>Màu sắc</strong></td>
                        <?php foreach ($comparison_products as $product): 
                            $colors = !empty($product['colors']) ? json_decode($product['colors'], true) : [];
                        ?>
                            <td class="text-center">
                                <?php if (!empty($colors) && is_array($colors)): ?>
                                    <?php foreach ($colors as $color): ?>
                                        <span class="badge bg-secondary me-1"><?= $color ?></span>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Sizes -->
                    <tr>
                        <td><strong>Kích thước</strong></td>
                        <?php foreach ($comparison_products as $product): 
                            $sizes = !empty($product['sizes']) ? json_decode($product['sizes'], true) : [];
                        ?>
                            <td class="text-center">
                                <?php if (!empty($sizes) && is_array($sizes)): ?>
                                    <?php foreach ($sizes as $size): ?>
                                        <span class="badge bg-info me-1"><?= $size ?></span>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Stock -->
                    <tr>
                        <td><strong>Tình trạng</strong></td>
                        <?php foreach ($comparison_products as $product): ?>
                            <td class="text-center">
                                <?php if ($product['quantity_pro'] > 0): ?>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check"></i> Còn hàng (<?= $product['quantity_pro'] ?>)
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times"></i> Hết hàng
                                    </span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Special Badge -->
                    <tr>
                        <td><strong>Đặc biệt</strong></td>
                        <?php foreach ($comparison_products as $product): ?>
                            <td class="text-center">
                                <?php if ($product['special_pro'] == 1): ?>
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-star"></i> Sản phẩm nổi bật
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Technical Specifications -->
                    <tr>
                        <td><strong>Thông số kỹ thuật</strong></td>
                        <?php foreach ($comparison_products as $product): ?>
                            <td>
                                <?php if (!empty($product['thongtin'])): 
                                    $specs = explode(',', $product['thongtin']);
                                ?>
                                    <ul class="list-unstyled mb-0 small">
                                        <?php foreach ($specs as $spec): ?>
                                            <li><i class="fas fa-check text-success"></i> <?= trim($spec) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <span class="text-muted">Không có thông tin</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Actions -->
                    <tr class="table-light">
                        <td><strong>Hành động</strong></td>
                        <?php foreach ($comparison_products as $product): ?>
                            <td class="text-center">
                                <div class="d-grid gap-2">
                                    <a href="<?= CONTROLLERS_USER ?>?action=chitiet&id_chitiet=<?= $product['id_pro'] ?>" 
                                       class="btn btn-primary btn-sm">
                                        <i class="fas fa-eye"></i> Xem chi tiết
                                    </a>
                                    <a href="<?= CONTROLLERS_USER ?>?action=like&id_like=<?= $product['id_pro'] ?>" 
                                       class="btn btn-outline-danger btn-sm">
                                        <i class="far fa-heart"></i> Yêu thích
                                    </a>
                                </div>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <?php else: ?>
    
    <div class="text-center py-5">
        <i class="fas fa-balance-scale fa-5x text-muted mb-3"></i>
        <h3>Chưa có sản phẩm để so sánh</h3>
        <p class="text-muted">Hãy thêm sản phẩm vào danh sách so sánh để xem sự khác biệt</p>
        <a href="<?= CONTROLLERS_USER ?>" class="btn btn-primary">
            <i class="fas fa-shopping-bag"></i> Tiếp tục mua sắm
        </a>
    </div>
    
    <?php endif; ?>
</main>

<style>
.comparison-table {
    font-size: 14px;
}

.comparison-table td {
    vertical-align: middle;
}

.comparison-table img {
    transition: transform 0.3s ease;
}

.comparison-table img:hover {
    transform: scale(1.05);
}

.comparison-container {
    overflow-x: auto;
}

.rating-stars i {
    font-size: 14px;
}

@media (max-width: 768px) {
    .comparison-table {
        font-size: 12px;
    }
    
    .comparison-table img {
        max-height: 150px !important;
    }
}
</style>
