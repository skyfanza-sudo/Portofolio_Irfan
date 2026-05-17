-- =============================================
-- DATABASE: db_portfolio_irfan
-- =============================================
CREATE DATABASE IF NOT EXISTS db_portfolio_irfan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_portfolio_irfan;

-- Table: admin
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(150) NOT NULL,
    role ENUM('admin','user') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table: users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(150) NOT NULL,
    email VARCHAR(150),
    role ENUM('admin','user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table: jenis (Level - TK, SD, SMP, dst)
CREATE TABLE IF NOT EXISTS jenis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_level VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table: produk (Studies)
CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(200) NOT NULL,
    idlevel INT NOT NULL,
    sekolah VARCHAR(255),
    keterangan TEXT,
    tahun_lulus YEAR,
    foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idlevel) REFERENCES jenis(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- DEFAULT DATA
-- =============================================

-- Admin default (password: admin123)
INSERT INTO admin (username, password, nama, role) VALUES
('admin', MD5('admin123'), 'Administrator', 'admin');

-- Users default (password: user123)
INSERT INTO users (username, password, nama, email, role) VALUES
('irfan_mardiansyah', MD5('user123'), 'Irfan Mardiansyah', 'irfan_mardiansyah@email.com', 'user');

-- Jenis (Level) data
INSERT INTO jenis (nama_level) VALUES
('TK'),
('SD'),
('SMP'),
('SMA'),
('SMK'),
('D3'),
('S1'),
('S2'),
('Kursus / Pelatihan');

-- Produk (Studies) data
INSERT INTO produk (nama, idlevel, sekolah, keterangan, tahun_lulus, foto) VALUES
('TK Pertiwi', 1, 'TK Pertiwi', 'Taman Kanak-kanak Pertiwi, tempat awal belajar dan bermain.', 2013, 'tk.jpg'),
('SDN Mekarjaya 22', 2, 'SDN Mekarjaya 22 Depok Sukmajaya', 'Sekolah Dasar Mekarjaya 22 Depok Sukmajaya, fondasi pendidikan dasar.', 2019, 'sd.jpg'),
('MTs AL Islamiyah AL Marzukiyah', 3, 'MTs AL Islamiyah AL Marzukiyah', 'Sekolah Menengah Pertama Yasma Depok.', 2022, 'smp.jpg'),
('SMK IT Raflesia Depok', 5, 'SMK IT Raflesia Depok', 'Sekolah Menengah Kejuruan IT Raflesia, jurusan RPL.', 2021, 'smk.jpg'),
('STT Nurul Fikri', 6, 'STT Nurul Fikri', 'Program Studi Sistem Informasi, STT Nurul Fikri Depok.', 2024, 'kuliah.jpg');