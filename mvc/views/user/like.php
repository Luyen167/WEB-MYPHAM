<main class="main__one mt-3 container-xl">
    <div class="tieude-main p-3 mt-3">
        <a href="">
            <span class="text-white"><i class="far fa-heart"></i> Sản phẩm yêu thích</span>
        </a>
    </div>
    
    <?php if(isset($id)): 
        $wishlist_products = $post->get_val_id_join('user_id',$id,'loves','products','loves.pro_id','products.id_pro');
        
        if(!empty($wishlist_products)):
    ?>
    
    <div class="wishlist-container mt-3">
        <div class="row g-3">
            <?php foreach($wishlist_products as $val): extract($val); 
                $sale_price = $price_pro - ($price_pro * ($sale_pro / 100));
            ?>
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card wishlist-card h-100 shadow-sm">
                    <div class="position-relative">
                        <a href="<?= CONTROLLERS_USER ?>?action=chitiet&id_chitiet=<?= $id_pro ?>">
                            <img src="<?= IMAGE ?><?= $image_pro ?>" 
                                 class="card-img-top" 
                                 alt="<?= $title_pro ?>"
                                 style="height: 250px; object-fit: cover;">
                        </a>
                        
                        <!-- Remove from wishlist button -->
                        <a href="<?= GET ?>?action=like&id_chitiet=<?= $id_love ?>" 
                           class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2"
                           title="Xóa khỏi yêu thích">
                            <i class="fas fa-times"></i>
                        </a>
                        
                        <!-- Sale badge -->
                        <?php if ($sale_pro > 0): ?>
                        <span class="badge bg-danger position-absolute top-0 start-0 m-2">
                            -<?= $sale_pro ?>%
                        </span>
                        <?php endif; ?>
                        
                        <!-- Stock status -->
                        <?php if ($quantity_pro <= 0): ?>
                        <span class="badge bg-dark position-absolute bottom-0 start-0 m-2">
                            Hết hàng
                        </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title">
                            <a href="<?= CONTROLLERS_USER ?>?action=chitiet&id_chitiet=<?= $id_pro ?>" 
                               class="text-decoration-none text-dark">
                                <?= $title_pro ?>
                            </a>
                        </h6>
                        
                        <!-- Rating -->
                        <?php if (!empty($rating_avg) && $rating_avg > 0): ?>
                        <div class="mb-2">
                            <div class="rating-stars">
                                <?php 
                                $full_stars = floor($rating_avg);
                                $half_star = ($rating_avg - $full_stars) >= 0.5 ? 1 : 0;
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
                            <small class="text-muted"><?= number_format($rating_avg, 1) ?>/5</small>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Price -->
                        <div class="mb-2">
                            <?php if ($sale_pro > 0): ?>
                            <div class="text-muted text-decoration-line-through small">
                                <?= number_format($price_pro) ?>đ
                            </div>
                            <?php endif; ?>
                            <div class="text-danger fw-bold fs-5">
                                <?= number_format($sale_price) ?>đ
                            </div>
                        </div>
                        
                        <!-- Stock info -->
                        <div class="mb-3">
                            <?php if ($quantity_pro > 0): ?>
                            <small class="text-success">
                                <i class="fas fa-check-circle"></i> Còn hàng: <?= $quantity_pro ?>
                            </small>
                            <?php else: ?>
                            <small class="text-danger">
                                <i class="fas fa-times-circle"></i> Hết hàng
                            </small>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Actions -->
                        <div class="mt-auto d-grid gap-2">
                            <a href="<?= CONTROLLERS_USER ?>?action=chitiet&id_chitiet=<?= $id_pro ?>" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye"></i> Xem chi tiết
                            </a>
                            
                            <a href="<?= CONTROLLERS_USER ?>?add_to_compare=<?= $id_pro ?>" 
                               class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-balance-scale"></i> So sánh
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <?php else: ?>
    
    <div class="text-center py-5">
        <i class="far fa-heart fa-5x text-muted mb-3"></i>
        <h3>Danh sách yêu thích trống</h3>
        <p class="text-muted">Hãy thêm sản phẩm yêu thích để dễ dàng theo dõi</p>
        <a href="<?= CONTROLLERS_USER ?>" class="btn btn-primary">
            <i class="fas fa-shopping-bag"></i> Tiếp tục mua sắm
        </a>
    </div>
    
    <?php endif; ?>
    
    <?php else: ?>
    
    <div class="alert alert-info mt-3" role="alert">
        <i class="fas fa-info-circle"></i> 
        Vui lòng <a href="<?= CONTROLLERS_USER ?>?action=login" class="alert-link">đăng nhập</a> 
        để xem danh sách yêu thích của bạn.
    </div>
    
    <?php endif; ?>
</main>

<style>
.wishlist-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.wishlist-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2) !important;
}

.wishlist-card img {
    transition: transform 0.3s ease;
}

.wishlist-card:hover img {
    transform: scale(1.05);
}

.rating-stars i {
    font-size: 14px;
}

.card-title a:hover {
    color: #0d6efd !important;
}

@media (max-width: 768px) {
    .wishlist-card img {
        height: 200px !important;
    }
}
</style>