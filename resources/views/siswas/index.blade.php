@extends('layouts.app')

@section('title', 'Data Siswa')
@section('page_title', 'Pengelolaan Data Siswa')

@section('content')
<div class="space-y-6">

    <!-- Header Actions & Filters -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Daftar Siswa Sekolah</h2>
                <p class="text-xs text-slate-500">Kelola master data siswa yang berkunjung atau mendapatkan layanan UKS</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('siswas.export-excel') }}" class="px-3.5 py-2 rounded-xl border border-emerald-300 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-semibold text-xs transition flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-file-excel text-emerald-600 text-sm"></i>
                    <span>Export Excel (CSV)</span>
                </a>
                <a href="{{ route('siswas.create') }}" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs transition flex items-center gap-2 shadow-sm shadow-rose-600/30">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Tambah Siswa Baru</span>
                </a>
            </div>
        </div>

        <!-- Search & Filter Form -->
        <form method="GET" action="{{ route('siswas.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 pt-3 border-t border-slate-100">
            <!-- Search -->
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Cari Nama / NIS / Telepon</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik kata kunci pencarian..."
                           class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                </div>
            </div>

            <!-- Filter Kelas -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Filter Kelas</label>
                <select name="kelas" onchange="this.form.submit()" class="w-full py-1.5 px-2.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none bg-white">
                    <option value="">Semua Kelas</option>
                    @foreach($listKelas as $k)
                        <option value="{{ $k }}" {{ request('kelas') == $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Jurusan -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Filter Jurusan</label>
                <select name="jurusan" onchange="this.form.submit()" class="w-full py-1.5 px-2.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none bg-white">
                    <option value="">Semua Jurusan</option>
                    @foreach($listJurusan as $j)
                        <option value="{{ $j }}" {{ request('jurusan') == $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Button Submit Filter & Reset -->
            <div class="flex items-end gap-1.5">
                <button type="submit" class="flex-1 py-1.5 px-3 rounded-lg bg-slate-800 hover:bg-slate-900 text-white font-semibold text-xs transition">
                    <i class="fa-solid fa-filter mr-1"></i> Filter
                </button>
                @if(request()->anyFilled(['search', 'kelas', 'jurusan', 'jenis_kelamin']))
                <a href="{{ route('siswas.index') }}" class="py-1.5 px-2.5 rounded-lg border border-slate-300 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs" title="Reset Filter">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
                @endif
            </div>
        </form>

        @if(request()->anyFilled(['search', 'kelas', 'jurusan', 'jenis_kelamin']))
        <div class="flex flex-wrap items-center justify-between gap-2 px-3.5 py-2 rounded-xl bg-blue-50/80 border border-blue-100 text-xs text-blue-900">
            <div class="flex flex-wrap items-center gap-1.5">
                <i class="fa-solid fa-circle-check text-[#3B63F6]"></i>
                <span class="font-semibold">Filter aktif:</span>
                <span>Menampilkan <strong>{{ $siswas->total() }}</strong> data siswa</span>
                @if(request('search')) <span class="px-2 py-0.5 rounded-md bg-white border border-blue-200 text-[11px]">Cari: "{{ request('search') }}"</span> @endif
                @if(request('kelas')) <span class="px-2 py-0.5 rounded-md bg-white border border-blue-200 text-[11px]">Kelas: {{ request('kelas') }}</span> @endif
                @if(request('jurusan')) <span class="px-2 py-0.5 rounded-md bg-white border border-blue-200 text-[11px]">Jurusan: {{ request('jurusan') }}</span> @endif
            </div>
            <a href="{{ route('siswas.index') }}" class="text-[11px] font-bold text-[#3B63F6] hover:underline">Reset Filter</a>
        </div>
        @endif
    </div>

    <!-- Data Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                        <th class="py-3 px-4 w-12 text-center">No</th>
                        <th class="py-3 px-4">NIS</th>
                        <th class="py-3 px-4">Nama Lengkap</th>
                        <th class="py-3 px-4">L/P</th>
                        <th class="py-3 px-4">Kelas & Jurusan</th>
                        <th class="py-3 px-4">Kontak / Darah</th>
                        <th class="py-3 px-4">Alergi</th>
                        <th class="py-3 px-4 text-center">Kunjungan</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($siswas as $index => $siswa)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3.5 px-4 text-center font-mono text-slate-500">
                            {{ $siswas->firstItem() + $index }}
                        </td>
                        <td class="py-3.5 px-4 font-mono font-semibold text-slate-800 whitespace-nowrap">
                            {{ $siswa->nis }}
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <a href="{{ route('siswas.show', $siswa) }}" class="font-bold text-slate-900 hover:text-rose-600 transition block">
                                {{ $siswa->nama }}
                            </a>
                            <span class="text-[10px] text-slate-400 truncate max-w-[200px] block">{{ $siswa->alamat ?? 'Alamat belum diisi' }}</span>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $siswa->jenis_kelamin === 'Laki-laki' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-pink-50 text-pink-700 border border-pink-200' }}">
                                {{ $siswa->jenis_kelamin === 'Laki-laki' ? 'L' : 'P' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-semibold text-slate-800 block">{{ $siswa->kelas }}</span>
                            <span class="text-[10px] text-slate-500 block truncate max-w-[180px]">{{ $siswa->jurusan }}</span>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="block text-slate-700">{{ $siswa->no_telepon ?? '-' }}</span>
                            <span class="inline-block px-1.5 py-0.2 rounded bg-rose-50 text-rose-700 text-[10px] font-bold border border-rose-200">
                                Goldar: {{ $siswa->golongan_darah ?? '-' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 max-w-[140px] truncate" title="{{ $siswa->alergi }}">
                            {{ $siswa->alergi ?? '-' }}
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700">
                                {{ $siswa->kunjungans_count }}x
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1.5" x-data="{ openDelete: false }">
                                <!-- Detail -->
                                <a href="{{ route('siswas.show', $siswa) }}" class="p-1.5 rounded-lg text-slate-600 hover:text-blue-600 hover:bg-blue-50 transition" title="Lihat Rekam Medis">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <!-- Edit -->
                                <a href="{{ route('siswas.edit', $siswa) }}" class="p-1.5 rounded-lg text-slate-600 hover:text-amber-600 hover:bg-amber-50 transition" title="Ubah Data">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <!-- Hapus (Button trigger modal) -->
                                <button type="button" @click="openDelete = true" class="p-1.5 rounded-lg text-slate-600 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus Data">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>

                                <!-- Delete Confirmation Modal -->
                                <div x-show="openDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
                                    <div @click.away="openDelete = false" class="bg-white rounded-2xl max-w-sm w-full p-6 text-center shadow-xl space-y-4">
                                        <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 mx-auto flex items-center justify-center text-xl">
                                            <i class="fa-solid fa-triangle-exclamation"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-slate-900 text-base">Hapus Data Siswa?</h4>
                                            <p class="text-xs text-slate-500 mt-1">
                                                Apakah Anda yakin ingin menghapus data siswa <strong class="text-slate-800">{{ $siswa->nama }}</strong>? Seluruh riwayat kunjungan terkait juga akan terhapus.
                                            </p>
                                        </div>
                                        <div class="flex items-center justify-center gap-2 pt-2">
                                            <button type="button" @click="openDelete = false" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold">
                                                Batal
                                            </button>
                                            <form action="{{ route('siswas.destroy', $siswa) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">
                                                    Ya, Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="py-10 text-center text-slate-400">
                            <i class="fa-solid fa-user-slash text-3xl mb-2 text-slate-300 block"></i>
                            <span>Tidak ditemukan data siswa yang cocok dengan filter atau kata kunci.</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($siswas->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $siswas->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
