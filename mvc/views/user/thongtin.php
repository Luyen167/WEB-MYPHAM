<main class="main_login mt-5 d-flex justify-content-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <!-- Header Section -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-user-circle me-2"></i>Quản lý tài khoản</h4>
                    </div>
                    <div class="card-body p-0">
                        <div class="nav nav-tabs border-0" role="tablist">
                            <a class="nav-link active flex-fill text-center py-3" href="../controllers/user.php?action=thongtin">
                                <i class="fas fa-user me-2"></i>Thông tin tài khoản
                            </a>
                            <a class="nav-link flex-fill text-center py-3" href="../controllers/user.php?action=address">
                                <i class="fas fa-map-marker-alt me-2"></i>Sổ địa chỉ
                            </a>
                            <a class="nav-link flex-fill text-center py-3" href="../controllers/user.php?action=doimk">
                                <i class="fas fa-lock me-2"></i>Đổi mật khẩu
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Form Section -->
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <form action="" method="post" enctype="multipart/form-data">
                            <?php
                            if (isset($id)) {
                                foreach ($post->get_val_id('users', 'id_user', $id) as $val) : extract($val); ?>
                                    
                                    <!-- Avatar Preview -->
                                    <div class="text-center mb-4">
                                        <div id="preview" class="mb-3">
                                            <img class="rounded-circle border border-3 border-primary shadow-sm" 
                                                 src="<?= IMAGE ?><?= $avatar ?>" 
                                                 alt="Avatar" 
                                                 style="width: 150px; height: 150px; object-fit: cover;">
                                        </div>
                                        <div class="mb-3">
                                            <label for="upload_file" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-camera me-2"></i>Thay đổi ảnh đại diện
                                            </label>
                                            <input type="file" name="avatar" id="upload_file" class="d-none" onchange="getImagePreview(event)">
                                        </div>
                                    </div>

                                    <hr class="my-4">

                                    <!-- User Information Fields -->
                                    <div class="mb-3">
                                        <label for="name" class="form-label fw-bold">
                                            <i class="far fa-user text-primary me-2"></i>Họ và tên
                                        </label>
                                        <input type="text" 
                                               class="form-control form-control-lg" 
                                               id="name" 
                                               name="name" 
                                               placeholder="Nhập họ và tên của bạn" 
                                               value="<?= $name ?>" 
                                               required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="phone" class="form-label fw-bold">
                                            <i class="fas fa-phone text-primary me-2"></i>Số điện thoại
                                        </label>
                                        <input type="tel" 
                                               class="form-control form-control-lg" 
                                               id="phone" 
                                               name="phone" 
                                               placeholder="Nhập số điện thoại" 
                                               value="<?= $phone ?>" 
                                               required>
                                    </div>

                                    <div class="mb-4">
                                        <label for="adress" class="form-label fw-bold">
                                            <i class="far fa-address-card text-primary me-2"></i>Địa chỉ
                                        </label>
                                        <input type="text" 
                                               class="form-control form-control-lg" 
                                               id="adress" 
                                               name="adress" 
                                               placeholder="Nhập địa chỉ của bạn" 
                                               value="<?= $adress ?>">
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="d-grid gap-2">
                                        <button type="submit" name="doi_tt" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save me-2"></i>Cập nhật thông tin
                                        </button>
                                    </div>

                            <?php endforeach;
                            } else {
                                header("location:".CONTROLLERS_USER);
                            } ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
    .main_login {
        min-height: 80vh;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        padding: 2rem 0;
    }
    
    .card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
    }
    
    .card-header {
        border: none;
        padding: 1.5rem;
    }
    
    .nav-link {
        border: none;
        color: #6c757d;
        font-weight: 500;
        transition: all 0.3s ease;
        border-bottom: 3px solid transparent;
    }
    
    .nav-link:hover {
        color: #0d6efd;
        background-color: #f8f9fa;
    }
    
    .nav-link.active {
        color: #0d6efd;
        background-color: #fff;
        border-bottom: 3px solid #0d6efd;
    }
    
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        transition: transform 0.2s ease;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    
    .btn-outline-primary:hover {
        transform: translateY(-2px);
    }
    
    #preview img {
        transition: transform 0.3s ease;
    }
    
    #preview img:hover {
        transform: scale(1.05);
    }
</style>

<script>
function getImagePreview(event) {
    const image = document.getElementById('preview').querySelector('img');
    const file = event.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            image.src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
}
</script>