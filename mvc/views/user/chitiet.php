<!-- \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\main\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\ -->


<?php foreach ($post->get_val_id('products', 'id_pro', $_GET['id_chitiet']) as $val) : extract($val); ?>
    <main class="container mt-5">
        <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="../html/home.html">Trang chủ</a></li>
            <li class="breadcrumb-item active"><a href="../html/chitiet.html">Chi tiết sản phẩm</a></li>
        </ul>
        <div class="container tieude-main py-1">
            <a href="">
                <span class="text-white"><i class="far fa-comment"></i> Chi tiết sản phẩm</span>
            </a>
        </div>
        <section class="p-5" style="box-shadow: 0px 0px 10px rgba(134, 133, 133, 0.37); border-radius: 0px 0px 40px 40px;">
            <div class="row">
                <div class="col-md-6 mb-4 mb-md-0">
                    <div id="mdb-lightbox-ui">

                    </div>

                    <div class="mdb-lightbox">

                        <div class="row product-gallery">

                            <div class="img col-12 mb-0 img-magnifier-container">
                                <img src="<?= IMAGE ?><?= $image_pro ?>" id="myimage" class="img-fluid z-depth-1">
                            </div>

                            <div class="col-12 mt-3">
                                <div class="row">
                                    <?php if (!empty($post->get_val_id('albums', 'id_product', $_GET['id_chitiet']))) {
                                        foreach ($post->get_val_id('albums', 'id_product', $_GET['id_chitiet']) as $val) : extract($val) ?>
                                            <div class=" col-3 border d-flex">
                                                <img src="<?= IMAGE ?><?= $image_album ?>" width="100px" height="100px">
                                                <div class="mask rgba-white-slight"></div>
                                            </div>
                                    <?php endforeach;
                                    } ?>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-md-6">
                    <p class="fs-5">
                        <i class="fab fa-shopify"></i> <strong> Sản phẩm: <?= $title_pro ?></strong>
                    </p>
                    
                    <?php if (!empty($brand)): ?>
                    <p class="mb-2">
                        <i class="fas fa-tag"></i> <strong>Thương hiệu:</strong> 
                        <span class="badge bg-primary"><?= $brand ?></span>
                    </p>
                    <?php endif; ?>
                    
                    <!-- Rating Display -->
                    <?php if (!empty($rating_avg) && $rating_avg > 0): ?>
                    <div class="mb-3">
                        <div class="d-flex align-items-center">
                            <div class="rating-stars me-2">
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
                            <span class="text-muted"><strong><?= number_format($rating_avg, 1) ?></strong>/5 (<?= $rating_count ?> đánh giá)</span>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <p><span class="mr-1"><i class="fas fa-tags"></i> giá gốc:
                            <?= number_format($price_pro) ?>đ
                        </span></p>
                    <h5 class="card-title d-flex">
                        <span class=""><i class="fas fa-percent"></i> Sale: </span>
                        <div class="sale_sp mx-2">
                            <span>
                                <?= $sale_pro ?>%
                            </span>
                        </div>

                    </h5>
                    <h5 class="card-title text-dark"><i class="fas fa-eye"></i> View:
                        <?= $view_pro ?>
                    </h5>
                    <hr>
                    
                    <!-- Color Selection -->
                    <?php 
                    $colors = !empty($colors) ? json_decode($colors, true) : [];
                    if (!empty($colors) && is_array($colors)): 
                    ?>
                    <div class="mb-3">
                        <p class="mb-2"><strong><i class="fas fa-palette"></i> Màu sắc:</strong></p>
                        <div class="color-options d-flex flex-wrap gap-2">
                            <?php foreach ($colors as $color): ?>
                                <button type="button" class="btn btn-outline-secondary btn-sm color-option" data-color="<?= $color ?>">
                                    <?= $color ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Size Selection -->
                    <?php 
                    $sizes = !empty($sizes) ? json_decode($sizes, true) : [];
                    if (!empty($sizes) && is_array($sizes)): 
                    ?>
                    <div class="mb-3">
                        <p class="mb-2"><strong><i class="fas fa-ruler"></i> Kích thước:</strong></p>
                        <div class="size-options d-flex flex-wrap gap-2">
                            <?php foreach ($sizes as $size): ?>
                                <button type="button" class="btn btn-outline-primary btn-sm size-option" data-size="<?= $size ?>">
                                    <?= $size ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="table-responsive mb-2">
                        <table class="table table-sm table-borderless">
                            <form action="" method="post">
                                <input type="text" name="id_chitiet" value="<?= $id_pro ?>" hidden>
                                <tbody>
                                    <tr>
                                        <td class="pl-0 pb-0 w-25">Số lượng sản phẩm <?= $quantity_pro ?></td>
                                    </tr>
                                    <tr>
                                        <td class="pl-0">
                                            <div class="def-number-input number-input safari_only mb-0">
                                                <div class="handle-counter d-flex">
                                                    <button type="button" id="subtract" id="subtract" class="btn btn-primary">-</button>
                                                    <input type="number" name="quantity" class="mx-2" id="input" min="1" max="<?= $quantity_pro ?>" value="1">
                                                    <button type="button" id="add" class="btn btn-primary">+</button>
                                                </div>
                                                <button type="submit" name="add_to_cart" class="btn m-md-3 mb-2 add_to_card text-white">ADD to CART</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </form>
                        </table>
                    </div>

                    <form action="" method="post" id="product-form">
                        <input type="text" name="id_chitiet" value="<?= $id_pro ?>" hidden>
                        <input type="number" name="quantity" class="mx-2" id="quantity-input" min="1" max="<?= $quantity_pro ?>" value="1" hidden>
                        
                        <div class="d-flex gap-2 mb-3">
                            <button type="button" id="decrease-qty" class="btn btn-outline-secondary">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" id="qty-display" class="form-control text-center" style="width: 80px;" value="1" min="1" max="<?= $quantity_pro ?>" readonly>
                            <button type="button" id="increase-qty" class="btn btn-outline-secondary">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <button type="submit" name="add_to_cart" class="btn btn-success">
                                <i class="fas fa-shopping-cart"></i> Thêm vào giỏ hàng
                            </button>
                            <button type="button" id="buy-now-btn" class="btn btn-primary">
                                <i class="fas fa-bolt"></i> Mua ngay
                            </button>
                            <a href="<?= CONTROLLERS_USER ?>?action=like&id_like=<?= $id_pro ?>" class="btn btn-outline-danger">
                                <i class="far fa-heart"></i> Yêu thích
                            </a>
                            <a href="<?= CONTROLLERS_USER ?>?add_to_compare=<?= $id_pro ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-balance-scale"></i> So sánh
                            </a>
                        </div>
                    </form>

                    </form>

                    <div class="share d-flex align-items-center mb-2">
                        <span class="btn btn-primary">SHARE</span>
                        <div class="col-md-5 col-lg-4 ml-lg-0 text-center text-md-end d-flex">
                            <a class="btn btn-outline-dark btn-floating m-1 text-black" role="button"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-dark btn-floating m-1 text-black" role="button"><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-dark btn-floating m-1 text-black" role="button"><i class="fab fa-google"></i></a>
                            <a class="btn btn-outline-dark btn-floating m-1 text-black" role="button"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>

                    <div class="share mb-2 mt-3">
                        <span class="border-bottom fs-4 text-danger">
                            <i class="ti-link"></i> Thông tin sản phẩm
                        </span>
                        <div class="tt_sp_chitiet d-flex flex-column mt-3">
                            <?php foreach (explode(',', $thongtin) as $val) { ?>
                                <p><strong><i class="ti-minus"></i><span> <?= $val ?></span></strong></p>
                            <?php }
                            ?>
                        </div>
                    </div>

                    <div class="mt-3 mb-5">
                        <span class="border-bottom fs-4 text-danger">
                            Nội dung sản phẩm
                        </span>
                        <div class="tt_sp_chitiet d-flex flex-column mt-3">
                            <span>
                                <?= $content_pro ?>
                            </span>
                        </div>
                    </div>

                </div>

            </div>
        </section>









        <div class="container mt-3">

            <div class="container mt-3">
                <div class="form-group">
                    <div class="container tieude-main py-1">
                        <a href="">
                            <span class="text-white"><i class="fas fa-star"></i> Đánh giá sản phẩm</span>
                        </a>
                    </div>
                    <form action="" method="post" enctype="multipart/form-data" class="mt-3">
                        <?php if (isset($id)): ?>
                            <!-- Rating Stars -->
                            <div class="mb-3">
                                <label class="form-label"><strong>Đánh giá của bạn:</strong></label>
                                <div class="rating-input d-flex align-items-center">
                                    <div class="stars-container">
                                        <i class="far fa-star rating-star" data-rating="1"></i>
                                        <i class="far fa-star rating-star" data-rating="2"></i>
                                        <i class="far fa-star rating-star" data-rating="3"></i>
                                        <i class="far fa-star rating-star" data-rating="4"></i>
                                        <i class="far fa-star rating-star" data-rating="5"></i>
                                    </div>
                                    <span class="ms-2 text-muted" id="rating-text">Chọn đánh giá</span>
                                </div>
                                <input type="hidden" name="rating" id="rating-value" value="0" required>
                            </div>
                            
                            <textarea class="form-control" rows="5" name="comment" id="comment" placeholder="Viết đánh giá của bạn..." required></textarea>
                            
                            <div class="mt-3">
                                <label class="form-label"><strong>Thêm ảnh (tùy chọn):</strong></label>
                                <input type="file" name="review_images[]" class="form-control" multiple accept="image/*">
                                <small class="text-muted">Bạn có thể tải lên nhiều ảnh</small>
                            </div>
                            
                            <input type="submit" name="submit_review" class="btn btn-danger mt-3" value="Gửi đánh giá">
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> Bạn cần <a href="<?= CONTROLLERS_USER ?>?action=login">đăng nhập</a> để đánh giá sản phẩm
                            </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
            <span class="text-danger">

            </span>


            <div class="main_comment container mt-3">
                <div class="container tieude-main py-1">
                    <a href="">
                        <span class="text-white"><i class="far fa-comment"></i> Tất cả đánh giá của khách hàng</span>
                    </a>
                </div>


                <div class="media border p-3">
                    <?php
                    // Get reviews with ratings
                    $reviews = get_product_reviews($_GET['id_chitiet']);
                    if (!empty($reviews)) {
                        foreach ($reviews as $review) : 
                            $review_rating = isset($review['rating']) ? $review['rating'] : 0;
                            $review_images = !empty($review['images']) ? json_decode($review['images'], true) : [];
                        ?>
                            <div class="review-item mb-4 pb-3 border-bottom">
                                <div class="commment_so d-flex align-items-center">
                                    <img src="<?= IMAGE ?><?= $review['avatar'] ?>" class="mr-3 rounded-circle" style="width:60px; height:60px; object-fit: cover;">
                                    <div>
                                        <h5 class="mb-1"><?= $review['name'] ?></h5>
                                        
                                        <!-- Review Rating Stars -->
                                        <?php if ($review_rating > 0): ?>
                                        <div class="review-rating mb-1">
                                            <?php 
                                            for ($i = 1; $i <= 5; $i++) {
                                                if ($i <= $review_rating) {
                                                    echo '<i class="fas fa-star text-warning"></i>';
                                                } else {
                                                    echo '<i class="far fa-star text-warning"></i>';
                                                }
                                            }
                                            ?>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <span class="text-muted small">
                                            <i class="far fa-calendar-alt"></i> <?= date('d/m/Y H:i', strtotime($review['date'])) ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <p class="mb-2"><?= htmlspecialchars($review['content_cm']) ?></p>
                                    
                                    <!-- Review Images -->
                                    <?php if (!empty($review_images) && is_array($review_images)): ?>
                                    <div class="review-images d-flex flex-wrap gap-2 mt-2">
                                        <?php foreach ($review_images as $img): ?>
                                            <img src="<?= IMAGE ?>reviews/<?= $img ?>" alt="Review image" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                                        <?php endforeach; ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if (isset($id) && $id == $review['user_id']): ?>
                                <div class="mt-2">
                                    <a href="<?= GET ?>?action=xoa_cm_cha&id_cm=<?= $review['id_cm'] ?>&id_sp=<?= $_GET['id_chitiet'] ?>" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Xóa
                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                    <?php 
                        endforeach;
                    } else {
                        echo "<div class='text-center py-4'><h5>Chưa có đánh giá nào</h5><p class='text-muted'>Hãy là người đầu tiên đánh giá sản phẩm này!</p></div>";
                    } ?>
                </div>


            </div>


            <div class="container tieude-main p-3 mt-3">
                <a href="">
                    <span class="text-white"><i class="fab fa-shopify"></i> Sản phẩm liên quan</span>
                </a>
            </div>
            <div class="mt-3">
                <div class="swiper mySwiper2">
                    <div class="swiper-wrapper">
                        <?php foreach ($post->new_product($_GET['id_chitiet']) as $val) : extract($val) ?>
                            <div class="swiper-slide">

                                <div class=" p-3 card">
                                    <div class="card__tt">
                                        <div class="card__tt-image">
                                            <img src="<?= IMAGE ?><?= $image_pro ?>" alt="">
                                            <div class="sp__hover d-flex  justify-content-around align-items-center container">
                                                <div class="sp__hover--button">
                                                    <strong><a href="<?= CONTROLLERS_USER ?>?action=chitiet&id_chitiet=<?= $id_pro ?>">Chi tiết</a></strong>
                                                </div>
                                                <div class="icon">
                                                    <ul class="d-flex">
                                                        <li><a href="<?= CONTROLLERS_USER ?>?action=like&id_like=<?= $id_pro ?>"><i class="far fa-heart"></i></a></li>
                                                        <li><a href=""><i class="far fa-share-square"></i></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="stdio">
                                            <span>BACH CHU DESIGN</span>
                                        </div>
                                        <div class="ten_sp">
                                            <strong><?= $title_pro ?></strong>
                                        </div>
                                        <div class="ten_sp">
                                            <span class="text-dark">Số lượng sản phẩm: </span><?= $quantity_pro ?>
                                        </div>
                                        <div class="gia_sp d-flex">
                                            <div class="tt_gia_tien">
                                                <i class="fas fa-tags"></i>
                                            </div>
                                            <div class="gia_goc">
                                                <del><span><?= $price_pro ?></span></del>
                                            </div>
                                            <div class="gach_sp mx-2"></div>
                                            <div class="gia_duocgiam">
                                                <span><?php echo number_format($sale_chinh = $price_pro - $price_pro * ($sale_pro / 100)); ?></span>
                                            </div>
                                            <div class="gach"></div>
                                            <div class="sale_sp">
                                                <span>
                                                    <?= $sale_pro ?>%
                                                </span>
                                            </div>
                                        </div>
                                        <div class="new">
                                            <span>
                                                new
                                            </span>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>

        <div class="container mt-3">

            <div class="container mt-3">
                <div class="form-group">
                    <div class="container tieude-main py-1">
                        <a href="">
                            <span class="text-white"><i class="fas fa-star"></i> Đánh giá sản phẩm</span>
                        </a>
                    </div>
                    <form action="" method="post" enctype="multipart/form-data" class="mt-3">
                        <input type="hidden" name="product_id" value="<?= $id_pro ?>">
                        <?php if (isset($id)): ?>
                            <!-- Rating Stars -->
                            <div class="mb-3">
                                <label class="form-label"><strong>Đánh giá của bạn:</strong></label>
                                <div class="rating-input d-flex align-items-center">
                                    <div class="stars-container">
                                        <i class="far fa-star rating-star" data-rating="1"></i>
                                        <i class="far fa-star rating-star" data-rating="2"></i>
                                        <i class="far fa-star rating-star" data-rating="3"></i>
                                        <i class="far fa-star rating-star" data-rating="4"></i>
                                        <i class="far fa-star rating-star" data-rating="5"></i>
                                    </div>
                                    <span class="ms-2 text-muted" id="rating-text">Chọn đánh giá</span>
                                </div>
                                <input type="hidden" name="rating" id="rating-value" value="0" required>
                            </div>
                            
                            <textarea class="form-control" rows="5" name="comment" id="comment" placeholder="Viết đánh giá của bạn..." required></textarea>
                            
                            <div class="mt-3">
                                <label class="form-label"><strong>Thêm ảnh (tùy chọn):</strong></label>
                                <input type="file" name="review_images[]" class="form-control" multiple accept="image/*">
                                <small class="text-muted">Bạn có thể tải lên nhiều ảnh</small>
                            </div>
                            
                            <input type="submit" name="submit_review" class="btn btn-danger mt-3" value="Gửi đánh giá">
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> Bạn cần <a href="<?= CONTROLLERS_USER ?>?action=login">đăng nhập</a> để đánh giá sản phẩm
                            </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
            <span class="text-danger">

            </span>


            <div class="main_comment container mt-3">
                <div class="container tieude-main py-1">
                    <a href="">
                        <span class="text-white"><i class="far fa-comment"></i> Tất cả đánh giá của khách hàng</span>
                    </a>
                </div>


                <div class="media border p-3">
                    <?php
                    // Get reviews with ratings
                    $reviews = get_product_reviews($_GET['id_chitiet']);
                    if (!empty($reviews)) {
                        foreach ($reviews as $review) : 
                            $review_rating = isset($review['rating']) ? $review['rating'] : 0;
                            $review_images = !empty($review['images']) ? json_decode($review['images'], true) : [];
                        ?>
                            <div class="review-item mb-4 pb-3 border-bottom">
                                <div class="commment_so d-flex align-items-center">
                                    <img src="<?= IMAGE ?><?= $review['avatar'] ?>" class="mr-3 rounded-circle" style="width:60px; height:60px; object-fit: cover;">
                                    <div>
                                        <h5 class="mb-1"><?= $review['name'] ?></h5>
                                        
                                        <!-- Review Rating Stars -->
                                        <?php if ($review_rating > 0): ?>
                                        <div class="review-rating mb-1">
                                            <?php 
                                            for ($i = 1; $i <= 5; $i++) {
                                                if ($i <= $review_rating) {
                                                    echo '<i class="fas fa-star text-warning"></i>';
                                                } else {
                                                    echo '<i class="far fa-star text-warning"></i>';
                                                }
                                            }
                                            ?>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <span class="text-muted small">
                                            <i class="far fa-calendar-alt"></i> <?= date('d/m/Y H:i', strtotime($review['date'])) ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <p class="mb-2"><?= htmlspecialchars($review['content_cm']) ?></p>
                                    
                                    <!-- Review Images -->
                                    <?php if (!empty($review_images) && is_array($review_images)): ?>
                                    <div class="review-images d-flex flex-wrap gap-2 mt-2">
                                        <?php foreach ($review_images as $img): ?>
                                            <img src="<?= IMAGE ?>reviews/<?= $img ?>" alt="Review image" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                                        <?php endforeach; ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if (isset($id) && $id == $review['user_id']): ?>
                                <div class="mt-2">
                                    <a href="<?= GET ?>?action=xoa_cm_cha&id_cm=<?= $review['id_cm'] ?>&id_sp=<?= $_GET['id_chitiet'] ?>" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Xóa
                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                    <?php 
                        endforeach;
                    } else {
                        echo "<div class='text-center py-4'><h5>Chưa có đánh giá nào</h5><p class='text-muted'>Hãy là người đầu tiên đánh giá sản phẩm này!</p></div>";
                    } ?>
                </div>


            </div>


            <div class="container tieude-main p-3 mt-3">
                <a href="">
                    <span class="text-white"><i class="fab fa-shopify"></i> Sản phẩm liên quan</span>
                </a>
            </div>
            <div class="mt-3">
                <div class="swiper mySwiper2">
                    <div class="swiper-wrapper">
                        <?php foreach ($post->new_product($_GET['id_chitiet']) as $val) : extract($val) ?>
                            <div class="swiper-slide">

                                <div class=" p-3 card">
                                    <div class="card__tt">
                                        <div class="card__tt-image">
                                            <img src="<?= IMAGE ?><?= $image_pro ?>" alt="">
                                            <div class="sp__hover d-flex  justify-content-around align-items-center container">
                                                <div class="sp__hover--button">
                                                    <strong><a href="<?= CONTROLLERS_USER ?>?action=chitiet&id_chitiet=<?= $id_pro ?>">Chi tiết</a></strong>
                                                </div>
                                                <div class="icon">
                                                    <ul class="d-flex">
                                                        <li><a href="<?= CONTROLLERS_USER ?>?action=like&id_like=<?= $id_pro ?>"><i class="far fa-heart"></i></a></li>
                                                        <li><a href=""><i class="far fa-share-square"></i></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="stdio">
                                            <span>BACH CHU DESIGN</span>
                                        </div>
                                        <div class="ten_sp">
                                            <strong><?= $title_pro ?></strong>
                                        </div>
                                        <div class="ten_sp">
                                            <span class="text-dark">Số lượng sản phẩm: </span><?= $quantity_pro ?>
                                        </div>
                                        <div class="gia_sp d-flex">
                                            <div class="tt_gia_tien">
                                                <i class="fas fa-tags"></i>
                                            </div>
                                            <div class="gia_goc">
                                                <del><span><?= $price_pro ?></span></del>
                                            </div>
                                            <div class="gach_sp mx-2"></div>
                                            <div class="gia_duocgiam">
                                                <span><?php echo number_format($sale_chinh = $price_pro - $price_pro * ($sale_pro / 100)); ?></span>
                                            </div>
                                            <div class="gach"></div>
                                            <div class="sale_sp">
                                                <span>
                                                    <?= $sale_pro ?>%
                                                </span>
                                            </div>
                                        </div>
                                        <div class="new">
                                            <span>
                                                new
                                            </span>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>

    </main>
