-- =============================================================================
-- AXIS Performance Indexes (Safe Idempotent Migration)
-- =============================================================================

CREATE INDEX IF NOT EXISTS `idx_products_name` ON `products` (`name`);
CREATE INDEX IF NOT EXISTS `idx_products_status_id` ON `products` (`status`, `id`);
CREATE INDEX IF NOT EXISTS `idx_products_cat_id` ON `products` (`category_id`, `id`);
CREATE INDEX IF NOT EXISTS `idx_pf_ft_prod` ON `product_files` (`file_type_id`, `product_id`);
CREATE INDEX IF NOT EXISTS `idx_cp_status_id` ON `credit_purchases` (`status`, `id`);
CREATE INDEX IF NOT EXISTS `idx_ct_type_source` ON `credit_transactions` (`type`, `source`);
CREATE INDEX IF NOT EXISTS `idx_ct_user_id` ON `credit_transactions` (`user_id`, `id`);
CREATE INDEX IF NOT EXISTS `idx_pc_status_id` ON `photocad_conversions` (`status`, `id`);
CREATE INDEX IF NOT EXISTS `idx_pc_title` ON `photocad_conversions` (`title`);
