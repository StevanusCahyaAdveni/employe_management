-- ============================================
-- Table: offices
-- Description: Auto-generated table structure
-- Generated: 2026-01-08 20:11:18
-- ============================================

CREATE TABLE IF NOT EXISTS `offices` (
  `id` VARCHAR(36) NOT NULL COMMENT 'Primary Key - UUID v4',
  `office_name` VARCHAR(255) NOT NULL COMMENT 'Nama Kantor',
  `office_telp` VARCHAR(255) NOT NULL COMMENT 'Telp',
  `office_email` VARCHAR(255) NOT NULL COMMENT 'Email',
  `office_address` TEXT NOT NULL COMMENT 'Alamat',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Record creation timestamp',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update timestamp',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Auto-generated table';

-- ============================================
-- Sample Data (Commented)
-- ============================================
-- INSERT INTO `offices` (`id`, `office_name`, `office_telp`, `office_email`, `office_address`) VALUES
-- ('sample-uuid-here', 'Sample Nama Kantor', 'Sample Telp', 'Sample Email', 'Sample Alamat');

-- ============================================
-- Notes:
-- - Primary key uses UUID v4 format (36 characters)
-- - All VARCHAR fields use utf8mb4_unicode_ci collation
-- ============================================
