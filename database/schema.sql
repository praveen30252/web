-- AyurWellness - Complete Database Schema
-- Run this in phpMyAdmin on InfinityFree

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Users
CREATE TABLE IF NOT EXISTS `users` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `username`   VARCHAR(50)  NOT NULL UNIQUE,
    `full_name`  VARCHAR(100) DEFAULT '',
    `email`      VARCHAR(100) NOT NULL UNIQUE,
    `phone`      VARCHAR(20)  DEFAULT '',
    `password`   VARCHAR(255) NOT NULL,
    `address`    VARCHAR(255) DEFAULT '',
    `city`       VARCHAR(50)  DEFAULT '',
    `state`      VARCHAR(50)  DEFAULT '',
    `pincode`    VARCHAR(10)  DEFAULT '',
    `created_at` DATETIME     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admins
CREATE TABLE IF NOT EXISTS `admins` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `username`   VARCHAR(50)  NOT NULL UNIQUE,
    `email`      VARCHAR(100) NOT NULL UNIQUE,
    `password`   VARCHAR(255) NOT NULL,
    `created_at` DATETIME     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Products
CREATE TABLE IF NOT EXISTS `products` (
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `title`       VARCHAR(200) NOT NULL,
    `name`        VARCHAR(200) NOT NULL,
    `description` TEXT,
    `price`       DECIMAL(10,2) NOT NULL DEFAULT 0,
    `category`    VARCHAR(100) DEFAULT '',
    `image`       VARCHAR(255) DEFAULT '',
    `stock`       INT          DEFAULT 0,
    `rating`      DECIMAL(3,1) DEFAULT 0,
    `created_at`  DATETIME     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Orders
CREATE TABLE IF NOT EXISTS `orders` (
    `id`             INT AUTO_INCREMENT PRIMARY KEY,
    `user_id`        INT NOT NULL,
    `order_number`   VARCHAR(20)  DEFAULT '',
    `items`          TEXT NOT NULL,
    `total_amount`   DECIMAL(10,2) NOT NULL DEFAULT 0,
    `status`         VARCHAR(30) DEFAULT 'pending',
    `fullname`       VARCHAR(100) DEFAULT '',
    `email`          VARCHAR(100) DEFAULT '',
    `phone`          VARCHAR(20)  DEFAULT '',
    `address`        VARCHAR(255) DEFAULT '',
    `city`           VARCHAR(50)  DEFAULT '',
    `state`          VARCHAR(50)  DEFAULT '',
    `pincode`        VARCHAR(10)  DEFAULT '',
    `payment_method` VARCHAR(50)  DEFAULT 'cod',
    `created_at`     DATETIME     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Cart
CREATE TABLE IF NOT EXISTS `cart` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `user_id`    INT NOT NULL,
    `product_id` INT NOT NULL,
    `quantity`   INT DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `user_product` (`user_id`, `product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Wishlist
CREATE TABLE IF NOT EXISTS `wishlist` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `user_id`    INT NOT NULL,
    `product_id` INT NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `user_product` (`user_id`, `product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin (password: password)
INSERT INTO `admins` (`username`, `email`, `password`) VALUES (
    'admin',
    'admin@ayurwellness.com',
    '$2y$10$Sy.tWUxOd901Y61e.ptce.KBkxNdxdLj97bwIVFgxVO.jkdYd1SqK'
) ON DUPLICATE KEY UPDATE `id`=`id`;

-- Default products
INSERT INTO `products` (`id`,`title`,`name`,`description`,`price`,`category`,`image`,`stock`,`rating`) VALUES
(1,'Aloe Vera Gel','Aloe Vera Gel','Pure and natural aloe vera gel for soothing and moisturizing the skin. Suitable for all skin types, free from parabens and artificial fragrance.',799,'Skin Care','aloe-vera-gel.jpg',85,4.5),
(2,'Ashwagandha Tablets','Ashwagandha Tablets','Herbal tablets to boost immunity and overall wellness, made from organic ashwagandha root extract. Reduces stress and improves energy levels.',1899,'Organic Supplements','ashwagandha.jpg',60,4.7),
(3,'Neem Face Wash','Neem Face Wash','A gentle face wash with the goodness of neem to fight acne and keep skin clear. Contains natural neem leaf extract and turmeric.',999,'Skin Care','face-wash.webp',120,4.3),
(4,'Amla Juice','Amla Juice','Pure Amla juice to boost your immunity and overall wellness. Rich in Vitamin C, supports digestion and skin health.',1199,'Herbal Drinks','amla-juice.webp',95,4.6),
(5,'Giloy Juice','Giloy Juice','Herbal Giloy juice for overall wellness and immune support. Known as Amrita in Ayurveda, it detoxifies blood and boosts immunity.',1299,'Herbal Drinks','giloy-juice.webp',75,4.4),
(6,'Organic Honey','Organic Honey','100% pure organic honey sourced from himalayan beehives. No added sugar, preservatives, or artificial flavors.',1499,'Organic Supplements','organic-honey.jpg',40,4.8),
(7,'Tulsi Green Tea','Tulsi Green Tea','Refreshing blend of organic green tea and holy basil (tulsi). Reduces stress, boosts immunity, and supports respiratory health.',549,'Herbal Drinks','tulsi-tea.jpg',110,4.5)
ON DUPLICATE KEY UPDATE `id`=`id`;

SET FOREIGN_KEY_CHECKS = 1;
