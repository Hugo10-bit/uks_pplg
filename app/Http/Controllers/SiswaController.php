<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%")
                    ->orWhere('jurusan', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        if ($request->filled('jurusan')) {
            $query->where('jurusan', $request->jurusan);
        }

        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        $siswas = $query->withCount('kunjungans')
            ->orderBy('nama', 'asc')
            ->paginate(10)
            ->withQueryString();

        $listKelas = Siswa::select('kelas')->distinct()->orderBy('kelas')->pluck('kelas');
        $listJurusan = Siswa::select('jurusan')->distinct()->orderBy('jurusan')->pluck('jurusan');

        return view('siswas.index', compact('siswas', 'listKelas', 'listJurusan'));
    }

    public function create()
    {
        return view('siswas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kelas' => ['required', 'string', 'max:50'],
            'jurusan' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ], [
            'nama.required' => 'Nama lengkap siswa wajib diisi.',
            'kelas.required' => 'Kelas wajib diisi.',
            'jurusan.required' => 'Jurusan wajib diisi.',
            'jenis_kelamin.required' => 'Pilih jenis kelamin siswa.',
        ]);

        Siswa::create($validated);

        return redirect()->route('siswas.index')
            ->with('success', "Data siswa {$request->nama} berhasil ditambahkan.");
    }

    public function show(Siswa $siswa)
    {
        $siswa->load(['kunjungans' => function ($query) {
            $query->with('obat')->orderBy('tanggal_kunjungan', 'desc');
        }]);

        return view('siswas.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        return view('siswas.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kelas' => ['required', 'string', 'max:50'],
            'jurusan' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ], [
            'nama.required' => 'Nama lengkap siswa wajib diisi.',
            'kelas.required' => 'Kelas wajib diisi.',
            'jurusan.required' => 'Jurusan wajib diisi.',
            'jenis_kelamin.required' => 'Pilih jenis kelamin siswa.',
        ]);

        $siswa->update($validated);

        return redirect()->route('siswas.index')
            ->with('success', "Data siswa {$siswa->nama} berhasil diperbarui.");
    }

    public function destroy(Siswa $siswa)
    {
        $nama = $siswa->nama;
        $siswa->delete();

        return redirect()->route('siswas.index')
            ->with('success', "Data siswa {$nama} berhasil dihapus.");
    }

    public function exportExcel(): StreamedResponse
    {
        $fileName = 'data_siswa_uks_'.date('Ymd_His').'.csv';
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
            // UTF-8 BOM agar karakter terbaca rapi di Microsoft Excel.
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'No', 'Nama Siswa', 'Kelas', 'Jurusan', 'Jenis Kelamin', 'No. HP', 'Total Kunjungan',
            ], ';');

            foreach ($siswas as $index => $s) {
                fputcsv($handle, [
                    $index + 1,
                    $s->nama,
                    $s->kelas,
                    $s->jurusan,
                    $s->jenis_kelamin,
                    $s->no_hp ?? '-',
                    $s->kunjungans_count,
                ], ';');
            }

            fclose($handle);
        }, 200, $headers);
    }
}
