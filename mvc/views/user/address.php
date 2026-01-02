<main class="main__one mt-5 container-xl">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-light p-2 mr-2">
                             <?php 
                             $avatar_img = isset($_SESSION['avatar']) ? IMAGE . $_SESSION['avatar'] : IMAGE . 'default-avatar.png';
                             ?>
                            <img src="<?= $avatar_img ?>" alt="Avatar" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                        </div>
                        <div>
                            <h6 class="mb-0 text-dark"><?= isset($_SESSION['name']) ? $_SESSION['name'] : 'Khách hàng' ?></h6>
                            <small class="text-muted">Thành viên</small>
                        </div>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="<?= CONTROLLERS_USER ?>?action=thongtin" class="list-group-item list-group-item-action border-0"><i class="far fa-user mr-2"></i> Thông tin tài khoản</a>
                        <a href="<?= CONTROLLERS_USER ?>?action=address" class="list-group-item list-group-item-action active border-0"><i class="fas fa-map-marker-alt mr-2"></i> Sổ địa chỉ</a>
                        <a href="<?= CONTROLLERS_USER ?>?action=lichsu" class="list-group-item list-group-item-action border-0"><i class="fas fa-history mr-2"></i> Lịch sử mua hàng</a>
                        <a href="<?= CONTROLLERS_USER ?>?action=doimk" class="list-group-item list-group-item-action border-0"><i class="fas fa-key mr-2"></i> Đổi mật khẩu</a>
                        <a href="<?= CONTROLLERS_USER ?>?action=dangxuat" class="list-group-item list-group-item-action border-0 text-danger"><i class="fas fa-sign-out-alt mr-2"></i> Đăng xuất</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 text-primary"><i class="fas fa-map-marker-alt color-primary"></i> Địa chỉ của tôi</h5>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                        <i class="fas fa-plus"></i> Thêm địa chỉ mới
                    </button>
                </div>
                <div class="card-body">
                    <?php
                    if (isset($id)) {
                        $addresses = [];
                        if(function_exists('get_user_addresses')) {
                            $addresses = get_user_addresses($id);
                        }
                        
                        if (!empty($addresses)) {
                            foreach ($addresses as $addr) : ?>
                                <div class="address-item border-bottom py-3">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <div class="mb-1">
                                                <strong><?= $addr['full_name'] ?></strong>
                                                <span class="text-muted mx-1">|</span>
                                                <span class="text-secondary"><?= $addr['phone'] ?></span>
                                                <?php if ($addr['is_default']) : ?>
                                                    <span class="badge bg-danger ms-2">Mặc định</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="text-muted mb-1">
                                                <?= $addr['address_line'] ?>
                                            </div>
                                            <div class="text-muted small">
                                                <?= $addr['ward'] ?>, <?= $addr['district'] ?>, <?= $addr['city'] ?>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column align-items-end">
                                            <div class="mb-2">
                                                <button class="btn btn-sm btn-outline-primary btn-edit-address" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editAddressModal"
                                                    data-id="<?= $addr['id_address'] ?>"
                                                    data-name="<?= $addr['full_name'] ?>"
                                                    data-phone="<?= $addr['phone'] ?>"
                                                    data-address="<?= $addr['address_line'] ?>"
                                                    data-city="<?= $addr['city'] ?>"
                                                    data-district="<?= $addr['district'] ?>"
                                                    data-ward="<?= $addr['ward'] ?>"
                                                    data-default="<?= $addr['is_default'] ?>">
                                                    Sửa
                                                </button>
                                                <?php if (!$addr['is_default']) : ?>
                                                    <a href="<?= CONTROLLERS_USER ?>?action=delete_address&id=<?= $addr['id_address'] ?>" 
                                                       class="btn btn-sm btn-outline-danger"
                                                       onclick="return confirm('Bạn có chắc chắn muốn xóa địa chỉ này?')">Xóa</a>
                                                <?php endif; ?>
                                            </div>
                                            <?php if (!$addr['is_default']) : ?>
                                                <a href="<?= CONTROLLERS_USER ?>?action=set_default_address&id=<?= $addr['id_address'] ?>" class="btn btn-sm btn-light border">Thiết lập mặc định</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach;
                        } else {
                            echo '<div class="text-center py-5 text-muted">
                                    <i class="fas fa-map-marked-alt fa-3x mb-3"></i>
                                    <p>Bạn chưa có địa chỉ nào. Hãy thêm địa chỉ mới để nhận hàng dễ dàng hơn.</p>
                                  </div>';
                        }
                    } else {
                        echo '<div class="alert alert-warning">Vui lòng đăng nhập để quản lý địa chỉ.</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Add Address Modal -->
<div class="modal fade" id="addAddressModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Thêm địa chỉ mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= CONTROLLERS_USER ?>?action=add_address" method="post">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Họ và tên</label>
                            <input type="text" class="form-control" name="full_name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Số điện thoại</label>
                            <input type="tel" class="form-control" name="phone" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Tỉnh/Thành phố</label>
                            <input type="text" class="form-control" name="city" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Quận/Huyện</label>
                            <input type="text" class="form-control" name="district" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phường/Xã</label>
                            <input type="text" class="form-control" name="ward" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Địa chỉ cụ thể</label>
                            <textarea class="form-control" name="address" rows="2" placeholder="Số nhà, tên đường..." required></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_default" id="addDefault">
                                <label class="form-check-label" for="addDefault">
                                    Đặt làm địa chỉ mặc định
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" name="add_address_submit" class="btn btn-primary">Hoàn thành</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Address Modal -->
<div class="modal fade" id="editAddressModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cập nhật địa chỉ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= CONTROLLERS_USER ?>?action=update_address" method="post">
                <input type="hidden" name="address_id" id="edit_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Họ và tên</label>
                            <input type="text" class="form-control" name="full_name" id="edit_name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Số điện thoại</label>
                            <input type="tel" class="form-control" name="phone" id="edit_phone" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Tỉnh/Thành phố</label>
                            <input type="text" class="form-control" name="city" id="edit_city" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Quận/Huyện</label>
                            <input type="text" class="form-control" name="district" id="edit_district" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phường/Xã</label>
                            <input type="text" class="form-control" name="ward" id="edit_ward" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Địa chỉ cụ thể</label>
                            <textarea class="form-control" name="address" id="edit_address" rows="2" required></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_default" id="edit_default">
                                <label class="form-check-label" for="edit_default">
                                    Đặt làm địa chỉ mặc định
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" name="update_address_submit" class="btn btn-primary">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Handle edit modal data injection
    var editModal = document.getElementById('editAddressModal');
    editModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        
        document.getElementById('edit_id').value = button.getAttribute('data-id');
        document.getElementById('edit_name').value = button.getAttribute('data-name');
        document.getElementById('edit_phone').value = button.getAttribute('data-phone');
        document.getElementById('edit_address').value = button.getAttribute('data-address');
        document.getElementById('edit_city').value = button.getAttribute('data-city');
        document.getElementById('edit_district').value = button.getAttribute('data-district');
        document.getElementById('edit_ward').value = button.getAttribute('data-ward');
        
        var isDefault = button.getAttribute('data-default');
        document.getElementById('edit_default').checked = (isDefault == 1);
    });
</script>
