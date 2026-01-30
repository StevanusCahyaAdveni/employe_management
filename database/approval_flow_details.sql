-- ============================================
-- Table: approval_flow_details
-- Description: Auto-generated table structure
-- Generated: 2026-01-17 11:02:04
-- ============================================

CREATE TABLE IF NOT EXISTS `approval_flow_details` (
  `id` VARCHAR(36) NOT NULL COMMENT 'Primary Key - UUID v4',
  `approval_flow_id` VARCHAR(255) NOT NULL COMMENT 'UUID approval flow',
  `step_order` VARCHAR(255) NOT NULL COMMENT 'Langkah Ke',
  `role_id` VARCHAR(255) NOT NULL COMMENT 'Role yang Meng-approve',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Record creation timestamp',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update timestamp',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Auto-generated table';

-- ============================================
-- Sample Data (Commented)
-- ============================================
-- INSERT INTO `approval_flow_details` (`id`, `approval_flow_id`, `step_order`, `role_id`) VALUES
-- ('sample-uuid-here', 'Sample UUID approval flow', 'Sample Langkah Ke', 'Sample Role yang Meng-approve');

-- ============================================
-- Notes:
-- - Primary key uses UUID v4 format (36 characters)
-- - All VARCHAR fields use utf8mb4_unicode_ci collation
-- ============================================
