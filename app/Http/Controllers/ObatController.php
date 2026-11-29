<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Obat::query();

        // Pencarian (search)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama_obat', 'like', "%{$search}%")
                  ->orWhere('kode_obat', 'like', "%{$search}%")
                  ->orWhere('jenis_obat', 'like', "%{$search}%")
                  ->orWhere('indikasi', 'like', "%{$search}%")
                  ->orWhere('satuan', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Filter Jenis Obat
        if ($request->filled('jenis_obat')) {
            $query->where('jenis_obat', $request->jenis_obat);
        }

        // Filter Status Stok
        if ($request->filled('status_stok')) {
            if ($request->status_stok === 'habis') {
                $query->where('stok', '<=', 0);
            } elseif ($request->status_stok === 'menipis') {
                $query->where('stok', '>', 0)->where('stok', '<=', 5);
            } elseif ($request->status_stok === 'tersedia') {
                $query->where('stok', '>', 5);
            }
        }

        // Filter Kadaluarsa
        if ($request->filled('filter_kadaluarsa')) {
            if ($request->filter_kadaluarsa === 'expired') {
                $query->whereNotNull('tanggal_kadaluarsa')
                      ->where('tanggal_kadaluarsa', '<', Carbon::today());
            } elseif ($request->filter_kadaluarsa === 'hampir_expired') {
                $query->whereNotNull('tanggal_kadaluarsa')
                      ->whereBetween('tanggal_kadaluarsa', [Carbon::today(), Carbon::today()->addMonths(3)]);
            }
        }

        $obats = $query->withCount('kunjungans')
            ->orderBy('nama_obat', 'asc')
            ->paginate(10)
            ->withQueryString();

        $listJenis = Obat::select('jenis_obat')->distinct()->orderBy('jenis_obat')->pluck('jenis_obat');

        return view('obats.index', compact('obats', 'listJenis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Generate automatic kode obat suggestion, misal OBT-010
        $lastObat = Obat::orderBy('id', 'desc')->first();
        $nextNumber = $lastObat ? $lastObat->id + 1 : 1;
        $suggestedKode = 'OBT-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return view('obats.create', compact('suggestedKode'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_obat' => ['required', 'string', 'max:30', 'unique:obats,kode_obat'],
            'nama_obat' => ['required', 'string', 'max:100'],
            'jenis_obat' => ['required', 'string', 'max:50'],
            'stok' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:30'],
            'tanggal_kadaluarsa' => ['nullable', 'date'],
            'deskripsi' => ['nullable', 'string'],
            'indikasi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:2048'],
        ], [
            'kode_obat.required' => 'Kode obat wajib diisi.',
            'kode_obat.unique' => 'Kode obat sudah digunakan.',
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'jenis_obat.required' => 'Jenis / kategori obat wajib diisi.',
            'stok.required' => 'Jumlah stok awal wajib diisi.',
            'satuan.required' => 'Satuan obat wajib diisi.',
            'gambar.image' => 'Hanya boleh mengunggah file foto (JPG, JPEG, PNG, WEBP). File selain foto tidak diperbolehkan.',
            'gambar.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP. File selain foto tidak diperbolehkan.',
            'gambar.mimetypes' => 'Hanya file foto yang diperbolehkan, tidak boleh file dokumen atau lainnya.',
            'gambar.max' => 'Ukuran foto maksimal adalah 2 MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('obats', 'public');
            $validated['gambar'] = $path;
        }

        Obat::create($validated);

        return redirect()->route('obats.index')
            ->with('success', "Data obat {$request->nama_obat} berhasil ditambahkan.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Obat $obat)
    {
        $obat->load(['kunjungans' => function ($query) {
            $query->with(['siswa', 'petugas'])->orderBy('tanggal_kunjungan', 'desc');
        }]);

        return view('obats.show', compact('obat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Obat $obat)
    {
        return view('obats.edit', compact('obat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate([
            'kode_obat' => ['required', 'string', 'max:30', 'unique:obats,kode_obat,' . $obat->id],
            'nama_obat' => ['required', 'string', 'max:100'],
            'jenis_obat' => ['required', 'string', 'max:50'],
            'stok' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:30'],
            'tanggal_kadaluarsa' => ['nullable', 'date'],
            'deskripsi' => ['nullable', 'string'],
            'indikasi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:2048'],
        ], [
            'kode_obat.required' => 'Kode obat wajib diisi.',
            'kode_obat.unique' => 'Kode obat sudah digunakan.',
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'jenis_obat.required' => 'Jenis / kategori obat wajib diisi.',
            'stok.required' => 'Jumlah stok wajib diisi.',
            'satuan.required' => 'Satuan obat wajib diisi.',
            'gambar.image' => 'Hanya boleh mengunggah file foto (JPG, JPEG, PNG, WEBP). File selain foto tidak diperbolehkan.',
            'gambar.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP. File selain foto tidak diperbolehkan.',
            'gambar.mimetypes' => 'Hanya file foto yang diperbolehkan, tidak boleh file dokumen atau lainnya.',
            'gambar.max' => 'Ukuran foto maksimal adalah 2 MB.',
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($obat->gambar && Storage::disk('public')->exists($obat->gambar)) {
                Storage::disk('public')->delete($obat->gambar);
            }
            $path = $request->file('gambar')->store('obats', 'public');
            $validated['gambar'] = $path;
        }

        $obat->update($validated);

        return redirect()->route('obats.index')
            ->with('success', "Data obat {$obat->nama_obat} berhasil diperbarui.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Obat $obat)
    {
        $nama = $obat->nama_obat;

        // Cek jika obat pernah digunakan di riwayat kunjungan
        if ($obat->kunjungans()->count() > 0) {
            return back()->with('error', "Obat {$nama} tidak dapat dihapus karena sudah memiliki riwayat kunjungan. Anda dapat mengubah stoknya menjadi 0.");
        }

        if ($obat->gambar && Storage::disk('public')->exists($obat->gambar)) {
            Storage::disk('public')->delete($obat->gambar);
        }

        $obat->delete();

        return redirect()->route('obats.index')
            ->with('success', "Data obat {$nama} berhasil dihapus.");
    }

    /**
     * Export data obat ke CSV/Excel
     */
    public function exportExcel(): StreamedResponse
    {
        $fileName = 'data_obat_uks_' . date('Ymd_His') . '.csv';
        $obats = Obat::withCount('kunjungans')->orderBy('nama_obat', 'asc')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($obats) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'No', 'Kode Obat', 'Nama Obat', 'Jenis Obat', 'Stok', 'Satuan',
                'Status Stok', 'Tanggal Kadaluarsa', 'Indikasi / Khasiat', 'Keterangan', 'Total Digunakan'
            ], ';');

            foreach ($obats as $index => $o) {
                fputcsv($handle, [
                    $index + 1,
                    $o->kode_obat,
                    $o->nama_obat,
                    $o->jenis_obat,
                    $o->stok,
                    $o->satuan,
                    $o->status_stok,
                    $o->tanggal_kadaluarsa ? $o->tanggal_kadaluarsa->format('d/m/Y') : '-',
                    $o->indikasi ?? '-',
                    $o->deskripsi ?? '-',
                    $o->kunjungans_count
                ], ';');
            }

            fclose($handle);
        }, 200, $headers);
    }
}
