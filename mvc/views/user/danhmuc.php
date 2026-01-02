<!-- Advanced Filter Sidebar -->
<div class="all__sp mt-3 container">
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= CONTROLLERS_USER ?>">Trang chủ</a></li>
        <li class="breadcrumb-item active"><a href="<?= CONTROLLERS_USER ?>?action=danhmuc">Danh mục</a></li>
    </ul>

    <div class="container">
        <div class="container tieude-main p-3 mt-3">
            <a href="">
                <span class="text-white"><i class="ti-filter"></i> Lọc & Tìm kiếm sản phẩm</span>
            </a>
        </div>

        <!-- ADVANCED FILTER FORM -->
        <div class="loc_sp p-3">
            <form action="<?= CONTROLLERS_USER ?>?action=danhmuc" method="GET" class="mt-3">
                <input type="hidden" name="action" value="danhmuc">
                
                <div class="row">
                    <!-- Search -->
                    <div class="col-md-3 mb-3">
                        <div class="input__form__icon card">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" class="nhap_input_login" placeholder="Tìm kiếm sản phẩm..." value="<?= $_GET['search'] ?? '' ?>">
                        </div>
                    </div>

                    <!-- Category -->
                    <div class="col-md-3 mb-3">
                        <div class="input__form__icon card">
                            <i class="fas fa-table"></i>
                            <select name="cate_id" class="nhap_input_login">
                                <option value="">Tất cả danh mục</option>
                                <?php foreach ($post->get_val('cates') as $val): ?>
                                    <option value="<?= $val['id_cate'] ?>" <?= (isset($_GET['cate_id']) && $_GET['cate_id'] == $val['id_cate']) ? 'selected' : '' ?>>
                                        <?= $val['name_cate'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Brand -->
                    <div class="col-md-3 mb-3">
                        <div class="input__form__icon card">
                            <i class="fas fa-tag"></i>
                            <select name="brand" class="nhap_input_login">
                                <option value="">Tất cả thương hiệu</option>
                                <?php 
                                $brands = get_brands_list();
                                if (!empty($brands)) {
                                    foreach ($brands as $b): 
                                        if (!empty($b['brand'])):
                                ?>
                                    <option value="<?= $b['brand'] ?>" <?= (isset($_GET['brand']) && $_GET['brand'] == $b['brand']) ? 'selected' : '' ?>>
                                        <?= $b['brand'] ?>
                                    </option>
                                <?php 
                                        endif;
                                    endforeach;
                                } 
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- Sort -->
                    <div class="col-md-3 mb-3">
                        <div class="input__form__icon card">
                            <i class="fas fa-sort"></i>
                            <select name="sort" class="nhap_input_login">
                                <option value="">Sắp xếp</option>
                                <option value="price_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'selected' : '' ?>>Giá: Thấp → Cao</option>
                                <option value="price_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_desc') ? 'selected' : '' ?>>Giá: Cao → Thấp</option>
                                <option value="rating" <?= (isset($_GET['sort']) && $_GET['sort'] == 'rating') ? 'selected' : '' ?>>Đánh giá cao</option>
                                <option value="popular" <?= (isset($_GET['sort']) && $_GET['sort'] == 'popular') ? 'selected' : '' ?>>Phổ biến nhất</option>
                                <option value="newest" <?= (isset($_GET['sort']) && $_GET['sort'] == 'newest') ? 'selected' : '' ?>>Mới nhất</option>
                            </select>
                        </div>
                    </div>

                    <!-- Price Range -->
                    <div class="col-md-3 mb-3">
                        <div class="input__form__icon card">
                            <i class="fas fa-donate"></i>
                            <input type="number" name="min_price" class="nhap_input_login" placeholder="Giá từ" value="<?= $_GET['min_price'] ?? '' ?>">
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="input__form__icon card">
                            <i class="fas fa-donate"></i>
                            <input type="number" name="max_price" class="nhap_input_login" placeholder="Giá đến" value="<?= $_GET['max_price'] ?? '' ?>">
                        </div>
                    </div>

                    <!-- Rating Filter -->
                    <div class="col-md-3 mb-3">
                        <div class="input__form__icon card">
                            <i class="fas fa-star"></i>
                            <select name="min_rating" class="nhap_input_login">
                                <option value="">Tất cả đánh giá</option>
                                <option value="4" <?= (isset($_GET['min_rating']) && $_GET['min_rating'] == '4') ? 'selected' : '' ?>>⭐ 4 sao trở lên</option>
                                <option value="3" <?= (isset($_GET['min_rating']) && $_GET['min_rating'] == '3') ? 'selected' : '' ?>>⭐ 3 sao trở lên</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Color Filter -->
                    <?php 
                    $all_colors = get_all_colors();
                    if (!empty($all_colors)): 
                    ?>
                    <div class="col-md-3 mb-3">
                        <div class="input__form__icon card">
                            <i class="fas fa-palette"></i>
                            <select name="color" class="nhap_input_login">
                                <option value="">Tất cả màu sắc</option>
                                <?php foreach ($all_colors as $color): ?>
                                    <option value="<?= $color ?>" <?= (isset($_GET['color']) && $_GET['color'] == $color) ? 'selected' : '' ?>>
                                        <?= $color ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Size Filter -->
                    <?php 
                    $all_sizes = get_all_sizes();
                    if (!empty($all_sizes)): 
                    ?>
                    <div class="col-md-3 mb-3">
                        <div class="input__form__icon card">
                            <i class="fas fa-ruler"></i>
                            <select name="size" class="nhap_input_login">
                                <option value="">Tất cả kích thước</option>
                                <?php foreach ($all_sizes as $size): ?>
                                    <option value="<?= $size ?>" <?= (isset($_GET['size']) && $_GET['size'] == $size) ? 'selected' : '' ?>>
                                        <?= $size ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Filter Button -->
                    <div class="col-md-3 mb-3">
                        <button type="submit" class="dang_nhap_dk btn w-100">
                            <i class="fas fa-filter"></i> Lọc sản phẩm
                        </button>
                    </div>
                </div>

                <!-- Active Filters Display -->
                <?php if (!empty($_GET['search']) || !empty($_GET['brand']) || !empty($_GET['min_price']) || !empty($_GET['max_price']) || !empty($_GET['color']) || !empty($_GET['size'])): ?>
                <div class="active-filters mt-2">
                    <strong>Đang lọc:</strong>
                    <?php if (!empty($_GET['search'])): ?>
                        <span class="badge bg-primary"><?= htmlspecialchars($_GET['search']) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($_GET['brand'])): ?>
                        <span class="badge bg-info"><?= htmlspecialchars($_GET['brand']) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($_GET['min_price']) || !empty($_GET['max_price'])): ?>
                        <span class="badge bg-success">
                            <?= !empty($_GET['min_price']) ? number_format($_GET['min_price']) : '0' ?>đ - 
                            <?= !empty($_GET['max_price']) ? number_format($_GET['max_price']) : '∞' ?>đ
                        </span>
                    <?php endif; ?>
                    <?php if (!empty($_GET['color'])): ?>
                        <span class="badge bg-secondary">Màu: <?= htmlspecialchars($_GET['color']) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($_GET['size'])): ?>
                        <span class="badge bg-dark">Size: <?= htmlspecialchars($_GET['size']) ?></span>
                    <?php endif; ?>
                    <a href="<?= CONTROLLERS_USER ?>?action=danhmuc" class="badge bg-danger">Xóa bộ lọc</a>
                </div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- SORTING BAR -->
    <div class="container mt-3">
        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
            <div>
                <strong><i class="fas fa-box"></i> Tìm thấy <?= isset($tongsp) ? $tongsp : 0 ?> sản phẩm</strong>
                <?php if (!empty($_GET['sort'])): ?>
                    <span class="text-muted ms-2">
                        - Đang sắp xếp: 
                        <?php
                        $sort_labels = [
                            'price_asc' => 'Giá thấp đến cao',
                            'price_desc' => 'Giá cao đến thấp',
                            'rating' => 'Đánh giá cao nhất',
                            'popular' => 'Phổ biến nhất',
                            'newest' => 'Mới nhất'
                        ];
                        echo $sort_labels[$_GET['sort']] ?? '';
                        ?>
                    </span>
                <?php endif; ?>
            </div>
            
            <div class="d-flex gap-2">
                <span class="me-2"><strong>Sắp xếp:</strong></span>
                <?php
                // Build current filter params without sort
                $current_params = $_GET;
                unset($current_params['sort']);
                $query_string = http_build_query($current_params);
                $base_url = CONTROLLERS_USER . '?action=danhmuc' . ($query_string ? '&' . $query_string : '');
                ?>
                
                <a href="<?= $base_url ?>&sort=price_asc" 
                   class="btn btn-sm <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'btn-primary' : 'btn-outline-primary' ?>">
                    <i class="fas fa-sort-amount-down"></i> Giá ↑
                </a>
                
                <a href="<?= $base_url ?>&sort=price_desc" 
                   class="btn btn-sm <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_desc') ? 'btn-primary' : 'btn-outline-primary' ?>">
                    <i class="fas fa-sort-amount-up"></i> Giá ↓
                </a>
                
                <a href="<?= $base_url ?>&sort=rating" 
                   class="btn btn-sm <?= (isset($_GET['sort']) && $_GET['sort'] == 'rating') ? 'btn-warning' : 'btn-outline-warning' ?>">
                    <i class="fas fa-star"></i> Đánh giá
                </a>
                
                <a href="<?= $base_url ?>&sort=popular" 
                   class="btn btn-sm <?= (isset($_GET['sort']) && $_GET['sort'] == 'popular') ? 'btn-success' : 'btn-outline-success' ?>">
                    <i class="fas fa-fire"></i> Phổ biến
                </a>
                
                <a href="<?= $base_url ?>&sort=newest" 
                   class="btn btn-sm <?= (isset($_GET['sort']) && $_GET['sort'] == 'newest') ? 'btn-info' : 'btn-outline-info' ?>">
                    <i class="fas fa-clock"></i> Mới nhất
                </a>
            </div>
        </div>
    </div>

    <!-- PRODUCT LISTING -->
    <main class="main__one container-xl">
        <div class="sp__main">
            <div class="row mt-3 container">
                <?php
                if (!empty($save_dm)) {
                    foreach ($save_dm as $val): extract($val) ?>
                        <div class="col-xl-3 col-md-4 col-6 p-3 card">
                            <div class="card__tt">
                                <div class="card__tt-image">
                                    <img src="<?= IMAGE ?><?= $image_pro ?>" alt="<?= $title_pro ?>">
                                    <div class="sp__hover d-flex justify-content-around align-items-center container">
                                        <div class="sp__hover--button">
                                            <strong><a href="<?= GET ?>?id_chitiet=<?= $id_pro ?>">Chi tiết</a></strong>
                                        </div>
                                        <div class="icon">
                                            <ul class="d-flex">
                                                <li><a href="<?= CONTROLLERS_USER ?>?action=like&id_like=<?= $id_pro ?>"><i class="far fa-heart"></i></a></li>
                                                <li><a href=""><i class="far fa-share-square"></i></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Brand Display -->
                                <?php if (!empty($brand)): ?>
                                <div class="stdio">
                                    <span><?= $brand ?></span>
                                </div>
                                <?php endif; ?>
                                
                                <div class="ten_sp">
                                    <strong><?= $title_pro ?></strong>
                                </div>
                                
                                <!-- Rating Display -->
                                <?php if (!empty($rating_avg) && $rating_avg > 0): ?>
                                <div class="rating mb-2">
                                    <?php 
                                    $full_stars = floor($rating_avg);
                                    $half_star = ($rating_avg - $full_stars) >= 0.5 ? 1 : 0;
                                    for ($i = 0; $i < $full_stars; $i++) {
                                        echo '<i class="fas fa-star text-warning"></i>';
                                    }
                                    if ($half_star) {
                                        echo '<i class="fas fa-star-half-alt text-warning"></i>';
                                    }
                                    ?>
                                    <span class="text-muted small">(<?= $rating_count ?>)</span>
                                </div>
                                <?php endif; ?>
                                
                                <div class="ten_sp">
                                    <span class="text-dark">Số lượng: </span><?= $quantity_pro ?>
                                </div>
                                
                                <div class="gia_sp d-flex">
                                    <div class="tt_gia_tien">
                                        <i class="fas fa-tags"></i>
                                    </div>
                                    <div class="gia_goc">
                                        <del><span><?= number_format($price_pro) ?>đ</span></del>
                                    </div>
                                    <div class="gach_sp mx-2"></div>
                                    <div class="gia_duocgiam">
                                        <span><?php echo number_format($price_pro - $price_pro * ($sale_pro / 100)); ?>đ</span>
                                    </div>
                                    <div class="gach"></div>
                                    <div class="sale_sp">
                                        <span><?= $sale_pro ?>%</span>
                                    </div>
                                </div>
                                
                                <?php if ($special_pro == 1): ?>
                                <div class="new">
                                    <span>new</span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                <?php endforeach;
                } else {
                    echo "<div class='col-12 text-center'><h3>Không tìm thấy sản phẩm phù hợp</h3></div>";
                } ?>

                <!-- Pagination -->
                <ul class="pagination mt-5">
                    <li class="page-item"><a class="page-link" href="<?= CONTROLLERS_USER ?>?action=danhmuc&page=1<?= http_build_query(array_diff_key($_GET, ['action' => '', 'page' => ''])) ?>">Trang đầu</a></li>
                    <?php for ($sum = 1; $sum <= $mang['tong_page']; $sum++): ?>
                        <li class="page-item <?php if (isset($_GET['page']) && $_GET['page'] == $sum) echo "active"; if (!isset($_GET['page']) && $sum == 1) echo "active"; ?>">
                            <a class="page-link" href="<?= CONTROLLERS_USER ?>?action=danhmuc&page=<?= $sum ?>&<?= http_build_query(array_diff_key($_GET, ['action' => '', 'page' => ''])) ?>"><?= $sum ?></a>
                        </li>
                    <?php 
                        $tong = $sum;
                    endfor; ?>
                    <li class="page-item"><a class="page-link" href="<?= CONTROLLERS_USER ?>?action=danhmuc&page=<?= $tong ?>&<?= http_build_query(array_diff_key($_GET, ['action' => '', 'page' => ''])) ?>">Trang cuối</a></li>
                </ul>
            </div>
        </div>
    </main>
</div>

<style>
.active-filters {
    padding: 10px;
    background: #f8f9fa;
    border-radius: 5px;
}
.active-filters .badge {
    margin-right: 5px;
    padding: 5px 10px;
    font-size: 14px;
}
.rating i {
    font-size: 14px;
}
</style>