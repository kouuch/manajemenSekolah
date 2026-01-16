# 🏫 Sistem Manajemen Sekolah (SIMAS)

[![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)](https://github.com/your-repo)
[![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4.svg)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1.svg)](https://mysql.com)

**Sistem Manajemen Sekolah (SIMAS)** adalah platform manajemen sekolah berbasis web yang modern dan responsif. Dirancang untuk memudahkan administrasi data master, penjadwalan, absensi, hingga pelaporan statistik yang komprehensif.

---

## 🚀 Fitur Utama

### 📊 Pusat Pelaporan (10+ Laporan)
- **Absensi Matriks**: Rekapitulasi kehadiran 1-31 hari dalam format grid.
- **Buku Induk Digital**: Data profil siswa lengkap per angkatan.
- **Stats Akademik**: Grafik trend kehadiran dan statistik demografi pelanggan.
- **Export Multi-Format**: Semua laporan mendukung cetak ke **PDF** dan download ke **Excel/CSV**.

### 👩‍🏫 Manajemen Data Master
- **Siswa & Guru**: Manajemen data lengkap dengan fitur upload foto dan pencarian cepat.
- **Kelas & Jurusan**: Pengaturan kapasitas, ruangan, dan wali kelas.
- **Mata Pelajaran**: Klasifikasi mapel berdasarkan kategori (Umum, Jurusan, Ekstrakurikuler).

### 📅 Sistem Penjadwalan
- **Conflict Prevention**: Sistem otomatis mendeteksi jadwal bentrok antara guru, ruangan, atau jam.
- **Quick Grid View**: Tampilan jadwal mingguan yang visual dan mudah dibaca.

### 📝 Presensi & Kedisiplinan
- **Absensi Harian & Mapel**: Pencatatan kehadiran siswa yang fleksibel.
- **Poin Prestasi & Pelanggaran**: Sistem tabungan poin untuk memantau perilaku siswa secara objektif.

---

## 🛠️ Tech Stack

- **Backend**: PHP 7.4+ (Vanilla with MVC-like Architecture)
- **Database**: MySQL / MariaDB
- **Frontend**: Vanilla JS, Lucide Icons, Chart.js
- **UI Design**: Modern Glassmorphism & Responsive Web Design
- **API Engine**: Custom REST-like API Router

---

## 🔧 Instalasi & Konfigurasi

### Prasyarat
- Laragon / XAMPP / LEMP Stack
- PHP 7.4 ke atas
- MySQL 5.7 atau MariaDB 10.2 ke atas

### Langkah-langkah
1. **Clone Proyek**:
   ```bash
   git clone https://github.com/your-username/manajemenSekolah.git
   ```
2. **Setup Database**:
   - Buat database baru bernama `db_sekolah`.
   - Impor file `database/schema.sql` ke database tersebut.
3. **Konfigurasi Aplikasi**:
   - Buka file `includes/config.php`.
   - Sesuaikan `DB_USER`, `DB_PASS`, dan `APP_URL` dengan lingkungan server Anda.
4. **Jalankan Aplikasi**:
   - Akses via browser: `http://localhost/manajemenSekolah`.
   - **Login Admin**: 
     - Username: `admin`
     - Password: `admin123`

---

## 📁 Struktur Direktori

```text
├── api/             # RESTful API Router
├── assets/          # CSS, JS, Images, & Fonts
├── controllers/     # Logika Bisnis (Backend Logic)
├── database/        # SQL Schema & Migrations
├── includes/        # Config, Header, Footer, & Database Singleton
├── models/          # Abstraksi Database (Base Model & CRUD)
├── pages/           # Tampilan Frontend (UI)
└── uploads/         # Direktori File Upload (Foto, dsb)
```

---

## 🤝 Kontribusi

Kontribusi selalu diterima! Jika Anda ingin meningkatkan fitur atau melaporkan bug, silakan buat *Pull Request* atau *Issue*.

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).

---

*Dikembangkan dengan ❤️ untuk kemajuan administrasi pendidikan.*
