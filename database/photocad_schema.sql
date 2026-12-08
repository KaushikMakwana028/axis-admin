-- =============================================================================
-- AXIS PhotoCAD Integration Schema & Seed Data
-- =============================================================================

-- 1. Add credits column to users table if missing
SET @col_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'users'
    AND COLUMN_NAME = 'credits'
);
SET @sql := IF(@col_exists = 0,
  'ALTER TABLE `users` ADD COLUMN `credits` INT(10) UNSIGNED NOT NULL DEFAULT 0 AFTER `status`;',
  'SELECT 1;'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 2. Single-location PhotoCAD settings table (editable from Admin Panel)
CREATE TABLE IF NOT EXISTS `photocad_settings` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `api_key` VARCHAR(255) NOT NULL DEFAULT '',
  `base_url` VARCHAR(255) NOT NULL DEFAULT 'https://photocad.ai/api/v1',
  `is_enabled` TINYINT(1) NOT NULL DEFAULT 1,
  `sandbox_mode` TINYINT(1) NOT NULL DEFAULT 0,
  `sandbox_sample` VARCHAR(30) NOT NULL DEFAULT 'car',
  `default_signup_credits` INT(10) UNSIGNED NOT NULL DEFAULT 0,
  `auto_approve_purchases` TINYINT(1) NOT NULL DEFAULT 1,
  `max_file_size_mb` DECIMAL(4,1) NOT NULL DEFAULT 4.0,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `photocad_settings`
  (`id`, `api_key`, `base_url`, `is_enabled`, `sandbox_mode`, `sandbox_sample`, `default_signup_credits`, `auto_approve_purchases`, `max_file_size_mb`)
SELECT 1, 'pcad_live_TZPb3dMEf6k6OfGKP7lNBcdp9zoxtpmC', 'https://photocad.ai/api/v1', 1, 0, 'car', 0, 1, 4.0
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `photocad_settings` WHERE `id` = 1);

