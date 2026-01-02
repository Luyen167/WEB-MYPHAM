<main>
    <div class="container mt-5">
        <h2 class="mb-4"><i class="fas fa-shopping-bag"></i> Đơn Hàng Của Tôi</h2>
        
        <!-- Filter Tabs -->
        <nav class="nav nav-pills mb-4">
            <a class="nav-link <?= !isset($_GET['status']) ? 'active' : '' ?>" href="?action=order_history">
                Tất cả
            </a>
            <a class="nav-link <?= (isset($_GET['status']) && $_GET['status'] == '0') ? 'active' : '' ?>" href="?action=order_history&status=0">
                Chờ xác nhận
            </a>
            <a class="nav-link <?= (isset($_GET['status']) && $_GET['status'] == '1') ? 'active' : '' ?>" href="?action=order_history&status=1">
                Đang giao
            </a>
            <a class="nav-link <?= (isset($_GET['status']) && $_GET['status'] == '2') ? 'active' : '' ?>" href="?action=order_history&status=2">
                Hoàn thành
            </a>
            <a class="nav-link <?= (isset($_GET['status']) && $_GET['status'] == '3') ? 'active' : '' ?>" href="?action=order_history&status=3">
                Đã hủy
            </a>
        </nav>
        
        <?php
        if (!isset($_COOKIE['id_user'])) {
            echo '<div class="alert alert-warning">Vui lòng <a href="?action=login">đăng nhập</a> để xem đơn hàng.</div>';
        } else {
            $user_id = $_COOKIE['id_user'];
            $status_filter = isset($_GET['status']) ? intval($_GET['status']) : null;
            $orders = get_customer_orders($user_id, $status_filter);
            
            if (empty($orders)):
        ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-inbox fa-3x mb-3"></i>
                <p>Bạn chưa có đơn hàng nào.</p>
                <a href="?action=danhmuc" class="btn btn-primary">Mua sắm ngay</a>
            </div>
        <?php
            else:
                foreach ($orders as $order):
                    $order_id = $order['id_order'];
                    $status = $order['action'];
                    $badge_class = get_order_status_badge($status);
                    $status_name = get_order_status_name($status);
                    
                    // Get order items
                    $items_sql = "SELECT od.*, p.title_pro, p.image_pro 
                                  FROM `order_detail` od
                                  JOIN `products` p ON od.product_id = p.id_pro
                                  WHERE od.order_id = ?";
                    $items = $post->select($items_sql, [$order_id]);
        ?>
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Đơn hàng #<?= str_pad($order_id, 6, '0', STR_PAD_LEFT) ?></strong>
                        <span class="text-muted ms-3">
                            <i class="far fa-calendar"></i> <?= date('d/m/Y H:i', strtotime($order['date_order'])) ?>
                        </span>
                    </div>
                    <span class="badge bg-<?= $badge_class ?>"><?= $status_name ?></span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <?php foreach ($items as $item): ?>
                            <div class="d-flex mb-3">
                                <img src="<?= IMAGE . $item['image_pro'] ?>" alt="<?= htmlspecialchars($item['title_pro']) ?>" 
                                     style="width: 80px; height: 80px; object-fit: cover;" class="me-3">
                                <div>
                                    <h6><?= htmlspecialchars($item['title_pro']) ?></h6>
                                    <p class="text-muted mb-0">Số lượng: <?= $item['quantity_detail'] ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="col-md-4 text-end">
                            <h5 class="text-danger mb-3"><?= number_format($order['total_order']) ?>đ</h5>
                            <div class="btn-group-vertical w-100">
                                <a href="../controllers/invoice.php?id=<?= $order_id ?>" target="_blank" class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-file-invoice"></i> Xem hóa đơn
                                </a>
                                <?php if ($status == 0): ?>
                                <a href="?action=cancel_order&id=<?= $order_id ?>" 
                                   onclick="return confirm('Bạn có chắc muốn hủy đơn hàng này?')" 
                                   class="btn btn-outline-danger btn-sm">
                                    <i class="fas fa-times"></i> Hủy đơn
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php
                endforeach;
            endif;
        }
        ?>
    </div>
</main>

<style>
.nav-pills .nav-link {
    color: #666;
    border: 1px solid #dee2e6;
    margin-right: 10px;
    border-radius: 20px;
}

.nav-pills .nav-link.active {
    background-color: #007bff;
    border-color: #007bff;
}

.card {
    border: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
}
</style>
