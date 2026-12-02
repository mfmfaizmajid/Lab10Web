CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

-- Tabel users (Latihan 3 & Bab 6)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

-- Tabel kategori (Latihan Pengayaan D)
CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL
);

-- Tabel artikel (Tugas Integrasi Utama Bab 10)
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    kategori_id INT DEFAULT NULL,
    status ENUM('Draft', 'Published') DEFAULT 'Published',
    tag VARCHAR(150) DEFAULT '',
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);

INSERT INTO kategori (nama_kategori) VALUES ('Pemrograman Web'), ('Basis Data'), ('Jaringan Komputer');
INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES 
('Pengenalan PHP OOP', 1, 'Published', 'php,oop', 'Object-Oriented Programming memudahkan pengelolaan kode skala besar.'),
('Implementasi Prepared Statement MySQLi', 2, 'Published', 'mysql,security', 'Prepared statement mencegah celah keamanan SQL Injection.');
