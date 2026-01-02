-- Thêm các cột cần thiết cho OTP verification vào bảng users
ALTER TABLE `users` 
ADD COLUMN `otp_code` VARCHAR(6) NULL AFTER `code_mk`,
ADD COLUMN `otp_expires_at` DATETIME NULL AFTER `otp_code`,
ADD COLUMN `is_verified` TINYINT(1) DEFAULT 0 AFTER `otp_expires_at`;

-- Migration: Set existing users as verified (để không ảnh hưởng đến user cũ)
UPDATE `users` SET `is_verified` = 1 WHERE `is_verified` IS NULL OR `is_verified` = 0;
