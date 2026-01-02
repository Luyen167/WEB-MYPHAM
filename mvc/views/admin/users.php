<main>

    <h2 class="dash-title">Quản Lý Tài Khoản Admin</h2>
    
    <?php if (!can_manage_admins()): ?>
        <div class="alert alert-danger">
            <i class="fas fa-ban"></i> Chỉ Super Admin mới có quyền quản lý tài khoản admin.
        </div>
    <?php else: ?>

    <div class="table-responsive">
        <table class="table table-xuly ">
            <thead>
                <tr>
                    <th>
                        <input type="checkbox" name="" id="checkall" hidden>
                        <button class="btn btn-danger">
                            <label for="checkall" class="select">chọn tất</label>
                            <label for="checkall" class="unselect" style="display: none;">bỏ chọn</label>
                        </button>
                    </th>
                    <th>Tên</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Địa chỉ</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <pre>
                <?php
                // Only show admin accounts (role >= 1)
                $admin_users = [];
                if (!empty($post->get_val('users'))) {
                    foreach ($post->get_val('users') as $val) {
                        if ($val['role'] >= 1) {
                            $admin_users[] = $val;
                        }
                    }
                }
                
                if (!empty($admin_users)) {
                    foreach ($admin_users as $val) : extract($val); ?>
                        <tr>
                            <form action="" method="post">
                                <td><input type="checkbox" name="checkbox[]" id="check" value="<?= $id_user ?>"></td>
                                <td><?= htmlspecialchars($name) ?></td>
                                <td><?= $email ?></td>
                                <td><?= $phone ?></td>
                                <td><?= htmlspecialchars($adress) ?></td>
                                <td>
                                    <span class="badge bg-<?= get_role_badge($role) ?>">
                                        <?= get_role_name($role) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($look < 1): ?>
                                        <span class="badge bg-success">Hoạt động</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Bị khóa</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= CONTROLLERS_ADMIN ?>?action=sua_user&id_user=<?= $id_user ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Sửa
                                    </a>
                                </td>
                        </tr>
                <?php endforeach;
                } else { ?>
                    <tr>
                        <td colspan="8" class="text-center">Chưa có tài khoản admin nào</td>
                    </tr>
                <?php } ?>
            </tbody>

        </table>
        <?php if (can_delete()): ?>
        <tr>
            <td><input onclick="return confirm('Bạn muốn xóa tài khoản đã chọn?');" class="btn btn-danger" type="submit" name="delete_user" value="Xóa đã chọn" id="checkall"></td>
        </tr>
        <?php endif; ?>
        </form>
    </div>
    
    <?php endif; ?>
</main>