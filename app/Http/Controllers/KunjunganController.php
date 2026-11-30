<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $query = Kunjungan::with(['siswa', 'obat']);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('keluhan', 'like', "%{$search}%")
                    ->orWhereHas('siswa', function ($sq) use ($search) {
                        $sq->where('nama', 'like', "%{$search}%")
                            ->orWhere('kelas', 'like', "%{$search}%")
                            ->orWhere('jurusan', 'like', "%{$search}%");
                    })
                    ->orWhereHas('obat', function ($oq) use ($search) {
                        $oq->where('nama_obat', 'like', "%{$search}%")
                            ->orWhere('kategori', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        if ($request->filled('obat_id')) {
            $query->where('obat_id', $request->obat_id);
        }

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

    public function create(Request $request)
    {
        $siswas = Siswa::orderBy('nama', 'asc')->get();
        $obats = Obat::where('jumlah_stok', '>', 0)->orderBy('nama_obat', 'asc')->get();

        $selectedSiswaId = $request->query('siswa_id');
        $selectedObatId = $request->query('obat_id');

        return view('kunjungans.create', compact('siswas', 'obats', 'selectedSiswaId', 'selectedObatId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => ['required', 'exists:siswa,id'],
            'obat_id' => ['required', 'exists:obat,id'],
            'tanggal_kunjungan' => ['required', 'date'],
            'keluhan' => ['required', 'string'],
            'jumlah_obat' => ['required', 'integer', 'min:1'],
        ], [
            'siswa_id.required' => 'Pilih siswa yang berkunjung.',
            'obat_id.required' => 'Pilih obat yang diberikan.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'keluhan.required' => 'Keluhan siswa wajib diisi.',
            'jumlah_obat.required' => 'Jumlah obat wajib diisi.',
            'jumlah_obat.min' => 'Jumlah obat minimal 1.',
        ]);

        $obat = Obat::findOrFail($request->obat_id);

        if ($obat->jumlah_stok < $request->jumlah_obat) {
            return back()->withInput()->withErrors([
                'jumlah_obat' => "Stok obat {$obat->nama_obat} tidak mencukupi. Sisa stok saat ini: {$obat->jumlah_stok} {$obat->satuan}.",
            ]);
        }

        DB::transaction(function () use ($validated, $obat, $request) {
            $obat->decrement('jumlah_stok', $request->jumlah_obat);
            Kunjungan::create($validated);
        });

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data kunjungan dan pemberian obat berhasil dicatat.');
    }

    public function show(Kunjungan $kunjungan)
    {
        $kunjungan->load(['siswa', 'obat']);

        return view('kunjungans.show', compact('kunjungan'));
    }

    public function edit(Kunjungan $kunjungan)
    {
        $siswas = Siswa::orderBy('nama', 'asc')->get();
        // Sertakan obat yang sedang dipakai agar tetap muncul meski stoknya kini 0.
        $obats = Obat::where('jumlah_stok', '>', 0)
            ->orWhere('id', $kunjungan->obat_id)
            ->orderBy('nama_obat', 'asc')
            ->get();

        return view('kunjungans.edit', compact('kunjungan', 'siswas', 'obats'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $validated = $request->validate([
            'siswa_id' => ['required', 'exists:siswa,id'],
            'obat_id' => ['required', 'exists:obat,id'],
            'tanggal_kunjungan' => ['required', 'date'],
            'keluhan' => ['required', 'string'],
            'jumlah_obat' => ['required', 'integer', 'min:1'],
        ]);

        $oldObatId = $kunjungan->obat_id;
        $oldJumlah = $kunjungan->jumlah_obat;
        $newObatId = (int) $request->obat_id;
        $newJumlah = (int) $request->jumlah_obat;

        DB::transaction(function () use ($kunjungan, $validated, $oldObatId, $oldJumlah, $newObatId, $newJumlah) {
            if ($oldObatId === $newObatId) {
                $diff = $newJumlah - $oldJumlah;
                if ($diff > 0) {
                    $obat = Obat::findOrFail($newObatId);
                    if ($obat->jumlah_stok < $diff) {
                        abort(422, "Stok obat {$obat->nama_obat} tidak mencukupi untuk penambahan. Sisa: {$obat->jumlah_stok}.");
                    }
                    $obat->decrement('jumlah_stok', $diff);
                } elseif ($diff < 0) {
                    Obat::where('id', $newObatId)->increment('jumlah_stok', abs($diff));
                }
            } else {
                // Kembalikan stok obat lama sebelum memotong stok obat pengganti.
                Obat::where('id', $oldObatId)->increment('jumlah_stok', $oldJumlah);
                $newObat = Obat::findOrFail($newObatId);
                if ($newObat->jumlah_stok < $newJumlah) {
                    abort(422, "Stok obat baru ({$newObat->nama_obat}) tidak mencukupi. Sisa: {$newObat->jumlah_stok}.");
                }
                $newObat->decrement('jumlah_stok', $newJumlah);
            }

            $kunjungan->update($validated);
        });

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            Obat::where('id', $kunjungan->obat_id)->increment('jumlah_stok', $kunjungan->jumlah_obat);
            $kunjungan->delete();
        });

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data kunjungan berhasil dihapus dan stok obat telah dikembalikan.');
    }

    public function cetakPdf(Kunjungan $kunjungan)
    {
        $kunjungan->load(['siswa', 'obat']);

        $pdf = Pdf::loadView('kunjungans.pdf-surat', compact('kunjungan'))
            ->setPaper('a5', 'landscape');

        return $pdf->stream('Surat_UKS_'.$kunjungan->id.'.pdf');
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $query = Kunjungan::with(['siswa', 'obat']);

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_kunjungan', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_kunjungan', '<=', $request->end_date);
        }

        $kunjungans = $query->orderBy('tanggal_kunjungan', 'desc')->get();
        $fileName = 'rekap_kunjungan_uks_'.date('Ymd_His').'.csv';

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
