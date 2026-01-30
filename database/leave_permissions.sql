-- ============================================
-- Table: izin_cuti
-- Description: Auto-generated table structure
-- Generated: 2026-01-15 18:34:32
-- ============================================

CREATE TABLE IF NOT EXISTS `leave_permissions` (
  `id` VARCHAR(36) NOT NULL COMMENT 'Primary Key - UUID v4',
  `user_id` VARCHAR(255) NOT NULL COMMENT 'User',
  `office_id` VARCHAR(255) NOT NULL COMMENT 'Office',
  `start_date_leave` DATE NOT NULL COMMENT 'Tanggal Awal',
  `end_date_leave` DATE NOT NULL COMMENT 'Tanggal Akhir',
  `description` TEXT NOT NULL COMMENT 'Keterangan',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Record creation timestamp',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update timestamp',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Auto-generated table';

ALTER TABLE `leave_permissions` ADD `approval_flow_id` VARCHAR(100) NOT NULL AFTER `office_id`, ADD `type` VARCHAR(20) NOT NULL AFTER `approval_flow_id`;

-- ============================================
-- Sample Data (Commented)
-- ============================================
-- INSERT INTO `leave_permission` (`id`, `user_id`, `office_id`, `start_date_leave`, `end_date_leave`, `keterangan`) VALUES
-- ('sample-uuid-here', 'Sample User', 'Sample Office', 'Sample Tanggal Awal', 'Sample Tanggal Akhir', 'Sample Keterangan');

-- ============================================
-- Notes:
-- - Primary key uses UUID v4 format (36 characters)
-- - All VARCHAR fields use utf8mb4_unicode_ci collation
-- ============================================
