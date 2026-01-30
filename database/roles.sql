-- ============================================
-- Table: role
-- Description: Tabel untuk menyimpan data role dan akses menu
-- Created: 2026-01-08
-- ============================================

CREATE TABLE IF NOT EXISTS `roles` (
  `id` VARCHAR(36) NOT NULL COMMENT 'UUID primary key',
  `role_name` VARCHAR(100) NOT NULL COMMENT 'Nama role (Admin, Manager, Staff, dll)',
  `role_akses` TEXT NOT NULL COMMENT 'JSON array berisi page yang bisa diakses',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu pembuatan',
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Waktu update terakhir',
  PRIMARY KEY (`id`), 
  KEY `idx_role_name` (`role_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel role dan akses menu';

-- ============================================
-- Sample Data
-- ============================================

-- Super Admin (akses semua menu)
INSERT INTO `roles` (`id`, `role_name`, `role_akses`) VALUES
('550e8400-e29b-41d4-a716-446655440000', 'Super Admin', '["dashboard","users_user-management","offices_office-management","users_role-management","crud-generate"]');

-- Manager (akses terbatas)
INSERT INTO `roles` (`id`, `role_name`, `role_akses`) VALUES
('550e8400-e29b-41d4-a716-446655440001', 'Manager', '["dashboard","users_user-management","offices_office-management"]');

-- Staff (akses minimal)
INSERT INTO `roles` (`id`, `role_name`, `role_akses`) VALUES
('550e8400-e29b-41d4-a716-446655440002', 'Staff', '["dashboard"]');

-- ============================================
-- Notes:
-- - role_akses disimpan dalam format JSON array
-- - Format array: ["page_name1", "page_name2", ...]
-- - page_name harus sesuai dengan parameter 'hal' di URL
-- - Dashboard selalu bisa diakses secara default
-- ============================================
