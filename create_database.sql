-- Script untuk membuat database pendaftaran_ekstra
-- Jalankan di phpMyAdmin atau MySQL console

-- Hapus database jika sudah ada (hati-hati, ini akan menghapus semua data!)
DROP DATABASE IF EXISTS pendaftaran_ekstra;

-- Buat database baru
CREATE DATABASE pendaftaran_ekstra CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Gunakan database
USE pendaftaran_ekstra;

-- Tampilkan konfirmasi
SELECT 'Database pendaftaran_ekstra berhasil dibuat!' AS status;
