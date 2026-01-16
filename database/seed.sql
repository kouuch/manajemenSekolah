-- ============================================
-- Seed Data for Sistem Manajemen Sekolah
-- Run after schema.sql
-- ============================================

USE db_sekolah;

-- ============================================
-- GURU (Teachers)
-- ============================================
INSERT INTO guru (nip, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, telepon, email, status_kepegawaian, aktif) VALUES
('198501012010011001', 'Dr. Ahmad Sudirman, M.Pd', 'L', 'Jakarta', '1985-01-01', 'Jl. Pendidikan No. 1, Jakarta', '081234567890', 'ahmad.sudirman@sekolah.sch.id', 'PNS', TRUE),
('198703152011012002', 'Siti Nurhaliza, S.Pd', 'P', 'Bandung', '1987-03-15', 'Jl. Guru No. 2, Jakarta', '081234567891', 'siti.nurhaliza@sekolah.sch.id', 'PNS', TRUE),
('199001202015011003', 'Budi Santoso, S.Si', 'L', 'Surabaya', '1990-01-20', 'Jl. Ilmu No. 3, Bandung', '081234567892', 'budi.santoso@sekolah.sch.id', 'Honorer', TRUE),
('198805102012012004', 'Dewi Lestari, M.Hum', 'P', 'Yogyakarta', '1988-05-10', 'Jl. Bahasa No. 4, Jakarta', '081234567893', 'dewi.lestari@sekolah.sch.id', 'PNS', TRUE),
('199205152018011005', 'Rizki Pratama, S.Kom', 'L', 'Semarang', '1992-05-15', 'Jl. Teknologi No. 5, Surabaya', '081234567894', 'rizki.pratama@sekolah.sch.id', 'Honorer', TRUE),
('198612252009012006', 'Ani Wijayanti, S.Pd', 'P', 'Malang', '1986-12-25', 'Jl. Sains No. 6, Yogyakarta', '081234567895', 'ani.wijayanti@sekolah.sch.id', 'PNS', FALSE);

-- ============================================
-- KELAS (Classes)
-- ============================================
INSERT INTO kelas (nama, tingkat, jurusan, kapasitas, ruangan, wali_kelas_id, tahun_ajaran) VALUES
('X-A', 'X', 'IPA', 36, 'Gedung A Lt. 1', 1, '2025/2026'),
('X-B', 'X', 'IPA', 36, 'Gedung A Lt. 1', 2, '2025/2026'),
('X-C', 'X', 'IPS', 36, 'Gedung A Lt. 2', 3, '2025/2026'),
('XI-A', 'XI', 'IPA', 36, 'Gedung B Lt. 1', 4, '2025/2026'),
('XI-B', 'XI', 'IPA', 36, 'Gedung B Lt. 1', 5, '2025/2026'),
('XI-C', 'XI', 'IPS', 36, 'Gedung B Lt. 2', 6, '2025/2026'),
('XII-A', 'XII', 'IPA', 36, 'Gedung C Lt. 1', 1, '2025/2026'),
('XII-B', 'XII', 'IPA', 36, 'Gedung C Lt. 1', 2, '2025/2026'),
('XII-C', 'XII', 'IPS', 36, 'Gedung C Lt. 2', 3, '2025/2026');

-- ============================================
-- SISWA (Students)
-- ============================================
INSERT INTO siswa (nis, nisn, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, kelas_id, status) VALUES
('12345001', '0012345001', 'Ahmad Syarif', 'L', 'Jakarta', '2008-05-15', 'Jl. Merdeka No. 123, Jakarta Selatan', 7, 'Aktif'),
('12345002', '0012345002', 'Siti Aisyah', 'P', 'Bandung', '2008-08-20', 'Jl. Sudirman No. 45, Bandung', 7, 'Aktif'),
('12345003', '0012345003', 'Budi Prasetyo', 'L', 'Surabaya', '2008-03-10', 'Jl. Pahlawan No. 67, Surabaya', 8, 'Aktif'),
('12345004', '0012345004', 'Dewi Lestari', 'P', 'Yogyakarta', '2008-11-25', 'Jl. Malioboro No. 89, Yogyakarta', 7, 'Aktif'),
('12345005', '0012345005', 'Rizki Fadillah', 'L', 'Semarang', '2009-01-08', 'Jl. Pemuda No. 12, Semarang', 5, 'Aktif'),
('12345006', '0012345006', 'Andi Wijaya', 'L', 'Medan', '2010-07-30', 'Jl. Sisingamangaraja No. 34, Medan', 1, 'Aktif'),
('12345007', '0012345007', 'Nina Sari', 'P', 'Makassar', '2009-04-18', 'Jl. Pettarani No. 56, Makassar', 6, 'Aktif'),
('12345008', '0012345008', 'Eko Prasetyo', 'L', 'Palembang', '2010-09-22', 'Jl. Jendral Sudirman No. 78, Palembang', 2, 'Nonaktif');

