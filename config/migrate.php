<?php
/**
 * Ensures the wedding_features, customer_requests, and customer_request_items tables exist
 * even if the user already ran install.php earlier.
 */
function ensure_feature_request_tables(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `wedding_features` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `category_id` INT UNSIGNED NULL,
            `name` VARCHAR(150) NOT NULL,
            `description` VARCHAR(255) NULL,
            `base_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            `price_unit` VARCHAR(40) NOT NULL DEFAULT 'per event',
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT `fk_wf_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB;
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `customer_requests` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `request_code` VARCHAR(30) NOT NULL UNIQUE,
            `customer_id` INT UNSIGNED NOT NULL,
            `wedding_date` DATE NOT NULL,
            `city` VARCHAR(100) NOT NULL,
            `guest_count` INT UNSIGNED NOT NULL DEFAULT 200,
            `notes` TEXT NULL,
            `total_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            `status` ENUM('pending', 'approved', 'assigned', 'completed') NOT NULL DEFAULT 'pending',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT `fk_cr_customer` FOREIGN KEY (`customer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB;
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `customer_request_items` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `request_id` INT UNSIGNED NOT NULL,
            `feature_id` INT UNSIGNED NULL,
            `category_id` INT UNSIGNED NULL,
            `feature_name` VARCHAR(150) NOT NULL,
            `customer_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            `assigned_vendor_id` INT UNSIGNED NULL,
            `assigned_price` DECIMAL(12,2) NULL,
            `item_status` ENUM('pending', 'approved', 'assigned', 'rejected') NOT NULL DEFAULT 'pending',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT `fk_cri_request` FOREIGN KEY (`request_id`) REFERENCES `customer_requests`(`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_cri_feature` FOREIGN KEY (`feature_id`) REFERENCES `wedding_features`(`id`) ON DELETE SET NULL,
            CONSTRAINT `fk_cri_vendor` FOREIGN KEY (`assigned_vendor_id`) REFERENCES `vendors`(`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB;
    ");

    // Seed default wedding features if empty
    $count = (int)$pdo->query("SELECT COUNT(*) FROM `wedding_features`")->fetchColumn();
    if ($count === 0) {
        $features = [
            [1, 'Royal Banquet Hall & Lawn Venue', 'Spacious wedding venue with bridal suite & parking', 150000.00, 'per event'],
            [2, 'Floral Mandap & Stage Decoration', 'Fresh marigold & rose mandap with LED theme lighting', 65000.00, 'per event'],
            [3, 'Candid Photography & 4K Wedding Film', 'Full-day coverage, drone shoot & printed album', 55000.00, 'per event'],
            [4, 'Royal Multi-Cuisine Wedding Catering', '35+ dishes with live chaat & dessert counters', 120000.00, 'per event'],
            [5, 'HD & Airbrush Bridal Makeup', 'Includes trial session, hairstyling & draping', 25000.00, 'per event'],
            [6, 'Bridal & Guest Mehndi Artists', 'Traditional & Arabic bridal henna + guest artists', 15000.00, 'per event'],
            [7, 'Designer Bridal Lehenga & Sherwani', 'Custom-fitted wedding attire & jewellery rental', 85000.00, 'per package'],
            [8, 'DJ, Sound System & Punjabi Dhol', 'Sangeet night DJ setup, lighting & live dhol', 35000.00, 'per event'],
            [9, 'Custom Printed & Digital Invitations', '200 luxury invitation cards + WhatsApp e-invite', 18000.00, 'per package'],
            [10, 'Fresh Flower Varmala & Florist Decor', 'Exotic rose varmalas, car decor & bouquets', 22000.00, 'per event'],
            [11, 'Luxury Wedding Car & Guest Transport', 'Decorated vintage/luxury car + guest shuttle', 28000.00, 'per event'],
            [12, 'Multi-Tier Designer Wedding Cake', '3-tier custom fondant wedding cake & cupcakes', 16000.00, 'per event'],
        ];
        $stmt = $pdo->prepare("INSERT INTO `wedding_features` (category_id, name, description, base_price, price_unit, is_active) VALUES (?, ?, ?, ?, ?, 1)");
        foreach ($features as $f) {
            $stmt->execute($f);
        }
    }

    // Safely add commission, budget range, and vendor_response columns if missing
    $addCol = function (string $table, string $column, string $definition) use ($pdo): void {
        $exists = $pdo->query("SHOW COLUMNS FROM `$table` LIKE " . $pdo->quote($column))->fetch();
        if (!$exists) {
            $pdo->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definition");
        }
    };

    $addCol('vendors', 'commission_percent', 'DECIMAL(5,2) NOT NULL DEFAULT 10.00 AFTER `starting_price`');
    $addCol('customer_requests', 'min_budget', 'DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER `guest_count`');
    $addCol('customer_requests', 'max_budget', 'DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER `min_budget`');
    $addCol('customer_request_items', 'commission_percent', 'DECIMAL(5,2) NOT NULL DEFAULT 0.00 AFTER `assigned_price`');
    $addCol('customer_request_items', 'commission_amount', 'DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER `commission_percent`');
    $addCol('customer_request_items', 'vendor_response', "ENUM('pending','accepted','rejected') NOT NULL DEFAULT 'pending' AFTER `item_status`");
}

/**
 * Creates the site_settings table (website name, logo, contact details, social links)
 * used by Admin → Website & Contact.
 */
function ensure_site_settings_table(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `site_settings` (
            `setting_key` VARCHAR(60) NOT NULL PRIMARY KEY,
            `setting_value` TEXT NULL,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;
    ");
}
