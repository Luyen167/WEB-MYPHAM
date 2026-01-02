<main class="main__one mt-3 container-xl">
    <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= CONTROLLERS_USER ?>?action=<?=$action = isset($id)?'lichsu':'lichsu_sdt'?>">Lịch sử</a></li>
        <li class="breadcrumb-item active">Chi tiết đơn hàng #<?= $_GET['id'] ?></li>
    </ul>

    <?php
    $order_info = [];
    if (isset($_GET['id'])) {
        $order_data = $post->get_val_id('orders', 'id_order', $_GET['id']);
        if (!empty($order_data)) {
            $order_info = $order_data[0];
        }
    }
    ?>

    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="dash-title">Chi tiết đơn hàng</h2>
        </div>
    </div>

    <?php if (!empty($order_info)): ?>
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Thông tin đơn hàng</h5>
                </div>
                <div class="card-body">
                    <p><strong>Mã đơn hàng:</strong> #<?= $order_info['id_order'] ?></p>
                    <p><strong>Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($order_info['date_order'])) ?></p>
                    <p><strong>Trạng thái:</strong> 
                        <?php
                        if ($order_info['action'] < 1) echo "<span class='badge bg-warning text-dark'>Chờ xử lý</span>";
                        elseif ($order_info['action'] == 1) echo "<span class='badge bg-primary'>Đang giao hàng</span>";
                        elseif ($order_info['action'] == 2) echo "<span class='badge bg-success'>Đã nhận hàng</span>";
                        elseif ($order_info['action'] == 3) echo "<span class='badge bg-danger'>Đã hủy</span>";
                        ?>
                    </p>
                    <p><strong>Phương thức thanh toán:</strong> 
                        <?php 
                        if (isset($order_info['payment_method'])) {
                            if ($order_info['payment_method'] == 'COD') echo "Thanh toán khi nhận hàng (COD)";
                            elseif ($order_info['payment_method'] == 'VNPAY') echo "Thanh toán qua VNPAY";
                            elseif ($order_info['payment_method'] == 'STORE') echo "Thanh toán tại cửa hàng";
                            else echo $order_info['payment_method'];
                        } else {
                            echo "COD";
                        }
                        ?>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-truck"></i> Thông tin giao hàng</h5>
                </div>
                <div class="card-body">
                    <p><strong>Người nhận:</strong> <?= htmlspecialchars($order_info['name_order']) ?></p>
                    <p><strong>Số điện thoại:</strong> <?= htmlspecialchars($order_info['phone_order']) ?></p>
                    <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($order_info['adress_order']) ?></p>
                    <p><strong>Ghi chú:</strong> <?= htmlspecialchars($order_info['content_order']) ?></p>
                    <p><strong>Hình thức vận chuyển:</strong> 
                        <?php 
                        if (isset($order_info['shipping_method'])) {
                            echo ($order_info['shipping_method'] == 'express') ? 'Giao hàng nhanh' : 'Giao hàng tiêu chuẩn';
                        } else {
                            echo "Tiêu chuẩn";
                        }
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">Danh sách sản phẩm</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Hình ảnh</th>
                        <th class="text-center">Số lượng</th>
                        <th class="text-end">Đơn giá</th>
                        <th class="text-end">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $subtotal = 0;
                    if (!empty($post->thongke_order_detail($_GET['id']))) {
                        foreach ($post->thongke_order_detail($_GET['id']) as $val) : extract($val); 
                            $item_total = $price_pro * $quantity_detail; // Assuming price_pro is the selling price
                            // If order detail has price stored, prefer using that, but schema seems to rely on product price
                            $subtotal += $item_total;
                        ?>
                            <tr>
                                <td>
                                    <strong><?= $title_pro ?></strong>
                                    <?php if(isset($size)): ?><br><small>Size: <?= $size ?></small><?php endif; ?>
                                    <?php if(isset($color)): ?><br><small>Màu: <?= $color ?></small><?php endif; ?>
                                </td>
                                <td><img src="<?= IMAGE ?><?= $image_pro ?>" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;" alt=""></td>
                                <td class="text-center"><?= $quantity_detail ?></td> <!-- Use quantity_detail from order_detail table -->
                                <td class="text-end"><?= number_format($price_pro) ?>đ</td>
                                <td class="text-end"><?= number_format($item_total) ?>đ</td>
                            </tr>
                    <?php endforeach;
                    } ?>
                </tbody>
                <tfoot class="border-top">
                    <tr>
                        <td colspan="4" class="text-end"><strong>Tạm tính:</strong></td>
                        <td class="text-end"><?= number_format($subtotal) ?>đ</td>
                    </tr>
                    <?php if (isset($order_info['shipping_fee'])): ?>
                    <tr>
                        <td colspan="4" class="text-end"><strong>Phí vận chuyển:</strong></td>
                        <td class="text-end"><?= number_format($order_info['shipping_fee']) ?>đ</td>
                    </tr>
                    <?php endif; ?>
                    <tr class="table-active">
                        <td colspan="4" class="text-end"><h5 class="mb-0">Tổng cộng:</h5></td>
                        <td class="text-end"><h5 class="mb-0 text-danger"><?= isset($order_info['total_order']) ? number_format($order_info['total_order']) : number_format($subtotal) ?>đ</h5></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    
    <div class="text-end mb-5">
        <a href="<?= CONTROLLERS_USER ?>?action=<?=$action = isset($id)?'lichsu':'lichsu_sdt'?>" class="btn btn-secondary">Quay lại danh sách</a>
    </div>
</main>