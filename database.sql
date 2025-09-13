-- Script untuk membuat database dan tabel
-- Jalankan script ini di phpMyAdmin atau MySQL command line

-- 1. Membuat database
CREATE DATABASE IF NOT EXISTS cash_time_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 2. Menggunakan database yang baru dibuat
USE cash_time_db;

-- 3. Membuat tabel transactions
CREATE TABLE IF NOT EXISTS transactions (
    id INT(11) NOT NULL AUTO_INCREMENT,
    waktu DATETIME NOT NULL,
    cash DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_waktu (waktu),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Insert contoh data (opsional)
INSERT INTO transactions (waktu, cash) VALUES 
('2024-01-15 09:30:00', 50000.00),
('2024-01-15 14:20:00', 75000.00),
('2024-01-16 11:45:00', 120000.00),
('2024-01-16 16:15:00', 85000.00);

-- Menampilkan struktur tabel
DESCRIBE transactions;