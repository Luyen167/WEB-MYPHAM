<main class="container mt-4">
    <div class="tieude-main p-3">
        <a href="">
            <span class="text-white"><i class="fas fa-comment-dots"></i> Gửi Phản Hồi</span>
        </a>
    </div>
    
    <section class="p-4 bg-white" style="box-shadow: 0px 0px 10px rgba(134, 133, 133, 0.37); border-radius: 0px 0px 40px 40px;">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <p class="text-center mb-4">
                    Chúng tôi rất mong nhận được ý kiến đóng góp của bạn để cải thiện dịch vụ tốt hơn!
                </p>
                
                <form action="<?= CONTROLLERS_USER ?>?action=submit_feedback" method="POST" id="feedback-form">
                    <div class="mb-3">
                        <label for="name" class="form-label">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="name" 
                               name="name" 
                               value="<?= isset($name) ? $name : '' ?>"
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" 
                               class="form-control" 
                               id="email" 
                               name="email" 
                               value="<?= isset($email) ? $email : '' ?>"
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label">Số điện thoại</label>
                        <input type="tel" 
                               class="form-control" 
                               id="phone" 
                               name="phone" 
                               value="<?= isset($phone) ? $phone : '' ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="category" class="form-label">Danh mục <span class="text-danger">*</span></label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="">-- Chọn danh mục --</option>
                            <option value="product">Sản phẩm</option>
                            <option value="service">Dịch vụ</option>
                            <option value="website">Website</option>
                            <option value="other">Khác</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="subject" class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="subject" 
                               name="subject" 
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="message" class="form-label">Nội dung <span class="text-danger">*</span></label>
                        <textarea class="form-control" 
                                  id="message" 
                                  name="message" 
                                  rows="6" 
                                  required></textarea>
                    </div>
                    
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="fas fa-paper-plane"></i> Gửi phản hồi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<style>
.form-label {
    font-weight: 500;
}

.form-control:focus,
.form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

#feedback-form .btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

#feedback-form .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}
</style>
