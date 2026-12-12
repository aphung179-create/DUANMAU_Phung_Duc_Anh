-- Full MySQL schema and data export for database duanmau.
-- Import into a new or empty database. Contains password hashes; keep this file private.
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE `categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `status` enum('active','locked') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `products` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `stock` int unsigned NOT NULL DEFAULT '0',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `category_id` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_products_category_id` (`category_id`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `orders` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `total_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending','confirmed','shipping','completed','cancelled') NOT NULL DEFAULT 'pending',
  `note` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_orders_user_id` (`user_id`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `order_items` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned NOT NULL,
  `product_id` int unsigned DEFAULT NULL,
  `product_name` varchar(150) NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `quantity` int unsigned NOT NULL DEFAULT '1',
  `subtotal` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order_id` (`order_id`),
  KEY `fk_items_product` (`product_id`),
  CONSTRAINT `fk_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `categories` (`id`, `name`, `image_path`, `status`, `created_at`, `updated_at`) VALUES
('4', 'Giày dép', NULL, 'active', '2026-12-02 16:43:31', '2026-12-02 16:43:31'),
('7', 'Quần', NULL, 'active', '2026-12-12 21:34:49', '2026-12-12 21:34:49'),
('8', 'Áo', NULL, 'active', '2026-12-12 21:34:49', '2026-12-12 21:34:49'),
('10', 'Đồng hồ', NULL, 'active', '2026-12-12 21:40:28', '2026-12-12 21:40:28'),
('11', 'Túi xách', NULL, 'active', '2026-12-12 21:41:07', '2026-12-12 21:41:07'),
('12', 'Son môi', NULL, 'active', '2026-12-12 21:41:17', '2026-12-12 21:41:17');

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `role`, `status`, `created_at`, `updated_at`) VALUES
('1', 'Administrator', 'admin@example.com', '$2y$12$Bcf73hXWo5P8JYoCxs2MQOB9APTcKrrdhDWrVzrsABZ2c9jGRuSNq', 'admin', 'active', '2026-11-30 00:12:11', '2026-12-12 21:12:58'),
('2', 'Người dùng mẫu', 'user@example.com', '$2y$12$HLtrKpqUl81CsPfh2zFUTOWHTODWmpZ9IOhsKd4r7VnG8sTP1ZQsS', 'user', 'active', '2026-11-30 00:12:11', '2026-12-12 21:12:58'),
('6', 'Demo Admin', 'demo@duanmau.local', '$2y$12$z2whHpA67DVTXWtuRvD5reD8dYDS9ZzuUe.sX3dvT9gvKj/uDjDUW', 'admin', 'active', '2026-12-02 16:02:36', '2026-12-12 21:12:59'),
('7', 'Demo User', 'demo.user@duanmau.local', '$2y$12$SjFyR3WJiVA5qnDMCSPZ0.QFFCPcOUW7aIHhgvsqqApw6gCHK1NcG', 'user', 'active', '2026-12-02 16:19:08', '2026-12-12 21:14:21');

INSERT INTO `products` (`id`, `name`, `image_path`, `price`, `stock`, `status`, `created_at`, `updated_at`, `category_id`) VALUES
('1', 'Áo Thun Nam Lacoste Sport Ultra-Dry Croc Print T-Shirt TH7513 AJ9 Màu Xám Size 3', 'uploads/imgproduct/82714f5dc06ec556285b18010db60343.png', '150000.00', '20', 'active', '2026-11-30 00:12:11', '2026-12-12 21:39:59', '8'),
('3', 'Dép MLB New York Yankees Slide Slippers Super Trophy 32SHH4911-50L Màu Đen Size 230', 'uploads/imgproduct/a2523d6d27617a4b67ee0247a3ca4cda.png', '99000.00', '49', 'active', '2026-11-30 00:12:11', '2026-12-12 21:38:59', '4'),
('8', 'Mũ MLB Coopers New Cover LA Angels Black Red', 'uploads/imgproduct/b19ef5fa78bb084707b6d00b8b9efb7e.png', '1000000.00', '10', 'active', '2026-12-12 21:37:30', '2026-12-12 21:37:30', '8');

INSERT INTO `orders` (`id`, `user_id`, `customer_name`, `phone`, `address`, `total_amount`, `status`, `note`, `created_at`, `updated_at`) VALUES
('1', '2', 'Người dùng mẫu', '0900000000', 'Địa chỉ mẫu', '300000.00', 'pending', 'Đơn hàng demo', '2026-11-30 00:12:11', '2026-11-30 00:12:11'),
('5', '2', 'Người dùng mẫu', '', '', '99000.00', 'pending', NULL, '2026-12-12 21:24:22', '2026-12-12 21:24:22');

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `unit_price`, `quantity`, `subtotal`) VALUES
('1', '1', '1', 'Sản phẩm mẫu A', '150000.00', '2', '300000.00'),
('5', '5', '3', 'Sản phẩm mẫu C', '99000.00', '1', '99000.00');

SET FOREIGN_KEY_CHECKS = 1;
