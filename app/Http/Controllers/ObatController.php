<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ObatController extends Controller
{
    public function index(Request $request)
    {
        $query = Obat::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama_obat', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('satuan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('status_stok')) {
            if ($request->status_stok === 'habis') {
                $query->where('jumlah_stok', '<=', 0);
            } elseif ($request->status_stok === 'menipis') {
                $query->where('jumlah_stok', '>', 0)->where('jumlah_stok', '<=', 5);
            } elseif ($request->status_stok === 'tersedia') {
                $query->where('jumlah_stok', '>', 5);
            }
        }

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

        $listKategori = Obat::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

        return view('obats.index', compact('obats', 'listKategori'));
    }

    public function create()
    {
        return view('obats.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'jumlah_stok' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:30'],
            'tanggal_kadaluarsa' => ['nullable', 'date'],
            'gambar' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:2048'],
        ], [
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'kategori.required' => 'Kategori obat wajib diisi.',
            'jumlah_stok.required' => 'Jumlah stok wajib diisi.',
            'satuan.required' => 'Satuan obat wajib diisi.',
            'gambar.image' => 'Hanya file foto (JPG, JPEG, PNG, WEBP) yang diperbolehkan.',
            'gambar.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.mimetypes' => 'Hanya file foto yang diperbolehkan.',
            'gambar.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->storeUploadedImage($request->file('gambar'));
        }

        Obat::create($validated);

        return redirect()->route('obats.index')
            ->with('success', "Data obat {$request->nama_obat} berhasil ditambahkan.");
    }

    public function show(Obat $obat)
    {
        $obat->load(['kunjungans' => function ($query) {
            $query->with('siswa')->orderBy('tanggal_kunjungan', 'desc');
        }]);

        return view('obats.show', compact('obat'));
    }

    public function edit(Obat $obat)
    {
        return view('obats.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate([
            'nama_obat' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'jumlah_stok' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:30'],
            'tanggal_kadaluarsa' => ['nullable', 'date'],
            'gambar' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:2048'],
        ], [
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'kategori.required' => 'Kategori obat wajib diisi.',
            'jumlah_stok.required' => 'Jumlah stok wajib diisi.',
            'satuan.required' => 'Satuan obat wajib diisi.',
            'gambar.image' => 'Hanya file foto (JPG, JPEG, PNG, WEBP) yang diperbolehkan.',
            'gambar.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.mimetypes' => 'Hanya file foto yang diperbolehkan.',
            'gambar.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('gambar')) {
            if ($obat->gambar && ! str_starts_with($obat->gambar, 'data:image/') && Storage::disk('public')->exists($obat->gambar)) {
                try {
                    Storage::disk('public')->delete($obat->gambar);
                } catch (\Throwable) {
                }
            }
            $validated['gambar'] = $this->storeUploadedImage($request->file('gambar'));
        }

        $obat->update($validated);

        return redirect()->route('obats.index')
            ->with('success', "Data obat {$obat->nama_obat} berhasil diperbarui.");
    }

    public function destroy(Obat $obat)
    {
        $nama = $obat->nama_obat;

        if ($obat->kunjungans()->count() > 0) {
            return back()->with('error', "Obat {$nama} tidak dapat dihapus karena sudah memiliki riwayat kunjungan. Ubah stoknya menjadi 0 jika sudah tidak dipakai.");
        }

        if ($obat->gambar && ! str_starts_with($obat->gambar, 'data:image/') && Storage::disk('public')->exists($obat->gambar)) {
            try {
                Storage::disk('public')->delete($obat->gambar);
            } catch (\Throwable) {
            }
        }

        $obat->delete();

        return redirect()->route('obats.index')
            ->with('success', "Data obat {$nama} berhasil dihapus.");
    }

    public function exportExcel(): StreamedResponse
    {
        $fileName = 'data_obat_uks_'.date('Ymd_His').'.csv';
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
                'No', 'Nama Obat', 'Kategori', 'Jumlah Stok', 'Satuan',
                'Status Stok', 'Tanggal Kadaluarsa', 'Total Digunakan',
            ], ';');

            foreach ($obats as $index => $o) {
                fputcsv($handle, [
                    $index + 1,
                    $o->nama_obat,
                    $o->kategori,
                    $o->jumlah_stok,
                    $o->satuan,
                    $o->status_stok,
                    $o->tanggal_kadaluarsa ? $o->tanggal_kadaluarsa->format('d/m/Y') : '-',
                    $o->kunjungans_count,
                ], ';');
            }

            fclose($handle);
        }, 200, $headers);
    }

    private function storeUploadedImage(UploadedFile $file): string
    {
        // Pada serverless (Vercel), storage/app/public bersifat read-only sehingga fallback ke data URI.
        $publicDir = storage_path('app/public');
        if (! env('VERCEL') && is_dir($publicDir) && is_writable($publicDir)) {
            return $file->store('obats', 'public');
        }

        $mime = $file->getMimeType() ?: 'image/jpeg';

        return 'data:'.$mime.';base64,'.base64_encode(file_get_contents($file->getRealPath()));
    }
}
