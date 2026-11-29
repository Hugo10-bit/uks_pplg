@extends('layouts.app')

@section('title', 'Rekapitulasi & Laporan UKS')
@section('page_title', 'Laporan & Rekapitulasi Pelayanan UKS')

@section('content')
<div class="space-y-6">

    <!-- Header & Filter Form -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Rekapitulasi Kunjungan & Pemakaian Obat</h2>
                <p class="text-xs text-slate-500">Filter berdasarkan rentang tanggal dan cetak dokumen resmi rekapitulasi UKS</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('laporan.export-excel', ['start_date' => $startDate, 'end_date' => $endDate, 'status' => request('status')]) }}" 
                   class="px-3.5 py-2 rounded-xl border border-emerald-300 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-semibold text-xs transition flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-file-excel text-emerald-600 text-sm"></i>
                    <span>Export Excel (CSV)</span>
                </a>
                <a href="{{ route('laporan.export-pdf', ['start_date' => $startDate, 'end_date' => $endDate, 'status' => request('status')]) }}" target="_blank"
                   class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs transition flex items-center gap-2 shadow-sm shadow-rose-600/30">
                    <i class="fa-solid fa-file-pdf"></i>
                    <span>Export Dokumen PDF</span>
                </a>
            </div>
        </div>

        <!-- Filter Range Form -->
        <form method="GET" action="{{ route('laporan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-3 border-t border-slate-100">
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Mulai Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" required
                       class="w-full py-1.5 px-2.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" required
                       class="w-full py-1.5 px-2.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Filter Status Siswa</label>
                <select name="status" onchange="this.form.submit()" class="w-full py-1.5 px-2.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white">
                    <option value="">Semua Status</option>
                    <option value="Kembali ke Kelas" {{ request('status') === 'Kembali ke Kelas' ? 'selected' : '' }}>Kembali ke Kelas</option>
                    <option value="Istirahat di UKS" {{ request('status') === 'Istirahat di UKS' ? 'selected' : '' }}>Istirahat di UKS</option>
                    <option value="Dirujuk" {{ request('status') === 'Dirujuk' ? 'selected' : '' }}>Dirujuk</option>
                    <option value="Pulang" {{ request('status') === 'Pulang' ? 'selected' : '' }}>Pulang</option>
                </select>
            </div>

            <div class="flex items-end gap-1.5">
                <button type="submit" class="flex-1 py-1.5 px-3 rounded-lg bg-slate-800 hover:bg-slate-900 text-white font-semibold text-xs transition">
                    <i class="fa-solid fa-filter mr-1"></i> Terapkan Filter
                </button>
                @if(request()->anyFilled(['start_date', 'end_date', 'status']))
                <a href="{{ route('laporan.index') }}" class="py-1.5 px-2.5 rounded-lg border border-slate-300 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs" title="Reset Filter">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
                @endif
            </div>
        </form>

        @if(request()->anyFilled(['start_date', 'end_date', 'status']))
        <div class="flex flex-wrap items-center justify-between gap-2 px-3.5 py-2 rounded-xl bg-blue-50/80 border border-blue-100 text-xs text-blue-900">
            <div class="flex flex-wrap items-center gap-1.5">
                <i class="fa-solid fa-circle-check text-[#3B63F6]"></i>
                <span class="font-semibold">Filter periode aktif:</span>
                <span><strong>{{ $totalKunjungan }}</strong> kunjungan ({{ $startDate }} s/d {{ $endDate }})</span>
                @if(request('status')) <span class="px-2 py-0.5 rounded-md bg-white border border-blue-200 text-[11px]">Status: {{ request('status') }}</span> @endif
            </div>
            <a href="{{ route('laporan.index') }}" class="text-[11px] font-bold text-[#3B63F6] hover:underline">Reset Filter</a>
        </div>
        @endif
    </div>

    <!-- Summary Metrics for Period -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Kunjungan</span>
                <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalKunjungan }}</h3>
                <span class="text-[11px] text-slate-400">Pada periode ini</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-hospital-user"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Siswa Terlayani</span>
                <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $uniqueSiswa }}</h3>
                <span class="text-[11px] text-slate-400">Siswa berbeda</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-user-check"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Obat Terdistribusi</span>
                <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalObatTerpakai }}</h3>
                <span class="text-[11px] text-slate-400">Unit item obat & P3K</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-pills"></i>
            </div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 text-base">
                Data Kunjungan (Periode {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }})
            </h3>
            <span class="text-xs font-semibold text-slate-500">{{ $kunjungans->count() }} Data Ditemukan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                        <th class="py-3 px-4 w-12 text-center">No</th>
                        <th class="py-3 px-4">Tanggal & Waktu</th>
                        <th class="py-3 px-4">NIS & Siswa</th>
                        <th class="py-3 px-4">Kelas</th>
                        <th class="py-3 px-4">Keluhan</th>
                        <th class="py-3 px-4">Obat Diberikan</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($kunjungans as $index => $k)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3 px-4 text-center font-mono text-slate-500">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="font-bold text-slate-900 block">{{ $k->tanggal_kunjungan->format('d/m/Y') }}</span>
                            <span class="text-[10px] text-slate-500 font-mono">{{ $k->tanggal_kunjungan->format('H:i') }} WITA</span>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="font-bold text-slate-900 block">{{ $k->siswa->nama ?? '-' }}</span>
                            <span class="text-[10px] text-slate-500 font-mono">NIS: {{ $k->siswa->nis ?? '-' }}</span>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="inline-block px-2 py-0.5 rounded bg-slate-100 font-medium text-slate-700">
                                {{ $k->siswa->kelas ?? '-' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 max-w-xs truncate" title="{{ $k->keluhan }}">
                            {{ $k->keluhan }}
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="font-semibold text-rose-700">{{ $k->obat->nama_obat ?? '-' }}</span>
                            <span class="text-[11px] text-slate-500">({{ $k->jumlah_obat }} {{ $k->obat->satuan ?? 'pcs' }})</span>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700">
                                {{ $k->status }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-slate-600 whitespace-nowrap">
                            {{ $k->petugas->name ?? 'Petugas UKS' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-10 text-center text-slate-400">
                            Tidak ada transaksi kunjungan pada rentang tanggal ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
