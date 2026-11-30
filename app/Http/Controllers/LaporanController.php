<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::today()->toDateString());
        if ($startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $kunjungans = Kunjungan::with(['siswa', 'obat'])
            ->whereDate('tanggal_kunjungan', '>=', $startDate)
            ->whereDate('tanggal_kunjungan', '<=', $endDate)
            ->orderBy('tanggal_kunjungan', 'desc')
            ->get();

        $totalKunjungan = $kunjungans->count();
        $totalObatTerpakai = $kunjungans->sum('jumlah_obat');
        $uniqueSiswa = $kunjungans->pluck('siswa_id')->unique()->count();

        $topObat = Kunjungan::whereDate('tanggal_kunjungan', '>=', $startDate)
            ->whereDate('tanggal_kunjungan', '<=', $endDate)
            ->select('obat_id', DB::raw('SUM(jumlah_obat) as total_qty'))
            ->groupBy('obat_id')
            ->with('obat')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        return view('laporan.index', compact(
            'kunjungans',
            'startDate',
            'endDate',
            'totalKunjungan',
            'totalObatTerpakai',
            'uniqueSiswa',
            'topObat'
        ));
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::today()->toDateString());
        if ($startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $kunjungans = Kunjungan::with(['siswa', 'obat'])
            ->whereDate('tanggal_kunjungan', '>=', $startDate)
            ->whereDate('tanggal_kunjungan', '<=', $endDate)
            ->orderBy('tanggal_kunjungan', 'asc')
            ->get();

        $totalKunjungan = $kunjungans->count();
        $totalObatTerpakai = $kunjungans->sum('jumlah_obat');

        $pdf = Pdf::loadView('laporan.pdf', compact('kunjungans', 'startDate', 'endDate', 'totalKunjungan', 'totalObatTerpakai'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan_UKS_'.$startDate.'_sd_'.$endDate.'.pdf');
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::today()->toDateString());
        if ($startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $kunjungans = Kunjungan::with(['siswa', 'obat'])
            ->whereDate('tanggal_kunjungan', '>=', $startDate)
            ->whereDate('tanggal_kunjungan', '<=', $endDate)
            ->orderBy('tanggal_kunjungan', 'asc')
            ->get();

        $fileName = 'Laporan_UKS_'.$startDate.'_sampai_'.$endDate.'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($kunjungans, $startDate, $endDate) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, ['LAPORAN REKAPITULASI PELAYANAN UKS'], ';');
            fputcsv($handle, ["Periode: {$startDate} s/d {$endDate}"], ';');
            fputcsv($handle, [], ';');

            fputcsv($handle, [
                'No', 'Tanggal Kunjungan', 'Nama Siswa', 'Kelas', 'Jurusan',
                'Keluhan', 'Obat Diberikan', 'Jumlah Obat', 'Satuan',
            ], ';');

            foreach ($kunjungans as $index => $k) {
                fputcsv($handle, [
                    $index + 1,
                    $k->tanggal_kunjungan->format('d/m/Y H:i'),
                    $k->siswa->nama,
                    $k->siswa->kelas,
                    $k->siswa->jurusan,
                    $k->keluhan,
                    $k->obat->nama_obat,
                    $k->jumlah_obat,
                    $k->obat->satuan,
                ], ';');
            }

            fclose($handle);
        }, 200, $headers);
    }
}
