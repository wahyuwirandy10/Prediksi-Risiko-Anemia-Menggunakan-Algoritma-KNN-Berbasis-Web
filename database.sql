-- ============================================================
-- Database: anemia_db
-- Skripsi: Prediksi Risiko Penyakit Anemia - KNN Berbasis Web
-- ============================================================

CREATE DATABASE IF NOT EXISTS anemia_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE anemia_db;

-- -----------------------------------------------
-- Tabel: users
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    umur INT NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    avatar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- -----------------------------------------------
-- Tabel: prediksi (riwayat prediksi)
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS prediksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    gender TINYINT(1) NOT NULL COMMENT '0=Perempuan, 1=Laki-laki',
    hemoglobin DECIMAL(5,2) NOT NULL,
    mch DECIMAL(5,2) NOT NULL,
    mchc DECIMAL(5,2) NOT NULL,
    mcv DECIMAL(5,2) NOT NULL,
    hasil TINYINT(1) NOT NULL COMMENT '0=Tidak Anemia, 1=Anemia',
    hasil_label VARCHAR(30) NOT NULL,
    probabilitas_anemia DECIMAL(5,2) NOT NULL,
    probabilitas_normal DECIMAL(5,2) NOT NULL,
    tingkat_risiko VARCHAR(30) NOT NULL,
    interpretasi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- -----------------------------------------------
-- Insert admin default
-- -----------------------------------------------
INSERT INTO users (nama, username, email, password, umur, role)
VALUES ('Administrator', 'admin', 'admin@anemia.ac.id', MD5('admin123'), 25, 'admin')
ON DUPLICATE KEY UPDATE id=id;

-- -----------------------------------------------
-- Insert sample users for testing
-- -----------------------------------------------
INSERT INTO users (nama, username, email, password, umur, role) VALUES
('Budi Santoso', 'budi', 'budi@email.com', MD5('password123'), 22, 'user'),
('Siti Rahayu', 'siti', 'siti@email.com', MD5('password123'), 20, 'user')
ON DUPLICATE KEY UPDATE id=id;
