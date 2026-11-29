@extends('layouts.app')

@section('title', 'Data Obat & P3K')
@section('page_title', 'Inventaris Obat & Perlengkapan P3K')

@section('content')
<div class="space-y-6">

    <!-- Header Actions & Filters -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Daftar Obat & Perlengkapan Medis UKS</h2>
                <p class="text-xs text-slate-500">Kelola ketersediaan stok, tanggal kadaluarsa, dan foto obat</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('obats.export-excel') }}" class="px-3.5 py-2 rounded-xl border border-emerald-300 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-semibold text-xs transition flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-file-excel text-emerald-600 text-sm"></i>
                    <span>Export Excel (CSV)</span>
                </a>
                <a href="{{ route('obats.create') }}" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs transition flex items-center gap-2 shadow-sm shadow-rose-600/30">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Obat Baru</span>
                </a>
            </div>
        </div>

        <!-- Search & Filter Form -->
        <form method="GET" action="{{ route('obats.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 pt-3 border-t border-slate-100">
            <!-- Search -->
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Cari Nama Obat / Kode / Indikasi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari obat..."
                           class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                </div>
            </div>

            <!-- Filter Jenis -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Filter Jenis / Bentuk</label>
                <select name="jenis_obat" onchange="this.form.submit()" class="w-full py-1.5 px-2.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none bg-white">
                    <option value="">Semua Jenis</option>
                    @foreach($listJenis as $j)
                        <option value="{{ $j }}" {{ request('jenis_obat') == $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status Stok -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Status Ketersediaan</label>
                <select name="status_stok" onchange="this.form.submit()" class="w-full py-1.5 px-2.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none bg-white">
                    <option value="">Semua Status Stok</option>
                    <option value="tersedia" {{ request('status_stok') === 'tersedia' ? 'selected' : '' }}>Tersedia (> 5)</option>
                    <option value="menipis" {{ request('status_stok') === 'menipis' ? 'selected' : '' }}>Menipis (1 - 5)</option>
                    <option value="habis" {{ request('status_stok') === 'habis' ? 'selected' : '' }}>Habis (0)</option>
                </select>
            </div>

            <!-- Button Submit Filter & Reset -->
            <div class="flex items-end gap-1.5">
                <button type="submit" class="flex-1 py-1.5 px-3 rounded-lg bg-slate-800 hover:bg-slate-900 text-white font-semibold text-xs transition">
                    <i class="fa-solid fa-filter mr-1"></i> Filter
                </button>
                @if(request()->anyFilled(['search', 'jenis_obat', 'status_stok', 'filter_kadaluarsa']))
                <a href="{{ route('obats.index') }}" class="py-1.5 px-2.5 rounded-lg border border-slate-300 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs" title="Reset Filter">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
                @endif
            </div>
        </form>

        @if(request()->anyFilled(['search', 'jenis_obat', 'status_stok', 'filter_kadaluarsa']))
        <div class="flex flex-wrap items-center justify-between gap-2 px-3.5 py-2 rounded-xl bg-blue-50/80 border border-blue-100 text-xs text-blue-900">
            <div class="flex flex-wrap items-center gap-1.5">
                <i class="fa-solid fa-circle-check text-[#3B63F6]"></i>
                <span class="font-semibold">Filter aktif:</span>
                <span>Menampilkan <strong>{{ $obats->total() }}</strong> data obat</span>
                @if(request('search')) <span class="px-2 py-0.5 rounded-md bg-white border border-blue-200 text-[11px]">Cari: "{{ request('search') }}"</span> @endif
                @if(request('jenis_obat')) <span class="px-2 py-0.5 rounded-md bg-white border border-blue-200 text-[11px]">Jenis: {{ request('jenis_obat') }}</span> @endif
                @if(request('status_stok')) <span class="px-2 py-0.5 rounded-md bg-white border border-blue-200 text-[11px]">Stok: {{ ucfirst(request('status_stok')) }}</span> @endif
            </div>
            <a href="{{ route('obats.index') }}" class="text-[11px] font-bold text-[#3B63F6] hover:underline">Reset Filter</a>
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
                        <th class="py-3 px-4">Gambar</th>
                        <th class="py-3 px-4">Kode & Nama Obat</th>
                        <th class="py-3 px-4">Bentuk / Jenis</th>
                        <th class="py-3 px-4 text-center">Stok</th>
                        <th class="py-3 px-4">Kadaluarsa</th>
                        <th class="py-3 px-4">Indikasi</th>
                        <th class="py-3 px-4 text-center">Digunakan</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($obats as $index => $obat)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3.5 px-4 text-center font-mono text-slate-500">
                            {{ $obats->firstItem() + $index }}
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <img src="{{ $obat->gambar_url }}" alt="{{ $obat->nama_obat }}" 
                                 class="w-12 h-12 object-cover rounded-xl border border-slate-200 bg-slate-50 shadow-sm">
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-mono text-[10px] text-slate-400 font-semibold block leading-tight">{{ $obat->kode_obat }}</span>
                            <a href="{{ route('obats.show', $obat) }}" class="font-bold text-slate-900 hover:text-rose-600 transition block">
                                {{ $obat->nama_obat }}
                            </a>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="inline-block px-2 py-0.5 rounded-md bg-slate-100 text-[11px] font-semibold text-slate-700">
                                {{ $obat->jenis_obat }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            @php
                                $badgeClass = match($obat->status_stok) {
                                    'Habis' => 'bg-rose-100 text-rose-800 border-rose-300 font-extrabold',
                                    'Menipis' => 'bg-amber-100 text-amber-800 border-amber-300 font-bold',
                                    default => 'bg-emerald-100 text-emerald-800 border-emerald-300 font-bold'
                                };
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs border {{ $badgeClass }} block">
                                {{ $obat->stok }} {{ $obat->satuan }}
                            </span>
                            <span class="text-[10px] text-slate-400 mt-0.5 block">{{ $obat->status_stok }}</span>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if($obat->tanggal_kadaluarsa)
                                <span class="font-medium {{ $obat->is_expired ? 'text-rose-600 font-bold' : 'text-slate-700' }} block">
                                    {{ $obat->tanggal_kadaluarsa->format('d/m/Y') }}
                                </span>
                                @if($obat->is_expired)
                                    <span class="text-[10px] font-bold text-rose-600 block">Kadaluarsa!</span>
                                @endif
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 max-w-xs truncate" title="{{ $obat->indikasi }}">
                            {{ $obat->indikasi ?? '-' }}
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700">
                                {{ $obat->kunjungans_count }}x
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1.5" x-data="{ openDelete: false }">
                                <!-- Detail -->
                                <a href="{{ route('obats.show', $obat) }}" class="p-1.5 rounded-lg text-slate-600 hover:text-blue-600 hover:bg-blue-50 transition" title="Lihat Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <!-- Edit -->
                                <a href="{{ route('obats.edit', $obat) }}" class="p-1.5 rounded-lg text-slate-600 hover:text-amber-600 hover:bg-amber-50 transition" title="Ubah Data">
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
                                            <h4 class="font-bold text-slate-900 text-base">Hapus Data Obat?</h4>
                                            <p class="text-xs text-slate-500 mt-1">
                                                Apakah Anda yakin ingin menghapus <strong class="text-slate-800">{{ $obat->nama_obat }}</strong>?
                                            </p>
                                        </div>
                                        <div class="flex items-center justify-center gap-2 pt-2">
                                            <button type="button" @click="openDelete = false" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold">
                                                Batal
                                            </button>
                                            <form action="{{ route('obats.destroy', $obat) }}" method="POST" class="inline">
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
                            <i class="fa-solid fa-prescription-bottle-medical text-3xl mb-2 text-slate-300 block"></i>
                            <span>Tidak ditemukan data obat yang cocok dengan filter atau kata kunci.</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($obats->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $obats->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
