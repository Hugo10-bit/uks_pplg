# SigapUKS — Sistem Informasi Unit Kesehatan Sekolah

Aplikasi web pengelolaan data kunjungan siswa dan persediaan obat Unit Kesehatan Sekolah (UKS) berbasis **Laravel 12** dan **MySQL** (`uks_pplg`).

- **Live Demo:** https://sigapuks.vercel.app
- **Repository:** https://github.com/Hugo10-bit/uks_pplg

---

## Deskripsi

SigapUKS mendigitalkan pencatatan kunjungan siswa ke UKS, pemantauan stok dan tanggal kadaluarsa obat/P3K, serta rekapitulasi laporan secara terintegrasi. Setiap transaksi kunjungan otomatis mengurangi stok obat, dan penghapusan atau perubahan kunjungan otomatis mengembalikan/menyesuaikan stok.

---

## Fitur Utama

### Fitur Wajib
- **CRUD Siswa**: Tambah, tampil, detail riwayat kunjungan, ubah, dan hapus data siswa.
- **CRUD Obat & P3K**: Tambah, tampil, detail riwayat pemakaian, ubah, dan hapus data obat.
- **CRUD Kunjungan**: Pencatatan kunjungan siswa dengan relasi ke tabel `siswa` dan `obat`, disertai pengurangan dan pengembalian stok otomatis.

### Fitur Tambahan
- **Login, Sign Up, Lupa Password, dan Logout** berbasis sesi dengan proteksi CSRF.
- **Multi-Role (`admin` dan `petugas`)** dengan middleware khusus (`RoleMiddleware`) serta manajemen pengguna untuk Admin.
- **Dashboard Statistik**: Ringkasan kunjungan hari ini/bulan ini, total siswa & obat, grafik tren kunjungan 7 hari terakhir, distribusi kategori obat, daftar obat paling sering digunakan, dan kalender real-time.
- **Upload Foto Obat** dengan validasi tipe gambar dan batas ukuran maksimal 2 MB.
- **Export PDF** untuk surat keterangan kunjungan dan laporan rekapitulasi periode.
- **Export Excel (CSV UTF-8)** untuk data siswa, obat, kunjungan, dan laporan.
- **Pencarian & Filter Data** otomatis di seluruh halaman daftar dengan indikator *Data tidak ditemukan*.
- **Audit Log & Cek Integritas Kode**: Pencatatan aktivitas perubahan data (`storage/logs/audit.log`) serta perintah `php artisan app:cek-perubahan` untuk mendeteksi perubahan file kode melalui SHA-256 dan riwayat Git.

---

## Struktur Database (`uks_pplg`)

```text
+---------------+        1 : N        +-------------------+        N : 1        +--------------------+
|     siswa     | ------------------> |     kunjungan     | <------------------ |        obat        |
+---------------+                     +-------------------+                     +--------------------+
| id (PK)       |                     | id (PK)           |                     | id (PK)            |
| nama          |                     | siswa_id (FK)     |                     | nama_obat          |
| kelas         |                     | obat_id (FK)      |                     | kategori           |
| jurusan       |                     | tanggal_kunjungan |                     | jumlah_stok        |
| jenis_kelamin |                     | keluhan           |                     | satuan             |
| no_hp         |                     | jumlah_obat       |                     | tanggal_kadaluarsa |
| created_at    |                     | created_at        |                     | gambar (nullable)  |
| updated_at    |                     | updated_at        |                     | created_at         |
+---------------+                     +-------------------+                     | updated_at         |
                                                                                +--------------------+
```

### Relasi Eloquent ORM
- `Siswa::kunjungans()` → `hasMany(Kunjungan::class, 'siswa_id')`
- `Obat::kunjungans()` → `hasMany(Kunjungan::class, 'obat_id')`
- `Kunjungan::siswa()` → `belongsTo(Siswa::class, 'siswa_id')`
- `Kunjungan::obat()` → `belongsTo(Obat::class, 'obat_id')`

---

## Data Awal (Seeder)

### Akun Login
| Role | Nama Pengguna | Email | Password |
|---|---|---|---|
| Admin | `Administrator UKS` | `admin@uks.sch.id` | `password` |
| Petugas | `Ns. Dewi Anggraini, S.Kep` | `petugas@uks.sch.id` | `password` |
| Petugas | `Ahmad Fauzi (PMR Wira)` | `fauzi@uks.sch.id` | `password` |

### Data Siswa
| Nama | Kelas | Jurusan |
|---|---|---|
| Ahmad Fauzan | XI PPLG 1 | PPLG |
| Rizky Pratama | XI PPLG 2 | PPLG |
| Dinda Putri | XI PPLG 1 | PPLG |

### Data Obat
| Nama Obat | Kategori | Jumlah Stok | Satuan |
|---|---|---|---|
| Paracetamol | Obat Demam | 50 | tablet |
| Antasida | Obat Maag | 30 | tablet |
| Plester Luka | Perlengkapan P3K | 100 | pcs |

---

## Instalasi Lokal

1. **Clone repository**
   ```bash
   git clone https://github.com/Hugo10-bit/uks_pplg.git
   cd uks_pplg
   ```

2. **Install dependensi**
   ```bash
   composer install
   ```

3. **Konfigurasi `.env`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan koneksi database MySQL pada `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=uks_pplg
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Migrasi, Seeder, dan Storage Link**
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

5. **Jalankan Server**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://127.0.0.1:8000`.

---

## Pengujian & Verifikasi

```bash
php artisan test
php artisan app:cek-perubahan
```
