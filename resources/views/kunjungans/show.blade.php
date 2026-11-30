@extends('layouts.app')

@section('title', 'Detail Kunjungan')
@section('page_title', 'Detail Kunjungan UKS')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Kunjungan #{{ str_pad($kunjungan->id, 4, '0', STR_PAD_LEFT) }}</h2>
                <p class="text-xs text-slate-500 mt-0.5 tabular-nums">{{ $kunjungan->tanggal_kunjungan->translatedFormat('d F Y, H:i') }} WITA</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('kunjungans.cetak-pdf', $kunjungan) }}" target="_blank"
                   class="px-3.5 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">
                    Cetak PDF
                </a>
                <a href="{{ route('kunjungans.edit', $kunjungan) }}"
                   class="px-3.5 py-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold">
                    Edit
                </a>
                <a href="{{ route('kunjungans.index') }}"
                   class="px-3.5 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold">
                    Kembali
                </a>
            </div>
        </div>

        <div class="p-6 space-y-5 text-xs">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200">
                    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Data Siswa</p>
                    <p class="text-sm font-bold text-slate-900 mt-1">{{ $kunjungan->siswa->nama ?? '-' }}</p>
                    <p class="text-slate-600 mt-0.5">{{ $kunjungan->siswa->kelas ?? '-' }} &bull; {{ $kunjungan->siswa->jurusan ?? '-' }}</p>
                    <p class="text-slate-500 mt-0.5">No. HP: {{ $kunjungan->siswa->no_hp ?? '-' }}</p>
                </div>

                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200">
                    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Obat yang Diberikan</p>
                    <p class="text-sm font-bold text-slate-900 mt-1">{{ $kunjungan->obat->nama_obat ?? '-' }}</p>
                    <p class="text-slate-600 mt-0.5">Kategori: {{ $kunjungan->obat->kategori ?? '-' }}</p>
                    <p class="text-slate-700 font-semibold mt-0.5 tabular-nums">Jumlah: {{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan ?? '' }}</p>
                </div>
            </div>

            <div>
                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Keluhan Siswa</p>
                <div class="p-4 rounded-lg border border-slate-200 text-sm text-slate-800 leading-relaxed">
                    {{ $kunjungan->keluhan }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