-- 3. Admin-managed Credit Plans
CREATE TABLE IF NOT EXISTS `credit_plans` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `tagline` VARCHAR(255) DEFAULT NULL,
  `plan_type` ENUM('payg','subscription') NOT NULL DEFAULT 'payg',
  `billing_cycle` ENUM('one_time','monthly','yearly') NOT NULL DEFAULT 'one_time',
  `credits` INT(10) UNSIGNED NOT NULL,
  `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `currency` VARCHAR(10) NOT NULL DEFAULT 'INR',
  `validity_days` INT(10) UNSIGNED DEFAULT NULL,
  `features` TEXT DEFAULT NULL,
  `is_popular` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_credit_plans_slug` (`slug`),
  KEY `idx_credit_plans_status` (`status`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `credit_plans`
  (`name`, `slug`, `tagline`, `plan_type`, `billing_cycle`, `credits`, `price`, `currency`, `validity_days`, `features`, `is_popular`, `sort_order`, `status`)
SELECT * FROM (
  SELECT 'Starter Pack' AS name, 'starter-pack' AS slug, 'Try a few conversions anytime' AS tagline, 'payg' AS plan_type, 'one_time' AS billing_cycle, 3 AS credits, 349.00 AS price, 'INR' AS currency, NULL AS validity_days, '["3 PhotoCAD AI credits","Credits never expire","DXF, DWG, SVG, PDF & Geometry JSON","Full conversion history"]' AS features, 0 AS is_popular, 1 AS sort_order, 1 AS status
  UNION ALL
  SELECT 'Creator Pack', 'creator-pack', 'Great for weekend projects', 'payg', 'one_time', 10, 999.00, 'INR', NULL, '["10 PhotoCAD AI credits","Credits never expire","DXF, DWG, SVG, PDF & Geometry JSON","Custom scale & unit export"]', 0, 2, 1
  UNION ALL
  SELECT 'Hobby Monthly', 'hobby-monthly', 'For regular CAD projects', 'subscription', 'monthly', 15, 999.00, 'INR', 30, '["15 PhotoCAD AI credits / month","Under ₹70 per drawing","DXF, DWG, SVG, PDF & Geometry JSON","Redownload anytime from dashboard"]', 0, 3, 1
  UNION ALL
  SELECT 'Pro Monthly', 'pro-monthly', 'For studios & frequent fabrication', 'subscription', 'monthly', 50, 3199.00, 'INR', 30, '["50 PhotoCAD AI credits / month","Best value per drawing","Custom real-world scale & units","Priority conversion history archive"]', 1, 4, 1
  UNION ALL
  SELECT 'Studio Pack', 'studio-pack', 'High-volume non-expiring credits', 'payg', 'one_time', 25, 2299.00, 'INR', NULL, '["25 PhotoCAD AI credits","Credits never expire","All vector & CAD formats","Commercial usage included"]', 0, 5, 1
) AS seed_plans
WHERE NOT EXISTS (SELECT 1 FROM `credit_plans` LIMIT 1);

-- 4. Plan Purchases / Allocations
CREATE TABLE IF NOT EXISTS `credit_purchases` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT(10) UNSIGNED NOT NULL,
  `plan_id` INT(10) UNSIGNED DEFAULT NULL,
  `plan_name` VARCHAR(120) NOT NULL,
  `credits_granted` INT(10) UNSIGNED NOT NULL,
  `amount_paid` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `currency` VARCHAR(10) NOT NULL DEFAULT 'INR',
  `payment_method` VARCHAR(50) NOT NULL DEFAULT 'online',
  `payment_ref` VARCHAR(120) DEFAULT NULL,
  `status` ENUM('pending','approved','rejected') NOT NULL DEFAULT 'approved',
  `admin_note` VARCHAR(255) DEFAULT NULL,
  `expires_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_cp_user` (`user_id`, `created_at`),
  KEY `idx_cp_status` (`status`),
  CONSTRAINT `fk_cp_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Credit Ledger (every credit, debit, refund)
CREATE TABLE IF NOT EXISTS `credit_transactions` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT(10) UNSIGNED NOT NULL,
  `type` ENUM('credit','debit','refund') NOT NULL,
  `amount` INT(10) UNSIGNED NOT NULL,
  `balance_after` INT(10) UNSIGNED NOT NULL,
  `source` VARCHAR(50) NOT NULL,
  `reference_id` INT(10) UNSIGNED DEFAULT NULL,
  `description` VARCHAR(255) NOT NULL,
  `created_by` INT(10) UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_ct_user` (`user_id`, `created_at`),
  CONSTRAINT `fk_ct_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. PhotoCAD Conversions History & Cached Outputs
CREATE TABLE IF NOT EXISTS `photocad_conversions` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT(10) UNSIGNED NOT NULL,
  `photocad_job_id` VARCHAR(120) DEFAULT NULL,
  `idempotency_key` VARCHAR(64) NOT NULL,
  `title` VARCHAR(255) DEFAULT NULL,
  `original_filename` VARCHAR(255) DEFAULT NULL,
  `input_image_path` VARCHAR(255) DEFAULT NULL,
  `preview_image_path` VARCHAR(255) DEFAULT NULL,
  `detailed` TINYINT(1) NOT NULL DEFAULT 1,
  `remove_background` TINYINT(1) NOT NULL DEFAULT 0,
  `pdf_page` INT(10) UNSIGNED DEFAULT NULL,
  `is_sandbox` TINYINT(1) NOT NULL DEFAULT 0,
  `sandbox_sample` VARCHAR(30) DEFAULT NULL,
  `status` ENUM('processing','complete','failed') NOT NULL DEFAULT 'processing',
  `width_mm` DECIMAL(10,2) DEFAULT NULL,
  `height_mm` DECIMAL(10,2) DEFAULT NULL,
  `credits_charged` INT(10) UNSIGNED NOT NULL DEFAULT 1,
  `credit_refunded` TINYINT(1) NOT NULL DEFAULT 0,
  `cached_files_json` TEXT DEFAULT NULL,
  `error_code` VARCHAR(80) DEFAULT NULL,
  `error_message` TEXT DEFAULT NULL,
  `photocad_response_json` LONGTEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `completed_at` DATETIME DEFAULT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_pc_idempotency` (`idempotency_key`),
  KEY `idx_pc_user_created` (`user_id`, `created_at`),
  KEY `idx_pc_job_id` (`photocad_job_id`),
  KEY `idx_pc_status` (`status`),
  CONSTRAINT `fk_pc_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
