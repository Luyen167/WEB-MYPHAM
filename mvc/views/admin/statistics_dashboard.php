<main class="main">
    <h2 class="dash-title">Báo Cáo Thống Kê Toàn Diện</h2>
    
    <?php
    $summary = get_dashboard_summary();
    $inventory = get_inventory_value();
    
    // Calculate growth
    $current_month_start = date('Y-m-01');
    $current_month_end = date('Y-m-t');
    $previous_month_start = date('Y-m-01', strtotime('-1 month'));
    $previous_month_end = date('Y-m-t', strtotime('-1 month'));
    $growth = get_revenue_growth($current_month_start, $current_month_end, $previous_month_start, $previous_month_end);
    
    // Safe access to growth data
    $growth_percent = isset($growth['growth_percent']) ? $growth['growth_percent'] : 0;
    $growth_color = $growth_percent >= 0 ? 'success' : 'danger';
    ?>
    
    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-dollar-sign"></i> Doanh Thu Hôm Nay</h5>
                    <h3><?= number_format($summary['revenue_today'] ?? 0) ?>đ</h3>
                    <small><?= $summary['orders_today'] ?? 0 ?> đơn hàng</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-calendar-alt"></i> Doanh Thu Tháng Này</h5>
                    <h3><?= number_format($summary['revenue_month'] ?? 0) ?>đ</h3>
                    <small><?= $summary['orders_month'] ?? 0 ?> đơn hàng</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-<?= $growth_color ?> mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-chart-line"></i> Tăng Trưởng</h5>
                    <h3><?= $growth_percent > 0 ? '+' : '' ?><?= number_format($growth_percent, 1) ?>%</h3>
                    <small>So với tháng trước</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-exclamation-triangle"></i> Cảnh Báo Kho</h5>
                    <h3><?= $inventory['low_stock_count'] ?? 0 ?></h3>
                    <small>Sản phẩm sắp hết</small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Row -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-line"></i> Doanh Thu 7 Ngày Qua</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="80"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Danh Mục Bán Chạy</h5>
                </div>
                <div class="card-body">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Products Performance -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white d-flex justify-content-between">
                    <h5 class="mb-0"><i class="fas fa-fire"></i> Top 5 Sản Phẩm Bán Chạy</h5>
                    <a href="?action=export_best_selling" class="btn btn-sm btn-light">
                        <i class="fas fa-download"></i> Export
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th class="text-center">Đã bán</th>
                                    <th class="text-end">Doanh thu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $best_selling = get_best_selling_products(5);
                                foreach ($best_selling as $product):
                                ?>
                                <tr>
                                    <td>
                                        <img src="<?= IMAGE . $product['image_pro'] ?>" width="40" class="me-2">
                                        <?= htmlspecialchars($product['title_pro']) ?>
                                    </td>
                                    <td class="text-center"><strong><?= $product['total_sold'] ?></strong></td>
                                    <td class="text-end text-success"><strong><?= number_format($product['total_revenue']) ?>đ</strong></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning d-flex justify-content-between">
                    <h5 class="mb-0"><i class="fas fa-snail"></i> Top 5 Sản Phẩm Bán Chậm</h5>
                    <a href="?action=export_slow_selling" class="btn btn-sm btn-dark">
                        <i class="fas fa-download"></i> Export
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th class="text-center">Đã bán</th>
                                    <th class="text-center">Tồn kho</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $slow_selling = get_slow_selling_products(5);
                                foreach ($slow_selling as $product):
                                ?>
                                <tr>
                                    <td>
                                        <img src="<?= IMAGE . $product['image_pro'] ?>" width="40" class="me-2">
                                        <?= htmlspecialchars($product['title_pro']) ?>
                                    </td>
                                    <td class="text-center"><?= $product['total_sold'] ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-<?= $product['quantity_pro'] == 0 ? 'danger' : ($product['quantity_pro'] <= 10 ? 'warning' : 'success') ?>">
                                            <?= $product['quantity_pro'] ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Inventory Alerts -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-warehouse"></i> Cảnh Báo Tồn Kho</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="alert alert-danger">
                                <strong>Hết hàng:</strong> <?= $inventory['out_of_stock_count'] ?? 0 ?> sản phẩm
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-warning">
                                <strong>Sắp hết:</strong> <?= $inventory['low_stock_count'] ?? 0 ?> sản phẩm
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-info">
                                <strong>Giá trị kho:</strong> <?= number_format($inventory['total_value'] ?? 0) ?>đ
                            </div>
                        </div>
                    </div>
                    
                    <?php
                    $low_stock = get_low_stock_products(10);
                    if (!empty($low_stock)):
                    ?>
                    <h6>Sản phẩm cần nhập thêm:</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th class="text-center">Tồn kho</th>
                                    <th class="text-end">Giá trị</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($low_stock as $product): ?>
                                <tr>
                                    <td>
                                        <img src="<?= IMAGE . $product['image_pro'] ?>" width="30" class="me-2">
                                        <?= htmlspecialchars($product['title_pro']) ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning"><?= $product['quantity_pro'] ?></span>
                                    </td>
                                    <td class="text-end"><?= number_format($product['stock_value']) ?>đ</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Revenue Chart - Last 7 days
<?php
$revenue_data = get_revenue_by_period('day', date('Y-m-d', strtotime('-7 days')), date('Y-m-d'));
$labels = [];
$data = [];
foreach ($revenue_data as $row) {
    $labels[] = date('d/m', strtotime($row['period_date']));
    $data[] = $row['total_revenue'];
}
$labels = array_reverse($labels);
$data = array_reverse($data);
?>
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Doanh thu (đ)',
            data: <?= json_encode($data) ?>,
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value.toLocaleString() + 'đ';
                    }
                }
            }
        }
    }
});

// Category Chart
<?php
$categories = get_best_selling_categories(5);
$cat_labels = [];
$cat_data = [];
$colors = ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF'];
foreach ($categories as $cat) {
    $cat_labels[] = $cat['name_cate'];
    $cat_data[] = $cat['total_revenue'];
}
?>
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
new Chart(categoryCtx, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($cat_labels) ?>,
        datasets: [{
            data: <?= json_encode($cat_data) ?>,
            backgroundColor: <?= json_encode($colors) ?>
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>

<style>
.card {
    border: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.card-header {
    border-bottom: none;
}

.table img {
    border-radius: 4px;
}

.alert {
    margin-bottom: 0;
}
</style>