<?php endforeach; ?>

<style>
/* Color and Size Selection */
.color-option, .size-option {
    cursor: pointer;
    transition: all 0.3s ease;
}

.color-option:hover, .size-option:hover {
    transform: translateY(-2px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.color-option.active {
    background-color: #6c757d !important;
    color: white !important;
    border-color: #6c757d !important;
}

.size-option.active {
    background-color: #0d6efd !important;
    color: white !important;
    border-color: #0d6efd !important;
}

/* Rating Stars */
.rating-star {
    font-size: 24px;
    cursor: pointer;
    color: #ffc107;
    transition: all 0.2s ease;
}

.rating-star:hover {
    transform: scale(1.2);
}

.rating-stars i {
    font-size: 16px;
}

.review-rating i {
    font-size: 14px;
}

/* Review Images */
.review-images img {
    cursor: pointer;
    transition: transform 0.3s ease;
}

.review-images img:hover {
    transform: scale(1.05);
}

.review-item {
    transition: background-color 0.3s ease;
}

.review-item:hover {
    background-color: #f8f9fa;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Color Selection
    const colorOptions = document.querySelectorAll('.color-option');
    colorOptions.forEach(option => {
        option.addEventListener('click', function() {
            colorOptions.forEach(opt => opt.classList.remove('active'));
            this.classList.add('active');
        });
    });
    
    // Size Selection
    const sizeOptions = document.querySelectorAll('.size-option');
    sizeOptions.forEach(option => {
        option.addEventListener('click', function() {
            sizeOptions.forEach(opt => opt.classList.remove('active'));
            this.classList.add('active');
        });
    });
    
    // Star Rating Selection
    const ratingStars = document.querySelectorAll('.rating-star');
    const ratingValue = document.getElementById('rating-value');
    const ratingText = document.getElementById('rating-text');
    
    const ratingTexts = {
        1: 'Rất tệ',
        2: 'Tệ',
        3: 'Bình thường',
        4: 'Tốt',
        5: 'Tuyệt vời'
    };
    
    ratingStars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = parseInt(this.getAttribute('data-rating'));
            ratingValue.value = rating;
            ratingText.textContent = ratingTexts[rating];
            
            // Update star display
            ratingStars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.remove('far');
                    s.classList.add('fas');
                } else {
                    s.classList.remove('fas');
                    s.classList.add('far');
                }
            });
        });
        
        // Hover effect
        star.addEventListener('mouseenter', function() {
            const rating = parseInt(this.getAttribute('data-rating'));
            ratingStars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.add('fas');
                    s.classList.remove('far');
                } else {
                    s.classList.add('far');
                    s.classList.remove('fas');
                }
            });
        });
    });
    
    // Reset stars on mouse leave
    const starsContainer = document.querySelector('.stars-container');
    if (starsContainer) {
        starsContainer.addEventListener('mouseleave', function() {
            const currentRating = parseInt(ratingValue.value);
            ratingStars.forEach((s, index) => {
                if (index < currentRating) {
                    s.classList.add('fas');
                    s.classList.remove('far');
                } else {
                    s.classList.add('far');
                    s.classList.remove('fas');
                }
            });
        });
    }
    
    // Quantity Controls
    const qtyDisplay = document.getElementById('qty-display');
    const qtyInput = document.getElementById('quantity-input');
    const decreaseBtn = document.getElementById('decrease-qty');
    const increaseBtn = document.getElementById('increase-qty');
    const maxQty = parseInt(qtyDisplay.getAttribute('max'));
    
    if (decreaseBtn) {
        decreaseBtn.addEventListener('click', function() {
            let currentQty = parseInt(qtyDisplay.value);
            if (currentQty > 1) {
                currentQty--;
                qtyDisplay.value = currentQty;
                qtyInput.value = currentQty;
            }
        });
    }
    
    if (increaseBtn) {
        increaseBtn.addEventListener('click', function() {
            let currentQty = parseInt(qtyDisplay.value);
            if (currentQty < maxQty) {
                currentQty++;
                qtyDisplay.value = currentQty;
                qtyInput.value = currentQty;
            }
        });
    }
    
    // Buy Now Button
    const buyNowBtn = document.getElementById('buy-now-btn');
    if (buyNowBtn) {
        buyNowBtn.addEventListener('click', function() {
            const form = document.getElementById('product-form');
            const formData = new FormData(form);
            formData.append('add_to_cart', '1');
            
            // Submit form via AJAX to add to cart
            fetch('', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                // Redirect to checkout page
                window.location.href = '<?= CONTROLLERS_USER ?>?action=dathang';
            })
            .catch(error => {
                console.error('Error:', error);
                // Still redirect even if there's an error
                window.location.href = '<?= CONTROLLERS_USER ?>?action=dathang';
            });
        });
    }
});
</script>