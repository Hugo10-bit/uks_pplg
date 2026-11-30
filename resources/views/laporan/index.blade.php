@extends('layouts.app')

@section('title', 'Rekap & Laporan')
@section('page_title', 'Rekap & Laporan UKS')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Laporan Kunjungan & Pemakaian Obat</h2>
            <p class="text-xs text-slate-500 mt-0.5">Filter berdasarkan rentang tanggal untuk mengunduh laporan PDF atau Excel.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('laporan.export-pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold transition-colors">
                <i class="fa-solid fa-file-pdf"></i>
                <span>Export PDF</span>
            </a>
            <a href="{{ route('laporan.export-excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition-colors">
                <i class="fa-solid fa-file-excel"></i>
                <span>Export Excel</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <form action="{{ route('laporan.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 flex-1">
                <label class="text-xs font-semibold text-slate-600 shrink-0">Periode Tanggal</label>
                <div class="inline-flex items-center rounded-lg border border-slate-200 bg-white focus-within:border-[#005A8D] focus-within:ring-2 focus-within:ring-[#005A8D]/15 overflow-hidden">
                    <input type="date" name="start_date" value="{{ $startDate }}" onchange="this.form.submit()"
                           aria-label="Tanggal Mulai"
                           class="px-3 py-2 text-xs text-slate-800 bg-transparent focus:outline-none">
                    <span class="px-2 text-[11px] font-medium text-slate-400 select-none">s/d</span>
                    <input type="date" name="end_date" value="{{ $endDate }}" onchange="this.form.submit()"
                           aria-label="Tanggal Akhir"
                           class="px-3 py-2 text-xs text-slate-800 bg-transparent focus:outline-none">
                </div>
            </div>
            <a href="{{ route('laporan.index') }}"
               class="px-3.5 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 text-center shrink-0 transition-colors">
                Reset Periode
            </a>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500">Total Kunjungan</p>
            <p class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $totalKunjungan }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500">Total Obat Diberikan</p>
            <p class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $totalObatTerpakai }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500">Siswa Terlayani</p>
            <p class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $uniqueSiswa }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Tanggal Kunjungan</th>
                        <th class="py-3 px-4">Nama Siswa</th>
                        <th class="py-3 px-4">Kelas</th>
                        <th class="py-3 px-4">Keluhan</th>
                        <th class="py-3 px-4">Obat</th>
                        <th class="py-3 px-4">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($kunjungans as $index => $k)
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3 px-4 text-slate-500 tabular-nums">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 text-slate-700 tabular-nums whitespace-nowrap">{{ $k->tanggal_kunjungan->format('d/m/Y H:i') }}</td>
                        <td class="py-3 px-4 font-semibold text-slate-900">{{ $k->siswa->nama ?? '-' }}</td>
                        <td class="py-3 px-4 text-slate-700">{{ $k->siswa->kelas ?? '-' }}</td>
                        <td class="py-3 px-4 text-slate-700">{{ $k->keluhan }}</td>
                        <td class="py-3 px-4 font-semibold text-slate-900">{{ $k->obat->nama_obat ?? '-' }}</td>
                        <td class="py-3 px-4 text-slate-700 tabular-nums">{{ $k->jumlah_obat }} {{ $k->obat->satuan ?? '' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-xs text-slate-400">
                            Tidak ada data kunjungan pada periode ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
