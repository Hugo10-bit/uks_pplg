<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Siswa::query();

        // Pencarian (search)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('no_telepon', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%")
                  ->orWhere('jurusan', 'like', "%{$search}%")
                  ->orWhere('alergi', 'like', "%{$search}%")
                  ->orWhere('golongan_darah', 'like', "%{$search}%");
            });
        }

        // Filter Kelas
        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        // Filter Jurusan
        if ($request->filled('jurusan')) {
            $query->where('jurusan', $request->jurusan);
        }

        // Filter Jenis Kelamin
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        $siswas = $query->withCount('kunjungans')
            ->orderBy('nama', 'asc')
            ->paginate(10)
            ->withQueryString();

        // Data list filter
        $listKelas = Siswa::select('kelas')->distinct()->orderBy('kelas')->pluck('kelas');
        $listJurusan = Siswa::select('jurusan')->distinct()->orderBy('jurusan')->pluck('jurusan');

        return view('siswas.index', compact('siswas', 'listKelas', 'listJurusan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('siswas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:20', 'unique:siswas,nis'],
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'kelas' => ['required', 'string', 'max:50'],
            'jurusan' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'golongan_darah' => ['nullable', 'string', 'max:5'],
            'alergi' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
        ], [
            'nis.required' => 'NIS siswa wajib diisi.',
            'nis.unique' => 'NIS tersebut sudah terdaftar.',
            'nama.required' => 'Nama lengkap siswa wajib diisi.',
            'jenis_kelamin.required' => 'Pilih jenis kelamin siswa.',
            'kelas.required' => 'Kelas wajib diisi.',
            'jurusan.required' => 'Jurusan wajib diisi.',
        ]);

        Siswa::create($validated);

        return redirect()->route('siswas.index')
            ->with('success', "Data siswa {$request->nama} berhasil ditambahkan.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Siswa $siswa)
    {
        $siswa->load(['kunjungans' => function ($query) {
            $query->with(['obat', 'petugas'])->orderBy('tanggal_kunjungan', 'desc');
        }]);

        return view('siswas.show', compact('siswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Siswa $siswa)
    {
        return view('siswas.edit', compact('siswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:20', 'unique:siswas,nis,' . $siswa->id],
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'kelas' => ['required', 'string', 'max:50'],
            'jurusan' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'golongan_darah' => ['nullable', 'string', 'max:5'],
            'alergi' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
        ], [
            'nis.required' => 'NIS siswa wajib diisi.',
            'nis.unique' => 'NIS tersebut sudah digunakan oleh siswa lain.',
            'nama.required' => 'Nama lengkap siswa wajib diisi.',
            'jenis_kelamin.required' => 'Pilih jenis kelamin siswa.',
            'kelas.required' => 'Kelas wajib diisi.',
            'jurusan.required' => 'Jurusan wajib diisi.',
        ]);

        $siswa->update($validated);

        return redirect()->route('siswas.index')
            ->with('success', "Data siswa {$siswa->nama} berhasil diperbarui.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa)
    {
        $nama = $siswa->nama;
        $siswa->delete();

        return redirect()->route('siswas.index')
            ->with('success', "Data siswa {$nama} berhasil dihapus.");
    }

    /**
     * Export data siswa ke CSV/Excel
     */
    public function exportExcel(): StreamedResponse
    {
        $fileName = 'data_siswa_uks_' . date('Ymd_His') . '.csv';
        $siswas = Siswa::withCount('kunjungans')->orderBy('nama', 'asc')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($siswas) {
            $handle = fopen('php://output', 'w');
            // Menambahkan UTF-8 BOM agar terbaca rapi di Microsoft Excel
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'No', 'NIS', 'Nama Siswa', 'Jenis Kelamin', 'Kelas', 'Jurusan',
                'No. Telepon', 'Golongan Darah', 'Catatan Alergi', 'Alamat', 'Total Kunjungan'
            ], ';');

            foreach ($siswas as $index => $s) {
                fputcsv($handle, [
                    $index + 1,
                    $s->nis,
                    $s->nama,
                    $s->jenis_kelamin,
                    $s->kelas,
                    $s->jurusan,
                    $s->no_telepon ?? '-',
                    $s->golongan_darah ?? '-',
                    $s->alergi ?? '-',
                    $s->alamat ?? '-',
                    $s->kunjungans_count
                ], ';');
            }

            fclose($handle);
        }, 200, $headers);
    }
}
