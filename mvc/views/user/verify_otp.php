<main class="main_login mt-4 d-flex justify-content-center">
    <div class="form__login">
        <div class="form__login_button d-flex justify-content-center">
            <h3 style="color: #333;">Xác Thực Email</h3>
        </div>
        <?php if (isset($_SESSION['verify_email'])): ?>
        <p class="text-center mt-3" style="color: #666;">
            Chúng tôi đã gửi mã OTP đến email:<br>
            <strong style="color: #007bff;"><?php echo $_SESSION['verify_email']; ?></strong>
        </p>
        <p class="text-center" style="color: #999; font-size: 14px;">
            Vui lòng kiểm tra hộp thư (hoặc thư mục Spam) và nhập mã OTP bên dưới
        </p>
        <form action="" method="post" class="grid-column mt-3">
            <div class="input__form__icon card">
                <i class="fas fa-key"></i>
                <input class="nhap_input_login" type="text" name="otp_code" placeholder="Nhập mã OTP (6 số)" maxlength="6" pattern="[0-9]{6}" required autofocus>
            </div>
            <input type="submit" name="verify_otp" value="Xác Thực" class="dang_nhap_dk btn">
        </form>
        <form action="" method="post" class="mt-3">
            <p class="text-center" style="color: #666;">
                Không nhận được mã? 
                <button type="submit" name="resend_otp" class="btn btn-link" style="padding: 0; color: #007bff; text-decoration: underline;">Gửi lại OTP</button>
            </p>
        </form>
        <p class="text-center mt-2" style="color: #999; font-size: 12px;">
            <i class="fas fa-clock"></i> Mã OTP có hiệu lực trong 5 phút
        </p>
        <?php else: ?>
        <p class="text-center mt-3" style="color: #dc3545;">
            Phiên xác thực đã hết hạn. Vui lòng <a href="<?php echo CONTROLLERS_USER; ?>?action=dangky">đăng ký lại</a>.
        </p>
        <?php endif; ?>
    </div>
</main>
