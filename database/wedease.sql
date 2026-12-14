-- WedEase - Wedding Planner Database Schema
-- Compatible with MySQL 5.7+ / MariaDB 10.4+ (XAMPP)

CREATE DATABASE IF NOT EXISTS `wedease_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `wedease_db`;

-- 1. Users (Customers, Vendors, Administrators)
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `username` VARCHAR(60) NULL UNIQUE,
    `email` VARCHAR(120) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20) NULL,
    `role` ENUM('customer', 'vendor', 'admin') NOT NULL DEFAULT 'customer',
    `status` ENUM('active', 'inactive', 'blocked') NOT NULL DEFAULT 'active',
    `profile_image` VARCHAR(255) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Wedding Service Categories
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(120) NOT NULL UNIQUE,
    `icon` VARCHAR(60) NOT NULL DEFAULT 'fas fa-heart',
    `description` TEXT NULL,
    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Vendors
CREATE TABLE IF NOT EXISTS `vendors` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `business_name` VARCHAR(150) NOT NULL,
    `category_id` INT UNSIGNED NULL,
    `city` VARCHAR(80) NOT NULL,
    `address` VARCHAR(255) NULL,
    `description` TEXT NULL,
    `experience_years` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `starting_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `logo` VARCHAR(255) NULL,
    `approval_status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_vendors_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_vendors_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 4. Vendor Services / Listings
CREATE TABLE IF NOT EXISTS `services` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `vendor_id` INT UNSIGNED NOT NULL,
    `category_id` INT UNSIGNED NOT NULL,
    `title` VARCHAR(150) NOT NULL,
    `slug` VARCHAR(170) NOT NULL,
    `description` TEXT NULL,
    `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `price_unit` VARCHAR(40) NOT NULL DEFAULT 'per event',
    `city` VARCHAR(80) NOT NULL,
    `image` VARCHAR(255) NULL,
    `status` ENUM('active', 'inactive', 'pending') NOT NULL DEFAULT 'active',
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_services_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_services_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Customer Wedding Plans
CREATE TABLE IF NOT EXISTS `wedding_plans` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `customer_id` INT UNSIGNED NOT NULL,
    `title` VARCHAR(150) NOT NULL,
    `bride_name` VARCHAR(100) NULL,
    `groom_name` VARCHAR(100) NULL,
    `wedding_date` DATE NULL,
    `venue_location` VARCHAR(150) NULL,
    `estimated_budget` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_plans_customer` FOREIGN KEY (`customer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Bookings
