-- ============================================
-- Table: presences
-- Description: Auto-generated table structure
-- Generated: 2025-12-28 09:57:35
-- ============================================

CREATE TABLE IF NOT EXISTS `presences` (
  `id` VARCHAR(36) NOT NULL COMMENT 'Primary Key - UUID v4',
  `user_id` VARCHAR(255) NOT NULL COMMENT 'User',
  `working_time_id` VARCHAR(255) NOT NULL COMMENT 'ID Jam Kerja',
  `working_time` VARCHAR(255) NOT NULL COMMENT 'Jam datang/pulang dari jam kerja',
  `time_check` VARCHAR(255) NOT NULL COMMENT 'Jam Datang/Pulang real saat absen',
  `tipe` VARCHAR(255) NOT NULL COMMENT 'Datang atau Pulang',
  `office_id` VARCHAR(255) NOT NULL COMMENT 'Office ID',
  `photo` VARCHAR(255) NOT NULL COMMENT 'Foto Absen',
  `lat` VARCHAR(255) NOT NULL COMMENT 'Latitude',
  `long` VARCHAR(255) NOT NULL COMMENT 'Longtitude',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Record creation timestamp',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update timestamp',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Auto-generated table';

-- ============================================
-- Sample Data (Commented)
-- ============================================
-- INSERT INTO `presence` (`id`, `user_id`, `working_time_id`, `working_time`, `time_check`, `tipe`, `office_id`, `photo`, `lat`, `long`) VALUES
-- ('sample-uuid-here', 'Sample User', 'Sample ID Jam Kerja', 'Sample Jam datang/pulang dari jam kerja', 'Sample Jam Datang/Pulang real saat absen', 'Sample Datang atau Pulang', 'Sample Instansi_id', 'Sample Foto Absen', 'Sample Latitude', 'Sample Longtitude');

-- ============================================
-- Notes:
-- - Primary key uses UUID v4 format (36 characters)
-- - All VARCHAR fields use utf8mb4_unicode_ci collation
-- ============================================
