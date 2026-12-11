-- =====================================================================
--  Sufra Restaurant - database schema
--  Import this file first in phpMyAdmin, then seed.sql
--  MySQL 5.7+ / MariaDB 10.4+ (XAMPP)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `sufra_db`
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sufra_db`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- users : customers and admins
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`          VARCHAR(120) NOT NULL,
    `email`         VARCHAR(160) NOT NULL,
    `phone`         VARCHAR(20)  DEFAULT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `role`          ENUM('customer','admin') NOT NULL DEFAULT 'customer',
    `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- categories : appetizers, grills, desserts ...
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name_ar`    VARCHAR(120) NOT NULL,
    `name_en`    VARCHAR(120) NOT NULL,
    `icon`       VARCHAR(60)  NOT NULL DEFAULT 'bi-egg-fried',
    `image`      VARCHAR(255) DEFAULT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    `is_active`  TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- menu_items : the food itself
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `menu_items`;
CREATE TABLE `menu_items` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_id`    INT UNSIGNED NOT NULL,
    `name_ar`        VARCHAR(160) NOT NULL,
    `name_en`        VARCHAR(160) NOT NULL,
    `description_ar` TEXT,
    `description_en` TEXT,
    `price`          DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `old_price`      DECIMAL(10,2) DEFAULT NULL,
    `calories`       INT DEFAULT NULL,
    `prep_time`      INT DEFAULT NULL,
    `image`          VARCHAR(255) DEFAULT NULL,
    `is_available`   TINYINT(1) NOT NULL DEFAULT 1,
    `is_featured`    TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order`     INT NOT NULL DEFAULT 0,
    `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_items_category` (`category_id`),
    KEY `idx_items_available` (`is_available`),
    CONSTRAINT `fk_items_category` FOREIGN KEY (`category_id`)
        REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- addresses : the delivery addresses of each user
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `addresses`;
CREATE TABLE `addresses` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`        INT UNSIGNED NOT NULL,
    `label`          VARCHAR(60) NOT NULL DEFAULT 'Home',
    `recipient_name` VARCHAR(120) NOT NULL,
    `phone`          VARCHAR(20) NOT NULL,
    `city`           VARCHAR(40) NOT NULL DEFAULT 'cairo',
    `area`           VARCHAR(120) NOT NULL,
    `street`         VARCHAR(160) NOT NULL,
    `building`       VARCHAR(40) DEFAULT NULL,
    `floor`          VARCHAR(40) DEFAULT NULL,
    `notes`          VARCHAR(255) DEFAULT NULL,
    `is_default`     TINYINT(1) NOT NULL DEFAULT 0,
    `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_addresses_user` (`user_id`),
    CONSTRAINT `fk_addresses_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- coupons
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `coupons`;
CREATE TABLE `coupons` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code`        VARCHAR(40) NOT NULL,
    `type`        ENUM('percent','fixed') NOT NULL DEFAULT 'percent',
    `value`       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `min_total`   DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `expires_at`  DATETIME DEFAULT NULL,
    `usage_limit` INT DEFAULT NULL,
    `used_count`  INT NOT NULL DEFAULT 0,
    `is_active`   TINYINT(1) NOT NULL DEFAULT 1,
    `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_coupons_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- orders : one row per order, linked to the user and to the address
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_no`       VARCHAR(30) NOT NULL,
    `user_id`        INT UNSIGNED DEFAULT NULL,
    `address_id`     INT UNSIGNED DEFAULT NULL,
    `customer_name`  VARCHAR(120) NOT NULL,
    `phone`          VARCHAR(20) NOT NULL,
    `alt_phone`      VARCHAR(20) DEFAULT NULL,
    `city`           VARCHAR(40) NOT NULL DEFAULT 'cairo',
    `area`           VARCHAR(120) NOT NULL,
    `street`         VARCHAR(160) NOT NULL,
    `building`       VARCHAR(40) DEFAULT NULL,
    `floor`          VARCHAR(40) DEFAULT NULL,
    `notes`          VARCHAR(255) DEFAULT NULL,
    `subtotal`       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `delivery_fee`   DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `discount`       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `total`          DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `coupon_code`    VARCHAR(40) DEFAULT NULL,
    `payment_method` ENUM('cod','card') NOT NULL DEFAULT 'cod',
    `status`         ENUM('pending','confirmed','preparing','delivering','delivered','cancelled')
                     NOT NULL DEFAULT 'pending',
    `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_orders_no` (`order_no`),
    KEY `idx_orders_user` (`user_id`),
    KEY `idx_orders_status` (`status`),
    CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_orders_address` FOREIGN KEY (`address_id`)
        REFERENCES `addresses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- order_items : the dishes inside an order (name and price are copied)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_id`   INT UNSIGNED NOT NULL,
    `item_id`    INT UNSIGNED DEFAULT NULL,
    `name_ar`    VARCHAR(160) NOT NULL,
    `name_en`    VARCHAR(160) NOT NULL,
    `price`      DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `qty`        INT NOT NULL DEFAULT 1,
    `line_total` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    PRIMARY KEY (`id`),
    KEY `idx_order_items_order` (`order_id`),
    CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`)
        REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_order_items_item` FOREIGN KEY (`item_id`)
        REFERENCES `menu_items` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- order_status_history : what happened to the order and when
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `order_status_history`;
CREATE TABLE `order_status_history` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_id`   INT UNSIGNED NOT NULL,
    `status`     VARCHAR(30) NOT NULL,
    `note`       VARCHAR(255) DEFAULT NULL,
    `changed_by` INT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_history_order` (`order_id`),
    CONSTRAINT `fk_history_order` FOREIGN KEY (`order_id`)
        REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- reservations : booked tables
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `reservations`;
CREATE TABLE `reservations` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`    INT UNSIGNED DEFAULT NULL,
    `name`       VARCHAR(120) NOT NULL,
    `phone`      VARCHAR(20) NOT NULL,
    `res_date`   DATE NOT NULL,
    `res_time`   TIME NOT NULL,
    `guests`     INT NOT NULL DEFAULT 2,
    `notes`      VARCHAR(255) DEFAULT NULL,
    `status`     ENUM('pending','confirmed','done','cancelled') NOT NULL DEFAULT 'pending',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_res_user` (`user_id`),
    CONSTRAINT `fk_res_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- messages : contact form
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(120) NOT NULL,
    `email`      VARCHAR(160) NOT NULL,
    `phone`      VARCHAR(20) DEFAULT NULL,
    `subject`    VARCHAR(160) NOT NULL,
    `body`       TEXT NOT NULL,
    `is_read`    TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- settings : small key/value store used by the admin panel
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
    `setting_key`   VARCHAR(64) NOT NULL,
    `setting_value` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
