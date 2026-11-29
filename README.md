# Sistem Informasi Unit Kesehatan Sekolah (SI UKS)
### Ujian Pra PKL • PPLG 2026/2027 • SMK Telkom Banjarbaru
**Pengembangan Aplikasi Web Berbasis Laravel 12 & MySQL**

![Laravel 12](https://img.shields.io/badge/Laravel-12.x-red.svg?style=for-the-badge&logo=laravel)
![PHP 8.2](https://img.shields.io/badge/PHP-8.2.x-blue.svg?style=for-the-badge&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0-orange.svg?style=for-the-badge&logo=mysql)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC.svg?style=for-the-badge&logo=tailwind-css)

---

## 📋 Deskripsi Studi Kasus
Unit Kesehatan Sekolah (UKS) digunakan untuk memberikan pertolongan pertama dan pelayanan kesehatan dasar bagi siswa. Aplikasi ini mendigitalkan pencatatan kunjungan siswa, pemakaian dan stok obat, serta pelaporan rekapitulasi riwayat kesehatan siswa secara terintegrasi, transparan, dan akurat.

---

## 🎯 Capaian Rubrik Penilaian (Nilai Maksimal 100% + Semua Bonus)

### A. Fitur Wajib (Bobot 100%)
| No | Aspek Penilaian | Bobot | Status | Deskripsi |
|---|---|---|---|---|
| 1 | **Desain Database & Relasi** | 20% |  Selesai | Tabel `siswas`, `obats`, `kunjungans` dengan foreign key cascade & constraint |
| 2 | **CRUD Data Siswa** | 15% |  Selesai | Tambah, Lihat Profil + Riwayat, Ubah, Hapus Siswa |
| 3 | **CRUD Data Obat** | 15% |  Selesai | Tambah, Lihat Detail + Pemakaian, Ubah, Hapus Obat & P3K |
| 4 | **CRUD Data Kunjungan** | 20% |  Selesai | Penghubung Siswa (1:N) & Obat (N:1), otomatis kurangi/kembalikan stok |
| 5 | **Implementasi Laravel 12** | 20% |  Selesai | Full MVC, Migration, Eloquent ORM, Request Form Validation, Seeders |
| 6 | **UI/UX & Kerapian Tampilan** | 10% |  Selesai | Antarmuka modern, responsif desktop & mobile, notifikasi flash, modal konfirmasi |

### B. Fitur Nilai Tambahan / Bonus (+85 Poin)
| Fitur Bonus | Poin | Status | Implementasi |
|---|---|---|---|
| **Login & Logout** | +10 |  Aktif | Session-based Auth, CSRF protection, remember me |
| **Role Admin & User (Petugas)** | +10 |  Aktif | Middleware `RoleMiddleware`, hak akses terpisah, CRUD User oleh Admin |
| **Dashboard Statistik** | +15 |  Aktif | Kartu metrik, Chart.js tren 7 hari, top 5 obat terlaris, obat expired/menipis |
| **Upload Gambar Obat** | +10 |  Aktif | Upload foto kemasan, symbolic storage link, fallback SVG illustration |
| **Export PDF** | +10 |  Aktif | Surat Keterangan/Resep UKS (A5) & Laporan Rekapitulasi (A4) Kop Sekolah |
| **Export Excel** | +10 |  Aktif | Unduh CSV UTF-8 dengan BOM (kompatibel Microsoft Excel & Google Sheets) |
| **Pencarian & Filter Data** | +10 |  Aktif | Search multi-kolom, filter kelas, jurusan, jenis obat, status, rentang tanggal |
| **Repository GitHub yang Rapi** | +10 |  Aktif | Struktur file teratur, `.gitignore`, dokumentasi lengkap, automated tests |

---

## 🗄️ Struktur Basis Data & Relasi (Relational Schema)

```
+--------------------+        1 : N         +----------------------+        N : 1        +--------------------+
|       SISWA        | -------------------> |      KUNJUNGAN       | <------------------ |        OBAT        |
+--------------------+                      +----------------------+                     +--------------------+
| id (PK)            |                      | id (PK)              |                     | id (PK)            |
| nis (Unique)       |                      | siswa_id (FK)        |                     | kode_obat (Unique) |
| nama               |                      | obat_id (FK)         |                     | nama_obat          |
| jenis_kelamin      |                      | user_id (FK)         |                     | jenis_obat         |
| kelas              |                      | tanggal_kunjungan    |                     | stok               |
| jurusan            |                      | keluhan              |                     | satuan             |
| tanggal_lahir      |                      | diagnosa             |                     | tanggal_kadaluarsa |
| no_telepon         |                      | tindakan             |                     | deskripsi          |
| golongan_darah     |                      | jumlah_obat          |                     | indikasi           |
| alergi             |                      | keterangan_dosis     |                     | gambar             |
| alamat             |                      | status               |                     | timestamps         |
| timestamps         |                      | timestamps           |                     +--------------------+
+--------------------+                      +----------------------+
```

### Relasi Eloquent ORM:
- **Siswa** memiliki relasi `hasMany(Kunjungan::class)`
- **Obat** memiliki relasi `hasMany(Kunjungan::class)`
- **Kunjungan** memiliki relasi `belongsTo(Siswa::class)`, `belongsTo(Obat::class)`, dan `belongsTo(User::class)`

---

## 🔑 Akun Login Bawaan (Default Seeders)

Aplikasi telah dilengkapi tombol **Auto-Fill 1-Klik** di halaman login untuk mempermudah guru penguji / evaluator.

| Role Akses | Email Login | Password | Keterangan Hak Akses |
|---|---|---|---|
| **Administrator** | `admin@uks.sch.id` | `password` | Akses penuh seluruh modul + Manajemen Pengguna |
| **Petugas UKS** | `petugas@uks.sch.id` | `password` | Operasional harian: Catat Kunjungan, Siswa, Obat, & Cetak |
| **Petugas PMR** | `fauzi@uks.sch.id` | `password` | Anggota PMR Wira pembantu UKS |

---

## 🚀 Panduan Instalasi & Menjalankan Proyek

### 1. Kloning Repository
```bash
git clone <url-repository> uks26
cd uks26
```

### 2. Instalasi Dependensi
```bash
composer install
```

### 3. Konfigurasi Environment (`.env`)
Salin file `.env.example` ke `.env`:
```bash
cp .env.example .env
php artisan key:generate
```
Sesuaikan konfigurasi koneksi MySQL di `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uks26
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migrasi & Seeder Database
Jalankan migrasi tabel dan data awal realistis:
```bash
php artisan migrate:fresh --seed
```

### 5. Hubungkan Storage Publik
Untuk memastikan upload gambar obat dapat diakses secara publik:
```bash
php artisan storage:link
```

### 6. Jalankan Server Lokal
```bash
php artisan serve
```
Aplikasi dapat dibuka di browser melalui: `http://127.0.0.1:8000` atau via Laragon `http://uks26.test`.

---

## 🧪 Pengujian Otomatis (Automated Unit & Feature Testing)
Proyek ini dilengkapi test suite lengkap untuk memastikan kehandalan seluruh fungsionalitas:
```bash
php artisan test
```
Hasil pengujian: **10 passed (49 assertions)** mencakup otentikasi, otorisasi role, CRUD relasional siswa-obat-kunjungan, pemotongan & pengembalian otomatis stok obat, serta ekspor PDF/Excel.

---
Dikembangkan untuk **Pra PKL PPLG 2026/2027 • SMK Telkom Banjarbaru**.
