-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Jan 2026 pada 07.55
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project_employee_management`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `approval_flows`
--

CREATE TABLE `approval_flows` (
  `id` varchar(36) NOT NULL COMMENT 'Primary Key - UUID v4',
  `flow_name` varchar(255) NOT NULL COMMENT 'Nama Flow',
  `offices` text NOT NULL COMMENT 'Kantor-kantor',
  `roles` text NOT NULL COMMENT 'Level-level',
  `type` text NOT NULL COMMENT 'Tipe',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Record creation timestamp',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'Last update timestamp'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Auto-generated table';

-- --------------------------------------------------------

--
-- Struktur dari tabel `approval_flow_details`
--

CREATE TABLE `approval_flow_details` (
  `id` varchar(36) NOT NULL COMMENT 'Primary Key - UUID v4',
  `approval_flow_id` varchar(255) NOT NULL COMMENT 'UUID approval flow',
  `step_order` varchar(255) NOT NULL COMMENT 'Langkah Ke',
  `role_id` varchar(255) NOT NULL COMMENT 'Role yang Meng-approve',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Record creation timestamp',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'Last update timestamp'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Auto-generated table';

-- --------------------------------------------------------

--
-- Struktur dari tabel `leave_permissions`
--

CREATE TABLE `leave_permissions` (
  `id` varchar(36) NOT NULL COMMENT 'Primary Key - UUID v4',
  `user_id` varchar(255) NOT NULL COMMENT 'User',
  `office_id` varchar(255) NOT NULL COMMENT 'Office',
  `approval_flow_id` varchar(100) NOT NULL,
  `type` varchar(20) NOT NULL,
  `start_date_leave` date NOT NULL COMMENT 'Tanggal Awal',
  `end_date_leave` date NOT NULL COMMENT 'Tanggal Akhir',
  `description` text NOT NULL COMMENT 'Keterangan',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Record creation timestamp',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'Last update timestamp'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Auto-generated table';

-- --------------------------------------------------------

--
-- Struktur dari tabel `leave_permission_approvals`
--

CREATE TABLE `leave_permission_approvals` (
  `id` varchar(50) NOT NULL,
  `leave_permission_id` varchar(50) NOT NULL,
  `approval_flow_id` varchar(50) NOT NULL,
  `approval_flow_detail_id` varchar(50) NOT NULL,
  `step_order` varchar(10) NOT NULL,
  `role_id` varchar(50) NOT NULL,
  `office_id` varchar(50) NOT NULL,
  `status` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `status_set_by` varchar(50) NOT NULL,
  `status_set_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `offices`
--

CREATE TABLE `offices` (
  `id` varchar(36) NOT NULL COMMENT 'Primary Key - UUID v4',
  `office_name` varchar(255) NOT NULL COMMENT 'Nama Kantor',
  `office_telp` varchar(255) NOT NULL COMMENT 'Telp',
  `office_email` varchar(255) NOT NULL COMMENT 'Email',
  `office_address` text NOT NULL COMMENT 'Alamat',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Record creation timestamp',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'Last update timestamp'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Auto-generated table';

-- --------------------------------------------------------

--
-- Struktur dari tabel `presences`
--

CREATE TABLE `presences` (
  `id` varchar(36) NOT NULL COMMENT 'Primary Key - UUID v4',
  `user_id` varchar(255) NOT NULL COMMENT 'User',
  `working_time_id` varchar(255) NOT NULL COMMENT 'ID Jam Kerja',
  `working_time` varchar(255) NOT NULL COMMENT 'Jam datang/pulang dari jam kerja',
  `time_check` varchar(255) NOT NULL COMMENT 'Jam Datang/Pulang real saat absen',
  `tipe` varchar(255) NOT NULL COMMENT 'Datang atau Pulang',
  `office_id` varchar(255) NOT NULL COMMENT 'Office ID',
  `photo` varchar(255) NOT NULL COMMENT 'Foto Absen',
  `lat` varchar(255) NOT NULL COMMENT 'Latitude',
  `long` varchar(255) NOT NULL COMMENT 'Longtitude',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Record creation timestamp',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'Last update timestamp'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Auto-generated table';

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` varchar(36) NOT NULL COMMENT 'UUID primary key',
  `role_name` varchar(100) NOT NULL COMMENT 'Nama role (Admin, Manager, Staff, dll)',
  `role_akses` text NOT NULL COMMENT 'JSON array berisi page yang bisa diakses',
  `created_at` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Waktu pembuatan',
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'Waktu update terakhir'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel role dan akses menu';

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` varchar(36) NOT NULL COMMENT 'UUID primary key',
  `fullname` varchar(500) NOT NULL COMMENT 'Nama lengkap user',
  `username` varchar(500) NOT NULL COMMENT 'Username untuk login',
  `email` varchar(250) NOT NULL COMMENT 'Email user',
  `password` text NOT NULL COMMENT 'Password terenkripsi',
  `photo_profile` text DEFAULT NULL COMMENT 'Path foto profil user',
  `office_id` varchar(50) NOT NULL,
  `role_id` varchar(50) NOT NULL,
  `birth_date` date DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Waktu pembuatan akun'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel data pengguna';

-- --------------------------------------------------------

--
-- Struktur dari tabel `working_times`
--

CREATE TABLE `working_times` (
  `id` varchar(36) NOT NULL COMMENT 'Primary Key - UUID v4',
  `working_time_name` varchar(255) NOT NULL COMMENT 'Nama Jam Kerja',
  `time_start` time NOT NULL COMMENT 'Jam Mulai',
  `time_end` time NOT NULL COMMENT 'Jam Selesai',
  `office_ids` text NOT NULL COMMENT 'ID Kantor Kantor',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Record creation timestamp',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'Last update timestamp'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Auto-generated table';

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `approval_flows`
--
ALTER TABLE `approval_flows`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `approval_flow_details`
--
ALTER TABLE `approval_flow_details`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `leave_permissions`
--
ALTER TABLE `leave_permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `leave_permission_approvals`
--
ALTER TABLE `leave_permission_approvals`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `offices`
--
ALTER TABLE `offices`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `presences`
--
ALTER TABLE `presences`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_role_name` (`role_name`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_username` (`username`),
  ADD UNIQUE KEY `unique_email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_username` (`username`);

--
-- Indeks untuk tabel `working_times`
--
ALTER TABLE `working_times`
  ADD PRIMARY KEY (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
