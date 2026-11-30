<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class KunjunganSeeder extends Seeder
{
    public function run(): void
    {
        $ahmad = Siswa::where('nama', 'Ahmad Fauzan')->first();
        $rizky = Siswa::where('nama', 'Rizky Pratama')->first();
        $dinda = Siswa::where('nama', 'Dinda Putri')->first();

        $paracetamol = Obat::where('nama_obat', 'Paracetamol')->first();
        $antasida = Obat::where('nama_obat', 'Antasida')->first();
        $plester = Obat::where('nama_obat', 'Plester Luka')->first();

        $kunjungans = [
            [
                'siswa_id' => $ahmad->id,
                'obat_id' => $paracetamol->id,
                'tanggal_kunjungan' => Carbon::today()->subDays(2)->setHour(9)->setMinute(15),
                'keluhan' => 'Demam ringan dan pusing setelah upacara.',
                'jumlah_obat' => 1,
            ],
            [
                'siswa_id' => $dinda->id,
                'obat_id' => $antasida->id,
                'tanggal_kunjungan' => Carbon::today()->subDays(1)->setHour(10)->setMinute(30),
                'keluhan' => 'Perut perih dan mual karena belum sarapan.',
                'jumlah_obat' => 1,
            ],
            [
                'siswa_id' => $rizky->id,
                'obat_id' => $plester->id,
                'tanggal_kunjungan' => Carbon::today()->setHour(11)->setMinute(10),
                'keluhan' => 'Jari tergores saat praktik pelajaran.',
                'jumlah_obat' => 2,
            ],
        ];

        foreach ($kunjungans as $kunjungan) {
            Kunjungan::create($kunjungan);
        }
    }
}
