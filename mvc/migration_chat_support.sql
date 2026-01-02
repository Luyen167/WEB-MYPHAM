-- Migration for Live Chat Support and Business Information
-- Run this SQL file to create necessary tables

-- ==================== LIVE CHAT TABLES ====================

-- Chat conversations table
CREATE TABLE IF NOT EXISTS `chat_conversations` (
    `id_conversation` INT PRIMARY KEY AUTO_INCREMENT,
    `user_id` INT NULL,
    `session_id` VARCHAR(100),
    `user_name` VARCHAR(100) NOT NULL,
    `user_email` VARCHAR(255),
    `status` ENUM('active', 'closed') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id_user`) ON DELETE SET NULL
);

-- Chat messages table
CREATE TABLE IF NOT EXISTS `chat_messages` (
    `id_message` INT PRIMARY KEY AUTO_INCREMENT,
    `conversation_id` INT NOT NULL,
    `sender_type` ENUM('customer', 'admin') NOT NULL,
    `sender_id` INT NULL,
    `message` TEXT NOT NULL,
    `is_read` TINYINT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`conversation_id`) REFERENCES `chat_conversations`(`id_conversation`) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX idx_conversation_status ON chat_conversations(status, updated_at);
CREATE INDEX idx_message_conversation ON chat_messages(conversation_id, created_at);

-- ==================== CUSTOMER FEEDBACK TABLE ====================

CREATE TABLE IF NOT EXISTS `customer_feedback` (
    `id_feedback` INT PRIMARY KEY AUTO_INCREMENT,
    `user_id` INT NULL,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20),
    `category` ENUM('product', 'service', 'website', 'other') DEFAULT 'other',
    `subject` VARCHAR(255) NOT NULL,
    `message` TEXT NOT NULL,
    `status` ENUM('pending', 'reviewed', 'resolved') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id_user`) ON DELETE SET NULL
);

CREATE INDEX idx_feedback_status ON customer_feedback(status, created_at);

-- ==================== PAGES CONTENT TABLE ====================

