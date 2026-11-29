<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->month;
        $thisYear = Carbon::now()->year;

        // Metrik Utama
        $totalSiswa = Siswa::count();
        $totalObat = Obat::count();
        $totalKunjungan = Kunjungan::count();
        $kunjunganHariIni = Kunjungan::whereDate('tanggal_kunjungan', $today)->count();
        $kunjunganBulanIni = Kunjungan::whereMonth('tanggal_kunjungan', $thisMonth)
            ->whereYear('tanggal_kunjungan', $thisYear)
            ->count();

        // Stok Obat Menipis (<= 5) & Habis (<= 0)
        $obatMenipis = Obat::where('stok', '<=', 5)->orderBy('stok', 'asc')->get();
        $totalObatMenipis = $obatMenipis->count();

        // Obat yang mendekati kadaluarsa (< 3 bulan ke depan atau sudah lewat)
        $obatKadaluarsa = Obat::whereNotNull('tanggal_kadaluarsa')
            ->where('tanggal_kadaluarsa', '<=', Carbon::now()->addMonths(3))
            ->orderBy('tanggal_kadaluarsa', 'asc')
            ->get();

        // Kunjungan Terbaru (5 data)
        $kunjunganTerbaru = Kunjungan::with(['siswa', 'obat', 'petugas'])
            ->orderBy('tanggal_kunjungan', 'desc')
            ->take(6)
            ->get();

        // Grafik Kunjungan 7 Hari Terakhir
        $chartDates = [];
        $chartTotals = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $count = Kunjungan::whereDate('tanggal_kunjungan', $date)->count();
            $chartDates[] = $date->translatedFormat('d M');
            $chartTotals[] = $count;
        }

        // Top 5 Obat yang paling sering diberikan
        $topObat = Kunjungan::select('obat_id', DB::raw('SUM(jumlah_obat) as total_digunakan'), DB::raw('COUNT(*) as total_transaksi'))
            ->groupBy('obat_id')
            ->with('obat')
            ->orderByDesc('total_digunakan')
            ->take(5)
            ->get();

        // Status Kunjungan Hari ini / Terakhir
        $statusCounts = Kunjungan::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('dashboard.index', compact(
            'totalSiswa',
            'totalObat',
            'totalKunjungan',
            'kunjunganHariIni',
            'kunjunganBulanIni',
            'totalObatMenipis',
            'obatMenipis',
            'obatKadaluarsa',
            'kunjunganTerbaru',
            'chartDates',
            'chartTotals',
            'topObat',
            'statusCounts'
        ));
    }
}
