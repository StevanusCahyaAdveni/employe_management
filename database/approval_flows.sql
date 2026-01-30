-- ============================================
-- Table: approval_flows
-- Description: Auto-generated table structure
-- Generated: 2026-01-17 10:59:28
-- ============================================

CREATE TABLE IF NOT EXISTS `approval_flows` (
  `id` VARCHAR(36) NOT NULL COMMENT 'Primary Key - UUID v4',
  `flow_name` VARCHAR(255) NOT NULL COMMENT 'Nama Flow',
  `offices` TEXT NOT NULL COMMENT 'Kantor-kantor',
  `roles` TEXT NOT NULL COMMENT 'Level-level',
  `type` TEXT NOT NULL COMMENT 'Tipe',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Record creation timestamp',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update timestamp',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Auto-generated table';

-- ============================================
-- Sample Data (Commented)
-- ============================================
-- INSERT INTO `approval_flows` (`id`, `flow_name`, `offices`, `roles`, `type`) VALUES
-- ('sample-uuid-here', 'Sample Nama Flow', 'Sample Kantor-kantor', 'Sample Level-level', 'Permission Type');

-- ============================================
-- Notes:
-- - Primary key uses UUID v4 format (36 characters)
-- - All VARCHAR fields use utf8mb4_unicode_ci collation
-- ============================================
