-- Phase 1: Advanced Search & Filter
-- Thêm các cột cần thiết cho tìm kiếm và lọc nâng cao

-- Thêm cột brand, colors, sizes, rating vào products
ALTER TABLE `products` 
ADD COLUMN `brand` VARCHAR(100) NULL AFTER `cate_id`,
ADD COLUMN `colors` TEXT NULL COMMENT 'JSON array of colors' AFTER `brand`,
ADD COLUMN `sizes` TEXT NULL COMMENT 'JSON array of sizes' AFTER `colors`,
ADD COLUMN `rating_avg` DECIMAL(2,1) DEFAULT 0 AFTER `sizes`,
ADD COLUMN `rating_count` INT DEFAULT 0 AFTER `rating_avg`;

-- Tạo index để tăng tốc search
CREATE INDEX idx_price ON products(price_pro);
CREATE INDEX idx_brand ON products(brand);
CREATE INDEX idx_rating ON products(rating_avg);
CREATE INDEX idx_special ON products(special_pro);

-- Phase 2: Rating & Reviews
-- Thêm cột rating và images vào comments
ALTER TABLE `comments` 
ADD COLUMN `rating` TINYINT DEFAULT 0 COMMENT '1-5 stars' AFTER `content_cm`,
ADD COLUMN `images` TEXT NULL COMMENT 'JSON array of review images' AFTER `rating`,
ADD COLUMN `is_approved` TINYINT DEFAULT 1 AFTER `images`;

-- Cập nhật tất cả comment cũ thành approved
UPDATE `comments` SET `is_approved` = 1 WHERE `is_approved` IS NULL;

-- Phase 3: Coupons & Promotions
CREATE TABLE IF NOT EXISTS `coupons` (
    `id_coupon` INT PRIMARY KEY AUTO_INCREMENT,
    `code` VARCHAR(50) UNIQUE NOT NULL,
    `discount_type` ENUM('percent', 'fixed') DEFAULT 'percent',
    `discount_value` DECIMAL(10,2) NOT NULL,
    `min_order_value` DECIMAL(10,2) DEFAULT 0,
    `max_discount` DECIMAL(10,2) DEFAULT NULL,
    `usage_limit` INT DEFAULT NULL,
    `used_count` INT DEFAULT 0,
    `start_date` DATETIME NOT NULL,
    `end_date` DATETIME NOT NULL,
    `is_active` TINYINT DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `coupon_usage` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `coupon_id` INT,
    `user_id` INT,
    `order_id` INT,
    `discount_amount` DECIMAL(10,2),
    `used_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`coupon_id`) REFERENCES `coupons`(`id_coupon`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id_user`),
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id_order`)
);

-- Thêm coupon_id vào orders
ALTER TABLE `orders` ADD COLUMN `coupon_id` INT NULL AFTER `action`;
ALTER TABLE `orders` ADD COLUMN `discount_amount` DECIMAL(10,2) DEFAULT 0 AFTER `coupon_id`;

-- Phase 4: User Addresses
CREATE TABLE IF NOT EXISTS `user_addresses` (
    `id_address` INT PRIMARY KEY AUTO_INCREMENT,
    `user_id` INT NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `address_line` VARCHAR(255) NOT NULL,
    `city` VARCHAR(100),
    `district` VARCHAR(100),
    `ward` VARCHAR(100),
    `is_default` TINYINT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id_user`)
);

-- Thêm address_id vào orders
ALTER TABLE `orders` ADD COLUMN `address_id` INT NULL AFTER `name_order`;

-- Phase 5: Product Comparison
CREATE TABLE IF NOT EXISTS `product_comparisons` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `user_id` INT NULL,
    `session_id` VARCHAR(100),
    `product_ids` TEXT COMMENT 'JSON array of product IDs',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id_user`)
);

-- Phase 6: Suppliers
CREATE TABLE IF NOT EXISTS `suppliers` (
    `id_supplier` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `contact_person` VARCHAR(100),
    `email` VARCHAR(255),
    `phone` VARCHAR(20),
    `address` TEXT,
    `contract_number` VARCHAR(100) NULL,
    `contract_start` DATE NULL,
    `contract_end` DATE NULL,
    `product_categories` TEXT NULL COMMENT 'Danh mục sản phẩm cung cấp',
    `notes` TEXT NULL,
    `is_active` TINYINT DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Thêm supplier_id vào products
ALTER TABLE `products` ADD COLUMN `supplier_id` INT NULL AFTER `brand`;

-- Insert sample data
-- Sample brands
UPDATE `products` SET `brand` = 'Nike' WHERE `id_pro` IN (1,2,3);
UPDATE `products` SET `brand` = 'Adidas' WHERE `id_pro` IN (4,5,6);

-- Sample colors (JSON format)
UPDATE `products` SET `colors` = '["Đen","Trắng","Xám"]' WHERE `id_pro` IN (1,2,3);
UPDATE `products` SET `colors` = '["Đỏ","Xanh","Vàng"]' WHERE `id_pro` IN (4,5,6);

-- Sample sizes (JSON format)
UPDATE `products` SET `sizes` = '["S","M","L","XL"]' WHERE `cate_id` = 1;
UPDATE `products` SET `sizes` = '["38","39","40","41","42"]' WHERE `cate_id` = 2;

-- Sample coupon
INSERT INTO `coupons` (`code`, `discount_type`, `discount_value`, `min_order_value`, `start_date`, `end_date`) 
VALUES ('WELCOME10', 'percent', 10, 100000, NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY));
