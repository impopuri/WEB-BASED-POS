-- Migration: Add 'pending' status to orders table
-- Run this SQL in phpMyAdmin or MySQL command line

USE `etivac_pos`;

-- Update the status enum to include 'pending'
ALTER TABLE `orders` MODIFY COLUMN `status` ENUM('pending', 'completed', 'void') NOT NULL DEFAULT 'pending';

-- Update existing orders to 'completed' if they don't have void status
UPDATE `orders` SET `status` = 'completed' WHERE `status` = 'completed' OR (`status` IS NULL AND `void_reason` IS NULL);

