@extends('layouts.app')

@section('title', 'Data Kunjungan')
@section('page_title', 'Pencatatan & Riwayat Kunjungan UKS')

@section('content')
<div class="space-y-6">

    <!-- Header Actions & Filters -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Transaksi Kunjungan & Pemberian Obat</h2>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('kunjungans.export-excel', request()->all()) }}" class="px-3.5 py-2 rounded-xl border border-emerald-300 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-semibold text-xs transition flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-file-excel text-emerald-600 text-sm"></i>
                    <span>Export Excel (CSV)</span>
                </a>
                <a href="{{ route('kunjungans.create') }}" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs transition flex items-center gap-2 shadow-sm shadow-rose-600/30">
                    <i class="fa-solid fa-plus-circle"></i>
                    <span>Catat Kunjungan Baru</span>
                </a>
            </div>
        </div>

        <!-- Search & Filter Form -->
        <form method="GET" action="{{ route('kunjungans.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 pt-3 border-t border-slate-100">
            <!-- Search -->
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Cari Keluhan / Siswa / Obat</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari data kunjungan..."
                           class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                </div>
            </div>

            <!-- Filter Status -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Status Kunjungan</label>
                <select name="status" onchange="this.form.submit()" class="w-full py-1.5 px-2.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none bg-white">
                    <option value="">Semua Status</option>
                    <option value="Kembali ke Kelas" {{ request('status') === 'Kembali ke Kelas' ? 'selected' : '' }}>Kembali ke Kelas</option>
                    <option value="Istirahat di UKS" {{ request('status') === 'Istirahat di UKS' ? 'selected' : '' }}>Istirahat di UKS</option>
                    <option value="Dirujuk" {{ request('status') === 'Dirujuk' ? 'selected' : '' }}>Dirujuk (RS/Puskesmas)</option>
                    <option value="Pulang" {{ request('status') === 'Pulang' ? 'selected' : '' }}>Pulang ke Rumah</option>
                </select>
            </div>

            <!-- Filter Tanggal Mulai -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" onchange="this.form.submit()"
                       class="w-full py-1.5 px-2.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Filter Tanggal Selesai -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" onchange="this.form.submit()"
                       class="w-full py-1.5 px-2.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Button Submit Filter & Reset -->
            <div class="flex items-end gap-1.5">
                <button type="submit" class="flex-1 py-1.5 px-3 rounded-lg bg-slate-800 hover:bg-slate-900 text-white font-semibold text-xs transition cursor-pointer">
                    <i class="fa-solid fa-filter mr-1"></i> Filter
                </button>
                @if(request()->anyFilled(['search', 'status', 'start_date', 'end_date', 'siswa_id', 'obat_id']))
                <a href="{{ route('kunjungans.index') }}" class="py-1.5 px-2.5 rounded-lg border border-slate-300 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs" title="Reset Filter">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
                @endif
            </div>
        </form>

        @if(request()->anyFilled(['search', 'status', 'start_date', 'end_date', 'siswa_id', 'obat_id']))
        <div class="flex flex-wrap items-center justify-between gap-2 px-3.5 py-2 rounded-xl bg-blue-50/80 border border-blue-100 text-xs text-blue-900">
            <div class="flex flex-wrap items-center gap-1.5">
                <i class="fa-solid fa-circle-check text-[#3B63F6]"></i>
                <span class="font-semibold">Filter aktif:</span>
                <span>Menampilkan <strong>{{ $kunjungans->total() }}</strong> data kunjungan</span>
                @if(request('search')) <span class="px-2 py-0.5 rounded-md bg-white border border-blue-200 text-[11px]">Cari: "{{ request('search') }}"</span> @endif
                @if(request('status')) <span class="px-2 py-0.5 rounded-md bg-white border border-blue-200 text-[11px]">Status: {{ request('status') }}</span> @endif
                @if(request('start_date')) <span class="px-2 py-0.5 rounded-md bg-white border border-blue-200 text-[11px]">Dari: {{ request('start_date') }}</span> @endif
                @if(request('end_date')) <span class="px-2 py-0.5 rounded-md bg-white border border-blue-200 text-[11px]">Sampai: {{ request('end_date') }}</span> @endif
            </div>
            <a href="{{ route('kunjungans.index') }}" class="text-[11px] font-bold text-[#3B63F6] hover:underline">Reset Filter</a>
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
                        <th class="py-3 px-4">Waktu Kunjungan</th>
                        <th class="py-3 px-4">Siswa</th>
                        <th class="py-3 px-4">Keluhan</th>
                        <th class="py-3 px-4">Obat Diberikan</th>
                        <th class="py-3 px-4">Tindakan</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-center">Cetak PDF</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($kunjungans as $index => $kunjungan)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3.5 px-4 text-center font-mono text-slate-500">
                            {{ $kunjungans->firstItem() + $index }}
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-bold text-slate-900 block">{{ $kunjungan->tanggal_kunjungan->format('d/m/Y') }}</span>
                            <span class="text-[10px] text-slate-500 font-mono">{{ $kunjungan->tanggal_kunjungan->format('H:i') }} WITA</span>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <a href="{{ route('siswas.show', $kunjungan->siswa_id) }}" class="font-bold text-slate-900 hover:text-rose-600 block">
                                {{ $kunjungan->siswa->nama ?? 'Siswa Tidak Ditemukan' }}
                            </a>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="text-[10px] text-slate-500 font-mono">NIS: {{ $kunjungan->siswa->nis ?? '-' }}</span>
                                <span class="text-[10px] px-1.5 py-0.2 rounded bg-slate-100 text-slate-600 font-medium">{{ $kunjungan->siswa->kelas ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 max-w-xs">
                            <p class="text-slate-800 font-medium truncate" title="{{ $kunjungan->keluhan }}">{{ $kunjungan->keluhan }}</p>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <a href="{{ route('obats.show', $kunjungan->obat_id) }}" class="font-semibold text-rose-700 hover:text-rose-800 block">
                                {{ $kunjungan->obat->nama_obat ?? 'Obat' }}
                            </a>
                            <span class="text-[11px] font-bold text-slate-700">
                                {{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan ?? 'pcs' }}
                            </span>
                            @if($kunjungan->keterangan_dosis)
                                <span class="text-[10px] text-slate-400 block truncate max-w-[150px]">({{ $kunjungan->keterangan_dosis }})</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 max-w-[150px] truncate" title="{{ $kunjungan->tindakan }}">
                            {{ $kunjungan->tindakan ?? '-' }}
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @php
                                $statusClasses = [
                                    'Kembali ke Kelas' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'Istirahat di UKS' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'Dirujuk' => 'bg-purple-50 text-purple-700 border-purple-200',
                                    'Pulang' => 'bg-rose-50 text-rose-700 border-rose-200',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $statusClasses[$kunjungan->status] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ $kunjungan->status }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <a href="{{ route('kunjungans.cetak-pdf', $kunjungan) }}" target="_blank" 
                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-emerald-300 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-[11px] font-semibold transition"
                               title="Cetak Surat Resep UKS PDF">
                                <i class="fa-solid fa-print text-emerald-600"></i>
                                <span>Surat</span>
                            </a>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1.5" x-data="{ openDelete: false }">
                                <!-- Detail -->
                                <a href="{{ route('kunjungans.show', $kunjungan) }}" class="p-1.5 rounded-lg text-slate-600 hover:text-blue-600 hover:bg-blue-50 transition" title="Lihat Detail Transaksi">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <!-- Edit -->
                                <a href="{{ route('kunjungans.edit', $kunjungan) }}" class="p-1.5 rounded-lg text-slate-600 hover:text-amber-600 hover:bg-amber-50 transition" title="Ubah Data">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <!-- Hapus (Button trigger modal) -->
                                <button type="button" @click="openDelete = true" class="p-1.5 rounded-lg text-slate-600 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus Riwayat">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>

                                <!-- Delete Confirmation Modal -->
                                <div x-show="openDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
                                    <div @click.away="openDelete = false" class="bg-white rounded-2xl max-w-sm w-full p-6 text-center shadow-xl space-y-4">
                                        <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 mx-auto flex items-center justify-center text-xl">
                                            <i class="fa-solid fa-triangle-exclamation"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-slate-900 text-base">Hapus Transaksi Kunjungan?</h4>
                                            <p class="text-xs text-slate-500 mt-1">
                                                Apakah Anda yakin ingin menghapus data kunjungan siswa <strong class="text-slate-800">{{ $kunjungan->siswa->nama ?? 'Siswa' }}</strong>? Stok obat yang digunakan akan otomatis dikembalikan ke sistem.
                                            </p>
                                        </div>
                                        <div class="flex items-center justify-center gap-2 pt-2">
                                            <button type="button" @click="openDelete = false" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold">
                                                Batal
                                            </button>
                                            <form action="{{ route('kunjungans.destroy', $kunjungan) }}" method="POST" class="inline">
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
                            <i class="fa-solid fa-clipboard-question text-3xl mb-2 text-slate-300 block"></i>
                            <span>Tidak ditemukan data kunjungan yang cocok dengan filter atau kata kunci.</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($kunjungans->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $kunjungans->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
