<?php

namespace Database\Seeders;

use App\Models\Obat;
use Illuminate\Database\Seeder;

class ObatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $obats = [
            [
                'kode_obat' => 'OBT-001',
                'nama_obat' => 'Paracetamol 500mg',
                'jenis_obat' => 'Tablet',
                'stok' => 45,
                'satuan' => 'Tablet',
                'tanggal_kadaluarsa' => '2028-06-30',
                'deskripsi' => 'Obat penurun demam dan pereda nyeri ringan hingga sedang.',
                'indikasi' => 'Demam, sakit kepala, sakit gigi, pusing.',
                'gambar' => null,
            ],
            [
                'kode_obat' => 'OBT-002',
                'nama_obat' => 'Antasida Doen',
                'jenis_obat' => 'Tablet Kunyah',
                'stok' => 30,
                'satuan' => 'Tablet',
                'tanggal_kadaluarsa' => '2027-12-15',
                'deskripsi' => 'Meredakan gejala asam lambung berlebih, gastritis, dan tukak lambung.',
                'indikasi' => 'Sakit maag, perut kembung, nyeri ulu hati, mual.',
                'gambar' => null,
            ],
            [
                'kode_obat' => 'OBT-003',
                'nama_obat' => 'Betadine Antiseptic Solution 30ml',
                'jenis_obat' => 'Cairan Luar',
                'stok' => 8,
                'satuan' => 'Botol',
                'tanggal_kadaluarsa' => '2028-01-20',
                'deskripsi' => 'Povidone iodine 10% untuk mencegah infeksi pada luka lecet dan sayat.',
                'indikasi' => 'Pembersih dan pencegah infeksi luka jatuh/lecet.',
                'gambar' => null,
            ],
            [
                'kode_obat' => 'OBT-004',
                'nama_obat' => 'Minyak Kayu Putih Cap Lang 60ml',
                'jenis_obat' => 'Minyak Gosok',
                'stok' => 12,
                'satuan' => 'Botol',
                'tanggal_kadaluarsa' => '2029-03-10',
                'deskripsi' => 'Membantu menghangatkan tubuh, meredakan masuk angin dan gatal gigitan serangga.',
                'indikasi' => 'Masuk angin, perut kembung, mual, pusing.',
                'gambar' => null,
            ],
            [
                'kode_obat' => 'OBT-005',
                'nama_obat' => 'Hansaplast Plester Luka',
                'jenis_obat' => 'P3K / Alat Medis',
                'stok' => 85,
                'satuan' => 'Pcs',
                'tanggal_kadaluarsa' => '2029-12-31',
                'deskripsi' => 'Plester penutup luka steril dengan bantalan anti lengket.',
                'indikasi' => 'Melindungi luka kecil dari kotoran dan bakteri.',
                'gambar' => null,
            ],
            [
                'kode_obat' => 'OBT-006',
                'nama_obat' => 'Oralit Sachet',
                'jenis_obat' => 'Serbuk Larut',
                'stok' => 25,
                'satuan' => 'Sachet',
                'tanggal_kadaluarsa' => '2027-08-14',
                'deskripsi' => 'Larutan pengganti cairan tubuh dan elektrolit pada dehidrasi atau diare.',
                'indikasi' => 'Diare, muntah-muntah, dehidrasi lemas.',
                'gambar' => null,
            ],
            [
                'kode_obat' => 'OBT-007',
                'nama_obat' => 'Promag Suspensi Sachet',
                'jenis_obat' => 'Cair / Sirup',
                'stok' => 20,
                'satuan' => 'Sachet',
                'tanggal_kadaluarsa' => '2028-04-18',
                'deskripsi' => 'Meredakan sakit lambung dengan cepat.',
                'indikasi' => 'Asam lambung naik, perut perih melilit.',
                'gambar' => null,
            ],
            [
                'kode_obat' => 'OBT-008',
                'nama_obat' => 'Kasa Steril Husada 16x16',
                'jenis_obat' => 'P3K / Alat Medis',
                'stok' => 4,
                'satuan' => 'Kotak',
                'tanggal_kadaluarsa' => '2030-01-01',
                'deskripsi' => 'Kain kasa steril untuk membalut dan membersihkan luka terbuka.',
                'indikasi' => 'Balut luka, kompres luka.',
                'gambar' => null,
            ],
            [
                'kode_obat' => 'OBT-009',
                'nama_obat' => 'Tolak Angin Cair',
                'jenis_obat' => 'Herbal Cair',
                'stok' => 3,
                'satuan' => 'Sachet',
                'tanggal_kadaluarsa' => '2027-10-25',
                'deskripsi' => 'Obat herbal terstandar untuk gejala masuk angin.',
                'indikasi' => 'Masuk angin, meriang, perut mual.',
                'gambar' => null,
            ],
        ];

        foreach ($obats as $obat) {
            Obat::create($obat);
        }
    }
}
