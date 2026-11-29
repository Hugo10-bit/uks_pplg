<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KunjunganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Kunjungan::with(['siswa', 'obat', 'petugas']);

        // Search keluhan, diagnosa, nama siswa, nama obat
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('keluhan', 'like', "%{$search}%")
                  ->orWhere('diagnosa', 'like', "%{$search}%")
                  ->orWhere('tindakan', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%")
                  ->orWhereHas('siswa', function ($sq) use ($search) {
                      $sq->where('nama', 'like', "%{$search}%")
                         ->orWhere('nis', 'like', "%{$search}%")
                         ->orWhere('kelas', 'like', "%{$search}%")
                         ->orWhere('jurusan', 'like', "%{$search}%");
                  })
                  ->orWhereHas('obat', function ($oq) use ($search) {
                      $oq->where('nama_obat', 'like', "%{$search}%")
                         ->orWhere('kode_obat', 'like', "%{$search}%");
                  });
            });
        }

        // Filter Siswa
        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        // Filter Obat
        if ($request->filled('obat_id')) {
            $query->where('obat_id', $request->obat_id);
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter Rentang Tanggal (otomatis urutkan jika terbalik)
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        if ($startDate && $endDate && $startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }
        if ($startDate) {
            $query->whereDate('tanggal_kunjungan', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('tanggal_kunjungan', '<=', $endDate);
        }

        $kunjungans = $query->orderBy('tanggal_kunjungan', 'desc')
            ->paginate(10)
            ->withQueryString();

        $listSiswa = Siswa::orderBy('nama', 'asc')->get();
        $listObat = Obat::orderBy('nama_obat', 'asc')->get();

        return view('kunjungans.index', compact('kunjungans', 'listSiswa', 'listObat'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $siswas = Siswa::orderBy('nama', 'asc')->get();
        $obats = Obat::where('stok', '>', 0)->orderBy('nama_obat', 'asc')->get();

        $selectedSiswaId = $request->query('siswa_id');
        $selectedObatId = $request->query('obat_id');

        return view('kunjungans.create', compact('siswas', 'obats', 'selectedSiswaId', 'selectedObatId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => ['required', 'exists:siswas,id'],
            'obat_id' => ['required', 'exists:obats,id'],
            'tanggal_kunjungan' => ['required', 'date'],
            'keluhan' => ['required', 'string'],
            'diagnosa' => ['nullable', 'string', 'max:255'],
            'tindakan' => ['nullable', 'string'],
            'jumlah_obat' => ['required', 'integer', 'min:1'],
            'keterangan_dosis' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:Istirahat di UKS,Kembali ke Kelas,Dirujuk,Pulang'],
        ], [
            'siswa_id.required' => 'Pilih siswa yang berkunjung.',
            'obat_id.required' => 'Pilih obat yang diberikan.',
            'tanggal_kunjungan.required' => 'Waktu kunjungan wajib diisi.',
            'keluhan.required' => 'Keluhan siswa wajib diisi.',
            'jumlah_obat.required' => 'Jumlah obat wajib diisi.',
            'jumlah_obat.min' => 'Jumlah obat minimal 1.',
        ]);

        $obat = Obat::findOrFail($request->obat_id);

        if ($obat->stok < $request->jumlah_obat) {
            return back()->withInput()->withErrors([
                'jumlah_obat' => "Stok obat {$obat->nama_obat} tidak mencukupi! Sisa stok saat ini: {$obat->stok} {$obat->satuan}.",
            ]);
        }

        DB::transaction(function () use ($validated, $obat, $request) {
            // Potong stok obat
            $obat->decrement('stok', $request->jumlah_obat);

            // Simpan kunjungan
            $validated['user_id'] = Auth::id();
            Kunjungan::create($validated);
        });

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data kunjungan dan pemberian obat berhasil dicatat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kunjungan $kunjungan)
    {
        $kunjungan->load(['siswa', 'obat', 'petugas']);

        return view('kunjungans.show', compact('kunjungan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kunjungan $kunjungan)
    {
        $siswas = Siswa::orderBy('nama', 'asc')->get();
        // Sertakan semua obat yang punya stok atau obat yang sedang dipakai saat ini
        $obats = Obat::where('stok', '>', 0)
            ->orWhere('id', $kunjungan->obat_id)
            ->orderBy('nama_obat', 'asc')
            ->get();

        return view('kunjungans.edit', compact('kunjungan', 'siswas', 'obats'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kunjungan $kunjungan)
    {
        $validated = $request->validate([
            'siswa_id' => ['required', 'exists:siswas,id'],
            'obat_id' => ['required', 'exists:obats,id'],
            'tanggal_kunjungan' => ['required', 'date'],
            'keluhan' => ['required', 'string'],
            'diagnosa' => ['nullable', 'string', 'max:255'],
            'tindakan' => ['nullable', 'string'],
            'jumlah_obat' => ['required', 'integer', 'min:1'],
            'keterangan_dosis' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:Istirahat di UKS,Kembali ke Kelas,Dirujuk,Pulang'],
        ]);

        $oldObatId = $kunjungan->obat_id;
        $oldJumlah = $kunjungan->jumlah_obat;
        $newObatId = (int)$request->obat_id;
        $newJumlah = (int)$request->jumlah_obat;

        DB::transaction(function () use ($kunjungan, $validated, $oldObatId, $oldJumlah, $newObatId, $newJumlah) {
            if ($oldObatId === $newObatId) {
                // Obat sama, hitung selisih
                $diff = $newJumlah - $oldJumlah;
                if ($diff > 0) {
                    $obat = Obat::findOrFail($newObatId);
                    if ($obat->stok < $diff) {
                        abort(422, "Stok obat {$obat->nama_obat} tidak mencukupi untuk penambahan! Sisa: {$obat->stok}.");
                    }
                    $obat->decrement('stok', $diff);
                } elseif ($diff < 0) {
                    Obat::where('id', $newObatId)->increment('stok', abs($diff));
                }
            } else {
                // Obat berbeda: kembalikan stok obat lama, potong stok obat baru
                Obat::where('id', $oldObatId)->increment('stok', $oldJumlah);
                $newObat = Obat::findOrFail($newObatId);
                if ($newObat->stok < $newJumlah) {
                    abort(422, "Stok obat baru ({$newObat->nama_obat}) tidak mencukupi! Sisa: {$newObat->stok}.");
                }
                $newObat->decrement('stok', $newJumlah);
            }

            $kunjungan->update($validated);
        });

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data transaksi kunjungan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            // Kembalikan stok obat yang telah digunakan
            Obat::where('id', $kunjungan->obat_id)->increment('stok', $kunjungan->jumlah_obat);
            $kunjungan->delete();
        });

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data riwayat kunjungan berhasil dihapus dan stok obat telah dikembalikan.');
    }

    /**
     * Cetak Surat Keterangan / Resep UKS dalam bentuk PDF
     */
    public function cetakPdf(Kunjungan $kunjungan)
    {
        $kunjungan->load(['siswa', 'obat', 'petugas']);

        $pdf = Pdf::loadView('kunjungans.pdf-surat', compact('kunjungan'))
            ->setPaper('a5', 'landscape');

        return $pdf->stream('Surat_UKS_' . $kunjungan->siswa->nis . '_' . $kunjungan->id . '.pdf');
    }

    /**
     * Export data kunjungan ke format Excel / CSV
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        $query = Kunjungan::with(['siswa', 'obat', 'petugas']);

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_kunjungan', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_kunjungan', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $kunjungans = $query->orderBy('tanggal_kunjungan', 'desc')->get();
        $fileName = 'rekap_kunjungan_uks_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($kunjungans) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'No', 'Waktu Kunjungan', 'NIS Siswa', 'Nama Siswa', 'Kelas', 'Jurusan',
                'Keluhan', 'Diagnosa', 'Obat Diberikan', 'Jumlah', 'Satuan', 'Keterangan Dosis',
                'Tindakan', 'Status', 'Petugas UKS'
            ], ';');

            foreach ($kunjungans as $index => $k) {
                fputcsv($handle, [
                    $index + 1,
                    $k->tanggal_kunjungan->format('d/m/Y H:i'),
                    $k->siswa->nis,
                    $k->siswa->nama,
                    $k->siswa->kelas,
                    $k->siswa->jurusan,
                    $k->keluhan,
                    $k->diagnosa ?? '-',
                    $k->obat->nama_obat,
                    $k->jumlah_obat,
                    $k->obat->satuan,
                    $k->keterangan_dosis ?? '-',
                    $k->tindakan ?? '-',
                    $k->status,
                    $k->petugas->name ?? 'Petugas UKS'
                ], ';');
            }

            fclose($handle);
        }, 200, $headers);
    }
}
