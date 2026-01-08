CREATE DATABASE IF NOT EXISTS maido_db;
USE maido_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS pesan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    email VARCHAR(100),
    pesan TEXT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Hapus user lama jika ada, lalu tambah yang baru sesuai keinginanmu
DELETE FROM users WHERE username='admin';
INSERT INTO users (username, password) VALUES ('admin', 'admin123');