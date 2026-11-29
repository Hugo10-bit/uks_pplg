@extends('layouts.app')

@section('title', 'Detail Kunjungan #' . $kunjungan->id)
@section('page_title', 'Rincian Rekam Medis Kunjungan')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between">
        <a href="{{ route('kunjungans.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 transition shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Riwayat</span>
        </a>

        <div class="flex items-center gap-2">
            <a href="{{ route('kunjungans.cetak-pdf', $kunjungan) }}" target="_blank" 
               class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition flex items-center gap-2 shadow-md shadow-emerald-600/20">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Surat Rekam Medis (PDF)</span>
            </a>
            <a href="{{ route('kunjungans.edit', $kunjungan) }}" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Ubah</span>
            </a>
        </div>
    </div>

    <!-- Main Detail Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <!-- Header -->
        <div class="p-6 bg-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs uppercase font-mono tracking-widest text-rose-400 font-bold">TRANSAKSI KUNJUNGAN #{{ str_pad($kunjungan->id, 5, '0', STR_PAD_LEFT) }}</span>
                <h2 class="text-xl font-extrabold mt-1">{{ $kunjungan->tanggal_kunjungan->translatedFormat('l, d F Y') }}</h2>
                <p class="text-xs text-slate-400">Pukul {{ $kunjungan->tanggal_kunjungan->format('H:i') }} WITA • Dicatat oleh: {{ $kunjungan->petugas->name ?? 'Petugas UKS' }}</p>
            </div>
            <div>
                @php
                    $statusClasses = [
                        'Kembali ke Kelas' => 'bg-emerald-500/20 text-emerald-300 border-emerald-400/40',
                        'Istirahat di UKS' => 'bg-amber-500/20 text-amber-300 border-amber-400/40',
                        'Dirujuk' => 'bg-purple-500/20 text-purple-300 border-purple-400/40',
                        'Pulang' => 'bg-rose-500/20 text-rose-300 border-rose-400/40',
                    ];
                @endphp
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold border {{ $statusClasses[$kunjungan->status] ?? 'bg-slate-800 text-white' }}">
                    Status: {{ $kunjungan->status }}
                </span>
            </div>
        </div>

        <div class="p-6 space-y-6">
            <!-- Siswa & Obat Dual Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Siswa Card -->
                <div class="p-5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Identitas Pasien (Siswa)</span>
                        <a href="{{ route('siswas.show', $kunjungan->siswa_id) }}" class="text-xs text-rose-600 hover:underline font-semibold">Lihat Profil &rarr;</a>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-700 font-extrabold text-lg flex items-center justify-center">
                            {{ strtoupper(substr($kunjungan->siswa->nama ?? 'S', 0, 1)) }}
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">{{ $kunjungan->siswa->nama ?? '-' }}</h4>
                            <span class="text-xs text-slate-500 font-mono">NIS: {{ $kunjungan->siswa->nis ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="space-y-1.5 text-xs text-slate-600 pt-1">
                        <p><strong>Kelas:</strong> {{ $kunjungan->siswa->kelas ?? '-' }} ({{ $kunjungan->siswa->jurusan ?? '-' }})</p>
                        <p><strong>Jenis Kelamin:</strong> {{ $kunjungan->siswa->jenis_kelamin ?? '-' }}</p>
                        <p><strong>Gol. Darah:</strong> {{ $kunjungan->siswa->golongan_darah ?? '-' }}</p>
                        <p><strong>Catatan Alergi:</strong> <span class="text-rose-600 font-semibold">{{ $kunjungan->siswa->alergi ?? 'Tidak Ada' }}</span></p>
                    </div>
                </div>

                <!-- Obat Card -->
                <div class="p-5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Obat / Terapi Diberikan</span>
                        <a href="{{ route('obats.show', $kunjungan->obat_id) }}" class="text-xs text-rose-600 hover:underline font-semibold">Lihat Obat &rarr;</a>
                    </div>
                    <div class="flex items-center gap-3">
                        <img src="{{ $kunjungan->obat->gambar_url }}" alt="" class="w-12 h-12 object-cover rounded-xl border border-slate-200 bg-white">
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">{{ $kunjungan->obat->nama_obat ?? '-' }}</h4>
                            <span class="text-xs font-mono text-slate-500">{{ $kunjungan->obat->kode_obat ?? '-' }} • {{ $kunjungan->obat->jenis_obat ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="space-y-1.5 text-xs text-slate-600 pt-1">
                        <p><strong>Jumlah Diberikan:</strong> <span class="font-extrabold text-rose-600">{{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan ?? 'pcs' }}</span></p>
                        <p><strong>Aturan Pakai:</strong> {{ $kunjungan->keterangan_dosis ?? '-' }}</p>
                        <p><strong>Sisa Stok Sekarang:</strong> {{ $kunjungan->obat->stok ?? 0 }} {{ $kunjungan->obat->satuan ?? 'pcs' }}</p>
                    </div>
                </div>
            </div>

            <!-- Rekam Medis (Keluhan, Diagnosa, Tindakan) -->
            <div class="p-5 rounded-xl border border-slate-200 space-y-4">
                <div>
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block mb-1">1. Keluhan Siswa:</span>
                    <p class="text-sm font-medium text-slate-800 bg-slate-50 p-3 rounded-xl border border-slate-100">
                        {{ $kunjungan->keluhan }}
                    </p>
                </div>

                @if($kunjungan->diagnosa)
                <div>
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block mb-1">2. Diagnosa Medis Sementara:</span>
                    <p class="text-sm font-medium text-slate-800 bg-slate-50 p-3 rounded-xl border border-slate-100">
                        {{ $kunjungan->diagnosa }}
                    </p>
                </div>
                @endif

                @if($kunjungan->tindakan)
                <div>
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block mb-1">3. Tindakan Pertolongan Pertama di UKS:</span>
                    <p class="text-sm font-medium text-slate-800 bg-emerald-50/50 p-3 rounded-xl border border-emerald-100">
                        {{ $kunjungan->tindakan }}
                    </p>
                </div>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
