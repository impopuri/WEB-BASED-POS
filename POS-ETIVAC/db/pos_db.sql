-- EtivacSilog POS Database Schema
-- Run this SQL file in phpMyAdmin or MySQL command line

CREATE DATABASE IF NOT EXISTS `etivac_pos` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `etivac_pos`;

-- Users table
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','cashier') NOT NULL DEFAULT 'cashier',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Products table
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` enum('MEAL','DRINKS','EXTRAS','SNACKS') NOT NULL,
  `stock` int(11) DEFAULT 999,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Orders table
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_number` varchar(20) NOT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `received` decimal(10,2) NOT NULL DEFAULT 0.00,
  `change_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` varchar(50) NOT NULL DEFAULT 'Cash',
  `date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('completed','void') NOT NULL DEFAULT 'completed',
  `void_reason` text DEFAULT NULL,
  `voided_by` int(11) DEFAULT NULL,
  `voided_at` datetime DEFAULT NULL,
  `cashier_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `cashier_id` (`cashier_id`),
  KEY `date` (`date`),
  KEY `status` (`status`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`cashier_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Order items table
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Delivery fees table
CREATE TABLE IF NOT EXISTS `delivery_fees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `area` varchar(100) NOT NULL,
  `fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `area` (`area`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (username: admin, password: admin123)
INSERT INTO `users` (`username`, `password`, `role`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('cashier', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cashier');
-- Password hash is for 'admin123'

-- Insert default products (EtivacSilog menu items - Complete Menu)
INSERT INTO `products` (`name`, `price`, `category`, `stock`) VALUES
-- SILOG MEALS
('Tohsilog', 69.00, 'MEAL', 999),
('Mahsilog', 69.00, 'MEAL', 999),
('Nrocsilog', 89.00, 'MEAL', 999),
('Taemnulsilog', 89.00, 'MEAL', 999),
('Gnabsilog', 99.00, 'MEAL', 999),
('Cotsilog', 99.00, 'MEAL', 999),
('Oissilog', 109.00, 'MEAL', 999),
('Gnolsilog', 109.00, 'MEAL', 999),
('Kcihcsilog', 119.00, 'MEAL', 999),
('Kropsilog', 119.00, 'MEAL', 999),
('Cabsilog', 119.00, 'MEAL', 999),
('Patsilog', 129.00, 'MEAL', 999),
('Breaded Kropsilog', 139.00, 'MEAL', 999),
('Breaded Cabsilog', 139.00, 'MEAL', 999),
('Gabsilog', 149.00, 'MEAL', 999),
-- SNACKS
('Cheesy Pimiento', 10.00, 'SNACKS', 999),
('Fries (Plain)', 50.00, 'SNACKS', 999),
('Fries (Cheese)', 50.00, 'SNACKS', 999),
('Fries (Sour Cream)', 50.00, 'SNACKS', 999),
('Fries (BBQ)', 50.00, 'SNACKS', 999),
('Siomai (Fried)', 7.00, 'SNACKS', 999),
('Siomai (Steamed)', 7.00, 'SNACKS', 999),
('Fishball', 2.00, 'SNACKS', 999),
('Chickenball', 2.50, 'SNACKS', 999),
('Squidball', 2.50, 'SNACKS', 999),
('Kikiam', 2.50, 'SNACKS', 999),
-- DRINKS
('Coca-Cola (290ml)', 25.00, 'DRINKS', 999),
('Royal (250ml)', 25.00, 'DRINKS', 999),
('Mountain Dew (290ml)', 25.00, 'DRINKS', 999),
-- EXTRAS
('Garlic Rice', 30.00, 'EXTRAS', 999),
('Plain Rice', 25.00, 'EXTRAS', 999),
('Egg (Scrambled)', 15.00, 'EXTRAS', 999),
('Egg (Sunny Side-up)', 15.00, 'EXTRAS', 999),
('Cheese Sauce', 25.00, 'EXTRAS', 999),
('Gravy', 15.00, 'EXTRAS', 999),
('Vinegar', 15.00, 'EXTRAS', 999),
('Ketchup Mayo', 15.00, 'EXTRAS', 999),
('Hot Sauce', 10.00, 'EXTRAS', 999),
('Chili Oil', 20.00, 'EXTRAS', 999),
('Ketchup', 10.00, 'EXTRAS', 999);

-- Delivery fees table is kept for reference but system now uses distance-based calculation
-- Formula: First km = ₱15, Additional km = ₱10
-- No default data needed as calculation is done dynamically

