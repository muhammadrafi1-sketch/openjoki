CREATE DATABASE IF NOT EXISTS deltaforce_db;
USE deltaforce_db;

CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS pesanan (
    id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    nama_pemesan VARCHAR(100) NOT NULL,
    rank_awal VARCHAR(50) NOT NULL,
    rank_tujuan VARCHAR(50) NOT NULL,
    note TEXT,
    status VARCHAR(50) DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS riwayat_joki (
    id_riwayat INT AUTO_INCREMENT PRIMARY KEY,
    nama_pemesan VARCHAR(100) NOT NULL,
    rank_awal VARCHAR(50) NOT NULL,
    rank_tujuan VARCHAR(50) NOT NULL,
    note TEXT,
    tanggal_selesai DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tambahkan satu akun admin default
-- Username: admin, Password: adminpassword (kita hash menggunakan PASSWORD_DEFAULT di PHP, tapi untuk SQL mari kita buat akun user biasa dulu dan biarkan user mendaftar / membuat admin via database)
-- Mari buat admin dengan password ter-hash '$2y$10$8C5VszwH/tEa7d.H8iYtLefn07oP1pWwH2dXeP7iHj6/pIq7g93Kq' (yaitu "admin123")
INSERT INTO users (username, email, password, role) VALUES 
('admin', 'admin@deltaforce.com', '$2y$10$8C5VszwH/tEa7d.H8iYtLefn07oP1pWwH2dXeP7iHj6/pIq7g93Kq', 'admin')
ON DUPLICATE KEY UPDATE id_user=id_user;
