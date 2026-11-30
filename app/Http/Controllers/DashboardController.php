<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->month;
        $thisYear = Carbon::now()->year;

        $totalSiswa = Siswa::count();
        $totalObat = Obat::count();
        $totalKunjungan = Kunjungan::count();
        $kunjunganHariIni = Kunjungan::whereDate('tanggal_kunjungan', $today)->count();
        $kunjunganBulanIni = Kunjungan::whereMonth('tanggal_kunjungan', $thisMonth)
            ->whereYear('tanggal_kunjungan', $thisYear)
            ->count();

        $obatMenipis = Obat::where('jumlah_stok', '<=', 5)->orderBy('jumlah_stok', 'asc')->get();
        $totalObatMenipis = $obatMenipis->count();

        $obatKadaluarsa = Obat::whereNotNull('tanggal_kadaluarsa')
            ->where('tanggal_kadaluarsa', '<=', Carbon::now()->addMonths(3))
            ->orderBy('tanggal_kadaluarsa', 'asc')
            ->get();

        $kunjunganTerbaru = Kunjungan::with(['siswa', 'obat'])
            ->orderBy('tanggal_kunjungan', 'desc')
            ->take(6)
            ->get();

        $chartDates = [];
        $chartTotals = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartDates[] = $date->translatedFormat('d M');
            $chartTotals[] = Kunjungan::whereDate('tanggal_kunjungan', $date)->count();
        }

        $topObat = Kunjungan::select('obat_id', DB::raw('SUM(jumlah_obat) as total_digunakan'), DB::raw('COUNT(*) as total_transaksi'))
            ->groupBy('obat_id')
            ->with('obat')
            ->orderByDesc('total_digunakan')
            ->take(5)
            ->get();

        $kategoriCounts = Obat::select('kategori', DB::raw('count(*) as total'))
            ->groupBy('kategori')
            ->pluck('total', 'kategori')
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
            'kategoriCounts'
        ));
    }
}
