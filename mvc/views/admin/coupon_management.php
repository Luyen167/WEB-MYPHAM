<div class="container-fluid mt-4">
    <h2><i class="fas fa-tags"></i> Quản Lý Mã Giảm Giá</h2>
    
    <div class="row mt-4">
        <div class="col-md-12">
            <!-- Add Coupon Button -->
            <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#addCouponModal">
                <i class="fas fa-plus"></i> Thêm Mã Giảm Giá
            </button>
            
            <!-- Coupons Table -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Danh Sách Mã Giảm Giá</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Mã</th>
                                    <th>Loại</th>
                                    <th>Giảm Giá</th>
                                    <th>Điều Kiện</th>
                                    <th>Số Lượng</th>
                                    <th>Đã Dùng</th>
                                    <th>Thời Hạn</th>
                                    <th>Trạng Thái</th>
                                    <th>Thao Tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $coupons = get_all_coupons();
                                if (!empty($coupons)):
                                    foreach ($coupons as $coupon):
                                        $is_expired = strtotime($coupon['end_date']) < time();
                                        $is_used_up = $coupon['used_count'] >= $coupon['usage_limit'];
                                        $is_active = !$is_expired && !$is_used_up && $coupon['is_active'];
                                ?>
                                <tr class="<?= $is_active ? '' : 'table-secondary' ?>">
                                    <td><strong><?= htmlspecialchars($coupon['code']) ?></strong></td>
                                    <td>
                                        <?php
                                        $type_labels = [
                                            'percent' => '<span class="badge badge-success">% Phần trăm</span>',
                                            'fixed' => '<span class="badge badge-info">Số tiền cố định</span>'
                                        ];
                                        echo $type_labels[$coupon['discount_type']] ?? '<span class="badge badge-secondary">Khác</span>';
                                        ?>
                                    </td>
                                    <td>
                                        <?php if ($coupon['discount_type'] == 'percent'): ?>
                                            <?= $coupon['discount_value'] ?>%
                                        <?php else: ?>
                                            <?= number_format($coupon['discount_value']) ?>đ
                                        <?php endif; ?>
                                        <?php if ($coupon['max_discount'] > 0): ?>
                                            <br><small class="text-muted">(Tối đa: <?= number_format($coupon['max_discount']) ?>đ)</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small>
                                            <?php if ($coupon['min_order_value'] > 0): ?>
                                                Đơn tối thiểu: <?= number_format($coupon['min_order_value']) ?>đ<br>
                                            <?php endif; ?>
                                        </small>
                                    </td>
                                    <td><?= $coupon['usage_limit'] ?></td>
                                    <td><?= $coupon['used_count'] ?></td>
                                    <td>
                                        <small>
                                            <?= date('d/m/Y', strtotime($coupon['start_date'])) ?><br>
                                            đến<br>
                                            <?= date('d/m/Y', strtotime($coupon['end_date'])) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <?php if ($is_active): ?>
                                            <span class="badge badge-success">Hoạt động</span>
                                        <?php elseif ($is_expired): ?>
                                            <span class="badge badge-danger">Hết hạn</span>
                                        <?php elseif ($is_used_up): ?>
                                            <span class="badge badge-warning">Hết lượt</span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary">Tạm dừng</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info" onclick="editCoupon(<?= htmlspecialchars(json_encode($coupon)) ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="?action=delete_coupon&id=<?= $coupon['id_coupon'] ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Bạn có chắc muốn xóa mã này?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php 
                                    endforeach;
                                else:
                                ?>
                                <tr>
                                    <td colspan="9" class="text-center text-muted">
                                        <i class="fas fa-inbox fa-3x my-3"></i>
                                        <p>Chưa có mã giảm giá nào</p>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Coupon Modal -->
<div class="modal fade" id="addCouponModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="?action=create_coupon">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Thêm Mã Giảm Giá</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Mã Giảm Giá <span class="text-danger">*</span></label>
                                <input type="text" name="code" class="form-control" required 
                                       placeholder="VD: SUMMER2024" style="text-transform: uppercase;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Loại Giảm Giá <span class="text-danger">*</span></label>
                                <select name="discount_type" class="form-control" id="discount_type" required>
                                    <option value="percent">Phần trăm (%)</option>
                                    <option value="fixed">Số tiền cố định (đ)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group" id="discount_value_group">
                                <label>Giá Trị Giảm <span class="text-danger">*</span></label>
                                <input type="number" name="discount_value" class="form-control" 
                                       min="0" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Giảm Tối Đa (đ)</label>
                                <input type="number" name="max_discount" class="form-control" 
                                       min="0" placeholder="0 = không giới hạn">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Giá Trị Đơn Hàng Tối Thiểu (đ)</label>
                                <input type="number" name="min_order_value" class="form-control" 
                                       min="0" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Số Lượng Mã <span class="text-danger">*</span></label>
                                <input type="number" name="usage_limit" class="form-control" 
                                       min="1" value="100" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ngày Bắt Đầu <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="start_date" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ngày Kết Thúc <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="end_date" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Mô Tả</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Tạo Mã</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Coupon Modal -->
<div class="modal fade" id="editCouponModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="?action=update_coupon" id="editCouponForm">
                <input type="hidden" name="id_coupon" id="edit_id_coupon">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Sửa Mã Giảm Giá</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <!-- Same fields as add modal -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Mã Giảm Giá</label>
                                <input type="text" name="code" id="edit_code" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Trạng Thái</label>
                                <select name="is_active" id="edit_is_active" class="form-control">
                                    <option value="1">Hoạt động</option>
                                    <option value="0">Tạm dừng</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Số Lượng Mã</label>
                                <input type="number" name="usage_limit" id="edit_usage_limit" class="form-control" min="1">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ngày Kết Thúc</label>
                                <input type="datetime-local" name="end_date" id="edit_end_date" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-info">Cập Nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Edit coupon function
function editCoupon(coupon) {
    document.getElementById('edit_id_coupon').value = coupon.id_coupon;
    document.getElementById('edit_code').value = coupon.code;
    document.getElementById('edit_is_active').value = coupon.is_active;
    document.getElementById('edit_usage_limit').value = coupon.usage_limit;
    document.getElementById('edit_end_date').value = coupon.end_date.replace(' ', 'T').substring(0, 16);
    
    $('#editCouponModal').modal('show');
}
</script>

<style>
.table td {
    vertical-align: middle;
}
</style>
