-- Fix suppliers table by adding missing columns
-- Run this SQL in phpMyAdmin or MySQL console

-- Check if columns exist before adding them
ALTER TABLE `suppliers` 
ADD COLUMN IF NOT EXISTS `contract_number` VARCHAR(100) NULL AFTER `address`,
ADD COLUMN IF NOT EXISTS `contract_start` DATE NULL AFTER `contract_number`,
ADD COLUMN IF NOT EXISTS `contract_end` DATE NULL AFTER `contract_start`,
ADD COLUMN IF NOT EXISTS `product_categories` TEXT NULL COMMENT 'Danh mục sản phẩm cung cấp' AFTER `contract_end`,
ADD COLUMN IF NOT EXISTS `notes` TEXT NULL AFTER `product_categories`;

-- Remove old contract_info column if it exists
ALTER TABLE `suppliers` DROP COLUMN IF EXISTS `contract_info`;
