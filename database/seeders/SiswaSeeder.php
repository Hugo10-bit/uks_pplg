<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $siswas = [
            [
                'nis' => '20261001',
                'nama' => 'Muhammad Rizky Pratama',
                'jenis_kelamin' => 'Laki-laki',
                'kelas' => 'X PPLG 1',
                'jurusan' => 'Pengembangan Perangkat Lunak dan Gim',
                'tanggal_lahir' => '2009-04-12',
                'no_telepon' => '081234567801',
                'golongan_darah' => 'O',
                'alergi' => 'Tidak Ada',
                'alamat' => 'Jl. Pangeran Suriansyah No. 12, Banjarbaru',
            ],
            [
                'nis' => '20261002',
                'nama' => 'Aisyah Putri Rahmadani',
                'jenis_kelamin' => 'Perempuan',
                'kelas' => 'X PPLG 2',
                'jurusan' => 'Pengembangan Perangkat Lunak dan Gim',
                'tanggal_lahir' => '2009-07-25',
                'no_telepon' => '081234567802',
                'golongan_darah' => 'A',
                'alergi' => 'Alergi Dingin (Asma ringan)',
                'alamat' => 'Jl. Mistar Cokrokusumo No. 45, Banjarbaru',
            ],
            [
                'nis' => '20261003',
                'nama' => 'Bagus Arya Saputra',
                'jenis_kelamin' => 'Laki-laki',
                'kelas' => 'XI TJKT 1',
                'jurusan' => 'Teknik Jaringan Komputer dan Telekomunikasi',
                'tanggal_lahir' => '2008-01-18',
                'no_telepon' => '081234567803',
                'golongan_darah' => 'B',
                'alergi' => 'Alergi Paracetamol',
                'alamat' => 'Komplek Bumi Cahaya Bintang No. 8',
            ],
            [
                'nis' => '20261004',
                'nama' => 'Nabila Zahra Amanda',
                'jenis_kelamin' => 'Perempuan',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'Pengembangan Perangkat Lunak dan Gim',
                'tanggal_lahir' => '2008-11-05',
                'no_telepon' => '081234567804',
                'golongan_darah' => 'AB',
                'alergi' => 'Tidak Ada',
                'alamat' => 'Jl. Karang Anyar 1 No. 20, Loktabat Utara',
            ],
            [
                'nis' => '20261005',
                'nama' => 'Dimas Wahyu Ramadhan',
                'jenis_kelamin' => 'Laki-laki',
                'kelas' => 'XII DKV 2',
                'jurusan' => 'Desain Komunikasi Visual',
                'tanggal_lahir' => '2007-09-14',
                'no_telepon' => '081234567805',
                'golongan_darah' => 'O',
                'alergi' => 'Alergi Udang/Seafood',
                'alamat' => 'Jl. RO Ulin No. 99, Banjarbaru Selatan',
            ],
            [
                'nis' => '20261006',
                'nama' => 'Citra Lestari',
                'jenis_kelamin' => 'Perempuan',
                'kelas' => 'X ANIMASI 1',
                'jurusan' => 'Animasi',
                'tanggal_lahir' => '2009-02-28',
                'no_telepon' => '081234567806',
                'golongan_darah' => 'B',
                'alergi' => 'Tidak Ada',
                'alamat' => 'Jl. A. Yani Km. 33, Loktabat Selatan',
            ],
            [
                'nis' => '20261007',
                'nama' => 'Fajar Sidik Permana',
                'jenis_kelamin' => 'Laki-laki',
                'kelas' => 'XI TJKT 2',
                'jurusan' => 'Teknik Jaringan Komputer dan Telekomunikasi',
                'tanggal_lahir' => '2008-06-30',
                'no_telepon' => '081234567807',
                'golongan_darah' => 'A',
                'alergi' => 'Tidak Ada',
                'alamat' => 'Jl. Trikora Komplek Griya Utama No. 14',
            ],
            [
                'nis' => '20261008',
                'nama' => 'Tiara Maharani',
                'jenis_kelamin' => 'Perempuan',
                'kelas' => 'XII PPLG 2',
                'jurusan' => 'Pengembangan Perangkat Lunak dan Gim',
                'tanggal_lahir' => '2007-12-10',
                'no_telepon' => '081234567808',
                'golongan_darah' => 'O',
                'alergi' => 'Alergi Debu',
                'alamat' => 'Jl. Panglima Batur Barat No. 56',
            ],
        ];

        foreach ($siswas as $siswa) {
            Siswa::create($siswa);
        }
    }
}
