@extends('layouts.app')

@section('title', 'Detail Obat')
@section('page_title', 'Detail Obat & P3K')

@section('content')
<div class="space-y-5">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
            <div class="flex items-center gap-4">
                <img src="{{ $obat->gambar_url }}" alt="{{ $obat->nama_obat }}"
                     class="w-16 h-16 rounded-xl object-cover border border-slate-200 bg-slate-50 shrink-0">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">{{ $obat->nama_obat }}</h2>
                    <p class="text-xs text-slate-500 mt-1">{{ $obat->kategori }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('obats.edit', $obat) }}"
                   class="px-3.5 py-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold">
                    Edit
                </a>
                <a href="{{ route('obats.index') }}"
                   class="px-3.5 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold">
                    Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-5 text-xs">
            <div>
                <p class="text-slate-500">Jumlah Stok</p>
                <p class="font-bold text-slate-900 text-base mt-1 tabular-nums">{{ $obat->jumlah_stok }} {{ $obat->satuan }}</p>
            </div>
            <div>
                <p class="text-slate-500">Status Stok</p>
                <p class="font-semibold text-slate-900 mt-1">{{ $obat->status_stok }}</p>
            </div>
            <div>
                <p class="text-slate-500">Tanggal Kadaluarsa</p>
                <p class="font-semibold text-slate-900 mt-1 tabular-nums">
                    {{ $obat->tanggal_kadaluarsa ? $obat->tanggal_kadaluarsa->format('d/m/Y') : '-' }}
                </p>
            </div>
            <div>
                <p class="text-slate-500">Total Pemakaian</p>
                <p class="font-semibold text-slate-900 mt-1 tabular-nums">{{ $obat->kunjungans->count() }} pemakaian</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200">
            <h3 class="text-sm font-bold text-slate-900">Riwayat Pemberian Obat</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/60 border-b border-slate-200 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Siswa</th>
                        <th class="py-3 px-4">Keluhan</th>
                        <th class="py-3 px-4">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($obat->kunjungans as $k)
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3 px-4 text-slate-700 tabular-nums">{{ $k->tanggal_kunjungan->format('d/m/Y H:i') }}</td>
                        <td class="py-3 px-4 font-semibold text-slate-900">{{ $k->siswa->nama ?? '-' }} ({{ $k->siswa->kelas ?? '-' }})</td>
                        <td class="py-3 px-4 text-slate-700">{{ $k->keluhan }}</td>
                        <td class="py-3 px-4 font-semibold text-slate-900 tabular-nums">{{ $k->jumlah_obat }} {{ $obat->satuan }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-xs text-slate-400">
                            Obat ini belum pernah digunakan dalam kunjungan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
