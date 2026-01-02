<div class="container-fluid mt-4">
    <h2><i class="fas fa-truck"></i> Quản Lý Nhà Cung Cấp</h2>
    
    <!-- Add Supplier Button -->
    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#addSupplierModal">
        <i class="fas fa-plus"></i> Thêm Nhà Cung Cấp
    </button>
    
    <!-- Suppliers Table -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Danh Sách Nhà Cung Cấp</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên Nhà Cung Cấp</th>
                            <th>Liên Hệ</th>
                            <th>Địa Chỉ</th>
                            <th>Hợp Đồng</th>
                            <th>Danh Mục Cung Cấp</th>
                            <th>Trạng Thái</th>
                            <th>Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $suppliers = get_all_suppliers();
                        if (!empty($suppliers)):
                            foreach ($suppliers as $supplier):
                        ?>
                        <tr>
                            <td><?= $supplier['id_supplier'] ?></td>
                            <td><strong><?= htmlspecialchars($supplier['name']) ?></strong></td>
                            <td>
                                <small>
                                    <i class="fas fa-user"></i> <?= htmlspecialchars($supplier['contact_person']) ?><br>
                                    <i class="fas fa-phone"></i> <?= htmlspecialchars($supplier['phone']) ?><br>
                                    <i class="fas fa-envelope"></i> <?= htmlspecialchars($supplier['email']) ?>
                                </small>
                            </td>
                            <td><small><?= htmlspecialchars($supplier['address']) ?></small></td>
                            <td>
                                <small>
                                    <?php if ($supplier['contract_number']): ?>
                                        <strong>Số HĐ:</strong> <?= htmlspecialchars($supplier['contract_number']) ?><br>
                                        <strong>Từ:</strong> <?= date('d/m/Y', strtotime($supplier['contract_start'])) ?><br>
                                        <strong>Đến:</strong> <?= date('d/m/Y', strtotime($supplier['contract_end'])) ?>
                                    <?php else: ?>
                                        <span class="text-muted">Chưa có hợp đồng</span>
                                    <?php endif; ?>
                                </small>
                            </td>
                            <td>
                                <small><?= htmlspecialchars($supplier['product_categories'] ?? 'Chưa xác định') ?></small>
                            </td>
                            <td>
                                <?php if ($supplier['is_active']): ?>
                                    <span class="badge badge-success">Hoạt động</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Ngừng hợp tác</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-info" onclick="editSupplier(<?= htmlspecialchars(json_encode($supplier)) ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="?action=delete_supplier&id=<?= $supplier['id_supplier'] ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Xóa nhà cung cấp này?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php 
                            endforeach;
                        else:
                        ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                <i class="fas fa-inbox fa-3x my-3"></i>
                                <p>Chưa có nhà cung cấp nào</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Supplier Modal -->
<div class="modal fade" id="addSupplierModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="?action=create_supplier">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Thêm Nhà Cung Cấp</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <h6 class="border-bottom pb-2">Thông Tin Cơ Bản</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tên Nhà Cung Cấp <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Người Liên Hệ <span class="text-danger">*</span></label>
                                <input type="text" name="contact_person" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Số Điện Thoại <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Địa Chỉ <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control" rows="2" required></textarea>
                    </div>
                    
                    <h6 class="border-bottom pb-2 mt-4">Thông Tin Hợp Đồng</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Số Hợp Đồng</label>
                                <input type="text" name="contract_number" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Ngày Bắt Đầu</label>
                                <input type="date" name="contract_start" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Ngày Kết Thúc</label>
                                <input type="date" name="contract_end" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Danh Mục Hàng Hóa Cung Cấp</label>
                        <input type="text" name="product_categories" class="form-control" 
                               placeholder="VD: Quần áo, Giày dép, Phụ kiện">
                        <small class="text-muted">Nhập các danh mục cách nhau bởi dấu phẩy</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Ghi Chú</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Thêm Nhà Cung Cấp</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Supplier Modal -->
<div class="modal fade" id="editSupplierModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="?action=update_supplier" id="editSupplierForm">
                <input type="hidden" name="id_supplier" id="edit_id_supplier">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Sửa Nhà Cung Cấp</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <h6 class="border-bottom pb-2">Thông Tin Cơ Bản</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tên Nhà Cung Cấp</label>
                                <input type="text" name="name" id="edit_name" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Người Liên Hệ</label>
                                <input type="text" name="contact_person" id="edit_contact_person" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Số Điện Thoại</label>
                                <input type="tel" name="phone" id="edit_phone" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" id="edit_email" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Địa Chỉ</label>
                        <textarea name="address" id="edit_address" class="form-control" rows="2" required></textarea>
                    </div>
                    
                    <h6 class="border-bottom pb-2 mt-4">Thông Tin Hợp Đồng</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Số Hợp Đồng</label>
                                <input type="text" name="contract_number" id="edit_contract_number" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Ngày Bắt Đầu</label>
                                <input type="date" name="contract_start" id="edit_contract_start" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Ngày Kết Thúc</label>
                                <input type="date" name="contract_end" id="edit_contract_end" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Danh Mục Hàng Hóa Cung Cấp</label>
                        <input type="text" name="product_categories" id="edit_product_categories" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label>Trạng Thái</label>
                        <select name="is_active" id="edit_is_active" class="form-control">
                            <option value="1">Hoạt động</option>
                            <option value="0">Ngừng hợp tác</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Ghi Chú</label>
                        <textarea name="notes" id="edit_notes" class="form-control" rows="2"></textarea>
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
function editSupplier(supplier) {
    document.getElementById('edit_id_supplier').value = supplier.id_supplier;
    document.getElementById('edit_name').value = supplier.name;
    document.getElementById('edit_contact_person').value = supplier.contact_person;
    document.getElementById('edit_phone').value = supplier.phone;
    document.getElementById('edit_email').value = supplier.email;
    document.getElementById('edit_address').value = supplier.address;
    document.getElementById('edit_contract_number').value = supplier.contract_number || '';
    document.getElementById('edit_contract_start').value = supplier.contract_start || '';
    document.getElementById('edit_contract_end').value = supplier.contract_end || '';
    document.getElementById('edit_product_categories').value = supplier.product_categories || '';
    document.getElementById('edit_is_active').value = supplier.is_active;
    document.getElementById('edit_notes').value = supplier.notes || '';
    
    $('#editSupplierModal').modal('show');
}
</script>

<style>
.table td {
    vertical-align: middle;
}
</style>
