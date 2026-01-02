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

-- Insert default pages content (NO EMOJI VERSION)
INSERT INTO `pages_content` (`slug`, `title`, `content`, `meta_description`) VALUES
('warranty-policy', 'Chinh Sach Bao Hanh', 
'<h3>Chinh Sach Bao Hanh San Pham</h3>
<p>Chung toi cam ket cung cap san pham chat luong cao va dich vu bao hanh tot nhat cho khach hang.</p>

<h4>1. Thoi Gian Bao Hanh</h4>
<ul>
    <li>San pham thoi trang: 30 ngay ke tu ngay mua</li>
    <li>Phu kien: 15 ngay ke tu ngay mua</li>
    <li>San pham cao cap: 90 ngay ke tu ngay mua</li>
</ul>

<h4>2. Dieu Kien Bao Hanh</h4>
<ul>
    <li>San pham con nguyen tem, mac, nhan hieu</li>
    <li>Co hoa don mua hang hop le</li>
    <li>Loi do nha san xuat</li>
    <li>Chua qua su dung hoac giat tay</li>
</ul>

<h4>3. Quy Trinh Bao Hanh</h4>
<ol>
    <li>Lien he bo phan CSKH qua hotline hoac email</li>
    <li>Gui san pham ve cua hang kem hoa don</li>
    <li>Kiem tra va xac nhan loi</li>
    <li>Sua chua hoac doi san pham moi trong 7-10 ngay</li>
</ol>

<h4>4. Truong Hop Khong Bao Hanh</h4>
<ul>
    <li>San pham bi rach, ban do su dung khong dung cach</li>
    <li>Tu y sua chua, thay doi san pham</li>
    <li>Mat tem, mac, nhan hieu</li>
    <li>Het thoi han bao hanh</li>
</ul>

<p><strong>Lien he:</strong> Hotline: 1900-xxxx | Email: support@bbkshop.com</p>',
'Chinh sach bao hanh san pham tai BBK Shop - Thoi gian, dieu kien va quy trinh bao hanh'),

('return-policy', 'Chinh Sach Doi Tra', 
'<h3>Chinh Sach Doi Tra Hang</h3>
<p>Chung toi luon dat su hai long cua khach hang len hang dau voi chinh sach doi tra linh hoat.</p>

<h4>1. Thoi Gian Doi Tra</h4>
<ul>
    <li>Doi size/mau: Trong vong 7 ngay ke tu ngay nhan hang</li>
    <li>Tra hang hoan tien: Trong vong 3 ngay neu san pham loi</li>
    <li>San pham sale/khuyen mai: Chi doi size, khong hoan tien</li>
</ul>

<h4>2. Dieu Kien Doi Tra</h4>
<ul>
    <li>San pham chua qua su dung, giat tay</li>
    <li>Con nguyen tem mac, nhan hieu, bao bi</li>
    <li>Co hoa don mua hang</li>
    <li>Khong co mui la (nuoc hoa, khoi thuoc...)</li>
</ul>

<h4>3. Quy Trinh Doi Tra</h4>
<ol>
    <li>Lien he CSKH trong vong 24h sau khi nhan hang</li>
    <li>Gui anh san pham can doi/tra</li>
    <li>Dong goi san pham can than</li>
    <li>Gui ve dia chi cua hang (mien phi ship neu loi do shop)</li>
    <li>Nhan san pham moi hoac hoan tien trong 3-5 ngay</li>
</ol>

<h4>4. Chi Phi Doi Tra</h4>
<ul>
    <li>Loi do shop: Mien phi hoan toan</li>
    <li>Doi size/mau: Khach hang chiu phi ship 2 chieu</li>
    <li>Doi y: Khach hang chiu phi ship + 10% gia tri don hang</li>
</ul>

<h4>5. Truong Hop Khong Doi Tra</h4>
<ul>
    <li>San pham da qua su dung, giat tay</li>
    <li>Mat tem mac, nhan hieu</li>
    <li>Qua thoi han doi tra</li>
    <li>San pham dat lam theo yeu cau</li>
</ul>

<p><strong>Ho tro:</strong> Hotline: 1900-xxxx | Email: support@bbkshop.com</p>',
'Chinh sach doi tra hang tai BBK Shop - Linh hoat, nhanh chong, uy tin'),

('promotions', 'Khuyen Mai', 
'<h3>Chuong Trinh Khuyen Mai</h3>
<p>Cap nhat cac chuong trinh khuyen mai hap dan nhat tai BBK Shop!</p>

<div class="promotion-item">
    <h4>GIAM GIA CUOI TUAN</h4>
    <p><strong>Thoi gian:</strong> Thu 7 va Chu Nhat hang tuan</p>
    <p><strong>Uu dai:</strong> Giam 15% toan bo san pham</p>
    <p><strong>Dieu kien:</strong> Don hang tu 500.000d</p>
</div>

<div class="promotion-item">
    <h4>MUA 2 TANG 1</h4>
    <p><strong>Thoi gian:</strong> 01/12 - 31/12/2024</p>
    <p><strong>Uu dai:</strong> Mua 2 san pham bat ky, tang 1 san pham gia tri thap nhat</p>
    <p><strong>Ap dung:</strong> Tat ca san pham khong sale</p>
</div>

<div class="promotion-item">
    <h4>GIAM GIA THANH VIEN</h4>
    <p><strong>Thoi gian:</strong> Quanh nam</p>
    <p><strong>Uu dai:</strong></p>
    <ul>
        <li>Thanh vien Bac: Giam 5%</li>
        <li>Thanh vien Vang: Giam 10%</li>
        <li>Thanh vien Kim Cuong: Giam 15%</li>
    </ul>
</div>

<div class="promotion-item">
    <h4>MIEN PHI VAN CHUYEN</h4>
    <p><strong>Thoi gian:</strong> Quanh nam</p>
    <p><strong>Dieu kien:</strong> Don hang tu 300.000d</p>
    <p><strong>Khu vuc:</strong> Toan quoc</p>
</div>

<div class="promotion-item">
    <h4>UU DAI SINH NHAT</h4>
    <p><strong>Thoi gian:</strong> Thang sinh nhat</p>
    <p><strong>Uu dai:</strong> Voucher giam 20% (toi da 200.000d)</p>
    <p><strong>Dieu kien:</strong> Cap nhat ngay sinh trong tai khoan</p>
</div>

<p class="text-center mt-4"><strong>Luu y:</strong> Cac chuong trinh khong ap dung dong thoi. Moi thac mac vui long lien he hotline: 1900-xxxx</p>',
'Khuyen mai hap dan tai BBK Shop - Giam gia, qua tang, uu dai thanh vien');
