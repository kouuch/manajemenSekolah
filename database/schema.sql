-- ============================================
-- Database Schema for Sistem Manajemen Sekolah
-- MySQL 5.7+ / MariaDB 10.2+
-- ============================================

-- Create database if not exists
CREATE DATABASE IF NOT EXISTS db_sekolah 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

USE db_sekolah;

-- ============================================
-- CORE TABLES
-- ============================================

-- Guru (Teachers) - Create first since referenced by kelas
CREATE TABLE IF NOT EXISTS guru (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nip VARCHAR(30) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    alamat TEXT,
    telepon VARCHAR(20),
    email VARCHAR(100),
    foto VARCHAR(255),
    status_kepegawaian ENUM('PNS', 'Honorer', 'Kontrak') DEFAULT 'Honorer',
    aktif BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_guru_status (status_kepegawaian),
    INDEX idx_guru_aktif (aktif)
) ENGINE=InnoDB;

-- Kelas (Classes)
CREATE TABLE IF NOT EXISTS kelas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(20) NOT NULL,
    tingkat ENUM('X', 'XI', 'XII') NOT NULL,
    jurusan ENUM('IPA', 'IPS', 'Bahasa') NOT NULL,
    kapasitas INT DEFAULT 36,
    ruangan VARCHAR(50),
    wali_kelas_id INT,
    tahun_ajaran VARCHAR(10) NOT NULL DEFAULT '2025/2026',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_kelas_tingkat (tingkat),
    INDEX idx_kelas_tahun (tahun_ajaran),
    FOREIGN KEY (wali_kelas_id) REFERENCES guru(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Siswa (Students)
CREATE TABLE IF NOT EXISTS siswa (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nis VARCHAR(20) UNIQUE NOT NULL,
    nisn VARCHAR(20) UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    alamat TEXT,
    telepon VARCHAR(20),
    email VARCHAR(100),
    foto VARCHAR(255),
    kelas_id INT,
    status ENUM('Aktif', 'Nonaktif', 'Lulus', 'Pindah') DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_siswa_kelas (kelas_id),
    INDEX idx_siswa_status (status),
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Mata Pelajaran (Subjects)
CREATE TABLE IF NOT EXISTS mata_pelajaran (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kode VARCHAR(10) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    kategori ENUM('Umum', 'Jurusan', 'Ekstrakurikuler') DEFAULT 'Umum',
    jam_per_minggu INT DEFAULT 2,
    deskripsi TEXT,
    aktif BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_mapel_kategori (kategori)
) ENGINE=InnoDB;

-- Guru-Mapel Junction (Teacher-Subject Assignments)
CREATE TABLE IF NOT EXISTS guru_mapel (
    id INT PRIMARY KEY AUTO_INCREMENT,
    guru_id INT NOT NULL,
    mapel_id INT NOT NULL,
    tahun_ajaran VARCHAR(10) NOT NULL DEFAULT '2025/2026',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (guru_id) REFERENCES guru(id) ON DELETE CASCADE,
    FOREIGN KEY (mapel_id) REFERENCES mata_pelajaran(id) ON DELETE CASCADE,
    UNIQUE KEY unique_guru_mapel (guru_id, mapel_id, tahun_ajaran)
) ENGINE=InnoDB;

-- ============================================
-- OPERATIONAL TABLES
-- ============================================

-- Absensi (Attendance)
CREATE TABLE IF NOT EXISTS absensi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    siswa_id INT NOT NULL,
    tanggal DATE NOT NULL,
    status ENUM('H', 'S', 'I', 'A', 'T') NOT NULL COMMENT 'H=Hadir, S=Sakit, I=Izin, A=Alpha, T=Terlambat',
    keterangan TEXT,
    mapel_id INT COMMENT 'NULL means daily attendance',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_absensi_tanggal (tanggal),
    INDEX idx_absensi_siswa (siswa_id),
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
    FOREIGN KEY (mapel_id) REFERENCES mata_pelajaran(id) ON DELETE SET NULL,
    UNIQUE KEY unique_absensi (siswa_id, tanggal, mapel_id)
) ENGINE=InnoDB;

-- Jadwal (Schedule)
CREATE TABLE IF NOT EXISTS jadwal (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kelas_id INT NOT NULL,
    mapel_id INT NOT NULL,
    guru_id INT NOT NULL,
    hari ENUM('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu') NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    ruangan VARCHAR(50),
    tahun_ajaran VARCHAR(10) NOT NULL DEFAULT '2025/2026',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_jadwal_kelas (kelas_id),
    INDEX idx_jadwal_hari (hari),
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE,
    FOREIGN KEY (mapel_id) REFERENCES mata_pelajaran(id) ON DELETE CASCADE,
    FOREIGN KEY (guru_id) REFERENCES guru(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Poin (Student Points - Achievements & Violations)
CREATE TABLE IF NOT EXISTS poin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    siswa_id INT NOT NULL,
    tipe ENUM('Prestasi', 'Pelanggaran') NOT NULL,
    jenis VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    kategori VARCHAR(50) COMMENT 'Tingkat for Prestasi, Kategori for Pelanggaran',
    poin INT NOT NULL COMMENT 'Positive for achievement, negative for violation',
    tanggal DATE NOT NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_poin_siswa (siswa_id),
    INDEX idx_poin_tipe (tipe),
    INDEX idx_poin_tanggal (tanggal),
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- AUTHENTICATION TABLE
-- ============================================

-- Users (System Users)
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'guru', 'staff') DEFAULT 'staff',
    guru_id INT COMMENT 'Link to guru table if user is a teacher',
    aktif BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_role (role),
    FOREIGN KEY (guru_id) REFERENCES guru(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- Create default admin user (password: admin123)
-- ============================================
INSERT INTO users (username, password, nama, email, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@sekolah.sch.id', 'admin')
ON DUPLICATE KEY UPDATE username = username;
