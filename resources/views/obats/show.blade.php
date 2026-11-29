@extends('layouts.app')

@section('title', 'Detail Obat - ' . $obat->nama_obat)
@section('page_title', 'Informasi Detail Obat & P3K')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between">
        <a href="{{ route('obats.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 transition shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Obat</span>
        </a>

        <div class="flex items-center gap-2">
            <a href="{{ route('kunjungans.create', ['obat_id' => $obat->id]) }}" class="px-3.5 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs transition flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-plus-circle"></i>
                <span>Gunakan pada Kunjungan</span>
            </a>
            <a href="{{ route('obats.edit', $obat) }}" class="px-3.5 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Ubah</span>
            </a>
        </div>
    </div>

    <!-- Medicine Detail Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
            <div>
                <div class="w-full h-48 rounded-xl overflow-hidden border border-slate-200 bg-slate-50 mb-5 flex items-center justify-center">
                    <img src="{{ $obat->gambar_url }}" alt="{{ $obat->nama_obat }}" class="w-full h-full object-cover">
                </div>

                <div class="mb-4">
                    <span class="text-xs font-mono text-slate-500 font-semibold block leading-tight">{{ $obat->kode_obat }}</span>
                    <h2 class="text-xl font-extrabold text-slate-900 leading-tight mt-0.5">{{ $obat->nama_obat }}</h2>
                    <span class="inline-block px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-700 text-xs font-semibold mt-2">
                        {{ $obat->jenis_obat }}
                    </span>
                </div>

                <div class="space-y-3 pt-3 border-t border-slate-100 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Ketersediaan Stok</span>
                        <span class="font-bold px-2.5 py-1 rounded-full text-xs {{ $obat->stok <= 5 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                            {{ $obat->stok }} {{ $obat->satuan }} ({{ $obat->status_stok }})
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Tanggal Expired</span>
                        <span class="font-semibold {{ $obat->is_expired ? 'text-rose-600 font-bold' : 'text-slate-800' }}">
                            {{ $obat->tanggal_kadaluarsa ? $obat->tanggal_kadaluarsa->format('d F Y') : '-' }}
                        </span>
                    </div>
                    <div class="pt-2 border-t border-slate-100">
                        <span class="text-slate-500 block mb-1 font-bold uppercase tracking-wider text-[10px]">Indikasi / Khasiat:</span>
                        <p class="text-slate-800 bg-rose-50/50 p-2.5 rounded-lg border border-rose-100/50">{{ $obat->indikasi ?? 'Tidak ada catatan indikasi.' }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block mb-1 font-bold uppercase tracking-wider text-[10px]">Deskripsi & Aturan Pakai:</span>
                        <p class="text-slate-700 bg-slate-50 p-2.5 rounded-lg border border-slate-100">{{ $obat->deskripsi ?? 'Tidak ada deskripsi tambahan.' }}</p>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 mt-4 text-center">
                <span class="text-[11px] text-slate-400">Total Diberikan: <strong class="text-rose-600 text-sm">{{ $obat->kunjungans->count() }}x Transaksi</strong></span>
            </div>
        </div>

        <!-- Medicine Usage Logs -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
            <div>
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 text-base">Riwayat Pemberian Obat Ini</h3>
                        <p class="text-xs text-slate-500">Siswa yang pernah mendapatkan obat {{ $obat->nama_obat }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200">
                        {{ $obat->kunjungans->count() }} Riwayat
                    </span>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($obat->kunjungans as $k)
                    <div class="p-4 sm:p-5 hover:bg-slate-50/80 transition space-y-2">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <div>
                                <span class="font-bold text-slate-900 text-xs sm:text-sm">
                                    {{ $k->siswa->nama ?? 'Siswa' }} ({{ $k->siswa->kelas ?? '-' }})
                                </span>
                                <span class="text-[10px] text-slate-400 block font-mono">NIS: {{ $k->siswa->nis ?? '-' }}</span>
                            </div>
                            <span class="text-xs font-semibold text-slate-600">
                                {{ $k->tanggal_kunjungan->translatedFormat('d F Y - H:i') }} WITA
                            </span>
                        </div>

                        <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 text-xs grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Keluhan:</span>
                                <p class="text-slate-800">{{ $k->keluhan }}</p>
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Jumlah Diberikan:</span>
                                <p class="text-rose-700 font-bold">{{ $k->jumlah_obat }} {{ $obat->satuan }}</p>
                                @if($k->keterangan_dosis)
                                <p class="text-[11px] text-slate-500">Dosis: {{ $k->keterangan_dosis }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="py-12 text-center text-slate-400">
                        <i class="fa-solid fa-prescription-bottle text-3xl mb-2 text-slate-300 block"></i>
                        <span>Obat ini belum pernah tercatat diberikan pada kunjungan.</span>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
