# DESIGN.md — Sistem Informasi UKS

## Identitas & Mode Produk
Aplikasi operasional harian untuk petugas Unit Kesehatan Sekolah (UKS). Prioritas utama adalah keterbacaan cepat, ketepatan data siswa/obat/kunjungan, dan hirarki visual yang tenang tanpa dekorasi yang mengganggu.

## Palet Warna (Maksimal 2 Warna Inti + 1 Aksen)
- **Permukaan & Netral**:
  - Canvas halaman: `#F8FAFC` (`bg-slate-50`)
  - Permukaan kartu & panel: `#FFFFFF` dengan garis tepi `1px solid #E2E8F0` (`border-slate-200`)
  - Teks utama: `#0F172A` (`text-slate-900`), teks sekunder: `#475569` (`text-slate-600`)
- **Warna Inti Brand (SigapUKS)**:
  - Biru Medis Sigap: `#005A8D` (`hover: #004670`, tint `#E6F2F8`) untuk tombol aksi utama, indikator aktif, dan aksen grafik.
  - Hijau Daun UKS: `#48A800` (tint `#EEF8E6`) untuk aksen sekunder brand, tombol laporan, dan status sehat/aman.
- **Warna Semantik (Hanya untuk status nyata)**:
  - Hijau (`emerald-600`): stok aman, status *Kembali ke Kelas*, notifikasi berhasil.
  - Kuning/Amber (`amber-600`): stok menipis, status *Istirahat di UKS*.
  - Merah (`rose-600`): stok habis, status *Pulang* / *Dirujuk*, aksi hapus, pesan error.

## Tipografi
- **UI & Heading**: `Plus Jakarta Sans` — bersih dan mudah dipindai pada tabel dan formulir.
- **Angka & Kode**: `tabular-nums` untuk semua metrik, tanggal, dan stok; `JetBrains Mono` khusus untuk NIS, nomor surat, dan kode data.

## Skala Radius & Elevasi
- Kartu & modal: `rounded-xl` (12px)
- Tombol, input, item navigasi: `rounded-lg` (8px)
- Badge status: `rounded-md` (6px)
- **Elevasi**: Kartu di halaman duduk rata (*flat*) dengan border `border-slate-200`. Bayangan (`shadow-lg`/`shadow-xl`) hanya dipakai pada elemen melayang (modal, dropdown profil, toast notifikasi).

## Aturan Anti-Slop
1. **Tanpa gradasi dekoratif & tanpa orb blur** di hero atau sidebar.
2. **Glassmorphism maksimal 1 elemen**: hanya kartu autentikasi di halaman Login/Sign Up yang berada di atas foto ruangan UKS. Navbar, sidebar, dan kartu dashboard menggunakan permukaan solid.
3. **Tanpa grafik/sparkline palsu**: setiap angka dan grafik di dashboard harus berasal dari data nyata, bukan kurva SVG dekoratif.
4. **Copywriting langsung**: tidak ada kalimat basa-basi AI. Setiap label dan subjudul menyampaikan informasi operasional nyata.
5. **Komentar kode bersih**: hapus komentar pemisah bergaris (`====`), komentar yang mengulang kode yang sudah jelas, dan komentar narasi langkah demi langkah. Pertahankan hanya komentar yang menjelaskan aturan bisnis atau batasan teknis.
