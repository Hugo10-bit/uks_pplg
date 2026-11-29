<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class KunjunganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $petugas = User::where('role', 'petugas')->first();

        $siswa1 = Siswa::where('nis', '20261001')->first();
        $siswa2 = Siswa::where('nis', '20261002')->first();
        $siswa3 = Siswa::where('nis', '20261003')->first();
        $siswa4 = Siswa::where('nis', '20261004')->first();
        $siswa5 = Siswa::where('nis', '20261005')->first();
        $siswa6 = Siswa::where('nis', '20261006')->first();

        $obatParacetamol = Obat::where('kode_obat', 'OBT-001')->first();
        $obatAntasida = Obat::where('kode_obat', 'OBT-002')->first();
        $obatBetadine = Obat::where('kode_obat', 'OBT-003')->first();
        $obatMinyak = Obat::where('kode_obat', 'OBT-004')->first();
        $obatHansaplast = Obat::where('kode_obat', 'OBT-005')->first();
        $obatPromag = Obat::where('kode_obat', 'OBT-007')->first();
        $obatTolakAngin = Obat::where('kode_obat', 'OBT-009')->first();

        $kunjungans = [
            [
                'siswa_id' => $siswa1->id,
                'obat_id' => $obatParacetamol->id,
                'user_id' => $petugas->id,
                'tanggal_kunjungan' => Carbon::today()->subDays(2)->setHour(9)->setMinute(15),
                'keluhan' => 'Kepala pusing dan badan meriang setelah upacara bendera.',
                'diagnosa' => 'Cephalgia / Sakit Kepala Kelelahan',
                'tindakan' => 'Istirahat di tempat tidur UKS, kompres air hangat, minum air putih hangat dan diberi paracetamol.',
                'jumlah_obat' => 1,
                'keterangan_dosis' => '1 tablet setelah istirahat',
                'status' => 'Kembali ke Kelas',
            ],
            [
                'siswa_id' => $siswa2->id,
                'obat_id' => $obatAntasida->id,
                'user_id' => $petugas->id,
                'tanggal_kunjungan' => Carbon::today()->subDays(1)->setHour(10)->setMinute(30),
                'keluhan' => 'Perut perih dan mual karena belum sarapan pagi.',
                'diagnosa' => 'Gastritis Akut (Maag)',
                'tindakan' => 'Diberikan biskuit dan air hangat, lalu diberi antasida kunyah.',
                'jumlah_obat' => 1,
                'keterangan_dosis' => '1 tablet dikunyah sebelum makan/sekarang',
                'status' => 'Kembali ke Kelas',
            ],
            [
                'siswa_id' => $siswa3->id,
                'obat_id' => $obatBetadine->id,
                'user_id' => $admin->id,
                'tanggal_kunjungan' => Carbon::today()->subDays(1)->setHour(11)->setMinute(45),
                'keluhan' => 'Lutut dan siku lecet berdarah karena jatuh tersandung saat lari olahraga.',
                'diagnosa' => 'Vulnus Excoriatum (Luka Lecet)',
                'tindakan' => 'Luka dibersihkan dengan NaCl/air steril, diolesi antiseptik betadine, ditutup perban steril.',
                'jumlah_obat' => 1,
                'keterangan_dosis' => 'Dioleskan secukupnya pada area luka',
                'status' => 'Kembali ke Kelas',
            ],
            [
                'siswa_id' => $siswa4->id,
                'obat_id' => $obatMinyak->id,
                'user_id' => $petugas->id,
                'tanggal_kunjungan' => Carbon::today()->setHour(8)->setMinute(20),
                'keluhan' => 'Kembung, mual ingin muntah, pusing masuk angin.',
                'diagnosa' => 'Meteorismus / Masuk Angin',
                'tindakan' => 'Dibalurkan minyak kayu putih di leher, dada, dan perut. Diberi teh manis hangat.',
                'jumlah_obat' => 1,
                'keterangan_dosis' => 'Dioleskan merata di perut & punggung',
                'status' => 'Istirahat di UKS',
            ],
            [
                'siswa_id' => $siswa5->id,
                'obat_id' => $obatPromag->id,
                'user_id' => $petugas->id,
                'tanggal_kunjungan' => Carbon::today()->setHour(9)->setMinute(40),
                'keluhan' => 'Nyeri ulu hati hebat, mual setelah makan pedas di kantin.',
                'diagnosa' => 'Dispepsia / Iritasi Lambung',
                'tindakan' => 'Istirahat posisi setengah duduk, minum air putih, konsumsi obat pereda lambung.',
                'jumlah_obat' => 1,
                'keterangan_dosis' => '1 sachet diminum langsung',
                'status' => 'Kembali ke Kelas',
            ],
            [
                'siswa_id' => $siswa1->id,
                'obat_id' => $obatHansaplast->id,
                'user_id' => $admin->id,
                'tanggal_kunjungan' => Carbon::today()->setHour(11)->setMinute(10),
                'keluhan' => 'Jari telunjuk tergores cutter saat praktek tugas desain.',
                'diagnosa' => 'Luka Sayat Ringan',
                'tindakan' => 'Ditekan untuk hentikan pendarahan, dibersihkan alkohol swab, dipasangi plester hansaplast.',
                'jumlah_obat' => 2,
                'keterangan_dosis' => 'Ganti plester jika basah/kotor',
                'status' => 'Kembali ke Kelas',
            ],
            [
                'siswa_id' => $siswa6->id,
                'obat_id' => $obatTolakAngin->id,
                'user_id' => $petugas->id,
                'tanggal_kunjungan' => Carbon::today()->setHour(12)->setMinute(00),
                'keluhan' => 'Badan meriang kedinginan dan tenggorokan kering.',
                'diagnosa' => 'Prodromal Flu / Radang Ringan',
                'tindakan' => 'Diberikan air hangat dan tolak angin cair.',
                'jumlah_obat' => 1,
                'keterangan_dosis' => '1 sachet sesudah makan',
                'status' => 'Kembali ke Kelas',
            ],
        ];

        foreach ($kunjungans as $kunjungan) {
            Kunjungan::create($kunjungan);
        }
    }
}
