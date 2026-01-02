<div class="container-fluid mt-4">
    <h2><i class="fas fa-users"></i> Thống Kê Khách Hàng</h2>
    
    <!-- Search & Filter -->
    <div class="card mt-4">
        <div class="card-body">
            <form method="GET" action="" class="row">
                <input type="hidden" name="action" value="customer_analytics">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Tìm theo tên, email, SĐT..." 
                           value="<?= $_GET['search'] ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-control">
                        <option value="">Tất cả trạng thái</option>
                        <option value="active" <?= ($_GET['status'] ?? '') == 'active' ? 'selected' : '' ?>>Đang hoạt động</option>
                        <option value="locked" <?= ($_GET['status'] ?? '') == 'locked' ? 'selected' : '' ?>>Đã khóa</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="sort" class="form-control">
                        <option value="total_spent_desc" <?= ($_GET['sort'] ?? '') == 'total_spent_desc' ? 'selected' : '' ?>>Chi tiêu cao → thấp</option>
                        <option value="total_spent_asc" <?= ($_GET['sort'] ?? '') == 'total_spent_asc' ? 'selected' : '' ?>>Chi tiêu thấp → cao</option>
                        <option value="orders_desc" <?= ($_GET['sort'] ?? '') == 'orders_desc' ? 'selected' : '' ?>>Lượt mua nhiều → ít</option>
                        <option value="recent" <?= ($_GET['sort'] ?? '') == 'recent' ? 'selected' : '' ?>>Mới nhất</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Tìm kiếm
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Statistics Summary -->
    <?php
    $stats = get_customer_statistics_summary();
    ?>
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Tổng Khách Hàng</h5>
                    <h2><?= number_format($stats['total_customers']) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Đang Hoạt Động</h5>
                    <h2><?= number_format($stats['active_customers']) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5>Đã Mua Hàng</h5>
                    <h2><?= number_format($stats['customers_with_orders']) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Tổng Doanh Thu</h5>
                    <h2><?= number_format($stats['total_revenue']) ?>đ</h2>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Customer Table -->
    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Danh Sách Khách Hàng</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Khách Hàng</th>
                            <th>Liên Hệ</th>
                            <th>Lượt Mua</th>
                            <th>Tổng Chi Tiêu</th>
                            <th>Trung Bình/Đơn</th>
                            <th>Lần Mua Cuối</th>
                            <th>Trạng Thái</th>
                            <th>Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $search = $_GET['search'] ?? '';
                        $status = $_GET['status'] ?? '';
                        $sort = $_GET['sort'] ?? 'total_spent_desc';
                        
                        $customers = get_customer_analytics($search, $status, $sort);
                        
                        if (!empty($customers)):
                            foreach ($customers as $customer):
                        ?>
                        <tr>
                            <td><?= $customer['id_user'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($customer['name']) ?></strong><br>
                                <small class="text-muted">Đăng ký: <?= date('d/m/Y', strtotime($customer['created_at'] ?? 'now')) ?></small>
                            </td>
                            <td>
                                <small>
                                    <i class="fas fa-envelope"></i> <?= htmlspecialchars($customer['email']) ?><br>
                                    <i class="fas fa-phone"></i> <?= htmlspecialchars($customer['phone']) ?>
                                </small>
                            </td>
                            <td>
                                <span class="badge badge-info"><?= $customer['total_orders'] ?> đơn</span>
                            </td>
                            <td>
                                <strong><?= number_format($customer['total_spent']) ?>đ</strong>
                            </td>
                            <td>
                                <?= $customer['total_orders'] > 0 ? number_format($customer['total_spent'] / $customer['total_orders']) : 0 ?>đ
                            </td>
                            <td>
                                <?php if ($customer['last_order_date']): ?>
                                    <small><?= date('d/m/Y', strtotime($customer['last_order_date'])) ?></small>
                                <?php else: ?>
                                    <small class="text-muted">Chưa mua</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($customer['look'] == 0): ?>
                                    <span class="badge badge-success">Hoạt động</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Đã khóa</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="?action=customer_detail&id=<?= $customer['id_user'] ?>" 
                                       class="btn btn-sm btn-info" title="Chi tiết">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <?php if ($customer['look'] == 0): ?>
                                        <a href="?action=lock_customer&id=<?= $customer['id_user'] ?>" 
                                           class="btn btn-sm btn-warning" 
                                           onclick="return confirm('Khóa tài khoản này?')" title="Khóa">
                                            <i class="fas fa-lock"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="?action=unlock_customer&id=<?= $customer['id_user'] ?>" 
                                           class="btn btn-sm btn-success" 
                                           onclick="return confirm('Mở khóa tài khoản này?')" title="Mở khóa">
                                            <i class="fas fa-unlock"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php 
                            endforeach;
                        else:
                        ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                <i class="fas fa-inbox fa-3x my-3"></i>
                                <p>Không tìm thấy khách hàng</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.table td {
    vertical-align: middle;
}

.btn-group .btn {
    margin: 0 2px;
}
</style>
