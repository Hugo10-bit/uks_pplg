@extends('layouts.app')

@section('title', 'Data Siswa')
@section('page_title', 'Data Siswa')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Daftar Siswa UKS</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola data siswa yang berkunjung ke Unit Kesehatan Sekolah.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('siswas.export-excel') }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors">
                <i class="fa-solid fa-file-excel text-emerald-600"></i>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('siswas.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-xs font-semibold transition-colors">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Siswa</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <form id="filterSiswaForm" action="{{ route('siswas.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           data-auto-search
                           placeholder="Cari nama, kelas, jurusan, atau no. HP..."
                           class="w-full pl-9 pr-8 py-2 rounded-lg border border-slate-200 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-[#005A8D] focus:ring-2 focus:ring-[#005A8D]/15">
                    @if(request('search'))
                    <a href="{{ route('siswas.index', request()->except('search')) }}"
                       class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700"
                       title="Hapus pencarian">
                        <i class="fa-solid fa-xmark text-xs"></i>
                    </a>
                    @endif
                </div>
            </div>
            <div class="md:col-span-2">
                <select name="kelas"
                        onchange="this.form.submit()"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-[#2563EB]">
                    <option value="">Semua Kelas</option>
                    @foreach($listKelas as $kelas)
                        <option value="{{ $kelas }}" {{ request('kelas') === $kelas ? 'selected' : '' }}>{{ $kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <select name="jurusan"
                        onchange="this.form.submit()"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-[#2563EB]">
                    <option value="">Semua Jurusan</option>
                    @foreach($listJurusan as $jurusan)
                        <option value="{{ $jurusan }}" {{ request('jurusan') === $jurusan ? 'selected' : '' }}>{{ $jurusan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <select name="jenis_kelamin"
                        onchange="this.form.submit()"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-[#2563EB]">
                    <option value="">Semua Gender</option>
                    <option value="Laki-laki" {{ request('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ request('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="md:col-span-1 flex items-center justify-end">
                @if(request()->hasAny(['search', 'kelas', 'jurusan', 'jenis_kelamin']))
                <a href="{{ route('siswas.index') }}"
                   class="w-full text-center px-3 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Nama Siswa</th>
                        <th class="py-3 px-4">Kelas</th>
                        <th class="py-3 px-4">Jurusan</th>
                        <th class="py-3 px-4">Jenis Kelamin</th>
                        <th class="py-3 px-4">No. HP</th>
                        <th class="py-3 px-4 text-center">Kunjungan</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($siswas as $index => $siswa)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3 px-4 text-slate-500 tabular-nums">{{ $siswas->firstItem() + $index }}</td>
                        <td class="py-3 px-4 font-semibold text-slate-900">{{ $siswa->nama }}</td>
                        <td class="py-3 px-4 text-slate-700">{{ $siswa->kelas }}</td>
                        <td class="py-3 px-4 text-slate-700">{{ $siswa->jurusan }}</td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium {{ $siswa->jenis_kelamin === 'Laki-laki' ? 'bg-blue-50 text-blue-700' : 'bg-rose-50 text-rose-700' }}">
                                {{ $siswa->jenis_kelamin }}
                            </span>
                        </td>
                        <td class="py-3 px-4 font-mono text-slate-600 tabular-nums">{{ $siswa->no_hp ?? '-' }}</td>
                        <td class="py-3 px-4 text-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold tabular-nums">
                                {{ $siswa->kunjungans_count }}x
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('siswas.show', $siswa) }}"
                                   class="p-1.5 rounded-lg text-slate-500 hover:text-[#2563EB] hover:bg-blue-50 transition-colors"
                                   title="Detail">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </a>
                                <a href="{{ route('siswas.edit', $siswa) }}"
                                   class="p-1.5 rounded-lg text-slate-500 hover:text-amber-600 hover:bg-amber-50 transition-colors"
                                   title="Ubah">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </a>
                                <form action="{{ route('siswas.destroy', $siswa) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus data siswa {{ $siswa->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition-colors"
                                            title="Hapus">
                                        <i class="fa-solid fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center">
                            <div class="inline-flex flex-col items-center gap-2">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center">
                                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                                </div>
                                @if(request()->anyFilled(['search', 'kelas', 'jurusan', 'jenis_kelamin']))
                                    <p class="text-sm font-semibold text-slate-700">Data tidak ditemukan</p>
                                    <p class="text-xs text-slate-500">
                                        @if(request('search'))
                                            Data siswa untuk pencarian <strong>"{{ request('search') }}"</strong> tidak ada.
                                        @else
                                            Data siswa dengan filter yang dipilih tidak ada.
                                        @endif
                                    </p>
                                    <a href="{{ route('siswas.index') }}" class="mt-1 px-3.5 py-1.5 rounded-lg bg-[#005A8D] hover:bg-[#004670] text-white text-xs font-semibold transition-colors">
                                        Reset Pencarian
                                    </a>
                                @else
                                    <p class="text-sm font-semibold text-slate-700">Belum ada data siswa</p>
                                    <p class="text-xs text-slate-500">Tambahkan data siswa terlebih dahulu.</p>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($siswas->hasPages())
        <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/50">
            {{ $siswas->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
