<?php
// Simple Permission Checking Functions

// Get user role
function get_user_role($user_id)
{
    global $post;
    $sql = "SELECT `role` FROM `users` WHERE `id_user` = ?";
    $result = $post->select($sql, [$user_id]);
    return isset($result[0]['role']) ? (int)$result[0]['role'] : 0;
}

// Check if user is Super Admin (role = 1)
function is_super_admin($user_id = null)
{
    if ($user_id === null && isset($_COOKIE['id_admin'])) {
        $user_id = $_COOKIE['id_admin'];
    }
    return get_user_role($user_id) == 1;
}

// Check if user is Admin or Super Admin (role = 1 or 2)
function is_admin($user_id = null)
{
    if ($user_id === null && isset($_COOKIE['id_admin'])) {
        $user_id = $_COOKIE['id_admin'];
    }
    $role = get_user_role($user_id);
    return $role == 1 || $role == 2;
}

// Check if user can edit (Admin or Super Admin)
function can_edit($user_id = null)
{
    return is_admin($user_id);
}

// Check if user can delete (only Super Admin)
function can_delete($user_id = null)
{
    return is_super_admin($user_id);
}

// Check if user can manage admins (only Super Admin)
function can_manage_admins($user_id = null)
{
    return is_super_admin($user_id);
}

// Get role name
function get_role_name($role)
{
    $roles = [
        0 => 'User',
        1 => 'Super Admin',
        2 => 'Admin',
        3 => 'Staff'
    ];
    return $roles[$role] ?? 'Unknown';
}

// Get role badge class
function get_role_badge($role)
{
    $badges = [
        0 => 'secondary',
        1 => 'danger',
        2 => 'primary',
        3 => 'info'
    ];
    return $badges[$role] ?? 'secondary';
}

// Require permission (redirect if not allowed)
function require_super_admin()
{
    if (!is_super_admin()) {
        echo '<div class="alert alert-danger text-center mt-5">
                <h3><i class="fas fa-ban"></i> Không Có Quyền Truy Cập</h3>
                <p>Bạn không có quyền truy cập chức năng này.</p>
                <a href="?action=main" class="btn btn-primary">Quay lại Dashboard</a>
              </div>';
        exit;
    }
}

function require_admin()
{
    if (!is_admin()) {
        echo '<div class="alert alert-danger text-center mt-5">
                <h3><i class="fas fa-ban"></i> Không Có Quyền Truy Cập</h3>
                <p>Bạn không có quyền truy cập chức năng này.</p>
                <a href="?action=main" class="btn btn-primary">Quay lại Dashboard</a>
              </div>';
        exit;
    }
}