-- ============================================
-- MATA PELAJARAN (Subjects)
-- ============================================
INSERT INTO mata_pelajaran (kode, nama, kategori, jam_per_minggu, deskripsi, aktif) VALUES
('MTK', 'Matematika', 'Umum', 6, 'Pelajaran matematika untuk semua tingkat', TRUE),
('BIN', 'Bahasa Indonesia', 'Umum', 4, 'Tata bahasa dan sastra Indonesia', TRUE),
('BIG', 'Bahasa Inggris', 'Umum', 4, 'English language and literature', TRUE),
('FIS', 'Fisika', 'Jurusan', 4, 'Ilmu fisika untuk jurusan IPA', TRUE),
('KIM', 'Kimia', 'Jurusan', 4, 'Ilmu kimia untuk jurusan IPA', TRUE),
('BIO', 'Biologi', 'Jurusan', 4, 'Ilmu biologi untuk jurusan IPA', TRUE),
('SEJ', 'Sejarah', 'Umum', 2, 'Sejarah Indonesia dan dunia', TRUE),
('PKN', 'PKN', 'Umum', 2, 'Pendidikan Kewarganegaraan', TRUE),
('TIK', 'TIK', 'Umum', 2, 'Teknologi Informasi dan Komunikasi', TRUE),
('PJK', 'Penjaskes', 'Ekstrakurikuler', 2, 'Pendidikan Jasmani dan Kesehatan', TRUE);

-- ============================================
-- GURU_MAPEL (Teacher-Subject Assignments)
-- ============================================
INSERT INTO guru_mapel (guru_id, mapel_id, tahun_ajaran) VALUES
(1, 1, '2025/2026'),  -- Dr. Ahmad -> Matematika
(2, 2, '2025/2026'),  -- Siti Nurhaliza -> Bahasa Indonesia
(3, 4, '2025/2026'),  -- Budi Santoso -> Fisika
(4, 3, '2025/2026'),  -- Dewi Lestari -> Bahasa Inggris
(5, 9, '2025/2026'),  -- Rizki Pratama -> TIK
(6, 5, '2025/2026');  -- Ani Wijayanti -> Kimia

-- ============================================
-- JADWAL (Schedule) - Sample for XII-A
-- ============================================
INSERT INTO jadwal (kelas_id, mapel_id, guru_id, hari, jam_mulai, jam_selesai, ruangan, tahun_ajaran) VALUES
-- Senin
(7, 1, 1, 'Senin', '07:45:00', '08:30:00', 'R. 201', '2025/2026'),
(7, 1, 1, 'Senin', '08:30:00', '09:15:00', 'R. 201', '2025/2026'),
(7, 4, 3, 'Senin', '09:30:00', '10:15:00', 'Lab Fisika', '2025/2026'),
(7, 4, 3, 'Senin', '10:15:00', '11:00:00', 'Lab Fisika', '2025/2026'),
-- Selasa
(7, 2, 2, 'Selasa', '07:00:00', '07:45:00', 'R. 201', '2025/2026'),
(7, 2, 2, 'Selasa', '07:45:00', '08:30:00', 'R. 201', '2025/2026'),
(7, 3, 4, 'Selasa', '08:30:00', '09:15:00', 'R. 201', '2025/2026'),
(7, 3, 4, 'Selasa', '09:30:00', '10:15:00', 'R. 201', '2025/2026'),
(7, 5, 6, 'Selasa', '10:15:00', '11:00:00', 'Lab Kimia', '2025/2026'),
-- Rabu
(7, 1, 1, 'Rabu', '07:00:00', '07:45:00', 'R. 201', '2025/2026'),
(7, 1, 1, 'Rabu', '07:45:00', '08:30:00', 'R. 201', '2025/2026'),
(7, 9, 5, 'Rabu', '10:15:00', '11:00:00', 'Lab Komputer', '2025/2026');

-- ============================================
-- ABSENSI (Attendance) - Sample for today
-- ============================================
INSERT INTO absensi (siswa_id, tanggal, status, keterangan, mapel_id) VALUES
(1, CURDATE(), 'H', NULL, NULL),
(2, CURDATE(), 'H', NULL, NULL),
(3, CURDATE(), 'I', 'Izin keluarga', NULL),
(4, CURDATE(), 'H', NULL, NULL),
(5, CURDATE(), 'H', NULL, NULL),
(6, CURDATE(), 'S', 'Sakit demam', NULL),
(7, CURDATE(), 'H', NULL, NULL),
(8, CURDATE(), 'A', NULL, NULL);

-- ============================================
-- POIN (Points - Achievements & Violations)
-- ============================================
INSERT INTO poin (siswa_id, tipe, jenis, deskripsi, kategori, poin, tanggal) VALUES
-- Prestasi
(1, 'Prestasi', 'Juara 1 Olimpiade Matematika', 'Olimpiade Matematika tingkat Provinsi', 'Provinsi', 25, '2026-01-10'),
(2, 'Prestasi', 'Juara 2 Lomba Debat', 'Lomba debat tingkat Kabupaten', 'Kabupaten', 15, '2026-01-08'),
(3, 'Prestasi', 'Juara 1 Basket Antar Sekolah', 'Turnamen basket antar SMA', 'Kabupaten', 20, '2026-01-05'),
-- Pelanggaran
(6, 'Pelanggaran', 'Terlambat masuk sekolah', 'Terlambat 15 menit', 'Ringan', -5, '2026-01-14'),
(7, 'Pelanggaran', 'Alpha tanpa keterangan', 'Tidak hadir tanpa keterangan', 'Sedang', -10, '2026-01-13'),
(8, 'Pelanggaran', 'Tidak memakai seragam lengkap', 'Tidak memakai dasi', 'Ringan', -5, '2026-01-12');