CREATE TABLE IF NOT EXISTS `pages_content` (
    `id_page` INT PRIMARY KEY AUTO_INCREMENT,
    `slug` VARCHAR(100) UNIQUE NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `content` LONGTEXT NOT NULL,
    `meta_description` TEXT,
    `is_active` TINYINT DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default pages content
INSERT INTO `pages_content` (`slug`, `title`, `content`, `meta_description`) VALUES
('warranty-policy', 'Chính Sách Bảo Hành', 
'<h3>Chính Sách Bảo Hành Sản Phẩm</h3>
<p>Chúng tôi cam kết cung cấp sản phẩm chất lượng cao và dịch vụ bảo hành tốt nhất cho khách hàng.</p>

<h4>1. Thời Gian Bảo Hành</h4>
<ul>
    <li>Sản phẩm thời trang: 30 ngày kể từ ngày mua</li>
    <li>Phụ kiện: 15 ngày kể từ ngày mua</li>
    <li>Sản phẩm cao cấp: 90 ngày kể từ ngày mua</li>
</ul>

<h4>2. Điều Kiện Bảo Hành</h4>
<ul>
    <li>Sản phẩm còn nguyên tem, mác, nhãn hiệu</li>
    <li>Có hóa đơn mua hàng hợp lệ</li>
    <li>Lỗi do nhà sản xuất</li>
    <li>Chưa qua sử dụng hoặc giặt tẩy</li>
</ul>

<h4>3. Quy Trình Bảo Hành</h4>
<ol>
    <li>Liên hệ bộ phận CSKH qua hotline hoặc email</li>
    <li>Gửi sản phẩm về cửa hàng kèm hóa đơn</li>
    <li>Kiểm tra và xác nhận lỗi</li>
    <li>Sửa chữa hoặc đổi sản phẩm mới trong 7-10 ngày</li>
</ol>

<h4>4. Trường Hợp Không Bảo Hành</h4>
<ul>
    <li>Sản phẩm bị rách, bẩn do sử dụng không đúng cách</li>
    <li>Tự ý sửa chữa, thay đổi sản phẩm</li>
    <li>Mất tem, mác, nhãn hiệu</li>
    <li>Hết thời hạn bảo hành</li>
</ul>

<p><strong>Liên hệ:</strong> Hotline: 1900-xxxx | Email: support@bbkshop.com</p>',
'Chính sách bảo hành sản phẩm tại BBK Shop - Thời gian, điều kiện và quy trình bảo hành'),

('return-policy', 'Chính Sách Đổi Trả', 
'<h3>Chính Sách Đổi Trả Hàng</h3>
<p>Chúng tôi luôn đặt sự hài lòng của khách hàng lên hàng đầu với chính sách đổi trả linh hoạt.</p>

<h4>1. Thời Gian Đổi Trả</h4>
<ul>
    <li>Đổi size/màu: Trong vòng 7 ngày kể từ ngày nhận hàng</li>
    <li>Trả hàng hoàn tiền: Trong vòng 3 ngày nếu sản phẩm lỗi</li>
    <li>Sản phẩm sale/khuyến mãi: Chỉ đổi size, không hoàn tiền</li>
</ul>

<h4>2. Điều Kiện Đổi Trả</h4>
<ul>
    <li>Sản phẩm chưa qua sử dụng, giặt tẩy</li>
    <li>Còn nguyên tem mác, nhãn hiệu, bao bì</li>
    <li>Có hóa đơn mua hàng</li>
    <li>Không có mùi lạ (nước hoa, khói thuốc...)</li>
</ul>

<h4>3. Quy Trình Đổi Trả</h4>
<ol>
    <li>Liên hệ CSKH trong vòng 24h sau khi nhận hàng</li>
    <li>Gửi ảnh sản phẩm cần đổi/trả</li>
    <li>Đóng gói sản phẩm cẩn thận</li>
    <li>Gửi về địa chỉ cửa hàng (miễn phí ship nếu lỗi do shop)</li>
    <li>Nhận sản phẩm mới hoặc hoàn tiền trong 3-5 ngày</li>
</ol>

<h4>4. Chi Phí Đổi Trả</h4>
<ul>
    <li>Lỗi do shop: Miễn phí hoàn toàn</li>
    <li>Đổi size/màu: Khách hàng chịu phí ship 2 chiều</li>
    <li>Đổi ý: Khách hàng chịu phí ship + 10% giá trị đơn hàng</li>
</ul>

<h4>5. Trường Hợp Không Đổi Trả</h4>
<ul>
    <li>Sản phẩm đã qua sử dụng, giặt tẩy</li>
    <li>Mất tem mác, nhãn hiệu</li>
    <li>Quá thời hạn đổi trả</li>
    <li>Sản phẩm đặt làm theo yêu cầu</li>
</ul>

<p><strong>Hỗ trợ:</strong> Hotline: 1900-xxxx | Email: support@bbkshop.com</p>',
'Chính sách đổi trả hàng tại BBK Shop - Linh hoạt, nhanh chóng, uy tín'),

('promotions', 'Khuyến Mãi', 
'<h3>Chương Trình Khuyến Mãi</h3>
<p>Cập nhật các chương trình khuyến mãi hấp dẫn nhất tại BBK Shop!</p>

<div class="promotion-item">
    <h4>🎉 Giảm Giá Cuối Tuần</h4>
    <p><strong>Thời gian:</strong> Thứ 7 & Chủ Nhật hàng tuần</p>
    <p><strong>Ưu đãi:</strong> Giảm 15% toàn bộ sản phẩm</p>
    <p><strong>Điều kiện:</strong> Đơn hàng từ 500.000đ</p>
</div>

<div class="promotion-item">
    <h4>🎁 Mua 2 Tặng 1</h4>
    <p><strong>Thời gian:</strong> 01/12 - 31/12/2024</p>
    <p><strong>Ưu đãi:</strong> Mua 2 sản phẩm bất kỳ, tặng 1 sản phẩm giá trị thấp nhất</p>
    <p><strong>Áp dụng:</strong> Tất cả sản phẩm không sale</p>
</div>

<div class="promotion-item">
    <h4>💳 Giảm Giá Thành Viên</h4>
    <p><strong>Thời gian:</strong> Quanh năm</p>
    <p><strong>Ưu đãi:</strong></p>
    <ul>
        <li>Thành viên Bạc: Giảm 5%</li>
        <li>Thành viên Vàng: Giảm 10%</li>
        <li>Thành viên Kim Cương: Giảm 15%</li>
    </ul>
</div>

<div class="promotion-item">
    <h4>🚚 Miễn Phí Vận Chuyển</h4>
    <p><strong>Thời gian:</strong> Quanh năm</p>
    <p><strong>Điều kiện:</strong> Đơn hàng từ 300.000đ</p>
    <p><strong>Khu vực:</strong> Toàn quốc</p>
</div>

<div class="promotion-item">
    <h4>🎂 Ưu Đãi Sinh Nhật</h4>
    <p><strong>Thời gian:</strong> Tháng sinh nhật</p>
    <p><strong>Ưu đãi:</strong> Voucher giảm 20% (tối đa 200.000đ)</p>
    <p><strong>Điều kiện:</strong> Cập nhật ngày sinh trong tài khoản</p>
</div>

<p class="text-center mt-4"><strong>Lưu ý:</strong> Các chương trình không áp dụng đồng thời. Mọi thắc mắc vui lòng liên hệ hotline: 1900-xxxx</p>',
'Khuyến mãi hấp dẫn tại BBK Shop - Giảm giá, quà tặng, ưu đãi thành viên');