CREATE TABLE IF NOT EXISTS `bookings` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `booking_code` VARCHAR(30) NOT NULL UNIQUE,
    `customer_id` INT UNSIGNED NOT NULL,
    `vendor_id` INT UNSIGNED NOT NULL,
    `service_id` INT UNSIGNED NOT NULL,
    `wedding_plan_id` INT UNSIGNED NULL,
    `event_date` DATE NOT NULL,
    `guest_count` INT UNSIGNED NOT NULL DEFAULT 100,
    `total_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `notes` TEXT NULL,
    `status` ENUM('pending', 'confirmed', 'rejected', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    `payment_status` ENUM('unpaid', 'partial', 'paid') NOT NULL DEFAULT 'unpaid',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_bookings_customer` FOREIGN KEY (`customer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bookings_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bookings_service` FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bookings_plan` FOREIGN KEY (`wedding_plan_id`) REFERENCES `wedding_plans`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 7. Reviews & Ratings
CREATE TABLE IF NOT EXISTS `reviews` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `customer_id` INT UNSIGNED NOT NULL,
    `vendor_id` INT UNSIGNED NOT NULL,
    `service_id` INT UNSIGNED NULL,
    `booking_id` INT UNSIGNED NULL,
    `rating` TINYINT UNSIGNED NOT NULL,
    `comment` TEXT NOT NULL,
    `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_reviews_customer` FOREIGN KEY (`customer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_reviews_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_reviews_service` FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_reviews_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 8. Contact Messages
CREATE TABLE IF NOT EXISTS `contact_messages` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(120) NOT NULL,
    `phone` VARCHAR(20) NULL,
    `subject` VARCHAR(180) NOT NULL,
    `message` TEXT NOT NULL,
    `status` ENUM('unread', 'read', 'replied') NOT NULL DEFAULT 'unread',
    `admin_reply` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 9. Customer Planning Tables (Budgets, Guests, Tasks, Wishlists)
CREATE TABLE IF NOT EXISTS `budgets` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `wedding_plan_id` INT UNSIGNED NOT NULL,
    `category_name` VARCHAR(100) NOT NULL,
    `estimated_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `actual_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `notes` VARCHAR(255) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_budgets_plan` FOREIGN KEY (`wedding_plan_id`) REFERENCES `wedding_plans`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `guests` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `wedding_plan_id` INT UNSIGNED NOT NULL,
    `guest_name` VARCHAR(120) NOT NULL,
    `phone` VARCHAR(20) NULL,
    `email` VARCHAR(120) NULL,
    `side` ENUM('bride', 'groom', 'mutual') NOT NULL DEFAULT 'mutual',
    `rsvp_status` ENUM('pending', 'attending', 'declined') NOT NULL DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_guests_plan` FOREIGN KEY (`wedding_plan_id`) REFERENCES `wedding_plans`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `tasks` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `wedding_plan_id` INT UNSIGNED NOT NULL,
    `title` VARCHAR(180) NOT NULL,
    `due_date` DATE NULL,
    `is_completed` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_tasks_plan` FOREIGN KEY (`wedding_plan_id`) REFERENCES `wedding_plans`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `wishlists` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `customer_id` INT UNSIGNED NOT NULL,
    `vendor_id` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_wishlist` (`customer_id`, `vendor_id`),
    CONSTRAINT `fk_wishlist_customer` FOREIGN KEY (`customer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_wishlist_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 10. Website & Contact Settings (key/value, edited in Admin → Website & Contact)
CREATE TABLE IF NOT EXISTS `site_settings` (
    `setting_key` VARCHAR(60) NOT NULL PRIMARY KEY,
    `setting_value` TEXT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Seed 12 Wedding Service Categories (from Implementation Plan Section 5)
INSERT INTO `categories` (`name`, `slug`, `icon`, `description`, `status`) VALUES
('Wedding Venues', 'wedding-venues', 'fas fa-landmark', 'Banquet halls, palaces, resorts, and outdoor lawns for wedding ceremonies.', 'active'),
('Decoration', 'decoration', 'fas fa-paint-brush', 'Mandap decor, floral stage setups, lighting, and theme decorations.', 'active'),
('Photography & Videography', 'photography-videography', 'fas fa-camera', 'Candid photography, pre-wedding shoots, and cinematic wedding films.', 'active'),
('Catering', 'catering', 'fas fa-utensils', 'Multi-cuisine wedding buffets, live counters, and traditional feasts.', 'active'),
('Bridal Makeup', 'bridal-makeup', 'fas fa-magic', 'HD and airbrush bridal makeup, hairstyling, and draping.', 'active'),
('Mehndi Artists', 'mehndi-artists', 'fas fa-hand-sparkles', 'Bridal henna designs and guest mehndi services.', 'active'),
('Clothing & Jewellery', 'clothing-jewellery', 'fas fa-gem', 'Bridal lehengas, sherwanis, and designer wedding jewellery.', 'active'),
('DJ & Music', 'dj-music', 'fas fa-music', 'Wedding DJs, sangeet sound systems, dhol, and live bands.', 'active'),
('Invitation Cards', 'invitation-cards', 'fas fa-envelope-open-text', 'Custom printed and digital wedding invitations.', 'active'),
('Florists', 'florists', 'fas fa-spa', 'Fresh flower garlands, varmalas, and venue floral arrangements.', 'active'),
('Transport', 'transport', 'fas fa-car', 'Luxury wedding cars, vintage rides, and guest shuttle services.', 'active'),
('Wedding Cakes', 'wedding-cakes', 'fas fa-birthday-cake', 'Custom multi-tier wedding cakes and dessert tables.', 'active');
