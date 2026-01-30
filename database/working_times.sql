-- ============================================
-- Table: working_times
-- Description: Auto-generated table structure
-- Generated: 2026-01-09 08:43:08
-- ============================================

CREATE TABLE IF NOT EXISTS `working_times` (
  `id` VARCHAR(36) NOT NULL COMMENT 'Primary Key - UUID v4',
  `working_time_name` VARCHAR(255) NOT NULL COMMENT 'Nama Jam Kerja',
  `time_start` TIME NOT NULL COMMENT 'Jam Mulai',
  `time_end` TIME NOT NULL COMMENT 'Jam Selesai',
  `office_ids` TEXT NOT NULL COMMENT 'ID Kantor Kantor',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Record creation timestamp',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update timestamp',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Auto-generated table';

-- ============================================
-- Sample Data (Commented)
-- ============================================
-- INSERT INTO `working_time` (`id`, `working_time_name`, `time_start`, `time_end`, `office_ids`) VALUES
-- ('sample-uuid-here', 'Sample Nama Jam Kerja', 'Sample Jam Mulai', 'Sample Jam Selesai', 'Sample ID Kantor Kantor');

-- ============================================
-- Notes:
-- - Primary key uses UUID v4 format (36 characters)
-- - All VARCHAR fields use utf8mb4_unicode_ci collation
-- ============================================
